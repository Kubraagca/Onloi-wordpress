<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.4.4' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.

			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

add_action('wp_footer', function() {
    ?>
    <script>
    (function() {
        // /en varsa İngilizce, yoksa Türkçe
        if (window.location.pathname.indexOf('/en') !== -1) {
            // İngilizce sayfada Turkish'i gizle
            var tr = document.getElementById('turkish');
            if (tr) tr.style.display = 'none';
        } else {
            // Türkçe sayfada English'i gizle
            var en = document.getElementById('english');
            if (en) en.style.display = 'none';
        }
    })();
    </script>
    <?php
});
add_filter('action_scheduler_logger_class', function() {
    return 'ActionScheduler_NullLogger';
});

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
    // Bootstrap CSS
    wp_enqueue_style('bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
    
    // Font Awesome
    // Elementor already provides the icon font used by the site. Loading a
    // second Font Awesome build here only adds another render-blocking asset.
    
		if ( hello_elementor_display_header_footer() ) {
			wp_enqueue_style(
				'hello-elementor-header-footer',
				HELLO_THEME_STYLE_URL . 'header-footer.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';



add_action('elementor/widgets/register', function($widgets_manager){

	$path = get_stylesheet_directory() . '/elementor/widgets/onloi-hero-lcp.php';
	if ( file_exists($path) ) {
		require_once $path;
		$widgets_manager->register( new \Onloi_Hero_LCP_Widget() );
	}

});
add_action('wp_head', function () {
	// Sadece anasayfa ise (ihtiyaca göre şartı değiştir)
	if ( ! is_front_page() ) return;

	// BURAYA hero LCP görselinin URL'sini koy (desktop veya mobil en kritik olan)
	// Eğer WP media attachment ID biliyorsan wp_get_attachment_image_url ile çek.
	// Preload the same responsive sources used by the hero widget. Loading the
	// desktop image on mobile wastes bandwidth and can delay the LCP image.
	echo '<link rel="preload" as="image" href="/wp-content/uploads/2026/01/2-768x768.webp" imagesrcset="/wp-content/uploads/2026/01/2-300x300.webp 300w, /wp-content/uploads/2026/01/2-768x768.webp 768w, /wp-content/uploads/2026/01/2-1024x1024.webp 1024w" imagesizes="100vw" media="(max-width: 960px)" fetchpriority="high">' . "\n";
	echo '<link rel="preload" as="image" href="/wp-content/uploads/2026/01/Untitled-1.webp" imagesrcset="/wp-content/uploads/2026/01/Untitled-1-300x169.webp 300w, /wp-content/uploads/2026/01/Untitled-1-600x338.webp 600w, /wp-content/uploads/2026/01/Untitled-1-1536x864.webp 1536w, /wp-content/uploads/2026/01/Untitled-1.webp 1920w" imagesizes="100vw" media="(min-width: 961px)" fetchpriority="high">' . "\n";
}, 1);



// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}
add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

HelloTheme\Theme::instance();

@include_once dirname(__FILE__) . '/more-functions.php';
@include_once dirname(__FILE__) . '/wordfence.php';



// WooCommerce özelleştirmeleri
function woocommerce_custom_functions() {
    // Ürün arşiv sayfasında sidebar'ı etkinleştir
    add_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    
    // Ürün single sayfasında özel tab'lar ekle
    add_filter('woocommerce_product_tabs', 'custom_product_tabs');
    
    // Ürün yıldız değerlendirmesi için reCAPTCHA
    add_action('wp_enqueue_scripts', 'enqueue_recaptcha_script');
}
add_action('init', 'woocommerce_custom_functions');

// Özel ürün tab'ları
function custom_product_tabs($tabs) {
    // Varsayılan tab'ları kaldır
    unset($tabs['description']);
    unset($tabs['reviews']);
    unset($tabs['additional_information']);
    
    // Özel tab'ları ekle
    $tabs['teknik_ozellikler'] = array(
        'title' => __('Teknik Özellikler'),
        'priority' => 10,
        'callback' => 'teknik_ozellikler_tab_content'
    );
    
    $tabs['teklif_alin'] = array(
        'title' => __('Teklif Alın'),
        'priority' => 20,
        'callback' => 'teklif_alin_tab_content'
    );
    
    $tabs['yazilimlar'] = array(
        'title' => __('Yazılımlar'),
        'priority' => 30,
        'callback' => 'yazilimlar_tab_content'
    );
    
    $tabs['ilgili_urunler'] = array(
        'title' => __('İlgili Ürünler'),
        'priority' => 40,
        'callback' => 'ilgili_urunler_tab_content'
    );
    
    return $tabs;
}

// Tab içerikleri
function teknik_ozellikler_tab_content() {
    global $product;
    echo '<div class="teknik-ozellikler-content">';
    echo $product->get_description();
    echo '</div>';
}

function teklif_alin_tab_content() {
    echo '<div class="teklif-alin-content">';
    echo add_shortcode('[contact-form-7 id="634433c" title="Teklif Alın"]');
    echo '</div>';
}

function yazilimlar_tab_content() {
    echo '<div class="yazilimlar-content">';
    $yazilimlar = get_post_meta(get_the_ID(), '_yazilimlar', true);
    if ($yazilimlar) {
        echo wpautop($yazilimlar);
    } else {
        echo '<p>Bu ürün için yazılım bilgisi bulunmamaktadır.</p>';
    }
    echo '</div>';
}

function ilgili_urunler_tab_content() {
    global $product;
    echo '<div class="ilgili-urunler-content">';
    
    if (!$product) {
        echo '<p>Ürün bilgisi alınamadı.</p>';
        echo '</div>';
        return;
    }
    
    /**
     * Dil bazlı cache anahtarı üret (TR/EN karışmasını engeller).
     * Sitede /en yolu kullanıldığı için, dil tespitini URL üzerinden yapıyoruz.
     */
    if ( ! function_exists( 'onloi_current_lang_code' ) ) {
        function onloi_current_lang_code() {
            $uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';

            // /en veya /en/ ile başlıyorsa EN kabul et
            if ( preg_match( '#^/en(/|$)#', $uri ) ) {
                return 'en';
            }

            return 'tr';
        }
    }

    if ( ! function_exists( 'onloi_related_products_cache_langs' ) ) {
        function onloi_related_products_cache_langs() {
            // Bu site yapısında iki dil var; gerekirse filtreyle genişletilebilir.
            return apply_filters( 'onloi_related_products_cache_langs', array( 'tr', 'en' ) );
        }
    }

    if ( ! function_exists( 'onloi_related_products_cache_key' ) ) {
        function onloi_related_products_cache_key( $prefix, $product_id, $lang ) {
            $lang = $lang ? $lang : 'tr';
            return $prefix . '_' . $lang . '_' . (int) $product_id;
        }
    }

    // Cache'i etkinleştir (DİL BAZLI)
    $lang      = onloi_current_lang_code();
    $cache_key = onloi_related_products_cache_key( 'related_products', $product->get_id(), $lang );
    $related_products_html = get_transient($cache_key);
    
    if (false === $related_products_html) {
        $related_products_html = generate_related_products_html($product);
        // 6 saat cache
        set_transient($cache_key, $related_products_html, 6 * HOUR_IN_SECONDS);
    }
    
    echo $related_products_html;
    echo '</div>';
}

// HTML oluşturmayı ayrı fonksiyona çıkar
function generate_related_products_html($product) {
    $product_id = $product->get_id();
    
    // WooCommerce'in kendi optimize edilmiş fonksiyonunu kullan
    $related_ids = wc_get_related_products($product_id, 3, array($product_id));
    
    // Fallback olarak aynı kategoriden ürünler getir (tek sorgu)
    if (empty($related_ids)) {
        $categories = wp_get_post_terms($product_id, 'product_cat', array('fields' => 'ids'));
        
        if (!empty($categories)) {
            global $wpdb;
            
            // Optimize edilmiş SQL sorgusu
            $category_ids = implode(',', array_map('intval', $categories));
            $related_ids = $wpdb->get_col($wpdb->prepare("
                SELECT DISTINCT p.ID 
                FROM {$wpdb->posts} p
                INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
                INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
                WHERE p.post_type = 'product'
                AND p.post_status = 'publish'
                AND p.ID != %d
                AND tt.term_id IN ({$category_ids})
                ORDER BY p.post_date DESC
                LIMIT 3
            ", $product_id));
        }
    }
    
    // Son fallback: en yeni ürünler (tek sorgu)
    if (empty($related_ids)) {
        global $wpdb;
        $related_ids = $wpdb->get_col($wpdb->prepare("
            SELECT ID 
            FROM {$wpdb->posts} 
            WHERE post_type = 'product' 
            AND post_status = 'publish' 
            AND ID != %d 
            ORDER BY post_date DESC 
            LIMIT 3
        ", $product_id));
    }
    
    if (empty($related_ids)) {
        return '<p>Şu anda başka ürün bulunmamaktadır.</p>';
    }
    
    // Tek seferde tüm ürün objelerini getir
    $related_products = array_map('wc_get_product', $related_ids);
    $related_products = array_filter($related_products); // null değerleri temizle
    
    if (empty($related_products)) {
        return '<p>İlgili ürünler yüklenemedi.</p>';
    }
    
    $html = '<div class="related-products-grid">';
    foreach ($related_products as $related_product) {
        $html .= '<div class="related-product-item">';
        $html .= '<a href="' . esc_url(get_permalink($related_product->get_id())) . '" class="product-link">';
        $html .= '<div class="product-image">';
        $html .= get_the_post_thumbnail($related_product->get_id(), 'woocommerce_thumbnail', array('loading' => 'lazy'));
        $html .= '</div>';
        $html .= '<div class="product-info">';
        $html .= '<h4 class="product-name">' . esc_html($related_product->get_name()) . '</h4>';
        $html .= '<span class="product-price">' . $related_product->get_price_html() . '</span>';
        $html .= '</div>';
        $html .= '</a>';
        $html .= '</div>';
    }
    $html .= '</div>';
    
    return $html;
}

// AJAX fonksiyonunu da optimize et
function load_related_products_ajax() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'ajax-nonce')) {
        wp_send_json_error('Geçersiz istek.');
    }

    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    if (!$product_id) {
        wp_send_json_error('Geçersiz ürün.');
    }

    $product = wc_get_product($product_id);
    if (!$product) {
        wp_send_json_error('Ürün bulunamadı.');
    }

    $lang      = function_exists( 'onloi_current_lang_code' ) ? onloi_current_lang_code() : 'tr';
    $cache_key = function_exists( 'onloi_related_products_cache_key' )
        ? onloi_related_products_cache_key( 'related_products_html', $product_id, $lang )
        : ( 'related_products_html_' . $lang . '_' . $product_id );
    $html = get_transient($cache_key);

    if (false === $html) {
        $html = generate_related_products_html($product);
        set_transient($cache_key, $html, 6 * HOUR_IN_SECONDS);
    }

    wp_send_json_success(array('html' => $html));
}
add_action('wp_ajax_load_related_products', 'load_related_products_ajax');
add_action('wp_ajax_nopriv_load_related_products', 'load_related_products_ajax');

// Cache temizleme fonksiyonunu optimize et
function clear_related_products_cache($post_id) {
    if (get_post_type($post_id) !== 'product') {
        return;
    }
    
    // Bu ürünün cache'ini DİL BAZLI temizle (TR/EN)
    $langs = function_exists( 'onloi_related_products_cache_langs' ) ? onloi_related_products_cache_langs() : array( 'tr', 'en' );
    foreach ( (array) $langs as $lang ) {
        $key1 = function_exists( 'onloi_related_products_cache_key' )
            ? onloi_related_products_cache_key( 'related_products', $post_id, $lang )
            : ( 'related_products_' . $lang . '_' . $post_id );
        $key2 = function_exists( 'onloi_related_products_cache_key' )
            ? onloi_related_products_cache_key( 'related_products_html', $post_id, $lang )
            : ( 'related_products_html_' . $lang . '_' . $post_id );

        delete_transient( $key1 );
        delete_transient( $key2 );
    }
    
    // İlgili ürünlerin cache'ini toplu temizle
    wp_schedule_single_event(time() + 60, 'clear_related_products_batch', array($post_id));
}

// Batch cache temizleme
function clear_related_products_batch($updated_product_id) {
    $categories = wp_get_post_terms($updated_product_id, 'product_cat', array('fields' => 'ids'));
    
    if (!empty($categories)) {
        global $wpdb;
        $category_ids = implode(',', array_map('intval', $categories));
        
        // Aynı kategorideki ürün ID'lerini tek sorguda al
        $related_product_ids = $wpdb->get_col("
            SELECT DISTINCT p.ID 
            FROM {$wpdb->posts} p
            INNER JOIN {$wpdb->term_relationships} tr ON p.ID = tr.object_id
            INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id = tt.term_taxonomy_id
            WHERE p.post_type = 'product'
            AND tt.term_id IN ({$category_ids})
            LIMIT 50
        ");
        
        // Cache'leri toplu temizle (DİL BAZLI)
        $langs = function_exists( 'onloi_related_products_cache_langs' ) ? onloi_related_products_cache_langs() : array( 'tr', 'en' );
        foreach ( $related_product_ids as $related_id ) {
            foreach ( (array) $langs as $lang ) {
                $key1 = function_exists( 'onloi_related_products_cache_key' )
                    ? onloi_related_products_cache_key( 'related_products', $related_id, $lang )
                    : ( 'related_products_' . $lang . '_' . $related_id );
                $key2 = function_exists( 'onloi_related_products_cache_key' )
                    ? onloi_related_products_cache_key( 'related_products_html', $related_id, $lang )
                    : ( 'related_products_html_' . $lang . '_' . $related_id );

                delete_transient( $key1 );
                delete_transient( $key2 );
            }
        }
    }
}
add_action('clear_related_products_batch', 'clear_related_products_batch');

add_action('save_post', 'clear_related_products_cache');
add_action('woocommerce_update_product', 'clear_related_products_cache');


// reCAPTCHA script'ini yükle
function enqueue_recaptcha_script() {
    if (function_exists('is_product') && is_product()) {
        wp_enqueue_script('recaptcha', 'https://www.google.com/recaptcha/api.js', array(), null, true);
    }
}

// Ürün meta alanları ekle
function add_product_custom_fields() {
    add_meta_box(
        'product_software_cards',
        'Yazılımlarımız (Kart Görünümü)',
        'product_software_cards_callback',
        'product',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'add_product_custom_fields');

function product_software_cards_callback($post) {
    $software_cards = get_post_meta($post->ID, '_software_cards', true);
    if (!$software_cards || !is_array($software_cards)) {
        $software_cards = array();
    }

    wp_nonce_field('save_software_cards', 'software_cards_nonce');
    ?>
    <div id="software-cards-container">
        <div id="software-cards-list">
            <?php if (empty($software_cards)): ?>
                <div class="software-card-item" data-index="0">
                    <div class="software-card-header">
                        <h4>Yazılım Kartı #1</h4>
                        <button type="button" class="remove-software-card button" style="display: none;">Kaldır</button>
                    </div>
                    <div class="software-card-content">
                        <div class="form-field">
                            <label for="software_photo_0">Fotoğraf URL:</label>
                            <input type="text" id="software_photo_0" name="software_cards[0][photo]" placeholder="https://example.com/image.jpg" style="width: 100%;">
                        </div>
                        <div class="form-field">
                            <label for="software_title_0">Başlık:</label>
                            <input type="text" id="software_title_0" name="software_cards[0][title]" placeholder="Yazılım Adı" style="width: 100%;">
                        </div>
                        <div class="form-field">
                            <label for="software_description_0">Açıklama:</label>
                            <textarea id="software_description_0" name="software_cards[0][description]" rows="3" placeholder="Bu yazılım hakkında kısa açıklama" style="width: 100%;"></textarea>
                        </div>
                        <div class="form-field">
                            <label for="software_button_text_0">Buton Metni:</label>
                            <input type="text" id="software_button_text_0" name="software_cards[0][button_text]" placeholder="İndir" style="width: 100%;">
                        </div>
                        <div class="form-field">
                            <label for="software_button_url_0">Buton URL:</label>
                            <input type="text" id="software_button_url_0" name="software_cards[0][button_url]" placeholder="https://example.com/download" style="width: 100%;">
                        </div>
                        
                                                <!-- Son Sürümler Bölümü -->
                        <div class="versions-section">
                            <h5>Son Sürümler</h5>
                            <?php for ($v = 1; $v <= 3; $v++): ?>
                                <div class="version-field">
                                    <div class="version-input-group">
                                        <div class="version-input">
                                            <label for="software_version_<?php echo $v; ?>_0">Sürüm <?php echo $v; ?>:</label>
                                            <input type="text" id="software_version_<?php echo $v; ?>_0" name="software_cards[0][versions][<?php echo $v; ?>][version]" placeholder="v1.0.0" style="width: 100%;">
                                        </div>
                                        <div class="version-input">
                                            <label for="software_version_link_<?php echo $v; ?>_0">Sürüm <?php echo $v; ?> Linki:</label>
                                            <input type="text" id="software_version_link_<?php echo $v; ?>_0" name="software_cards[0][versions][<?php echo $v; ?>][link]" placeholder="https://example.com/download/v1.0.0" style="width: 100%;">
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($software_cards as $index => $card): ?>
                    <div class="software-card-item" data-index="<?php echo $index; ?>">
                        <div class="software-card-header">
                            <h4>Yazılım Kartı #<?php echo $index + 1; ?></h4>
                            <button type="button" class="remove-software-card button">Kaldır</button>
                        </div>
                        <div class="software-card-content">
                            <div class="form-field">
                                <label for="software_photo_<?php echo $index; ?>">Fotoğraf URL:</label>
                                <input type="text" id="software_photo_<?php echo $index; ?>" name="software_cards[<?php echo $index; ?>][photo]" value="<?php echo esc_attr($card['photo'] ?? ''); ?>" style="width: 100%;">
                            </div>
                            <div class="form-field">
                                <label for="software_title_<?php echo $index; ?>">Başlık:</label>
                                <input type="text" id="software_title_<?php echo $index; ?>" name="software_cards[<?php echo $index; ?>][title]" value="<?php echo esc_attr($card['title'] ?? ''); ?>" style="width: 100%;">
                            </div>
                            <div class="form-field">
                                <label for="software_description_<?php echo $index; ?>">Açıklama:</label>
                                <textarea id="software_description_<?php echo $index; ?>" name="software_cards[<?php echo $index; ?>][description]" rows="3" style="width: 100%;"><?php echo esc_textarea($card['description'] ?? ''); ?></textarea>
                            </div>
                            <div class="form-field">
                                <label for="software_button_text_<?php echo $index; ?>">Buton Metni:</label>
                                <input type="text" id="software_button_text_<?php echo $index; ?>" name="software_cards[<?php echo $index; ?>][button_text]" value="<?php echo esc_attr($card['button_text'] ?? ''); ?>" style="width: 100%;">
                            </div>
                            <div class="form-field">
                                <label for="software_button_url_<?php echo $index; ?>">Buton URL:</label>
                                <input type="text" id="software_button_url_<?php echo $index; ?>" name="software_cards[<?php echo $index; ?>][button_url]" value="<?php echo esc_attr($card['button_url'] ?? ''); ?>" style="width: 100%;">
                            </div>
                            
                                     <!-- Son Sürümler Bölümü -->
                            <div class="versions-section">
                                <h5>Son Sürümler</h5>
                                <?php for ($v = 1; $v <= 3; $v++): ?>
                                    <div class="version-field">
                                        <div class="version-input-group">
                                            <div class="version-input">
                                                <label for="software_version_<?php echo $v; ?>_<?php echo $index; ?>">Sürüm <?php echo $v; ?>:</label>
                                                <input type="text" id="software_version_<?php echo $v; ?>_<?php echo $index; ?>" name="software_cards[<?php echo $index; ?>][versions][<?php echo $v; ?>][version]" value="<?php echo esc_attr($card['versions'][$v]['version'] ?? ''); ?>" placeholder="v1.0.0" style="width: 100%;">
                                            </div>
                                            <div class="version-input">
                                                <label for="software_version_link_<?php echo $v; ?>_<?php echo $index; ?>">Sürüm <?php echo $v; ?> Linki:</label>
                                                <input type="text" id="software_version_link_<?php echo $v; ?>_<?php echo $index; ?>" name="software_cards[<?php echo $index; ?>][versions][<?php echo $v; ?>][link]" value="<?php echo esc_attr($card['versions'][$v]['link'] ?? ''); ?>" placeholder="https://example.com/download/v1.0.0" style="width: 100%;">
                                            </div>
                                        </div>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" id="add-software-card" class="button">Yeni Yazılım Kartı Ekle</button>
    </div>

    <script>
    jQuery(document).ready(function($) {
        let cardIndex = <?php echo count($software_cards); ?>;

        $('#add-software-card').on('click', function() {
            const newCard = `
                <div class="software-card-item" data-index="${cardIndex}">
                    <div class="software-card-header">
                        <h4>Yazılım Kartı #${cardIndex + 1}</h4>
                        <button type="button" class="remove-software-card button">Kaldır</button>
                    </div>
                    <div class="software-card-content">
                        <div class="form-field">
                            <label for="software_photo_${cardIndex}">Fotoğraf URL:</label>
                            <input type="text" id="software_photo_${cardIndex}" name="software_cards[${cardIndex}][photo]" placeholder="https://example.com/image.jpg" style="width: 100%;">
                        </div>
                        <div class="form-field">
                            <label for="software_title_${cardIndex}">Başlık:</label>
                            <input type="text" id="software_title_${cardIndex}" name="software_cards[${cardIndex}][title]" placeholder="Yazılım Adı" style="width: 100%;">
                        </div>
                        <div class="form-field">
                            <label for="software_description_${cardIndex}">Açıklama:</label>
                            <textarea id="software_description_${cardIndex}" name="software_cards[${cardIndex}][description]" rows="3" placeholder="Bu yazılım hakkında kısa açıklama" style="width: 100%;"></textarea>
                        </div>
                        <div class="form-field">
                            <label for="software_button_text_${cardIndex}">Buton Metni:</label>
                            <input type="text" id="software_button_text_${cardIndex}" name="software_cards[${cardIndex}][button_text]" placeholder="İndir" style="width: 100%;">
                        </div>
                        <div class="form-field">
                            <label for="software_button_url_${cardIndex}">Buton URL:</label>
                            <input type="text" id="software_button_url_${cardIndex}" name="software_cards[${cardIndex}][button_url]" placeholder="https://example.com/download" style="width: 100%;">
                        </div>
                        
                               <!-- Son Sürümler Bölümü -->
                        <div class="versions-section">
                            <h5>Son Sürümler</h5>
                            <?php for ($v = 1; $v <= 3; $v++): ?>
                                <div class="version-field">
                                    <div class="version-input-group">
                                        <div class="version-input">
                                            <label for="software_version_<?php echo $v; ?>_${cardIndex}">Sürüm <?php echo $v; ?>:</label>
                                            <input type="text" id="software_version_<?php echo $v; ?>_${cardIndex}" name="software_cards[${cardIndex}][versions][<?php echo $v; ?>][version]" placeholder="v1.0.0" style="width: 100%;">
                                        </div>
                                        <div class="version-input">
                                            <label for="software_version_link_<?php echo $v; ?>_${cardIndex}">Sürüm <?php echo $v; ?> Linki:</label>
                                            <input type="text" id="software_version_link_<?php echo $v; ?>_${cardIndex}" name="software_cards[${cardIndex}][versions][<?php echo $v; ?>][link]" placeholder="https://example.com/download/v1.0.0" style="width: 100%;">
                                        </div>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            `;
            $('#software-cards-list').append(newCard);
            cardIndex++;
        });

        $(document).on('click', '.remove-software-card', function() {
            if (confirm('Bu yazılım kartını kaldırmak istediğinizden emin misiniz?')) {
                $(this).closest('.software-card-item').remove();
            }
        });
    });
    </script>

    <style>
    .software-card-item {
        border: 1px solid #ddd;
        margin-bottom: 20px;
        padding: 15px;
        background: #f9f9f9;
    }
    .software-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
    }
    .software-card-header h4 {
        margin: 0;
        color: #23282d;
    }
    .form-field {
        margin-bottom: 15px;
    }
    .form-field label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
    }
      /* Versions Section Styling */
    .versions-section {
        margin-top: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .versions-section h5 {
        margin: 0 0 15px 0;
        color: #24135f;
        font-size: 1rem;
        font-weight: 600;
    }

    .version-field {
        margin-bottom: 12px;
    }

    .version-input-group {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .version-input label {
        display: block;
        margin-bottom: 4px;
        font-weight: 600;
        color: #333;
        font-size: 0.9rem;
    }

    .version-input input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 0.9rem;
    }

    .version-input input:focus {
        outline: none;
        border-color: #79be20;
        box-shadow: 0 0 0 2px rgba(121, 190, 32, 0.1);
    }
    #add-software-card {
        background: #79be20;
        border-color: #79be20;
        color: white;
        margin-top: 10px;
    }
    #add-software-card:hover {
        background: #24135f;
        border-color: #24135f;
    }
    </style>
    <?php
}

function product_yazilimlar_callback($post) {
    $yazilimlar = get_post_meta($post->ID, '_yazilimlar', true);
    ?>
    <div style="background: #fff3cd; border: 1px solid #ffeaa7; padding: 10px; margin-bottom: 15px;">
        <p><strong>Uyarı:</strong> Yazılım meta alanı artık kart tabanlı sisteme geçmiştir. Eski metin içeriği aşağıda gösterilmektedir:</p>
    </div>
    <textarea name="yazilimlar" rows="5" style="width: 100%; background: #f8f9fa;"><?php echo esc_textarea($yazilimlar); ?></textarea>
    <p><em>Bu alan artık kullanılmamaktadır. Yeni yazılım kartları için yukarıdaki bölümü kullanın.</em></p>
    <?php
}

// Meta alanlarını kaydet
function save_product_custom_fields($post_id) {
    // Software cards kaydet
    if (isset($_POST['software_cards']) && wp_verify_nonce($_POST['software_cards_nonce'], 'save_software_cards')) {
        $software_cards = array_map('sanitize_software_card_data', $_POST['software_cards']);
        // Boş kartları filtrele
        $software_cards = array_filter($software_cards, function($card) {
            return !empty($card['title']) || !empty($card['description']);
        });
        update_post_meta($post_id, '_software_cards', $software_cards);
    }

    // Eski yazılım alanını da kaydet (geriye uyumluluk için)
    if (isset($_POST['yazilimlar'])) {
        update_post_meta($post_id, '_yazilimlar', sanitize_textarea_field($_POST['yazilimlar']));
    }
}
add_action('save_post', 'save_product_custom_fields');

function sanitize_software_card_data($card) {
   $sanitized_card = array(
        'photo' => esc_url_raw($card['photo'] ?? ''),
        'title' => sanitize_text_field($card['title'] ?? ''),
        'description' => sanitize_textarea_field($card['description'] ?? ''),
        'button_text' => sanitize_text_field($card['button_text'] ?? ''),
        'button_url' => esc_url_raw($card['button_url'] ?? ''),
        'versions' => array()
    );
        // Version fields'ları sanitize et
    if (isset($card['versions']) && is_array($card['versions'])) {
        for ($i = 1; $i <= 3; $i++) {
            if (isset($card['versions'][$i])) {
                $sanitized_card['versions'][$i] = array(
                    'version' => sanitize_text_field($card['versions'][$i]['version'] ?? ''),
                    'link' => esc_url_raw($card['versions'][$i]['link'] ?? '')
                );
            }
        }
    }

    return $sanitized_card;
}
// Ürün rating AJAX handler
function submit_product_rating_handler() {
    check_ajax_referer('product_rating_nonce', 'nonce');
    
    if (!is_user_logged_in()) {
        wp_send_json_error('Giriş yapmanız gerekiyor.');
        return;
    }
    
    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    $recaptcha = sanitize_text_field($_POST['recaptcha']);
    $user_id = get_current_user_id();
    
    // reCAPTCHA doğrulaması (isteğe bağlı)
    if (!empty($recaptcha)) {
        $secret_key = '6LdejOIrAAAAAFLO8D77R0aZmEq9Yi1dFR2HRNJl'; // Bu değeri wp-config.php'de tanımlayın
        $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
        
        $response = wp_remote_post($verify_url, array(
            'body' => array(
                'secret' => $secret_key,
                'response' => $recaptcha
            )
        ));
        
        if (is_wp_error($response)) {
            wp_send_json_error('reCAPTCHA doğrulaması başarısız.');
            return;
        }
        
        $body = wp_remote_retrieve_body($response);
        $result = json_decode($body, true);
        
        if (!$result['success']) {
            wp_send_json_error('reCAPTCHA doğrulaması başarısız.');
            return;
        }
    }
    
    if ($rating < 1 || $rating > 5) {
        wp_send_json_error('Geçersiz rating değeri.');
        return;
    }
    
    // Kullanıcının daha önce bu ürünü değerlendirip değerlendirmediğini kontrol et
    $existing_rating = get_user_meta($user_id, 'product_rating_' . $product_id, true);
    if ($existing_rating) {
        wp_send_json_error('Bu ürünü zaten değerlendirdiniz.');
        return;
    }
    
    // Rating'i kaydet
    update_user_meta($user_id, 'product_rating_' . $product_id, $rating);
    
    // Ürünün ortalama rating'ini güncelle
    update_product_average_rating($product_id);
    
    wp_send_json_success('Değerlendirmeniz kaydedildi.');
}
add_action('wp_ajax_submit_product_rating', 'submit_product_rating_handler');

// Ürün ortalama rating hesaplama
function update_product_average_rating($product_id) {
    global $wpdb;
    
    // Bu ürün için tüm rating'leri al
    $ratings = $wpdb->get_col($wpdb->prepare(
        "SELECT meta_value FROM {$wpdb->usermeta} WHERE meta_key = %s",
        'product_rating_' . $product_id
    ));
    
    if (empty($ratings)) {
        update_post_meta($product_id, '_average_rating', 0);
        update_post_meta($product_id, '_rating_count', 0);
        return;
    }
    
    $total = array_sum($ratings);
    $count = count($ratings);
    $average = round($total / $count, 1);
    
    update_post_meta($product_id, '_average_rating', $average);
    update_post_meta($product_id, '_rating_count', $count);
}

// Teklif talebi AJAX handler
function submit_quote_request_handler() {
    check_ajax_referer('quote_request_nonce', 'nonce');
    
    $product_id = intval($_POST['product_id']);
    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $message = sanitize_textarea_field($_POST['message']);
    
    if (empty($name) || empty($email)) {
        wp_send_json_error('Ad ve e-posta alanları zorunludur.');
        return;
    }
    
    if (!is_email($email)) {
        wp_send_json_error('Geçerli bir e-posta adresi girin.');
        return;
    }
    
    $product = wc_get_product($product_id);
    if (!$product) {
        wp_send_json_error('Ürün bulunamadı.');
        return;
    }
    
    // E-posta gönderme
    $to = get_option('admin_email');
    $subject = 'Yeni Teklif Talebi: ' . $product->get_name();
    
    $email_message = "Yeni bir teklif talebi alındı:\n\n";
    $email_message .= "Ürün: " . $product->get_name() . "\n";
    $email_message .= "Ad Soyad: " . $name . "\n";
    $email_message .= "E-posta: " . $email . "\n";
    $email_message .= "Telefon: " . $phone . "\n";
    $email_message .= "Mesaj: " . $message . "\n\n";
    $email_message .= "Ürün Linki: " . get_permalink($product_id) . "\n";
    
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );
    
    $sent = wp_mail($to, $subject, $email_message, $headers);
    
    if ($sent) {
        // Teklif talebini veritabanına kaydet
        global $wpdb;
        $table_name = $wpdb->prefix . 'quote_requests';
        
        // Tablo yoksa oluştur
        $wpdb->query("CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            product_id bigint(20) NOT NULL,
            name varchar(255) NOT NULL,
            email varchar(255) NOT NULL,
            phone varchar(50),
            message text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id)
        )");
        
        $wpdb->insert(
            $table_name,
            array(
                'product_id' => $product_id,
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'message' => $message
            ),
            array('%d', '%s', '%s', '%s', '%s')
        );
        
        wp_send_json_success('Teklif talebiniz başarıyla gönderildi.');
    } else {
        wp_send_json_error('E-posta gönderilirken bir hata oluştu.');
    }
}
add_action('wp_ajax_submit_quote_request', 'submit_quote_request_handler');
add_action('wp_ajax_nopriv_submit_quote_request', 'submit_quote_request_handler'); 


// Product comment system functions
function create_product_comments_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'product_comments';
    
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE IF NOT EXISTS $table_name (
        id bigint(20) NOT NULL AUTO_INCREMENT,
        product_id bigint(20) NOT NULL,
        comment_name varchar(255) NOT NULL,
        comment_email varchar(255) NOT NULL,
        comment_text text NOT NULL,
        comment_date datetime DEFAULT CURRENT_TIMESTAMP,
        is_approved tinyint(1) DEFAULT 0,
        ip_address varchar(45),
        PRIMARY KEY (id),
        KEY product_id (product_id),
        KEY is_approved (is_approved)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}
add_action('after_switch_theme', 'create_product_comments_table');

// Submit product comment handler
function submit_product_comment() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'product_comment_nonce')) {
        wp_send_json_error('Güvenlik doğrulaması başarısız.');
        return;
    }
    
    // Verify reCAPTCHA
    $recaptcha_response = sanitize_text_field($_POST['recaptcha']);
    if (empty($recaptcha_response)) {
        wp_send_json_error('reCAPTCHA doğrulaması gerekli.');
        return;
    }
    
    // Verify reCAPTCHA with Google
    $secret_key = '6LcYourSecretKeyHere'; // Replace with your actual secret key
    $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
    $response = wp_remote_post($verify_url, array(
        'body' => array(
            'secret' => $secret_key,
            'response' => $recaptcha_response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        )
    ));
    
    if (is_wp_error($response)) {
        wp_send_json_error('reCAPTCHA doğrulaması başarısız.');
        return;
    }
    
    $response_body = wp_remote_retrieve_body($response);
    $result = json_decode($response_body, true);
    
    if (!$result['success']) {
        wp_send_json_error('reCAPTCHA doğrulaması başarısız.');
        return;
    }
    
    // Get and validate data
    $product_id = intval($_POST['product_id']);
    $comment_name = sanitize_text_field($_POST['comment_name']);
    $comment_email = sanitize_email($_POST['comment_email']);
    $comment_text = sanitize_textarea_field($_POST['comment_text']);
    
    if (!$product_id || empty($comment_name) || empty($comment_email) || empty($comment_text)) {
        wp_send_json_error('Tüm alanları doldurun.');
        return;
    }
    
    if (!is_email($comment_email)) {
        wp_send_json_error('Geçerli bir e-posta adresi girin.');
        return;
    }
    
    // Check for spam (same IP, same comment in last 5 minutes)
    global $wpdb;
    $table_name = $wpdb->prefix . 'product_comments';
    $user_ip = $_SERVER['REMOTE_ADDR'];
    
    $recent_comment = $wpdb->get_var($wpdb->prepare(
        "SELECT id FROM $table_name 
         WHERE ip_address = %s AND comment_text = %s 
         AND comment_date > DATE_SUB(NOW(), INTERVAL 5 MINUTE)",
        $user_ip, $comment_text
    ));
    
    if ($recent_comment) {
        wp_send_json_error('Aynı yorumu çok kısa süre önce gönderdiniz.');
        return;
    }
    
    // Create table if not exists
    create_product_comments_table();
    
    // Insert comment
    $result = $wpdb->insert(
        $table_name,
        array(
            'product_id' => $product_id,
            'comment_name' => $comment_name,
            'comment_email' => $comment_email,
            'comment_text' => $comment_text,
            'ip_address' => $user_ip,
            'is_approved' => 0 // Comments need approval by default
        ),
        array('%d', '%s', '%s', '%s', '%s', '%d')
    );
    
    if ($result) {
        wp_send_json_success('Yorumunuz başarıyla gönderildi. Onaylandıktan sonra görünecektir.');
    } else {
        wp_send_json_error('Yorum gönderilirken bir hata oluştu.');
    }
}
add_action('wp_ajax_submit_product_comment', 'submit_product_comment');
add_action('wp_ajax_nopriv_submit_product_comment', 'submit_product_comment');

