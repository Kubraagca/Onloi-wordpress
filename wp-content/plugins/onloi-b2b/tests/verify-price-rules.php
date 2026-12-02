<?php
// Run with the Local PHP binary: php tests/verify-price-rules.php
require dirname( __DIR__, 4 ) . '/wp-load.php';

do_action( 'init' );

global $wpdb;
$table = $wpdb->prefix . 'onloi_b2b_price_rules';
if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table ) ) !== $table ) {
	fwrite( STDERR, "B2B price rules table was not installed.\n" );
	exit( 1 );
}

$discount = \OnloiB2B\Support\PriceRules::calculate( 100.0, (object) array( 'pricing_mode' => 'discount', 'pricing_value' => 15 ) );
$fixed    = \OnloiB2B\Support\PriceRules::calculate( 100.0, (object) array( 'pricing_mode' => 'fixed', 'pricing_value' => 72.5 ) );
if ( 85.0 !== $discount['price'] || 72.5 !== $fixed['price'] || 27.5 !== $fixed['discount_rate'] ) {
	fwrite( STDERR, "B2B price rule calculation is invalid.\n" );
	exit( 1 );
}

echo "B2B price rules installed and calculated successfully.\n";
