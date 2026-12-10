<?php
/**
 * My Account Customizer for WooCommerce - Section Settings
 *
 * @version 2.0.0
 * @since   1.0.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_My_Account_Customizer\Settings
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_MAC_Settings_Section' ) ) :

	/**
	 * Alg_WC_MAC_Settings_Section class.
	 *
	 * @version 2.0.0
	 * @since   1.0.0
	 */
	class Alg_WC_MAC_Settings_Section {

		/**
		 * ID.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var string
		 */
		public $id;

		/**
		 * Description.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var string
		 */
		public $desc;

		/**
		 * Constructor.
		 *
		 * @version 1.1.0
		 * @since   1.0.0
		 */
		public function __construct() {
			add_filter(
				'woocommerce_get_sections_alg_wc_mac',
				array( $this, 'settings_section' )
			);
			add_filter(
				'woocommerce_get_settings_alg_wc_mac_' . $this->id,
				array( $this, 'get_settings' ),
				PHP_INT_MAX
			);
		}

		/**
		 * Settings section.
		 *
		 * @version 1.0.0
		 * @since   1.0.0
		 *
		 * @param array $sections Array of sections.
		 *
		 * @return array Modified array of sections.
		 */
		public function settings_section( $sections ) {
			$sections[ $this->id ] = $this->desc;
			return $sections;
		}

		/**
		 * Get save changes description.
		 *
		 * @version 1.1.0
		 * @since   1.1.0
		 */
		public function get_save_changes_desc() {
			return __( 'New settings fields will be displayed if you change this option and "Save changes".', 'my-account-customizer-for-woocommerce' );
		}

		/**
		 * Get info icon.
		 *
		 * @version 1.1.0
		 * @since   1.1.0
		 *
		 * @see https://developer.wordpress.org/resource/dashicons/
		 */
		public function get_info_icon() {
			return '<span class="dashicons dashicons-info"></span> ';
		}
	}

endif;
