<?php
/**
 * My Account Customizer for WooCommerce - Tab Class
 *
 * @version 2.1.0
 * @since   1.1.0
 *
 * @author Algoritmika Ltd
 *
 * @package Algoritmika\WC_My_Account_Customizer\Classes
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Alg_WC_MAC_Tab' ) ) :

	/**
	 * Alg_WC_MAC_Tab class.
	 *
	 * @version 2.1.0
	 * @since   1.1.0
	 */
	class Alg_WC_MAC_Tab {

		/**
		 * Data.
		 *
		 * @version 2.0.0
		 * @since   2.0.0
		 *
		 * @var array
		 */
		public $data;

		/**
		 * Constructor.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 *
		 * @param array $data Data.
		 */
		public function __construct( $data ) {
			// Properties.
			$this->data = $data;
			if ( '' === $this->data['title'] ) {
				return;
			}
			if ( '' === $this->data['id'] ) {
				$this->data['id'] = sanitize_title( $this->data['title'] );
			}

			// Add endpoint for this tab.
			$this->add_endpoint();

			// Hooks.
			add_filter( 'the_title', array( $this, 'endpoint_title' ) );
			add_filter( 'query_vars', array( $this, 'query_vars' ), 0 );
			add_filter( 'woocommerce_account_menu_items', array( $this, 'add_link' ) );
			add_action( 'woocommerce_account_' . $this->data['id'] . '_endpoint', array( $this, 'get_content' ) );
			add_action( 'wp_enqueue_scripts', array( $this, 'set_icon' ) );
		}

		/**
		 * Is visible.
		 *
		 * @version 2.1.0
		 * @since   1.3.0
		 */
		public function is_visible() {
			if (
				! empty( $this->data['visibility_user_roles_action'] ) &&
				! empty( $this->data['visibility_user_roles'] )
			) {
				$is_user_role = ! empty(
					array_intersect(
						(array) wp_get_current_user()->roles,
						$this->data['visibility_user_roles']
					)
				);
				if (
					(
						'exclude' === $this->data['visibility_user_roles_action'] &&
						$is_user_role
					) ||
					(
						'include' === $this->data['visibility_user_roles_action'] &&
						! $is_user_role
					)
				) {
					return false;
				}
			}
			if (
				! empty( $this->data['visibility_users_action'] ) &&
				! empty( $this->data['visibility_users'] )
			) {
				$is_user = in_array(
					get_current_user_id(),
					array_map( 'intval', (array) $this->data['visibility_users'] ),
					true
				);
				if (
					(
						'exclude' === $this->data['visibility_users_action'] &&
						$is_user
					) ||
					(
						'include' === $this->data['visibility_users_action'] &&
						! $is_user
					)
				) {
					return false;
				}
			}
			return true;
		}

		/**
		 * Set icon.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 */
		public function set_icon() {
			if (
				! $this->data['icon'] ||
				! is_account_page()
			) {
				return;
			}

			wp_register_style(
				'alg-wc-mac-frontend',
				false,
				array(),
				alg_wc_mac()->version
			);

			wp_enqueue_style( 'alg-wc-mac-frontend' );

			ob_start();
			?>
			.woocommerce-MyAccount-navigation ul li.woocommerce-MyAccount-navigation-link--<?php echo esc_attr( $this->data['id'] ); ?> a::before {
				content: "\<?php echo esc_attr( $this->data['icon'] ); ?>";
			}
			<?php
			$css = ob_get_clean();

			wp_add_inline_style( 'alg-wc-mac-frontend', $css );
		}

		/**
		 * Get content.
		 *
		 * @version 1.3.0
		 * @since   1.1.0
		 */
		public function get_content() {
			echo ( $this->is_visible() ? do_shortcode( $this->data['content'] ) : '' );
		}

		/**
		 * Add link.
		 *
		 * @version 2.1.0
		 * @since   1.1.0
		 *
		 * @param array $items Items.
		 *
		 * @return array Modified items.
		 *
		 * @todo (feature) Customizable position: before/after (now always after).
		 */
		public function add_link( $items ) {
			if ( ! $this->is_visible() ) {
				return $items;
			}
			$_items   = array();
			$is_added = false;
			foreach ( $items as $id => $item ) {
				$_items[ $id ] = $item;
				if ( (string) $this->data['position'] === (string) $id ) {
					$_items[ $this->data['id'] ] = $this->data['title'];
					$is_added                    = true;
				}
			}
			if ( ! $is_added ) {
				$_items[ $this->data['id'] ] = $this->data['title'];
			}
			return $_items;
		}

		/**
		 * Query vars.
		 *
		 * @version 1.3.0
		 * @since   1.1.0
		 *
		 * @param array $vars Query vars.
		 *
		 * @return array Modified query vars.
		 */
		public function query_vars( $vars ) {
			$vars[] = $this->data['id'];
			return $vars;
		}

		/**
		 * Add endpoint.
		 *
		 * @version 1.3.0
		 * @since   1.1.0
		 */
		public function add_endpoint() {
			add_rewrite_endpoint( $this->data['id'], EP_ROOT | EP_PAGES );
		}

		/**
		 * Endpoint title.
		 *
		 * @version 1.3.0
		 * @since   1.1.0
		 *
		 * @param string $title Title.
		 *
		 * @return string Modified title.
		 */
		public function endpoint_title( $title ) {
			global $wp_query;
			$is_endpoint = isset( $wp_query->query_vars[ $this->data['id'] ] );
			if (
				$is_endpoint &&
				! is_admin() &&
				is_main_query() &&
				in_the_loop() &&
				is_account_page() &&
				$this->is_visible()
			) {
				$title = $this->data['title'];
				remove_filter( 'the_title', array( $this, 'endpoint_title' ) );
			}
			return $title;
		}
	}

endif;
