<div id="udsi-main-content">
  <div class="udsi-box boxed">
    <div class="box-header">
      <div class="udsi-row">
        <div class="udsi-width-70">
          <h3 class="box-title"><?= sprintf(__('Update %s', 'ud-search-integration'), __('Group', 'ud-search-integration')) ?></h3>
        </div>
        <div class="udsi-width-30">
          <a href="?page=<?= $page_url; ?>&tab=list" class="button-primary"><?= __('Back to list', 'ud-search-integration') ?></a>
        </div>
      </div>
    </div>
    <div class="udsi-box-body">
      <div class="cmb2-wrap form-table">
        <form method="POST">
          <div class="udsi-width-100">
            <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
              <div class="udsi-width-45">
                <div class="cmb-th">
                  <label class="udsi-font-bold"><?= __('Name', 'ud-search-integration') ?></label>
                </div>
                <div class="udsi-width-100">
                  <input type="text" class="udsi-width-100" name="udsi_name" required value="<?= $group->name?>">
                  <p class="cmb2-metabox-description" style="margin: 0;"><?= __('Name of the group used only on the dashboard', 'ud-search-integration') ?></p>
                </div>
              </div>
              <div class="udsi-width-45">
                <div class="cmb-th">
                  <label class="udsi-font-bold"><?= __('Slug', 'ud-search-integration') ?></label>
                </div>
                <div class="udsi-width-100">
                  <input type="text" class="udsi-width-100" name="udsi_slug" required value="<?= $group->slug?>">
                  <p class="cmb2-metabox-description" style="margin: 0;"><?= __('Slug use to endpoint link parameter ' . home_url('udsi-export/{slug}'), 'ud-search-integration') ?></p>
                </div>
              </div>
            </div>
            <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
              <div class="udsi-width-45">
                <div class="cmb-th">
                  <label class="udsi-font-bold"><?= __('Post Type / Taxonomy', 'ud-search-integration') ?></label>
                </div>
                <div class="udsi-width-100">
                  <select name="udsi_post_type" class="udsi-width-100" id="udsi-select-group-post-type">
                    <option value=""><?= __('Select Post Type', 'ud-search-integration') ?></option>
                    <?php foreach ($post_types as $post_slug => $post_type_label) { ?>
                        <option value="<?= $post_slug ?>" <?= $post_slug == $group->post_type ? 'selected' : '' ?>><?= $post_type_label ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>

              <div class="udsi-width-45">
                <div class="cmb-th">
                  <label class="udsi-font-bold"><?= __('Post Status', 'ud-search-integration') ?></label>
                </div>
                <div class="udsi-width-100">
                  <select name="udsi_post_status" class="udsi-width-100">
                    <?php foreach ($post_status as $status_slug => $status) { ?>
                      <option value="<?= $status_slug ?>" <?= $status_slug == $group->post_status ? 'selected' : '' ?>><?= $status ?></option>
                    <?php } ?>
                  </select>
                </div>
              </div>
            </div>
            <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
                <div class="udsi-width-45">
                    <div class="cmb-th">
                        <label class="udsi-font-bold"><?= __('Translation Type', 'ud-search-integration') ?></label>
                    </div>
                    <div class="udsi-width-100">
                        <select name="udsi_translation_type" class="udsi-width-100" id="udsi-translation-type-selector">
                            <option value="off" <?= $group->translation_type == 'off' ? 'selected' : '' ?>><?= __('Off', 'ud-search-integration') ?></option>
                            <option value="wpml" <?= $group->translation_type == 'wpml' ? 'selected' : '' ?>><?= __('WPML', 'ud-search-integration') ?></option>
                            <option value="polylang" <?= $group->translation_type == 'polylang' ? 'selected' : '' ?>><?= __('Polylang', 'ud-search-integration') ?></option>
                            <?php
                            if (!function_exists('is_plugin_active')) {
                                include_once(ABSPATH . 'wp-admin/includes/plugin.php');
                            }
                            if (is_plugin_active('gtranslate/gtranslate.php')) : ?>
                                <option value="gtranslate" <?= $group->translation_type == 'gtranslate' ? 'selected' : '' ?>><?= __('GTranslate', 'ud-search-integration') ?></option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="udsi-width-45" id="udsi-translation-language-container" <?= ($group->translation_type == 'wpml' || $group->translation_type == 'polylang' || $group->translation_type == 'gtranslate') ? '' : 'style="display: none;"' ?>>
                    <div class="cmb-th">
                        <label class="udsi-font-bold"><?= __('Language', 'ud-search-integration') ?></label>
                    </div>
                    <div class="udsi-width-100">
                        <select name="udsi_translation_lang" class="udsi-width-100 select2" id="udsi-translation-lang-selector">
                            <option value=""><?= __('All Languages', 'ud-search-integration') ?></option>
                            <?php if (!empty($languages)) : ?>
                                <?php foreach ($languages as $code => $data) : 
                                    $lang_code = is_array($data) ? ($data['code'] ?? $code) : $code;
                                    $lang_name = is_array($data) ? ($data['display_name'] ?? $data['native_name'] ?? '') : $data;
                                ?>
                                    <option value="<?= $lang_code ?>" <?= $group->translation_lang == $lang_code ? 'selected' : '' ?>><?= $lang_name ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div id="udsi-language-options" style="display: none;" 
                             data-wpml='<?= json_encode($languages_wpml) ?>' 
                             data-polylang='<?= json_encode($languages_polylang) ?>'
                             data-gtranslate='<?= json_encode($gtranslate_languages ?? []) ?>'>
                        </div>
                    </div>
                </div>
            </div>

            <?php foreach ($post_type_taxonomies as $pt_slug => $tax_slugs) : ?>
                <div class="udsi-group-post-type-settings udsi-group-<?= $pt_slug ?>-settings" <?= $group->post_type == $pt_slug ? 'style="display: block;"' : 'style="display: none;"' ?>>
                    <?php foreach ($tax_slugs as $tax_slug => $tax_label) : 
                        $tax_obj = get_taxonomy($tax_slug);
                        if (!$tax_obj) continue;
                    ?>
                        <div class="udsi-width-100 udsi-padding-bottom-20">
                            <div class="cmb-th">
                                <label class="udsi-font-bold"><?= $tax_obj->label ?></label>
                            </div>
                            <div class="udsi-width-100">
                                <select class="udsi-multiselect udsi-width-100" name="udsi_taxonomies[<?= $tax_slug ?>][]" multiple="multiple" data-placeholder="<?= sprintf(__('Select %s', 'ud-search-integration'), $tax_obj->label) ?>">
                                    <?php if (isset($taxonomy_data[$tax_slug])) : ?>
                                        <?php foreach ($taxonomy_data[$tax_slug] as $term_id => $term_name) : ?>
                                            <option value="<?= $term_id ?>" <?= (isset($configs[$tax_slug]) && in_array($term_id, $configs[$tax_slug])) ? 'selected' : '' ?>><?= $term_name ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php if ($pt_slug == 'product') : ?>
                        <div class="udsi-width-100 udsi-padding-bottom-20">
                            <div class="cmb-th">
                                <label class="udsi-font-bold"><?= __('Product Stock Availability', 'ud-search-integration') ?></label>
                            </div>
                            <div class="udsi-width-100">
                                <select class="udsi-width-100" name="udsi_product_availability" data-placeholder="<?= __('Product Stock Availability', 'ud-search-integration') ?>">
                                    <option value="products_can_be_buy" <?= (isset($configs['product_availability']) && $configs['product_availability'] == 'products_can_be_buy') ? 'selected' : '' ?>><?= __('Only in stock products including out of stock but available for backorder', 'ud-search-integration') ?></option>
                                    <option value="products_in_stock" <?= (isset($configs['product_availability']) && $configs['product_availability'] == 'products_in_stock') ? 'selected' : '' ?>><?= __('Only in stock product', 'ud-search-integration') ?></option>
                                    <option value="all_products" <?= (isset($configs['product_availability']) && $configs['product_availability'] == 'all_products') ? 'selected' : '' ?>><?= __('All products including out of stock', 'ud-search-integration') ?></option>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="udsi-width-100 udsi-align-right udsi-padding-top-20">
                <input type="hidden" name="id" value="<?= $group->id ?>">
              <button type="submit" value="update" class="button button-primary" name="udsi_update"><?= sprintf(__('Update %s', 'ud-search-integration'), __('Group', 'ud-search-integration')) ?></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>