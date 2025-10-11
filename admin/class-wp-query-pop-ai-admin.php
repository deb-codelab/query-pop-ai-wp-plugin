<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://dev.wp.com
 * @since      1.0.0
 *
 * @package    Wp_Query_Pop_Ai
 * @subpackage Wp_Query_Pop_Ai/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Wp_Query_Pop_Ai
 * @subpackage Wp_Query_Pop_Ai/admin
 * @author     DEBAPRATIM <crypstic@gmail.com>
 */
class Wp_Query_Pop_Ai_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Wp_Query_Pop_Ai_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Wp_Query_Pop_Ai_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/wp-query-pop-ai-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Wp_Query_Pop_Ai_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Wp_Query_Pop_Ai_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/wp-query-pop-ai-admin.js', array( 'jquery' ), $this->version, false );

	}

	public function create_query_pop_menu() {
		// Single top-level menu
		add_menu_page(
			'Query Pop AI',                  // Page title
			'Query Pop AI',                  // Menu title
			'manage_options',                // Capability
			'query-pop-ai',                  // Menu slug
			array($this, 'query_pop_ai_admin_page'), // Callback function
			'dashicons-format-chat',            // Icon
			80                               // Position
		);
	}

	// Callback function for the single menu
	public function query_pop_ai_admin_page() {
		// Here you can include your tabbed UI or just a simple page
		include_once plugin_dir_path(__FILE__) . 'partials/admin-ui/main-display.php';
	}

}
