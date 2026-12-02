<?php
/**
 * Plugin Name: Onloi B2B Partner Portal
 * Description: Onloi B2B partner portal.
 * Version: 1.0.88
 * Requires at least: 6.5
 * Requires PHP: 8.3
 * Author: Onloi
 * Text Domain: onloi-b2b
 */

defined( 'ABSPATH' ) || exit;

define( 'ONLOI_B2B_VERSION', '1.0.88' );
define( 'ONLOI_B2B_DB_VERSION', '1.3.0' );
define( 'ONLOI_B2B_FILE', __FILE__ );
define( 'ONLOI_B2B_DIR', plugin_dir_path( __FILE__ ) );
define( 'ONLOI_B2B_URL', plugin_dir_url( __FILE__ ) );

// External mail/API requests stay disabled unless explicitly enabled in wp-config.php.
if ( ! defined( 'ONLOI_B2B_ALLOW_EXTERNAL_IO' ) ) {
	define( 'ONLOI_B2B_ALLOW_EXTERNAL_IO', false );
}

require_once ONLOI_B2B_DIR . 'includes/Autoloader.php';

\OnloiB2B\Autoloader::register();

register_activation_hook( __FILE__, array( '\OnloiB2B\Infrastructure\Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( '\OnloiB2B\Infrastructure\Deactivator', 'deactivate' ) );

add_action(
	'init',
	static function (): void {
		\OnloiB2B\Plugin::instance()->boot();
	}
);
