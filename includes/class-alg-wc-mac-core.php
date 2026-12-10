<?php
/**
 * My Account Customizer for WooCommerce - Core Class
 *
 * @version 2.1.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_My_Account_Customizer
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_MAC_Core' ) ) :

	/**
	 * Alg_WC_MAC_Core class.
	 *
	 * @version 2.1.0
	 * @since   1.0.0
	 */
	class Alg_WC_MAC_Core {

		/**
		 * Fields.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var Alg_WC_MAC_Fields
		 */
		public $fields;

		/**
		 * Tabs.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var Alg_WC_MAC_Tabs
		 */
		public $tabs;

		/**
		 * Constructor.
		 *
		 * @version 2.0.0
		 * @since   1.0.0
		 *
		 * @todo (dev) Move this to `class-alg-wc-mac.php`?
		 * @todo (feature) Option to change icons for the existing/default "My account" sections.
		 * @todo (feature) "Privacy section" (i.e., emails they want to receive, etc.).
		 * @todo (dev) Only load/run anything if it's `is_account_page()`?
		 */
		public function __construct() {
			// Shortcodes.
			if ( 'yes' === get_option( 'alg_wc_mac_load_shortcodes', 'yes' ) ) {
				require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-mac-shortcodes.php';
			}

			// Font Awesome.
			add_action( 'wp_enqueue_scripts', array( $this, 'load_font_awesome' ) );

			// "Account details" fields.
			$this->fields = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-mac-fields.php';

			// Custom tabs.
			$this->tabs = require_once plugin_dir_path( __FILE__ ) . 'class-alg-wc-mac-tabs.php';

			// Core loaded.
			do_action( 'alg_wc_mac_core_loaded' );
		}

		/**
		 * Load Font Awesome.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 *
		 * @todo (dev) Retest this.
		 * @todo (v2.0.0) Load a newer version.
		 */
		public function load_font_awesome() {
			if (
				'no' === get_option( 'alg_wc_mac_load_font_awesome', 'no' ) ||
				! is_account_page()
			) {
				return;
			}
			wp_enqueue_style(
				'alg-wc-mac-font-awesome',
				alg_wc_mac()->plugin_url() . '/assets/css/font-awesome/all.min.css',
				array(),
				'5.11.2'
			);
		}
	}

endif;

return new Alg_WC_MAC_Core();
