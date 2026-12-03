<?php
namespace OnloiB2B\Frontend;

use OnloiB2B\Support\BrandSettings;
use OnloiB2B\Support\CustomerCategories;
use OnloiB2B\Admin\Templates;

defined( 'ABSPATH' ) || exit;

final class Portal {
	private bool $rendering_b2b_template = false;
	private bool $active_customer_loaded = false;
	private ?object $active_customer_cache = null;
	public function register(): void {
		( new PartnerViews() )->register();
		add_shortcode( 'onloi_b2b_portal', array( $this, 'render_portal' ) );
		add_shortcode( 'onloi_b2b_portal_page', array( $this, 'render_portal_page' ) );
		add_shortcode( 'onloi_b2b_portal_brand', array( $this, 'render_portal_brand' ) );
		add_shortcode( 'onloi_b2b_portal_navigation', array( $this, 'render_portal_navigation' ) );
		add_shortcode( 'onloi_b2b_portal_view', array( $this, 'render_portal_view' ) );
		add_shortcode( 'onloi_b2b_portal_home_dynamic', array( $this, 'render_portal_home_dynamic' ) );
		add_shortcode( 'onloi_b2b_user_name', array( $this, 'render_user_name' ) );
		add_shortcode( 'onloi_b2b_company_name', array( $this, 'render_company_name' ) );
		add_shortcode( 'onloi_b2b_category', array( $this, 'render_category' ) );
		add_shortcode( 'onloi_b2b_discount', array( $this, 'render_discount' ) );
		add_shortcode( 'onloi_b2b_bonus_balance', array( $this, 'render_bonus_balance' ) );
		add_shortcode( 'onloi_b2b_portal_url', array( $this, 'render_portal_url' ) );
		add_shortcode( 'onloi_b2b_application', array( $this, 'render_application' ) );
		add_shortcode( 'onloi_b2b_login_link', array( $this, 'render_login_link' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ) );
		add_action( 'send_headers', array( $this, 'disable_login_page_cache' ) );
		add_action( 'wp_head', array( $this, 'restore_login_corporate_shell' ), 9999 );
		add_filter( 'body_class', array( $this, 'add_b2b_body_class' ) );
		add_filter( 'template_include', array( $this, 'use_portal_template' ), 99 );
		add_action( 'template_redirect', array( $this, 'redirect_legacy_request_page' ) );
		add_action( 'admin_post_nopriv_onloi_b2b_apply', array( $this, 'submit_application' ) );
		add_action( 'admin_post_onloi_b2b_apply', array( $this, 'submit_application' ) );
	}

	public function add_b2b_body_class( array $classes ): array {
		if ( $this->is_b2b_page() ) {
			if ( $this->is_login_page() ) {
				// The old portal stylesheet hides this page by its numeric body class.
				// Remove only that class so the corporate header/footer can render.
				$login_page_class = 'page-id-' . absint( get_option( 'onloi_b2b_page_login' ) );
				$classes = array_values( array_diff( $classes, array( $login_page_class ) ) );
				$classes[] = 'onloi-b2b-login';
				return array_values( array_unique( $classes ) );
			}
			$classes[] = 'onloi-b2b-page';
		}
		return array_values( array_unique( $classes ) );
	}

	public function disable_login_page_cache(): void {
		if ( $this->is_login_page() ) {
			nocache_headers();
			header( 'Cache-Control: no-store, no-cache, must-revalidate, max-age=0', true );
		}
	}

