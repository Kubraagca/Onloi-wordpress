<?php
// Run with: wp eval-file tests/verify-commercial.php --allow-root
wp_set_current_user( 1 );
$commercial = new \OnloiB2B\Admin\Commercial();
$commercial->register();
do_action( 'admin_menu' );

ob_start();
$commercial->page();
$html = ob_get_clean();
if ( false === strpos( $html, 'B2B Fiyatlandırma' ) ) {
	WP_CLI::error( 'Commercial admin page did not render.' );
}

$overview = \OnloiB2B\Support\CustomerCommercialData::overview( 1 );
if ( ! array_key_exists( 'discount_rate', $overview ) || ! array_key_exists( 'bonus_balance', $overview ) ) {
	WP_CLI::error( 'Commercial overview shape is invalid.' );
}

WP_CLI::success( 'Commercial management and overview rendered.' );
