<?php
/**
 * Webhook REST API Controller
 *
 * @package ShipSync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for courier webhook endpoints under the new namespace.
 *
 * The old /ocm/v1/webhook/{courier} endpoint remains functional via
 * ShipSync_Courier_Webhook — this provides /shipsync/v1/webhook/{courier}.
 */
class ShipSync_Webhook_Controller extends ShipSync_Base_Controller {

	/**
	 * Route base.
	 *
	 * @var string
	 */
	protected $rest_base = 'webhook';

	/**
	 * Register routes.
	 */
	public function register_routes() {
		register_rest_route(
			$this->namespace,
			'/' . $this->rest_base . '/(?P<courier>[a-zA-Z0-9_-]+)',
			array(
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'handle_webhook' ),
					'permission_callback' => array( $this, 'verify_webhook' ),
					'args'                => array(
						'courier' => array(
							'required'          => true,
							'sanitize_callback' => 'sanitize_text_field',
						),
					),
				),
			)
		);
	}

	/**
	 * Verify webhook authentication.
	 *
	 * Delegates to the existing ShipSync_Courier_Webhook authentication logic.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return bool|WP_Error
	 */
	public function verify_webhook( $request ) {
		$webhook_handler = new ShipSync_Courier_Webhook();
		return $webhook_handler->verify_webhook_authentication( $request );
	}

	/**
	 * Process an incoming webhook.
	 *
	 * Delegates to the existing ShipSync_Courier_Webhook processing logic.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function handle_webhook( $request ) {
		$webhook_handler = new ShipSync_Courier_Webhook();
		return $webhook_handler->process_webhook( $request );
	}
}