	/** The legacy login page has a page-level hide rule; override it last. */
	public function restore_login_corporate_shell(): void {
		if ( ! $this->is_login_page() ) {
			return;
		}
		?>
		<style id="onloi-b2b-login-corporate-shell">
			body.onloi-b2b-login > .ekit-template-content-markup.ekit-template-content-header,
			body.onloi-b2b-login > .ekit-template-content-markup.ekit-template-content-footer,
			body.onloi-b2b-login > .elementor-location-header,
			body.onloi-b2b-login > .elementor-location-footer {
				display: block !important;
				visibility: visible !important;
				opacity: 1 !important;
				height: auto !important;
				min-height: 0 !important;
				overflow: visible !important;
			}
			body.onloi-b2b-login > .ekit-template-content-markup.ekit-template-content-header,
			body.onloi-b2b-login > .ekit-template-content-markup.ekit-template-content-footer {
				width: 100vw !important;
				max-width: 100vw !important;
				margin-left: calc(50% - 50vw) !important;
				margin-right: calc(50% - 50vw) !important;
			}
			body.onloi-b2b-login .elementor.elementor-4415,
			body.onloi-b2b-login .elementor.elementor-4415 > .elementor-element-25cccc23,
			body.onloi-b2b-login .elementor.elementor-4415 .elementor-widget-shortcode,
			body.onloi-b2b-login .elementor.elementor-4415 .elementor-widget-container,
			body.onloi-b2b-login .elementor.elementor-4415 .elementor-shortcode {
				width: 100% !important;
				max-width: none !important;
				min-width: 0 !important;
				flex-basis: 100% !important;
				flex-grow: 1 !important;
				align-self: stretch !important;
				margin: 0 !important;
				padding: 0 !important;
			}
			body.onloi-b2b-login .onloi-b2b-wrapper {
				width: 100% !important;
				max-width: none !important;
				min-width: 100% !important;
			}
			body.onloi-b2b-login > .elementor.elementor-4415 {
				width: 100vw !important;
				max-width: 100vw !important;
				margin-left: calc(50% - 50vw) !important;
				margin-right: calc(50% - 50vw) !important;
			}
			body.onloi-b2b-login > .ekit-template-content-markup > .elementor.elementor-197,
			body.onloi-b2b-login > .ekit-template-content-markup > .elementor.elementor-203 {
				width: 100vw !important;
				max-width: 100vw !important;
				margin-left: calc(50% - 50vw) !important;
				margin-right: calc(50% - 50vw) !important;
			}
		</style>
		<?php
	}

	/** Keep old bookmarks working after the product page slug was renamed. */
	public function redirect_legacy_request_page(): void {
		if ( is_admin() || wp_doing_ajax() ) {
			return;
		}
		$current_path = (string) parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
		$legacy_path  = (string) parse_url( home_url( '/b2b-talep-olustur/' ), PHP_URL_PATH );
		if ( untrailingslashit( $current_path ) !== untrailingslashit( $legacy_path ) ) {
			return;
		}
		$new_page_id = absint( get_option( 'onloi_b2b_page_portal_request' ) );
		wp_safe_redirect( $new_page_id ? get_permalink( $new_page_id ) : home_url( '/urunler/' ), 301 );
		exit;
	}

	/**
	 * Render portal pages without the corporate page template. The latter keeps
	 * a header-height spacer even after the header is visually hidden.
	 */
	public function use_portal_template( string $template ): string {
		if ( is_admin() || wp_doing_ajax() || isset( $_GET['elementor-preview'] ) || ! $this->is_b2b_page() || $this->is_login_page() ) {
			return $template;
		}
		$portal_template = ONLOI_B2B_DIR . 'templates/portal-page.php';
		return is_readable( $portal_template ) ? $portal_template : $template;
	}

	public function register_assets(): void {
		$portal_css_version = filemtime( ONLOI_B2B_DIR . 'assets/css/portal.css' ) ?: ONLOI_B2B_VERSION;
		$portal_js_version  = filemtime( ONLOI_B2B_DIR . 'assets/js/portal.js' ) ?: ONLOI_B2B_VERSION;
		wp_register_style( 'onloi-b2b-portal', ONLOI_B2B_URL . 'assets/css/portal.css', array(), $portal_css_version );
		wp_register_script( 'onloi-b2b-portal', ONLOI_B2B_URL . 'assets/js/portal.js', array(), $portal_js_version, true );
		if ( ! $this->is_b2b_page() ) {
			return;
		}

		// Elementor renders the portal shortcode after wp_head. Enqueue the
		// stylesheet here so it is printed in the document head instead of
		// arriving too late to style the dashboard reliably.
		wp_enqueue_style( 'onloi-b2b-portal' );
		wp_add_inline_style( 'onloi-b2b-portal', 'body:has(.onloi-b2b-portal) .onloi-b2b-portal,body.onloi-b2b-page .onloi-b2b-portal{margin-top:0!important;padding-top:0!important}body.onloi-b2b-page .onloi-b2b-main,body:has(.onloi-b2b-portal) .onloi-b2b-main,body.onloi-b2b-page .onloi-b2b-app>.onloi-b2b-main,body:has(.onloi-b2b-portal) .onloi-b2b-app>.onloi-b2b-main,.onloi-b2b-elementor-layout .onloi-b2b-main,.elementor [data-id^="b2bmain"]{padding-top:10px!important}' );
		wp_enqueue_script( 'onloi-b2b-portal' );
	}

