<?php
// Run with: wp eval-file tests/verify-parasut-foundation.php --allow-root
wp_set_current_user( 1 );
$admin = new \OnloiB2B\Admin\Parasut();
$admin->register();
do_action( 'admin_menu' );
ob_start();
$admin->page();
$html = ob_get_clean();
if ( false === strpos( $html, 'Paraşüt Fatura Entegrasyonu' ) || false === strpos( $html, 'Redirect URL' ) ) { WP_CLI::error( 'Paraşüt settings page did not render.' ); }
if ( false === strpos( \OnloiB2B\Integrations\Parasut\Settings::callback_url(), '/wp-json/onloi-b2b/v1/parasut/callback' ) ) { WP_CLI::error( 'Paraşüt callback URL is invalid.' ); }
WP_CLI::success( 'Paraşüt OAuth foundation and settings page rendered.' );