// Get approved product comments
function get_product_comments($product_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'product_comments';
    
    // Check if table exists
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        return array();
    }
    
    $comments = $wpdb->get_results($wpdb->prepare(
        "SELECT * FROM $table_name 
         WHERE product_id = %d AND is_approved = 1 
         ORDER BY comment_date DESC",
        $product_id
    ));
    
    return $comments ? $comments : array();
}

// Admin menu for managing comments
function add_product_comments_menu() {
    add_menu_page(
        'Ürün Yorumları',
        'Ürün Yorumları',
        'manage_options',
        'product-comments',
        'render_product_comments_page',
        'dashicons-admin-comments',
        25
    );
}
add_action('admin_menu', 'add_product_comments_menu');

// Render product comments admin page
function render_product_comments_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'product_comments';
    
    // Handle approve/reject actions
    if (isset($_GET['action']) && isset($_GET['comment_id'])) {
        $comment_id = intval($_GET['comment_id']);
        $action = sanitize_text_field($_GET['action']);
        
        if ($action === 'approve') {
            $wpdb->update($table_name, array('is_approved' => 1), array('id' => $comment_id));
            echo '<div class="notice notice-success"><p>Yorum onaylandı.</p></div>';
        } elseif ($action === 'reject') {
            $wpdb->delete($table_name, array('id' => $comment_id));
            echo '<div class="notice notice-success"><p>Yorum silindi.</p></div>';
        }
    }
    
    // Get all comments
    $comments = $wpdb->get_results("
        SELECT c.*, p.post_title 
        FROM $table_name c
        LEFT JOIN {$wpdb->posts} p ON c.product_id = p.ID
        ORDER BY c.comment_date DESC
    ");
    
    ?>
    <div class="wrap">
        <h1>Ürün Yorumları</h1>
        
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th>Ürün</th>
                    <th>İsim</th>
                    <th>E-posta</th>
                    <th>Yorum</th>
                    <th>Tarih</th>
                    <th>Durum</th>
                    <th>İşlemler</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($comments): ?>
                    <?php foreach ($comments as $comment): ?>
                        <tr>
                            <td><?php echo esc_html($comment->post_title); ?></td>
                            <td><?php echo esc_html($comment->comment_name); ?></td>
                            <td><?php echo esc_html($comment->comment_email); ?></td>
                            <td><?php echo esc_html(wp_trim_words($comment->comment_text, 10)); ?></td>
                            <td><?php echo date('d.m.Y H:i', strtotime($comment->comment_date)); ?></td>
                            <td>
                                <?php if ($comment->is_approved): ?>
                                    <span style="color: green;">Onaylandı</span>
                                <?php else: ?>
                                    <span style="color: orange;">Bekliyor</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!$comment->is_approved): ?>
                                    <a href="?page=product-comments&action=approve&comment_id=<?php echo $comment->id; ?>" class="button button-primary">Onayla</a>
                                <?php endif; ?>
                                <a href="?page=product-comments&action=reject&comment_id=<?php echo $comment->id; ?>" class="button button-secondary" onclick="return confirm('Bu yorumu silmek istediğinizden emin misiniz?')">Sil</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Henüz yorum bulunmuyor.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
} 