	public function render_login_link( array $attributes = array() ): string {
		$attributes = shortcode_atts( array( 'label' => __( 'B2B Girişi', 'onloi-b2b' ) ), $attributes, 'onloi_b2b_login_link' );
		$url = Access::is_logged_in() ? $this->portal_url() : $this->login_url();
		return sprintf( '<a class="onloi-b2b-login-link" href="%s">%s</a>', esc_url( $url ), esc_html( $attributes['label'] ) );
	}

	public function render_portal(): string {
		$this->enqueue_assets();
		$brand = BrandSettings::get();
		$partner = Access::portal_user();
		if ( ! $partner ) {
			return $this->shell( $brand, '<h1>' . esc_html__( 'Partner hesabınıza giriş yapın', 'onloi-b2b' ) . '</h1><p>' . esc_html__( 'Başvurunuz onaylandıktan sonra şirketinize özel içeriklere erişebilirsiniz.', 'onloi-b2b' ) . '</p><a class="onloi-b2b-button" href="' . esc_url( $this->login_url() ) . '">' . esc_html__( 'Giriş yap', 'onloi-b2b' ) . '</a>' );
		}
		$customer = $partner ? $this->customer_for_user( (int) $partner->ID ) : null;
		if ( ! $partner || ! $customer || 'active' !== $customer->status || ! in_array( 'b2b_partner', (array) $partner->roles, true ) ) {
			return $this->shell( $brand, '<h1>' . esc_html__( 'Erişim henüz etkin değil', 'onloi-b2b' ) . '</h1><p>' . esc_html__( 'B2B erişiminiz yönetici onayı bekliyor. Destek ekibinizle iletişime geçebilirsiniz.', 'onloi-b2b' ) . '</p>' );
		}
		$template_id = absint( $brand['elementor_portal_template_id'] ?? 0 );
		if ( $template_id && 'elementor_library' === get_post_type( $template_id ) ) {
			$content = $this->render_elementor_template( $template_id );
			if ( '' !== trim( $content ) ) {
				return '<section class="onloi-b2b-portal onloi-b2b-elementor-layout">' . $content . '</section>';
			}
		}
		return ( new PartnerViews() )->render( $customer, $brand );
	}

	public function render_portal_page( array $attributes = array() ): string {
		$this->enqueue_assets();
		$customer = $this->active_customer();
		if ( ! $customer ) { return $this->render_portal(); }
		$views = new PartnerViews();
		$attributes = shortcode_atts( array( 'view' => 'home' ), $attributes, 'onloi_b2b_portal_page' );
		$view = $views->view_name( $attributes['view'] );
		$page_id = get_queried_object_id();
		if ( ! $this->rendering_b2b_template && $page_id && $this->is_elementor_built( $page_id ) ) {
			$this->rendering_b2b_template = true;
			try { $content = $this->render_elementor_template( $page_id ); } finally { $this->rendering_b2b_template = false; }
			if ( '' !== trim( $content ) ) { return '<section class="onloi-b2b-portal onloi-b2b-elementor-layout">' . $content . '</section>'; }
		}
		$template_id = ! $this->rendering_b2b_template ? Templates::selected_for_page( get_queried_object_id() ) : 0;
		if ( $template_id ) {
			$this->rendering_b2b_template = true;
			try { $content = $this->render_elementor_template( $template_id ); } finally { $this->rendering_b2b_template = false; }
			if ( '' !== trim( $content ) ) { return '<section class="onloi-b2b-portal onloi-b2b-elementor-layout">' . $content . '</section>'; }
		}
		return '<section class="onloi-b2b-portal"><div class="onloi-b2b-app"><aside class="onloi-b2b-sidebar"><div class="onloi-b2b-brand"><strong>' . esc_html( BrandSettings::get()['brand_name'] ) . '</strong><span>B2B PARTNER PORTAL</span></div>' . $views->render_navigation( $view, BrandSettings::get() ) . '</aside>' . $views->render_view( $customer, $view ) . '</div></section>';
	}

