<?php
class Udsi_Endpoint
{
    public function setRewriteRules()
    {
        add_rewrite_rule('^udsi-export/([a-zA-Z0-9-]+)/?$', 'index.php?udsi_endpoint=$matches[1]', 'top');
    }

    public function setQueryVars($qvars)
    {
        $qvars[] = 'udsi_endpoint';
        return $qvars;
    }

    public function rewriteRulesHandler()
    {
        if (get_query_var('udsi_endpoint')) {
            $endpoint = get_query_var('udsi_endpoint');
            $this->processEndpoint($endpoint);
        }
    }

    public function processEndpoint($endpoint)
    {
        $group = Udsi_Group::getGroupBySlug($endpoint);
        if ($group) {
            $this->exportPosts($group);
        } else {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(array('error' => 'Invalid endpoint'));
            exit;
        }
    }

    /**
     * Check if GTranslate plugin is installed and active.
     *
     * @return bool
     */
    private function isGTranslateActive()
    {
        if (!function_exists('is_plugin_active')) {
            include_once(ABSPATH . 'wp-admin/includes/plugin.php');
        }
        return is_plugin_active('gtranslate/gtranslate.php');
    }

    /**
     * Build the gt_translate_keys array to inject into each individual item.
     * Keys are local (no dot-paths) since this is injected inline per-object.
     *
     * @param string $post_type   The post type being exported.
     * @param string $source_type Whether the source is 'post' or 'taxonomy'.
     * @return array
     */
    private function buildGTranslateKeys($post_type, $source_type)
    {
        $gt_keys = [
            'name',
            ['key' => 'description', 'format' => 'text'],
            ['key' => 'url', 'format' => 'url'],
        ];

        if ($source_type !== 'taxonomy') {
            $gt_keys[] = ['key' => 'categories', 'format' => 'list'];
        }

        return $gt_keys;
    }

    /**
     * Build the gt_translate_keys array to inject into each product variant object.
     * Covers name and nested combination group/value via dot-path within the variant.
     *
     * @return array
     */
    private function buildVariantGTranslateKeys()
    {
        // combinations gt_translate_keys are injected per-combination object
        return [
            'name',
        ];
    }

    /**
     * Build gt_translate_keys for each combination object inside a variant.
     * group and value are both translatable values here.
     *
     * @return array
     */
    private function buildCombinationGTranslateKeys()
    {
        return [
            'group',
            'value',
        ];
    }

    /**
     * Build gt_translate_keys for each attribute object in the attributes array.
     * Attributes are restructured as an indexed array so slug is a value, not a key.
     *
     * @return array
     */
    private function buildAttributeGTranslateKeys()
    {
        return [
            'slug',
            'name',
            ['key' => 'options', 'format' => 'list'],
        ];
    }

