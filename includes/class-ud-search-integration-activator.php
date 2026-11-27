<?php

/**
 * Fired during plugin activation
 *
 * @link       https://https://unusualdope.com
 * @since      1.0.0
 *
 * @package    Ud_Search_Integration
 * @subpackage Ud_Search_Integration/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Ud_Search_Integration
 * @subpackage Ud_Search_Integration/includes
 * @author     Unusualdope <rozin@unusualdope.com>
 */
class Ud_Search_Integration_Activator {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		global $table_prefix, $wpdb;

		$table_name = $table_prefix . 'udsi_groups';
		$post_types_table = $table_prefix . 'udsi_post_types';
		$sessions_table = $table_prefix . 'udsi_sessions';
		$configs_table = $table_prefix . 'udsi_configs';

		if ($wpdb->get_var("show tables like '" . $configs_table . "'") != $configs_table) {
			// Query - Create Table
			$sql = "CREATE TABLE `" . $configs_table . "` (";
			$sql .= " `id` INT(11) NOT NULL AUTO_INCREMENT, ";
			$sql .= " `name` VARCHAR(255) NULL,";
			$sql .= " `value` TEXT NULL,";
			$sql .= " PRIMARY KEY (`id`) ";
			$sql .= ") ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;";
			// Include Upgrade Script
			require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
			// Create Table
			dbDelta($sql);
		}

		if ($wpdb->get_var("show tables like '" . $sessions_table . "'") != $sessions_table) {
			// Query - Create Table
			$sql = "CREATE TABLE `" . $sessions_table . "` (";
			$sql .= " `id` INT(11) NOT NULL AUTO_INCREMENT, ";
			$sql .= " `wp_session` TEXT NOT NULL,";
			$sql .= " `search_session` TEXT NOT NULL,";
			$sql .= " PRIMARY KEY (`id`) ";
			$sql .= ") ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;";
			// Include Upgrade Script
			require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
			// Create Table
			dbDelta($sql);
		}

		if ($wpdb->get_var("show tables like '" . $table_name . "'") != $table_name) {

			// Query - Create Table
			$sql = "CREATE TABLE `" . $table_name . "` (";
			$sql .= " `id` INT(11) NOT NULL AUTO_INCREMENT, ";
			$sql .= " `name` VARCHAR(255) NULL,";
			$sql .= " `slug` VARCHAR(255) NULL,";
			$sql .= " `post_type` VARCHAR(55) NULL,";
			$sql .= " `post_status` VARCHAR(55) NULL,";
			$sql .= " `configs` TEXT NULL,";
			$sql .= " `translation_type` VARCHAR(20) DEFAULT 'off',";
			$sql .= " `translation_lang` VARCHAR(20) DEFAULT NULL,";
			$sql .= " PRIMARY KEY (`id`) ";
			$sql .= ") ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;";
			// Include Upgrade Script
			require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

			// Create Table
			dbDelta($sql);
		} else {
			// Add missing columns if they don't exist
			$columns_to_add = [
				'translation_type' => "VARCHAR(20) DEFAULT 'off' AFTER `configs` ",
				'translation_lang' => "VARCHAR(20) DEFAULT NULL AFTER `translation_type` ",
			];
			foreach ($columns_to_add as $column_name => $definition) {
				$column = $wpdb->get_results($wpdb->prepare(
					"SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = %s AND COLUMN_NAME = %s",
					$table_name,
					$column_name
				));
				if (empty($column)) {
					$wpdb->query("ALTER TABLE `$table_name` ADD `$column_name` $definition");
				}
			}
		}

		if ($wpdb->get_var("show tables like '" . $post_types_table . "'") != $post_types_table) {
			// Query - Create Table
			$sql = "CREATE TABLE `" . $post_types_table . "` (";
			$sql .= " `id` INT(11) NOT NULL AUTO_INCREMENT, ";
			$sql .= " `source_type` varchar(20) DEFAULT 'post', ";
			$sql .= " `post_type` varchar(255) NOT NULL, ";
			$sql .= " `post_type_label` varchar(255) DEFAULT NULL, ";
			$sql .= " `taxonomies` longtext DEFAULT NULL, ";
			$sql .= " `taxonomy_category` varchar(255) DEFAULT NULL, ";
			$sql .= " `taxonomy_tag` varchar(255) DEFAULT NULL, ";
			$sql .= " PRIMARY KEY (`id`) ";
			$sql .= ") ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1;";
			// Include Upgrade Script
			require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
			// Create Table
			dbDelta($sql);
		} else {
			// Add missing columns if they don't exist
			$columns_to_add = [
				'taxonomy_category' => "varchar(255) DEFAULT NULL AFTER `taxonomies` ",
				'taxonomy_tag' => "varchar(255) DEFAULT NULL AFTER `taxonomy_category` ",
			];
			foreach ($columns_to_add as $column_name => $definition) {
				$column = $wpdb->get_results($wpdb->prepare(
					"SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = %s AND COLUMN_NAME = %s",
					$post_types_table,
					$column_name
				));
				if (empty($column)) {
					$wpdb->query("ALTER TABLE `$post_types_table` ADD `$column_name` $definition");
				}
			}
		}
	}

}
