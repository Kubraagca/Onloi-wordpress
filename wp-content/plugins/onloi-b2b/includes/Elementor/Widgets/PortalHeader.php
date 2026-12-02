<?php
namespace OnloiB2B\Elementor\Widgets;

defined( 'ABSPATH' ) || exit;

final class PortalHeader extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-header'; }
	public function get_title(): string { return __( 'B2B Portal Başlığı', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-heading'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'başlık', 'hoş geldiniz', 'header' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Başlık içeriği', 'onloi-b2b' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => __( 'Üst metin', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '[onloi_b2b_category]', 'label_block' => true ) );
		$this->add_control( 'title', array( 'label' => __( 'Başlık', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '[onloi_b2b_user_name], hoş geldiniz', 'label_block' => true ) );
		$this->add_control( 'subtitle', array( 'label' => __( 'Alt metin', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'placeholder' => __( 'İsteğe bağlı; boş bırakabilirsiniz', 'onloi-b2b' ) ) );
		$this->end_controls_section();
	}
	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$subtitle = trim( (string) do_shortcode( $settings['subtitle'] ?? '' ) );
		echo '<header class="onloi-b2b-page-header"><p class="onloi-b2b-eyebrow">' . wp_kses_post( do_shortcode( $settings['eyebrow'] ?? '' ) ) . '</p><h1>' . wp_kses_post( do_shortcode( $settings['title'] ?? '' ) ) . '</h1>';
		if ( '' !== $subtitle ) { echo '<p>' . wp_kses_post( $subtitle ) . '</p>'; }
		echo '</header>';
	}
}
