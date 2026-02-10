<?php
/**
 * Admin interface for ShipSync
 *
 * Registers the single Vue SPA admin page and enqueues its assets.
 * All admin UI is rendered by the Vue 3 application in assets/dist/.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ShipSync_Admin {

	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );
		add_action( 'admin_head', array( $this, 'hide_default_footer' ) );
		add_action( 'admin_footer', array( $this, 'hide_default_footer_js' ) );
	}

	/**
	 * Register the ShipSync admin menu.
	 *
	 * Single top-level page — Vue Router handles sub-navigation
	 * (#/orders, #/courier-orders, #/courier-settings, #/settings).
	 */
	public function add_admin_menu() {
		add_menu_page(
			__( 'ShipSync', 'shipsync' ),
			__( 'ShipSync', 'shipsync' ),
			'manage_woocommerce',
			'shipsync',
			array( $this, 'vue_app_page' ),
			'data:image/svg+xml;base64,' . base64_encode( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 7.5L12 3L4 7.5M20 7.5L12 12M20 7.5V16.5L12 21M4 7.5L12 12M4 7.5V16.5L12 21M12 12V21" /></svg>' ),
			30
		);
	}

	/**
	 * Enqueue Vue SPA assets on the ShipSync admin page.
	 *
	 * @param string $hook The current admin page hook suffix.
	 */
	public function enqueue_admin_scripts( $hook ) {
		if ( strpos( $hook, 'shipsync' ) === false ) {
			return;
		}

		$this->enqueue_vue_assets();
	}

	/**
	 * Render the Vue SPA mount point.
	 */
	public function vue_app_page() {
		echo '<div id="shipsync-app" class="shipsync-wrap"></div>';
	}

	/**
	 * Enqueue Vue SPA assets (admin.js + admin.css).
	 */
	private function enqueue_vue_assets() {
		$dist_url  = SHIPSYNC_PLUGIN_URL . 'assets/dist/';
		$dist_path = SHIPSYNC_PLUGIN_PATH . 'assets/dist/';

		if ( file_exists( $dist_path . 'admin.js' ) ) {
			wp_enqueue_script(
				'shipsync-vue-admin',
				$dist_url . 'admin.js',
				array(),
				SHIPSYNC_VERSION,
				true
			);

			add_filter( 'script_loader_tag', array( $this, 'add_module_type_to_vue_script' ), 10, 3 );

			wp_localize_script( 'shipsync-vue-admin', 'shipsyncAdmin', array(
				'nonce'     => wp_create_nonce( 'wp_rest' ),
				'restUrl'   => esc_url_raw( rest_url() ),
				'version'   => SHIPSYNC_VERSION,
				'adminUrl'  => esc_url_raw( admin_url() ),
				'pluginUrl' => esc_url_raw( SHIPSYNC_PLUGIN_URL ),
				'debug'     => defined( 'WP_DEBUG' ) && WP_DEBUG,
			) );
		}

		if ( file_exists( $dist_path . 'admin.css' ) ) {
			wp_enqueue_style(
				'shipsync-vue-admin',
				$dist_url . 'admin.css',
				array(),
				SHIPSYNC_VERSION
			);
		}
	}

	/**
	 * Add type="module" to the Vue admin script tag.
	 *
	 * @param string $tag    The script tag HTML.
	 * @param string $handle The script handle.
	 * @param string $src    The script source URL.
	 * @return string
	 */
	public function add_module_type_to_vue_script( $tag, $handle, $src ) {
		if ( 'shipsync-vue-admin' === $handle ) {
			$tag = str_replace( ' src=', ' type="module" src=', $tag );
		}
		return $tag;
	}

	/**
	 * Hide default WordPress footer on the ShipSync admin page (CSS).
	 */
	public function hide_default_footer() {
		$current_page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';

		if ( 'shipsync' !== $current_page ) {
			return;
		}
		?>
		<style>
		#wpfooter {
			display: none !important;
		}
		#wpbody-content {
			padding-bottom: 20px;
		}
		</style>
		<?php
	}

	/**
	 * Hide default WordPress footer on the ShipSync admin page (JS fallback).
	 */
	public function hide_default_footer_js() {
		$current_page = isset( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';

		if ( 'shipsync' !== $current_page ) {
			return;
		}
		?>
		<script>
		(function() {
			var footer = document.getElementById('wpfooter');
			if (footer) {
				footer.style.display = 'none';
			}
		})();
		</script>
		<?php
	}
}
