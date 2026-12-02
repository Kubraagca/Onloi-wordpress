<?php
// Run with: wp eval-file tests/verify-partner-navigation.php --allow-root
$user = get_user_by( 'login', 'demo_partner' );
wp_set_current_user( $user->ID );
$html = do_shortcode( '[onloi_b2b_portal]' );
foreach ( array( 'Sipariş Talebi Oluştur', 'Siparişlerim', 'Alım Geçmişim', 'Faturalarım', 'Fiyat Listeleri', 'Sözleşmelerim', 'Profilim' ) as $label ) {
	if ( false === strpos( $html, $label ) ) { WP_CLI::error( 'Missing partner navigation item: ' . $label ); }
}
WP_CLI::success( 'Partner navigation rendered for the approved customer.' );
