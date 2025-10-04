<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://dev.wp.com
 * @since      1.0.0
 *
 * @package    Wp_Query_Pop_Ai
 * @subpackage Wp_Query_Pop_Ai/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Wp_Query_Pop_Ai
 * @subpackage Wp_Query_Pop_Ai/includes
 * @author     DEBAPRATIM <crypstic@gmail.com>
 */
class Wp_Query_Pop_Ai_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'wp-query-pop-ai',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
