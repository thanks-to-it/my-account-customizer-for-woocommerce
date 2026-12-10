<?php
/**
 * My Account Customizer for WooCommerce - Tabs Class
 *
 * @version 2.1.0
 * @since   1.1.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_My_Account_Customizer
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_MAC_Tabs' ) ) :

	/**
	 * Alg_WC_MAC_Tabs class.
	 *
	 * @version 2.1.0
	 * @since   1.1.0
	 */
	class Alg_WC_MAC_Tabs {

		/**
		 * Constructor.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 */
		public function __construct() {
			add_action( 'init', array( $this, 'init' ) );
			add_action( 'alg_wc_mac_after_save_settings', array( $this, 'flush_rewrite_rules' ) );
		}

		/**
		 * Init.
		 *
		 * @version 2.1.0
		 * @since   2.1.0
		 */
		public function init() {
			if ( 'yes' !== get_option( 'alg_wc_mac_tabs_section_enabled', 'no' ) ) {
				return;
			}

			require_once plugin_dir_path( __FILE__ ) . 'classes/class-alg-wc-mac-tab.php';
			foreach ( $this->get_tabs() as $tab ) {
				new Alg_WC_MAC_Tab( $tab );
			}
		}

		/**
		 * Get tabs.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 *
		 * @todo (dev) Cache result in `$this->tabs`?
		 * @todo (dev) `do_shortcode()`: Make sure WPML language constant is defined already, i.e., maybe move all this to the `init` hook?
		 */
		public function get_tabs() {
			$tabs       = array();
			$options    = array();
			$options_id = array(
				'enabled',
				'title',
				'id',
				'icon',
				'content',
				'position',
				'visibility_user_roles_action',
				'visibility_user_roles',
				'visibility_users_action',
				'visibility_users',
			);
			foreach ( $options_id as $option_id ) {
				$options[ $option_id ] = get_option( 'alg_wc_mac_tabs_' . $option_id, array() );
			}
			$total = get_option( 'alg_wc_mac_tabs_total', 1 );
			for ( $i = 1; $i <= $total; $i++ ) {
				if ( 'yes' === ( $options['enabled'][ $i ] ?? 'yes' ) ) {
					$tab = array();
					foreach ( $options_id as $option_id ) {
						if ( isset( $options[ $option_id ][ $i ] ) ) {
							switch ( $option_id ) {
								case 'title':
								case 'id':
								case 'icon':
								case 'position':
									$value = do_shortcode( $options[ $option_id ][ $i ] );
									break;
								default:
									$value = $options[ $option_id ][ $i ];
							}
						} else { // Default value.
							switch ( $option_id ) {
								case 'enabled':
									$value = 'yes';
									break;
								case 'title':
									$value = sprintf(
										/* Translators: %s: Tab ID. */
										__( 'Tab %s', 'my-account-customizer-for-woocommerce' ),
										'#' . $i
									);
									break;
								case 'id':
									$value = sprintf( 'tab-%s', $i );
									break;
								case 'visibility_user_roles':
								case 'visibility_users':
									$value = array();
									break;
								default:
									$value = '';
							}
						}
						$tab[ $option_id ] = $value;
					}
					$tabs[ 'alg_wc_mac_' . $i ] = $tab;
				}
			}
			return $tabs;
		}

		/**
		 * Flush rewrite rules.
		 *
		 * @version 1.1.0
		 * @since   1.1.0
		 *
		 * @todo (dev) Do we need to check if it's the `tabs` section (i.e., maybe rewrite on any section save?)?
		 */
		public function flush_rewrite_rules() {
			global $current_section;
			if ( $current_section && 'tabs' === $current_section ) {
				flush_rewrite_rules();
			}
		}
	}

endif;

return new Alg_WC_MAC_Tabs();
