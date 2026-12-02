<?php
namespace OnloiB2B\Elementor\Widgets;

defined( 'ABSPATH' ) || exit;

final class PortalNavigation extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-navigation'; }
	public function get_title(): string { return __( 'B2B Portal Menüsü', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-nav-menu'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'portal', 'menü', 'navigation' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'B2B Menü', 'onloi-b2b' ) ) );
		$this->add_control( 'help', array( 'type' => \Elementor\Controls_Manager::RAW_HTML, 'raw' => __( 'B2B portal bağlantıları ve aktif sayfa durumu otomatik olarak oluşturulur.', 'onloi-b2b' ) ) );
		$this->end_controls_section();
	}
	protected function render(): void { echo do_shortcode( '[onloi_b2b_portal_navigation]' ); }
}
