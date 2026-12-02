<?php
namespace OnloiB2B\Elementor;

use OnloiB2B\Elementor\Widgets\ContentSlider;
use OnloiB2B\Elementor\Widgets\PortalBrand;
use OnloiB2B\Elementor\Widgets\PortalNavigation;
use OnloiB2B\Elementor\Widgets\PortalHeader;
use OnloiB2B\Elementor\Widgets\PortalView;
use OnloiB2B\Elementor\Widgets\ProductSlider;
use OnloiB2B\Elementor\Widgets\RequestCatalog;
use OnloiB2B\Elementor\Widgets\StatCard;

defined( 'ABSPATH' ) || exit;

final class Manager {
	public function register(): void {
		if ( did_action( 'elementor/loaded' ) ) { $this->hooks(); } else { add_action( 'elementor/loaded', array( $this, 'hooks' ) ); }
	}

	public function hooks(): void {
		add_action( 'elementor/elements/categories_registered', array( $this, 'category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'widgets' ) );
	}

	public function category( $elements_manager ): void {
		$elements_manager->add_category( 'onloi-b2b', array( 'title' => __( 'Onloi B2B', 'onloi-b2b' ), 'icon' => 'fa fa-users' ) );
	}

	public function widgets( $widgets_manager ): void {
		$widgets_manager->register( new PortalBrand() );
		$widgets_manager->register( new PortalNavigation() );
		$widgets_manager->register( new PortalHeader() );
		$widgets_manager->register( new PortalView() );
		$widgets_manager->register( new StatCard() );
		$widgets_manager->register( new ProductSlider() );
		$widgets_manager->register( new RequestCatalog() );
		$widgets_manager->register( new ContentSlider() );
	}
}
