<?php
/**
 * Base REST API Controller
 *
 * @package ShipSync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Base controller for all ShipSync REST API endpoints.
 */
class ShipSync_Base_Controller extends WP_REST_Controller {

	/**
	 * API namespace.
	 *
	 * @var string
	 */
	protected $namespace = 'shipsync/v1';

	/**
	 * Order service instance.
	 *
	 * @var ShipSync_Order_Service|null
	 */
	private $order_service = null;

	/**
	 * Courier manager instance.
	 *
	 * @var ShipSync_Courier_Manager|null
	 */
	private $courier_manager = null;

	/**
	 * Get the order service.
	 *
	 * @return ShipSync_Order_Service
	 */
	protected function get_order_service() {
		if ( null === $this->order_service ) {
			$this->order_service = new ShipSync_Order_Service();
		}
		return $this->order_service;
	}

	/**
	 * Get the courier manager.
	 *
	 * @return ShipSync_Courier_Manager
	 */
	protected function get_courier_manager() {
		if ( null === $this->courier_manager ) {
			$this->courier_manager = ShipSync_Courier_Manager::instance();
		}
		return $this->courier_manager;
	}

	/**
	 * Permission check for admin endpoints.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return bool|WP_Error
	 */
	public function admin_permissions_check( $request ) {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			return new WP_Error(
				'shipsync_rest_forbidden',
				esc_html__( 'You do not have permission to access this resource.', 'shipsync' ),
				array( 'status' => 403 )
			);
		}
		return true;
	}
}