    private function exportPosts($group)
    {
        if ($group->translation_type == 'wpml' && !empty($group->translation_lang)) {
            do_action('wpml_switch_language', $group->translation_lang);
        }

        $data = ['items' => []];
        $request_total = isset($_GET['request_total']);
        $offset = isset($_GET['offset']) ? $_GET['offset'] : 0;
        $limit = isset($_GET['limit']) ? $_GET['limit'] : 100;
        $image_size = Udsi_Config::get_option('image_export_size') ?: 'full';
        $post_type = $group->post_type;
        $post_status = $group->post_status;
        $configs = json_decode($group->configs, true);

        $use_gtranslate = ($group->translation_type === 'gtranslate' && $this->isGTranslateActive());

        // Fetch dynamic config to check source type
        $dynamic_config = (new Udsi_Post_Type())->getBySimpleQuery($post_type);
        $source_type = !empty($dynamic_config) ? $dynamic_config[0]->source_type : 'post';

        if ($source_type == 'taxonomy') {
            $args = [
                'taxonomy'   => $post_type,
                'hide_empty' => false,
                'number'     => $limit,
                'offset'     => $offset,
            ];

            if ($group->translation_type == 'polylang' && !empty($group->translation_lang)) {
                $args['lang'] = $group->translation_lang;
            }

            if ($request_total) {
                $count_args = $args;
                unset($count_args['number'], $count_args['offset']);
                $data['total'] = (int) wp_count_terms($count_args);
            }

            $taxonomies = get_terms($args);

            foreach ($taxonomies as $taxonomy) {
                $term_url = get_term_link($taxonomy);
                if (is_wp_error($term_url)) {
                    $term_url = '';
                }
                $image = get_term_meta($taxonomy->term_id, 'term_thumbnail', true);

                $item = [
                    'id'           => $taxonomy->term_id,
                    'name'         => str_replace(['<b>', '</b>'], '', $taxonomy->name),
                    'url'          => $term_url,
                    'image'        => wp_get_attachment_image_url($image, $image_size),
                    'description'  => htmlspecialchars($taxonomy->description),
                    'date_created' => date('Y-m-d'),
                ];

                if ($use_gtranslate) {
                    $item['gt_translate_keys'] = $this->buildGTranslateKeys($post_type, $source_type);
                }

                $data['items'][] = $item;
            }
        } else {
            $args = array(
                'post_type'      => $post_type,
                'posts_per_page' => $limit,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'post_status'    => $post_status,
            );

            if ($group->translation_type == 'wpml' && !empty($group->translation_lang)) {
                $args['suppress_filters'] = false;
            }

            if ($group->translation_type == 'polylang') {
                $args['lang'] = $group->translation_lang;
            }

            if ($offset > 0) {
                $args['offset'] = $offset;
            }

            $tax_queries = array();
            foreach ($configs as $tax_slug => $terms) {
                if ($tax_slug == 'product_availability') continue;
                if (!empty($terms)) {
                    $tax_queries[] = array(
                        'taxonomy' => $tax_slug,
                        'field'    => 'term_id',
                        'terms'    => $terms,
                        'operator' => 'IN',
                    );
                }
            }

            if (!empty($tax_queries)) {
                if (count($tax_queries) > 1) {
                    $args['tax_query'] = array_merge(
                        array('relation' => 'AND'),
                        $tax_queries
                    );
                } else {
                    $args['tax_query'][] = $tax_queries[0];
                }
            }

            if ($post_type == 'product') {
                if (isset($configs['product_availability']) && $product_availability = $configs['product_availability']) {
                    $statuses = [];
                    if ($product_availability == 'products_can_be_buy') {
                        $statuses = ['onbackorder', 'instock'];
                    } elseif ($product_availability == 'products_in_stock') {
                        $statuses = ['instock'];
                    }
                    if (!empty($statuses)) {
                        $args['meta_query'] = array(
                            array(
                                'key'     => '_stock_status',
                                'value'   => $statuses,
                                'compare' => 'IN',
                            )
                        );
                    }
                }
            }

            $posts = get_posts($args);

            if ($request_total) {
                $count_args = $args;
                $count_args['posts_per_page'] = -1;
                $data['total'] = count(get_posts($count_args));
            }

            foreach ($posts as $post) {
                if ($post_type == 'product') {
                    $product_categories = [];
                    $product_brands = [];
                    $product_variants   = [];
                    $product_tags       = [];

                    $categories = wc_get_product_terms($post->ID, 'product_cat');
                    $brands     = wc_get_product_terms($post->ID, 'product_brand');
                    $tags       = wc_get_product_terms($post->ID, 'product_tag');

                    foreach ($categories as $category) {
                        $product_categories[] = $category->name;
                    }
                    foreach ($brands as $brand) {
                        $product_brands[] = $brand->name;
                    }
                    if ($tags) {
                        foreach ($tags as $tag) {
                            $product_tags[] = $tag->name;
                        }
                    }

                    $description = $post->post_content;
                    if (!empty($product_tags)) {
                        $description .= ' - ' . implode(', ', $product_tags);
                    }

                    $product     = wc_get_product($post->ID);
                    $product_sku = $product->get_sku();
                    $is_variable = $product->is_type('variable');

                    $product_quantity = $product->get_stock_quantity();
                    if (!$product->get_manage_stock()) {
                        $product_quantity = $product->get_stock_status() == 'instock' ? 1 : 0;
                    }

                    $product_price      = $product->get_regular_price();
                    $product_price_sale = $product->get_sale_price();

                    if ($is_variable) {
                        $product_quantity   = 0;
                        $product_price      = 0;
                        $product_price_sale = 0;
                        $variants_data      = $product->get_children();

                        foreach ($variants_data as $variation_id) {
                            $variation    = wc_get_product($variation_id);
                            $combinations = [];

                            foreach ($variation->get_attributes() as $attribute_slug => $attribute_value) {
                                $attribute      = wc_get_attribute(wc_attribute_taxonomy_id_by_name($attribute_slug));
                                $combinations[] = [
                                    'id_group' => 0,
                                    'id_value' => 0,
                                    'group'    => $attribute->name,
                                    'value'    => $attribute_value,
                                ];
                            }

                            $variation_quantity = $variation->get_stock_quantity();
                            if (!$variation->get_manage_stock()) {
                                $variation_quantity = $variation->get_stock_status() == 'instock' ? 1 : 0;
                            }

                            $variant = [
                                'variant_id'  => $variation->get_id(),
                                'name'        => sanitize_text_field(html_entity_decode($variation->get_name())),
                                'reference'   => $variation->get_sku(),
                                'price'       => $variation->get_regular_price(),
                                'sale'        => $variation->get_sale_price() != '' ? $variation->get_sale_price() : 0,
                                'quantity'    => $variation_quantity,
                                'image'       => htmlspecialchars(wp_get_attachment_image_url($variation->get_image_id(), $image_size)),
                                'combinations'=> $combinations,
                            ];

                            if ($use_gtranslate) {
                                $variant['gt_translate_keys'] = $this->buildVariantGTranslateKeys();
                            }

                            if ($use_gtranslate) {
                                $combo_gt_keys = $this->buildCombinationGTranslateKeys();
                                foreach ($variant['combinations'] as &$combo) {
                                    $combo['gt_translate_keys'] = $combo_gt_keys;
                                }
                                unset($combo);
                            }

                            $product_variants[] = $variant;
                            $product_quantity  += $variation_quantity;

                            if ($product_price < $variation->get_regular_price()) {
                                $product_price      = $variation->get_regular_price();
                                $product_price_sale = $variation->get_sale_price();
                            }
                        }
                    }

                    // Parsing attributes
                    // Restructured as indexed array so slug is a value (not a key),
                    // allowing GTranslate to translate it.
                    $attribute_values = [];
                    $attributes       = $product->get_attributes();

                    foreach ($attributes as $attribute) {
                        if ($attribute->is_taxonomy()) {
                            $taxonomy        = $attribute->get_name();
                            $slug            = str_replace('pa_', '', $taxonomy);
                            $attribute_label = wc_attribute_label($taxonomy);
                            $terms           = get_terms(array(
                                'taxonomy'   => $taxonomy,
                                'hide_empty' => false,
                            ));
                            $attr_entry = [
                                'name'    => $attribute_label,
                                'options' => [],
                            ];
                            if (!empty($terms) && !is_wp_error($terms)) {
                                foreach ($terms as $term) {
                                    $attr_entry['options'][] = $term->name;
                                }
                            }
                            $attribute_values[$slug] = $attr_entry;
                        } else {
                            $name  = $attribute->get_name();
                            $slug  = strtolower(str_replace([' '], '_', $name));
                            $attr_entry = [
                                'slug'    => $slug,
                                'name'    => $name,
                                'options' => [],
                            ];
                            foreach ($attribute->get_options() as $option) {
                                $attr_entry['options'][] = $option;
                            }
                            $attribute_values[$slug] = $attr_entry;
                        }
                    }

                    if ($use_gtranslate) {
                        // Inject gt_translate_keys into each attribute object so
                        // GTranslate translates the attribute name and its options list
                        $attr_gt_keys = $this->buildAttributeGTranslateKeys();
                        foreach ($attribute_values as &$attr) {
                            $attr['gt_translate_keys'] = $attr_gt_keys;
                        }
                        unset($attr);
                    }

                    $item = [
                        'id'           => $post->ID,
                        'reference'    => $product_sku,
                        'name'         => sanitize_text_field(html_entity_decode(str_replace(['<b>', '</b>'], '', $post->post_title))),
                        'url'          => get_permalink($post->ID),
                        'image'        => htmlspecialchars(wp_get_attachment_image_url(get_post_thumbnail_id($post->ID), $image_size)),
                        'description'  => wp_strip_all_tags(sanitize_text_field(html_entity_decode($description))),
                        'date_created' => htmlspecialchars(get_the_date('Y-m-d', $post->ID)),
                        'price'        => $product_price,
                        'sale_price'   => $product_price_sale,
                        'quantity'     => $product_quantity,
                        'categories'   => $product_categories,
                        'brands'       => $product_brands,
                        'attributes'   => $attribute_values,
                        'variants'     => $product_variants,
                    ];

                    if ($use_gtranslate) {
                        $item['gt_translate_keys'] = $this->buildGTranslateKeys($post_type, $source_type);
                    }

                    $data['items'][] = $item;
                } else {
                    $tax_cat = !empty($dynamic_config) && !empty($dynamic_config[0]->taxonomy_category)
                        ? $dynamic_config[0]->taxonomy_category
                        : 'category';
                    $tax_tag = !empty($dynamic_config) && !empty($dynamic_config[0]->taxonomy_tag)
                        ? $dynamic_config[0]->taxonomy_tag
                        : 'post_tag';

                    $categories     = get_the_terms($post->ID, $tax_cat);
                    $category_names = [];
                    $tags           = get_the_terms($post->ID, $tax_tag);
                    $tag_names      = [];

                    if ($tags && !is_wp_error($tags)) {
                        foreach ($tags as $tag) {
                            $tag_names[] = $tag->name;
                        }
                    }
                    if ($categories && !is_wp_error($categories)) {
                        foreach ($categories as $category) {
                            $category_names[] = $category->name;
                        }
                    }

                    $description = $post->post_content;
                    if (!empty($tag_names)) {
                        $description .= ' - ' . implode(', ', $tag_names);
                    }

                    $item = [
                        'id'           => $post->ID,
                        'name'         => sanitize_text_field(html_entity_decode(str_replace(['<b>', '</b>'], '', $post->post_title))),
                        'url'          => get_permalink($post->ID),
                        'image'        => htmlspecialchars(wp_get_attachment_image_url(get_post_thumbnail_id($post->ID), $image_size)),
                        'description'  => wp_strip_all_tags(sanitize_text_field(html_entity_decode($description))),
                        'date_created' => htmlspecialchars(get_the_date('Y-m-d', $post->ID)),
                        'categories'   => $category_names,
                    ];

                    if ($use_gtranslate) {
                        $item['gt_translate_keys'] = $this->buildGTranslateKeys($post_type, $source_type);
                    }

                    $data['items'][] = $item;
                }
            }
        }

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        die();
    }
}

$class = new Udsi_Endpoint();
add_action('init', array($class, 'setRewriteRules'));
add_filter('query_vars', array($class, 'setQueryVars'));
add_action('template_redirect', array($class, 'rewriteRulesHandler'));