<?php
/**
 * ShipSync Database Seeder
 *
 * Run via WP-CLI:
 *   wp eval-file wp-content/plugins/shipsync/seed.php --allow-root
 *
 * Creates sample products, orders with various statuses,
 * and courier tracking meta for testing the admin SPA.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

WP_CLI::log( '--- ShipSync Database Seeder ---' );

// ─── 1. Create sample products ───────────────────────────────────────────────

$product_data = array(
	array( 'name' => 'Jamdani Saree',          'price' => 4500,  'sku' => 'SS-JAMDANI-001' ),
	array( 'name' => 'Panjabi (Cotton)',        'price' => 1200,  'sku' => 'SS-PANJABI-001' ),
	array( 'name' => 'Leather Wallet',          'price' => 850,   'sku' => 'SS-WALLET-001' ),
	array( 'name' => 'Nokshi Kantha',           'price' => 2200,  'sku' => 'SS-KANTHA-001' ),
	array( 'name' => 'Muslin Scarf',            'price' => 1800,  'sku' => 'SS-MUSLIN-001' ),
	array( 'name' => 'Handloom Lungi',          'price' => 650,   'sku' => 'SS-LUNGI-001' ),
	array( 'name' => 'Clay Pottery Set',        'price' => 1500,  'sku' => 'SS-CLAY-001' ),
	array( 'name' => 'Brass Showpiece',         'price' => 3200,  'sku' => 'SS-BRASS-001' ),
	array( 'name' => 'Jute Bag (Tote)',         'price' => 450,   'sku' => 'SS-JUTE-001' ),
	array( 'name' => 'Silk Kurta',              'price' => 2800,  'sku' => 'SS-KURTA-001' ),
);

$product_ids = array();

foreach ( $product_data as $pd ) {
	$existing = wc_get_product_id_by_sku( $pd['sku'] );
	if ( $existing ) {
		$product_ids[] = $existing;
		WP_CLI::log( "  Product exists: {$pd['name']} (#{$existing})" );
		continue;
	}

	$product = new WC_Product_Simple();
	$product->set_name( $pd['name'] );
	$product->set_regular_price( $pd['price'] );
	$product->set_sku( $pd['sku'] );
	$product->set_status( 'publish' );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 50 );
	$product->save();
	$product_ids[] = $product->get_id();
	WP_CLI::log( "  Created product: {$pd['name']} (#{$product->get_id()})" );
}

WP_CLI::success( count( $product_ids ) . ' products ready.' );

// ─── 2. Sample customer data ─────────────────────────────────────────────────

$customers = array(
	array(
		'first' => 'Rahim',   'last' => 'Uddin',
		'email' => 'rahim@example.com',   'phone' => '01711000001',
		'addr1' => 'House 12, Road 5', 'city' => 'Dhaka', 'post' => '1205', 'area' => 'Dhanmondi',
	),
	array(
		'first' => 'Fatema',  'last' => 'Akter',
		'email' => 'fatema@example.com',  'phone' => '01812000002',
		'addr1' => '45/A Agrabad C/A', 'city' => 'Chittagong', 'post' => '4100', 'area' => 'Agrabad',
	),
	array(
		'first' => 'Kamal',   'last' => 'Hossain',
		'email' => 'kamal@example.com',   'phone' => '01913000003',
		'addr1' => 'Sonadanga, 2nd Phase', 'city' => 'Khulna', 'post' => '9100', 'area' => 'Sonadanga',
	),
	array(
		'first' => 'Nasima',  'last' => 'Begum',
		'email' => 'nasima@example.com',  'phone' => '01614000004',
		'addr1' => 'Shaheb Bazar Road', 'city' => 'Rajshahi', 'post' => '6000', 'area' => 'Shaheb Bazar',
	),
	array(
		'first' => 'Arif',    'last' => 'Rahman',
		'email' => 'arif@example.com',    'phone' => '01515000005',
		'addr1' => 'Zinda Bazar', 'city' => 'Sylhet', 'post' => '3100', 'area' => 'Zinda Bazar',
	),
	array(
		'first' => 'Sumaiya', 'last' => 'Islam',
		'email' => 'sumaiya@example.com', 'phone' => '01316000006',
		'addr1' => 'Notun Bazar', 'city' => 'Mymensingh', 'post' => '2200', 'area' => 'Notun Bazar',
	),
	array(
		'first' => 'Tanvir',  'last' => 'Ahmed',
		'email' => 'tanvir@example.com',  'phone' => '01817000007',
		'addr1' => 'Station Road', 'city' => 'Comilla', 'post' => '3500', 'area' => 'Kandirpar',
	),
	array(
		'first' => 'Mitu',    'last' => 'Das',
		'email' => 'mitu@example.com',    'phone' => '01918000008',
		'addr1' => 'College Road', 'city' => 'Rangpur', 'post' => '5400', 'area' => 'Dhap',
	),
);

// ─── 3. Create orders ────────────────────────────────────────────────────────

// Order scenarios — mix of statuses, some with courier tracking, some without
$order_scenarios = array(
	// Orders without courier tracking (standard WC statuses)
	array( 'status' => 'pending',    'courier' => null ),
	array( 'status' => 'pending',    'courier' => null ),
	array( 'status' => 'processing', 'courier' => null ),
	array( 'status' => 'processing', 'courier' => null ),
	array( 'status' => 'processing', 'courier' => null ),
	array( 'status' => 'on-hold',    'courier' => null ),
	array( 'status' => 'on-hold',    'courier' => null ),

	// Orders sent to Steadfast
	array( 'status' => 'processing', 'courier' => 'steadfast', 'delivery_status' => 'in_review' ),
	array( 'status' => 'processing', 'courier' => 'steadfast', 'delivery_status' => 'pending' ),
	array( 'status' => 'processing', 'courier' => 'steadfast', 'delivery_status' => 'pending' ),
	array( 'status' => 'completed',  'courier' => 'steadfast', 'delivery_status' => 'delivered' ),
	array( 'status' => 'completed',  'courier' => 'steadfast', 'delivery_status' => 'delivered' ),
	array( 'status' => 'completed',  'courier' => 'steadfast', 'delivery_status' => 'delivered' ),
	array( 'status' => 'processing', 'courier' => 'steadfast', 'delivery_status' => 'hold' ),
	array( 'status' => 'cancelled',  'courier' => 'steadfast', 'delivery_status' => 'cancelled' ),

	// Orders sent to Pathao
	array( 'status' => 'processing', 'courier' => 'pathao', 'delivery_status' => 'in_review' ),
	array( 'status' => 'processing', 'courier' => 'pathao', 'delivery_status' => 'pending' ),
	array( 'status' => 'completed',  'courier' => 'pathao', 'delivery_status' => 'delivered' ),
	array( 'status' => 'completed',  'courier' => 'pathao', 'delivery_status' => 'delivered' ),
	array( 'status' => 'processing', 'courier' => 'pathao', 'delivery_status' => 'hold' ),
	array( 'status' => 'cancelled',  'courier' => 'pathao', 'delivery_status' => 'cancelled' ),

	// Orders sent to RedX
	array( 'status' => 'processing', 'courier' => 'redx', 'delivery_status' => 'in_review' ),
	array( 'status' => 'processing', 'courier' => 'redx', 'delivery_status' => 'pending' ),
	array( 'status' => 'completed',  'courier' => 'redx', 'delivery_status' => 'delivered' ),
	array( 'status' => 'cancelled',  'courier' => 'redx', 'delivery_status' => 'cancelled' ),

	// A few more plain orders to fill it out
	array( 'status' => 'completed',  'courier' => null ),
	array( 'status' => 'completed',  'courier' => null ),
	array( 'status' => 'refunded',   'courier' => null ),
	array( 'status' => 'failed',     'courier' => null ),
	array( 'status' => 'processing', 'courier' => null ),
);

$created_count    = 0;
$tracking_counter = 1000;

foreach ( $order_scenarios as $i => $scenario ) {
	$cust = $customers[ $i % count( $customers ) ];

	// Pick 1-3 random products
	$num_items    = wp_rand( 1, 3 );
	$chosen_items = array_rand( $product_ids, min( $num_items, count( $product_ids ) ) );
	if ( ! is_array( $chosen_items ) ) {
		$chosen_items = array( $chosen_items );
	}

	$order = wc_create_order();

	// Add products
	foreach ( $chosen_items as $idx ) {
		$product = wc_get_product( $product_ids[ $idx ] );
		if ( $product ) {
			$order->add_product( $product, wp_rand( 1, 2 ) );
		}
	}

	// Set billing address
	$order->set_billing_first_name( $cust['first'] );
	$order->set_billing_last_name( $cust['last'] );
	$order->set_billing_email( $cust['email'] );
	$order->set_billing_phone( $cust['phone'] );
	$order->set_billing_address_1( $cust['addr1'] );
	$order->set_billing_city( $cust['city'] );
	$order->set_billing_postcode( $cust['post'] );
	$order->set_billing_country( 'BD' );

	// Shipping = billing
	$order->set_shipping_first_name( $cust['first'] );
	$order->set_shipping_last_name( $cust['last'] );
	$order->set_shipping_address_1( $cust['addr1'] );
	$order->set_shipping_city( $cust['city'] );
	$order->set_shipping_postcode( $cust['post'] );
	$order->set_shipping_country( 'BD' );

	// Set payment method
	$order->set_payment_method( 'cod' );
	$order->set_payment_method_title( 'Cash on Delivery' );

	$order->calculate_totals();

	// Set status (without triggering emails)
	$order->set_status( $scenario['status'], '', false );

	// Assign courier service preference to some orders
	if ( $scenario['courier'] ) {
		$order->update_meta_data( '_shipsync_courier_service', $scenario['courier'] );
	}

	// Add courier tracking meta
	if ( ! empty( $scenario['courier'] ) ) {
		$tracking_counter++;
		$consignment = 'CN' . str_pad( $tracking_counter, 8, '0', STR_PAD_LEFT );
		$tracking    = strtoupper( substr( $scenario['courier'], 0, 2 ) ) . $tracking_counter;
		$charge      = wp_rand( 60, 180 );

		switch ( $scenario['courier'] ) {
			case 'steadfast':
				$order->update_meta_data( '_steadfast_tracking_code', $tracking );
				$order->update_meta_data( '_steadfast_consignment_id', $consignment );
				$order->update_meta_data( '_steadfast_status', $scenario['delivery_status'] );
				$order->update_meta_data( '_steadfast_delivery_charge', $charge );
				break;

			case 'pathao':
				$order->update_meta_data( '_pathao_tracking_id', $tracking );
				$order->update_meta_data( '_pathao_consignment_id', $consignment );
				$order->update_meta_data( '_pathao_status', $scenario['delivery_status'] );
				$order->update_meta_data( '_pathao_delivery_charge', $charge );
				break;

			case 'redx':
				$order->update_meta_data( '_redx_tracking_id', $tracking );
				$order->update_meta_data( '_redx_status', $scenario['delivery_status'] );
				$order->update_meta_data( '_redx_delivery_fee', $charge );
				break;
		}
	}

	// Randomly assign courier personnel from ocm_couriers table
	if ( wp_rand( 0, 1 ) ) {
		$order->update_meta_data( '_ocm_courier_id', wp_rand( 1, 3 ) );
	}

	$order->save();
	$created_count++;

	$label = $scenario['courier']
		? "[{$scenario['courier']} / {$scenario['delivery_status']}]"
		: "[no courier]";

	WP_CLI::log( sprintf(
		'  Order #%d — %s — %s — BDT %s',
		$order->get_id(),
		$scenario['status'],
		$label,
		number_format( $order->get_total(), 2 )
	) );
}

WP_CLI::success( "{$created_count} orders created." );

// ─── 4. Summary ──────────────────────────────────────────────────────────────

WP_CLI::log( '' );
WP_CLI::log( '=== Seed Summary ===' );
WP_CLI::log( "Products:        " . count( $product_ids ) );
WP_CLI::log( "Orders:          {$created_count}" );
WP_CLI::log( "  - With courier tracking: " . count( array_filter( $order_scenarios, function( $s ) { return ! empty( $s['courier'] ); } ) ) );
WP_CLI::log( "  - Without tracking:      " . count( array_filter( $order_scenarios, function( $s ) { return empty( $s['courier'] ); } ) ) );
WP_CLI::log( '' );
WP_CLI::log( 'Courier breakdown:' );
WP_CLI::log( '  Steadfast: ' . count( array_filter( $order_scenarios, function( $s ) { return ( $s['courier'] ?? '' ) === 'steadfast'; } ) ) );
WP_CLI::log( '  Pathao:    ' . count( array_filter( $order_scenarios, function( $s ) { return ( $s['courier'] ?? '' ) === 'pathao'; } ) ) );
WP_CLI::log( '  RedX:      ' . count( array_filter( $order_scenarios, function( $s ) { return ( $s['courier'] ?? '' ) === 'redx'; } ) ) );
WP_CLI::log( '' );
WP_CLI::success( 'Database seeded. Visit ShipSync admin to test.' );
