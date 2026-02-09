<?php
/**
 * Frontend functionality for ShipSync
 *
 * @package ShipSync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class ShipSync_Frontend {

	/**
	 * @var ShipSync_Database
	 */
	private $database;

	/**
	 * Constructor.
	 *
	 * @param ShipSync_Database|null $database Database instance.
	 */
	public function __construct( $database = null ) {
		$this->database = $database ?: ShipSync_Database::instance();
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_frontend_scripts' ) );
		add_shortcode( 'shipsync_order_card', array( $this, 'order_card_shortcode' ) );
		add_shortcode( 'shipsync_track_order', array( $this, 'track_order_shortcode' ) );

		// Backward compatibility.
		add_shortcode( 'ocm_order_card', array( $this, 'order_card_shortcode' ) );
		add_shortcode( 'ocm_track_order', array( $this, 'track_order_shortcode' ) );

		// Add type="module" for the Vue frontend script.
		if ( $this->is_vue_frontend_active() ) {
			add_filter( 'script_loader_tag', array( $this, 'add_module_type_to_frontend_script' ), 10, 3 );
		}
	}

	/**
	 * Enqueue frontend scripts and styles.
	 */
	public function enqueue_frontend_scripts() {
		if ( $this->is_vue_frontend_active() ) {
			$dist_url = SHIPSYNC_PLUGIN_URL . 'assets/dist/';

			wp_enqueue_script(
				'shipsync-frontend-vue',
				$dist_url . 'frontend.js',
				array(),
				SHIPSYNC_VERSION,
				true
			);

			wp_localize_script( 'shipsync-frontend-vue', 'shipsyncFrontendVue', array(
				'restUrl' => esc_url_raw( rest_url() ),
			) );

			if ( file_exists( SHIPSYNC_PLUGIN_PATH . 'assets/dist/frontend.css' ) ) {
				wp_enqueue_style(
					'shipsync-frontend-vue',
					$dist_url . 'frontend.css',
					array(),
					SHIPSYNC_VERSION
				);
			}

			return;
		}

		// Legacy fallback: jQuery-based frontend.
		wp_enqueue_style( 'shipsync-frontend-style', SHIPSYNC_PLUGIN_URL . 'assets/css/frontend.css', array(), SHIPSYNC_VERSION );
		wp_enqueue_script( 'shipsync-frontend-script', SHIPSYNC_PLUGIN_URL . 'assets/js/frontend.js', array( 'jquery' ), SHIPSYNC_VERSION, true );

		wp_localize_script( 'shipsync-frontend-script', 'shipsyncFrontend', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'shipsync_frontend_nonce' ),
		) );
	}

	/**
	 * Track order shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function track_order_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'title'       => esc_html__( 'Track Your Order', 'shipsync' ),
			'placeholder' => esc_html__( 'Enter your order number or tracking code', 'shipsync' ),
			'button_text' => esc_html__( 'Track Order', 'shipsync' ),
		), $atts );

		$atts = apply_filters( 'shipsync_track_order_atts', $atts );
		$atts = apply_filters( 'ocm_track_order_atts', $atts );

		if ( $this->is_vue_frontend_active() ) {
			return sprintf(
				'<div class="shipsync-tracking-widget" data-title="%s" data-placeholder="%s" data-button-text="%s"></div>',
				esc_attr( $atts['title'] ),
				esc_attr( $atts['placeholder'] ),
				esc_attr( $atts['button_text'] )
			);
		}

		// Legacy fallback.
		ob_start();
		?>
		<div class="ocm-track-order">
			<h3 class="ocm-track-title"><?php echo esc_html( $atts['title'] ); ?></h3>
			<form class="ocm-track-form">
				<div class="ocm-track-input-group">
					<input type="text"
						   name="order_number"
						   placeholder="<?php echo esc_attr( $atts['placeholder'] ); ?>"
						   required>
					<button type="submit" class="ocm-track-button">
						<?php echo esc_html( $atts['button_text'] ); ?>
					</button>
				</div>
			</form>
			<div class="ocm-track-result"></div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Order card shortcode.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string
	 */
	public function order_card_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'limit'        => 5,
			'show_status'  => true,
			'show_courier' => true,
			'title'        => esc_html__( 'Recent Orders', 'shipsync' ),
		), $atts );

		$atts = apply_filters( 'shipsync_order_card_atts', $atts );
		$atts = apply_filters( 'ocm_order_card_atts', $atts );

		$orders = $this->database->get_orders( absint( $atts['limit'] ) );

		if ( $this->is_vue_frontend_active() ) {
			$serialized_orders = array();
			if ( ! empty( $orders ) ) {
				foreach ( $orders as $order ) {
					$order = apply_filters( 'shipsync_order_display_data', $order );

					$serialized_orders[] = array(
						'order_number'  => isset( $order->order_number ) ? $order->order_number : '',
						'total'         => isset( $order->total_amount ) ? $order->total_amount : 0,
						'customer_name' => isset( $order->customer_name ) ? $order->customer_name : '',
						'status'        => isset( $order->order_status ) ? $order->order_status : '',
						'courier_name'  => isset( $order->courier_name ) ? $order->courier_name : '',
						'date'          => isset( $order->created_at ) ? date_i18n( 'M j, Y g:i A', strtotime( $order->created_at ) ) : '',
					);
				}
			}

			$view_all_url    = admin_url( 'admin.php?page=shipsync' );
			$currency_symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '$';

			return sprintf(
				'<div class="shipsync-order-card-widget" data-title="%s" data-orders="%s" data-show-status="%s" data-show-courier="%s" data-view-all-url="%s" data-currency-symbol="%s"></div>',
				esc_attr( $atts['title'] ),
				esc_attr( wp_json_encode( $serialized_orders ) ),
				esc_attr( $atts['show_status'] ? 'true' : 'false' ),
				esc_attr( $atts['show_courier'] ? 'true' : 'false' ),
				esc_attr( esc_url( $view_all_url ) ),
				esc_attr( $currency_symbol )
			);
		}

		// Legacy fallback.
		ob_start();
		?>
		<div class="ocm-order-card-widget">
			<h3 class="ocm-widget-title"><?php echo esc_html( $atts['title'] ); ?></h3>

			<?php if ( ! empty( $orders ) ) : ?>
				<div class="ocm-orders-list">
					<?php
					foreach ( $orders as $order ) :
						$order = apply_filters( 'shipsync_order_display_data', $order );
					?>
						<div class="ocm-order-item">
							<div class="ocm-order-header">
								<span class="ocm-order-number"><?php echo esc_html( $order->order_number ); ?></span>
								<span class="ocm-order-total">$<?php echo esc_html( number_format( $order->total_amount, 2 ) ); ?></span>
							</div>

							<div class="ocm-order-details">
								<div class="ocm-customer-info">
									<strong><?php echo esc_html( $order->customer_name ); ?></strong>
									<span class="ocm-customer-email"><?php echo esc_html( $order->customer_email ); ?></span>
								</div>

								<?php if ( $atts['show_status'] ) : ?>
									<div class="ocm-order-status">
										<span class="ocm-status-badge status-<?php echo esc_attr( $order->order_status ); ?>">
											<?php echo esc_html( ucfirst( str_replace( '_', ' ', $order->order_status ) ) ); ?>
										</span>
									</div>
								<?php endif; ?>

								<?php if ( $atts['show_courier'] && $order->courier_name ) : ?>
									<div class="ocm-courier-info">
										<span class="ocm-courier-label"><?php echo esc_html__( 'Courier:', 'shipsync' ); ?></span>
										<span class="ocm-courier-name"><?php echo esc_html( $order->courier_name ); ?></span>
									</div>
								<?php endif; ?>

								<div class="ocm-order-date">
									<?php echo esc_html( date_i18n( 'M j, Y g:i A', strtotime( $order->created_at ) ) ); ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="ocm-widget-footer">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=shipsync' ) ); ?>" class="ocm-view-all-btn">
						<?php echo esc_html__( 'View All Orders', 'shipsync' ); ?>
					</a>
				</div>
			<?php else : ?>
				<div class="ocm-no-orders">
					<p><?php echo esc_html__( 'No orders found.', 'shipsync' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Check if the Vue frontend bundle is available.
	 *
	 * @return bool
	 */
	private function is_vue_frontend_active() {
		return file_exists( SHIPSYNC_PLUGIN_PATH . 'assets/dist/frontend.js' );
	}

	/**
	 * Add type="module" to the Vue frontend script tag.
	 *
	 * @param string $tag    The script tag HTML.
	 * @param string $handle The script handle.
	 * @param string $src    The script source URL.
	 * @return string
	 */
	public function add_module_type_to_frontend_script( $tag, $handle, $src ) {
		if ( 'shipsync-frontend-vue' === $handle ) {
			$tag = str_replace( ' src=', ' type="module" src=', $tag );
		}
		return $tag;
	}
}