// WooCommerce sonuç sayısını kaldır
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );

// WooCommerce sıralama dropdown'unu kaldır
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

// Ürün meta (kategori, etiket) kısmını kaldır
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );

remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );


// Anonymous rating system for products
function submit_product_rating_anonymous() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'anonymous_rating_nonce')) {
        wp_send_json_error('Güvenlik doğrulaması başarısız.');
        return;
    }
    
    // Verify reCAPTCHA
    $recaptcha_response = sanitize_text_field($_POST['recaptcha']);
    if (empty($recaptcha_response)) {
        wp_send_json_error('reCAPTCHA doğrulaması gerekli.');
        return;
    }
    
    // Verify reCAPTCHA with Google
    $secret_key = '6LcYourSecretKeyHere'; // Replace with your actual secret key
    $verify_url = 'https://www.google.com/recaptcha/api/siteverify';
    $response = wp_remote_post($verify_url, array(
        'body' => array(
            'secret' => $secret_key,
            'response' => $recaptcha_response,
            'remoteip' => $_SERVER['REMOTE_ADDR']
        )
    ));
    
    if (is_wp_error($response)) {
        wp_send_json_error('reCAPTCHA doğrulaması başarısız.');
        return;
    }
    
    $response_body = wp_remote_retrieve_body($response);
    $result = json_decode($response_body, true);
    
    if (!$result['success']) {
        wp_send_json_error('reCAPTCHA doğrulaması başarısız.');
        return;
    }
    
    // Get and validate data
    $product_id = intval($_POST['product_id']);
    $rating = intval($_POST['rating']);
    
    if (!$product_id || $rating < 1 || $rating > 5) {
        wp_send_json_error('Geçersiz veri.');
        return;
    }
    
    // Check if user already rated (by IP address for anonymous users)
    $user_ip = $_SERVER['REMOTE_ADDR'];
    $existing_rating = get_post_meta($product_id, '_anonymous_rating_' . md5($user_ip), true);
    
    if ($existing_rating) {
        wp_send_json_error('Bu ürünü zaten değerlendirdiniz.');
        return;
    }
    
    // Save the rating
    add_post_meta($product_id, '_anonymous_rating_' . md5($user_ip), $rating);
    
    // Update average rating
    update_product_rating_average($product_id);
    
    wp_send_json_success('Değerlendirmeniz kaydedildi.');
}
add_action('wp_ajax_submit_product_rating_anonymous', 'submit_product_rating_anonymous');
add_action('wp_ajax_nopriv_submit_product_rating_anonymous', 'submit_product_rating_anonymous');

// Update product rating average
function update_product_rating_average($product_id) {
    global $wpdb;
    
    // Get all anonymous ratings for this product
    $anonymous_ratings = $wpdb->get_results($wpdb->prepare(
        "SELECT meta_value FROM {$wpdb->postmeta} 
         WHERE post_id = %d AND meta_key LIKE '_anonymous_rating_%'",
        $product_id
    ));
    
    // Get logged-in user ratings (if any exist)
    $user_ratings = $wpdb->get_results($wpdb->prepare(
        "SELECT meta_value FROM {$wpdb->postmeta} 
         WHERE post_id = %d AND meta_key LIKE '_user_rating_%'",
        $product_id
    ));
    
    $all_ratings = array_merge($anonymous_ratings, $user_ratings);
    
    if (empty($all_ratings)) {
        update_post_meta($product_id, '_average_rating', 0);
        update_post_meta($product_id, '_rating_count', 0);
        return;
    }
    
    $total_rating = 0;
    $count = 0;
    
    foreach ($all_ratings as $rating_obj) {
        $rating_value = floatval($rating_obj->meta_value);
        if ($rating_value > 0) {
            $total_rating += $rating_value;
            $count++;
        }
    }
    
    $average_rating = $count > 0 ? round($total_rating / $count, 1) : 0;
    
    update_post_meta($product_id, '_average_rating', $average_rating);
    update_post_meta($product_id, '_rating_count', $count);
}
// Tekil ürün sayfasında gereksiz WooCommerce galeri asset'lerini kaldır
function newtheme_optimize_single_product_assets() {
    if (function_exists('is_product') && is_product()) {
        // Photoswipe ve zoom/flexslider (tema özel galerisi kullanıldığı için gereksiz)
        wp_dequeue_script('photoswipe');
        wp_dequeue_script('photoswipe-ui-default');
        wp_dequeue_style('photoswipe');
        wp_dequeue_style('photoswipe-default-skin');

        wp_dequeue_script('zoom');
        wp_dequeue_script('flexslider');

        // Eski WooCommerce prettyPhoto kalıntıları için güvenlik amaçlı
        wp_dequeue_style('woocommerce_prettyPhoto_css');
        wp_dequeue_script('prettyPhoto');
        wp_dequeue_script('prettyPhoto-init');
    }
}
add_action('wp_enqueue_scripts', 'newtheme_optimize_single_product_assets', 100);


remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );

function woocommerce_template_single_excerpt() {
        return;
}



// Breadcrumb fonksiyonu
function custom_breadcrumb_excluded_product_cat_slugs() {
    return apply_filters('custom_breadcrumb_excluded_product_cat_slugs', array(
        'onloi-akilli-teknoloji-urunleri',
        'tum-urunler',
        'uncategorized',
    ));
}

function custom_breadcrumb_is_excluded_product_cat($term) {
    return $term && !is_wp_error($term) && in_array($term->slug, custom_breadcrumb_excluded_product_cat_slugs(), true);
}

function custom_breadcrumb_get_product_category($product_id) {
    $product_cats = wp_get_post_terms($product_id, 'product_cat');
    if (empty($product_cats) || is_wp_error($product_cats)) {
        return null;
    }

    $candidates = array();
    foreach ($product_cats as $cat) {
        if (!custom_breadcrumb_is_excluded_product_cat($cat)) {
            $candidates[] = $cat;
        }
    }

    if (empty($candidates)) {
        $candidates = $product_cats;
    }

    $selected_cat = null;
    $selected_depth = -1;
    foreach ($candidates as $cat) {
        $depth = count(get_ancestors($cat->term_id, 'product_cat'));
        if ($depth > $selected_depth) {
            $selected_cat = $cat;
            $selected_depth = $depth;
        }
    }

    return $selected_cat;
}

function custom_breadcrumb() {
    // Breadcrumb'ı sadece frontend'de göster
    if (is_admin()) return;
    
    $home_title = 'Anasayfa';
    $home_url = home_url('/');
    $page_title = '';
    
    // Sayfa başlığını belirle
    if (is_shop()) {
        $page_title = 'Ürünler';
    } elseif (is_product_category()) {
        $current_cat = get_queried_object();
        $page_title = $current_cat->name;
    } elseif (function_exists('is_product') && is_product()) {
        $page_title = get_the_title();
    } elseif (is_page()) {
        $page = get_queried_object();
        $page_title = $page->post_title;
    } elseif (is_single()) {
        $page_title = get_the_title();
    } elseif (is_category()) {
        $category = get_queried_object();
        $page_title = $category->name;
    } elseif (is_tag()) {
        $page_title = single_tag_title('', false);
    } elseif (is_author()) {
        $page_title = 'Yazar: ' . get_the_author();
    } elseif (is_search()) {
        $page_title = 'Arama: ' . get_search_query();
    } elseif (is_404()) {
        $page_title = 'Sayfa Bulunamadı';
    }
    
    // Banner ve breadcrumb wrapper başlat
    echo '<div class="breadcrumb-banner-wrapper">';
    
    // Banner bölümü
    echo '<div class="breadcrumb-banner">';
    echo '<div class="breadcrumb-banner-overlay"></div>';
    echo '<div class="breadcrumb-banner-content">';
    echo '<h1 class="page-title">' . esc_html($page_title) . '</h1>';
    echo '</div>';
    echo '</div>';
    
    // Breadcrumb navigasyon
    echo '<nav class="custom-breadcrumb" aria-label="breadcrumb">';
    echo '<div class="container">';
    echo '<ol class="breadcrumb-list">';
    
    // Anasayfa linki
    echo '<li class="breadcrumb-item"><a href="' . esc_url($home_url) . '"><i class="fas fa-home"></i> <span>' . esc_html($home_title) . '</span></a></li>';
    
    if (is_shop()) {
        // Shop sayfası
        echo '<li class="breadcrumb-item active" aria-current="page">Ürünler</li>';
        
    } elseif (is_product_category()) {
        // Ürün kategorisi
        $current_cat = get_queried_object();
        
        // Shop linkini ekle
        echo '<li class="breadcrumb-item"><a href="' . esc_url(wc_get_page_permalink('shop')) . '">Ürünler</a></li>';
        
        // Üst kategorileri göster
        if ($current_cat->parent != 0) {
            $parent_cats = array();
            $parent_id = $current_cat->parent;
            
            while ($parent_id) {
                $parent = get_term($parent_id, 'product_cat');
                if (!is_wp_error($parent)) {
                    $parent_cats[] = $parent;
                    $parent_id = $parent->parent;
                } else {
                    break;
                }
            }
            
            // Üst kategorileri ters sırada göster
            $parent_cats = array_reverse($parent_cats);
            foreach ($parent_cats as $parent_cat) {
                echo '<li class="breadcrumb-item"><a href="' . esc_url(get_term_link($parent_cat)) . '">' . esc_html($parent_cat->name) . '</a></li>';
            }
        }
        
        echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html($current_cat->name) . '</li>';
        
    } elseif (function_exists('is_product') && is_product()) {
        // Tekil ürün sayfası
        global $post, $product;
        
        // Shop linkini ekle
        echo '<li class="breadcrumb-item"><a href="' . esc_url(wc_get_page_permalink('shop')) . '">Ürünler</a></li>';
        
        // Ürün kategorilerini göster
        $main_cat = custom_breadcrumb_get_product_category($post->ID);
        if ($main_cat) {
            
            // Kategori hiyerarşisini oluştur
            if ($main_cat->parent != 0) {
                $parent_cats = array();
                $parent_id = $main_cat->parent;
                
                while ($parent_id) {
                    $parent = get_term($parent_id, 'product_cat');
                    if (!is_wp_error($parent)) {
                        $parent_cats[] = $parent;
                        $parent_id = $parent->parent;
                    } else {
                        break;
                    }
                }
                
                // Üst kategorileri ters sırada göster
                $parent_cats = array_reverse($parent_cats);
                foreach ($parent_cats as $parent_cat) {
                    if (custom_breadcrumb_is_excluded_product_cat($parent_cat)) {
                        continue;
                    }

                    echo '<li class="breadcrumb-item"><a href="' . esc_url(get_term_link($parent_cat)) . '">' . esc_html($parent_cat->name) . '</a></li>';
                }
            }
            
            echo '<li class="breadcrumb-item"><a href="' . esc_url(get_term_link($main_cat)) . '">' . esc_html($main_cat->name) . '</a></li>';
        }
        
        echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html(get_the_title()) . '</li>';
        
    } elseif (is_page()) {
        // Sayfa
        $page = get_queried_object();
        
        // Üst sayfaları göster
        if ($page->post_parent) {
            $parent_pages = array();
            $parent_id = $page->post_parent;
            
            while ($parent_id) {
                $parent = get_post($parent_id);
                if ($parent) {
                    $parent_pages[] = $parent;
                    $parent_id = $parent->post_parent;
                } else {
                    break;
                }
            }
            
            // Üst sayfaları ters sırada göster
            $parent_pages = array_reverse($parent_pages);
            foreach ($parent_pages as $parent_page) {
                echo '<li class="breadcrumb-item"><a href="' . esc_url(get_permalink($parent_page->ID)) . '">' . esc_html($parent_page->post_title) . '</a></li>';
            }
        }
        
        echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html($page->post_title) . '</li>';
        
    } elseif (is_single()) {
        // Tekil yazı
        $post_type = get_post_type();
        $post_type_object = get_post_type_object($post_type);
        
        if ($post_type_object && $post_type !== 'post') {
            echo '<li class="breadcrumb-item"><a href="' . esc_url(get_post_type_archive_link($post_type)) . '">' . esc_html($post_type_object->labels->name) . '</a></li>';
        }
        
        // Kategorileri göster (sadece post için)
        if ($post_type === 'post') {
            $categories = get_the_category();
            if (!empty($categories)) {
                $category = $categories[0];
                echo '<li class="breadcrumb-item"><a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a></li>';
            }
        }
        
        echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html(get_the_title()) . '</li>';
        
    } elseif (is_category()) {
        // Kategori
        $category = get_queried_object();
        
        // Üst kategorileri göster
        if ($category->parent != 0) {
            $parent_cats = array();
            $parent_id = $category->parent;
            
            while ($parent_id) {
                $parent = get_category($parent_id);
                if ($parent && !is_wp_error($parent)) {
                    $parent_cats[] = $parent;
                    $parent_id = $parent->parent;
                } else {
                    break;
                }
            }
            
            // Üst kategorileri ters sırada göster
            $parent_cats = array_reverse($parent_cats);
            foreach ($parent_cats as $parent_cat) {
                echo '<li class="breadcrumb-item"><a href="' . esc_url(get_category_link($parent_cat->term_id)) . '">' . esc_html($parent_cat->name) . '</a></li>';
            }
        }
        
        echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html($category->name) . '</li>';
        
    } elseif (is_tag()) {
        // Etiket
        echo '<li class="breadcrumb-item active" aria-current="page">' . esc_html(single_tag_title('', false)) . '</li>';
        
    } elseif (is_author()) {
        // Yazar
        echo '<li class="breadcrumb-item active" aria-current="page">Yazar: ' . esc_html(get_the_author()) . '</li>';
        
    } elseif (is_search()) {
        // Arama
        echo '<li class="breadcrumb-item active" aria-current="page">Arama: ' . esc_html(get_search_query()) . '</li>';
        
    } elseif (is_404()) {
        // 404
        echo '<li class="breadcrumb-item active" aria-current="page">Sayfa Bulunamadı</li>';
    }
    
    echo '</ol>';
    echo '</div>';
    echo '</nav>';
    echo '</div>';
}

