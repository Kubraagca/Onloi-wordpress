<?php
namespace OnloiB2B\Frontend;

use OnloiB2B\Frontend\Access;
use OnloiB2B\Support\CustomerCommercialData;
use OnloiB2B\Support\PortalContent;
use OnloiB2B\Support\ProductCatalog;

defined( 'ABSPATH' ) || exit;

/**
 * Customer dashboard used by both the shortcode portal and the Elementor view.
 *
 * All numeric values and product records are read from the active customer's
 * records. Elementor settings only control presentation and copy.
 */
final class HomeDashboard {
	public static function render_for_customer( object $customer, array $settings = array() ): string {
		$data          = CustomerCommercialData::overview( (int) $customer->id );
		$stats         = self::stats( (int) $customer->id );
		$user           = Access::portal_user();
		$display_name   = $user ? (string) $user->display_name : '';
		$heading        = self::text( $settings, 'home_heading', __( 'Hoş geldiniz!', 'onloi-b2b' ) );
		$heading        = $display_name && false !== strpos( $heading, '{name}' ) ? str_replace( '{name}', $display_name, $heading ) : $heading;
		$subheading     = self::text( $settings, 'home_subheading', __( 'Onloi iş ortaklığı portalınızdaki güncel gelişmeleri takip edin.', 'onloi-b2b' ) );
		$eyebrow        = self::text( $settings, 'home_eyebrow', __( 'BAYİ PORTALI', 'onloi-b2b' ) );
		$product_limit  = max( 1, min( 12, absint( $settings['home_product_limit'] ?? 4 ) ) );
		$products       = self::products( $customer, $settings, $product_limit );
		$announcements  = 'no' !== ( $settings['home_show_news'] ?? 'yes' ) ? PortalContent::for_customer( (string) $customer->category, 'announcement', max( 1, min( 4, absint( $settings['home_news_limit'] ?? 2 ) ) ) ) : array();
		$campaigns      = PortalContent::for_customer( (string) $customer->category, 'campaign', 1 );
		$campaign       = $campaigns[0] ?? null;
		$campaign_title = trim( (string) ( $settings['home_campaign_title'] ?? '' ) ) ?: ( $campaign ? (string) $campaign->title : '' );
		$campaign_body  = trim( (string) ( $settings['home_campaign_text'] ?? '' ) ) ?: ( $campaign ? wp_trim_words( wp_strip_all_tags( (string) $campaign->body ), 28 ) : '' );
		$campaign_image_id = absint( $settings['home_campaign_background_image']['id'] ?? 0 );
		$campaign_image    = $campaign_image_id ? wp_get_attachment_image_url( $campaign_image_id, 'full' ) : '';
		$campaign_image_ratio = 0;
		if ( $campaign_image_id ) {
			$campaign_image_data = wp_get_attachment_image_src( $campaign_image_id, 'full' );
			if ( is_array( $campaign_image_data ) && ! empty( $campaign_image_data[1] ) && ! empty( $campaign_image_data[2] ) ) {
				$campaign_image_ratio = (float) $campaign_image_data[1] / (float) $campaign_image_data[2];
			}
		}
		if ( ! $campaign_image && ! empty( $settings['home_campaign_background_image']['url'] ) ) {
			$campaign_image = esc_url_raw( (string) $settings['home_campaign_background_image']['url'] );
		}
		$campaign_style = '';
		if ( $campaign_image_ratio > 0 ) {
			$campaign_style .= 'aspect-ratio:' . esc_attr( (string) $campaign_image_ratio ) . ';';
		}
		$show_campaign  = 'no' !== ( $settings['home_show_campaign'] ?? 'yes' ) && ( $campaign_title || $campaign_body );
		$request_url    = self::url( 'order-create' );
		$products_url   = $request_url;
		$orders_url     = self::url( 'orders' );
		$purchases_url  = self::url( 'purchases' );
		$currency       = __( 'TRY', 'onloi-b2b' );
		$style          = self::style( $settings );

		ob_start();
		?>
		<section class="onloi-b2b-home-dashboard"<?php echo $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>>
			<header class="onloi-b2b-home-hero">
				<div>
					<?php if ( $eyebrow ) : ?><p class="onloi-b2b-home-eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
					<h1><?php echo esc_html( $heading ); ?></h1>
					<p class="onloi-b2b-home-subheading"><?php echo esc_html( $subheading ); ?></p>
				</div>
			</header>

			<div class="onloi-b2b-home-stats" aria-label="<?php esc_attr_e( 'Bayi özeti', 'onloi-b2b' ); ?>">
				<?php self::stat_card( self::text( $settings, 'home_discount_label', __( 'Bayi İndirim Oranınız', 'onloi-b2b' ) ), null === $data['discount_rate'] ? '0' : number_format_i18n( (float) $data['discount_rate'], 2 ) . '%', __( 'Tanımlı indirim', 'onloi-b2b' ), 'discount' ); ?>
				<?php self::stat_card( self::text( $settings, 'home_bonus_label', __( 'Kullanılabilir Bonus', 'onloi-b2b' ) ), number_format_i18n( (float) $data['bonus_balance'], 2 ) . ' ' . $currency, __( 'Bonus detayları', 'onloi-b2b' ), 'bonus', self::url( 'bonuses' ) ); ?>
				<?php self::stat_card( self::text( $settings, 'home_orders_label', __( 'Aktif Talepler', 'onloi-b2b' ) ), number_format_i18n( (int) $stats['active_orders'] ), __( 'Taleplerimi görüntüle', 'onloi-b2b' ), 'orders', $orders_url ); ?>
				<?php self::stat_card( self::text( $settings, 'home_purchases_label', __( 'Bu Ayki Faturalarınız', 'onloi-b2b' ) ), $stats['monthly_purchases'] ? number_format_i18n( (float) $stats['monthly_purchases'], 2 ) . ' ' . $currency : '0', __( 'Fatura geçmişi', 'onloi-b2b' ), 'purchases', $purchases_url ); ?>
			</div>

			<?php if ( $show_campaign ) : ?>
				<section class="onloi-b2b-home-campaign<?php echo $campaign_image ? ' has-background-image' : ''; ?>"<?php echo $campaign_style ? ' style="' . esc_attr( $campaign_style ) . '"' : ''; ?>>
					<?php if ( $campaign_image ) : ?><img class="onloi-b2b-home-campaign-image" src="<?php echo esc_url( $campaign_image ); ?>" alt="" aria-hidden="true" loading="eager" decoding="async"><?php endif; ?>
					<div>
						<?php if ( $campaign && ! empty( $campaign->published_at ) ) : ?><p class="onloi-b2b-home-eyebrow"><?php esc_html_e( 'GÜNCEL DUYURU', 'onloi-b2b' ); ?></p><?php endif; ?>
						<?php if ( $campaign_title ) : ?><h2><?php echo esc_html( $campaign_title ); ?></h2><?php endif; ?>
						<?php if ( $campaign_body ) : ?><p><?php echo esc_html( $campaign_body ); ?></p><?php endif; ?>
						<?php if ( ! empty( $settings['home_campaign_button'] ) && $request_url ) : ?><a class="onloi-b2b-home-campaign-button" href="<?php echo esc_url( $request_url ); ?>"><?php echo esc_html( $settings['home_campaign_button'] ); ?></a><?php endif; ?>
					</div>
				</section>
			<?php endif; ?>

			<section class="onloi-b2b-home-products">
				<div class="onloi-b2b-home-section-heading">
					<div>
						<h2><?php echo esc_html( self::text( $settings, 'home_products_heading', __( 'Yeni Ürünlerimiz', 'onloi-b2b' ) ) ); ?></h2>
						<p class="onloi-b2b-home-products-subheading"><?php esc_html_e( 'Portföyünüze ekleyebileceğiniz en yeni çözümler.', 'onloi-b2b' ); ?></p>
					</div>
					<a href="<?php echo esc_url( $products_url ); ?>"><?php echo esc_html( self::text( $settings, 'home_products_link', __( 'Tüm ürünler', 'onloi-b2b' ) ) ); ?> <span aria-hidden="true">→</span></a>
				</div>
				<?php if ( $products ) : ?>
					<div class="onloi-b2b-home-product-grid">
						<?php foreach ( $products as $product ) : self::product_card( $product, $request_url, $settings ); endforeach; ?>
					</div>
				<?php else : ?>
					<div class="onloi-b2b-home-empty"><?php esc_html_e( 'Müşteri hesabınıza atanmış yeni ürün bulunmuyor.', 'onloi-b2b' ); ?></div>
				<?php endif; ?>
			</section>

			<div class="onloi-b2b-home-bottom-grid">
				<?php if ( $announcements ) : ?>
					<section class="onloi-b2b-home-panel">
						<div class="onloi-b2b-home-section-heading"><h2><?php echo esc_html( self::text( $settings, 'home_news_heading', __( 'Bizden Haberler', 'onloi-b2b' ) ) ); ?></h2><a href="<?php echo esc_url( self::url( 'news' ) ); ?>">→</a></div>
						<div class="onloi-b2b-home-news-list">
							<?php foreach ( $announcements as $item ) : ?><article><span aria-hidden="true"></span><div><h3><?php echo esc_html( $item->title ); ?></h3><p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( (string) $item->body ), 18 ) ); ?></p></div></article><?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</div>
		</section>
		<?php
		return (string) ob_get_clean();
	}

	private static function stat_card( string $label, string $value, string $link_label, string $class, string $url = '' ): void {
		?>
		<article class="onloi-b2b-home-stat onloi-b2b-home-stat-<?php echo esc_attr( $class ); ?>">
			<h2><?php echo esc_html( $label ); ?></h2>
			<strong><?php echo esc_html( $value ); ?></strong>
			<?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $link_label ); ?> <span aria-hidden="true">↗</span></a><?php else : ?><span><?php echo esc_html( $link_label ); ?></span><?php endif; ?>
		</article>
		<?php
	}

	private static function product_card( object $product, string $request_url, array $settings = array() ): void {
		$request_product_url = add_query_arg( 'b2b_product', absint( $product->id ), $request_url );
		$url                 = 'product' === ( $settings['home_product_link_target'] ?? 'request' ) && ! empty( $product->permalink ) ? (string) $product->permalink : $request_product_url;
		?>
		<article class="onloi-b2b-home-product">
			<a class="onloi-b2b-home-product-image" href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $product->name ); ?>">
				<span class="onloi-b2b-home-product-badge">YENİ</span>
				<?php if ( ! empty( $product->image_url ) ) : ?><img src="<?php echo esc_url( $product->image_url ); ?>" alt="<?php echo esc_attr( $product->name ); ?>" loading="lazy"><?php else : ?><span aria-hidden="true">□</span><?php endif; ?>
			</a>
			<div class="onloi-b2b-home-product-body">
				<p><?php echo esc_html( (string) $product->reference ); ?></p>
				<h3><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $product->name ); ?></a></h3>
				<a class="onloi-b2b-home-product-link" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Ürünü incele', 'onloi-b2b' ); ?> <span aria-hidden="true">→</span></a>
			</div>
		</article>
		<?php
	}

	private static function products( object $customer, array $settings, int $limit ): array {
		$raw_selected = $settings['home_product_ids'] ?? array();
		$raw_selected = is_array( $raw_selected ) ? $raw_selected : preg_split( '/[\s,]+/', (string) $raw_selected );
		$selected     = array_filter( array_map( 'absint', $raw_selected ) );
		$pricing_filter = 'defined' === ( $settings['home_product_pricing_filter'] ?? 'all' ) ? 'defined' : 'all';
		if ( 'manual' === ( $settings['home_product_source'] ?? 'latest' ) && $selected ) {
			return array_slice( ProductCatalog::selected( $selected, $customer, $pricing_filter ), 0, $limit );
		}
		return ProductCatalog::latest_products(
			$customer,
			$limit,
			array(
				'filter'   => (string) ( $settings['home_product_filter'] ?? 'all' ),
				'pricing_filter' => $pricing_filter,
				'category' => (string) ( $settings['home_product_category'] ?? '' ),
				'orderby'  => (string) ( $settings['home_product_orderby'] ?? 'date' ),
				'order'    => (string) ( $settings['home_product_order'] ?? 'DESC' ),
			)
		);
	}

	private static function stats( int $customer_id ): array {
		global $wpdb;
		$orders_table    = $wpdb->prefix . 'onloi_b2b_orders';
		$purchases_table = $wpdb->prefix . 'onloi_b2b_invoices';
		$active_orders   = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$orders_table} WHERE customer_id = %d AND status NOT IN ('completed','cancelled','rejected')", $customer_id ) );
		$month_start     = gmdate( 'Y-m-01 00:00:00', current_time( 'timestamp', true ) );
		$next_month      = gmdate( 'Y-m-01 00:00:00', strtotime( '+1 month', strtotime( $month_start ) ) );
		$monthly         = (float) $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(total),0) FROM {$purchases_table} WHERE customer_id = %d AND issued_at >= %s AND issued_at < %s", $customer_id, substr( $month_start, 0, 10 ), substr( $next_month, 0, 10 ) ) );
		return array( 'active_orders' => $active_orders, 'monthly_purchases' => $monthly );
	}

	private static function text( array $settings, string $key, string $fallback ): string {
		$value = isset( $settings[ $key ] ) ? trim( (string) $settings[ $key ] ) : '';
		return '' !== $value ? $value : $fallback;
	}

	private static function style( array $settings ): string {
		$map = array(
			'home_primary_color' => '--home-purple',
			'home_accent_color'  => '--home-green',
			'home_card_color'    => '--home-card',
			'home_background'    => '--home-bg',
		);
		$styles = array();
		foreach ( $map as $key => $variable ) {
			$color = sanitize_hex_color( (string) ( $settings[ $key ] ?? '' ) );
			if ( $color ) { $styles[] = $variable . ':' . $color; }
		}
		return implode( ';', $styles );
	}

	private static function url( string $view ): string {
		$pages = array( 'home' => 'portal_home', 'order-create' => 'portal_request', 'orders' => 'portal_requests', 'purchases' => 'portal_purchases', 'bonuses' => 'portal_bonuses', 'news' => 'portal_news' );
		$page_id = absint( get_option( 'onloi_b2b_page_' . ( $pages[ $view ] ?? '' ) ) );
		return $page_id ? (string) get_permalink( $page_id ) : add_query_arg( 'b2b_view', $view, get_permalink( absint( get_option( 'onloi_b2b_page_portal' ) ) ) );
	}
}
