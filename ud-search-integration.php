<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://uduny.com
 * @since             1.0.0
 * @package           Ud_Search_Integration
 *
 * @wordpress-plugin
 * Plugin Name:       Uduny Integration
 * Plugin URI:        https://uduny.com
 * Description:       Easily integrate Uduny in your website.
 * Version:           1.7.0
 * Author:            Unusualdope
 * Author URI:        https://uduny.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       ud-search-integration
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if (! defined('WPINC')) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define('UD_SEARCH_INTEGRATION_VERSION', '1.7.0');
define('UD_SEARCH_INTEGRATION_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-ud-search-integration-activator.php
 */
function activate_ud_search_integration()
{
	require_once plugin_dir_path(__FILE__) . 'includes/class-ud-search-integration-activator.php';
	Ud_Search_Integration_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-ud-search-integration-deactivator.php
 */
function deactivate_ud_search_integration()
{
	require_once plugin_dir_path(__FILE__) . 'includes/class-ud-search-integration-deactivator.php';
	Ud_Search_Integration_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_ud_search_integration');
register_deactivation_hook(__FILE__, 'deactivate_ud_search_integration');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-ud-search-integration.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_ud_search_integration()
{

	$plugin = new Ud_Search_Integration();
	$plugin->run();
}
/**
 * Add Settings link to Plugin list
 */
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'ud_search_integration_settings_link');

function ud_search_integration_settings_link($links)
{
	$settings_page_slug = 'ud-search-integration-config';
	$settings_url = admin_url('admin.php?page=' . $settings_page_slug);

	$settings_link = '<a href="' . esc_url($settings_url) . '">' . __('Settings', 'ud-search-integration') . '</a>';

	array_unshift($links, $settings_link);
	return $links;
}
run_ud_search_integration();