// Breadcrumb stillerini ekle
function custom_breadcrumb_styles() {
    ?>
    <style>
    .breadcrumb-banner-wrapper {
        margin-bottom: 30px;
    }
    
    .breadcrumb-banner {
        position: relative;
        height: 300px;
        background-image: url('https://onloi.com/wp-content/uploads/2025/10/akilli-ev-sistemleri.webp');
        background-size: cover;
        border-radius: 20px 20px 0px 0px;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .breadcrumb-banner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(36, 19, 95, 0.85) 0%, rgba(121, 190, 32, 0.75) 100%);
        z-index: 0;
    }
    
    .breadcrumb-banner-content {
        position: relative;
        z-index: 2;
        text-align: center;
        padding: 0 20px;
        z-index: 0;
    }
    
    .breadcrumb-banner .page-title {
        color: #ffffff;
        font-size: 3rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        letter-spacing: -0.5px;
        animation: fadeInUp 0.6s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .custom-breadcrumb {
        background: #ffffff;
        padding: 15px 0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .custom-breadcrumb .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 15px;
    }
    
    .breadcrumb-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        list-style: none;
        margin: 0;
        padding: 0;
        font-size: 0.9rem;
    }
    
    .breadcrumb-item {
        display: flex;
        align-items: center;
    }
    
    .breadcrumb-item:not(:last-child)::after {
        content: '';
        display: inline-block;
        width: 0;
        height: 0;
        border-left: 6px solid #79be20;
        border-top: 6px solid transparent;
        border-bottom: 6px solid transparent;
        margin: 0 12px;
        opacity: 0.7;
    }
    
    .breadcrumb-item a {
        color: #24135f;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        padding: 8px 12px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .breadcrumb-item a:hover {
        background: #79be20;
        color: #ffffff;
        transform: translateY(-1px);
    }
    
    .breadcrumb-item.active {
        color: #666;
        font-weight: 600;
        padding: 8px 12px;
        background: rgba(121, 190, 32, 0.1);
        border-radius: 6px;
    }
    
    .breadcrumb-item i {
        font-size: 0.85rem;
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .breadcrumb-banner {
            height: 250px;
        }
        
        .breadcrumb-banner .page-title {
            font-size: 2.5rem;
        }
    }
    
    @media (max-width: 768px) {
        .breadcrumb-banner {
            height: 200px;
        }
        
        .breadcrumb-banner .page-title {
            font-size: 2rem;
        }
        
        .custom-breadcrumb {
            padding: 10px 0;
        }
        
        .breadcrumb-list {
            font-size: 0.8rem;
        }
        
        .breadcrumb-item:not(:last-child)::after {
            border-left-width: 5px;
            border-top-width: 5px;
            border-bottom-width: 5px;
            margin: 0 8px;
        }
        
        .breadcrumb-item a,
        .breadcrumb-item.active {
            padding: 6px 8px;
        }
    }
    
    @media (max-width: 480px) {
        .breadcrumb-banner {
            height: 150px;
        }
        
        .breadcrumb-banner .page-title {
            font-size: 1.5rem;
        }
        
        .breadcrumb-list {
            font-size: 0.75rem;
        }
        
        .breadcrumb-item a span {
            display: none;
        }
        
        .breadcrumb-item:not(:last-child)::after {
            margin: 0 6px;
        }
    }
    </style>
    <?php
}
add_action('wp_head', 'custom_breadcrumb_styles');


// Custom Product Code Field for WooCommerce
// Add custom product code meta box
function add_product_code_meta_box() {
    add_meta_box(
        'product_code_meta_box',
        'Ürün Kodu',
        'product_code_meta_box_callback',
        'product',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'add_product_code_meta_box');
// Make product code searchable
function search_product_code($search, $wp_query) {
    global $wpdb;
    
    if (empty($search)) {
        return $search;
    }
    
    $search_term = $wp_query->query_vars['s'];
    
    if (empty($search_term)) {
        return $search;
    }
    
    // Meta alanında arama yap
    $search .= " OR EXISTS (
        SELECT * FROM {$wpdb->postmeta} 
        WHERE {$wpdb->postmeta}.post_id = {$wpdb->posts}.ID
        AND {$wpdb->postmeta}.meta_key = '_product_code'
        AND {$wpdb->postmeta}.meta_value LIKE '%" . esc_sql($wpdb->esc_like($search_term)) . "%'
    )";
    
    return $search;
}
add_filter('posts_search', 'search_product_code', 500, 2);

/**
 * WooCommerce shop sayfasında ürün koduna göre filtreleme.
 * archive-product.php toolbar aramasından gelen ?product_code=... parametresini kullanır.
 * TÜM ürünlerde arama yapar.
 */
add_action('woocommerce_product_query', 'onloi_filter_products_by_code_query', 10, 2);
function onloi_filter_products_by_code_query($q, $instance) {
    if (!isset($_GET['product_code'])) {
        return;
    }

    $code = sanitize_text_field(wp_unslash($_GET['product_code']));
    if ($code === '') {
        return;
    }

    // Kategori/tag kısıtlamasını kaldır - tüm ürünlerde ara
    $q->set('tax_query', array());
    
    // Meta query ile ürün koduna göre filtrele
    $meta_query = $q->get('meta_query');
    if (!is_array($meta_query)) {
        $meta_query = array();
    }
    
    $meta_query[] = array(
        'key'     => '_product_code',
        'value'   => $code,
        'compare' => 'LIKE',
    );
    
    $q->set('meta_query', $meta_query);
}

/**
 * AJAX: Ürün koduna göre ürün listesini filtrele (shop/kategori/tag bağlamı dahil).
 */
add_action('wp_ajax_onloi_filter_products_by_code', 'onloi_filter_products_by_code_ajax');
add_action('wp_ajax_nopriv_onloi_filter_products_by_code', 'onloi_filter_products_by_code_ajax');
function onloi_filter_products_by_code_ajax() {
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'onloi_product_code_filter')) {
        wp_send_json_error(array('message' => 'Güvenlik doğrulaması başarısız.'));
    }

    $code = isset($_POST['product_code']) ? sanitize_text_field(wp_unslash($_POST['product_code'])) : '';
    $taxonomy = isset($_POST['taxonomy']) ? sanitize_text_field(wp_unslash($_POST['taxonomy'])) : '';
    $term_id = isset($_POST['term_id']) ? absint($_POST['term_id']) : 0;

    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => function_exists('wc_get_default_products_per_page') ? (int) wc_get_default_products_per_page() : 12,
        'no_found_rows'  => true,
    );

    if ($taxonomy && $term_id && in_array($taxonomy, array('product_cat', 'product_tag'), true)) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => $taxonomy,
                'field'    => 'term_id',
                'terms'    => array($term_id),
            ),
        );
    }

    if ($code !== '') {
        $args['meta_query'] = array(
            array(
                'key'     => '_product_code',
                'value'   => $code,
                'compare' => 'LIKE',
            ),
        );
    }

    $loop = new WP_Query($args);

    ob_start();
    if ($loop->have_posts()) {
        woocommerce_product_loop_start();
        while ($loop->have_posts()) {
            $loop->the_post();
            wc_get_template_part('content', 'product');
        }
        woocommerce_product_loop_end();
    } else {
        echo '<p class="woocommerce-info">Sonuç bulunamadı.</p>';
    }
    $html = ob_get_clean();

    wp_reset_postdata();

    wp_send_json_success(array(
        'html'  => $html,
        'count' => (int) $loop->post_count,
    ));
}


// Display product code in search results (optional)
function display_product_code_in_search() {
    if (is_search() && get_post_type() === 'product') {
        $product_code = get_post_meta(get_the_ID(), '_product_code', true);
        if (!empty($product_code)) {
            echo '<div class="result-meta"><span class="result-meta-item">🏷️ Ürün Kodu: ' . esc_html($product_code) . '</span></div>';
        }
    }
}
// Product FAQ Meta Box
function add_product_faq_meta_box() {
    add_meta_box(
        'product_faq_meta_box',
        'Sıkça Sorulan Sorular (SSS)',
        'product_faq_meta_box_callback',
        'product',
        'normal',
        'default'
    );
}
add_action('add_meta_boxes', 'add_product_faq_meta_box');


