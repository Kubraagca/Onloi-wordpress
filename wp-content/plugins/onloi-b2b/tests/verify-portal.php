<?php
// Run with: wp eval-file tests/verify-portal.php --allow-root
$user = get_user_by( 'login', 'demo_partner' );
if ( ! $user ) {
	WP_CLI::error( 'Synthetic demo partner is missing.' );
}
wp_set_current_user( $user->ID );
$html = do_shortcode( '[onloi_b2b_portal]' );

if ( false === strpos( $html, 'hoş geldiniz' ) || false === strpos( $html, 'Demo Yetkili Satıcı A.Ş.' ) ) {
	WP_CLI::error( 'Approved partner portal did not render expected customer data.' );
}

WP_CLI::success( 'Approved partner portal rendered expected customer data.' );
