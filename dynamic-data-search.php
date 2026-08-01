<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://www.iflair.com/
 * @since             1.0.0
 * @package           DDSP_Dynamic_Data_Search
 *
 * @wordpress-plugin
 * Plugin Name:       Dynamic Data Search
 * Description:       A powerful data AJAX search plugin with custom search page override, WooCommerce support, keyword highlighting, grid/list layouts, and admin-based control for post types and taxonomies.
 * Version:           1.0.1
 * Author:            iFlair Web Technologies
 * Author URI:        https://www.iflair.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       dynamic-data-search
 * Domain Path:       /languages
 */

/**
 * Currently plugin version.
 * Start at version 1.0.1 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'DYNAMIC_DATA_SEARCH_VERSION', '1.0.1' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-dynamic-data-search-activator.php
 */
function ddsp_activate_dynamic_data_search() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-dynamic-data-search-activator.php';
	DDSP_Dynamic_Data_Search_Activator::ddsp_activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-dynamic-data-search-deactivator.php
 */
function ddsp_deactivate_dynamic_data_search() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-dynamic-data-search-deactivator.php';
	DDSP_Dynamic_Data_Search_Deactivator::ddsp_deactivate();
}

register_activation_hook( __FILE__, 'ddsp_activate_dynamic_data_search' );
register_deactivation_hook( __FILE__, 'ddsp_deactivate_dynamic_data_search' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-dynamic-data-search.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function ddsp_run_dynamic_data_search() {

	$ddsp_plugin = new DDSP_Dynamic_Data_Search();
	$ddsp_plugin->ddsp_run();

}
ddsp_run_dynamic_data_search();

/**
 * Add Settings link in plugin listing
 */
function ddsp_add_settings_link( $ddsp_links ) {
    $ddsp_settings_link = '<a href="' . admin_url( 'admin.php?page=dynamic-data-search-settings' ) . '">' . __('Settings', 'dynamic-data-search') . '</a>';
    array_unshift( $ddsp_links, $ddsp_settings_link );
    return $ddsp_links;
}
add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), 'ddsp_add_settings_link' );