<div id="udsi-main-content">
    <div class="udsi-box">
        <div class="box-header" style="padding-bottom: 0;">
            <div class="udsi-row">
                <div class="udsi-width-70">
                    <h3 class="box-title"><?= esc_html__('Groups', 'ud-search-integration') ?></h3>
                </div>
                <div class="udsi-width-30 udsi-align-right">
                    <a href="?page=<?= $page_url; ?>&tab=new" class="button-primary"><?= sprintf(esc_html__('Add New %s', 'ud-search-integration'), esc_html__('Group', 'ud-search-integration')) ?></a>
                </div>
            </div>
            <div class="udsi-warning-box">
                <span class="dashicons dashicons-warning"></span>
                <p><?= __('If the endpoints are giving back a 404 error try to save your <a target="_blank" href="/wp-admin/options-permalink.php">permalinks</a> please', 'ud-search-integration') ?></p>
            </div>
        </div>
        <div class="udsi-box-body">
            <table class="wp-list-table widefat fixed striped table-view-list posts table-subscriptions">
                <thead>
                    <tr>
                        <th style="width:3%;">#ID</th>
                        <th style="width: 220px;"><?= esc_html__('Language', 'ud-search-integration') ?></th>
                        <th><?= esc_html__('Name', 'ud-search-integration') ?></th>
                        <th style="width: 350px;"><?= esc_html__('Action', 'ud-search-integration') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($lists)) {
                        foreach ($lists as $item_list) {
                            $base_url = home_url('udsi-export/' . $item_list->slug);
                            $translation_type = $item_list->translation_type ?? 'off';
                            $translation_lang = $item_list->translation_lang ?? '';
                            $gtranslate_lang_slugs = array_keys($gtranslate_languages ?? []);
                            $languages_wpml_map = $languages_wpml_map ?? [];
                            $languages_polylang_map = $languages_polylang_map ?? [];
                            if ($translation_type === 'off') {
                                $lang_cell = '&mdash;';
                            } elseif ($translation_lang === '') {
                                $lang_cell = '<span class="udsi-lang-not-set">' . esc_html__('All Languages', 'ud-search-integration') . '</span>';
                            } elseif ($translation_type === 'gtranslate') {
                                $lang_cell = esc_html($gtranslate_languages[ $translation_lang ] ?? $translation_lang);
                            } elseif ($translation_type === 'wpml') {
                                $lang_cell = esc_html($languages_wpml_map[ $translation_lang ] ?? $translation_lang);
                            } elseif ($translation_type === 'polylang') {
                                $lang_cell = esc_html($languages_polylang_map[ $translation_lang ] ?? $translation_lang);
                            } else {
                                $lang_cell = esc_html($translation_lang);
                            }
                            echo '
                                    <tr>
                                        <td>' . $item_list->id . '</td>
                                        <td>' . $lang_cell . '</td>
                                        <td>' . $item_list->name . '</td>
                                        <td>
                                            <a href="?page=' . $page_url . '&tab=edit&id=' . $item_list->id . '" class="button button-primary">
                                                ' .  esc_html__('Edit', 'ud-search-integration') . '
                                            </a>
                                            <a href="javascript:void(0)" class="button button-primary udsi-copy-url"
                                               data-url="' . esc_attr($base_url) . '"
                                               data-translation-type="' . esc_attr($translation_type) . '"
                                               data-translation-lang="' . esc_attr($translation_lang) . '"
                                               data-gtranslate-langs=\'' . esc_attr(wp_json_encode($gtranslate_lang_slugs)) . '\'>
                                                ' .  esc_html__('Copy Url', 'ud-search-integration') . '
                                            </a>
                                            <a href="?page=' . $page_url . '&tab=delete&id=' . $item_list->id . '" class="button button-primary">
                                                ' .  esc_html__('Delete', 'ud-search-integration') . '
                                            </a>
                                        </td>
                                    </tr>
                                ';
                        }
                    } else {
                        echo '<tr><td colspan="4" style="text-align:center">' . esc_html__('No data available', 'ud-search-integration') . '</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
            <ul class="udsi-pagination">
                <?= $object->render_pagination($pagination, $page_url) ?>
            </ul>
        </div>
    </div>
</div>