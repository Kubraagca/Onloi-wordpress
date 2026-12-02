<?php
namespace OnloiB2B\Infrastructure;

defined( 'ABSPATH' ) || exit;

final class Installer {
	public function ensure_pages(): void { $this->create_pages(); $this->repair_legacy_login_page(); $this->apply_portal_page_layout(); $this->ensure_elementor_home_layout(); $this->ensure_elementor_portal_layouts(); if ( did_action( 'elementor/loaded' ) ) { add_action( 'elementor/editor/after_save', array( $this, 'repair_home_after_elementor_save' ), 1, 2 ); } }

	public function repair_home_after_elementor_save( int $post_id, $editor_data = array() ): void {
		if ( $post_id === absint( get_option( 'onloi_b2b_page_portal_home' ) ) ) { $this->ensure_elementor_home_layout(); }
	}

	public function maybe_upgrade(): void {
		global $wpdb;
		$session_table = $wpdb->prefix . 'onloi_b2b_sessions';
		$session_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $session_table ) ) ) === $session_table;

		// A restored database can contain the current version option while one
		// of the plugin tables is missing. Re-run the compatible installer in
		// that case so B2B login sessions can be created again.
		if ( get_option( 'onloi_b2b_db_version' ) !== ONLOI_B2B_DB_VERSION || ! $session_exists ) {
			$this->install();
		}
	}

	public function install(): void {
		$this->create_roles();
		$this->create_tables_compatible();
		$this->create_pages();
		if ( defined( 'ONLOI_B2B_SEED_DATA' ) && ONLOI_B2B_SEED_DATA ) {
			( new Seeder() )->seed();
		}
		update_option( 'onloi_b2b_db_version', ONLOI_B2B_DB_VERSION, false );
		update_option( 'onloi_b2b_version', ONLOI_B2B_VERSION, false );
	}

	private function create_roles(): void {
		$role = get_role( 'b2b_partner' );
		if ( ! $role ) {
			add_role( 'b2b_partner', __( 'B2B Partner', 'onloi-b2b' ), array( 'read' => true, 'view_b2b_portal' => true ) );
		}
		$admin = get_role( 'administrator' );
		if ( $admin ) {
			$admin->add_cap( 'manage_b2b_portal' );
		}
	}

	private function create_tables_compatible(): void {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset = $wpdb->get_charset_collate();
		$prefix  = $wpdb->prefix . 'onloi_b2b_';
		$sql = array(
			"CREATE TABLE {$prefix}sessions (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				user_id bigint(20) unsigned NOT NULL,
				token_hash char(64) NOT NULL,
				created_at datetime NOT NULL,
				expires_at datetime NOT NULL,
				last_seen_at datetime NOT NULL,
				ip_address varchar(100) NOT NULL DEFAULT '',
				user_agent varchar(255) NOT NULL DEFAULT '',
				PRIMARY KEY (id),
				UNIQUE KEY token_hash (token_hash),
				KEY user_id (user_id),
				KEY expires_at (expires_at)
			) $charset;",
			"CREATE TABLE {$prefix}applications (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				company_name varchar(190) NOT NULL,
				contact_name varchar(190) NOT NULL,
				email varchar(190) NOT NULL,
				phone varchar(50) NOT NULL,
				category varchar(40) NOT NULL,
				tax_number varchar(64) NOT NULL DEFAULT '',
				status varchar(20) NOT NULL DEFAULT 'pending',
				reviewed_by bigint(20) unsigned DEFAULT NULL,
				reviewed_at datetime DEFAULT NULL,
				notes text DEFAULT NULL,
				invite_sent_at datetime DEFAULT NULL,
				invite_last_error text DEFAULT NULL,
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY status (status),
				KEY email (email)
			) $charset;",
			"CREATE TABLE {$prefix}customers (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				user_id bigint(20) unsigned NOT NULL,
				company_name varchar(190) NOT NULL,
				category varchar(40) NOT NULL,
				status varchar(20) NOT NULL DEFAULT 'active',
				tax_number varchar(64) NOT NULL DEFAULT '',
				account_manager_user_id bigint(20) unsigned DEFAULT NULL,
				created_at datetime NOT NULL,
				updated_at datetime NOT NULL,
				PRIMARY KEY  (id),
				UNIQUE KEY user_id (user_id),
				KEY category (category),
				KEY status (status)
			) $charset;",
			"CREATE TABLE {$prefix}discounts (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				customer_id bigint(20) unsigned NOT NULL,
				scope_type varchar(30) NOT NULL DEFAULT 'global',
				scope_reference varchar(190) NOT NULL DEFAULT '',
				discount_rate decimal(5,2) NOT NULL DEFAULT 0.00,
				starts_at date DEFAULT NULL,
				ends_at date DEFAULT NULL,
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY customer_id (customer_id)
			) $charset;",
			"CREATE TABLE {$prefix}price_rules (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				target_type varchar(20) NOT NULL DEFAULT 'customer',
				target_reference varchar(190) NOT NULL,
				product_id bigint(20) unsigned NOT NULL DEFAULT 0,
				pricing_mode varchar(20) NOT NULL DEFAULT 'discount',
				pricing_value decimal(14,2) NOT NULL DEFAULT 0.00,
				starts_at date DEFAULT NULL,
				ends_at date DEFAULT NULL,
				is_active tinyint(1) NOT NULL DEFAULT 1,
				created_at datetime NOT NULL,
				PRIMARY KEY (id),
				KEY target (target_type, target_reference),
				KEY product_id (product_id)
			) $charset;",
			"CREATE TABLE {$prefix}bonuses (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				customer_id bigint(20) unsigned NOT NULL,
				title varchar(190) NOT NULL,
				amount decimal(14,2) NOT NULL DEFAULT 0.00,
				balance decimal(14,2) NOT NULL DEFAULT 0.00,
				expires_at date DEFAULT NULL,
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY customer_id (customer_id)
			) $charset;",
			"CREATE TABLE {$prefix}purchase_records (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				customer_id bigint(20) unsigned NOT NULL,
				source varchar(30) NOT NULL DEFAULT 'manual',
				external_id varchar(190) NOT NULL DEFAULT '',
				purchased_at datetime NOT NULL,
				total decimal(14,2) NOT NULL DEFAULT 0.00,
				currency char(3) NOT NULL DEFAULT 'TRY',
				payload longtext DEFAULT NULL,
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY customer_id (customer_id),
				KEY purchased_at (purchased_at)
			) $charset;",
			"CREATE TABLE {$prefix}invoices (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				customer_id bigint(20) unsigned NOT NULL,
				invoice_number varchar(190) NOT NULL,
				issued_at date NOT NULL,
				due_at date DEFAULT NULL,
				total decimal(14,2) NOT NULL DEFAULT 0.00,
				currency char(3) NOT NULL DEFAULT 'TRY',
				document_path varchar(255) NOT NULL DEFAULT '',
				source varchar(30) NOT NULL DEFAULT 'manual',
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY customer_id (customer_id),
				KEY invoice_number (invoice_number)
			) $charset;",
			"CREATE TABLE {$prefix}price_lists (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				title varchar(190) NOT NULL,
				valid_month date NOT NULL,
				attachment_id bigint(20) unsigned DEFAULT NULL,
				visibility_scope varchar(30) NOT NULL DEFAULT 'all',
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY valid_month (valid_month)
			) $charset;",
			"CREATE TABLE {$prefix}orders (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				customer_id bigint(20) unsigned NOT NULL,
				status varchar(30) NOT NULL DEFAULT 'requested',
				notes text DEFAULT NULL,
				admin_note text DEFAULT NULL,
				submitted_at datetime NOT NULL,
				updated_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY customer_id (customer_id),
				KEY status (status)
			) $charset;",
			"CREATE TABLE {$prefix}order_items (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				order_id bigint(20) unsigned NOT NULL,
				product_reference varchar(190) NOT NULL,
				product_name varchar(190) NOT NULL,
				quantity decimal(12,2) NOT NULL,
				PRIMARY KEY  (id),
				KEY order_id (order_id)
			) $charset;",
			"CREATE TABLE {$prefix}contracts (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				customer_id bigint(20) unsigned NOT NULL,
				title varchar(190) NOT NULL,
				attachment_id bigint(20) unsigned NOT NULL,
				starts_at date DEFAULT NULL,
				ends_at date DEFAULT NULL,
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY customer_id (customer_id)
			) $charset;",
			"CREATE TABLE {$prefix}content (
				id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
				content_type varchar(30) NOT NULL,
				title varchar(190) NOT NULL,
				body longtext DEFAULT NULL,
				audience varchar(30) NOT NULL DEFAULT 'all',
				published_at datetime DEFAULT NULL,
				created_at datetime NOT NULL,
				PRIMARY KEY  (id),
				KEY content_type (content_type),
				KEY published_at (published_at)
			) $charset;",
		);
		foreach ( $sql as $statement ) {
			dbDelta( $statement );
		}
	}

	private function create_tables(): void {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$charset = $wpdb->get_charset_collate();
		$prefix  = $wpdb->prefix . 'onloi_b2b_';
		$sql     = array(
			"CREATE TABLE {$prefix}applications (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, company_name varchar(190) NOT NULL, contact_name varchar(190) NOT NULL, email varchar(190) NOT NULL, phone varchar(50) NOT NULL, category varchar(40) NOT NULL, tax_number varchar(64) NOT NULL DEFAULT '', status varchar(20) NOT NULL DEFAULT 'pending', reviewed_by bigint(20) unsigned DEFAULT NULL, reviewed_at datetime DEFAULT NULL, notes text DEFAULT NULL, invite_sent_at datetime DEFAULT NULL, invite_last_error text DEFAULT NULL, created_at datetime NOT NULL, PRIMARY KEY  (id), KEY status (status), KEY email (email)) $charset;",
			"CREATE TABLE {$prefix}customers (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, user_id bigint(20) unsigned NOT NULL, company_name varchar(190) NOT NULL, category varchar(40) NOT NULL, status varchar(20) NOT NULL DEFAULT 'active', tax_number varchar(64) NOT NULL DEFAULT '', account_manager_user_id bigint(20) unsigned DEFAULT NULL, created_at datetime NOT NULL, updated_at datetime NOT NULL, PRIMARY KEY  (id), UNIQUE KEY user_id (user_id), KEY category (category), KEY status (status)) $charset;",
			"CREATE TABLE {$prefix}discounts (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, customer_id bigint(20) unsigned NOT NULL, scope_type varchar(30) NOT NULL DEFAULT 'global', scope_reference varchar(190) NOT NULL DEFAULT '', discount_rate decimal(5,2) NOT NULL DEFAULT 0.00, starts_at date DEFAULT NULL, ends_at date DEFAULT NULL, created_at datetime NOT NULL, PRIMARY KEY  (id), KEY customer_id (customer_id)) $charset;",
			"CREATE TABLE {$prefix}bonuses (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, customer_id bigint(20) unsigned NOT NULL, title varchar(190) NOT NULL, amount decimal(14,2) NOT NULL DEFAULT 0.00, balance decimal(14,2) NOT NULL DEFAULT 0.00, expires_at date DEFAULT NULL, created_at datetime NOT NULL, PRIMARY KEY  (id), KEY customer_id (customer_id)) $charset;",
			"CREATE TABLE {$prefix}purchase_records (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, customer_id bigint(20) unsigned NOT NULL, source varchar(30) NOT NULL DEFAULT 'manual', external_id varchar(190) NOT NULL DEFAULT '', purchased_at datetime NOT NULL, total decimal(14,2) NOT NULL DEFAULT 0.00, currency char(3) NOT NULL DEFAULT 'TRY', payload longtext DEFAULT NULL, created_at datetime NOT NULL, PRIMARY KEY  (id), KEY customer_id (customer_id), KEY purchased_at (purchased_at)) $charset;",
			"CREATE TABLE {$prefix}invoices (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, customer_id bigint(20) unsigned NOT NULL, invoice_number varchar(190) NOT NULL, issued_at date NOT NULL, due_at date DEFAULT NULL, total decimal(14,2) NOT NULL DEFAULT 0.00, currency char(3) NOT NULL DEFAULT 'TRY', document_path varchar(255) NOT NULL DEFAULT '', source varchar(30) NOT NULL DEFAULT 'manual', created_at datetime NOT NULL, PRIMARY KEY  (id), KEY customer_id (customer_id), KEY invoice_number (invoice_number)) $charset;",
			"CREATE TABLE {$prefix}price_lists (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, title varchar(190) NOT NULL, valid_month date NOT NULL, attachment_id bigint(20) unsigned DEFAULT NULL, visibility_scope varchar(30) NOT NULL DEFAULT 'all', created_at datetime NOT NULL, PRIMARY KEY  (id), KEY valid_month (valid_month)) $charset;",
			"CREATE TABLE {$prefix}orders (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, customer_id bigint(20) unsigned NOT NULL, status varchar(30) NOT NULL DEFAULT 'requested', notes text DEFAULT NULL, admin_note text DEFAULT NULL, submitted_at datetime NOT NULL, updated_at datetime NOT NULL, PRIMARY KEY  (id), KEY customer_id (customer_id), KEY status (status)) $charset;",
			"CREATE TABLE {$prefix}order_items (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, order_id bigint(20) unsigned NOT NULL, product_reference varchar(190) NOT NULL, product_name varchar(190) NOT NULL, quantity decimal(12,2) NOT NULL, PRIMARY KEY  (id), KEY order_id (order_id)) $charset;",
			"CREATE TABLE {$prefix}contracts (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, customer_id bigint(20) unsigned NOT NULL, title varchar(190) NOT NULL, attachment_id bigint(20) unsigned NOT NULL, starts_at date DEFAULT NULL, ends_at date DEFAULT NULL, created_at datetime NOT NULL, PRIMARY KEY  (id), KEY customer_id (customer_id)) $charset;",
			"CREATE TABLE {$prefix}content (id bigint(20) unsigned NOT NULL AUTO_INCREMENT, content_type varchar(30) NOT NULL, title varchar(190) NOT NULL, body longtext DEFAULT NULL, audience varchar(30) NOT NULL DEFAULT 'all', published_at datetime DEFAULT NULL, created_at datetime NOT NULL, PRIMARY KEY  (id), KEY content_type (content_type), KEY published_at (published_at)) $charset;",
		);
		foreach ( $sql as $statement ) {
			dbDelta( $statement );
		}
	}

	private function create_pages(): void {
		$this->create_page_once( 'portal', __( 'B2B Partner Portal', 'onloi-b2b' ), 'b2b-partner-portal', '[onloi_b2b_portal]' );
		$this->create_page_once( 'application', __( 'B2B Partner Başvurusu', 'onloi-b2b' ), 'b2b-partner-basvurusu', '[onloi_b2b_application]' );
		$this->create_page_once( 'login', __( 'B2B Partner Girişi', 'onloi-b2b' ), 'b2b-giris', '[onloi_b2b_login]' );
		$this->create_page_once( 'portal_home', __( 'B2B Ana Sayfa', 'onloi-b2b' ), 'b2b-ana-sayfa', '[onloi_b2b_portal_page view="home"]' );
		$this->create_page_once( 'portal_request', __( 'B2B Ürünler', 'onloi-b2b' ), 'urunler', '[onloi_b2b_portal_page view="order-create"]' );
		$this->create_page_once( 'portal_requests', __( 'B2B Taleplerim', 'onloi-b2b' ), 'b2b-taleplerim', '[onloi_b2b_portal_page view="orders"]' );
		$this->create_page_once( 'portal_purchases', __( 'B2B Faturalarım', 'onloi-b2b' ), 'b2b-alim-gecmisim', '[onloi_b2b_portal_page view="purchases"]' );
		$this->create_page_once( 'portal_price_lists', __( 'B2B Fiyat Listeleri', 'onloi-b2b' ), 'b2b-fiyat-listeleri', '[onloi_b2b_portal_page view="price-lists"]' );
		$this->create_page_once( 'portal_bonuses', __( 'B2B Bonuslarım', 'onloi-b2b' ), 'b2b-bonuslarim', '[onloi_b2b_portal_page view="bonuses"]' );
		$this->create_page_once( 'portal_news', __( 'B2B Bizden Haberler', 'onloi-b2b' ), 'b2b-bizden-haberler', '[onloi_b2b_portal_page view="news"]' );
		$this->create_page_once( 'portal_support', __( 'B2B Teknik Destek', 'onloi-b2b' ), 'b2b-teknik-destek', '[onloi_b2b_portal_page view="support"]' );
		$this->create_page_once( 'portal_profile', __( 'B2B Hesabım', 'onloi-b2b' ), 'b2b-hesabim', '[onloi_b2b_portal_page view="profile"]' );
	}

	/**
	 * Keep B2B pages inside the public site's normal theme shell. The page
	 * content remains editable with Elementor while the global header/footer
	 * stays consistent with the corporate site.
	 */
	private function apply_portal_page_layout(): void {
		if ( ! defined( 'ELEMENTOR_VERSION' ) ) {
			return;
		}
		foreach ( array( 'portal', 'application', 'login', 'portal_home', 'portal_request', 'portal_requests', 'portal_purchases', 'portal_price_lists', 'portal_bonuses', 'portal_news', 'portal_support', 'portal_profile' ) as $key ) {
			$page_id = absint( get_option( 'onloi_b2b_page_' . $key ) );
			if ( $page_id && get_post( $page_id ) ) {
				update_post_meta( $page_id, '_wp_page_template', 'elementor_header_footer' );
			}
		}
	}

	/** Seed the B2B home page with native Elementor widgets once, without overwriting later edits. */
	private function ensure_elementor_home_layout(): void {
		if ( ! did_action( 'elementor/loaded' ) ) { return; }
		$page_id = absint( get_option( 'onloi_b2b_page_portal_home' ) );
		if ( ! $page_id || 'page' !== get_post_type( $page_id ) ) { return; }
		$existing_data = trim( (string) get_post_meta( $page_id, '_elementor_data', true ) );
		/*
		 * Version alone is not enough here: Elementor can save an autosave or a
		 * manually inserted `B2B Portal Görünümü` widget over the seeded layout.
		 * Keep legitimate edits, but repair the page whenever the granular home
		 * widgets are no longer present.
		 */
		$has_dashboard_widget = '' !== $existing_data
			&& false !== strpos( $existing_data, 'b2bhome1' )
			&& false !== strpos( $existing_data, 'onloi-b2b-view' )
			&& false !== strpos( $existing_data, 'onloi-b2b-brand' )
			&& false !== strpos( $existing_data, 'onloi-b2b-navigation' );
		if ( $has_dashboard_widget && 4 <= absint( get_option( 'onloi_b2b_elementor_home_layout_version' ) ) ) {
			return;
		}
		$widget = static function ( string $id, string $type, array $settings = array() ): array {
			return array( 'id' => $id, 'elType' => 'widget', 'settings' => $settings, 'elements' => array(), 'widgetType' => $type );
		};
		$container = static function ( string $id, array $settings, array $elements ): array {
			return array( 'id' => $id, 'elType' => 'container', 'settings' => $settings, 'elements' => $elements, 'isInner' => false );
		};
		$sidebar = $container( 'b2bside1', array( '_css_classes' => 'onloi-b2b-sidebar', 'content_width' => 'full', 'flex_direction' => 'column' ), array(
			$widget( 'b2bbrand1', 'onloi-b2b-brand' ),
			$widget( 'b2bnav1', 'onloi-b2b-navigation' ),
		) );
		$header = $container( 'b2bhead1', array( '_css_classes' => 'onloi-b2b-page-header', 'content_width' => 'full' ), array( $widget( 'b2bheadw', 'onloi-b2b-header' ) ) );
		$grid = $container( 'b2bgrid1', array( '_css_classes' => 'onloi-b2b-grid', 'content_width' => 'full', 'flex_direction' => 'row', 'flex_wrap' => 'wrap', 'flex_gap' => array( 'size' => 16, 'column' => '16', 'row' => '16', 'unit' => 'px', 'isLinked' => true ) ), array(
			$widget( 'b2bcard1', 'onloi-b2b-stat-card', array( 'label' => 'Tanımlı İndirim', 'metric' => 'discount' ) ),
			$widget( 'b2bcard2', 'onloi-b2b-stat-card', array( 'label' => 'Bonus Bakiyesi', 'metric' => 'bonus', 'link_text' => 'Bonus geçmişini gör', 'link_view' => 'bonuses' ) ),
			$widget( 'b2bcard3', 'onloi-b2b-stat-card', array( 'label' => 'Hızlı İşlem', 'metric' => 'custom', 'custom_value' => 'Sipariş talebi oluştur', 'link_text' => 'Sipariş talebi oluştur', 'link_view' => 'order-create' ) ),
		) );
		$main = $container( 'b2bmain1', array( '_css_classes' => 'onloi-b2b-main', 'content_width' => 'full', 'flex_direction' => 'column' ), array(
			$header,
			$grid,
			$widget( 'b2bprod1', 'onloi-b2b-product-slider', array( 'source' => 'catalog', 'only_new' => 'yes', 'limit' => 6 ) ),
			$widget( 'b2bcontent1', 'onloi-b2b-content-slider', array( 'source' => 'dynamic', 'content_type' => 'announcement', 'limit' => 3 ) ),
		) );
		$data = array( $container( 'b2bapp01', array( '_css_classes' => 'onloi-b2b-app', 'content_width' => 'full', 'flex_direction' => 'row', 'flex_gap' => array( 'size' => 0, 'column' => '0', 'row' => '0', 'unit' => 'px', 'isLinked' => true ) ), array( $sidebar, $main ) ) );
		update_post_meta( $page_id, '_elementor_data', wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
		update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
		update_option( 'onloi_b2b_elementor_home_layout_version', 2, false );
	}

	/** Build editable Elementor shells for every portal screen; functional data remains in B2B widgets. */
	private function ensure_elementor_portal_layouts(): void {
		if ( ! did_action( 'elementor/loaded' ) ) { return; }
		$definitions = array(
			'portal_request' => array( 'view' => 'order-create', 'eyebrow' => 'SİPARİŞ TALEBİ', 'title' => 'Ürün ve adet seçin', 'subtitle' => 'Talebinizi oluşturun; ekibimiz teyit için sizinle iletişime geçsin.' ),
			'portal_requests' => array( 'view' => 'orders', 'eyebrow' => 'TALEPLERİM', 'title' => 'Siparişlerim', 'subtitle' => 'Gönderdiğiniz talepleri ve durumlarını görüntüleyin.' ),
			'portal_purchases' => array( 'view' => 'purchases', 'eyebrow' => 'FATURALARIM', 'title' => 'Faturalarım', 'subtitle' => 'Faturalarınızı ve vade bilgilerinizi buradan takip edin.' ),
			'portal_price_lists' => array( 'view' => 'price-lists', 'eyebrow' => 'FİYAT LİSTELERİ', 'title' => 'Fiyat Listeleri', 'subtitle' => 'Size tanımlanan güncel fiyat listelerini görüntüleyin.' ),
			'portal_bonuses' => array( 'view' => 'bonuses', 'eyebrow' => 'BONUSLARIM', 'title' => 'Bonuslarım', 'subtitle' => 'Bonus bakiyelerinizi ve geçmişinizi görüntüleyin.' ),
			'portal_news' => array( 'view' => 'news', 'eyebrow' => 'BİZDEN HABERLER', 'title' => 'Bizden Haberler', 'subtitle' => 'Duyurular, kampanyalar ve yeni gelişmeler.' ),
			'portal_support' => array( 'view' => 'support', 'eyebrow' => 'TEKNİK DESTEK', 'title' => 'Teknik Destek', 'subtitle' => 'Destek ekibimize ulaşabileceğiniz kanallar.' ),
			'portal_profile' => array( 'view' => 'profile', 'eyebrow' => 'HESABIM', 'title' => 'Profilim', 'subtitle' => 'Firma ve iletişim bilgilerinizi görüntüleyin.' ),
		);
		$widget = static function ( string $id, string $type, array $settings = array() ): array { return array( 'id' => $id, 'elType' => 'widget', 'settings' => $settings, 'elements' => array(), 'widgetType' => $type ); };
		$container = static function ( string $id, array $settings, array $elements ): array { return array( 'id' => $id, 'elType' => 'container', 'settings' => $settings, 'elements' => $elements, 'isInner' => false ); };
		foreach ( $definitions as $key => $definition ) {
			$page_id = absint( get_option( 'onloi_b2b_page_' . $key ) );
			if ( ! $page_id || 'page' !== get_post_type( $page_id ) ) { continue; }
			$existing_data = trim( (string) get_post_meta( $page_id, '_elementor_data', true ) );
			$has_editable_shell = '' !== $existing_data
				&& false !== strpos( $existing_data, 'onloi-b2b-header' )
				&& false !== strpos( $existing_data, 'onloi-b2b-view' )
				&& false !== strpos( $existing_data, 'onloi-b2b-brand' )
				&& false !== strpos( $existing_data, 'onloi-b2b-navigation' );
			if ( $has_editable_shell && 3 <= absint( get_option( 'onloi_b2b_elementor_portal_layout_version' ) ) ) { continue; }
			$sidebar = $container( 'b2bside' . substr( md5( $key ), 0, 4 ), array( '_css_classes' => 'onloi-b2b-sidebar', 'content_width' => 'full', 'flex_direction' => 'column' ), array(
				$widget( 'b2bbrand' . substr( md5( $key ), 0, 4 ), 'onloi-b2b-brand' ),
				$widget( 'b2bnav' . substr( md5( $key ), 0, 4 ), 'onloi-b2b-navigation' ),
			) );
			$header = $container( 'b2bhead' . substr( md5( $key ), 0, 4 ), array( '_css_classes' => 'onloi-b2b-page-header', 'content_width' => 'full' ), array( $widget( 'b2bhdr' . substr( md5( $key ), 0, 4 ), 'onloi-b2b-header', array( 'eyebrow' => $definition['eyebrow'], 'title' => $definition['title'], 'subtitle' => $definition['subtitle'] ) ) ) );
			$main = $container( 'b2bmain' . substr( md5( $key ), 0, 4 ), array( '_css_classes' => 'onloi-b2b-main', 'content_width' => 'full', 'flex_direction' => 'column' ), array( $header, $widget( 'b2bview' . substr( md5( $key ), 0, 4 ), 'onloi-b2b-view', array( 'view' => $definition['view'], 'inner' => 'yes' ) ) ) );
			$data = array( $container( 'b2bapp' . substr( md5( $key ), 0, 4 ), array( '_css_classes' => 'onloi-b2b-app', 'content_width' => 'full', 'flex_direction' => 'row', 'flex_gap' => array( 'size' => 0, 'column' => '0', 'row' => '0', 'unit' => 'px', 'isLinked' => true ) ), array( $sidebar, $main ) ) );
			update_post_meta( $page_id, '_elementor_data', wp_json_encode( $data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
			update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
		}
		update_option( 'onloi_b2b_elementor_portal_layout_version', 3, false );
	}

	private function create_page_once( string $key, string $title, string $slug, string $content ): void {
		$option = 'onloi_b2b_page_' . $key;
		global $wpdb;
		$existing_id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_name = %s AND post_status NOT IN ('trash', 'auto-draft') ORDER BY ID ASC LIMIT 1", $slug ) );
		if ( $existing_id ) {
			update_option( $option, $existing_id, false );
			return;
		}
		if ( absint( get_option( $option ) ) ) {
			return;
		}
		$page_id = wp_insert_post(array( 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content, 'post_status' => 'publish', 'post_type' => 'page' ), true );
		if ( ! is_wp_error( $page_id ) ) {
			update_option( $option, (int) $page_id, false );
		}
	}

	/** Repair the older B2B login page that posted directly to wp-login.php. */
	private function repair_legacy_login_page(): void {
		global $wpdb;
		$pages = $wpdb->get_results( "SELECT ID, post_content FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status NOT IN ('trash', 'auto-draft') AND post_content LIKE '%onloiB2bLoginForm%'" );
		if ( ! $pages ) {
			return;
		}

		foreach ( $pages as $page ) {
			$content = (string) $page->post_content;
			if ( false === strpos( $content, 'wp-login.php' ) ) {
				continue;
			}

			$updated = preg_replace_callback(
				'/(<form\\b[^>]*\\bid=("|\')onloiB2bLoginForm\\2[^>]*\\baction=)("|\')[^"\']*wp-login\\.php[^"\']*\\3/i',
				static function ( array $matches ): string {
					return $matches[1] . $matches[3] . esc_url( admin_url( 'admin-post.php' ) ) . $matches[3];
				},
				$content
			);
			if ( ! is_string( $updated ) || $updated === $content ) {
				continue;
			}

			$fields = '<input type="hidden" name="action" value="onloi_b2b_login">' . wp_nonce_field( 'onloi_b2b_login', 'onloi_b2b_login_nonce', true, false );
			$updated = preg_replace_callback(
				'/(<form\\b[^>]*\\bid=("|\')onloiB2bLoginForm\\2[\\s\\S]*?)(<\\/form>)/i',
				static function ( array $matches ) use ( $fields ): string {
					return $matches[1] . $fields . $matches[3];
				},
				$updated,
				1
			);
			if ( is_string( $updated ) ) {
				wp_update_post( array( 'ID' => (int) $page->ID, 'post_content' => $updated ) );
			}
		}
	}
}
