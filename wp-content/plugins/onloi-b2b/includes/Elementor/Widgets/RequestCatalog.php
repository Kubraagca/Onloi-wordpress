<?php
namespace OnloiB2B\Elementor\Widgets;

use OnloiB2B\Frontend\Access;
use OnloiB2B\Frontend\PartnerViews;

defined( 'ABSPATH' ) || exit;

final class RequestCatalog extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-request-catalog'; }
	public function get_title(): string { return __( 'B2B Talep Kataloğu', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-products'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'talep', 'ürün', 'katalog', 'kart' ); }

	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Talep alanı', 'onloi-b2b' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => __( 'Üst metin', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'TALEP OLUŞTUR', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'heading', array( 'label' => __( 'Başlık', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Talep Oluştur', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'description', array( 'label' => __( 'Açıklama', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => __( 'Ürünleri seçin, adetlerini belirleyin ve talebinizi iletin.', 'onloi-b2b' ) ) );
		$this->add_control( 'history_text', array( 'label' => __( 'Geçmiş talepler bağlantısı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Geçmiş Taleplerim', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'summary_title', array( 'label' => __( 'Özet başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Talep Özeti', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'summary_empty', array( 'label' => __( 'Boş özet metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Talep listenize ürün ekleyin.', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control( 'summary_submit', array( 'label' => __( 'Gönder butonu', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Talebi Gönder', 'onloi-b2b' ), 'label_block' => true ) );
		$this->end_controls_section();

		$this->start_controls_section( 'layout_section', array( 'label' => __( 'Yerleşim', 'onloi-b2b' ) ) );
		$this->add_control( 'default_view', array( 'label' => __( 'Varsayılan görünüm', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'card', 'options' => array( 'card' => __( 'Kart', 'onloi-b2b' ), 'list' => __( 'Liste', 'onloi-b2b' ) ) ) );
		$this->add_control( 'catalog_product_pricing_filter', array( 'label' => __( 'Ürün listesi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'all', 'options' => array( 'all' => __( 'Tüm ürünler', 'onloi-b2b' ), 'defined' => __( 'Tanımlı ürünler', 'onloi-b2b' ) ), 'description' => __( 'Tanımlı ürünler yalnızca ürünün kendisine atanmış aktif indirim veya özel fiyat kuralı olanları gösterir.', 'onloi-b2b' ) ) );
		$this->add_control( 'summary_width', array( 'label' => __( 'Talep özeti genişliği (px)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 300, 'min' => 240, 'max' => 420, 'step' => 10 ) );
		$this->add_control( 'card_columns', array( 'label' => __( 'Kart sütun sayısı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '2', 'options' => array( '1' => '1', '2' => '2', '3' => '3' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_section', array( 'label' => __( 'Görünüm', 'onloi-b2b' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'summary_background', array( 'label' => __( 'Özet arka planı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#ffffff' ) );
		$this->add_control( 'summary_border', array( 'label' => __( 'Özet kenarlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#dfe1e8' ) );
		$this->add_control( 'summary_title_color', array( 'label' => __( 'Özet başlık rengi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#21174d' ) );
		$this->add_control( 'summary_button_color', array( 'label' => __( 'Gönder butonu rengi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#21174d' ) );
		$this->add_control( 'card_gap', array( 'label' => __( 'Kart aralığı (px)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 14, 'min' => 8, 'max' => 36, 'step' => 1 ) );
		$this->end_controls_section();
	}

	public static function render_for_customer( ?object $customer, array $settings = array() ): string {
		if ( ! $customer ) { return ''; }
		if ( absint( $_GET['b2b_product'] ?? 0 ) ) {
			return ( new PartnerViews() )->render_view_inner( $customer, 'order-create' );
		}
		$settings['eyebrow'] = 'ÜRÜNLER';
		$settings['heading'] = 'Ürünler';
		$settings['heading'] = $settings['heading'] ?? ( $settings['request_heading'] ?? 'Talep Oluştur' );
		$settings['description'] = $settings['description'] ?? ( $settings['request_description'] ?? 'Ürünleri seçin, adetlerini belirleyin ve talebinizi iletin.' );
		$views = new PartnerViews();
		$content = $views->render_request_catalog_widget( $customer, array( 'default_view' => $settings['default_view'] ?? 'card', 'summary_width' => absint( $settings['summary_width'] ?? 300 ), 'card_columns' => absint( $settings['card_columns'] ?? 2 ), 'catalog_product_pricing_filter' => $settings['catalog_product_pricing_filter'] ?? 'all' ) );
		$attrs = ' data-elementor-request-widget data-summary-title="' . esc_attr( $settings['summary_title'] ?? 'Talep Özeti' ) . '" data-summary-empty="' . esc_attr( $settings['summary_empty'] ?? 'Talep listenize ürün ekleyin.' ) . '" data-summary-submit="' . esc_attr( $settings['summary_submit'] ?? 'Talebi Gönder' ) . '"';
		$style = '--b2b-summary-bg:' . sanitize_hex_color( $settings['summary_background'] ?? '#ffffff' ) . ';--b2b-summary-border:' . sanitize_hex_color( $settings['summary_border'] ?? '#dfe1e8' ) . ';--b2b-summary-title:' . sanitize_hex_color( $settings['summary_title_color'] ?? '#21174d' ) . ';--b2b-summary-button:' . sanitize_hex_color( $settings['summary_button_color'] ?? '#21174d' ) . ';--b2b-card-gap:' . absint( $settings['card_gap'] ?? 14 ) . 'px;';
		ob_start();
		?>
		<div class="onloi-b2b-elementor-request-widget" style="<?php echo esc_attr( $style ); ?>"<?php echo $attrs; ?>><header class="onloi-b2b-catalog-page-header onloi-b2b-elementor-request-header"><div><p class="onloi-b2b-eyebrow"><?php echo wp_kses_post( do_shortcode( $settings['eyebrow'] ?? 'TALEP OLUŞTUR' ) ); ?></p><h1><?php echo wp_kses_post( do_shortcode( $settings['heading'] ?? 'Talep Oluştur' ) ); ?></h1><p><?php echo wp_kses_post( do_shortcode( $settings['description'] ?? 'Ürünleri seçin, adetlerini belirleyin ve talebinizi iletin.' ) ); ?></p></div><a class="onloi-b2b-catalog-history" href="<?php echo esc_url( do_shortcode( '[onloi_b2b_portal_url view="orders"]' ) ); ?>"><?php echo esc_html( $settings['history_text'] ?? 'Geçmiş Taleplerim' ); ?> <span aria-hidden="true">›</span></a></header><div class="onloi-b2b-elementor-request-content"><?php echo $content; ?></div></div>
		<?php
		return (string) ob_get_clean();
	}

	protected function render(): void {
		$customer = $this->customer();
		if ( ! $customer ) { return; }
		$settings = $this->get_settings_for_display();
		$settings['eyebrow'] = 'ÜRÜNLER';
		$settings['heading'] = 'Ürünler';
		$views = new PartnerViews();
		$content = $views->render_request_catalog_widget( $customer, array( 'default_view' => $settings['default_view'] ?? 'card', 'summary_width' => absint( $settings['summary_width'] ?? 300 ), 'card_columns' => absint( $settings['card_columns'] ?? 2 ), 'catalog_product_pricing_filter' => $settings['catalog_product_pricing_filter'] ?? 'all' ) );
		$attrs = ' data-elementor-request-widget data-summary-title="' . esc_attr( $settings['summary_title'] ?? '' ) . '" data-summary-empty="' . esc_attr( $settings['summary_empty'] ?? '' ) . '" data-summary-submit="' . esc_attr( $settings['summary_submit'] ?? '' ) . '"';
		$style = '--b2b-summary-bg:' . sanitize_hex_color( $settings['summary_background'] ?? '#ffffff' ) . ';--b2b-summary-border:' . sanitize_hex_color( $settings['summary_border'] ?? '#dfe1e8' ) . ';--b2b-summary-title:' . sanitize_hex_color( $settings['summary_title_color'] ?? '#21174d' ) . ';--b2b-summary-button:' . sanitize_hex_color( $settings['summary_button_color'] ?? '#21174d' ) . ';--b2b-card-gap:' . absint( $settings['card_gap'] ?? 14 ) . 'px;';
		echo '<div class="onloi-b2b-elementor-request-widget" style="' . esc_attr( $style ) . '"' . $attrs . '><header class="onloi-b2b-catalog-page-header onloi-b2b-elementor-request-header"><div><p class="onloi-b2b-eyebrow">' . wp_kses_post( do_shortcode( $settings['eyebrow'] ?? '' ) ) . '</p><h1>' . wp_kses_post( do_shortcode( $settings['heading'] ?? '' ) ) . '</h1><p>' . wp_kses_post( do_shortcode( $settings['description'] ?? '' ) ) . '</p></div><a class="onloi-b2b-catalog-history" href="' . esc_url( do_shortcode( '[onloi_b2b_portal_url view="orders"]' ) ) . '">' . esc_html( $settings['history_text'] ?? '' ) . ' <span aria-hidden="true">›</span></a></header><div class="onloi-b2b-elementor-request-content">' . $content . '</div></div>';
	}

	private function customer(): ?object {
		$user = Access::portal_user();
		if ( ! $user ) { return null; }
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d AND status = 'active'", $user->ID ) );
		return is_object( $row ) ? $row : null;
	}
}