	public function render_portal_brand(): string {
		if ( ! $this->active_customer() ) { return ''; }
		$brand = BrandSettings::get();
		$portal_home_url = $this->portal_url();
		$logo = $brand['logo_url'] ? '<a class="onloi-b2b-logo-link" href="' . esc_url( $portal_home_url ) . '" aria-label="' . esc_attr__( 'B2B Ana Sayfa', 'onloi-b2b' ) . '"><img class="onloi-b2b-logo" src="' . esc_url( $brand['logo_url'] ) . '" alt="' . esc_attr( $brand['brand_name'] ) . '"></a>' : '';
		return '<div class="onloi-b2b-brand">' . $logo . '<strong>' . esc_html( $brand['brand_name'] ) . '</strong><span>B2B PARTNER PORTAL</span></div>';
	}

	public function render_portal_navigation( array $attributes = array() ): string {
		$customer = $this->active_customer();
		if ( ! $customer ) { return ''; }
		$views = new PartnerViews();
		$attributes = shortcode_atts( array( 'view' => '' ), $attributes, 'onloi_b2b_portal_navigation' );
		return $views->render_navigation( $attributes['view'] ? $views->view_name( $attributes['view'] ) : $this->page_view( $views ), BrandSettings::get() );
	}

	public function render_portal_view( array $attributes = array() ): string {
		$customer = $this->active_customer();
		if ( ! $customer ) { return ''; }
		$views = new PartnerViews();
		$attributes = shortcode_atts( array( 'view' => '', 'inner' => '' ), $attributes, 'onloi_b2b_portal_view' );
		$view = $attributes['view'] ? $views->view_name( $attributes['view'] ) : $this->page_view( $views );
		return 'yes' === $attributes['inner'] ? $views->render_view_inner( $customer, $view ) : $views->render_view( $customer, $view );
	}

	public function render_portal_home_dynamic(): string {
		$customer = $this->active_customer();
		return $customer ? ( new PartnerViews() )->render_home_dynamic( $customer ) : '';
	}

	public function render_user_name(): string { $user = Access::portal_user(); return $user ? esc_html( $user->display_name ) : ''; }
	public function render_company_name(): string { $customer = $this->active_customer(); return $customer ? esc_html( $customer->company_name ) : ''; }
	public function render_category(): string { $customer = $this->active_customer(); return $customer ? esc_html( CustomerCategories::label( $customer->category ) ) : ''; }
	public function render_discount(): string { $customer = $this->active_customer(); if ( ! $customer ) { return ''; } $data = \OnloiB2B\Support\CustomerCommercialData::overview( (int) $customer->id ); return null === $data['discount_rate'] ? '—' : esc_html( number_format_i18n( $data['discount_rate'], 2 ) . '%' ); }
	public function render_bonus_balance(): string { $customer = $this->active_customer(); if ( ! $customer ) { return ''; } $data = \OnloiB2B\Support\CustomerCommercialData::overview( (int) $customer->id ); return esc_html( number_format_i18n( $data['bonus_balance'], 2 ) . ' TRY' ); }
	public function render_portal_url( array $attributes = array() ): string { $attributes = shortcode_atts( array( 'view' => 'home' ), $attributes, 'onloi_b2b_portal_url' ); $pages = array( 'home' => 'portal_home', 'order-create' => 'portal_request', 'orders' => 'portal_requests', 'purchases' => 'portal_purchases', 'price-lists' => 'portal_price_lists', 'bonuses' => 'portal_bonuses', 'news' => 'portal_news', 'support' => 'portal_support', 'profile' => 'portal_profile' ); $key = $pages[ sanitize_key( $attributes['view'] ) ] ?? 'portal_home'; return esc_url( get_permalink( absint( get_option( 'onloi_b2b_page_' . $key ) ) ) ); }

