<?php
/**
 * Orders REST API Controller
 *
 * @package ShipSync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for order operations.
 */
class ShipSync_Orders_Controller extends ShipSync_Base_Controller {

	/**
	 * Route base.
	 *
	 * @var string
	 */
	protected $rest_base = 'orders';

	/**
	 * Register routes.
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base,
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_items' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
					'args'                => $this->get_collection_params(),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/stats',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_stats' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<id>[\d]+)',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_item' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
					'args'                => array(
						'id' => array(
							'required'          => true,
							'validate_callback' => function ( $param ) {
								return is_numeric( $param );
							},
						),
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<id>[\d]+)/status',
			array(
				array(
					'methods'             => 'PATCH',
					'callback'            => array( $this, 'update_status' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
					'args'                => array(
						'id' => array(
							'required'          => true,
							'validate_callback' => function ( $param ) {
								return is_numeric( $param );
							},
						),
						'status' => array(
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
							'validate_callback' => function ( $param ) {
								return ShipSync_Order_Status::is_valid( $param );
							},
						),
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<id>[\d]+)/ship',
			array(
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'ship_order' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
					'args'                => array(
						'id' => array(
							'required'          => true,
							'validate_callback' => function ( $param ) {
								return is_numeric( $param );
							},
						),
						'courier_id' => array(
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
						),
					),
				),
			)
		);
	}

	/**
	 * Get a paginated list of orders.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		$order_service = $this->get_order_service();

		$args = array(
			'status_filter' => sanitize_text_field( $request->get_param( 'status' ) ?: 'all' ),
			'search'        => sanitize_text_field( $request->get_param( 'search' ) ?: '' ),
			'paged'         => absint( $request->get_param( 'page' ) ?: 1 ),
			'per_page'      => absint( $request->get_param( 'per_page' ) ?: ShipSync_Defaults::ORDERS_PER_PAGE ),
			'orderby'       => sanitize_text_field( $request->get_param( 'orderby' ) ?: 'date' ),
			'order'         => sanitize_text_field( $request->get_param( 'order' ) ?: 'DESC' ),
		);

		$orders = $order_service->get_filtered_orders( $args );
		$total  = $order_service->get_filtered_orders_count( $args );

		$data = array();
		foreach ( $orders as $order ) {
			$formatted = $order_service->format_order_for_display( $order );
			if ( $formatted ) {
				$data[] = $formatted;
			}
		}

		$response = rest_ensure_response( $data );
		$response->header( 'X-WP-Total', $total );
		$response->header( 'X-WP-TotalPages', ceil( $total / $args['per_page'] ) );

		return $response;
	}

	/**
	 * Get order statistics.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response
	 */
	public function get_stats( $request ) {
		$order_service = $this->get_order_service();

		return rest_ensure_response( $order_service->get_statistics() );
	}

	/**
	 * Get a single order.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( $request ) {
		$order = wc_get_order( absint( $request['id'] ) );

		if ( ! $order ) {
			return new WP_Error(
				'shipsync_rest_order_not_found',
				esc_html__( 'Order not found.', 'shipsync' ),
				array( 'status' => 404 )
			);
		}

		$order_service = $this->get_order_service();

		return rest_ensure_response( $order_service->format_order_for_display( $order ) );
	}

	/**
	 * Update an order's WooCommerce status.
	 *
	 * When status is "out-shipping", auto-sends to courier if applicable.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function update_status( $request ) {
		$order_id = absint( $request['id'] );
		$status   = sanitize_text_field( $request['status'] );

		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return new WP_Error(
				'shipsync_rest_order_not_found',
				esc_html__( 'Order not found.', 'shipsync' ),
				array( 'status' => 404 )
			);
		}

		global $wpdb;
		$wpdb->query( 'START TRANSACTION' );

		try {
			if ( ShipSync_Order_Status::OUT_SHIPPING === $status ) {
				return $this->handle_out_shipping_status( $order, $status, $wpdb );
			}

			/* translators: %s: new order status */
			$order->set_status( $status, __( 'Status changed via ShipSync', 'shipsync' ) );
			$order->save();
			$wpdb->query( 'COMMIT' );

