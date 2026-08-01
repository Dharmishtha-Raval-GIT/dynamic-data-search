<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://www.iflair.com/
 * @since      1.0.0
 *
 * @package    DDSP_Dynamic_Data_Search
 * @subpackage DDSP_Dynamic_Data_Search/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    DDSP_Dynamic_Data_Search
 * @subpackage DDSP_Dynamic_Data_Search/includes
 * @author     iFlair Web Technologies <Author mail address>
 */
class DDSP_Dynamic_Data_Search {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      DDSP_Dynamic_Data_Search_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $ddsp_plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $ddsp_plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $ddsp_version    The current version of the plugin.
	 */
	protected $ddsp_version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'DYNAMIC_DATA_SEARCH_VERSION' ) ) {
			$this->ddsp_version = DYNAMIC_DATA_SEARCH_VERSION;
		} else {
			$this->ddsp_version = '1.0.1';
		}
		$this->ddsp_plugin_name = 'dynamic-data-search';

		$this->ddsp_load_dependencies();
		$this->ddsp_define_admin_hooks();
		$this->ddsp_define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - DDSP_Dynamic_Data_Search_Loader. Orchestrates the hooks of the plugin.
	 * - DDSP_Dynamic_Data_Search_i18n. Defines internationalization functionality.
	 * - DDSP_DDSP_Dynamic_Data_Search_Admin. Defines all hooks for the admin area.
	 * - DDSP_Dynamic_Data_Search_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function ddsp_load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-dynamic-data-search-loader.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-dynamic-data-search-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-dynamic-data-search-public.php';

		$this->loader = new DDSP_Dynamic_Data_Search_Loader();

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function ddsp_define_admin_hooks() {

		$ddsp_plugin_admin = new DDSP_DDSP_Dynamic_Data_Search_Admin( $this->ddsp_get_plugin_name(), $this->ddsp_get_version() );

		$this->loader->add_action( 'admin_enqueue_scripts', $ddsp_plugin_admin, 'ddsp_enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $ddsp_plugin_admin, 'ddsp_enqueue_scripts' );

	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function ddsp_define_public_hooks() {

		$ddsp_plugin_public = new DDSP_Dynamic_Data_Search_Public( $this->ddsp_get_plugin_name(), $this->ddsp_get_version() );

		$this->loader->add_action( 'wp_enqueue_scripts', $ddsp_plugin_public, 'ddsp_enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $ddsp_plugin_public, 'ddsp_enqueue_scripts' );

	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function ddsp_run() {
		$this->loader->ddsp_run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function ddsp_get_plugin_name() {
		return $this->ddsp_plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    DDSP_Dynamic_Data_Search_Loader    Orchestrates the hooks of the plugin.
	 */
	public function ddsp_get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function ddsp_get_version() {
		return $this->ddsp_version;
	}

}
