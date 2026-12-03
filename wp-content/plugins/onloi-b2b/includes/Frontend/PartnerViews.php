<?php
namespace OnloiB2B\Frontend;

use OnloiB2B\Support\CustomerCategories;
use OnloiB2B\Support\CustomerCommercialData;
use OnloiB2B\Support\Mailer;
use OnloiB2B\Support\OrderStatus;
use OnloiB2B\Support\PortalContent;
use OnloiB2B\Support\ProductCatalog;

defined( 'ABSPATH' ) || exit;

final class PartnerViews {
	private bool $render_inner = false;
	public function register(): void {
		add_action( 'admin_post_onloi_b2b_create_order', array( $this, 'create_order_from_catalog' ) );
		add_action( 'admin_post_onloi_b2b_update_profile', array( $this, 'update_profile' ) );
	}

	public function render( object $customer, array $brand ): string {
		$view = $this->current_view();
		$portal_home_url = $this->url( 'home' );
		ob_start(); ?>
		<section class="onloi-b2b-portal"><div class="onloi-b2b-app"><aside class="onloi-b2b-sidebar"><div class="onloi-b2b-brand"><?php if ( ! empty( $brand['logo_url'] ) ) : ?><a class="onloi-b2b-logo-link" href="<?php echo esc_url( $portal_home_url ); ?>" aria-label="<?php esc_attr_e( 'B2B Ana Sayfa', 'onloi-b2b' ); ?>"><img class="onloi-b2b-sidebar-logo" src="<?php echo esc_url( $brand['logo_url'] ); ?>" alt="<?php echo esc_attr( $brand['brand_name'] ); ?>"></a><?php endif; ?><strong><?php echo esc_html( $brand['brand_name'] ); ?></strong><span>B2B PARTNER PORTAL</span></div><?php echo $this->render_navigation( $view, $brand ); ?></aside><?php echo $this->render_view( $customer, $view ); ?></div></section>
		<?php return (string) ob_get_clean();
	}

	public function navigation(): array { return array( 'home' => __( 'Ana Sayfa', 'onloi-b2b' ), 'order-create' => __( 'Ürünler', 'onloi-b2b' ), 'orders' => 'Taleplerim', 'purchases' => __( 'Faturalarım', 'onloi-b2b' ), 'price-lists' => __( 'Fiyat Listeleri', 'onloi-b2b' ), 'bonuses' => __( 'Bonuslarım', 'onloi-b2b' ), 'news' => __( 'Bizden Haberler', 'onloi-b2b' ), 'support' => __( 'Teknik Destek', 'onloi-b2b' ), 'profile' => __( 'Hesabım', 'onloi-b2b' ) ); }
	public function current_view(): string { return $this->view_name( $_GET['b2b_view'] ?? 'home' ); }
	public function view_name( $view ): string { $view = sanitize_key( $view ); return in_array( $view, array_keys( $this->navigation() ), true ) ? $view : 'home'; }
	public function render_navigation( string $view, array $brand = array() ): string {
		$icons = array(
			'home'         => '<path d="M3.5 10.5 12 3l8.5 7.5"/><path d="M5.5 9.5V21h13V9.5"/><path d="M9.5 21v-6h5v6"/>',
			'order-create' => '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/>',
			'orders'       => '<path d="M5 6.5h14M5 12h14M5 17.5h9"/><circle cx="3.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/><circle cx="3.5" cy="12" r=".8" fill="currentColor" stroke="none"/><circle cx="3.5" cy="17.5" r=".8" fill="currentColor" stroke="none"/>',
			'purchases'    => '<path d="M6 3.5h8l4 4V20.5H6z"/><path d="M14 3.5v4h4M9 12h6M9 15.5h6"/>',
			'price-lists'  => '<path d="M12 3.5v11M7.5 11.5 12 16l4.5-4.5M4 20h16"/>',
			'bonuses'      => '<path d="M3.5 9h17v12h-17zM3.5 9h17v4h-17zM12 9v12"/><path d="M12 9c-3.3 0-5.2-1.1-5.2-2.9C6.8 5 8.2 4 9.5 4c1.5 0 2.5 1.5 2.5 5ZM12 9c3.3 0 5.2-1.1 5.2-2.9C17.2 5 15.8 4 14.5 4 13 4 12 5.5 12 9Z"/>',
			'news'         => '<path d="M5 5.5h14v13H5z"/><path d="M8 9h8M8 12.5h8M8 16h5"/>',
			'support'      => '<path d="M5 13v-1a7 7 0 0 1 14 0v1"/><path d="M5 13H3.5v4H7v-4M19 13h1.5v4H17v-4"/><path d="M17 17c-.7 2-2.3 3-5 3"/>',
			'profile'      => '<circle cx="12" cy="8" r="3"/><path d="M5 21a7 7 0 0 1 14 0"/>',
		);
		ob_start(); ?>
		<nav class="onloi-b2b-navigation onloi-b2b-navigation--refined" aria-label="B2B menüsü">
			<div class="onloi-b2b-nav-section">BAYİ PANELİ</div>
			<?php foreach ( $this->navigation() as $slug => $label ) : ?>
				<?php if ( 'support' === $slug ) : ?><div class="onloi-b2b-nav-section">HESAP VE DESTEK</div><?php endif; ?>
				<a class="<?php echo $view === $slug ? 'is-active' : ''; ?>" href="<?php echo esc_url( $this->url( $slug ) ); ?>">
					<span class="onloi-b2b-nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><?php echo $icons[ $slug ] ?? ''; ?></svg></span>
					<span class="onloi-b2b-nav-label"><?php echo esc_html( $label ); ?></span>
				</a>
			<?php endforeach; ?>
		</nav>
		<?php $corporate_url = (string) ( $brand['corporate_site_url'] ?? home_url( '/' ) ); ?>
		<a class="onloi-b2b-logout" href="<?php echo esc_url( Access::logout_url( $corporate_url ) ); ?>" onclick="return window.confirm('Çıkış yapmak istediğinizden emin misiniz?');"><?php esc_html_e( 'Çıkış yap', 'onloi-b2b' ); ?></a>
		<?php return (string) ob_get_clean();
	}
	public function render_view( object $customer, string $view = '' ): string {
		$view  = $view ?: $this->current_view();
		$user  = Access::portal_user();
		$label = $this->navigation()[ $view ] ?? '';
		$initial = $user ? strtoupper( substr( (string) $user->display_name, 0, 1 ) ) : 'B';
		ob_start(); ?>
		<main class="onloi-b2b-main"><div class="onloi-b2b-portal-topbar"><div class="onloi-b2b-breadcrumb"><span>Onloi Partner Portal</span><strong>/ <?php echo esc_html( $label ); ?></strong></div><div class="onloi-b2b-account"><span class="onloi-b2b-account-bell" aria-hidden="true">♧</span><span class="onloi-b2b-account-avatar"><?php echo esc_html( $initial ); ?></span><span><strong><?php echo esc_html( $customer->company_name ); ?></strong><small>Bayi hesabı</small></span></div></div><?php $this->view( $view, $customer ); ?></main>
		<?php return (string) ob_get_clean();
	}
	public function render_account_topbar( string $label = '' ): string {
		$user    = Access::portal_user();
		$customer = $this->customer();
		$initial = $user ? strtoupper( substr( (string) $user->display_name, 0, 1 ) ) : 'B';
		ob_start(); ?>
		<div class="onloi-b2b-portal-topbar"><div class="onloi-b2b-breadcrumb"><span>Onloi Partner Portal</span><?php if ( $label ) : ?><strong>/ <?php echo esc_html( $label ); ?></strong><?php endif; ?></div><a class="onloi-b2b-account" href="<?php echo esc_url( $this->url( 'profile' ) ); ?>" aria-label="<?php esc_attr_e( 'Bayi Hesabı', 'onloi-b2b' ); ?>"><span class="onloi-b2b-account-bell" aria-hidden="true">○</span><span class="onloi-b2b-account-avatar"><?php echo esc_html( $initial ); ?></span><span><strong><?php echo esc_html( $customer ? $customer->company_name : __( 'Bayi Hesabı', 'onloi-b2b' ) ); ?></strong><small><?php esc_html_e( 'Bayi hesabı', 'onloi-b2b' ); ?></small></span></a></div>
		<?php return (string) ob_get_clean();
	}
	public function render_view_inner( object $customer, string $view = '' ): string { $view = $view ?: $this->current_view(); $previous = $this->render_inner; $this->render_inner = true; ob_start(); $this->view( $view, $customer ); $content = (string) ob_get_clean(); $this->render_inner = $previous; return $content; }
	public function render_request_catalog_widget( object $customer, array $settings = array() ): string {
		ob_start();
		$this->render_product_catalog_target( $customer, $settings );
		return (string) ob_get_clean();
	}
	private function url( string $view ): string { $pages = array( 'home' => 'portal_home', 'order-create' => 'portal_request', 'orders' => 'portal_requests', 'purchases' => 'portal_purchases', 'bonuses' => 'portal_bonuses', 'price-lists' => 'portal_price_lists', 'news' => 'portal_news', 'support' => 'portal_support', 'profile' => 'portal_profile' ); $page_id = absint( get_option( 'onloi_b2b_page_' . ( $pages[ $view ] ?? '' ) ) ); return $page_id ? (string) get_permalink( $page_id ) : add_query_arg( 'b2b_view', $view, get_permalink( absint( get_option( 'onloi_b2b_page_portal' ) ) ) ); }
	private function view( string $view, object $customer ): void { if ( 'profile' === $view ) { $this->render_profile_redesign( $customer ); return; } $method = 'render_' . str_replace( '-', '_', $view ); $this->$method( $customer ); }