			return rest_ensure_response(
				array(
					'message'        => esc_html__( 'Order status updated successfully!', 'shipsync' ),
					'order_id'       => $order_id,
					'status'         => $status,
					'courier_action' => 'none',
				)
			);
		} catch ( \Exception $e ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error(
				'shipsync_rest_update_failed',
				esc_html__( 'Error updating order: ', 'shipsync' ) . $e->getMessage(),
				array( 'status' => 500 )
			);
		}
	}

	/**
	 * Handle the out-shipping status transition with courier auto-send logic.
	 *
	 * @param WC_Order $order  The WooCommerce order.
	 * @param string   $status The target status.
	 * @param wpdb     $wpdb   The database instance.
	 * @return WP_REST_Response|WP_Error
	 */
	private function handle_out_shipping_status( $order, $status, $wpdb ) {
		$courier_manager  = $this->get_courier_manager();
		$enabled_couriers = $courier_manager->get_enabled_couriers();
		$order_id         = $order->get_id();

		if ( empty( $enabled_couriers ) ) {
			$order->set_status( $status, esc_html__( 'Status changed to Out for Shipping', 'shipsync' ) );
			$order->save();
			$wpdb->query( 'COMMIT' );

			return rest_ensure_response(
				array(
					'message'        => esc_html__( 'Order status updated successfully!', 'shipsync' ),
					'order_id'       => $order_id,
					'status'         => $status,
					'courier_action' => 'none',
				)
			);
		}

		if ( 1 === count( $enabled_couriers ) ) {
			$courier = reset( $enabled_couriers );
			return $this->send_order_to_courier( $order, $courier, $status, $wpdb, 'auto_sent' );
		}

		// Multiple couriers — check for a default.
		$settings           = get_option( ShipSync_Options::SETTINGS, array() );
		$default_courier_id = isset( $settings['default_courier'] ) ? $settings['default_courier'] : '';

		if ( $default_courier_id && isset( $enabled_couriers[ $default_courier_id ] ) ) {
			$courier = $enabled_couriers[ $default_courier_id ];
			return $this->send_order_to_courier( $order, $courier, $status, $wpdb, 'default_sent' );
		}

		// No default — client must select a courier.
		$wpdb->query( 'ROLLBACK' );

		$courier_list = array();
		foreach ( $enabled_couriers as $courier ) {
			$courier_list[] = array(
				'id'   => $courier->get_id(),
				'name' => $courier->get_name(),
			);
		}

		return rest_ensure_response(
			array(
				'message'        => esc_html__( 'Please select a courier service', 'shipsync' ),
				'order_id'       => $order_id,
				'status'         => $status,
				'courier_action' => 'select_required',
				'couriers'       => $courier_list,
			)
		);
	}

	/**
	 * Send an order to a specific courier and update its status.
	 *
	 * @param WC_Order                 $order          The WooCommerce order.
	 * @param ShipSync_Abstract_Courier $courier        The courier instance.
	 * @param string                   $status         The target status.
	 * @param wpdb                     $wpdb           The database instance.
	 * @param string                   $courier_action The action label for the response.
	 * @return WP_REST_Response|WP_Error
	 */
	private function send_order_to_courier( $order, $courier, $status, $wpdb, $courier_action ) {
		$result = $courier->create_order( $order, array() );

		if ( $result['success'] ) {
			$order->set_status( $status, esc_html__( 'Status changed to Out for Shipping', 'shipsync' ) );
			$order->save();
			$wpdb->query( 'COMMIT' );

			return rest_ensure_response(
				array(
					'message'        => esc_html__( 'Order sent to courier and status updated!', 'shipsync' ),
					'order_id'       => $order->get_id(),
					'status'         => $status,
					'courier_action' => $courier_action,
					'courier_name'   => $courier->get_name(),
				)
			);
		}

		$wpdb->query( 'ROLLBACK' );
		return new WP_Error(
			'shipsync_rest_courier_failed',
			esc_html__( 'Failed to send to courier: ', 'shipsync' ) . $result['message'],
			array( 'status' => 500 )
		);
	}

	/**
	 * Ship an order to a selected courier.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function ship_order( $request ) {
		$order_id   = absint( $request['id'] );
		$courier_id = sanitize_text_field( $request['courier_id'] );

		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return new WP_Error(
				'shipsync_rest_order_not_found',
				esc_html__( 'Order not found.', 'shipsync' ),
				array( 'status' => 404 )
			);
		}

		$courier_manager = $this->get_courier_manager();
		$courier         = $courier_manager->get_courier( $courier_id );

		if ( ! $courier || ! $courier->is_enabled() ) {
			return new WP_Error(
				'shipsync_rest_invalid_courier',
				esc_html__( 'Invalid courier service.', 'shipsync' ),
				array( 'status' => 400 )
			);
		}

		global $wpdb;
		$wpdb->query( 'START TRANSACTION' );

		try {
			$result = $courier->create_order( $order, array() );

			if ( $result['success'] ) {
				$order->set_status(
					ShipSync_Order_Status::OUT_SHIPPING,
					esc_html__( 'Status changed to Out for Shipping', 'shipsync' )
				);
				$order->save();
				$wpdb->query( 'COMMIT' );

				return rest_ensure_response(
					array(
						'message'      => esc_html__( 'Order sent to courier and status updated!', 'shipsync' ),
						'order_id'     => $order_id,
						'courier_name' => $courier->get_name(),
					)
				);
			}

			$wpdb->query( 'ROLLBACK' );
			return new WP_Error(
				'shipsync_rest_courier_failed',
				esc_html__( 'Failed to send to courier: ', 'shipsync' ) . $result['message'],
				array( 'status' => 500 )
			);
		} catch ( \Exception $e ) {
			$wpdb->query( 'ROLLBACK' );
			return new WP_Error(
				'shipsync_rest_ship_failed',
				esc_html__( 'Error sending to courier: ', 'shipsync' ) . $e->getMessage(),
				array( 'status' => 500 )
			);
		}
	}

	/**
	 * Get the query params for collections.
	 *
	 * @return array
	 */
	public function get_collection_params() {
		return array(
			'page'     => array(
				'description'       => esc_html__( 'Current page of the collection.', 'shipsync' ),
				'type'              => 'integer',
				'default'           => 1,
				'minimum'           => 1,
				'sanitize_callback' => 'absint',
			),
			'per_page' => array(
				'description'       => esc_html__( 'Maximum number of items per page.', 'shipsync' ),
				'type'              => 'integer',
				'default'           => ShipSync_Defaults::ORDERS_PER_PAGE,
				'minimum'           => 1,
				'maximum'           => 100,
				'sanitize_callback' => 'absint',
			),
			'status'   => array(
				'description'       => esc_html__( 'Filter by order status.', 'shipsync' ),
				'type'              => 'string',
				'default'           => 'all',
				'sanitize_callback' => 'sanitize_text_field',
			),
			'search'   => array(
				'description'       => esc_html__( 'Search orders.', 'shipsync' ),
				'type'              => 'string',
				'sanitize_callback' => 'sanitize_text_field',
			),
			'orderby'  => array(
				'description'       => esc_html__( 'Sort collection by attribute.', 'shipsync' ),
				'type'              => 'string',
				'default'           => 'date',
				'sanitize_callback' => 'sanitize_text_field',
			),
			'order'    => array(
				'description'       => esc_html__( 'Order sort attribute ascending or descending.', 'shipsync' ),
				'type'              => 'string',
				'default'           => 'DESC',
				'enum'              => array( 'ASC', 'DESC' ),
				'sanitize_callback' => 'sanitize_text_field',
			),
		);
	}
}
