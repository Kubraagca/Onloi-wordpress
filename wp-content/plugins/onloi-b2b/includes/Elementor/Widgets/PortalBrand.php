<?php
namespace OnloiB2B\Elementor\Widgets;

use OnloiB2B\Support\BrandSettings;

defined( 'ABSPATH' ) || exit;

final class PortalBrand extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-brand'; }
	public function get_title(): string { return __( 'B2B Portal MarkasÄ±', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-site-logo'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'portal', 'logo', 'marka' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Marka', 'onloi-b2b' ) ) );
		$this->add_control( 'brand_name', array( 'label' => __( 'Marka adÄ±', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'placeholder' => __( 'B2B ayarlarÄ±ndaki marka adÄ±nÄ± kullan', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'tagline', array( 'label' => __( 'Alt baÅŸlÄ±k', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'B2B PARTNER PORTAL', 'label_block' => true ) );
		$this->add_control( 'logo_url', array( 'label' => __( 'Logo URL (isteÄŸe baÄŸlÄ±)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::URL, 'placeholder' => 'https://', 'show_external' => false, 'label_block' => true ) );
		$this->end_controls_section();
	}
	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$brand = BrandSettings::get();
		$name = trim( (string) ( $settings['brand_name'] ?? '' ) ) ?: (string) $brand['brand_name'];
		$logo = trailingslashit( ONLOI_B2B_URL ) . 'assets/images/onloi-logo-beyaz-yesil-birebir.png';
		$corporate_url = (string) ( $brand['corporate_site_url'] ?? home_url( '/' ) );
		$portal_home_id = absint( get_option( 'onloi_b2b_page_portal_home' ) ) ?: absint( get_option( 'onloi_b2b_page_portal' ) );
		$portal_home_url = $portal_home_id ? get_permalink( $portal_home_id ) : home_url( '/b2b-ana-sayfa/' );
		echo '<div class="onloi-b2b-brand">';
		echo '<a class="onloi-b2b-back-link" href="' . esc_url( $corporate_url ) . '"><span aria-hidden="true">&#8592;</span> ' . esc_html__( 'Siteye geri dön', 'onloi-b2b' ) . '</a>';
		if ( $logo ) { echo '<a class="onloi-b2b-logo-link" href="' . esc_url( (string) $portal_home_url ) . '" aria-label="' . esc_attr__( 'B2B Ana Sayfa', 'onloi-b2b' ) . '"><img class="onloi-b2b-sidebar-logo" src="' . esc_url( $logo ) . '" alt="' . esc_attr( $name ) . '"></a>'; }
		echo '<span>' . esc_html( (string) ( $settings['tagline'] ?? 'B2B PARTNER PORTAL' ) ) . '</span></div>';
	}
}