// Meta box callback function
function product_code_meta_box_callback($post) {
    wp_nonce_field('product_code_meta_box', 'product_code_meta_box_nonce');
    $value = get_post_meta($post->ID, '_product_code', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="product_code_field">Ürün Kodu:</label></th>
            <td>
                <input type="text" id="product_code_field" name="_product_code" value="<?php echo esc_attr($value); ?>" placeholder="Örn: PRD-001" style="width: 100%;" />
                <p class="description">Bu ürün için özel kod girin. Bu kod ürün listesinde görüntülenecektir.</p>
            </td>
        </tr>
    </table>
    <?php
}

// Save custom product code field
function save_product_code_field($post_id) {
    // Verify nonce
    if (!isset($_POST['product_code_meta_box_nonce']) || !wp_verify_nonce($_POST['product_code_meta_box_nonce'], 'product_code_meta_box')) {
        return;
    }

    // Check if user has permission to edit
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Don't save during autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Save the product code
    if (isset($_POST['_product_code'])) {
        $product_code = sanitize_text_field($_POST['_product_code']);
        if (!empty($product_code)) {
            update_post_meta($post_id, '_product_code', $product_code);
        } else {
            delete_post_meta($post_id, '_product_code');
        }
    }
}
add_action('save_post', 'save_product_code_field');



// Display product code in admin product list
function display_product_code_in_admin($column, $post_id) {
    if ($column == 'product_code') {
        $product_code = get_post_meta($post_id, '_product_code', true);
        echo $product_code ? '<strong>' . esc_html($product_code) . '</strong>' : '—';
    }
}
add_action('manage_product_posts_custom_column', 'display_product_code_in_admin', 10, 2);

// Add product code column to admin product list
function add_product_code_column($columns) {
    $new_columns = array();
    foreach ($columns as $key => $column) {
        $new_columns[$key] = $column;
        if ($key == 'name') {
            $new_columns['product_code'] = __('Ürün Kodu', 'woocommerce');
        }
    }
    return $new_columns;
}
add_filter('manage_edit-product_columns', 'add_product_code_column');

// Make product code column sortable
function make_product_code_column_sortable($columns) {
    $columns['product_code'] = 'product_code';
    return $columns;
}
add_filter('manage_edit-product_sortable_columns', 'make_product_code_column_sortable');

// Handle sorting by product code
function product_code_orderby($query) {
    if (!is_admin()) {
        return;
    }

    $orderby = $query->get('orderby');
    if ('product_code' == $orderby) {
        $query->set('meta_key', '_product_code');
        $query->set('orderby', 'meta_value');
    }
}
add_action('pre_get_posts', 'product_code_orderby'); 

remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
// Save Product FAQs
function save_product_faqs($post_id) {
    // Verify nonce
    if (!isset($_POST['product_faq_meta_box_nonce']) || !wp_verify_nonce($_POST['product_faq_meta_box_nonce'], 'product_faq_meta_box')) {
        return;
    }

    // Check if user has permission to edit
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Don't save during autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Save FAQs
    if (isset($_POST['_product_faqs'])) {
        $faqs = array();
        foreach ($_POST['_product_faqs'] as $faq) {
            $question = sanitize_text_field($faq['question']);
            $answer = sanitize_textarea_field($faq['answer']);
            
            if (!empty($question) || !empty($answer)) {
                $faqs[] = array(
                    'question' => $question,
                    'answer' => $answer
                );
            }
        }
        
        if (!empty($faqs)) {
            update_post_meta($post_id, '_product_faqs', $faqs);
        } else {
            delete_post_meta($post_id, '_product_faqs');
        }
    } else {
        delete_post_meta($post_id, '_product_faqs');
    }
}
add_action('save_post', 'save_product_faqs');

// FAQ Meta Box Callback
function product_faq_meta_box_callback($post) {
    wp_nonce_field('product_faq_meta_box', 'product_faq_meta_box_nonce');
    $faqs = get_post_meta($post->ID, '_product_faqs', true);
    
    if (!is_array($faqs)) {
        $faqs = array();
    }
    ?>
    <div id="faq-container">
        <div id="faq-items">
            <?php
            if (!empty($faqs)) {
                foreach ($faqs as $index => $faq) {
                    ?>
                    <div class="faq-item-admin" data-index="<?php echo $index; ?>">
                        <div class="faq-item-header">
                            <h4>Soru <?php echo ($index + 1); ?></h4>
                            <button type="button" class="button remove-faq">Sil</button>
                        </div>
                        <table class="form-table">
                            <tr>
                                <th><label>Soru:</label></th>
                                <td>
                                    <input type="text" name="_product_faqs[<?php echo $index; ?>][question]" value="<?php echo esc_attr($faq['question']); ?>" style="width: 100%;" placeholder="Örn: Bu ürünün garantisi var mı?" />
                                </td>
                            </tr>
                            <tr>
                                <th><label>Cevap:</label></th>
                                <td>
                                    <textarea name="_product_faqs[<?php echo $index; ?>][answer]" rows="4" style="width: 100%;" placeholder="Cevabınızı buraya yazın..."><?php echo esc_textarea($faq['answer']); ?></textarea>
                                </td>
                            </tr>
                        </table>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
        <button type="button" id="add-faq" class="button button-primary">Yeni Soru Ekle</button>
    </div>
    
    <style>
        #faq-container {
            padding: 15px 0;
        }
        .faq-item-admin {
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .faq-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #79be20;
        }
        .faq-item-header h4 {
            margin: 0;
            color: #24135f;
        }
        .remove-faq {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        .remove-faq:hover {
            background: #c82333;
        }
        #add-faq {
            margin-top: 10px;
        }
    </style>
    
    <script>
    jQuery(document).ready(function($) {
        var faqIndex = <?php echo count($faqs); ?>;
        
        $('#add-faq').on('click', function() {
            var newFaq = '<div class="faq-item-admin" data-index="' + faqIndex + '">' +
                '<div class="faq-item-header">' +
                '<h4>Soru ' + (faqIndex + 1) + '</h4>' +
                '<button type="button" class="button remove-faq">Sil</button>' +
                '</div>' +
                '<table class="form-table">' +
                '<tr>' +
                '<th><label>Soru:</label></th>' +
                '<td><input type="text" name="_product_faqs[' + faqIndex + '][question]" style="width: 100%;" placeholder="Örn: Bu ürünün garantisi var mı?" /></td>' +
                '</tr>' +
                '<tr>' +
                '<th><label>Cevap:</label></th>' +
                '<td><textarea name="_product_faqs[' + faqIndex + '][answer]" rows="4" style="width: 100%;" placeholder="Cevabınızı buraya yazın..."></textarea></td>' +
                '</tr>' +
                '</table>' +
                '</div>';
            
            $('#faq-items').append(newFaq);
            faqIndex++;
        });
        
        $(document).on('click', '.remove-faq', function() {
            if (confirm('Bu soruyu silmek istediğinizden emin misiniz?')) {
                $(this).closest('.faq-item-admin').remove();
            }
        });
    });
    </script>
    <?php
}

// Select2 CSS ve JS enqueue
// Select2 CSS ve JS enqueue
add_action('wp_enqueue_scripts', 'onloi_enqueue_select2_for_cf7');
function onloi_enqueue_select2_for_cf7() {
    // Select2 sadece ürün detayındaki "Teklif Alın" formunda kullanılıyor.
    // Diğer sayfalarda gereksiz CSS/JS yüklemeyelim.
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }

    // Select2 CSS
    wp_enqueue_style('select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', array(), '4.1.0');

    // Select2 JS
    wp_enqueue_script('select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', array('jquery'), '4.1.0', true);

    // Custom init JS
    wp_add_inline_script('select2-js', "
        jQuery(document).ready(function($) {
            var selectField = $('select[name=\"extra-products[]\"]');
            if(selectField.length) {
                selectField.select2({
                    placeholder: 'Ürün seçiniz',
                    allowClear: true,
                    width: '100%',
                    multiple: true
                });
            }
        });
    ");
}

// Contact Form 7 select alanına WooCommerce ürünlerini otomatik ekle
// Keep the large app animation out of the initial homepage download.
function onloi_lazyload_home_app_gif( $content ) {
    if ( ! is_front_page() || false === strpos( $content, '/wp-content/uploads/2025/08/yeni.gif' ) ) {
        return $content;
    }

    return str_replace(
        'src="/wp-content/uploads/2025/08/yeni.gif"',
        'src="/wp-content/uploads/2025/08/yeni.gif" loading="lazy"',
        $content
    );
}
add_filter( 'the_content', 'onloi_lazyload_home_app_gif', 20 );

// Ana sayfadaki eski port referansini ayni sitenin yerel medya yoluna cevir.
// Dosya silinmez; tarayicinin ikinci bir site/port istegi yapmasi engellenir.
function onloi_normalize_home_phone_image_url( $content ) {
    if ( ! is_front_page() ) {
        return $content;
    }

    return preg_replace(
        "~https?://[^[:space:]<>\"']+/wp-content/uploads/2026/01/telefon-onloi\\.png~i",
        '/wp-content/uploads/2026/01/telefon-onloi.png',
        $content
    );
}
add_filter( 'the_content', 'onloi_normalize_home_phone_image_url', 19 );

// Elementor/HTML widget icindeki manuel img etiketleri WordPress'in otomatik
// lazy-load filtresinden gecmeyebilir. Ilk ekrani etkilememek icin fetchpriority
// verilmis gorselleri koru; diger icerik gorsellerini tarayiciya ertele.
function onloi_lazyload_manual_content_images( $content ) {
    if ( false === stripos( $content, '<img' ) ) {
        return $content;
    }

    return preg_replace_callback(
        '#<img\b[^>]*>#i',
        static function ( $matches ) {
            $tag = $matches[0];

            if ( preg_match( '#\bloading\s*=#i', $tag ) || preg_match( '#\bfetchpriority\s*=\s*["\']high["\']#i', $tag ) ) {
                return $tag;
            }

            $tag = preg_replace( '#\s*/?>$#', '', $tag );
            $decoding = preg_match( '#\bdecoding\s*=#i', $tag ) ? '' : ' decoding="async"';

            return $tag . ' loading="lazy"' . $decoding . '>';
        },
        $content
    );
}
add_filter( 'the_content', 'onloi_lazyload_manual_content_images', 25 );

// Uretilmis WebP dosyasi varsa modern tarayicilara onu sun; orijinal img
// etiketi fallback olarak korunur. Boylece eski tarayicilar etkilenmez.
function onloi_webp_upload_url( $url ) {
    if ( ! is_string( $url ) || false === stripos( $url, '/wp-content/uploads/' ) ) {
        return false;
    }

    $parsed = wp_parse_url( html_entity_decode( $url ) );
    $path   = isset( $parsed['path'] ) ? $parsed['path'] : '';
    $marker = '/wp-content/uploads/';
    $offset = strpos( $path, $marker );

    if ( false === $offset || ! preg_match( '/\.(jpe?g|png|gif)$/i', $path ) ) {
        return false;
    }

    static $upload_dir;
    if ( null === $upload_dir ) {
        $upload_dir = wp_get_upload_dir();
    }

    $relative = ltrim( substr( $path, $offset + strlen( $marker ) ), '/' );
    $webp_relative = preg_replace( '/\.(jpe?g|png|gif)$/i', '.webp', $relative );
    $webp_file     = trailingslashit( $upload_dir['basedir'] ) . $webp_relative;

    if ( ! is_string( $webp_relative ) || ! file_exists( $webp_file ) ) {
        return false;
    }

    return trailingslashit( $upload_dir['baseurl'] ) . str_replace( '\\', '/', $webp_relative );
}

function onloi_webp_srcset( $srcset ) {
    $converted = array();

    foreach ( preg_split( '/\s*,\s*/', (string) $srcset ) as $candidate ) {
        $parts = preg_split( '/\s+/', trim( $candidate ), 2 );
        if ( empty( $parts[0] ) ) {
            continue;
        }

        $webp_url = onloi_webp_upload_url( $parts[0] );
        if ( ! $webp_url ) {
            continue;
        }

        $converted[] = $webp_url . ( isset( $parts[1] ) ? ' ' . $parts[1] : '' );
    }

    return implode( ', ', $converted );
}

function onloi_add_picture_webp_sources( $content ) {
    if ( false === stripos( $content, '<img' ) || false === stripos( $content, '/wp-content/uploads/' ) ) {
        return $content;
    }

    return preg_replace_callback(
        '#<img\b[^>]*>#i',
        static function ( $matches ) {
            $img = $matches[0];

            if ( preg_match( '#\bdata-onloi-webp\b#i', $img ) || ! preg_match( '#\bsrc\s*=\s*(["\'])(.*?)\1#i', $img, $src_match ) ) {
                return $img;
            }

            $webp_src = onloi_webp_upload_url( $src_match[2] );
            $webp_set = '';
            if ( preg_match( '#\bsrcset\s*=\s*(["\'])(.*?)\1#i', $img, $srcset_match ) ) {
                $webp_set = onloi_webp_srcset( $srcset_match[2] );
            }

            if ( ! $webp_src && '' === $webp_set ) {
                return $img;
            }

            $source_srcset = $webp_set ? $webp_set : $webp_src;
            $sizes = '';
            if ( preg_match( '#\bsizes\s*=\s*(["\'])(.*?)\1#i', $img, $sizes_match ) ) {
                $sizes = ' sizes="' . esc_attr( $sizes_match[2] ) . '"';
            }

            $img = preg_replace( '#<img\b#i', '<img data-onloi-webp="1"', $img, 1 );
            return '<picture data-onloi-webp="1"><source type="image/webp" srcset="' . esc_attr( $source_srcset ) . '"' . $sizes . '>' . $img . '</picture>';
        },
        $content
    );
}
add_filter( 'the_content', 'onloi_add_picture_webp_sources', 9998 );

// Certificate images only appear inside Popup Maker overlays. They are not
// useful during the initial render, yet an eager img tag makes every page
// download them. Keep their dimensions and markup intact, then restore the
// sources immediately before the corresponding popup opens.
function onloi_defer_known_popup_media( $html ) {
    if ( false === stripos( $html, 'id="pum-' ) || ! preg_match( '#(?:ky(?:-|\\.)|CE-Turkce-kopya|kapasite_raporu1)#i', $html ) ) {
        return $html;
    }

    $transparent_image = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';
    $known_files       = '#(?:ky(?:-[^"\\\'\\s?]+)?\\.(?:jpg|webp)|CE-Turkce-kopya(?:-[^"\\\'\\s?]+)?\\.(?:jpg|webp)|kapasite_raporu1(?:-[^"\\\'\\s?]+)?\\.(?:jpg|webp))#i';

    // These filenames are used only by the certificate popups. Match the
    // individual tags instead of relying on nested Popup Maker wrappers.
    $html = preg_replace_callback(
        '#<source\\b[^>]*>#i',
        static function ( $matches ) use ( $known_files ) {
            $source = $matches[0];
            if ( ! preg_match( $known_files, $source ) || preg_match( '#\\bdata-onloi-popup-srcset\\s*=#i', $source ) ) {
                return $source;
            }

            return preg_replace( '#\\bsrcset\\s*=#i', 'data-onloi-popup-srcset=', $source, 1 );
        },
        $html
    );

    return preg_replace_callback(
        '#<img\\b[^>]*>#i',
        static function ( $matches ) use ( $transparent_image, $known_files ) {
            $image = $matches[0];
            if ( ! preg_match( $known_files, $image ) || preg_match( '#\\bdata-onloi-popup-src\\s*=#i', $image ) ) {
                return $image;
            }

            $image = preg_replace( '#\\bsrc\\s*=#i', 'data-onloi-popup-src=', $image, 1 );
            $image = preg_replace( '#\\bsrcset\\s*=#i', 'data-onloi-popup-srcset=', $image, 1 );
            $image = preg_replace( '#\\bfetchpriority\\s*=\\s*(["\\\'])high\\1#i', 'fetchpriority="low"', $image );

            return preg_replace( '#<img\\b#i', '<img src="' . $transparent_image . '"', $image, 1 );
        },
        $html
    );
}

function onloi_add_popup_media_hydrator( $html ) {
    if ( false === stripos( $html, 'data-onloi-popup-src' ) || false !== stripos( $html, 'id="onloi-popup-media-hydrator"' ) ) {
        return $html;
    }

    $script = <<<'HTML'
<script id="onloi-popup-media-hydrator">
(function($){
    if (!$) { return; }
    $(document).on('pumBeforeOpen', '.pum', function(){
        $(this).find('source[data-onloi-popup-srcset]').each(function(){
            this.setAttribute('srcset', this.getAttribute('data-onloi-popup-srcset'));
            this.removeAttribute('data-onloi-popup-srcset');
        });
        $(this).find('img[data-onloi-popup-src]').each(function(){
            var srcset = this.getAttribute('data-onloi-popup-srcset');
            this.setAttribute('src', this.getAttribute('data-onloi-popup-src'));
            if (srcset) { this.setAttribute('srcset', srcset); }
            this.removeAttribute('data-onloi-popup-src');
            this.removeAttribute('data-onloi-popup-srcset');
        });
    });
})(window.jQuery);
</script>
HTML;

    return str_ireplace( '</body>', $script . '</body>', $html );
}

// The homepage decorative background has a PNG fallback in Elementor CSS.
// image-set chooses WebP in capable browsers and silently retains PNG on older
// browsers, so no visitor loses the image.
function onloi_add_home_webp_background_override( $html ) {
    $png_path = '/wp-content/uploads/2025/12/Your-paragraph-text-7-e1764832293895.png';
    if ( ! is_front_page() || false === stripos( $html, $png_path ) || false !== stripos( $html, 'id="onloi-home-background-webp"' ) ) {
        return $html;
    }

    $webp_url = onloi_webp_upload_url( home_url( $png_path ) );
    if ( ! $webp_url ) {
        return $html;
    }

    $style = '<style id="onloi-home-background-webp">.elementor-67 .elementor-element.elementor-element-73414d19::before{background-image:image-set(url("' . esc_url( $webp_url ) . '") type("image/webp"),url("' . esc_url( home_url( $png_path ) ) . '") type("image/png"))!important}</style>';
    return str_ireplace( '</head>', $style . '</head>', $html );
}

function onloi_rewrite_local_media_urls( $html ) {
    if ( ! is_string( $html ) || '' === $html || empty( $_SERVER['HTTP_HOST'] ) ) {
        return $html;
    }

    $scheme = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';
    $base   = $scheme . '://' . sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) );
    $prefix = '/wp-content/uploads/';

    return preg_replace_callback(
        "~https?://[^[:space:]<>\"']+" . preg_quote( $prefix, '~' ) . "~i",
        static function () use ( $base, $prefix ) {
            return $base . $prefix;
        },
        $html
    );
}

function onloi_frontend_media_output_filter( $html ) {
    if ( function_exists( 'onloi_local_rewrite_string' ) ) {
        $html = onloi_local_rewrite_string( $html );
    } elseif ( function_exists( 'onloi_fix_url_string' ) ) {
        $html = onloi_fix_url_string( $html );
    }

    $html = onloi_repair_known_home_markup( $html );
    $html = onloi_rewrite_local_media_urls( $html );
    $html = onloi_add_picture_webp_sources( $html );
    $html = onloi_defer_known_popup_media( $html );
    $html = onloi_add_known_image_attributes( $html );
    $html = onloi_remove_inactive_wp_social_assets_from_html( $html );
    $html = onloi_remove_inactive_b2b_assets_from_html( $html );
    $html = onloi_optimize_google_font_display( $html );
    $html = onloi_delay_tawk_script( $html );
    $html = onloi_delay_cf7_schema_fetch( $html );
    $html = onloi_delay_cf7_recaptcha_assets( $html );
    $html = onloi_add_popup_media_hydrator( $html );
    $html = onloi_add_home_webp_background_override( $html );

    if ( is_front_page() ) {
        $html = onloi_remove_duplicate_home_font_awesome( $html );
    }

    return $html;
}

// Tawk is useful after the first paint, but its external bundle is not needed
// to render the page. Preserve the original inline loader and start it after
// idle time or on the first interaction, without disabling the chat feature.
function onloi_delay_tawk_script( $html ) {
    if ( false === stripos( $html, 'id="tawk-script"' ) ) {
        return $html;
    }

    return preg_replace_callback(
        '#<script\b[^>]*\bid=(["\'])tawk-script\1[^>]*>(.*?)</script>#is',
        static function ( $matches ) {
            $original_loader = trim( $matches[2] );
            if ( '' === $original_loader ) {
                return $matches[0];
            }

            $loader_code = wp_json_encode( $original_loader );
            if ( ! $loader_code ) {
                return $matches[0];
            }

            return '<script id="tawk-script" type="text/javascript">(function(){var loaded=false;function loadTawk(){if(loaded){return;}loaded=true;var s=document.createElement("script");s.type="text/javascript";s.text=' . $loader_code . ';document.body.appendChild(s);}window.addEventListener("pointerdown",loadTawk,{once:true,passive:true});window.addEventListener("keydown",loadTawk,{once:true,passive:true});if("requestIdleCallback" in window){requestIdleCallback(function(){setTimeout(loadTawk,2500)},{timeout:3500});}else{setTimeout(loadTawk,3000);}})();</script>';
        },
        $html,
        1
    );
}

// Contact Form 7 fetches validation schemas for every form on DOMContentLoaded.
// Queue only those read-only requests until a visitor interacts with a form or
// the browser is idle, keeping form scripts and submission behavior intact.
function onloi_delay_cf7_schema_fetch( $html ) {
    if ( false === stripos( $html, '/contact-form-7/includes/js/index.js' ) || false !== stripos( $html, 'id="onloi-cf7-schema-delay"' ) ) {
        return $html;
    }

    $script = '<script id="onloi-cf7-schema-delay" type="text/javascript">(function(){if(window.__onloiCf7SchemaDeferred){return;}window.__onloiCf7SchemaDeferred=true;var queue=[];var nativeFetch=window.fetch.bind(window);function flush(){if(!queue.length){return;}var pending=queue.splice(0);pending.forEach(function(item){nativeFetch(item.input,item.init).then(item.resolve,item.reject);});}window.fetch=function(input,init){var url="string"===typeof input?input:(input&&input.url)||"";if(/\/wp-json\/contact-form-7\/v1\/contact-forms\/\d+\/feedback\/schema(?:[?]|$)/.test(url)){return new Promise(function(resolve,reject){queue.push({input:input,init:init,resolve:resolve,reject:reject});});}return nativeFetch(input,init);};["pointerdown","keydown","focusin"].forEach(function(eventName){window.addEventListener(eventName,flush,{once:true,passive:true});});setTimeout(flush,10000);})();</script>';

    return preg_replace(
        '#<script\b[^>]*src=(["\'])[^"\']*/contact-form-7/includes/js/index\.js[^"\']*\1[^>]*></script>#i',
        $script . '$0',
        $html,
        1
    );
}

