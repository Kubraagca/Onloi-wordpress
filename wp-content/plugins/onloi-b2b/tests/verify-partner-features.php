<?php
// Run with: wp eval-file tests/verify-partner-features.php --allow-root
$user = get_user_by( 'login', 'demo_partner' );
if ( ! $user ) { WP_CLI::error( 'Synthetic demo partner is missing.' ); }
wp_set_current_user( $user->ID );
$html = do_shortcode( '[onloi_b2b_portal]' );
foreach ( array( 'Bonuslarım', 'Fiyat Listeleri', 'Sipariş Talebi Oluştur', 'Tanımlı İndirim', 'Bonus Bakiyesi' ) as $label ) {
	if ( false === strpos( $html, $label ) ) { WP_CLI::error( 'Missing partner feature: ' . $label ); }
}
WP_CLI::success( 'Partner dashboard includes bonus, price list and request navigation.' );