	private function render_home( object $customer ): void {
		echo HomeDashboard::render_for_customer( $customer );
	}

	public function render_home_dynamic( object $customer ): string {
		return HomeDashboard::render_for_customer( $customer );
	}

	private function render_order_create( object $customer ): void {
		$detail_id = absint( $_GET['b2b_product'] ?? 0 );
		if ( $detail_id ) { $this->render_b2b_product_detail( $customer, $detail_id ); return; }
		$this->render_product_catalog_target( $customer ); return;
		$products = ProductCatalog::all( $customer ); ?>
		<header class="onloi-b2b-page-header"><p class="onloi-b2b-eyebrow"><?php esc_html_e( 'SİPARİŞ TALEBİ', 'onloi-b2b' ); ?></p><h1><?php esc_html_e( 'Ürün ve adet seçin', 'onloi-b2b' ); ?></h1><p><?php esc_html_e( 'Bu talep fiyat, ödeme veya otomatik fatura oluşturmaz. Ekibimiz teyit için sizinle iletişime geçer.', 'onloi-b2b' ); ?></p></header>
		<?php if ( ! $products ) : ?><div class="onloi-b2b-empty"><?php esc_html_e( 'Henüz yayınlanmış ürün yok. Yönetici ürünleri eklediğinde burada görünecektir.', 'onloi-b2b' ); ?></div><?php else : ?>
		<form class="onloi-b2b-order-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><?php wp_nonce_field( 'onloi_b2b_create_order', 'onloi_b2b_nonce' ); ?><input type="hidden" name="action" value="onloi_b2b_create_order"><table class="onloi-b2b-table"><thead><tr><th></th><th><?php esc_html_e( 'Ürün', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Liste fiyatı', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Partner fiyatı', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Adet', 'onloi-b2b' ); ?></th></tr></thead><tbody><?php foreach ( $products as $product ) : ?><tr><td><input type="checkbox" name="product_ids[]" value="<?php echo esc_attr( (string) $product->id ); ?>"></td><td><strong><?php echo esc_html( $product->name ); ?></strong><?php if ( $product->description ) : ?><br><small><?php echo esc_html( $product->description ); ?></small><?php endif; ?></td><td><?php echo null === $product->list_price ? '—' : esc_html( number_format_i18n( $product->list_price, 2 ) . ' ' . $product->currency ); ?></td><td><?php echo null === $product->partner_price ? '—' : esc_html( number_format_i18n( $product->partner_price, 2 ) . ' ' . $product->currency ); ?></td><td><input aria-label="<?php echo esc_attr( $product->name ); ?> adedi" type="number" min="1" step="1" name="quantities[<?php echo esc_attr( (string) $product->id ); ?>]" value="1"></td></tr><?php endforeach; ?></tbody></table><p class="onloi-b2b-note"><?php esc_html_e( 'Gösterilen partner fiyatı yalnızca bilgilendirme amaçlıdır. Bu form ödeme veya otomatik fatura oluşturmaz; ekibimize talep gönderir.', 'onloi-b2b' ); ?></p><label><?php esc_html_e( 'Notunuz', 'onloi-b2b' ); ?><textarea name="notes" rows="4"></textarea></label><button class="onloi-b2b-button" type="submit"><?php esc_html_e( 'Sipariş talebini gönder', 'onloi-b2b' ); ?></button></form>
		<?php endif;
	}

