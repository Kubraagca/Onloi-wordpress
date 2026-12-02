<?php
namespace OnloiB2B\Elementor\Widgets;

use OnloiB2B\Frontend\Access;
use OnloiB2B\Support\CustomerCategories;
use OnloiB2B\Support\PortalContent;

defined( 'ABSPATH' ) || exit;

final class ContentSlider extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-content-slider'; }
	public function get_title(): string { return __( 'B2B İçerik Sliderı', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-posts-carousel'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'duyuru', 'haber', 'kampanya', 'içerik', 'slider' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'İçerikler', 'onloi-b2b' ) ) );
		$this->add_control( 'title', array( 'label' => __( 'Başlık', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Duyurular ve Yenilikler', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'source', array( 'label' => __( 'İçerik kaynağı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'dynamic', 'options' => array( 'dynamic' => __( 'B2B içeriklerinden getir', 'onloi-b2b' ), 'manual' => __( 'Bu widget içinde düzenle', 'onloi-b2b' ) ) ) );
		$this->add_control( 'content_type', array( 'label' => __( 'İçerik türü', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'announcement', 'options' => PortalContent::TYPES ) );
		$this->add_control( 'limit', array( 'label' => __( 'Kart sayısı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 3, 'min' => 1, 'max' => 10 ) );
		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'item_title', array( 'label' => __( 'Başlık', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'B2B duyurusu', 'onloi-b2b' ), 'label_block' => true ) );
		$repeater->add_control( 'item_body', array( 'label' => __( 'İçerik', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::WYSIWYG, 'default' => __( 'İçerik metnini buradan düzenleyin.', 'onloi-b2b' ) ) );
		$this->add_control( 'items', array( 'label' => __( 'Manuel içerik kartları', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'title_field' => '{{{ item_title }}}', 'condition' => array( 'source' => 'manual' ) ) );
		$this->end_controls_section();
	}
	protected function render(): void {
		$settings = $this->get_settings_for_display(); $items = array();
		if ( 'manual' === ( $settings['source'] ?? 'dynamic' ) ) { foreach ( (array) ( $settings['items'] ?? array() ) as $item ) { $items[] = (object) array( 'title' => (string) ( $item['item_title'] ?? '' ), 'body' => (string) ( $item['item_body'] ?? '' ) ); } }
		else { $customer = $this->customer(); if ( ! $customer ) { return; } $items = PortalContent::for_customer( $customer->category, $settings['content_type'] ?? 'announcement', absint( $settings['limit'] ?? 3 ) ); }
		if ( ! $items ) { echo '<div class="onloi-b2b-empty">' . esc_html__( 'Henüz yayınlanmış içerik yok.', 'onloi-b2b' ) . '</div>'; return; }
		echo '<section class="onloi-b2b-content-slider"><h2>' . esc_html( $settings['title'] ?? '' ) . '</h2><div class="onloi-b2b-content-slider-track">'; foreach ( $items as $item ) { echo '<article><h3>' . esc_html( $item->title ) . '</h3><div>' . wp_kses_post( wpautop( $item->body ) ) . '</div></article>'; } echo '</div></section>';
	}
	private function customer(): ?object { $user = Access::portal_user(); if ( ! $user ) { return null; } global $wpdb; $row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d AND status = 'active'", $user->ID ) ); return is_object( $row ) ? $row : null; }
}
