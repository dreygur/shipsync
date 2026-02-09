<?php
/**
 * Couriers REST API Controller
 *
 * @package ShipSync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for courier operations.
 */
class ShipSync_Couriers_Controller extends ShipSync_Base_Controller {

	/**
	 * Route base.
	 *
	 * @var string
	 */
	protected $rest_base = 'couriers';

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
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<slug>[a-zA-Z0-9_-]+)',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_item' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
					'args'                => array(
						'slug' => array(
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
						),
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<slug>[a-zA-Z0-9_-]+)/test',
			array(
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'test_connection' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
					'args'                => array(
						'slug' => array(
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
						),
					),
				),
			)
		);

		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<slug>[a-zA-Z0-9_-]+)/balance',
			array(
				array(
					'methods'             => WP_REST_Server::READABLE,
					'callback'            => array( $this, 'get_balance' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
					'args'                => array(
						'slug' => array(
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
						),
					),
				),
			)
		);
	}

	/**
	 * Get all registered couriers.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		$courier_manager = $this->get_courier_manager();
		$couriers        = $courier_manager->get_couriers();

		$data = array();
		foreach ( $couriers as $courier ) {
			$data[] = $this->format_courier( $courier );
		}

		return rest_ensure_response( $data );
	}

	/**
	 * Get a single courier by slug.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_item( $request ) {
		$courier = $this->get_courier_or_error( $request['slug'] );

		if ( is_wp_error( $courier ) ) {
			return $courier;
		}

		$data = $this->format_courier( $courier );

		// Include settings fields for single courier view.
		$data['settings_fields'] = $courier->get_settings_fields();

		return rest_ensure_response( $data );
	}

	/**
	 * Test courier API connection.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function test_connection( $request ) {
		$courier = $this->get_courier_or_error( $request['slug'] );

		if ( is_wp_error( $courier ) ) {
			return $courier;
		}

		$result = $courier->validate_credentials();

		if ( true === $result ) {
			return rest_ensure_response(
				array(
					'success' => true,
					'message' => esc_html__( 'Connection successful!', 'shipsync' ),
				)
			);
		}

		$message = is_wp_error( $result ) ? $result->get_error_message() : esc_html__( 'Connection failed.', 'shipsync' );

		return rest_ensure_response(
			array(
				'success' => false,
				'message' => $message,
			)
		);
	}

	/**
	 * Get courier account balance.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function get_balance( $request ) {
		$courier = $this->get_courier_or_error( $request['slug'] );

		if ( is_wp_error( $courier ) ) {
			return $courier;
		}

		$result = $courier->get_balance();

		return rest_ensure_response( $result );
	}

	/**
	 * Get a courier by slug or return a WP_Error.
	 *
	 * @param string $slug The courier slug/ID.
	 * @return ShipSync_Abstract_Courier|WP_Error
	 */
	private function get_courier_or_error( $slug ) {
		$courier_manager = $this->get_courier_manager();
		$courier         = $courier_manager->get_courier( $slug );

		if ( ! $courier ) {
			return new WP_Error(
				'shipsync_rest_courier_not_found',
				esc_html__( 'Courier not found.', 'shipsync' ),
				array( 'status' => 404 )
			);
		}

		return $courier;
	}

	/**
	 * Format a courier object for API response.
	 *
	 * @param ShipSync_Abstract_Courier $courier The courier instance.
	 * @return array
	 */
	private function format_courier( $courier ) {
		return array(
			'id'      => $courier->get_id(),
			'name'    => $courier->get_name(),
			'enabled' => $courier->is_enabled(),
		);
	}
}