	public function render_application(): string {
		$this->enqueue_assets();
		$brand = BrandSettings::get();
		if ( 'received' === ( $_GET['onloi_b2b_application'] ?? '' ) ) {
			return $this->shell( $brand, '<h1>' . esc_html__( 'Başvurunuz alındı', 'onloi-b2b' ) . '</h1><p>' . esc_html__( 'Başvurunuz incelendikten sonra sizinle iletişime geçeceğiz.', 'onloi-b2b' ) . '</p>' );
		}
		ob_start(); ?>
		<h1><?php esc_html_e( 'Partner olmak için başvurun', 'onloi-b2b' ); ?></h1><form class="onloi-b2b-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'onloi_b2b_apply', 'onloi_b2b_nonce' ); ?><input type="hidden" name="action" value="onloi_b2b_apply">
		<label><?php esc_html_e( 'Firma adı', 'onloi-b2b' ); ?><input required name="company_name" maxlength="190"></label><label><?php esc_html_e( 'Yetkili kişi', 'onloi-b2b' ); ?><input required name="contact_name" maxlength="190"></label><label><?php esc_html_e( 'E-posta', 'onloi-b2b' ); ?><input required type="email" name="email" maxlength="190"></label><label><?php esc_html_e( 'Telefon', 'onloi-b2b' ); ?><input required name="phone" maxlength="50"></label><label><?php esc_html_e( 'Müşteri kategorisi', 'onloi-b2b' ); ?><select name="category"><?php foreach ( CustomerCategories::all() as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></label><label><?php esc_html_e( 'Vergi numarası', 'onloi-b2b' ); ?><input name="tax_number" maxlength="64"></label><button class="onloi-b2b-button" type="submit"><?php esc_html_e( 'Başvuruyu gönder', 'onloi-b2b' ); ?></button></form>
		<?php return $this->shell( $brand, (string) ob_get_clean() );
	}

	public function submit_application(): void {
		if ( ! isset( $_POST['onloi_b2b_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_nonce'] ) ), 'onloi_b2b_apply' ) ) { wp_die( esc_html__( 'Geçersiz istek.', 'onloi-b2b' ), 403 ); }
		$data = array( 'company_name' => sanitize_text_field( wp_unslash( $_POST['company_name'] ?? '' ) ), 'contact_name' => sanitize_text_field( wp_unslash( $_POST['contact_name'] ?? '' ) ), 'email' => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ), 'phone' => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ), 'category' => sanitize_key( wp_unslash( $_POST['category'] ?? '' ) ), 'tax_number' => sanitize_text_field( wp_unslash( $_POST['tax_number'] ?? '' ) ) );
		if ( ! $data['company_name'] || ! $data['contact_name'] || ! is_email( $data['email'] ) || ! $data['phone'] || ! CustomerCategories::valid( $data['category'] ) ) { wp_die( esc_html__( 'Lütfen zorunlu alanları geçerli biçimde doldurun.', 'onloi-b2b' ), 422 ); }
		global $wpdb; $wpdb->insert( $wpdb->prefix . 'onloi_b2b_applications', $data + array( 'status' => 'pending', 'created_at' => current_time( 'mysql', true ) ) );
		wp_safe_redirect( add_query_arg( 'onloi_b2b_application', 'received', $this->application_url() ) ); exit;
	}

	private function shell( array $brand, string $content ): string { $logo = $brand['logo_url'] ? '<img class="onloi-b2b-logo" src="' . esc_url( $brand['logo_url'] ) . '" alt="' . esc_attr( $brand['brand_name'] ) . '">' : ''; return '<section class="onloi-b2b-portal"><div class="onloi-b2b-shell"><div class="onloi-b2b-brand">' . $logo . '<p class="onloi-b2b-eyebrow">' . esc_html( $brand['brand_name'] ) . ' · B2B PARTNER PORTAL</p></div>' . $content . '</div></section>'; }
	private function enqueue_assets(): void { wp_enqueue_style( 'onloi-b2b-portal' ); $brand = BrandSettings::get(); wp_add_inline_style( 'onloi-b2b-portal', '.onloi-b2b-portal{--b2b-primary:' . esc_attr( $brand['primary_color'] ) . ';}' ); wp_enqueue_script( 'onloi-b2b-portal' ); }
	private function is_b2b_page(): bool {
		$page_ids = array();
		foreach ( array( 'portal', 'portal_home', 'portal_request', 'portal_requests', 'portal_purchases', 'portal_price_lists', 'portal_bonuses', 'portal_news', 'portal_support', 'portal_profile', 'login', 'application' ) as $key ) {
			$page_id = absint( get_option( 'onloi_b2b_page_' . $key ) );
			if ( $page_id ) {
				$page_ids[] = $page_id;
			}
		}
		return $page_ids && is_page( $page_ids );
	}
	private function is_login_page(): bool { $page_id = absint( get_option( 'onloi_b2b_page_login' ) ); return $page_id > 0 && is_page( $page_id ); }
	private function active_customer(): ?object {
		if ( $this->active_customer_loaded ) {
			return $this->active_customer_cache;
		}
		$this->active_customer_loaded = true;
		$user = Access::portal_user();
		if ( ! $user || ! in_array( 'b2b_partner', (array) $user->roles, true ) ) {
			return null;
		}
		$customer = $this->customer_for_user( (int) $user->ID );
		$this->active_customer_cache = $customer && 'active' === $customer->status ? $customer : null;
		return $this->active_customer_cache;
	}
	private function render_elementor_template( int $template_id ): string {
		if ( ! in_array( get_post_type( $template_id ), array( 'page', 'elementor_library', 'onloi_b2b_template' ), true ) ) { return ''; }
		$content = did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->db->is_built_with_elementor( $template_id ) ? (string) \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $template_id, true ) : do_shortcode( (string) get_post_field( 'post_content', $template_id ) );
		// Elementor 3.34 does not emit the saved CSS class setting for these
		// containers. Restore the portal classes on the rendered markup so the
		// dashboard layout is not dependent on editor-generated CSS.
		foreach ( array( 'b2bapp01' => 'onloi-b2b-app', 'b2bside1' => 'onloi-b2b-sidebar', 'b2bnav1' => 'onloi-b2b-navigation-wrap', 'b2bmain1' => 'onloi-b2b-main', 'b2bhead1' => 'onloi-b2b-page-header', 'b2bgrid1' => 'onloi-b2b-grid' ) as $element_id => $class ) {
			$content = str_replace( 'elementor-element-' . $element_id . ' ', 'elementor-element-' . $element_id . ' ' . $class . ' ', $content );
		}
		return $content;
	}
	private function is_elementor_built( int $post_id ): bool { return did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->db->is_built_with_elementor( $post_id ); }
	private function page_view( PartnerViews $views ): string { $pages = array( 'portal_home' => 'home', 'portal_request' => 'order-create', 'portal_requests' => 'orders', 'portal_purchases' => 'purchases', 'portal_price_lists' => 'price-lists', 'portal_bonuses' => 'bonuses', 'portal_news' => 'news', 'portal_support' => 'support', 'portal_profile' => 'profile' ); $page_id = get_queried_object_id(); foreach ( $pages as $key => $view ) { if ( $page_id === absint( get_option( 'onloi_b2b_page_' . $key ) ) ) { return $view; } } $content = (string) get_post_field( 'post_content', $page_id ); if ( preg_match( '/\[onloi_b2b_portal_page[^\]]*view=["\']?([^"\'\] ]+)/', $content, $matches ) ) { return $views->view_name( $matches[1] ); } return $views->current_view(); }
	private function customer_for_user( int $user_id ): ?object { global $wpdb; $customer = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d", $user_id ) ); return is_object( $customer ) ? $customer : null; }
	private function portal_url(): string { $page_id = absint( get_option( 'onloi_b2b_page_portal_home' ) ) ?: absint( get_option( 'onloi_b2b_page_portal' ) ); return (string) get_permalink( $page_id ); }
	private function login_url(): string { return (string) get_permalink( absint( get_option( 'onloi_b2b_page_login' ) ) ); }
	private function application_url(): string { return (string) get_permalink( absint( get_option( 'onloi_b2b_page_application' ) ) ); }
}
