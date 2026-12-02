<?php
namespace OnloiB2B;

use OnloiB2B\Admin\Admin;
use OnloiB2B\Admin\Commercial;
use OnloiB2B\Admin\Content;
use OnloiB2B\Admin\Parasut;
use OnloiB2B\Admin\Products;
use OnloiB2B\Admin\PriceLists;
use OnloiB2B\Admin\Records;
use OnloiB2B\Admin\Templates;
use OnloiB2B\Frontend\Portal;
use OnloiB2B\Frontend\Access;
use OnloiB2B\Infrastructure\Installer;
use OnloiB2B\Integrations\Parasut\OAuth;
use OnloiB2B\Integrations\ContactForm7Bridge;
use OnloiB2B\Elementor\Manager as ElementorManager;

defined( 'ABSPATH' ) || exit;

final class Plugin {
	private static ?Plugin $instance = null;

	public static function instance(): Plugin {
		return self::$instance ??= new self();
	}

	public function boot(): void {
		if ( version_compare( PHP_VERSION, '8.3', '<' ) ) {
			add_action( 'admin_notices', array( $this, 'php_notice' ) );
			return;
		}

		$installer = new Installer();
		// Upgrade checks perform a database/table inspection. They are only
		// needed in admin or cron maintenance requests, not public page views.
		if ( is_admin() || wp_doing_cron() ) {
			$installer->maybe_upgrade();
		}
		// Page creation and Elementor layout repair are maintenance tasks.
		// They are not needed while public pages are being rendered.
		if ( is_admin() ) {
			$installer->ensure_pages();
		}
		if ( defined( 'ONLOI_B2B_SEED_DATA' ) && ONLOI_B2B_SEED_DATA && ! get_user_by( 'login', 'demo_partner' ) ) {
			( new \OnloiB2B\Infrastructure\Seeder() )->seed();
		}
		( new Portal() )->register();
		( new ElementorManager() )->register();
		( new ContactForm7Bridge() )->register();
		( new Access() )->register();
		( new Products() )->register();
		( new PriceLists() )->register();
		( new Content() )->register();
		( new Templates() )->register();
		( new OAuth() )->register();
		if ( is_admin() ) {
			( new Admin() )->register();
			( new Commercial() )->register();
			( new Parasut() )->register();
			( new Records() )->register();
		}
	}

	public function php_notice(): void {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Onloi B2B Partner Portal requires PHP 8.3 or newer.', 'onloi-b2b' ) . '</p></div>';
	}
}
