<?php
/**
 * Uninstall script for ShipSync
 *
 * This file is executed when the plugin is deleted from WordPress.
 * It removes all plugin data including database tables, options, and order meta.
 */

// If uninstall not called from WordPress, then exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Remove database tables
global $wpdb;

// Use esc_sql for table name to prevent SQL injection
$couriers_table = $wpdb->prefix . 'ocm_couriers';
$wpdb->query("DROP TABLE IF EXISTS " . esc_sql($couriers_table));

// Remove plugin options (both new shipsync_* and legacy ocm_*)
$options_to_delete = array(
    'ocm_version',
    'ocm_settings',
    'ocm_courier_settings',
    'ocm_enable_courier_logs',
    'ocm_enable_webhook_logs',
    'ocm_webhook_auth_enabled',
    'ocm_webhook_auth_token',
    'ocm_webhook_auth_method',
    'shipsync_version',
    'shipsync_settings',
);

foreach ($options_to_delete as $option) {
    delete_option($option);
}

// Remove transients
delete_transient('shipsync_needs_table_creation');
delete_transient('ocm_webhook_logs');

// Remove any scheduled hooks
wp_clear_scheduled_hook('ocm_cleanup_expired_orders');

// Remove courier meta from WooCommerce orders (HPOS-compatible)
if (function_exists('wc_get_orders')) {
    $meta_keys_to_clean = array(
        '_ocm_courier_id',
        '_shipsync_courier_id',
        '_shipsync_courier_service',
        '_shipsync_courier_service_from_checkout',
    );

    foreach ($meta_keys_to_clean as $meta_key) {
        $orders = wc_get_orders(array(
            'meta_key'   => $meta_key,
            'return'     => 'ids',
            'limit'      => -1,
        ));

        foreach ($orders as $order_id) {
            $order = wc_get_order($order_id);
            if ($order) {
                $order->delete_meta_data($meta_key);
                $order->save();
            }
        }
    }
}
