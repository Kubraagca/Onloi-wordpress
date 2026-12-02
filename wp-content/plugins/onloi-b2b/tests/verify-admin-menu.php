<?php
// Run with: wp eval-file tests/verify-admin-menu.php --allow-root
wp_set_current_user( 1 );
$admin = new \OnloiB2B\Admin\Admin();
$admin->register();
do_action( 'admin_menu' );

global $menu;
foreach ( $menu as $item ) {
	if ( isset( $item[2] ) && 'onloi-b2b' === $item[2] ) {
		ob_start();
		$admin->dashboard();
		$html = ob_get_clean();
		if ( false === strpos( $html, 'B2B altyapısı etkin.' ) ) {
			WP_CLI::error( 'B2B Partner Portal dashboard did not render.' );
		}
		WP_CLI::success( 'B2B Partner Portal admin menu and dashboard rendered.' );
		return;
	}
}

WP_CLI::error( 'B2B Partner Portal admin menu was not registered.' );