	private function render_product_catalog_target( object $customer, array $settings = array() ): void {
		$pricing_filter = 'defined' === ( $settings['catalog_product_pricing_filter'] ?? 'all' ) ? 'defined' : 'all';
		$products = ProductCatalog::all( $customer, 200, array( 'pricing_filter' => $pricing_filter ) );
		$default_view = in_array( $settings['default_view'] ?? 'card', array( 'card', 'list' ), true ) ? $settings['default_view'] : 'card';
		$summary_width = max( 240, min( 420, absint( $settings['summary_width'] ?? 300 ) ) );
		$card_columns = max( 1, min( 3, absint( $settings['card_columns'] ?? 2 ) ) );
		$categories = array();
		foreach ( $products as $product ) {
			foreach ( (array) ( $product->categories ?? array() ) as $term ) {
				if ( is_object( $term ) && ! empty( $term->slug ) && 'tum-urunler' !== sanitize_title( (string) $term->name ) ) { $categories[ $term->slug ] = $term->name; }
			}
		}
		$categories = array_unique( $categories );
		?>
		<header class="onloi-b2b-catalog-page-header"><div><p class="onloi-b2b-eyebrow">ÜRÜNLER</p><h1>Ürünler</h1><p>Ürünleri seçin, adetlerini belirleyin ve talebinizi iletin.</p></div><a class="onloi-b2b-catalog-history" href="<?php echo esc_url( $this->url( 'orders' ) ); ?>">Geçmiş Taleplerim <span aria-hidden="true">›</span></a></header>
		<section class="onloi-b2b-catalog onloi-b2b-request-catalog" data-onloi-product-catalog data-request-list data-request-cart-key="customer-<?php echo esc_attr( (string) $customer->id ); ?>" data-default-view="<?php echo esc_attr( $default_view ); ?>" style="--b2b-summary-width:<?php echo esc_attr( (string) $summary_width ); ?>px;--b2b-card-columns:<?php echo esc_attr( (string) $card_columns ); ?>">
			<div class="onloi-b2b-catalog-toolbar"><div><strong data-catalog-count><?php echo esc_html( (string) count( $products ) ); ?></strong> ürünün tümü gösteriliyor</div><div class="onloi-b2b-catalog-controls"><label class="screen-reader-text" for="onloi-b2b-product-search">Ürün ara</label><input id="onloi-b2b-product-search" type="search" data-catalog-search placeholder="Ürün adı veya ürün kodu ara..."><button type="button" class="onloi-b2b-catalog-search" aria-label="Ara">⌕</button><select class="onloi-b2b-category-select" data-category-select><option value="all">Tüm kategoriler</option><?php foreach ( $categories as $slug => $label ) : ?><option value="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select><select class="onloi-b2b-special-select" data-special-select><option value="all">Tüm ürünler</option><option value="special">Müşteriye özel</option></select><button type="button" class="onloi-b2b-view-toggle is-active" aria-label="Liste görünümü">▤</button><button type="button" class="onloi-b2b-view-toggle" aria-label="Kart görünümü" disabled>▦</button></div></div>
			<?php if ( ! $products ) : ?><div class="onloi-b2b-empty">Size açık ürün bulunmuyor.</div><?php else : ?>
			<script type="application/json" data-product-discounts><?php echo wp_json_encode( array_reduce( $products, static function ( array $map, object $product ): array { $map[ (string) $product->id ] = (float) ( $product->discount_rate ?? 0 ); return $map; }, array() ) ); ?></script>
			<div class="onloi-b2b-request-card-view" data-request-card-view>
				<div class="onloi-b2b-request-card-layout"><div class="onloi-b2b-request-card-grid">
				<?php foreach ( $products as $product ) : $category_label = ''; foreach ( (array) ( $product->categories ?? array() ) as $term ) { if ( is_object( $term ) ) { $category_label = (string) $term->name; break; } } ?>
					<form class="onloi-b2b-card-item" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-product-search="<?php echo esc_attr( strtolower( $product->name . ' ' . $product->reference . ' ' . $product->description ) ); ?>" data-product-categories="<?php echo esc_attr( sanitize_title( $category_label ) ); ?>" data-product-special="<?php echo ! empty( $product->is_customer_specific ) ? '1' : '0'; ?>">
						<?php wp_nonce_field( 'onloi_b2b_create_order', 'onloi_b2b_nonce' ); ?><input type="hidden" name="action" value="onloi_b2b_create_order"><input type="hidden" name="product_ids[]" value="<?php echo esc_attr( (string) $product->id ); ?>">
						<a class="onloi-b2b-card-image" href="<?php echo esc_url( add_query_arg( 'b2b_product', absint( $product->id ), $this->url( 'order-create' ) ) ); ?>"><?php if ( ! empty( $product->image_url ) ) : ?><img src="<?php echo esc_url( $product->image_url ); ?>" alt="<?php echo esc_attr( $product->name ); ?>" loading="lazy"><?php else : ?><span aria-hidden="true">□</span><?php endif; ?></a>
						<div class="onloi-b2b-card-body"><p class="onloi-b2b-card-meta"><?php echo esc_html( $product->reference ); ?><?php if ( $category_label ) : ?> · <?php echo esc_html( $category_label ); ?><?php endif; ?></p><h3><a href="<?php echo esc_url( add_query_arg( 'b2b_product', absint( $product->id ), $this->url( 'order-create' ) ) ); ?>"><?php echo esc_html( $product->name ); ?></a></h3><a class="onloi-b2b-card-detail" href="<?php echo esc_url( add_query_arg( 'b2b_product', absint( $product->id ), $this->url( 'order-create' ) ) ); ?>">Ürün detaylarını incele <span aria-hidden="true">›</span></a><div class="onloi-b2b-card-buy"><div class="onloi-b2b-card-stepper"><button type="button" data-card-minus aria-label="Adedi azalt">−</button><input aria-label="<?php echo esc_attr( $product->name ); ?> adedi" type="number" min="1" step="1" name="quantities[<?php echo esc_attr( (string) $product->id ); ?>]" value="1"><button type="button" data-card-plus aria-label="Adedi artır">+</button></div><button class="onloi-b2b-card-add" type="submit">Talebe Ekle</button></div></div>
					</form>
				<?php endforeach; ?>
				<nav class="onloi-b2b-card-pagination" data-card-pagination aria-label="Ürün sayfaları"></nav>
				</div><form class="onloi-b2b-card-summary-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-card-summary-form><?php wp_nonce_field( 'onloi_b2b_create_order', 'onloi_b2b_nonce' ); ?><input type="hidden" name="action" value="onloi_b2b_create_order"><div data-card-summary-inputs></div><aside class="onloi-b2b-request-summary onloi-b2b-card-request-summary"><div class="onloi-b2b-request-summary-title"><strong>Talep Özeti</strong><span data-card-summary-count>0</span></div><div class="onloi-b2b-summary-items" data-card-summary-items><p>Talep listenize ürün ekleyin.</p></div><div class="onloi-b2b-summary-stats"><span>Toplam ürün çeşidi <strong data-card-summary-types>0</strong></span><span>Toplam adet <strong data-card-summary-quantity>0</strong></span></div><button class="onloi-b2b-summary-submit onloi-b2b-card-summary-submit" type="submit" disabled>Talebi Gönder <span aria-hidden="true">→</span></button><small class="onloi-b2b-summary-draft">Taslak olarak kaydet</small></aside></form></div>
			</div>
			<form class="onloi-b2b-order-form onloi-b2b-request-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-request-list-view hidden>
				<?php wp_nonce_field( 'onloi_b2b_create_order', 'onloi_b2b_nonce' ); ?><input type="hidden" name="action" value="onloi_b2b_create_order">
				<div class="onloi-b2b-request-layout"><div class="onloi-b2b-request-products"><div class="onloi-b2b-request-panel-title"><strong>Ürünler</strong><span><?php echo esc_html( (string) count( $products ) ); ?> ürün</span></div><div class="onloi-b2b-request-table-head"><span>Ürün bilgisi</span><span>Ürün kodu</span><span>Adet</span><span>İşlem</span></div><div class="onloi-b2b-request-rows">
				<?php foreach ( $products as $product ) : $terms = array(); $category_label = ''; foreach ( (array) ( $product->categories ?? array() ) as $term ) { if ( is_object( $term ) ) { $terms[] = (string) $term->slug; $category_label = (string) $term->name; } } $search_text = strtolower( $product->name . ' ' . $product->reference . ' ' . $product->description ); ?>
					<div class="onloi-b2b-request-row" data-product-row data-product-id="<?php echo esc_attr( (string) $product->id ); ?>" data-product-name="<?php echo esc_attr( $product->name ); ?>" data-product-reference="<?php echo esc_attr( $product->reference ); ?>" data-product-search="<?php echo esc_attr( $search_text ); ?>" data-product-categories="<?php echo esc_attr( implode( '|', $terms ) ); ?>" data-product-special="<?php echo ! empty( $product->is_customer_specific ) ? '1' : '0'; ?>"><div class="onloi-b2b-request-product"><a class="onloi-b2b-request-thumb" href="<?php echo esc_url( add_query_arg( 'b2b_product', absint( $product->id ), $this->url( 'order-create' ) ) ); ?>"><?php if ( ! empty( $product->image_url ) ) : ?><img src="<?php echo esc_url( $product->image_url ); ?>" alt="<?php echo esc_attr( $product->name ); ?>" loading="lazy"><?php else : ?><span>◌</span><?php endif; ?></a><div><strong><?php echo esc_html( $product->name ); ?></strong><small><?php echo esc_html( $category_label ); ?></small></div></div><span class="onloi-b2b-request-reference"><?php echo esc_html( $product->reference ); ?></span><div class="onloi-b2b-quantity-stepper"><button type="button" data-quantity-minus aria-label="Adedi azalt">−</button><input aria-label="<?php echo esc_attr( $product->name ); ?> adedi" type="number" min="1" step="1" name="quantities[<?php echo esc_attr( (string) $product->id ); ?>]" value="1"><button type="button" data-quantity-plus aria-label="Adedi artır">+</button></div><div class="onloi-b2b-request-action"><input type="checkbox" name="product_ids[]" value="<?php echo esc_attr( (string) $product->id ); ?>" data-product-check><button type="button" class="onloi-b2b-request-add" data-request-add>+ Ekle</button></div></div>
				<?php endforeach; ?></div></div><aside class="onloi-b2b-request-summary"><div class="onloi-b2b-request-summary-title"><strong>Talep Özeti</strong><span data-summary-count>0</span></div><div class="onloi-b2b-summary-items" data-summary-items><p>Talep listenize ürün ekleyin.</p></div><div class="onloi-b2b-summary-stats"><span>Toplam ürün çeşidi <strong data-summary-types>0</strong></span><span>Toplam adet <strong data-summary-quantity>0</strong></span></div><label class="onloi-b2b-summary-note">Talep notu (isteğe bağlı)<textarea name="notes" rows="3" placeholder="Notunuzu yazın..."></textarea></label><button class="onloi-b2b-summary-submit" type="submit">Talebi Gönder <span aria-hidden="true">→</span></button><small class="onloi-b2b-summary-draft">Taslak olarak kaydet</small></aside></div>
			</form>
			<?php endif; ?>
		</section>
		<?php
	}

