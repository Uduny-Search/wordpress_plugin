<?php

/**
 * Provide a admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://https://unusualdope.com
 * @since      1.0.0
 *
 * @package    Ud_Search_Integration
 * @subpackage Ud_Search_Integration/admin/partials
 */
?>

<div id="udsi-main-header">
     <nav class="nav-tab-wrapper">
        <a href="?page=<?= $config_url; ?>" class="nav-tab 
        <?php
        if ($current_page ==  $config_url) {
            echo "nav-tab-active";
        }
        ?>"><?= esc_html__('Config', 'ud-search-integration') ?></a>
        <a href="?page=<?= $export_group_url; ?>" class="nav-tab 
        <?php
        if ($current_page == $export_group_url) {
            echo "nav-tab-active";
        }
        ?>"><?= esc_html__('Group', 'ud-search-integration') ?></a>
        <a href="?page=<?= $this->post_types_slug; ?>" class="nav-tab 
        <?php
        if ($current_page == $this->post_types_slug) {
            echo "nav-tab-active";
        }
        ?>"><?= esc_html__('Post Types', 'ud-search-integration') ?></a>
    </nav>
</div>
