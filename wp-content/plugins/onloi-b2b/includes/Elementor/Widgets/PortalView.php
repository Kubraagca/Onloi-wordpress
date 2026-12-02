<?php
namespace OnloiB2B\Elementor\Widgets;

use OnloiB2B\Frontend\Access;
use OnloiB2B\Frontend\HomeDashboard;
use OnloiB2B\Frontend\PartnerViews;
use OnloiB2B\Support\ProductCatalog;

defined( 'ABSPATH' ) || exit;

final class PortalView extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-view'; }
	public function get_title(): string { return __( 'B2B Portal Görünümü', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-dashboard'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'portal', 'dashboard', 'talep', 'profil' ); }
	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Görünüm', 'onloi-b2b' ) ) );
		$this->add_control( 'view', array( 'label' => __( 'Portal ekranı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'current', 'options' => array( 'current' => __( 'Bu sayfanın ekranı', 'onloi-b2b' ), 'home' => __( 'Ana Sayfa', 'onloi-b2b' ), 'order-create' => __( 'Talep Oluştur', 'onloi-b2b' ), 'orders' => __( 'Taleplerim', 'onloi-b2b' ), 'purchases' => __( 'Alım Geçmişim', 'onloi-b2b' ), 'price-lists' => __( 'Fiyat Listeleri', 'onloi-b2b' ), 'bonuses' => __( 'Bonuslarım', 'onloi-b2b' ), 'news' => __( 'Bizden Haberler', 'onloi-b2b' ), 'support' => __( 'Teknik Destek', 'onloi-b2b' ), 'profile' => __( 'Hesabım', 'onloi-b2b' ) ) ) );
		$this->add_control( 'inner', array( 'label' => __( 'Ana konteynerin içinde göster', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'no' ) );
		$home_condition = array( 'view' => 'home' );
		$this->add_control( 'home_eyebrow', array( 'label' => __( 'Ana sayfa üst metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'BAYİ PORTALI', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_heading', array( 'label' => __( 'Ana sayfa başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Hoş geldiniz!', 'description' => __( 'İsterseniz müşteri adını eklemek için {name} yazabilirsiniz.', 'onloi-b2b' ), 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_subheading', array( 'label' => __( 'Ana sayfa açıklaması', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Onloi iş ortaklığı portalınızdaki güncel gelişmeleri takip edin.', 'condition' => $home_condition ) );
		$this->add_control( 'home_discount_label', array( 'label' => __( 'İndirim kartı başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Bayi İndirim Oranınız', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_bonus_label', array( 'label' => __( 'Bonus kartı başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Kullanılabilir Bonus', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_orders_label', array( 'label' => __( 'Talep kartı başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Aktif Talepler', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_purchases_label', array( 'label' => __( 'Fatura kartı başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Bu Ayki Faturalarınız', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_products_heading', array( 'label' => __( 'Ürünler bölümü başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Yeni Ürünlerimiz', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_products_eyebrow', array( 'label' => __( 'Ürünler üst metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'ÜRÜNLER', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_products_link', array( 'label' => __( 'Ürünler bağlantı metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Tümünü Gör', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_product_source', array( 'label' => __( 'Ürün kaynağı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'latest', 'options' => array( 'latest' => __( 'Otomatik: son eklenen ürünler', 'onloi-b2b' ), 'manual' => __( 'Seçili ürünler', 'onloi-b2b' ) ), 'condition' => $home_condition ) );
		$this->add_control( 'home_product_filter', array( 'label' => __( 'Ürün filtresi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'all', 'options' => array( 'all' => __( 'Tüm yayınlanmış ürünler', 'onloi-b2b' ), 'featured' => __( 'Öne çıkan ürünler', 'onloi-b2b' ), 'in_stock' => __( 'Stokta olan ürünler', 'onloi-b2b' ), 'marked_new' => __( 'Yeni olarak işaretlenen ürünler', 'onloi-b2b' ) ), 'condition' => array( 'view' => 'home', 'home_product_source!' => 'manual' ) ) );
		$this->add_control( 'home_product_category', array( 'label' => __( 'Kategori', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '', 'options' => ProductCatalog::category_options(), 'condition' => array( 'view' => 'home', 'home_product_source!' => 'manual' ) ) );
		$this->add_control( 'home_product_orderby', array( 'label' => __( 'Sıralama ölçütü', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'date', 'options' => array( 'date' => __( 'Eklenme tarihi', 'onloi-b2b' ), 'modified' => __( 'Güncellenme tarihi', 'onloi-b2b' ), 'menu_order' => __( 'Ürün sırası', 'onloi-b2b' ), 'title' => __( 'Ürün adı', 'onloi-b2b' ), 'rand' => __( 'Rastgele', 'onloi-b2b' ) ), 'condition' => array( 'view' => 'home', 'home_product_source!' => 'manual' ) ) );
		$this->add_control( 'home_product_order', array( 'label' => __( 'Sıra yönü', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'DESC', 'options' => array( 'DESC' => __( 'Azalan (yeniden eskiye)', 'onloi-b2b' ), 'ASC' => __( 'Artan (eskiden yeniye)', 'onloi-b2b' ) ), 'condition' => array( 'view' => 'home', 'home_product_source!' => 'manual' ) ) );
		$this->add_control( 'home_product_ids', array( 'label' => __( 'Ana sayfada gösterilecek ürünler', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT2, 'multiple' => true, 'options' => $this->product_options(), 'description' => __( 'Birden fazla ürün seçebilir ve seçim sırasını ayarlayabilirsin. Seçimler müşteri erişim filtresinden geçer.', 'onloi-b2b' ), 'condition' => array( 'view' => 'home', 'home_product_source' => 'manual' ) ) );
		$this->add_control( 'home_product_link_target', array( 'label' => __( 'Kart tıklama hedefi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'request', 'options' => array( 'request' => __( 'Talep oluşturma sayfası', 'onloi-b2b' ), 'product' => __( 'Ürün detay sayfası', 'onloi-b2b' ) ), 'condition' => $home_condition ) );
		$this->add_control( 'home_product_limit', array( 'label' => __( 'Gösterilecek ürün sayısı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 4, 'min' => 1, 'max' => 12, 'condition' => $home_condition ) );
		$this->add_control( 'home_show_campaign', array( 'label' => __( 'Kampanya/duyuru bandını göster', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => $home_condition ) );
		$this->add_control( 'home_campaign_title', array( 'label' => __( 'Kampanya başlığı (opsiyonel)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true, 'description' => __( 'Boşsa müşteri kategorisine yayınlanan gerçek kampanya başlığı kullanılır.', 'onloi-b2b' ), 'condition' => $home_condition ) );
		$this->add_control( 'home_campaign_text', array( 'label' => __( 'Kampanya açıklaması (opsiyonel)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'description' => __( 'Boşsa gerçek kampanya içeriği kullanılır. Kampanya yoksa alan gösterilmez.', 'onloi-b2b' ), 'condition' => $home_condition ) );
		$this->add_control( 'home_campaign_background_image', array( 'label' => __( 'Kampanya arka plan görseli', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::MEDIA, 'default' => array( 'url' => '' ), 'description' => __( 'Görsel seçerseniz kampanya yazılarının arkasında kullanılır.', 'onloi-b2b' ), 'condition' => $home_condition ) );
		$this->add_control( 'home_campaign_button', array( 'label' => __( 'Kampanya butonu metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Ürünleri İncele →', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_show_news', array( 'label' => __( 'Duyuruları göster', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes', 'condition' => $home_condition ) );
		$this->add_control( 'home_news_heading', array( 'label' => __( 'Duyuru bölümü başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Bizden Haberler', 'label_block' => true, 'condition' => $home_condition ) );
		$this->add_control( 'home_news_limit', array( 'label' => __( 'Duyuru sayısı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 2, 'min' => 1, 'max' => 4, 'condition' => $home_condition ) );
		$this->add_control( 'home_product_pricing_filter', array( 'label' => __( 'İndirim kuralı filtresi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'all', 'options' => array( 'all' => __( 'Tüm ürünler', 'onloi-b2b' ), 'defined' => __( 'Tanımlı ürünler', 'onloi-b2b' ) ), 'description' => __( 'Tanımlı ürünler yalnızca ürünün kendisine atanmış aktif indirim veya özel fiyat kuralı olanları gösterir.', 'onloi-b2b' ), 'condition' => $home_condition ) );
		$this->end_controls_section();
		$this->start_controls_section( 'home_style_section', array( 'label' => __( 'Ana sayfa görünümü', 'onloi-b2b' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE, 'condition' => $home_condition ) );
		$this->add_control( 'home_primary_color', array( 'label' => __( 'Ana mor renk', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#21174d' ) );
		$this->add_control( 'home_accent_color', array( 'label' => __( 'Vurgu yeşili', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#79be20' ) );
		$this->add_control( 'home_card_color', array( 'label' => __( 'Kart arka planı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#ffffff' ) );
		$this->add_control( 'home_background', array( 'label' => __( 'Ana sayfa arka planı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR ) );
		$this->end_controls_section();
		$request_condition = array( 'view' => 'order-create' );
		$this->start_controls_section( 'request_content_section', array( 'label' => __( 'Talep içeriği', 'onloi-b2b' ), 'condition' => $request_condition ) );
		$this->add_control( 'eyebrow', array( 'label' => __( 'Talep üst metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'TALEP OLUŞTUR', 'label_block' => true, 'condition' => $request_condition ) );
		$this->add_control( 'request_heading', array( 'label' => __( 'Talep başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Talep Oluştur', 'label_block' => true, 'condition' => $request_condition ) );
		$this->add_control( 'request_description', array( 'label' => __( 'Talep açıklaması', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'default' => 'Ürünleri seçin, adetlerini belirleyin ve talebinizi iletin.', 'condition' => $request_condition ) );
		$this->add_control( 'history_text', array( 'label' => __( 'Geçmiş talepler metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Geçmiş Taleplerim', 'label_block' => true, 'condition' => $request_condition ) );
		$this->add_control( 'summary_title', array( 'label' => __( 'Talep özeti başlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Talep Özeti', 'label_block' => true, 'condition' => $request_condition ) );
		$this->add_control( 'summary_empty', array( 'label' => __( 'Boş özet metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Talep listenize ürün ekleyin.', 'label_block' => true, 'condition' => $request_condition ) );
		$this->add_control( 'summary_submit', array( 'label' => __( 'Gönder butonu metni', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => 'Talebi Gönder', 'label_block' => true, 'condition' => $request_condition ) );
		$this->end_controls_section();
		$this->start_controls_section( 'request_layout_section', array( 'label' => __( 'Talep yerleşimi', 'onloi-b2b' ), 'condition' => $request_condition ) );
		$this->add_control( 'default_view', array( 'label' => __( 'Varsayılan görünüm', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'card', 'options' => array( 'card' => 'Kart', 'list' => 'Liste' ) ) );
		$this->add_control( 'summary_width', array( 'label' => __( 'Talep özeti genişliği (px)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 300, 'min' => 240, 'max' => 420, 'step' => 10 ) );
		$this->add_control( 'card_columns', array( 'label' => __( 'Kart sütun sayısı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => '2', 'options' => array( '1' => '1', '2' => '2', '3' => '3' ) ) );
		$this->add_control( 'catalog_product_pricing_filter', array( 'label' => __( 'Ürün listesi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::SELECT, 'default' => 'all', 'options' => array( 'all' => __( 'Tüm ürünler', 'onloi-b2b' ), 'defined' => __( 'Tanımlı ürünler', 'onloi-b2b' ) ), 'description' => __( 'Tanımlı ürünler yalnızca ürünün kendisine atanmış aktif indirim veya özel fiyat kuralı olanları gösterir.', 'onloi-b2b' ), 'condition' => $request_condition ) );
		$this->end_controls_section();
		$this->start_controls_section( 'request_style_section', array( 'label' => __( 'Talep görünümü', 'onloi-b2b' ), 'tab' => \Elementor\Controls_Manager::TAB_STYLE, 'condition' => $request_condition ) );
		$this->add_control( 'summary_background', array( 'label' => __( 'Özet arka planı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#ffffff' ) );
		$this->add_control( 'summary_border', array( 'label' => __( 'Özet kenarlığı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#dfe1e8' ) );
		$this->add_control( 'summary_title_color', array( 'label' => __( 'Özet başlık rengi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#21174d' ) );
		$this->add_control( 'summary_button_color', array( 'label' => __( 'Gönder butonu rengi', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::COLOR, 'default' => '#21174d' ) );
		$this->add_control( 'card_gap', array( 'label' => __( 'Kart aralığı (px)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 14, 'min' => 8, 'max' => 36, 'step' => 1 ) );
		$this->end_controls_section();
	}
	protected function render(): void {
		$view = $this->get_settings_for_display( 'view' );
		$views = new PartnerViews();
		$labels = $views->navigation();
		$topbar = $views->render_account_topbar( $labels[ $view ] ?? __( 'Bayi Portalı', 'onloi-b2b' ) );
		if ( 'home' === $view ) {
			$customer = $this->customer();
			if ( $customer ) { echo $topbar . HomeDashboard::render_for_customer( $customer, $this->get_settings_for_display() ); return; }
		}
		if ( 'order-create' === $view ) {
			$customer = $this->customer();
			if ( $customer ) { echo $topbar . RequestCatalog::render_for_customer( $customer, $this->get_settings_for_display() ); return; }
		}
		$shortcode = 'current' === $view ? '[onloi_b2b_portal_view' : '[onloi_b2b_portal_view view="' . esc_attr( $view ) . '"';
		if ( 'yes' === ( $this->get_settings_for_display( 'inner' ) ?? 'no' ) ) { $shortcode .= ' inner="yes"'; }
		$shortcode .= ']';
		echo 'yes' === ( $this->get_settings_for_display( 'inner' ) ?? 'no' ) ? $topbar . do_shortcode( $shortcode ) : do_shortcode( $shortcode );
	}

	private function customer(): ?object {
		$user = Access::portal_user();
		if ( ! $user ) { return null; }
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d AND status = 'active'", $user->ID ) );
		return is_object( $row ) ? $row : null;
	}

	private function product_options(): array {
		$options = array();
		foreach ( ProductCatalog::all( null, 200 ) as $product ) {
			$options[ (string) $product->id ] = (string) $product->reference . ' — ' . (string) $product->name;
		}
		return $options;
	}
}
