<?php
/**
 * Tracking REST API Controller
 *
 * @package ShipSync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for public order tracking.
 */
class ShipSync_Tracking_Controller extends ShipSync_Base_Controller {

	/**
	 * Route base.
	 *
	 * @var string
	 */
	protected $rest_base = 'tracking';

	/**
	 * Register routes.
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<code>[a-zA-Z0-9_-]+)',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_tracking' ),
					'permission_callback' => '__return_true',
					'args'                => array(
						'code' => array(
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
						),
					),
				),
			)
		);
	}

	/**
	 * Get tracking information for a tracking code.
	 *
	 * Public endpoint — no authentication required.
	 * Rate-limited via transients.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_tracking( $request ) {
		// Rate limiting.
		$rate_limit = $this->check_rate_limit();
		if ( is_wp_error( $rate_limit ) ) {
			return $rate_limit;
		}

		$code = sanitize_text_field( $request['code'] );

		if ( empty( $code ) ) {
			return new WP_Error(
				'shipsync_rest_invalid_code',
				esc_html__( 'Tracking code is required.', 'shipsync' ),
				array( 'status' => 400 )
			);
		}

		// Search for the order by tracking code across all courier meta keys.
		$order = $this->find_order_by_tracking_code( $code );

		// Fallback: search by order number.
		if ( ! $order ) {
			$order = $this->find_order_by_order_number( $code );
		}

		if ( ! $order ) {
			return new WP_Error(
				'shipsync_rest_tracking_not_found',
				esc_html__( 'No order found for this order number or tracking code.', 'shipsync' ),
				array( 'status' => 404 )
			);
		}

		$order_service = $this->get_order_service();
		$tracking_info = $order_service->get_order_tracking( $order );

		// Return only non-PII data.
		return rest_ensure_response(
			array(
				'order_number'    => $order->get_order_number(),
				'status'          => $order->get_status(),
				'courier_service' => $tracking_info['tracking_data']['courier_service'] ?? null,
				'tracking_code'   => $tracking_info['tracking_data']['tracking_code'] ?? null,
				'delivery_status' => $tracking_info['status_data']['status'] ?? null,
			)
		);
	}

	/**
	 * Find a WooCommerce order by tracking code.
	 *
	 * Searches across all courier-specific meta keys.
	 *
	 * @param string $code The tracking code.
	 * @return WC_Order|null
	 */
	private function find_order_by_tracking_code( $code ) {
		$meta_keys = array(
			ShipSync_Meta_Keys::STEADFAST_TRACKING_CODE,
			ShipSync_Meta_Keys::PATHAO_TRACKING_ID,
			ShipSync_Meta_Keys::REDX_TRACKING_ID,
		);

		foreach ( $meta_keys as $meta_key ) {
			$orders = wc_get_orders(
				array(
					'meta_key'   => $meta_key,
					'meta_value' => $code,
					'limit'      => 1,
					'return'     => 'objects',
				)
			);

			if ( ! empty( $orders ) ) {
				return reset( $orders );
			}
		}

		return null;
	}

	/**
	 * Find a WooCommerce order by order number.
	 *
	 * Uses multiple lookup strategies for compatibility with
	 * custom order number plugins and default WooCommerce behavior.
	 *
	 * @param string $code The order number or order key.
	 * @return WC_Order|null
	 */
	private function find_order_by_order_number( $code ) {
		// Try by order key.
		$order_id = wc_get_order_id_by_order_key( $code );
		if ( $order_id ) {
			$order = wc_get_order( $order_id );
			if ( $order ) {
				return $order;
			}
		}

		// Try by _order_number meta (custom order number plugins).
		$orders = wc_get_orders(
			array(
				'meta_key'   => '_order_number',
				'meta_value' => $code,
				'limit'      => 1,
				'return'     => 'objects',
			)
		);

		if ( ! empty( $orders ) ) {
			return reset( $orders );
		}

		// Fallback: wc_get_order_id_by_order_number (WooCommerce 8.x+).
		if ( function_exists( 'wc_get_order_id_by_order_number' ) ) {
			$order_id = wc_get_order_id_by_order_number( $code );
			if ( $order_id ) {
				$order = wc_get_order( $order_id );
				if ( $order ) {
					return $order;
				}
			}
		}

		return null;
	}

	/**
	 * Check rate limit for the current IP.
	 *
	 * @return true|WP_Error
	 */
	private function check_rate_limit() {
		$ip            = $this->get_client_ip();
		$transient_key = 'shipsync_rate_' . md5( $ip );
		$requests      = get_transient( $transient_key );

		if ( false === $requests ) {
			set_transient( $transient_key, 1, ShipSync_Defaults::RATE_LIMIT_WINDOW );
			return true;
		}

		if ( $requests >= ShipSync_Defaults::RATE_LIMIT_MAX_REQUESTS ) {
			return new WP_Error(
				'shipsync_rest_rate_limit',
				esc_html__( 'Rate limit exceeded. Please try again later.', 'shipsync' ),
				array( 'status' => 429 )
			);
		}

		set_transient( $transient_key, $requests + 1, ShipSync_Defaults::RATE_LIMIT_WINDOW );
		return true;
	}

	/**
	 * Get the client IP address.
	 *
	 * @return string
	 */
	private function get_client_ip() {
		$ip = '';

		if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
		} elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			// Use the first IP in the chain.
			$ips = explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
			$ip  = trim( $ips[0] );
		} elseif ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		}

		return $ip;
	}
}
