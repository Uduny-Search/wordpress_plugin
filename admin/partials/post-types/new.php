<div id="udsi-main-content">
  <div class="udsi-box boxed">
    <div class="box-header">
      <div class="udsi-row">
        <div class="udsi-width-70">
          <h3 class="box-title"><?= sprintf(__('Add %s', 'ud-search-integration'), __('Post Type / Taxonomy', 'ud-search-integration')) ?></h3>
        </div>
        <div class="udsi-width-30">
          <a href="?page=<?= $page_url; ?>" class="button-primary"><?= __('Back to list', 'ud-search-integration') ?></a>
        </div>
      </div>
    </div>
    <div class="udsi-box-body">
      <div class="cmb2-wrap form-table">
        <form method="POST">
          <div class="udsi-width-100">
            <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
              <div class="udsi-width-100">
                <div class="cmb-th">
                  <label class="udsi-font-bold"><?= __('Source Type', 'ud-search-integration') ?></label>
                </div>
                <div class="udsi-width-100">
                  <select name="udsi_source_type" class="udsi-width-100" id="udsi-source-type-selector" required>
                    <option value="post"><?= __('Post', 'ud-search-integration') ?></option>
                    <option value="taxonomy"><?= __('Taxonomy', 'ud-search-integration') ?></option>
                  </select>
                </div>
              </div>
            </div>

            <div id="udsi-post-source-container">
                <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
                    <div class="udsi-width-100">
                        <div class="cmb-th">
                            <label class="udsi-font-bold"><?= __('Post Type', 'ud-search-integration') ?></label>
                        </div>
                        <div class="udsi-width-100">
                            <select name="udsi_post_type" class="udsi-width-100 select2" id="udsi-post-type-selector">
                                <option value=""><?= __('Select Post Type', 'ud-search-integration') ?></option>
                                <?php foreach ($all_post_types as $pt_slug => $pt_obj) { ?>
                                    <option value="<?= $pt_slug ?>"><?= $pt_obj->label ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="udsi-row udsi-width-100 udsi-padding-bottom-20" id="udsi-taxonomies-container" style="display: none;">
                    <div class="udsi-width-100">
                        <div class="cmb-th">
                            <label class="udsi-font-bold"><?= __('Taxonomies (for filtering)', 'ud-search-integration') ?></label>
                        </div>
                        <div class="udsi-width-100">
                            <select class="udsi-multiselect udsi-width-100" name="udsi_taxonomies[]" multiple="multiple" id="udsi-taxonomies-selector" data-placeholder="<?= __('Select Taxonomies', 'ud-search-integration') ?>">
                            </select>
                        </div>
                    </div>
                </div>

                <div id="udsi-custom-taxonomies-container" style="display: none;">
                    <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
                        <div class="udsi-width-100">
                            <div class="cmb-th">
                                <label class="udsi-font-bold"><?= __('Category Taxonomy', 'ud-search-integration') ?></label>
                            </div>
                            <div class="udsi-width-100">
                                <select name="udsi_taxonomy_category" class="udsi-width-100 select2" id="udsi-taxonomy-category-selector">
                                    <option value=""><?= __('Default (category)', 'ud-search-integration') ?></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
                        <div class="udsi-width-100">
                            <div class="cmb-th">
                                <label class="udsi-font-bold"><?= __('Tag Taxonomy', 'ud-search-integration') ?></label>
                            </div>
                            <div class="udsi-width-100">
                                <select name="udsi_taxonomy_tag" class="udsi-width-100 select2" id="udsi-taxonomy-tag-selector">
                                    <option value=""><?= __('Default (post_tag)', 'ud-search-integration') ?></option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="udsi-taxonomy-source-container" style="display: none;">
                <div class="udsi-row udsi-width-100 udsi-padding-bottom-20">
                    <div class="udsi-width-100">
                        <div class="cmb-th">
                            <label class="udsi-font-bold"><?= __('Taxonomy to Export', 'ud-search-integration') ?></label>
                        </div>
                        <div class="udsi-width-100">
                            <select name="udsi_taxonomy_source" class="udsi-width-100 select2" id="udsi-taxonomy-source-selector">
                                <option value=""><?= __('Select Taxonomy', 'ud-search-integration') ?></option>
                                <?php foreach ($all_taxonomies as $tax_slug => $tax_obj) { ?>
                                    <option value="<?= $tax_slug ?>"><?= $tax_obj->label ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="udsi-width-100 udsi-align-right udsi-padding-top-20">
              <button type="submit" value="save" class="button button-primary" name="udsi_save_post_type"><?= sprintf(__('Save %s', 'ud-search-integration'), __('Configuration', 'ud-search-integration')) ?></button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
