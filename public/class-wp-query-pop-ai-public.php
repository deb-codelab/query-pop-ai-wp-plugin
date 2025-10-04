<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://dev.wp.com
 * @since      1.0.0
 *
 * @package    Wp_Query_Pop_Ai
 * @subpackage Wp_Query_Pop_Ai/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Wp_Query_Pop_Ai
 * @subpackage Wp_Query_Pop_Ai/public
 * @author     DEBAPRATIM <crypstic@gmail.com>
 */
class Wp_Query_Pop_Ai_Public {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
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

		wp_enqueue_style( 'bootstrap-5.3.2', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css', array(), '5.3.2', 'all' );
		wp_enqueue_style( 'font-awsome-6.4.0', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0', 'all' );
		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/wp-query-pop-ai-public.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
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

		wp_enqueue_script( 'bootstrap-5.3.2', 'https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js', array( 'jquery' ), '5.3.2', false );
		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/wp-query-pop-ai-public.js', array( 'jquery' ), $this->version, false );

	}

	/**
	 * Helper: Check if we’re on the real public frontend.
	 */
	private function is_real_frontend() {
		return ! ( is_admin() || wp_doing_ajax() || wp_doing_cron() || in_array( $GLOBALS['pagenow'], array( 'wp-login.php', 'wp-register.php' ), true ) );
	}

	public function display_ai_content() {

		if ( ! $this->is_real_frontend() ) {
			return;
		}

		include_once plugin_dir_path( __FILE__ ) . 'partials/wp-query-pop-ai-public-display.php';
	}

}
