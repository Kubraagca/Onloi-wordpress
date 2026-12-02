<?php
namespace OnloiB2B\Elementor\Widgets;

use OnloiB2B\Frontend\Access;
use OnloiB2B\Support\ProductCatalog;

defined( 'ABSPATH' ) || exit;

final class ProductSlider extends \Elementor\Widget_Base {
	public function get_name(): string { return 'onloi-b2b-product-slider'; }
	public function get_title(): string { return __( 'B2B Ürün Sliderı', 'onloi-b2b' ); }
	public function get_icon(): string { return 'eicon-slider-push'; }
	public function get_categories(): array { return array( 'onloi-b2b' ); }
	public function get_keywords(): array { return array( 'b2b', 'bayi', 'ürün', 'product', 'slider', 'carousel', 'yeni ürün' ); }

	protected function register_controls(): void {
		$this->start_controls_section( 'content_section', array( 'label' => __( 'Ürünler', 'onloi-b2b' ) ) );
		$this->add_control( 'title', array( 'label' => __( 'Başlık', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'default' => __( 'Yeni Ürünlerimiz', 'onloi-b2b' ), 'label_block' => true ) );
		$this->add_control(
			'source',
			array(
				'label'   => __( 'Ürün kaynağı', 'onloi-b2b' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'latest',
				'options' => array(
					'latest'  => __( 'Otomatik: son eklenen ürünler', 'onloi-b2b' ),
					'manual'  => __( 'Seçili ürünler', 'onloi-b2b' ),
					'catalog' => __( 'Otomatik ürünler (eski kayıtlar için)', 'onloi-b2b' ),
				),
			)
		);
		$this->add_control(
			'product_filter',
			array(
				'label'     => __( 'Ürün filtresi', 'onloi-b2b' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'all',
				'options'   => array(
					'all'        => __( 'Tüm yayınlanmış ürünler', 'onloi-b2b' ),
					'featured'   => __( 'Öne çıkan ürünler', 'onloi-b2b' ),
					'in_stock'   => __( 'Stokta olan ürünler', 'onloi-b2b' ),
					'marked_new' => __( 'Yeni olarak işaretlenen ürünler', 'onloi-b2b' ),
				),
				'condition' => array( 'source!' => 'manual' ),
			)
		);
		$this->add_control(
			'category',
			array(
				'label'     => __( 'Kategori', 'onloi-b2b' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => '',
				'options'   => ProductCatalog::category_options(),
				'condition' => array( 'source!' => 'manual' ),
			)
		);
		$this->add_control(
			'orderby',
			array(
				'label'     => __( 'Sıralama ölçütü', 'onloi-b2b' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'date',
				'options'   => array(
					'date'       => __( 'Eklenme tarihi', 'onloi-b2b' ),
					'modified'   => __( 'Güncellenme tarihi', 'onloi-b2b' ),
					'menu_order' => __( 'Ürün sırası', 'onloi-b2b' ),
					'title'      => __( 'Ürün adı', 'onloi-b2b' ),
					'rand'       => __( 'Rastgele', 'onloi-b2b' ),
				),
				'condition' => array( 'source!' => 'manual' ),
			)
		);
		$this->add_control(
			'order',
			array(
				'label'     => __( 'Sıra yönü', 'onloi-b2b' ),
				'type'      => \Elementor\Controls_Manager::SELECT,
				'default'   => 'DESC',
				'options'   => array( 'DESC' => __( 'Azalan (yeniden eskiye)', 'onloi-b2b' ), 'ASC' => __( 'Artan (eskiden yeniye)', 'onloi-b2b' ) ),
				'condition' => array( 'source!' => 'manual' ),
			)
		);
		$this->add_control( 'limit', array( 'label' => __( 'Ürün sayısı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::NUMBER, 'default' => 6, 'min' => 1, 'max' => 24, 'condition' => array( 'source!' => 'manual' ) ) );
		$this->add_control(
			'manual_product_ids',
			array(
				'label'       => __( 'Ürünleri seç', 'onloi-b2b' ),
				'type'        => \Elementor\Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => ProductCatalog::product_options(),
				'label_block' => true,
				'description' => __( 'Birden fazla ürün seçebilir ve seçim sırasını ayarlayabilirsin.', 'onloi-b2b' ),
				'condition'   => array( 'source' => 'manual' ),
			)
		);

		// Keep the old custom-card setting readable for existing Elementor data.
		$repeater = new \Elementor\Repeater();
		$repeater->add_control( 'item_name', array( 'label' => __( 'Özel kart adı', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXT, 'label_block' => true ) );
		$repeater->add_control( 'item_description', array( 'label' => __( 'Açıklama', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::TEXTAREA ) );
		$repeater->add_control( 'item_image', array( 'label' => __( 'Görsel', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::MEDIA ) );
		$this->add_control( 'items', array( 'label' => __( 'Özel kartlar (ürün seçilmezse kullanılır)', 'onloi-b2b' ), 'type' => \Elementor\Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'title_field' => '{{{ item_name }}}', 'condition' => array( 'source' => 'manual' ) ) );
		$this->add_control(
			'card_link',
			array(
				'label'   => __( 'Kart tıklama hedefi', 'onloi-b2b' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'product',
				'options' => array( 'product' => __( 'Ürün detay sayfası', 'onloi-b2b' ), 'request' => __( 'Talep oluşturma sayfası', 'onloi-b2b' ) ),
			)
		);
		$this->end_controls_section();
	}

	protected function render(): void {
		$settings = $this->get_settings_for_display();
		$customer = $this->customer();
		$source   = (string) ( $settings['source'] ?? 'latest' );
		$products = array();

		if ( 'manual' === $source ) {
			$products = ProductCatalog::selected( (array) ( $settings['manual_product_ids'] ?? array() ), $customer );
			if ( ! $products ) {
				foreach ( (array) ( $settings['items'] ?? array() ) as $item ) {
					$products[] = (object) array( 'name' => (string) ( $item['item_name'] ?? '' ), 'description' => (string) ( $item['item_description'] ?? '' ), 'image_url' => (string) ( $item['item_image']['url'] ?? '' ), 'permalink' => '' );
				}
			}
		} else {
			$products = ProductCatalog::latest_products(
				$customer,
				absint( $settings['limit'] ?? 6 ),
				array(
					'filter'   => (string) ( $settings['product_filter'] ?? 'all' ),
					'category' => (string) ( $settings['category'] ?? '' ),
					'orderby'  => (string) ( $settings['orderby'] ?? 'date' ),
					'order'    => (string) ( $settings['order'] ?? 'DESC' ),
				)
			);
		}

		if ( ! $products ) {
			echo '<div class="onloi-b2b-empty">' . esc_html__( 'Bu filtrelerle eşleşen yayınlanmış ürün bulunamadı.', 'onloi-b2b' ) . '</div>';
			return;
		}

		$request_url = get_permalink( absint( get_option( 'onloi_b2b_page_portal_request' ) ) );
		echo '<section class="onloi-b2b-product-slider"><div class="onloi-b2b-section-heading"><h2>' . esc_html( $settings['title'] ?? '' ) . '</h2><a href="' . esc_url( $request_url ) . '">' . esc_html__( 'Tüm ürünleri gör', 'onloi-b2b' ) . '</a></div><div class="onloi-b2b-product-slider-track">';
		foreach ( $products as $product ) {
			$product_url = 'product' === ( $settings['card_link'] ?? 'product' ) && ! empty( $product->permalink ) ? $product->permalink : $request_url;
			echo '<article class="onloi-b2b-product-card">';
			if ( ! empty( $product->image_url ) ) {
				echo '<a class="onloi-b2b-product-card-image-link" href="' . esc_url( $product_url ) . '"><img loading="lazy" src="' . esc_url( $product->image_url ) . '" alt="' . esc_attr( $product->name ) . '"></a>';
			}
			echo '<h3><a href="' . esc_url( $product_url ) . '">' . esc_html( $product->name ) . '</a></h3><p>' . esc_html( $product->description ) . '</p><a href="' . esc_url( $product_url ) . '">' . esc_html__( 'İncele', 'onloi-b2b' ) . '</a></article>';
		}
		echo '</div></section>';
	}

	private function customer(): ?object {
		$user = Access::portal_user();
		if ( ! $user ) {
			return null;
		}
		global $wpdb;
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d AND status = 'active'", $user->ID ) );
		return is_object( $row ) ? $row : null;
	}
}
