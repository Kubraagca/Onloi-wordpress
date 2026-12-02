<?php
namespace OnloiB2B\Elementor\Widgets;

defined( 'ABSPATH' ) || exit;

final class StatCard extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-stat-card'; }
	public function get_title(): string { return __( 'B2B Bilgi Kartı', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-info-box'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'indirim', 'bonus', 'kart', 'stat' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Kart içeriği', 'onloi-b2b' ) ) );
		$this->add_control( 'label', array( 'label' => __( 'Başlık', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Tanımlı İndirim', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'metric', array( 'label' => __( 'Değer kaynağı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'discount', 'options' => array( 'discount' => __( 'İndirim oranı', 'onloi-b2b' ), 'bonus' => __( 'Bonus bakiyesi', 'onloi-b2b' ), 'user' => __( 'Bayi adı', 'onloi-b2b' ), 'company' => __( 'Firma adı', 'onloi-b2b' ), 'custom' => __( 'Kendi metnim', 'onloi-b2b' ) ) ) );
		$this->add_control( 'custom_value', array( 'label' => __( 'Kart değeri', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'condition' => array( 'metric' => 'custom' ) ) );
		$this->add_control( 'link_text', array( 'label' => __( 'Bağlantı metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => '', 'label_block' => true ) );
		$this->add_control( 'link_view', array( 'label' => __( 'Bağlantı ekranı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'bonuses', 'options' => array( 'bonuses' => __( 'Bonuslarım', 'onloi-b2b' ), 'order-create' => __( 'Talep Oluştur', 'onloi-b2b' ), 'profile' => __( 'Hesabım', 'onloi-b2b' ) ), 'condition' => array( 'link_text!' => '' ) ) );
		$this->end_controls_section();
	}
	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$shortcodes = array( 'discount' => '[onloi_b2b_discount]', 'bonus' => '[onloi_b2b_bonus_balance]', 'user' => '[onloi_b2b_user_name]', 'company' => '[onloi_b2b_company_name]' );
		$value = 'custom' === ( $settings['metric'] ?? '' ) ? (string) ( $settings['custom_value'] ?? '' ) : do_shortcode( $shortcodes[ $settings['metric'] ?? 'discount' ] ?? $shortcodes['discount'] );
		echo '<article class="onloi-b2b-widget-stat"><h2>' . esc_html( $settings['label'] ?? '' ) . '</h2><p class="onloi-b2b-stat">' . wp_kses_post( $value ) . '</p>';
		if ( ! empty( $settings['link_text'] ) ) { $url = do_shortcode( '[onloi_b2b_portal_url view="' . esc_attr( $settings['link_view'] ?? 'bonuses' ) . '"]' ); echo '<a href="' . esc_url( $url ) . '">' . esc_html( $settings['link_text'] ) . '</a>'; }
		echo '</article>';
	}
}