// Keep reCAPTCHA available for CF7, but do not download its large external
// bundle until the visitor is about to use a form.
function onloi_delay_cf7_recaptcha_assets( $html ) {
    if ( false !== stripos( $html, 'id="onloi-cf7-recaptcha-delay"' ) ) {
        $loader_pattern = '#<script\s+id="onloi-cf7-recaptcha-delay"[^>]*>.*?</script>#is';
        $kept_loader    = false;

        return preg_replace_callback(
            $loader_pattern,
            static function ( $matches ) use ( &$kept_loader ) {
                if ( ! $kept_loader ) {
                    $kept_loader = true;
                    return $matches[0];
                }

                return '';
            },
            $html
        );
    }

    $changed = false;
    foreach ( array( 'google-recaptcha-js', 'wpcf7-recaptcha-js' ) as $handle ) {
        $pattern = '#<script\b[^>]*\bid=(["\'])' . preg_quote( $handle, '#' ) . '\1[^>]*\bsrc=(["\'])(.*?)\2[^>]*></script>#is';
        $html = preg_replace_callback(
            $pattern,
            static function ( $matches ) use ( &$changed, $handle ) {
                $changed = true;
                return '<script id="' . esc_attr( $handle ) . '" type="text/plain" data-onloi-lazy-src="' . esc_attr( html_entity_decode( $matches[3] ) ) . '"></script>';
            },
            $html,
            1
        );
    }

    if ( ! $changed ) {
        return $html;
    }

    $loader = '<script id="onloi-cf7-recaptcha-delay" type="text/javascript">(function(){var loaded=false;function loadRecaptcha(){if(loaded){return;}loaded=true;var nodes=document.querySelectorAll("script[data-onloi-lazy-src]");var index=0;function next(){if(index>=nodes.length){return;}var node=nodes[index++];var script=document.createElement("script");script.src=node.getAttribute("data-onloi-lazy-src");script.async=false;script.onload=next;document.head.appendChild(script);}next();}[
"pointerdown","keydown","focusin"].forEach(function(eventName){window.addEventListener(eventName,loadRecaptcha,{once:true,passive:true});});setTimeout(loadRecaptcha,10000);})();</script>';

    return preg_replace(
        '#<script\b[^>]*data-onloi-lazy-src=["\'][^"\']+["\'][^>]*></script>#i',
        $loader . '$0',
        $html,
        1
    );
}

// Let system fallbacks render immediately while Google Fonts are loading.
// This preserves the selected families and weights without blocking text.
function onloi_optimize_google_font_display( $html ) {
    return str_ireplace( 'display=auto', 'display=swap', $html );
}

// Repair a malformed opening div in the existing homepage HTML widget. This
// keeps the stored content untouched while preventing browsers from building
// an invalid DOM around the app images.
function onloi_repair_known_home_markup( $html ) {
    $html = str_replace(
        '<div class="ee<div class="ee-feature__img2">',
        '<div class="ee-feature__img2">',
        $html
    );

    $html = str_replace(
        '.ee-feature__img img{',
        '.ee-feature__img>picture,.ee-feature__img2>picture{display:block;width:100%;}.ee-feature__img img{',
        $html
    );

    return str_replace(
        '.ee-store img {',
        '.ee-download-buttons .ee-store img{width:auto!important;height:50px!important;}.ee-store img {',
        $html
    );
}

function onloi_picture_layout_compatibility_styles() {
    if ( ! is_front_page() ) {
        return;
    }

    wp_add_inline_style(
        'hello-elementor-theme-style',
        '.ee-feature__img > picture,.ee-feature__img2 > picture{display:block;width:100%;}.ee-feature__img > picture img,.ee-feature__img2 > picture img{display:block;max-width:100%;height:auto;}'
    );
}
add_action( 'wp_enqueue_scripts', 'onloi_picture_layout_compatibility_styles', 1000 );

function onloi_remove_inactive_wp_social_assets_from_html( $html ) {
    if ( false === stripos( $html, '/wp-content/plugins/wp-social/' ) ) {
        return $html;
    }

    if ( onloi_wp_social_has_active_provider() ) {
        return $html;
    }

    $html = preg_replace(
        '#<link\\b[^>]+/wp-social/assets/css/[^>]+>\\s*#i',
        '',
        $html
    );
    return preg_replace(
        '#<script\\b[^>]+/wp-social/assets/js/[^>]+></script>\\s*#i',
        '',
        $html
    );
}

function onloi_remove_inactive_b2b_assets_from_html( $html ) {
    if ( onloi_current_page_needs_b2b_assets() ) {
        return $html;
    }

    $html = preg_replace( '#<link\\b[^>]+/onloi-b2b/assets/css/[^>]+>\\s*#i', '', $html );
    $html = preg_replace( '#<script\\b[^>]+/onloi-b2b/assets/js/[^>]+></script>\\s*#i', '', $html );

    return preg_replace(
        '#<style\\b[^>]*id=["\\\']onloi-b2b-portal-inline-css["\\\'][^>]*>.*?</style>\\s*#is',
        '',
        $html
    );
}

// Elementor HTML widgets do not always pass through the_content. Add stable
// dimensions and lazy loading to the known below-the-fold app visuals so they
// do not cause layout shifts or compete with the first viewport.
function onloi_add_known_image_attributes( $html ) {
    if (
        false === stripos( $html, 'app-store.png' ) &&
        false === stripos( $html, 'Google-Play.png' ) &&
        false === stripos( $html, 'telefon-onloi.png' ) &&
        false === stripos( $html, 'yeni.gif' )
    ) {
        return $html;
    }

    $known = array(
        'app-store.png'     => array( 2514, 771 ),
        'Google-Play.png'   => array( 2365, 799 ),
        'telefon-onloi.png' => array( 800, 1200 ),
        'yeni.gif'          => array( 700, 700 ),
    );

    return preg_replace_callback(
        '#<img\\b[^>]*>#i',
        static function ( $matches ) use ( $known ) {
            $tag = $matches[0];
            if ( ! preg_match( '#\\bsrc\\s*=\\s*["\\\']([^"\\\']+)#i', $tag, $src_match ) ) {
                return $tag;
            }

            $path     = wp_parse_url( html_entity_decode( $src_match[1] ), PHP_URL_PATH );
            $filename = $path ? wp_basename( $path ) : '';
            if ( ! isset( $known[ $filename ] ) ) {
                return $tag;
            }

            if ( ! preg_match( '#\\bwidth\\s*=#i', $tag ) ) {
                $tag = preg_replace( '#<img\\b#i', '<img width="' . (int) $known[ $filename ][0] . '"', $tag, 1 );
            }
            if ( ! preg_match( '#\\bheight\\s*=#i', $tag ) ) {
                $tag = preg_replace( '#<img\\b#i', '<img height="' . (int) $known[ $filename ][1] . '"', $tag, 1 );
            }
            if ( ! preg_match( '#\\bloading\\s*=#i', $tag ) ) {
                $tag = preg_replace( '#<img\\b#i', '<img loading="lazy"', $tag, 1 );
            }

            return $tag;
        },
        $html
    );
}

function onloi_start_frontend_webp_output_buffer() {
    if ( is_admin() || wp_doing_ajax() || wp_doing_cron() || ! function_exists( 'onloi_add_picture_webp_sources' ) ) {
        return;
    }

    ob_start( 'onloi_frontend_media_output_filter' );
}
add_action( 'template_redirect', 'onloi_start_frontend_webp_output_buffer', 1000 );

// Elementor already provides the Font Awesome 5 icons used on the homepage.
// Remove duplicate CDN stylesheets embedded in HTML widgets on that page.
function onloi_remove_duplicate_home_font_awesome( $content ) {
    if ( ! is_front_page() ) {
        return $content;
    }

    return preg_replace(
        '#<link\s+rel=["\']stylesheet["\']\s+href=["\']https://cdnjs\.cloudflare\.com/ajax/libs/font-awesome/(?:5\.15\.4|6\.4\.0)/css/all\.min\.css["\']\s*/?>#i',
        '',
        $content
    );
}
add_filter( 'the_content', 'onloi_remove_duplicate_home_font_awesome', 20 );

// WP Social has no active provider on this site. Keep its frontend assets
// disabled until an administrator enables a social login or share provider.
function onloi_wp_social_has_active_provider() {
    foreach ( array( 'xs_providers_enabled_login', 'xs_providers_enabled_share' ) as $option_name ) {
        $providers = get_option( $option_name, array() );

        if ( ! is_array( $providers ) ) {
            continue;
        }

        foreach ( $providers as $provider ) {
            if ( is_array( $provider ) && ! empty( $provider['enable'] ) ) {
                return true;
            }
        }
    }

    return false;
}