	private function render_product_catalog( object $customer ): void {
		$products = ProductCatalog::all( $customer, 200 );
		$categories = array();
		foreach ( $products as $product ) {
			foreach ( (array) ( $product->categories ?? array() ) as $term ) {
				if ( is_object( $term ) && ! empty( $term->slug ) ) { $categories[ $term->slug ] = $term->name; }
			}
		}
		ksort( $categories );
		$categories = array_unique( array_filter( $categories, static fn( $label ): bool => 'tum-urunler' !== sanitize_title( (string) $label ) ) );
		?>
		<header class="onloi-b2b-catalog-page-header"><div><p class="onloi-b2b-eyebrow">ÜRÜNLER</p><h1>Ürünler</h1><p>Ürünleri seçin, adetlerini belirleyin ve talebinizi iletin.</p></div><a class="onloi-b2b-catalog-history" href="<?php echo esc_url( $this->url( 'orders' ) ); ?>">Geçmiş Taleplerim <span aria-hidden="true">›</span></a></header>
		<section class="onloi-b2b-catalog" data-onloi-product-catalog>
			<div class="onloi-b2b-catalog-layout">
				<aside class="onloi-b2b-catalog-sidebar">
					<div class="onloi-b2b-catalog-sidebar-title"><span aria-hidden="true">☷</span><strong><?php esc_html_e( 'Ürün Kategorileri', 'onloi-b2b' ); ?></strong></div>
					<button class="onloi-b2b-category-filter is-active" type="button" data-filter-category="all"><?php esc_html_e( 'Tüm Ürünler', 'onloi-b2b' ); ?><span><?php echo esc_html( (string) count( $products ) ); ?></span></button>
					<?php foreach ( $categories as $slug => $label ) : ?><button class="onloi-b2b-category-filter" type="button" data-filter-category="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $label ); ?></button><?php endforeach; ?>
				</aside>
				<div class="onloi-b2b-catalog-content">
					<div class="onloi-b2b-catalog-toolbar">
						<div><strong data-catalog-count><?php echo esc_html( (string) count( $products ) ); ?></strong> <?php esc_html_e( 'ürünün tümü gösteriliyor', 'onloi-b2b' ); ?></div>
						<div class="onloi-b2b-catalog-controls"><label class="screen-reader-text" for="onloi-b2b-product-search"><?php esc_html_e( 'Ürün kodu veya ad ile ara', 'onloi-b2b' ); ?></label><input id="onloi-b2b-product-search" type="search" data-catalog-search placeholder="<?php esc_attr_e( 'Ürün kodu ile ara (örn: PRD-001)', 'onloi-b2b' ); ?>"><button type="button" class="onloi-b2b-catalog-search" aria-label="<?php esc_attr_e( 'Ara', 'onloi-b2b' ); ?>">⌕</button><button type="button" class="onloi-b2b-catalog-special" data-filter-special><?php esc_html_e( 'Müşteriye özel', 'onloi-b2b' ); ?></button><button type="button" class="onloi-b2b-view-toggle is-active" data-catalog-view="grid" aria-label="<?php esc_attr_e( 'Izgara görünümü', 'onloi-b2b' ); ?>">▦</button><button type="button" class="onloi-b2b-view-toggle" data-catalog-view="list" aria-label="<?php esc_attr_e( 'Liste görünümü', 'onloi-b2b' ); ?>">☷</button></div>
					</div>
					<?php if ( ! $products ) : ?><div class="onloi-b2b-empty"><?php esc_html_e( 'Size açık ürün bulunmuyor.', 'onloi-b2b' ); ?></div><?php else : ?>
					<form class="onloi-b2b-order-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<?php wp_nonce_field( 'onloi_b2b_create_order', 'onloi_b2b_nonce' ); ?><input type="hidden" name="action" value="onloi_b2b_create_order">
						<div class="onloi-b2b-product-grid" data-catalog-grid>
		<?php foreach ( $products as $product ) : $terms = array(); foreach ( (array) ( $product->categories ?? array() ) as $term ) { if ( is_object( $term ) ) { $terms[] = (string) $term->slug; } } $search_text = strtolower( $product->name . ' ' . $product->reference . ' ' . $product->description ); $detail_url = add_query_arg( array( 'b2b_product' => absint( $product->id ) ), $this->url( 'order-create' ) ); ?>
							<article class="onloi-b2b-product-card" data-product-card data-product-search="<?php echo esc_attr( $search_text ); ?>" data-product-categories="<?php echo esc_attr( implode( '|', $terms ) ); ?>" data-product-category-label="<?php echo esc_attr( ! empty( $product->categories[0]->name ) ? $product->categories[0]->name : '' ); ?>" data-product-special="<?php echo ! empty( $product->is_customer_specific ) ? '1' : '0'; ?>">
								<a class="onloi-b2b-product-image" href="<?php echo esc_url( $detail_url ); ?>"><span><?php if ( ! empty( $product->image_url ) ) : ?><img src="<?php echo esc_url( $product->image_url ); ?>" alt="<?php echo esc_attr( $product->name ); ?>" loading="lazy"><?php else : ?><span class="onloi-b2b-product-placeholder">◎</span><?php endif; ?></span></a>
								<div class="onloi-b2b-product-info"><h3><a href="<?php echo esc_url( $detail_url ); ?>"><?php echo esc_html( $product->name ); ?></a></h3><p class="onloi-b2b-product-description"><?php echo esc_html( $product->description ); ?></p><div class="onloi-b2b-product-code"><span aria-hidden="true">▥</span><?php echo esc_html( $product->reference ); ?></div><div class="onloi-b2b-product-action"><label><input type="checkbox" name="product_ids[]" value="<?php echo esc_attr( (string) $product->id ); ?>"><span><?php esc_html_e( 'Talebe ekle', 'onloi-b2b' ); ?></span></label><input aria-label="<?php echo esc_attr( $product->name ); ?> adedi" type="number" min="1" step="1" name="quantities[<?php echo esc_attr( (string) $product->id ); ?>]" value="1"></div></div>
							<button class="onloi-b2b-card-submit" type="submit" name="product_ids[]" value="<?php echo esc_attr( (string) $product->id ); ?>">Talebe Ekle</button></article>
						<?php endforeach; ?>
						</div>
						<div class="onloi-b2b-catalog-submit"><label><?php esc_html_e( 'Notunuz', 'onloi-b2b' ); ?><textarea name="notes" rows="3" placeholder="<?php esc_attr_e( 'Talebinizle ilgili bir not ekleyebilirsiniz.', 'onloi-b2b' ); ?>"></textarea></label><p class="onloi-b2b-note"><?php esc_html_e( 'Gösterilen fiyatlar yalnızca bilgilendirme amaçlıdır. Bu form ödeme veya otomatik fatura oluşturmaz.', 'onloi-b2b' ); ?></p><button class="onloi-b2b-button" type="submit"><?php esc_html_e( 'Sipariş talebini gönder', 'onloi-b2b' ); ?></button></div>
					</form>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}

	private function render_b2b_product_detail( object $customer, int $product_id ): void {
		$product = ProductCatalog::find( $product_id, $customer );
		if ( ! $product ) { echo '<div class="onloi-b2b-empty">' . esc_html__( 'Bu ürün size açık değil veya artık yayında değil.', 'onloi-b2b' ) . '</div>'; return; }
		$back_url = $this->url( 'order-create' );
		$submitted = 'submitted' === sanitize_key( wp_unslash( $_GET['b2b_notice'] ?? '' ) );
		?>
		<?php if ( $submitted ) : ?><div class="onloi-b2b-success" role="status">Talebiniz gönderildi. Ekibimiz en kısa sürede sizinle iletişime geçecektir.</div><?php endif; ?>
		<section class="onloi-b2b-product-detail"><a class="onloi-b2b-detail-back" href="<?php echo esc_url( $back_url ); ?>">← <?php esc_html_e( 'Ürünlere dön', 'onloi-b2b' ); ?></a><div class="onloi-b2b-detail-grid"><div class="onloi-b2b-detail-image"><?php if ( ! empty( $product->image_url ) ) : ?><img src="<?php echo esc_url( $product->image_url ); ?>" alt="<?php echo esc_attr( $product->name ); ?>"><?php else : ?><span class="onloi-b2b-product-placeholder">◎</span><?php endif; ?></div><div class="onloi-b2b-detail-content"><p class="onloi-b2b-eyebrow"><?php esc_html_e( 'ÜRÜN DETAYI', 'onloi-b2b' ); ?></p><h1><?php echo esc_html( $product->name ); ?></h1><div class="onloi-b2b-product-code"><span aria-hidden="true">▥</span><?php echo esc_html( $product->reference ); ?></div><div class="onloi-b2b-detail-description"><?php echo wp_kses_post( wpautop( $product->description ?: $product->long_description ) ); ?></div><form class="onloi-b2b-detail-request" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><?php wp_nonce_field( 'onloi_b2b_create_order', 'onloi_b2b_nonce' ); ?><input type="hidden" name="action" value="onloi_b2b_create_order"><input type="hidden" name="product_ids[]" value="<?php echo esc_attr( (string) $product->id ); ?>"><label><?php esc_html_e( 'Adet', 'onloi-b2b' ); ?><input type="number" min="1" step="1" name="quantities[<?php echo esc_attr( (string) $product->id ); ?>]" value="1"></label><button class="onloi-b2b-button" type="submit"><?php esc_html_e( 'Bu ürün için talep oluştur', 'onloi-b2b' ); ?></button></form></div></div></section>
		<?php
	}

