<?php
/**
 * Settings REST API Controller
 *
 * @package ShipSync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * REST controller for plugin settings.
 */
class ShipSync_Settings_Controller extends ShipSync_Base_Controller {

	/**
	 * Route base.
	 *
	 * @var string
	 */
	protected $rest_base = 'settings';

	/**
	 * Allowed general settings keys with their sanitization callbacks.
	 *
	 * @var array
	 */
	private $general_settings_schema = array(
		'orders_per_page'              => 'absint',
		'enable_notifications'         => 'rest_sanitize_boolean',
		'show_courier_on_order_email'  => 'rest_sanitize_boolean',
		'default_courier'              => 'sanitize_text_field',
	);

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
				array(
					'methods'             => WP_REST_Server::CREATABLE,
					'callback'            => array( $this, 'update_items' ),
					'permission_callback' => array( $this, 'admin_permissions_check' ),
				),
			)
		);
	}

	/**
	 * Get all settings.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response
	 */
	public function get_items( $request ) {
		$general_settings = get_option( ShipSync_Options::SETTINGS, array() );
		$courier_settings = get_option( ShipSync_Options::COURIER_SETTINGS, array() );

		// Mask sensitive values in courier settings.
		$masked_courier_settings = $this->mask_secrets( $courier_settings );

		$webhook_settings = array(
			'auth_enabled' => get_option( ShipSync_Options::WEBHOOK_AUTH_ENABLED, false ),
			'auth_method'  => get_option( ShipSync_Options::WEBHOOK_AUTH_METHOD, 'header' ),
			'auth_token'   => $this->mask_token( get_option( ShipSync_Options::WEBHOOK_AUTH_TOKEN, '' ) ),
		);

		$logging_settings = array(
			'enable_courier_logs' => get_option( ShipSync_Options::ENABLE_COURIER_LOGS, false ),
			'enable_webhook_logs' => get_option( ShipSync_Options::ENABLE_WEBHOOK_LOGS, false ),
		);

		return rest_ensure_response(
			array(
				'general'  => $general_settings,
				'couriers' => $masked_courier_settings,
				'webhook'  => $webhook_settings,
				'logging'  => $logging_settings,
			)
		);
	}

	/**
	 * Update settings.
	 *
	 * @param WP_REST_Request $request The request object.
	 * @return WP_REST_Response|WP_Error
	 */
	public function update_items( $request ) {
		$params  = $request->get_json_params();
		$updated = array();

		// Update general settings.
		if ( isset( $params['general'] ) && is_array( $params['general'] ) ) {
			$current  = get_option( ShipSync_Options::SETTINGS, array() );
			$sanitized = $this->sanitize_general_settings( $params['general'], $current );
			update_option( ShipSync_Options::SETTINGS, $sanitized );
			$updated[] = 'general';
		}

		// Update courier settings.
		if ( isset( $params['couriers'] ) && is_array( $params['couriers'] ) ) {
			$current_courier = get_option( ShipSync_Options::COURIER_SETTINGS, array() );
			$sanitized       = $this->sanitize_courier_settings( $params['couriers'], $current_courier );
			update_option( ShipSync_Options::COURIER_SETTINGS, $sanitized );
			$updated[] = 'couriers';
		}

		// Update webhook settings.
		if ( isset( $params['webhook'] ) && is_array( $params['webhook'] ) ) {
			$webhook = $params['webhook'];

			if ( isset( $webhook['auth_enabled'] ) ) {
				update_option( ShipSync_Options::WEBHOOK_AUTH_ENABLED, rest_sanitize_boolean( $webhook['auth_enabled'] ) );
			}
			if ( isset( $webhook['auth_method'] ) ) {
				$allowed_methods = array( 'header', 'bearer', 'query', 'api_token', 'both' );
				$method          = sanitize_text_field( $webhook['auth_method'] );
				if ( in_array( $method, $allowed_methods, true ) ) {
					update_option( ShipSync_Options::WEBHOOK_AUTH_METHOD, $method );
				}
			}
			if ( isset( $webhook['auth_token'] ) ) {
				$token = sanitize_text_field( $webhook['auth_token'] );
				// Only update if not a masked value.
				if ( strpos( $token, '***' ) === false && '' !== $token ) {
					update_option( ShipSync_Options::WEBHOOK_AUTH_TOKEN, $token );
				}
			}
			$updated[] = 'webhook';
		}

		// Update logging settings.
		if ( isset( $params['logging'] ) && is_array( $params['logging'] ) ) {
			$logging = $params['logging'];

			if ( isset( $logging['enable_courier_logs'] ) ) {
				update_option( ShipSync_Options::ENABLE_COURIER_LOGS, rest_sanitize_boolean( $logging['enable_courier_logs'] ) );
			}
			if ( isset( $logging['enable_webhook_logs'] ) ) {
				update_option( ShipSync_Options::ENABLE_WEBHOOK_LOGS, rest_sanitize_boolean( $logging['enable_webhook_logs'] ) );
			}
			$updated[] = 'logging';
		}

		return rest_ensure_response(
			array(
				'message' => esc_html__( 'Settings updated successfully.', 'shipsync' ),
				'updated' => $updated,
			)
		);
	}

	/**
	 * Sanitize general settings using the schema.
	 *
	 * @param array $new_values Incoming settings.
	 * @param array $current    Current saved settings.
	 * @return array
	 */
	private function sanitize_general_settings( $new_values, $current ) {
		$sanitized = $current;

		foreach ( $this->general_settings_schema as $key => $callback ) {
			if ( isset( $new_values[ $key ] ) ) {
				$sanitized[ $key ] = call_user_func( $callback, $new_values[ $key ] );
			}
		}

		return $sanitized;
	}

	/**
	 * Sanitize courier settings.
	 *
	 * Deep-sanitizes all string values. Preserves existing values for masked fields.
	 *
	 * @param array $new_values Incoming courier settings.
	 * @param array $current    Current saved courier settings.
	 * @return array
	 */
	private function sanitize_courier_settings( $new_values, $current ) {
		$sanitized = $current;

		foreach ( $new_values as $courier_id => $settings ) {
			$courier_id = sanitize_text_field( $courier_id );

			if ( ! is_array( $settings ) ) {
				continue;
			}

			if ( ! isset( $sanitized[ $courier_id ] ) ) {
				$sanitized[ $courier_id ] = array();
			}

			foreach ( $settings as $key => $value ) {
				$key = sanitize_text_field( $key );

				// Skip masked values — keep existing.
				if ( is_string( $value ) && strpos( $value, '***' ) !== false ) {
					continue;
				}

				if ( is_bool( $value ) ) {
					$sanitized[ $courier_id ][ $key ] = (bool) $value;
				} elseif ( is_numeric( $value ) ) {
					$sanitized[ $courier_id ][ $key ] = sanitize_text_field( $value );
				} else {
					$sanitized[ $courier_id ][ $key ] = sanitize_text_field( $value );
				}
			}
		}

		return $sanitized;
	}

	/**
	 * Mask sensitive values in courier settings.
	 *
	 * @param array $settings Courier settings array.
	 * @return array
	 */
	private function mask_secrets( $settings ) {
		$sensitive_keys = array( 'api_key', 'secret_key', 'api_secret', 'token', 'access_token', 'password' );

		$masked = array();
		foreach ( $settings as $courier_id => $courier_settings ) {
			$masked[ $courier_id ] = array();

			if ( ! is_array( $courier_settings ) ) {
				continue;
			}

			foreach ( $courier_settings as $key => $value ) {
				if ( in_array( $key, $sensitive_keys, true ) && ! empty( $value ) && is_string( $value ) ) {
					$masked[ $courier_id ][ $key ] = substr( $value, 0, 4 ) . str_repeat( '*', max( 0, strlen( $value ) - 4 ) );
				} else {
					$masked[ $courier_id ][ $key ] = $value;
				}
			}
		}

		return $masked;
	}

	/**
	 * Mask a single token string.
	 *
	 * @param string $token The token to mask.
	 * @return string
	 */
	private function mask_token( $token ) {
		if ( empty( $token ) ) {
			return '';
		}
		return substr( $token, 0, 4 ) . str_repeat( '*', max( 0, strlen( $token ) - 4 ) );
	}
}
