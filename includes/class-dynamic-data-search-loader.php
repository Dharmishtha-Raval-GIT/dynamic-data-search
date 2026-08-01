<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
/**
 * Register all actions and filters for the plugin
 *
 * @link       https://www.iflair.com/
 * @since      1.0.0
 *
 * @package    Dynamic_Data_Search
 * @subpackage Dynamic_Data_Search/includes
 */

/**
 * Register all actions and filters for the plugin.
 *
 * Maintain a list of all hooks that are registered throughout
 * the plugin, and register them with the WordPress API. Call the
 * run function to execute the list of actions and filters.
 *
 * @package    Dynamic_Data_Search
 * @subpackage Dynamic_Data_Search/includes
 * @author     iFlair Web Technologies <Author mail address>
 */
class DDSP_Dynamic_Data_Search_Loader {

	/**
	 * The array of actions registered with WordPress.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      array    $actions    The actions registered with WordPress to fire when the plugin loads.
	 */
	protected $actions;

	/**
	 * The array of filters registered with WordPress.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      array    $filters    The filters registered with WordPress to fire when the plugin loads.
	 */
	protected $filters;

	/**
	 * Initialize the collections used to maintain the actions and filters.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {

		$this->actions = array();
		$this->filters = array();

	}

	/**
	 * Add a new action to the collection to be registered with WordPress.
	 *
	 * @since    1.0.0
	 * @param    string               $ddsp_hook             The name of the WordPress action that is being registered.
	 * @param    object               $ddsp_component        A reference to the instance of the object on which the action is defined.
	 * @param    string               $ddsp_callback         The name of the function definition on the $ddsp_component.
	 * @param    int                  $ddsp_priority         Optional. The priority at which the function should be fired. Default is 10.
	 * @param    int                  $ddsp_accepted_args    Optional. The number of arguments that should be passed to the $ddsp_callback. Default is 1.
	 */
	public function add_action( $ddsp_hook, $ddsp_component, $ddsp_callback, $ddsp_priority = 10, $ddsp_accepted_args = 1 ) {
		$this->actions = $this->add( $this->actions, $ddsp_hook, $ddsp_component, $ddsp_callback, $ddsp_priority, $ddsp_accepted_args );
	}

	/**
	 * Add a new filter to the collection to be registered with WordPress.
	 *
	 * @since    1.0.0
	 * @param    string               $ddsp_hook             The name of the WordPress filter that is being registered.
	 * @param    object               $ddsp_component        A reference to the instance of the object on which the filter is defined.
	 * @param    string               $ddsp_callback         The name of the function definition on the $ddsp_component.
	 * @param    int                  $ddsp_priority         Optional. The priority at which the function should be fired. Default is 10.
	 * @param    int                  $ddsp_accepted_args    Optional. The number of arguments that should be passed to the $ddsp_callback. Default is 1
	 */
	public function add_filter( $ddsp_hook, $ddsp_component, $ddsp_callback, $ddsp_priority = 10, $ddsp_accepted_args = 1 ) {
		$this->filters = $this->add( $this->filters, $ddsp_hook, $ddsp_component, $ddsp_callback, $ddsp_priority, $ddsp_accepted_args );
	}

	/**
	 * A utility function that is used to register the actions and hooks into a single
	 * collection.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @param    array                $ddsp_hooks            The collection of hooks that is being registered (that is, actions or filters).
	 * @param    string               $ddsp_hook             The name of the WordPress filter that is being registered.
	 * @param    object               $ddsp_component        A reference to the instance of the object on which the filter is defined.
	 * @param    string               $ddsp_callback         The name of the function definition on the $ddsp_component.
	 * @param    int                  $ddsp_priority         The priority at which the function should be fired.
	 * @param    int                  $ddsp_accepted_args    The number of arguments that should be passed to the $ddsp_callback.
	 * @return   array                                  The collection of actions and filters registered with WordPress.
	 */
	private function add( $ddsp_hooks, $ddsp_hook, $ddsp_component, $ddsp_callback, $ddsp_priority, $ddsp_accepted_args ) {

		$ddsp_hooks[] = array(
			'hook'          => $ddsp_hook,
			'component'     => $ddsp_component,
			'callback'      => $ddsp_callback,
			'priority'      => $ddsp_priority,
			'accepted_args' => $ddsp_accepted_args
		);

		return $ddsp_hooks;

	}

	/**
	 * Register the filters and actions with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function ddsp_run() {

		foreach ( $this->filters as $ddsp_hook ) {
			add_filter( $ddsp_hook['hook'], array( $ddsp_hook['component'], $ddsp_hook['callback'] ), $ddsp_hook['priority'], $ddsp_hook['accepted_args'] );
		}

		foreach ( $this->actions as $ddsp_hook ) {
			add_action( $ddsp_hook['hook'], array( $ddsp_hook['component'], $ddsp_hook['callback'] ), $ddsp_hook['priority'], $ddsp_hook['accepted_args'] );
		}

	}

}
