<div id="udsi-main-content">
  <div class="udsi-box boxed">
    <div class="box-header">
      <div class="udsi-row">
        <div class="udsi-width-70">
          <h3 class="box-title"><?= sprintf(__('Add %s', 'ud-search-integration'), __('Group', 'ud-search-integration')) ?></h3>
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
                  <input type="text" class="udsi-width-100" name="udsi_name" required >
                  <p class="cmb2-metabox-description" style="margin: 0;"><?= __('Name of the group used only on the dashboard', 'ud-search-integration') ?></p>
                </div>
              </div>
              <div class="udsi-width-45">
                <div class="cmb-th">
                  <label class="udsi-font-bold"><?= __('Slug', 'ud-search-integration') ?></label>
                </div>
                <div class="udsi-width-100">
                  <input type="text" class="udsi-width-100" name="udsi_slug" required>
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
                      <option value="<?= $post_slug ?>"><?= $post_type_label ?></option>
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
                      <option value="<?= $status_slug ?>"><?= $status ?></option>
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
                    <option value="off"><?= __('Off', 'ud-search-integration') ?></option>
                    <option value="wpml"><?= __('WPML', 'ud-search-integration') ?></option>
                    <option value="polylang"><?= __('Polylang', 'ud-search-integration') ?></option>
                    <?php
                    if (!function_exists('is_plugin_active')) {
                        include_once(ABSPATH . 'wp-admin/includes/plugin.php');
                    }
                    if (is_plugin_active('gtranslate/gtranslate.php')) : ?>
                        <option value="gtranslate"><?= __('GTranslate', 'ud-search-integration') ?></option>
                    <?php endif; ?>
                  </select>
                </div>
              </div>
              <div class="udsi-width-45" id="udsi-translation-language-container" style="display: none;">
                <div class="cmb-th">
                  <label class="udsi-font-bold"><?= __('Language', 'ud-search-integration') ?></label>
                </div>
                <div class="udsi-width-100">
                  <select name="udsi_translation_lang" class="udsi-width-100 select2" id="udsi-translation-lang-selector">
                    <option value=""><?= __('All Languages', 'ud-search-integration') ?></option>
                  </select>
                  <div id="udsi-language-options" style="display: none;" 
                       data-wpml='<?= json_encode($languages['wpml'] ?? []) ?>' 
                       data-polylang='<?= json_encode($languages['polylang'] ?? []) ?>'
                       data-gtranslate='<?= json_encode($languages['gtranslate'] ?? []) ?>'>
                  </div>
                </div>
              </div>
            </div>

            <?php foreach ($post_type_taxonomies as $pt_slug => $tax_slugs) : ?>
                <div class="udsi-group-post-type-settings udsi-group-<?= $pt_slug ?>-settings" style="display: none;">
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
                                            <option value="<?= $term_id ?>"><?= $term_name ?></option>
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
                                    <option value="products_can_be_buy"><?= __('Only in stock products including out of stock but available for backorder', 'ud-search-integration') ?></option>
                                    <option value="products_in_stock"><?= __('Only in stock product', 'ud-search-integration') ?></option>
                                    <option value="all_products"><?= __('All products including out of stock', 'ud-search-integration') ?></option>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="udsi-width-100 udsi-align-right udsi-padding-top-20">
              <button type="submit" value="save" class="button button-primary" name="udsi_save_group"><?= sprintf(__('Save %s', 'ud-search-integration'), __('Group', 'ud-search-integration')) ?></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>