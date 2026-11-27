<div id="udsi-main-content">
    <div class="udsi-box">
        <div class="box-header" style="padding-bottom: 0;">
            <div class="udsi-row">
                <div class="udsi-width-70">
                    <h3 class="box-title"><?= esc_html__('Post Types / Taxonomies', 'ud-search-integration') ?></h3>
                </div>
                <div class="udsi-width-30 udsi-align-right">
                    <a href="?page=<?= $page_url; ?>&tab=new" class="button-primary"><?= sprintf(esc_html__('Add New %s', 'ud-search-integration'), esc_html__('Configuration', 'ud-search-integration')) ?></a>
                </div>
            </div>
        </div>
        <div class="udsi-box-body">
            <table class="wp-list-table widefat fixed striped table-view-list posts table-subscriptions">
                <thead>
                    <tr>
                        <th style="width:3%;">#ID</th>
                        <th style="width:10%;"><?= esc_html__('Type', 'ud-search-integration') ?></th>
                        <th><?= esc_html__('Source Name', 'ud-search-integration') ?></th>
                        <th><?= esc_html__('Taxonomies / Sub-fields', 'ud-search-integration') ?></th>
                        <th style="width: 200px;"><?= esc_html__('Action', 'ud-search-integration') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (!empty($lists)) {
                        foreach ($lists as $item_list) {
                            $taxonomies_list = unserialize($item_list->taxonomies);
                            $source_type = isset($item_list->source_type) ? ucfirst($item_list->source_type) : 'Post';
                            echo '
                                    <tr>
                                        <td>' . $item_list->id . '</td>
                                        <td>' . $source_type . '</td>
                                        <td>' . ($item_list->post_type_label ?: $item_list->post_type) . '</td>
                                        <td>' . (is_array($taxonomies_list) && !empty($taxonomies_list) ? implode(', ', $taxonomies_list) : '-') . '</td>
                                        <td>
                                            <a href="?page=' . $page_url . '&tab=edit&id=' . $item_list->id . '" class="button button-primary">
                                                ' .  esc_html__('Edit', 'ud-search-integration') . '
                                            </a>
                                            <a href="?page=' . $page_url . '&tab=delete&id=' . $item_list->id . '" class="button button-primary">
                                                ' .  esc_html__('Delete', 'ud-search-integration') . '
                                            </a>
                                        </td>
                                    </tr>
                                ';
                        }
                    } else {
                        echo '<tr><td colspan="5" style="text-align:center">' . esc_html__('No data available', 'ud-search-integration') . '</td></tr>';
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
