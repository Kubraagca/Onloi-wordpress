<?php
// Run with: wp eval-file tests/verify-records.php --allow-root
wp_set_current_user( 1 );
$records = new \OnloiB2B\Admin\Records();
$records->register();
do_action( 'admin_menu' );
ob_start();
$records->page();
$html = ob_get_clean();
if ( false === strpos( $html, 'Manuel Fatura ve Alım Kaydı' ) ) { WP_CLI::error( 'Manual records page did not render.' ); }
WP_CLI::success( 'Manual invoice and purchase record management rendered.' );
