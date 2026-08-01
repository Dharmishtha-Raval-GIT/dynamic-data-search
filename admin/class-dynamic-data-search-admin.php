<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * The admin-specific functionality of the plugin.
 */

class DDSP_DDSP_Dynamic_Data_Search_Admin {

	/**
	 * The ID of this plugin.
	 */
	private $ddsp_plugin_name;

	/**
	 * The version of this plugin.
	 */
	private $ddsp_version;

	/**
	 * Initialize the class and set its properties.
	 */
	public function __construct( $ddsp_plugin_name, $ddsp_version ) {

		$this->ddsp_plugin_name = $ddsp_plugin_name;
		$this->ddsp_version = $ddsp_version;

		add_action('admin_menu', array($this, 'ddsp_add_plugin_admin_menu'));
		add_action('admin_init', array($this, 'ddsp_register_settings'));

	}

	/**
	 * Register the stylesheets for the admin area.
	 */
	public function ddsp_enqueue_styles() {
		wp_enqueue_style( $this->ddsp_plugin_name, plugin_dir_url( __FILE__ ) . 'css/dynamic-data-search-admin.css', array(), $this->ddsp_version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
	 */
	public function ddsp_enqueue_scripts() {
		wp_enqueue_script( $this->ddsp_plugin_name, plugin_dir_url( __FILE__ ) . 'js/dynamic-data-search-admin.js', array( 'jquery' ), $this->ddsp_version, false );
	}

	public function ddsp_add_plugin_admin_menu() {

		// Top-level menu
		add_menu_page(
			'Dynamic Search Plugin',                     // PAGE TITLE
			'Dynamic Search',               // MENU LABEL (sidebar)
			'manage_options',
			$this->ddsp_plugin_name,
			array($this, 'ddsp_display_plugin_info'),
			'dashicons-search',
			21
		);
	
		// Force first submenu item to be "Overview"
		add_submenu_page(
			$this->ddsp_plugin_name,
			'Overview',                     // Submenu page title
			'Overview',                     // Submenu label
			'manage_options',
			$this->ddsp_plugin_name,
			array($this, 'ddsp_display_plugin_info')
		);
	
		// Settings submenu
		add_submenu_page(
			$this->ddsp_plugin_name,
			'Search Settings',
			'Settings',
			'manage_options',
			$this->ddsp_plugin_name . '-settings',
			array($this, 'ddsp_display_plugin_settings')
		);
	}
	

	public function ddsp_sanitize_array( $ddsp_input ) {
		if ( empty( $ddsp_input ) || ! is_array( $ddsp_input ) ) {
			return array();
		}
	
		return array_map( 'sanitize_text_field', wp_unslash( $ddsp_input ) );
	}
	
	public function ddsp_register_settings() {

		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_allowed_post_types',
			array(
				'sanitize_callback' => array( $this, 'ddsp_sanitize_array' )
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_allowed_taxonomies',
			array(
				'sanitize_callback' => array( $this, 'ddsp_sanitize_array' )
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_enable_custom_search',
			array(
				'sanitize_callback' => 'absint'
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_search_layout',
			array(
				'sanitize_callback' => 'sanitize_text_field'
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_font_color',
			array(
				'sanitize_callback' => 'sanitize_hex_color'
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_button_bg_color',
			array(
				'sanitize_callback' => 'sanitize_hex_color'
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_grid_bg_color',
			array(
				'sanitize_callback' => 'sanitize_hex_color'
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_button_hover_color',
			array(
				'sanitize_callback' => 'sanitize_hex_color'
			)
		);
	
		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_button_text_color',
			array(
				'sanitize_callback' => 'sanitize_hex_color'
			)
		);

		register_setting(
			'dynamic_data_search_settings_group',
			'ddsp_button_hover_text_color',
			array(
				'sanitize_callback' => 'sanitize_hex_color'
			)
		);

		$ddsp_is_block = ( function_exists('wp_is_block_theme') && wp_is_block_theme() ) || current_theme_supports('block-templates');
		if ( $ddsp_is_block ) {
			register_setting( 
				'dynamic_data_search_settings_group', 
				'ddsp_search_gutenberg_templates', 
				array(
					'sanitize_callback' => 'absint'
				) 
			);
		}
	}
	

	public function ddsp_display_plugin_info() {
		include_once plugin_dir_path(__FILE__) . 'partials/dynamic-data-search-admin-display.php';
	}
	
	public function ddsp_display_plugin_settings() {
		include_once plugin_dir_path(__FILE__) . 'partials/dynamic-data-search-settings-display.php';
	}
}