function onloi_dequeue_inactive_wp_social_assets() {
    if ( onloi_wp_social_has_active_provider() ) {
        return;
    }

    wp_dequeue_style( 'xs-front-style' );
    wp_dequeue_style( 'xs_login_font_login_css' );
    wp_dequeue_script( 'xs_front_main_js' );
    wp_dequeue_script( 'xs_social_custom' );
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_inactive_wp_social_assets', 999 );
add_action( 'wp_print_styles', 'onloi_dequeue_inactive_wp_social_assets', 9999 );
add_action( 'wp_print_footer_scripts', 'onloi_dequeue_inactive_wp_social_assets', 9999 );

function onloi_current_page_needs_b2b_assets() {
    if ( is_admin() || ! is_page() ) {
        return false;
    }

    $b2b_slugs = array(
        'b2b-partner-portal',
        'b2b-partner-basvurusu',
        'b2b-giris',
        'b2b-ana-sayfa',
        'urunler',
        'b2b-taleplerim',
        'b2b-alim-gecmisim',
        'b2b-fiyat-listeleri',
        'b2b-bonuslarim',
        'b2b-bizden-haberler',
        'b2b-teknik-destek',
        'b2b-hesabim',
    );

    if ( is_page( $b2b_slugs ) ) {
        return true;
    }

    $page_id = get_queried_object_id();
    $content = $page_id ? (string) get_post_field( 'post_content', $page_id ) : '';
    $elementor_data = $page_id ? (string) get_post_meta( $page_id, '_elementor_data', true ) : '';

    return false !== stripos( $content, 'onloi_b2b_' ) || false !== stripos( $elementor_data, 'onloi_b2b_' );
}

function onloi_dequeue_b2b_assets_without_portal() {
    if ( onloi_current_page_needs_b2b_assets() ) {
        return;
    }

    wp_dequeue_style( 'onloi-b2b-portal' );
    wp_dequeue_script( 'onloi-b2b-portal' );
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_b2b_assets_without_portal', 9999 );
add_action( 'wp_print_styles', 'onloi_dequeue_b2b_assets_without_portal', 9999 );
add_action( 'wp_print_footer_scripts', 'onloi_dequeue_b2b_assets_without_portal', 9999 );

function onloi_defer_noncritical_frontend_scripts( $tag, $handle, $src ) {
    if ( is_admin() ) {
        return $tag;
    }

    $defer_handles = array(
        'elementskit-framework-js-frontend',
        'ekit-widget-scripts',
        'elementskit-elementor',
        'animate-circle',
        'popup-maker-site',
        'google-recaptcha',
        'wpcf7-recaptcha',
    );

    if ( ! in_array( $handle, $defer_handles, true ) || false !== stripos( $tag, ' defer' ) ) {
        return $tag;
    }

    return preg_replace( '#<script\\b#i', '<script defer', $tag, 1 );
}
add_filter( 'script_loader_tag', 'onloi_defer_noncritical_frontend_scripts', 10, 3 );

// Swiper is required by homepage testimonial/client sliders. Keep it there,
// but do not allow a stale enqueue to add its CSS/JS to pages without a slider.
function onloi_current_page_uses_swiper_widgets() {
    if ( is_admin() || is_front_page() ) {
        return true;
    }

    $page_id = get_queried_object_id();
    if ( ! $page_id ) {
        return true;
    }

    $source = (string) get_post_field( 'post_content', $page_id ) . ' ' . (string) get_post_meta( $page_id, '_elementor_data', true );

    return false !== stripos( $source, 'swiper' )
        || false !== stripos( $source, 'testimonial-slider' )
        || false !== stripos( $source, 'client-slider' );
}

function onloi_dequeue_swiper_assets_without_widget() {
    if ( onloi_current_page_uses_swiper_widgets() ) {
        return;
    }

    foreach ( array( 'swiper', 'swiper-js', 'elementor-swiper' ) as $handle ) {
        wp_dequeue_style( $handle );
        wp_dequeue_script( $handle );
    }
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_swiper_assets_without_widget', 9999 );
add_action( 'wp_print_styles', 'onloi_dequeue_swiper_assets_without_widget', 9999 );
add_action( 'wp_print_footer_scripts', 'onloi_dequeue_swiper_assets_without_widget', 9999 );

/**
 * CF7 requests a validation schema for every form as soon as the page loads.
 * On the local stack those REST requests can take several seconds, so cache
 * only the anonymous, read-only schema response. The post modified timestamp
 * is part of the key so editing a form automatically invalidates its cache.
 */
function onloi_cached_cf7_schema_request( $result, $server, $request ) {
    if ( is_user_logged_in() || ! $request instanceof WP_REST_Request || 'GET' !== $request->get_method() ) {
        return $result;
    }

    $route = (string) $request->get_route();
    if ( ! preg_match( '#^/contact-form-7/v1/contact-forms/(\d+)/feedback/schema$#', $route, $matches ) ) {
        return $result;
    }

    $form_id = (int) $matches[1];
    $modified = (string) get_post_modified_time( 'U', true, $form_id );
    if ( '' === $modified ) {
        return $result;
    }

    $cache_key = 'onloi_cf7_schema_' . $form_id . '_' . $modified;
    $cached = get_transient( $cache_key );
    if ( false === $cached ) {
        return $result;
    }

    $response = new WP_REST_Response( $cached, 200 );
    $response->header( 'Cache-Control', 'public, max-age=3600, stale-while-revalidate=86400' );

    return $response;
}
add_filter( 'rest_pre_dispatch', 'onloi_cached_cf7_schema_request', 10, 3 );

function onloi_store_cf7_schema_response( $response, $server, $request ) {
    if ( is_user_logged_in() || ! $request instanceof WP_REST_Request || 'GET' !== $request->get_method() ) {
        return $response;
    }

    $route = (string) $request->get_route();
    if ( ! preg_match( '#^/contact-form-7/v1/contact-forms/(\d+)/feedback/schema$#', $route, $matches ) ) {
        return $response;
    }

    $form_id = (int) $matches[1];
    $modified = (string) get_post_modified_time( 'U', true, $form_id );
    if ( '' === $modified || ! $response instanceof WP_REST_Response || 200 !== $response->get_status() ) {
        return $response;
    }

    $cache_key = 'onloi_cf7_schema_' . $form_id . '_' . $modified;
    set_transient( $cache_key, $response->get_data(), HOUR_IN_SECONDS );
    $response->header( 'Cache-Control', 'public, max-age=3600, stale-while-revalidate=86400' );

    return $response;
}
add_filter( 'rest_post_dispatch', 'onloi_store_cf7_schema_response', 10, 3 );

function onloi_current_page_has_cf7() {
    if ( is_admin() || ( function_exists( 'is_product' ) && is_product() ) ) {
        return true;
    }

    $page_id = get_queried_object_id();
    if ( ! $page_id ) {
        return true;
    }

    $sources = array(
        (string) get_post_field( 'post_content', $page_id ),
        (string) get_post_meta( $page_id, '_elementor_data', true ),
    );
    foreach ( $sources as $source ) {
        if ( false !== strpos( $source, 'contact-form-7' ) || false !== strpos( $source, 'wpcf7' ) ) {
            return true;
        }
    }

    return is_page( array(
        'iletisim',
        'insan-kaynaklari',
        'bayiler',
        'teknik-destek',
        'b2b-teknik-destek',
        'bayilik-talep-formu',
        'bayi-formu',
        'is-basvuru-formu',
    ) );
}

function onloi_dequeue_cf7_assets_without_form() {
    if ( onloi_current_page_has_cf7() ) {
        return;
    }

    wp_dequeue_style( 'contact-form-7' );
    wp_dequeue_script( 'contact-form-7' );
    wp_dequeue_script( 'wpcf7-recaptcha' );
    wp_dequeue_script( 'google-recaptcha' );
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_cf7_assets_without_form', 999 );

function onloi_current_page_has_metform() {
    if ( is_admin() ) {
        return true;
    }

    $page_id = get_queried_object_id();
    if ( ! $page_id ) {
        return true;
    }

    $sources = array(
        (string) get_post_field( 'post_content', $page_id ),
        (string) get_post_meta( $page_id, '_elementor_data', true ),
    );
    foreach ( $sources as $source ) {
        if ( false !== strpos( $source, 'metform' ) || false !== strpos( $source, 'mf-form' ) ) {
            return true;
        }
    }

    return false;
}

function onloi_dequeue_metform_assets_without_form() {
    if ( onloi_current_page_has_metform() ) {
        return;
    }

    foreach ( array( 'cute-alert', 'metform-app', 'htm', 'recaptcha-support', 'recaptcha-v2', 'recaptcha-v3', 'maps-api', 'mf-select2', 'asRange' ) as $handle ) {
        wp_dequeue_script( $handle );
    }
    foreach ( array( 'cute-alert', 'text-editor-style', 'metform-ui', 'metform-style', 'mf-select2', 'asRange', 'flatpickr' ) as $handle ) {
        wp_dequeue_style( $handle );
    }
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_metform_assets_without_form', 999 );

function onloi_current_page_needs_woocommerce_assets() {
    if ( is_admin() ) {
        return true;
    }

    foreach ( array( 'is_product', 'is_shop', 'is_product_category', 'is_product_tag', 'is_cart', 'is_checkout', 'is_account_page' ) as $conditional ) {
        if ( function_exists( $conditional ) && $conditional() ) {
            return true;
        }
    }

    // This custom catalog page uses WooCommerce product data even though it
    // does not render the standard shop markup.
    if ( is_page( array( 'urunlerimiz', 'b2b-giris-ekrani', 'b2b-partner-portal', 'b2b-ana-sayfa', 'urunler' ) ) ) {
        return true;
    }

    $page_id = get_queried_object_id();
    if ( ! $page_id ) {
        return true;
    }

    $sources = array(
        (string) get_post_field( 'post_content', $page_id ),
        (string) get_post_meta( $page_id, '_elementor_data', true ),
    );
    $shortcodes = array( 'products', 'product_page', 'add_to_cart', 'featured_products', 'sale_products', 'best_selling_products', 'top_rated_products', 'recent_products', 'related_products', 'product_category', 'product_categories' );
    foreach ( $sources as $source ) {
        foreach ( $shortcodes as $shortcode ) {
            if ( has_shortcode( $source, $shortcode ) ) {
                return true;
            }
        }
        if ( false !== strpos( $source, 'woocommerce' ) || false !== strpos( $source, 'woocommerce-products' ) ) {
            return true;
        }
    }

    return false;
}

function onloi_dequeue_woocommerce_assets_without_store_context() {
    if ( onloi_current_page_needs_woocommerce_assets() ) {
        return;
    }

    foreach ( array( 'woocommerce-layout', 'woocommerce-smallscreen', 'woocommerce-general', 'woocommerce-inline', 'wc-blocks-style', 'wc-blocks-vendors-style', 'select2' ) as $handle ) {
        wp_dequeue_style( $handle );
    }
    foreach ( array( 'wc-jquery-blockui', 'wc-add-to-cart', 'js-cookie', 'woocommerce', 'wc-cart-fragments', 'wc-single-product', 'wc-add-to-cart-variation', 'wc-country-select', 'wc-address-i18n', 'wc-checkout', 'wc-cart', 'wc-geolocation', 'sourcebuster', 'wc-order-attribution', 'wc-store-apis' ) as $handle ) {
        wp_dequeue_script( $handle );
    }
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_woocommerce_assets_without_store_context', 999 );

function onloi_dequeue_late_woocommerce_assets_without_store_context() {
    if ( onloi_current_page_needs_woocommerce_assets() ) {
        return;
    }

    foreach ( array( 'sourcebuster-js', 'wc-order-attribution', 'wp-consent-api-integration' ) as $handle ) {
        wp_dequeue_script( $handle );
    }
}
add_action( 'wp_print_footer_scripts', 'onloi_dequeue_late_woocommerce_assets_without_store_context', 0 );
add_action( 'wp_footer', 'onloi_dequeue_late_woocommerce_assets_without_store_context', 1 );

function onloi_current_page_uses_skyboot_icon( $prefixes ) {
    if ( is_admin() ) {
        return true;
    }

    $page_id = get_queried_object_id();
    if ( ! $page_id ) {
        return true;
    }

    $sources = array(
        (string) get_post_field( 'post_content', $page_id ),
        (string) get_post_meta( $page_id, '_elementor_data', true ),
    );
    foreach ( (array) $prefixes as $prefix ) {
        foreach ( $sources as $source ) {
            if ( false !== strpos( $source, $prefix ) ) {
                return true;
            }
        }
    }

    return false;
}

function onloi_dequeue_unused_skyboot_icon_assets() {
    $packs = array(
        'icofont-'    => 'elementor-icons-skb_cife-icofont-icon-css',
        'lnr-'        => 'elementor-icons-skb_cife-linearicons-icon-css',
        'elegant-'    => 'elementor-icons-skb_cife-elegant-icon-css',
    );

    foreach ( $packs as $prefix => $handle ) {
        if ( ! onloi_current_page_uses_skyboot_icon( array( $prefix ) ) ) {
            wp_dequeue_style( $handle );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_unused_skyboot_icon_assets', 999 );

function onloi_current_page_uses_gutenberg_markup() {
    if ( is_admin() || ! is_page() ) {
        return true;
    }

    if ( is_page( array( 'b2b-giris-ekrani', 'b2b-partner-portal', 'b2b-ana-sayfa', 'urunler', 'b2b-teknik-destek' ) ) ) {
        return true;
    }

    $page_id = get_queried_object_id();
    if ( ! $page_id || 'builder' !== get_post_meta( $page_id, '_elementor_edit_mode', true ) ) {
        return true;
    }

    $sources = array(
        (string) get_post_field( 'post_content', $page_id ),
        (string) get_post_meta( $page_id, '_elementor_data', true ),
    );
    foreach ( $sources as $source ) {
        if ( false !== strpos( $source, '<!-- wp:' ) || false !== strpos( $source, 'wp-block-' ) ) {
            return true;
        }
    }

    return false;
}

function onloi_dequeue_front_block_editor_styles_without_blocks() {
    if ( onloi_current_page_uses_gutenberg_markup() ) {
        return;
    }

    foreach ( array( 'wp-components', 'wp-preferences', 'wp-block-editor' ) as $handle ) {
        wp_dequeue_style( $handle );
    }
}
add_action( 'wp_enqueue_scripts', 'onloi_dequeue_front_block_editor_styles_without_blocks', 999 );
add_action( 'wp_print_styles', 'onloi_dequeue_front_block_editor_styles_without_blocks', 0 );

function onloi_filter_front_block_editor_style_tags( $html, $handle ) {
    if ( onloi_current_page_uses_gutenberg_markup() ) {
        return $html;
    }

    if ( in_array( $handle, array( 'wp-components', 'wp-preferences', 'wp-block-editor' ), true ) ) {
        return '';
    }

    return $html;
}
add_filter( 'style_loader_tag', 'onloi_filter_front_block_editor_style_tags', 999, 2 );

// Start connections to the font and framework CDNs before their assets are parsed.
function onloi_preconnect_critical_origins( $urls, $relation_type ) {
    if ( 'preconnect' !== $relation_type ) {
        return $urls;
    }

    $urls[] = 'https://cdn.jsdelivr.net';
    $urls[] = 'https://fonts.googleapis.com';
    $urls[] = array(
        'href'        => 'https://fonts.gstatic.com',
        'crossorigin' => 'anonymous',
    );

    return $urls;
}
add_filter( 'wp_resource_hints', 'onloi_preconnect_critical_origins', 10, 2 );

// Modern tarayicilar emojileri yerel olarak destekler. Eski tarayicilar icin
// yuklenen WordPress emoji algilama JS/CSS'sini sadece on yuzden kaldir.
// Icerikteki emoji karakterlerine veya yonetici paneline dokunulmaz.
function onloi_remove_frontend_emoji_assets() {
    if ( is_admin() ) {
        return;
    }

    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'onloi_remove_frontend_emoji_assets', 1 );

add_filter('wpcf7_form_tag', 'onloi_add_products_to_cf7', 10, 2);

function onloi_add_products_to_cf7($tag, $unused) {
    // sadece extra-products alanını hedefle
    if ( $tag['name'] !== 'extra-products' ) {
        return $tag;
    }

    // WooCommerce ürünlerini çek
    $args = array(
        'post_type'      => 'product',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC'
    );
    $products = get_posts($args);

    // Eğer ürün varsa, select içine ekle
    if ( $products ) {
        $values = array();
        foreach ( $products as $product ) {
            $values[] = $product->post_title;
        }
        // Contact Form 7 formatında değerleri set et
        $tag['values'] = $values;
        $tag['labels'] = $values;
    }

    return $tag;
}

// Bayi Yönetimi Admin Panel
add_action('admin_menu', 'sube_yonetimi_menu');
function sube_yonetimi_menu() {
    add_menu_page(
        'Bayi Yönetimi',
        'Bayi Yönetimi',
        'manage_options',
        'sube-yonetimi',
        'sube_yonetimi_page',
        'dashicons-location-alt',
        30
    );
}

function sube_yonetimi_page() {
    if (isset($_POST['submit'])) {
        $subeler = array();
        if (isset($_POST['subeler']) && is_array($_POST['subeler'])) {
            foreach ($_POST['subeler'] as $sube) {
                if (!empty($sube['il']) && !empty($sube['ilce']) && !empty($sube['adi'])) {
                    $subeler[] = array(
                        'il' => sanitize_text_field($sube['il']),
                        'ilce' => sanitize_text_field($sube['ilce']),
                        'adi' => sanitize_text_field($sube['adi']),
                        'adres' => sanitize_textarea_field($sube['adres']),
                        'lat' => floatval($sube['lat']),
                            'telefon' => sanitize_text_field($sube['telefon']),

                        'lng' => floatval($sube['lng']),
                        'merkez' => isset($sube['merkez']) ? 1 : 0
                    );
                }
            }
        }
        update_option('sube_listesi', $subeler);
        echo '<div class="notice notice-success"><p>Şubeler başarıyla kaydedildi!</p></div>';
    }
    
    $subeler = get_option('sube_listesi', array());
    ?>
    <div class="wrap sube-admin-wrap">
        <div class="sube-admin-header">
            <h1><i class="dashicons dashicons-location-alt"></i> Bayi Yönetimi</h1>
            <p class="description">Şubelerinizi buradan yönetebilir, konum bilgilerini ekleyebilirsiniz.</p>
        </div>
        
        <div class="sube-admin-content">
            <form method="post" action="" class="sube-form">
                <div id="subeler-container" class="subeler-grid">
                <?php if (empty($subeler)): ?>
                    <div class="sube-item">
                        <h3>Bayi #1</h3>
                        <table class="form-table">
                            <tr>
                                <th><label>İl</label></th>
                                <td><input type="text" name="subeler[0][il]" class="regular-text" /></td>
                            </tr>
                            <tr>
                                <th><label>İlçe</label></th>
                                <td><input type="text" name="subeler[0][ilce]" class="regular-text" /></td>
                            </tr>
                            <tr>
                                <th><label>Bayi Adı</label></th>
                                <td><input type="text" name="subeler[0][adi]" class="regular-text" /></td>
                            </tr>
                            <tr>
                                <th><label>Adres</label></th>
                                <td><textarea name="subeler[0][adres]" class="large-text" rows="3"></textarea></td>
                            </tr>
                            <tr>
                                <th><label>Telefon</label></th>
                                <td><input type="text" name="subeler[0][telefon]" class="regular-text" /></td>
                            </tr>
                            <tr>
                                <th><label>Enlem (Latitude)</label></th>
                                <td><input type="number" step="any" name="subeler[0][lat]" class="regular-text" /></td>
                            </tr>
                            <tr>
                                <th><label>Boylam (Longitude)</label></th>
                                <td><input type="number" step="any" name="subeler[0][lng]" class="regular-text" /></td>
                            </tr>
                            <tr>
                                <th><label>Merkez Bayi</label></th>
                                <td><input type="checkbox" name="subeler[0][merkez]" value="1" /></td>
                            </tr>
                        </table>
                        <button type="button" class="button sube-sil">Bayiyi Sil</button>
                        <hr>
                    </div>
                <?php else: ?>
                    <?php foreach ($subeler as $index => $sube): ?>
                        <div class="sube-item">
                            <h3>Bayi #<?php echo $index + 1; ?></h3>
                            <table class="form-table">
                                <tr>
                                    <th><label>İl</label></th>
                                    <td><input type="text" name="subeler[<?php echo $index; ?>][il]" value="<?php echo esc_attr($sube['il']); ?>" class="regular-text" /></td>
                                </tr>
                                <tr>
                                    <th><label>İlçe</label></th>
                                    <td><input type="text" name="subeler[<?php echo $index; ?>][ilce]" value="<?php echo esc_attr($sube['ilce']); ?>" class="regular-text" /></td>
                                </tr>
                                <tr>
                                    <th><label>Bayi Adı</label></th>
                                    <td><input type="text" name="subeler[<?php echo $index; ?>][adi]" value="<?php echo esc_attr($sube['adi']); ?>" class="regular-text" /></td>
                                </tr>
                                <tr>
                                    <th><label>Adres</label></th>
                                    <td><textarea name="subeler[<?php echo $index; ?>][adres]" class="large-text" rows="3"><?php echo esc_textarea($sube['adres']); ?></textarea></td>
                                </tr>
                                <tr>
                                    <th><label>Telefon</label></th>
                                    <td><input type="text" name="subeler[<?php echo $index; ?>][telefon]" value="<?php echo esc_attr($sube['telefon'] ?? ''); ?>" class="regular-text" /></td>
                                </tr>
                                <tr>
                                    <th><label>Enlem (Latitude)</label></th>
                                    <td><input type="number" step="any" name="subeler[<?php echo $index; ?>][lat]" value="<?php echo esc_attr($sube['lat']); ?>" class="regular-text" /></td>
                                </tr>
                                <tr>
                                    <th><label>Boylam (Longitude)</label></th>
                                    <td><input type="number" step="any" name="subeler[<?php echo $index; ?>][lng]" value="<?php echo esc_attr($sube['lng']); ?>" class="regular-text" /></td>
                                </tr>
                                <tr>
                                    <th><label>Merkez Bayi</label></th>
                                    <td><input type="checkbox" name="subeler[<?php echo $index; ?>][merkez]" value="1" <?php checked(isset($sube['merkez']) ? $sube['merkez'] : 0, 1); ?> /></td>
                                </tr>
                            </table>
                            <button type="button" class="button sube-sil">Bayiyi Sil</button>
                            <hr>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
                </div>
                
                <div class="sube-actions">
                    <button type="button" id="yeni-sube-ekle" class="button">Yeni Bayi Ekle</button>
                    <?php submit_button('Bayileri Kaydet', 'primary', 'submit', false); ?>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    jQuery(document).ready(function($) {
        var subeIndex = <?php echo count($subeler); ?>;
        
        $('#yeni-sube-ekle').click(function() {
            var yeniSube = `
                <div class="sube-item">
                    <h3>Bayi #${subeIndex + 1}</h3>
                    <table class="form-table">
                        <tr>
                            <th><label>İl</label></th>
                            <td><input type="text" name="subeler[${subeIndex}][il]" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label>İlçe</label></th>
                            <td><input type="text" name="subeler[${subeIndex}][ilce]" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label>Bayi Adı</label></th>
                            <td><input type="text" name="subeler[${subeIndex}][adi]" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label>Adres</label></th>
                            <td><textarea name="subeler[${subeIndex}][adres]" class="large-text" rows="3"></textarea></td>
                        </tr>
                        <tr>
                            <th><label>Telefon</label></th>
                            <td><input type="text" name="subeler[${subeIndex}][telefon]" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label>Enlem (Latitude)</label></th>
                            <td><input type="number" step="any" name="subeler[${subeIndex}][lat]" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label>Boylam (Longitude)</label></th>
                            <td><input type="number" step="any" name="subeler[${subeIndex}][lng]" class="regular-text" /></td>
                        </tr>
                        <tr>
                            <th><label>Merkez Bayi</label></th>
                            <td><input type="checkbox" name="subeler[${subeIndex}][merkez]" value="1" /></td>
                        </tr>
                    </table>
                    <button type="button" class="button sube-sil">Şubeyi Sil</button>
                    <hr>
                </div>
            `;
            $('#subeler-container').append(yeniSube);
            subeIndex++;
        });
        
        $(document).on('click', '.sube-sil', function() {
            $(this).closest('.sube-item').remove();
        });
    });
    </script>
    <?php
}

// Koordinat alma fonksiyonu
function get_coordinates($location, $country = 'Turkey') {
    // Cache kontrolü
    $cache_key = 'coordinates_' . md5($location . '_' . $country);
    $cached_coords = get_transient($cache_key);
    
    if ($cached_coords !== false) {
        return $cached_coords;
    }
    
    // Nominatim API kullanarak koordinat al
    $query = urlencode($location . ', ' . $country);
    $url = "https://nominatim.openstreetmap.org/search?format=json&q={$query}&limit=1&countrycodes=tr";
    
    $response = wp_remote_get($url, array(
        'timeout' => 10,
        'headers' => array(
            'User-Agent' => 'WordPress Sube Widget/1.0'
        )
    ));
    
    if (is_wp_error($response)) {
        return false;
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (!empty($data) && isset($data[0]['lat']) && isset($data[0]['lon'])) {
        $coords = array(
            'lat' => floatval($data[0]['lat']),
            'lng' => floatval($data[0]['lon'])
        );
        
        // 24 saat cache
        set_transient($cache_key, $coords, 24 * HOUR_IN_SECONDS);
        
        return $coords;
    }
    
    return false;
}

// İl merkezi koordinatları (fallback için)
function get_il_coordinates($il) {
    $il_koordinatlari = array(
        'Adana' => array('lat' => 37.0000, 'lng' => 35.3213),
        'Adıyaman' => array('lat' => 37.7648, 'lng' => 38.2786),
        'Afyonkarahisar' => array('lat' => 38.7507, 'lng' => 30.5567),
        'Ağrı' => array('lat' => 39.7191, 'lng' => 43.0503),
        'Amasya' => array('lat' => 40.6499, 'lng' => 35.8353),
        'Ankara' => array('lat' => 39.9334, 'lng' => 32.8597),
        'Antalya' => array('lat' => 36.8969, 'lng' => 30.7133),
        'Artvin' => array('lat' => 41.1828, 'lng' => 41.8183),
        'Aydın' => array('lat' => 37.8560, 'lng' => 27.8416),
        'Balıkesir' => array('lat' => 39.6484, 'lng' => 27.8826),
        'Bilecik' => array('lat' => 40.1553, 'lng' => 29.9833),
        'Bingöl' => array('lat' => 38.8854, 'lng' => 40.4967),
        'Bitlis' => array('lat' => 38.3938, 'lng' => 42.1232),
        'Bolu' => array('lat' => 40.5760, 'lng' => 31.5788),
        'Burdur' => array('lat' => 37.7200, 'lng' => 30.2900),
        'Bursa' => array('lat' => 40.1826, 'lng' => 29.0665),
        'Çanakkale' => array('lat' => 40.1553, 'lng' => 26.4142),
        'Çankırı' => array('lat' => 40.6013, 'lng' => 33.6134),
        'Çorum' => array('lat' => 40.5506, 'lng' => 34.9556),
        'Denizli' => array('lat' => 37.7765, 'lng' => 29.0864),
        'Diyarbakır' => array('lat' => 37.9144, 'lng' => 40.2306),
        'Edirne' => array('lat' => 41.6818, 'lng' => 26.5623),
        'Elazığ' => array('lat' => 38.6810, 'lng' => 39.2264),
        'Erzincan' => array('lat' => 39.7500, 'lng' => 39.5000),
        'Erzurum' => array('lat' => 39.9000, 'lng' => 41.2700),
        'Eskişehir' => array('lat' => 39.7767, 'lng' => 30.5206),
        'Gaziantep' => array('lat' => 37.0662, 'lng' => 37.3833),
        'Giresun' => array('lat' => 40.9128, 'lng' => 38.3895),
        'Gümüşhane' => array('lat' => 40.4386, 'lng' => 39.5086),
        'Hakkari' => array('lat' => 37.5744, 'lng' => 43.7408),
        'Hatay' => array('lat' => 36.4018, 'lng' => 36.3498),
        'Isparta' => array('lat' => 37.7648, 'lng' => 30.5566),
        'Mersin' => array('lat' => 36.8000, 'lng' => 34.6333),
        'İstanbul' => array('lat' => 41.0082, 'lng' => 28.9784),
        'İzmir' => array('lat' => 38.4192, 'lng' => 27.1287),
        'Kars' => array('lat' => 40.6013, 'lng' => 43.0975),
        'Kastamonu' => array('lat' => 41.3887, 'lng' => 33.7827),
        'Kayseri' => array('lat' => 38.7312, 'lng' => 35.4787),
        'Kırklareli' => array('lat' => 41.7333, 'lng' => 27.2167),
        'Kırşehir' => array('lat' => 39.1425, 'lng' => 34.1709),
        'Kocaeli' => array('lat' => 40.8533, 'lng' => 29.8815),
        'Konya' => array('lat' => 37.8667, 'lng' => 32.4833),
        'Kütahya' => array('lat' => 39.4167, 'lng' => 29.9833),
        'Malatya' => array('lat' => 38.3552, 'lng' => 38.3095),
        'Manisa' => array('lat' => 38.6191, 'lng' => 27.4289),
        'Kahramanmaraş' => array('lat' => 37.5858, 'lng' => 36.9371),
        'Mardin' => array('lat' => 37.3212, 'lng' => 40.7245),
        'Muğla' => array('lat' => 37.2153, 'lng' => 28.3636),
        'Muş' => array('lat' => 38.9462, 'lng' => 41.7539),
        'Nevşehir' => array('lat' => 38.6939, 'lng' => 34.6857),
        'Niğde' => array('lat' => 37.9667, 'lng' => 34.6833),
        'Ordu' => array('lat' => 40.9839, 'lng' => 37.8764),
        'Rize' => array('lat' => 41.0201, 'lng' => 40.5234),
        'Sakarya' => array('lat' => 40.6940, 'lng' => 30.4358),
        'Samsun' => array('lat' => 41.2928, 'lng' => 36.3313),
        'Siirt' => array('lat' => 37.9333, 'lng' => 41.9500),
        'Sinop' => array('lat' => 42.0231, 'lng' => 35.1531),
        'Sivas' => array('lat' => 39.7477, 'lng' => 37.0179),
        'Tekirdağ' => array('lat' => 40.9833, 'lng' => 27.5167),
        'Tokat' => array('lat' => 40.3167, 'lng' => 36.5500),
        'Trabzon' => array('lat' => 41.0015, 'lng' => 39.7178),
        'Tunceli' => array('lat' => 39.3074, 'lng' => 39.4388),
        'Şanlıurfa' => array('lat' => 37.1591, 'lng' => 38.7969),
        'Uşak' => array('lat' => 38.6823, 'lng' => 29.4082),
        'Van' => array('lat' => 38.4891, 'lng' => 43.4089),
        'Yozgat' => array('lat' => 39.8181, 'lng' => 34.8147),
        'Zonguldak' => array('lat' => 41.4564, 'lng' => 31.7987),
        'Aksaray' => array('lat' => 38.3687, 'lng' => 34.0370),
        'Bayburt' => array('lat' => 40.2552, 'lng' => 40.2249),
        'Karaman' => array('lat' => 37.1759, 'lng' => 33.2287),
        'Kırıkkale' => array('lat' => 39.8468, 'lng' => 33.5153),
        'Batman' => array('lat' => 37.8812, 'lng' => 41.1351),
        'Şırnak' => array('lat' => 37.4187, 'lng' => 42.4918),
        'Bartın' => array('lat' => 41.5811, 'lng' => 32.4610),
        'Ardahan' => array('lat' => 41.1105, 'lng' => 42.7022),
        'Iğdır' => array('lat' => 39.8880, 'lng' => 44.0048),
        'Yalova' => array('lat' => 40.6500, 'lng' => 29.2667),
        'Karabük' => array('lat' => 41.2061, 'lng' => 32.6204),
        'Kilis' => array('lat' => 36.7184, 'lng' => 37.1212),
        'Osmaniye' => array('lat' => 37.2130, 'lng' => 36.1763),
        'Düzce' => array('lat' => 40.8438, 'lng' => 31.1565)
    );
    
    return isset($il_koordinatlari[$il]) ? $il_koordinatlari[$il] : false;
}

// AJAX fonksiyonları
add_action('wp_ajax_get_ilceler', 'get_ilceler_ajax');
add_action('wp_ajax_nopriv_get_ilceler', 'get_ilceler_ajax');

function get_ilceler_ajax() {
    $il = sanitize_text_field($_POST['il']);
    $subeler = get_option('sube_listesi', array());
    $ilceler = array();
    
    foreach ($subeler as $sube) {
        if ($sube['il'] == $il && !in_array($sube['ilce'], $ilceler)) {
            $ilceler[] = $sube['ilce'];
        }
    }
    
    // İl koordinatlarını al
    $il_coords = get_il_coordinates($il);
    if (!$il_coords) {
        $il_coords = get_coordinates($il);
    }
    
    $response = array(
        'ilceler' => $ilceler,
        'coordinates' => $il_coords
    );
    
    wp_send_json_success($response);
}

add_action('wp_ajax_get_subeler', 'get_subeler_ajax');
add_action('wp_ajax_nopriv_get_subeler', 'get_subeler_ajax');

function get_subeler_ajax() {
    $il = sanitize_text_field($_POST['il']);
    $ilce = sanitize_text_field($_POST['ilce']);
    $subeler = get_option('sube_listesi', array());
    $sube_listesi = array();
    
    foreach ($subeler as $sube) {
        if ($sube['il'] == $il && $sube['ilce'] == $ilce) {
            $sube_listesi[] = $sube;
        }
    }
    
    // İlçe koordinatlarını al
    $ilce_coords = get_coordinates($ilce . ', ' . $il);
    if (!$ilce_coords) {
        // Fallback olarak il koordinatlarını kullan
        $ilce_coords = get_il_coordinates($il);
    }
    
    $response = array(
        'subeler' => $sube_listesi,
        'coordinates' => $ilce_coords
    );
    
    wp_send_json_success($response);
}

// Tüm bayileri getir (ilk yüklemede haritada göstermek için)
add_action('wp_ajax_get_all_subeler', 'get_all_subeler_ajax');
add_action('wp_ajax_nopriv_get_all_subeler', 'get_all_subeler_ajax');

function get_all_subeler_ajax() {
    $subeler = get_option('sube_listesi', array());
    $sube_listesi = array();

    foreach ($subeler as $sube) {
        $lat_raw = isset($sube['lat']) ? trim((string)$sube['lat']) : '';
        $lng_raw = isset($sube['lng']) ? trim((string)$sube['lng']) : '';

        // Bazı girişlerde ondalık virgül olabiliyor (örn: "39,123"). Normalize edelim.
        $lat_raw = str_replace(',', '.', $lat_raw);
        $lng_raw = str_replace(',', '.', $lng_raw);

        $lat = is_numeric($lat_raw) ? (float)$lat_raw : 0.0;
        $lng = is_numeric($lng_raw) ? (float)$lng_raw : 0.0;

        // Koordinatı olmayanları haritada göstermeyelim
        if ($lat !== 0.0 && $lng !== 0.0) {
            $sube['lat'] = $lat;
            $sube['lng'] = $lng;
            $sube_listesi[] = $sube;
        }
    }

    wp_send_json_success(array(
        'subeler' => $sube_listesi
    ));
}

add_action('wp_ajax_get_sube_detay', 'get_sube_detay_ajax');
add_action('wp_ajax_nopriv_get_sube_detay', 'get_sube_detay_ajax');

function get_sube_detay_ajax() {
    $sube_adi = sanitize_text_field($_POST['sube_adi']);
    $subeler = get_option('sube_listesi', array());
    
    foreach ($subeler as $sube) {
        if ($sube['adi'] == $sube_adi) {
            wp_send_json_success($sube);
        }
    }
    
    wp_send_json_error('Bayi bulunamadı');
}

// Elementor Widget'ı kaydet
add_action('elementor/widgets/widgets_registered', 'register_sube_harita_widget');

function register_sube_harita_widget() {
    require_once(get_template_directory() . '/elementor-sube-widget.php');
    \Elementor\Plugin::instance()->widgets_manager->register_widget_type(new \Sube_Harita_Widget());
}

// CSS ve JS dosyalarını yükle
add_action('wp_enqueue_scripts', 'sube_widget_assets');
function sube_widget_assets() {
    // Yalnızca Bayi Harita Elementor bileşeni tarafından gerektiğinde yüklenir.
    wp_register_style('sube-widget-style', get_template_directory_uri() . '/sube-widget-style.css', array(), '1.0.0');
}

// Admin panelinde de CSS yükle
add_action('admin_enqueue_scripts', 'sube_admin_assets');
function sube_admin_assets($hook) {
    if ($hook == 'toplevel_page_sube-yonetimi') {
        wp_enqueue_script('jquery');
        ?>
        <style>
        .sube-admin-wrap {
            background: #f1f1f1;
            margin: 20px 0 0 -20px;
            padding: 0;
        }
        
        .sube-admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            margin: 0 0 30px 0;
        }
        
        .sube-admin-header h1 {
            color: white;
            font-size: 28px;
            margin: 0 0 10px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .sube-admin-header .description {
            color: rgba(255,255,255,0.9);
            font-size: 16px;
            margin: 0;
        }
        
        .sube-admin-content {
            padding: 0 30px 30px 30px;
        }
        
        .subeler-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .sube-item {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border: 1px solid #e1e5e9;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .sube-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
        }
        
        .sube-item h3 {
            color: #2c3e50;
            font-size: 20px;
            margin: 0 0 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .sube-item .form-table {
            margin: 0;
        }
        
        .sube-item .form-table th {
            width: 120px;
            padding: 10px 0;
            font-weight: 600;
            color: #34495e;
        }
        
        .sube-item .form-table td {
            padding: 10px 0;
        }
        
        .sube-item input[type="text"],
        .sube-item input[type="number"],
        .sube-item textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        
        .sube-item input[type="text"]:focus,
        .sube-item input[type="number"]:focus,
        .sube-item textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .sube-item input[type="checkbox"] {
            transform: scale(1.2);
            margin-right: 8px;
        }
        
        .sube-sil {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
            margin-top: 15px;
        }
        
        .sube-sil:hover {
            background: #c0392b;
        }
        
        #yeni-sube-ekle {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        #yeni-sube-ekle:hover {
            transform: translateY(-2px);
        }
        
        #yeni-sube-ekle:before {
            content: "+";
            font-size: 20px;
            font-weight: bold;
        }
        
        .button-primary {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%);
            border: none;
            padding: 15px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            transition: transform 0.2s ease;
        }
        
        .button-primary:hover {
            background: linear-gradient(135deg, #229954 0%, #27ae60 100%);
            transform: translateY(-2px);
        }
        
        .notice-success {
            background: #d4edda;
            border-left: 4px solid #27ae60;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }
        
        .sube-actions {
            display: flex;
            gap: 15px;
            align-items: center;
            justify-content: center;
            padding: 30px 0;
            border-top: 1px solid #e1e5e9;
            margin-top: 30px;
        }
        
        @media (max-width: 768px) {
            .subeler-grid {
                grid-template-columns: 1fr;
            }
            
            .sube-admin-header {
                padding: 20px;
            }
            
            .sube-admin-content {
                padding: 0 20px 20px 20px;
            }
            
            .sube-item {
                padding: 20px;
            }
        }
        </style>
        <?php
    }
}

add_action('elementor/widgets/register', function($widgets_manager){

  $base = get_template_directory() . '/elementor/widgets/onloi-career-page/';
  $file = $base . 'widget.php';

  if (file_exists($file)) {
    require_once $file;
    $widgets_manager->register(new \Onloi_Career_Page_Widget());
  }
});

add_action('wp_enqueue_scripts', function(){

  $base_url = get_template_directory_uri() . '/elementor/widgets/onloi-career-page/assets/';

  wp_register_style(
    'onloi-career-page',
    $base_url . 'style.css',
    [],
    '1.0.0'
  );

  wp_register_script(
		'onloi-career-page',
    $base_url . 'script.js',
    [],
    '1.0.0',
    true
  );
});





/* ── Onloi Blog Grid Widget ── */
add_action('elementor/widgets/register', function($widgets_manager){

  $file = get_template_directory() . '/elementor/widgets/onloi-blog-grid/widget.php';

  if ( file_exists($file) ) {
    require_once $file;
    $widgets_manager->register( new \Onloi_Blog_Grid_Widget() );
  }
});

add_action('wp_enqueue_scripts', function(){

  $base_url = get_template_directory_uri() . '/elementor/widgets/onloi-blog-grid/assets/';

  wp_register_style(
    'onloi-blog-grid',
    $base_url . 'style.css',
    [],
    '1.0.1'
  );

  wp_register_script(
    'onloi-blog-grid',
    $base_url . 'script.js',
    [],
    '1.0.1',
    true
  );
});
