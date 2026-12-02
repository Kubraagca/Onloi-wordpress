<?php
// Run with: wp eval-file tests/verify-content.php --allow-root
wp_set_current_user( 1 );
$content = new \OnloiB2B\Admin\Content();
$content->register();
do_action( 'admin_menu' );
ob_start();
$content->page();
$admin_html = ob_get_clean();
if ( false === strpos( $admin_html, 'Portal İçerikleri' ) ) { WP_CLI::error( 'Portal content management did not render.' ); }

$user = get_user_by( 'login', 'demo_partner' );
wp_set_current_user( $user->ID );
$portal_html = do_shortcode( '[onloi_b2b_portal]' );
if ( false === strpos( $portal_html, 'Bu Ayın Odağı' ) || false === strpos( $portal_html, 'Demo Seri' ) ) { WP_CLI::error( 'Targeted portal content did not render.' ); }
WP_CLI::success( 'Manual content management and targeted portal dashboard rendered.' );