	private function render_orders( object $customer ): void {
		global $wpdb;
		$orders   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_orders WHERE customer_id = %d ORDER BY submitted_at DESC", $customer->id ) );
		$submitted = 'submitted' === sanitize_key( wp_unslash( $_GET['b2b_notice'] ?? '' ) );
		?><h1><?php esc_html_e( 'Taleplerim', 'onloi-b2b' ); ?></h1><?php if ( $submitted ) : ?><div class="onloi-b2b-success" role="status">Talebiniz alındı. Ekibimiz inceleyip durum güncellemesini portal üzerinden paylaşacaktır.</div><?php endif; ?><table class="onloi-b2b-table"><thead><tr><th><?php esc_html_e( 'Talep No', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Tarih', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Durum', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Notlar', 'onloi-b2b' ); ?></th></tr></thead><tbody><?php foreach ( $orders as $order ) : $items = $wpdb->get_results( $wpdb->prepare( "SELECT product_name, quantity FROM {$wpdb->prefix}onloi_b2b_order_items WHERE order_id = %d ORDER BY id ASC", $order->id ) ); ?><tr><td><strong><?php echo esc_html( (string) $order->id ); ?></strong><ul style="margin:6px 0 0;padding-left:16px"><?php foreach ( $items as $item ) : ?><li><?php echo esc_html( $item->product_name ); ?> × <?php echo esc_html( (string) $item->quantity ); ?></li><?php endforeach; ?></ul></td><td><?php echo esc_html( $order->submitted_at ); ?><?php if ( ! empty( $order->updated_at ) && $order->updated_at !== $order->submitted_at ) : ?><br><small>Güncellendi: <?php echo esc_html( $order->updated_at ); ?></small><?php endif; ?></td><td><span class="onloi-b2b-status onloi-b2b-status-<?php echo esc_attr( sanitize_key( $order->status ) ); ?>"><?php echo esc_html( OrderStatus::label( (string) $order->status ) ); ?></span></td><td><?php if ( ! empty( $order->notes ) ) : ?><p><strong>Notunuz:</strong><br><?php echo nl2br( esc_html( $order->notes ) ); ?></p><?php endif; ?><?php if ( ! empty( $order->admin_note ) ) : ?><p><strong>Ekibimizin mesajı:</strong><br><?php echo nl2br( esc_html( $order->admin_note ) ); ?></p><?php endif; ?><?php if ( empty( $order->notes ) && empty( $order->admin_note ) ) : ?>—<?php endif; ?></td></tr><?php endforeach; ?><?php if ( ! $orders ) : ?><tr><td colspan="4"><?php esc_html_e( 'Henüz talep oluşturmadınız.', 'onloi-b2b' ); ?></td></tr><?php endif; ?></tbody></table><?php }
	private function render_purchases( object $customer ): void { $this->render_invoices( $customer ); }
	private function render_bonuses( object $customer ): void { global $wpdb; $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_bonuses WHERE customer_id = %d ORDER BY created_at DESC, id DESC", $customer->id ) ); ?><h1><?php esc_html_e( 'Bonuslarım', 'onloi-b2b' ); ?></h1><p><?php esc_html_e( 'Yönetici tarafından hesabınıza tanımlanan bonusları ve kalan bakiyelerini burada görebilirsiniz.', 'onloi-b2b' ); ?></p><table class="onloi-b2b-table"><thead><tr><th><?php esc_html_e( 'Bonus', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Kazanılan', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Kalan bakiye', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Son kullanım', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Tarih', 'onloi-b2b' ); ?></th></tr></thead><tbody><?php foreach ( $rows as $row ) : ?><tr><td><?php echo esc_html( $row->title ); ?></td><td><?php echo esc_html( number_format_i18n( (float) $row->amount, 2 ) . ' TRY' ); ?></td><td><?php echo esc_html( number_format_i18n( (float) $row->balance, 2 ) . ' TRY' ); ?></td><td><?php echo esc_html( $row->expires_at ?: '—' ); ?></td><td><?php echo esc_html( $row->created_at ); ?></td></tr><?php endforeach; ?><?php if ( ! $rows ) : ?><tr><td colspan="5"><?php esc_html_e( 'Henüz bonus kaydınız bulunmuyor.', 'onloi-b2b' ); ?></td></tr><?php endif; ?></tbody></table><?php }

	private function render_invoices( object $customer ): void { global $wpdb; $rows = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_invoices WHERE customer_id = %d ORDER BY issued_at DESC", $customer->id ) ); ?><h1><?php esc_html_e( 'Faturalarım', 'onloi-b2b' ); ?></h1><p><?php esc_html_e( 'Paraşüt eşleştirmesi tamamlandığında faturalarınız burada görünür. Manuel eklenen faturalar da aynı listede yer alır.', 'onloi-b2b' ); ?></p><table class="onloi-b2b-table"><thead><tr><th><?php esc_html_e( 'Fatura no', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Tarih', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Vade', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Toplam', 'onloi-b2b' ); ?></th><th><?php echo esc_html( 'Belge' ); ?></th></tr></thead><tbody><?php foreach ( $rows as $row ) : ?><tr><td><?php echo esc_html( $row->invoice_number ); ?></td><td><?php echo esc_html( $row->issued_at ); ?></td><td><?php echo esc_html( $row->due_at ?: '—' ); ?></td><td><?php echo esc_html( number_format_i18n( (float) $row->total, 2 ) . ' ' . $row->currency ); ?></td><td><?php if ( ! empty( $row->document_path ) && filter_var( $row->document_path, FILTER_VALIDATE_URL ) ) : ?><a href="<?php echo esc_url( $row->document_path ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'PDF görüntüle', 'onloi-b2b' ); ?></a><?php else : ?>—<?php endif; ?></td></tr><?php endforeach; ?><?php if ( ! $rows ) : ?><tr><td colspan="5"><?php esc_html_e( 'Henüz faturanız bulunmuyor.', 'onloi-b2b' ); ?></td></tr><?php endif; ?></tbody></table><?php }

	private function render_price_lists( object $customer ): void {
		global $wpdb;
		$rows         = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_price_lists WHERE visibility_scope IN ('all', %s) ORDER BY valid_month DESC, id DESC", $customer->category ) );
		$layout_class = count( $rows ) > 1 ? 'has-many' : 'has-one';
		?>
		<header class="onloi-b2b-price-list-header">
			<div>
				<p class="onloi-b2b-eyebrow"><?php esc_html_e( 'DOKÜMAN MERKEZİ', 'onloi-b2b' ); ?></p>
				<h1><?php esc_html_e( 'Fiyat Listeleri', 'onloi-b2b' ); ?></h1>
				<p><?php esc_html_e( 'Size özel güncel fiyat listelerine buradan güvenle erişebilirsiniz.', 'onloi-b2b' ); ?></p>
			</div>
		</header>
		<div class="onloi-b2b-price-list-grid <?php echo esc_attr( $layout_class ); ?>">
			<?php foreach ( $rows as $row ) : $url = wp_get_attachment_url( (int) $row->attachment_id ); ?>
				<article class="onloi-b2b-price-list">
					<div class="onloi-b2b-price-list-card-head">
						<div class="onloi-b2b-price-list-icon" aria-hidden="true"><span></span><span></span><span></span></div>
						<div><p class="onloi-b2b-eyebrow"><?php echo esc_html( wp_date( 'F Y', strtotime( $row->valid_month ) ) ); ?></p><span class="onloi-b2b-price-list-type"><?php esc_html_e( 'Fiyat listesi', 'onloi-b2b' ); ?></span></div>
					</div>
					<div class="onloi-b2b-price-list-card-body"><h2><?php echo esc_html( $row->title ); ?></h2><p><?php esc_html_e( 'Güncel ürün ve bayi fiyatlarını görüntüleyin.', 'onloi-b2b' ); ?></p></div>
					<div class="onloi-b2b-price-list-card-foot"><span><?php esc_html_e( 'Onloi B2B dokümanı', 'onloi-b2b' ); ?></span><?php if ( $url ) : ?><a class="onloi-b2b-price-list-link" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><span><?php esc_html_e( 'Belgeyi görüntüle', 'onloi-b2b' ); ?></span><span aria-hidden="true">→</span></a><?php endif; ?></div>
				</article>
			<?php endforeach; ?>
			<?php if ( ! $rows ) : ?><div class="onloi-b2b-empty"><?php esc_html_e( 'Henüz size atanmış bir fiyat listesi yok.', 'onloi-b2b' ); ?></div><?php endif; ?>
		</div>
		<?php
	}
	private function render_contracts( object $customer ): void { $this->document_placeholder( __( 'Sözleşmelerim', 'onloi-b2b' ), __( 'İmzalı sözleşmeleriniz, güvenli belge erişimi ile bu ekranda gösterilecektir.', 'onloi-b2b' ) ); }
	private function render_profile_redesign( object $customer ): void {
		$user   = Access::portal_user();
		$notice = sanitize_key( wp_unslash( $_GET['b2b_profile_notice'] ?? '' ) );
		$phone  = $user ? (string) get_user_meta( $user->ID, 'phone', true ) : '';
		$messages = array(
			'updated'           => array( 'success', 'Profil bilgileriniz güncellendi.' ),
			'password_updated'  => array( 'success', 'Parolanız güncellendi. Diğer açık oturumlar kapatıldı.' ),
			'current_password'  => array( 'error', 'Mevcut parolanız hatalı.' ),
			'password_mismatch' => array( 'error', 'Yeni parola ve tekrarı aynı olmalıdır.' ),
			'short_password'    => array( 'error', 'Yeni parola en az 8 karakter olmalıdır.' ),
			'empty_name'        => array( 'error', 'Yetkili kişi adı boş bırakılamaz.' ),
			'invalid_email'     => array( 'error', 'Geçerli bir e-posta adresi girin.' ),
			'email_exists'      => array( 'error', 'Bu e-posta adresi başka bir kullanıcı tarafından kullanılıyor.' ),
			'update_error'      => array( 'error', 'Bilgiler güncellenemedi. Lütfen tekrar deneyin.' ),
		);
		if ( isset( $messages[ $notice ] ) ) {
			$class = 'success' === $messages[ $notice ][0] ? 'onloi-b2b-success' : 'onloi-b2b-login-error';
			echo '<div class="' . esc_attr( $class ) . ' onloi-b2b-profile-notice" role="' . ( 'success' === $messages[ $notice ][0] ? 'status' : 'alert' ) . '">' . esc_html( $messages[ $notice ][1] ) . '</div>';
		}
		$company_icon = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V6.5L12 4v16M12 20h8V9.5l-8-2.3M7.5 9h1M7.5 12h1M7.5 15h1M15 12h1M15 15h1M2.5 20h19"/></svg>';
		$contact_icon = '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4.5V3h6v1.5M8.5 10h7M8.5 14h7M8.5 18h4"/><circle cx="12" cy="7" r=".7"/></svg>';
		$security_icon = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 20 6v5.5c0 4.7-3.3 7.7-8 9.5-4.7-1.8-8-4.8-8-9.5V6l8-3Z"/><path d="m8.5 12 2.2 2.2 4.8-5"/></svg>';
		$lock_icon = '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="10" width="12" height="10" rx="2"/><path d="M9 10V7a3 3 0 0 1 6 0v3M12 14v2"/></svg>';
		$key_icon = '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="8.5" cy="15.5" r="3.5"/><path d="m11 13 8-8M16 7l2 2M14 9l2 2"/></svg>';
		?>
		<div class="onloi-b2b-profile-page">
			<div class="onloi-b2b-profile-grid">
				<section class="onloi-b2b-profile-card onloi-b2b-company-card">
					<header class="onloi-b2b-profile-card-heading"><span class="onloi-b2b-profile-card-icon"><?php echo $company_icon; ?></span><h1><?php esc_html_e( 'Şirket bilgileri', 'onloi-b2b' ); ?></h1><span class="onloi-b2b-profile-lock"><?php echo $lock_icon; ?></span></header>
					<div class="onloi-b2b-profile-rule"></div>
					<dl class="onloi-b2b-company-details">
						<dt><?php esc_html_e( 'Şirket unvanı', 'onloi-b2b' ); ?></dt><dd><?php echo esc_html( $customer->company_name ); ?></dd>
						<dt><?php esc_html_e( 'İş ortaklığı kategorisi', 'onloi-b2b' ); ?></dt><dd><?php echo esc_html( CustomerCategories::label( $customer->category ) ); ?></dd>
						<dt><?php esc_html_e( 'Vergi numarası', 'onloi-b2b' ); ?></dt><dd><?php echo esc_html( $customer->tax_number ?: '—' ); ?></dd>
					</dl>
					<div class="onloi-b2b-profile-info-note"><span aria-hidden="true">i</span><p><?php esc_html_e( 'Şirket bilgileriniz yalnızca yönetici tarafından güncellenebilir.', 'onloi-b2b' ); ?></p></div>
				</section>

				<section class="onloi-b2b-profile-card onloi-b2b-contact-card">
					<header class="onloi-b2b-profile-card-heading"><span class="onloi-b2b-profile-card-icon"><?php echo $contact_icon; ?></span><h2><?php esc_html_e( 'İletişim bilgileri', 'onloi-b2b' ); ?></h2></header>
					<div class="onloi-b2b-profile-rule"></div>
					<form class="onloi-b2b-profile-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="onloi_b2b_update_profile">
						<input type="hidden" name="update_type" value="details">
						<?php wp_nonce_field( 'onloi_b2b_update_profile', 'onloi_b2b_profile_nonce' ); ?>
						<label><?php esc_html_e( 'Yetkili kişi', 'onloi-b2b' ); ?><input required name="display_name" maxlength="190" value="<?php echo esc_attr( $user ? $user->display_name : '' ); ?>"></label>
						<label><?php esc_html_e( 'E-posta adresi', 'onloi-b2b' ); ?><input required type="email" autocomplete="email" name="user_email" maxlength="190" value="<?php echo esc_attr( $user ? $user->user_email : '' ); ?>"></label>
						<label><?php esc_html_e( 'Telefon numarası', 'onloi-b2b' ); ?><input type="tel" autocomplete="tel" name="phone" maxlength="50" placeholder="+90 (___) ___ __ __" value="<?php echo esc_attr( $phone ); ?>"></label>
						<button class="onloi-b2b-profile-save" type="submit"><?php esc_html_e( 'Değişiklikleri kaydet', 'onloi-b2b' ); ?></button>
					</form>
				</section>
			</div>

			<section class="onloi-b2b-profile-card onloi-b2b-security-card">
				<header class="onloi-b2b-security-heading"><span class="onloi-b2b-profile-card-icon"><?php echo $security_icon; ?></span><div><h2><?php esc_html_e( 'Hesap güvenliği', 'onloi-b2b' ); ?></h2><p><?php esc_html_e( 'Şifrenizi güncelleyerek hesabınızı güvende tutun.', 'onloi-b2b' ); ?></p></div></header>
				<div class="onloi-b2b-profile-rule"></div>
				<div class="onloi-b2b-password-row"><div><strong><?php esc_html_e( 'Hesap şifresi', 'onloi-b2b' ); ?></strong><span class="onloi-b2b-password-mask" aria-label="Şifre gizli">••••••••••••</span></div><button type="button" class="onloi-b2b-password-toggle" data-password-toggle aria-expanded="false"><span><?php echo $key_icon; ?></span><?php esc_html_e( 'Şifreyi değiştir', 'onloi-b2b' ); ?></button></div>
				<form class="onloi-b2b-profile-form onloi-b2b-password-form" data-password-form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" hidden>
					<input type="hidden" name="action" value="onloi_b2b_update_profile">
					<input type="hidden" name="update_type" value="password">
					<?php wp_nonce_field( 'onloi_b2b_update_profile', 'onloi_b2b_profile_nonce' ); ?>
					<label><?php esc_html_e( 'Mevcut parola', 'onloi-b2b' ); ?><input required type="password" autocomplete="current-password" name="current_password"></label>
					<label><?php esc_html_e( 'Yeni parola', 'onloi-b2b' ); ?><input required minlength="8" type="password" autocomplete="new-password" name="new_password"></label>
					<label><?php esc_html_e( 'Yeni parola tekrarı', 'onloi-b2b' ); ?><input required minlength="8" type="password" autocomplete="new-password" name="new_password_confirmation"></label>
					<button class="onloi-b2b-profile-save" type="submit"><?php esc_html_e( 'Parolayı güncelle', 'onloi-b2b' ); ?></button>
				</form>
			</section>
		</div>
		<?php
	}
	private function render_profile( object $customer ): void {
		$user   = Access::portal_user();
		$notice = sanitize_key( wp_unslash( $_GET['b2b_profile_notice'] ?? '' ) );
		$phone  = $user ? (string) get_user_meta( $user->ID, 'phone', true ) : '';
		$messages = array(
			'updated'          => array( 'success', 'Profil bilgileriniz güncellendi.' ),
			'password_updated' => array( 'success', 'Parolanız güncellendi. Diğer açık oturumlar kapatıldı.' ),
			'current_password' => array( 'error', 'Mevcut parolanız hatalı.' ),
			'password_mismatch'=> array( 'error', 'Yeni parola ve tekrarı aynı olmalıdır.' ),
			'short_password'   => array( 'error', 'Yeni parola en az 8 karakter olmalıdır.' ),
			'empty_name'       => array( 'error', 'Yetkili kişi adı boş bırakılamaz.' ),
			'invalid_email'    => array( 'error', 'Geçerli bir e-posta adresi girin.' ),
			'email_exists'     => array( 'error', 'Bu e-posta adresi başka bir kullanıcı tarafından kullanılıyor.' ),
			'update_error'     => array( 'error', 'Bilgiler güncellenemedi. Lütfen tekrar deneyin.' ),
		);
		if ( isset( $messages[ $notice ] ) ) {
			$class = 'success' === $messages[ $notice ][0] ? 'onloi-b2b-success' : 'onloi-b2b-login-error';
			echo '<div class="' . esc_attr( $class ) . '" role="' . ( 'success' === $messages[ $notice ][0] ? 'status' : 'alert' ) . '">' . esc_html( $messages[ $notice ][1] ) . '</div>';
		}
		?>
		<h1><?php esc_html_e( 'Profilim', 'onloi-b2b' ); ?></h1>
		<p><?php esc_html_e( 'Firma bilgileriniz yönetici tarafından korunur. Aşağıdaki kişisel ve giriş bilgilerinizi güncelleyebilirsiniz.', 'onloi-b2b' ); ?></p>
		<dl class="onloi-b2b-profile">
			<dt><?php esc_html_e( 'Firma', 'onloi-b2b' ); ?></dt><dd><?php echo esc_html( $customer->company_name ); ?></dd>
			<dt><?php esc_html_e( 'Kategori', 'onloi-b2b' ); ?></dt><dd><?php echo esc_html( CustomerCategories::label( $customer->category ) ); ?></dd>
			<?php if ( ! empty( $customer->tax_number ) ) : ?><dt><?php esc_html_e( 'Vergi numarası', 'onloi-b2b' ); ?></dt><dd><?php echo esc_html( $customer->tax_number ); ?></dd><?php endif; ?>
		</dl>
		<section class="onloi-b2b-content-section">
			<h2><?php esc_html_e( 'İletişim bilgileri', 'onloi-b2b' ); ?></h2>
			<form class="onloi-b2b-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="onloi_b2b_update_profile">
				<input type="hidden" name="update_type" value="details">
				<?php wp_nonce_field( 'onloi_b2b_update_profile', 'onloi_b2b_profile_nonce' ); ?>
				<label><?php esc_html_e( 'Yetkili kişi', 'onloi-b2b' ); ?><input required name="display_name" maxlength="190" value="<?php echo esc_attr( $user ? $user->display_name : '' ); ?>"></label>
				<label><?php esc_html_e( 'E-posta', 'onloi-b2b' ); ?><input required type="email" autocomplete="email" name="user_email" maxlength="190" value="<?php echo esc_attr( $user ? $user->user_email : '' ); ?>"></label>
				<label><?php esc_html_e( 'Telefon', 'onloi-b2b' ); ?><input type="tel" autocomplete="tel" name="phone" maxlength="50" value="<?php echo esc_attr( $phone ); ?>"></label>
				<button class="onloi-b2b-button" type="submit"><?php esc_html_e( 'Bilgileri kaydet', 'onloi-b2b' ); ?></button>
			</form>
		</section>
		<section class="onloi-b2b-content-section">
			<h2><?php esc_html_e( 'Parola değiştir', 'onloi-b2b' ); ?></h2>
			<form class="onloi-b2b-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="onloi_b2b_update_profile">
				<input type="hidden" name="update_type" value="password">
				<?php wp_nonce_field( 'onloi_b2b_update_profile', 'onloi_b2b_profile_nonce' ); ?>
				<label><?php esc_html_e( 'Mevcut parola', 'onloi-b2b' ); ?><input required type="password" autocomplete="current-password" name="current_password"></label>
				<label><?php esc_html_e( 'Yeni parola', 'onloi-b2b' ); ?><input required minlength="8" type="password" autocomplete="new-password" name="new_password"></label>
				<label><?php esc_html_e( 'Yeni parola tekrarı', 'onloi-b2b' ); ?><input required minlength="8" type="password" autocomplete="new-password" name="new_password_confirmation"></label>
				<button class="onloi-b2b-button" type="submit"><?php esc_html_e( 'Parolayı güncelle', 'onloi-b2b' ); ?></button>
			</form>
		</section>
		<?php
	}

	public function update_profile(): void {
		$user = Access::current_user();
		if ( ! $user || ! in_array( 'b2b_partner', (array) $user->roles, true ) || ! isset( $_POST['onloi_b2b_profile_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_profile_nonce'] ) ), 'onloi_b2b_update_profile' ) ) {
			wp_die( esc_html__( 'Geçersiz istek.', 'onloi-b2b' ), 403 );
		}

		$redirect = $this->url( 'profile' );
		$type     = sanitize_key( wp_unslash( $_POST['update_type'] ?? '' ) );
		if ( 'password' === $type ) {
			$current    = (string) ( $_POST['current_password'] ?? '' );
			$new        = (string) ( $_POST['new_password'] ?? '' );
			$confirmation = (string) ( $_POST['new_password_confirmation'] ?? '' );
			$notice     = '';
			if ( ! wp_check_password( $current, $user->user_pass, $user->ID ) ) {
				$notice = 'current_password';
			} elseif ( strlen( $new ) < 8 ) {
				$notice = 'short_password';
			} elseif ( $new !== $confirmation ) {
				$notice = 'password_mismatch';
			} else {
				$updated = wp_update_user( array( 'ID' => $user->ID, 'user_pass' => $new ) );
				if ( is_wp_error( $updated ) ) {
					$notice = 'update_error';
				} else {
					Access::revoke_other_sessions( (int) $user->ID );
					$notice = 'password_updated';
				}
			}
			wp_safe_redirect( add_query_arg( 'b2b_profile_notice', $notice, $redirect ) );
			exit;
		}

		if ( 'details' !== $type ) {
			wp_safe_redirect( add_query_arg( 'b2b_profile_notice', 'update_error', $redirect ) );
			exit;
		}

		$name  = sanitize_text_field( wp_unslash( $_POST['display_name'] ?? '' ) );
		$email = sanitize_email( wp_unslash( $_POST['user_email'] ?? '' ) );
		$phone = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$owner = $email ? get_user_by( 'email', $email ) : false;
		$notice = '';
		if ( '' === $name ) {
			$notice = 'empty_name';
		} elseif ( ! is_email( $email ) ) {
			$notice = 'invalid_email';
		} elseif ( $owner && (int) $owner->ID !== (int) $user->ID ) {
			$notice = 'email_exists';
		} else {
			$updated = wp_update_user( array( 'ID' => $user->ID, 'display_name' => $name, 'first_name' => $name, 'user_email' => $email ) );
			if ( is_wp_error( $updated ) ) {
				$notice = 'update_error';
			} else {
				update_user_meta( $user->ID, 'phone', $phone );
				$notice = 'updated';
			}
		}
		wp_safe_redirect( add_query_arg( 'b2b_profile_notice', $notice, $redirect ) );
		exit;
	}
	private function render_news( object $customer ): void {
		?><h1><?php esc_html_e( 'Bizden Haberler', 'onloi-b2b' ); ?></h1><p><?php esc_html_e( 'Şirket haberleri, duyurular, kampanyalar, eğitimler ve teknik bilgilendirmeler.', 'onloi-b2b' ); ?></p><?php
		$this->content( $customer->category );
	}
	private function render_support( object $customer ): void { $brand = \OnloiB2B\Support\BrandSettings::get(); ?><h1><?php esc_html_e( 'Teknik Destek', 'onloi-b2b' ); ?></h1><p><?php esc_html_e( 'Teknik destek ekibimizle aşağıdaki kanallardan iletişime geçebilirsiniz.', 'onloi-b2b' ); ?></p><dl class="onloi-b2b-profile"><?php if ( $brand['contact_email'] ) : ?><dt><?php esc_html_e( 'E-posta', 'onloi-b2b' ); ?></dt><dd><a href="mailto:<?php echo esc_attr( $brand['contact_email'] ); ?>"><?php echo esc_html( $brand['contact_email'] ); ?></a></dd><?php endif; ?><?php if ( $brand['contact_phone'] ) : ?><dt><?php esc_html_e( 'Telefon', 'onloi-b2b' ); ?></dt><dd><?php echo esc_html( $brand['contact_phone'] ); ?></dd><?php endif; ?></dl><?php }

	public function create_order_from_catalog(): void {
		$user = Access::current_user();
		if ( $user ) {
			wp_set_current_user( (int) $user->ID );
		}
		if ( ! $user || ! in_array( 'b2b_partner', (array) $user->roles, true ) || ! isset( $_POST['onloi_b2b_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_nonce'] ) ), 'onloi_b2b_create_order' ) ) { wp_die( esc_html__( 'Geçersiz istek.', 'onloi-b2b' ), 403 ); }
		$customer = $this->customer(); $ids = array_map( 'absint', (array) ( $_POST['product_ids'] ?? array() ) ); $quantities = (array) ( $_POST['quantities'] ?? array() );
		if ( ! $customer || ! $ids ) { wp_die( esc_html__( 'En az bir ürün seçin.', 'onloi-b2b' ), 422 ); }
		$valid_items = array();
		foreach ( $ids as $id ) { $product = ProductCatalog::find( $id, $customer ); $quantity = absint( $quantities[ $id ] ?? 0 ); if ( $product && $quantity > 0 ) { $valid_items[] = array( 'product' => $product, 'quantity' => $quantity ); } }
		if ( ! $valid_items ) { wp_die( esc_html__( 'Seçtiğiniz ürünler için geçerli adet girin.', 'onloi-b2b' ), 422 ); }
		global $wpdb; $now = current_time( 'mysql', true ); $wpdb->insert( $wpdb->prefix . 'onloi_b2b_orders', array( 'customer_id' => $customer->id, 'status' => 'requested', 'notes' => sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) ), 'submitted_at' => $now, 'updated_at' => $now ) ); $order_id = (int) $wpdb->insert_id;
		foreach ( $valid_items as $item ) { $wpdb->insert( $wpdb->prefix . 'onloi_b2b_order_items', array( 'order_id' => $order_id, 'product_reference' => $item['product']->reference, 'product_name' => $item['product']->name, 'quantity' => $item['quantity'] ) ); }
		Mailer::send_new_order_notice( $order_id, $customer, $valid_items );
		$redirect = $this->url( 'orders' );
		if ( 1 === count( $valid_items ) ) { $redirect = add_query_arg( 'b2b_product', absint( $valid_items[0]['product']->id ), $this->url( 'order-create' ) ); }
		wp_safe_redirect( add_query_arg( 'b2b_notice', 'submitted', $redirect ) ); exit;
	}

	public function create_order(): void { if ( ! is_user_logged_in() || ! in_array( 'b2b_partner', (array) wp_get_current_user()->roles, true ) || ! isset( $_POST['onloi_b2b_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_nonce'] ) ), 'onloi_b2b_create_order' ) ) { wp_die( esc_html__( 'Geçersiz istek.', 'onloi-b2b' ), 403 ); } $customer = $this->customer(); $ids = array_map( 'absint', (array) ( $_POST['product_ids'] ?? array() ) ); $quantities = (array) ( $_POST['quantities'] ?? array() ); if ( ! $customer || ! $ids ) { wp_die( esc_html__( 'En az bir ürün seçin.', 'onloi-b2b' ), 422 ); } $valid_items = array(); foreach ( $ids as $id ) { $product = get_post( $id ); $quantity = absint( $quantities[ $id ] ?? 0 ); if ( $product && 'onloi_b2b_product' === $product->post_type && 'publish' === $product->post_status && $quantity > 0 ) { $valid_items[] = array( 'product' => $product, 'quantity' => $quantity ); } } if ( ! $valid_items ) { wp_die( esc_html__( 'Seçtiğiniz ürünler için geçerli adet girin.', 'onloi-b2b' ), 422 ); } global $wpdb; $now = current_time( 'mysql', true ); $wpdb->insert( $wpdb->prefix . 'onloi_b2b_orders', array( 'customer_id' => $customer->id, 'status' => 'requested', 'notes' => sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) ), 'submitted_at' => $now, 'updated_at' => $now ) ); $order_id = (int) $wpdb->insert_id; foreach ( $valid_items as $item ) { $wpdb->insert( $wpdb->prefix . 'onloi_b2b_order_items', array( 'order_id' => $order_id, 'product_reference' => (string) $item['product']->ID, 'product_name' => $item['product']->post_title, 'quantity' => $item['quantity'] ) ); } wp_safe_redirect( $this->url( 'orders' ) ); exit; }

	private function customer(): ?object { global $wpdb; return $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d AND status = 'active'", Access::current_user_id() ) ); }
	private function financial_table( array $rows, string $date_key, string $reference_key ): void { ?><table class="onloi-b2b-table"><thead><tr><th><?php esc_html_e( 'Referans', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Tarih', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Tutar', 'onloi-b2b' ); ?></th></tr></thead><tbody><?php foreach ( $rows as $row ) : ?><tr><td><?php echo esc_html( $row->$reference_key ?: '—' ); ?></td><td><?php echo esc_html( $row->$date_key ); ?></td><td><?php echo esc_html( number_format_i18n( (float) $row->total, 2 ) . ' ' . $row->currency ); ?></td></tr><?php endforeach; ?><?php if ( ! $rows ) : ?><tr><td colspan="3"><?php esc_html_e( 'Gösterilecek kayıt yok.', 'onloi-b2b' ); ?></td></tr><?php endif; ?></tbody></table><?php }
	private function document_placeholder( string $title, string $description ): void { echo '<h1>' . esc_html( $title ) . '</h1><p>' . esc_html( $description ) . '</p>'; }
	private function content( string $category ): void { foreach ( array( 'sales_suggestion' => __( 'Bu Ayın Odağı', 'onloi-b2b' ), 'new_product' => __( 'Yeni Ürünler', 'onloi-b2b' ), 'announcement' => __( 'Duyurular ve Yenilikler', 'onloi-b2b' ), 'campaign' => __( 'Yaklaşan Kampanyalar', 'onloi-b2b' ) ) as $type => $heading ) { $items = PortalContent::for_customer( $category, $type ); if ( ! $items ) { continue; } echo '<section class="onloi-b2b-content-section"><h2>' . esc_html( $heading ) . '</h2><div class="onloi-b2b-content-grid">'; foreach ( $items as $item ) { echo '<article><h3>' . esc_html( $item->title ) . '</h3><div>' . wp_kses_post( wpautop( $item->body ) ) . '</div></article>'; } echo '</div></section>'; } }
}
