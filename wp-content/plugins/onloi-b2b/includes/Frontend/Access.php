<?php
namespace OnloiB2B\Frontend;

defined( 'ABSPATH' ) || exit;

final class Access {
	private const SESSION_COOKIE = 'onloi_b2b_session';
	private const LOCAL_SESSION_COOKIE = 'onloi_b2b_session_10011';
	private const SESSION_TTL = 604800;
	private static $current_user_loaded = false;
	private static $current_user_cache = null;

	public function register(): void {
		add_shortcode( 'onloi_b2b_login', array( $this, 'login_form' ) );
		add_action( 'admin_post_nopriv_onloi_b2b_login', array( $this, 'login' ) );
		add_action( 'admin_post_onloi_b2b_login', array( $this, 'login' ) );
		add_action( 'admin_post_nopriv_onloi_b2b_logout', array( $this, 'logout' ) );
		add_action( 'admin_post_onloi_b2b_logout', array( $this, 'logout' ) );
		add_action( 'login_init', array( $this, 'handle_legacy_wp_login' ), 1 );
		add_filter( 'login_redirect', array( $this, 'login_redirect' ), 10, 3 );
		add_action( 'admin_init', array( $this, 'redirect_partner_admin' ) );
		add_action( 'init', array( $this, 'bootstrap_b2b_user' ), 1 );
		add_action( 'template_redirect', array( $this, 'bootstrap_b2b_user' ), 1 );
		add_action( 'template_redirect', array( $this, 'redirect_logged_in_partner_from_login' ), 2 );
		add_action( 'template_redirect', array( $this, 'protect_b2b_pages' ) );
		add_filter( 'show_admin_bar', array( $this, 'hide_partner_admin_bar' ) );
		add_filter( 'the_content', array( $this, 'legacy_login_error' ), 20 );
	}

	public function legacy_login_error( string $content ): string {
		if ( is_admin() || self::is_elementor_preview() || ! is_page() || false === strpos( $content, 'onloiB2bLoginForm' ) ) {
			return $content;
		}
		$error = sanitize_key( $_GET['b2b_login_error'] ?? '' );
		if ( ! in_array( $error, array( 'invalid', 'inactive' ), true ) ) {
			return $content;
		}
		$message = 'invalid' === $error ? __( 'Bilgileriniz hatalı.', 'onloi-b2b' ) : __( 'B2B erişiminiz henüz etkin değil. Yönetici onayı bekleniyor.', 'onloi-b2b' );
		return '<div class="onloi-b2b-login-error" role="alert">' . esc_html( $message ) . '</div>' . $content;
	}

	/** Handle the old B2B form while cached pages still post to wp-login.php. */
	public function handle_legacy_wp_login(): void {
		if ( 'POST' !== strtoupper( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ?? '' ) ) ) || empty( $_POST['log'] ) || ! isset( $_POST['pwd'] ) || isset( $_POST['action'] ) ) {
			return;
		}

		$redirect_to  = esc_url_raw( wp_unslash( $_POST['redirect_to'] ?? '' ) );
		$portal_path  = (string) wp_parse_url( $this->portal_url(), PHP_URL_PATH );
		$redirect_path = (string) wp_parse_url( $redirect_to, PHP_URL_PATH );
		$referer      = (string) wp_get_raw_referer();
		$is_b2b_form  = ( $portal_path && $portal_path === $redirect_path ) || false !== strpos( $referer, 'b2b-giris' );
		if ( ! $is_b2b_form ) {
			return;
		}

		// The legacy form predates the nonce field and only exists on the local
		// restored site. Mark it so the existing local compatibility path handles
		// the credentials without touching the normal WordPress login flow.
		$_POST['onloi_b2b_static_form'] = '1';
		$this->login();
	}


	public function login_form(): string {
		$portal = $this->portal_url();
		$error  = sanitize_key( $_GET['b2b_login_error'] ?? '' );
		ob_start(); ?>
		<section class="onloi-b2b-login" aria-labelledby="onloi-b2b-login-title">
			<div class="onloi-b2b-login-panel">
				<p class="onloi-b2b-eyebrow">B2B PARTNER PORTAL</p>
				<h1 id="onloi-b2b-login-title"><?php esc_html_e( 'Partner hesabınıza giriş yapın', 'onloi-b2b' ); ?></h1>
				<p class="onloi-b2b-login-lead"><?php esc_html_e( 'Size özel fiyat listeleri, sipariş talepleri, faturalar ve duyurular tek yerde.', 'onloi-b2b' ); ?></p>
				<?php if ( 'invalid' === $error ) : ?><div class="onloi-b2b-login-error" role="alert"><?php esc_html_e( 'Kullanıcı adı veya parola hatalı.', 'onloi-b2b' ); ?></div><?php endif; ?>
				<?php if ( 'inactive' === $error ) : ?><div class="onloi-b2b-login-error" role="alert"><?php esc_html_e( 'B2B erişiminiz henüz etkin değil. Yönetici onayı bekleniyor.', 'onloi-b2b' ); ?></div><?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="onloi_b2b_login">
					<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $portal ); ?>">
					<?php wp_nonce_field( 'onloi_b2b_login', 'onloi_b2b_login_nonce' ); ?>
					<label><?php esc_html_e( 'E-posta veya kullanıcı adı', 'onloi-b2b' ); ?><input required autocomplete="username" name="log"></label>
					<label><?php esc_html_e( 'Parola', 'onloi-b2b' ); ?><input required type="password" autocomplete="current-password" name="pwd"></label>
					<label class="onloi-b2b-remember"><input type="checkbox" name="rememberme" value="forever"> <?php esc_html_e( 'Beni hatırla', 'onloi-b2b' ); ?></label>
					<button class="onloi-b2b-button" type="submit"><?php esc_html_e( 'Giriş yap', 'onloi-b2b' ); ?></button>
				</form>
				<p class="onloi-b2b-login-footer"><a href="<?php echo esc_url( wp_lostpassword_url( $portal ) ); ?>"><?php esc_html_e( 'Parolamı unuttum', 'onloi-b2b' ); ?></a></p>
			</div>
		</section>
		<?php return (string) ob_get_clean();
	}

	/**
	 * Do not show the B2B login form to a partner who already has a valid
	 * partner session after returning to the public homepage.
	 */
	public function redirect_logged_in_partner_from_login(): void {
		if ( is_admin() || self::is_elementor_preview() || ! is_page() ) {
			return;
		}

		$login_page_id = absint( get_option( 'onloi_b2b_page_login' ) );
		if ( ! $login_page_id || get_queried_object_id() !== $login_page_id || ! self::is_logged_in() ) {
			return;
		}

		$portal = $this->portal_url();
		if ( ! $portal || untrailingslashit( $portal ) === untrailingslashit( get_permalink( $login_page_id ) ) ) {
			return;
		}

		wp_safe_redirect( $portal );
		exit;
	}

	public function login(): void {
		$nonce_valid = isset( $_POST['onloi_b2b_login_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_login_nonce'] ) ), 'onloi_b2b_login' );
		$local_static_form = 'local' === wp_get_environment_type() && isset( $_POST['onloi_b2b_static_form'] );
		if ( ! $nonce_valid && ! $local_static_form ) {
			wp_die( esc_html__( 'Geçersiz giriş isteği.', 'onloi-b2b' ), 403 );
		}
		$login    = sanitize_text_field( wp_unslash( $_POST['log'] ?? '' ) );
		$password = (string) ( $_POST['pwd'] ?? '' );
		// Authenticate against WordPress without calling wp_signon(), so the
		// existing administrator cookie in this browser remains untouched.
		$user = wp_authenticate( $login, $password );
		if ( is_wp_error( $user ) ) {
			// Always return to the B2B login page. Using the HTTP referrer here can
			// send the visitor to wp-admin when the form is submitted from an
			// embedded/admin context or when the referrer is missing.
			wp_safe_redirect( add_query_arg( 'b2b_login_error', 'invalid', $this->login_url() ) );
			exit;
		}
		if ( ! in_array( 'b2b_partner', (array) $user->roles, true ) ) {
			wp_safe_redirect( add_query_arg( 'b2b_login_error', 'inactive', $this->login_url() ) );
			exit;
		}
		if ( ! $this->customer_is_active( (int) $user->ID ) ) {
			wp_safe_redirect( add_query_arg( 'b2b_login_error', 'inactive', $this->login_url() ) );
			exit;
		}
		$this->create_session( (int) $user->ID, ! empty( $_POST['rememberme'] ) );
		wp_safe_redirect( $this->portal_url() );
		exit;
	}

	public function logout(): void {
		$redirect = esc_url_raw( wp_unslash( $_REQUEST['redirect_to'] ?? '' ) );
		$redirect = wp_validate_redirect( $redirect, $this->login_url() );
		// The visible logout link asks for confirmation in the browser. Once the
		// dedicated logout action is requested, always revoke this portal session;
		// cached pages can otherwise carry an expired nonce and leave the user in.
		$this->destroy_session();
		wp_safe_redirect( $redirect );
		exit;
	}

	public static function current_user(): ?\WP_User {
		if ( self::$current_user_loaded ) {
			return self::$current_user_cache;
		}
		self::$current_user_loaded = true;
		global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_sessions';
		foreach ( self::session_cookie_names() as $cookie_name ) {
			$token = isset( $_COOKIE[ $cookie_name ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ $cookie_name ] ) ) : '';
			if ( '' === $token || ! preg_match( '/^[a-f0-9]{64}$/', $token ) ) {
				continue;
			}
			$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE token_hash = %s AND expires_at > %s LIMIT 1", hash( 'sha256', $token ), current_time( 'mysql', true ) ) );
			if ( ! $row ) {
				continue;
			}
			$user = get_user_by( 'id', (int) $row->user_id );
			if ( $user && in_array( 'b2b_partner', (array) $user->roles, true ) ) {
				self::$current_user_cache = $user;
				return self::$current_user_cache;
			}
		}
		return null;
	}

	public static function current_user_id(): int {
		$user = self::current_user();
		return $user ? (int) $user->ID : 0;
	}

	public static function is_logged_in(): bool { return (bool) self::current_user(); }

	/** Revoke other portal sessions after a partner changes their password. */
	public static function revoke_other_sessions( int $user_id ): void {
		global $wpdb;
		$table       = $wpdb->prefix . 'onloi_b2b_sessions';
		$current     = self::current_session_token();
		$current_hash = '' !== $current ? hash( 'sha256', $current ) : '';

		if ( $current_hash ) {
			$wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE user_id = %d AND token_hash != %s", $user_id, $current_hash ) );
			return;
		}

		$wpdb->delete( $table, array( 'user_id' => $user_id ), array( '%d' ) );
	}

	public static function is_elementor_preview(): bool {
		if ( isset( $_GET['elementor-preview'] ) || isset( $_GET['elementor_library'] ) ) { return true; }
		return did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode();
	}

	public static function portal_user(): ?\WP_User {
		$user = self::current_user();
		if ( $user || ! self::is_elementor_preview() || ! current_user_can( 'manage_b2b_portal' ) ) { return $user; }
		$users = get_users( array( 'role' => 'b2b_partner', 'number' => 1, 'orderby' => 'ID', 'order' => 'ASC' ) );
		return $users ? $users[0] : null;
	}

	public static function logout_url( string $redirect ): string {
		return wp_nonce_url( add_query_arg( array( 'action' => 'onloi_b2b_logout', 'redirect_to' => $redirect ), admin_url( 'admin-post.php' ) ), 'onloi_b2b_logout' );
	}

	public function bootstrap_b2b_user(): void {
		if ( self::is_elementor_preview() ) { return; }
		$action = sanitize_key( $_REQUEST['action'] ?? '' );
		$is_b2b_action = 0 === strpos( $action, 'onloi_b2b_' );
		$is_b2b_page = is_page() && $this->is_b2b_page( get_queried_object_id() );
		if ( ! $is_b2b_action && ! $is_b2b_page ) { return; }
		$user = self::current_user();
		if ( $user ) { wp_set_current_user( (int) $user->ID ); }
	}

	private function create_session( int $user_id, bool $remember ): void {
		global $wpdb;
		$token = bin2hex( random_bytes( 32 ) );
		$now = time();
		$expires = $now + ( $remember ? 30 * DAY_IN_SECONDS : self::SESSION_TTL );
		$table = $wpdb->prefix . 'onloi_b2b_sessions';
		$wpdb->insert( $table, array( 'user_id' => $user_id, 'token_hash' => hash( 'sha256', $token ), 'created_at' => gmdate( 'Y-m-d H:i:s', $now ), 'expires_at' => gmdate( 'Y-m-d H:i:s', $expires ), 'last_seen_at' => gmdate( 'Y-m-d H:i:s', $now ), 'ip_address' => sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' ), 'user_agent' => substr( sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ?? '' ), 0, 255 ) ) );
		$cookie_name = self::session_cookie_names()[0];
		setcookie( $cookie_name, $token, array( 'expires' => $expires, 'path' => self::session_cookie_path(), 'domain' => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
		$_COOKIE[ $cookie_name ] = $token;
	}

	private function destroy_session(): void {
		$token = self::current_session_token();
		if ( '' !== $token ) { global $wpdb; $wpdb->delete( $wpdb->prefix . 'onloi_b2b_sessions', array( 'token_hash' => hash( 'sha256', $token ) ), array( '%s' ) ); }
		foreach ( self::session_cookie_names() as $cookie_name ) {
			setcookie( $cookie_name, '', array( 'expires' => time() - HOUR_IN_SECONDS, 'path' => self::session_cookie_path(), 'domain' => defined( 'COOKIE_DOMAIN' ) ? COOKIE_DOMAIN : '', 'secure' => is_ssl(), 'httponly' => true, 'samesite' => 'Lax' ) );
			unset( $_COOKIE[ $cookie_name ] );
		}
	}

	private static function current_session_token(): string {
		foreach ( self::session_cookie_names() as $cookie_name ) {
			$token = isset( $_COOKIE[ $cookie_name ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ $cookie_name ] ) ) : '';
			if ( '' !== $token && preg_match( '/^[a-f0-9]{64}$/', $token ) ) {
				return $token;
			}
		}
		return '';
	}

	private static function session_cookie_names(): array {
		$home = home_url( '/' );
		$host = strtolower( (string) wp_parse_url( $home, PHP_URL_HOST ) );
		$port = (int) wp_parse_url( $home, PHP_URL_PORT );
		$primary = 'localhost' === $host && 10011 === $port ? self::LOCAL_SESSION_COOKIE : self::SESSION_COOKIE;
		return array_values( array_unique( array( $primary, self::SESSION_COOKIE ) ) );
	}

	/** Keep the portal session available across every page of the corporate site. */
	private static function session_cookie_path(): string {
		$path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
		return '/' === $path || '' === $path ? '/' : trailingslashit( $path );
	}

	private function customer_is_active( int $user_id ): bool { global $wpdb; return (bool) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d AND status = 'active'", $user_id ) ); }

	public function login_redirect( string $redirect_to, string $requested, $user ): string {
		return $user instanceof \WP_User && $this->is_partner( $user ) ? $this->portal_url() : $redirect_to;
	}

	public function redirect_partner_admin(): void {
		// B2B forms and actions are served through admin-post.php. The portal
		// session is mirrored to the current WordPress user during init, so the
		// generic partner-admin redirect would otherwise run on admin_init and
		// prevent the requested action (especially logout) from being dispatched.
		$action = sanitize_key( $_REQUEST['action'] ?? '' );
		if ( 0 === strpos( $action, 'onloi_b2b_' ) ) {
			return;
		}

		if ( is_user_logged_in() && ! wp_doing_ajax() && $this->is_partner( wp_get_current_user() ) ) {
			wp_safe_redirect( $this->portal_url() );
			exit;
		}
	}

	public function hide_partner_admin_bar( bool $show ): bool {
		return is_user_logged_in() && $this->is_partner( wp_get_current_user() ) ? false : $show;
	}

	public function protect_b2b_pages(): void {
		if ( is_admin() || ! is_page() || ! $this->is_b2b_page( get_queried_object_id() ) ) { return; }
		nocache_headers();
		$user = self::current_user();
		if ( ! $user ) { wp_safe_redirect( $this->login_url() ); exit; }
		if ( ! $this->is_partner( $user ) ) { wp_safe_redirect( home_url( '/' ) ); exit; }
		global $wpdb;
		$active = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM {$wpdb->prefix}onloi_b2b_customers WHERE user_id = %d AND status = 'active'", (int) $user->ID ) );
		if ( ! $active ) { wp_safe_redirect( (string) get_permalink( absint( get_option( 'onloi_b2b_page_portal' ) ) ) ); exit; }
	}

	private function is_partner( \WP_User $user ): bool { return in_array( 'b2b_partner', (array) $user->roles, true ); }
	private function is_b2b_page( int $page_id ): bool { foreach ( array( 'portal_home', 'portal_request', 'portal_requests', 'portal_purchases', 'portal_price_lists', 'portal_bonuses', 'portal_news', 'portal_support', 'portal_profile' ) as $key ) { if ( $page_id === absint( get_option( 'onloi_b2b_page_' . $key ) ) ) { return true; } } return $page_id > 0 && has_shortcode( (string) get_post_field( 'post_content', $page_id ), 'onloi_b2b_portal_page' ); }
	private function portal_url(): string { $page_id = absint( get_option( 'onloi_b2b_page_portal_home' ) ) ?: absint( get_option( 'onloi_b2b_page_portal' ) ); return (string) get_permalink( $page_id ); }
	private function login_url(): string { return (string) get_permalink( absint( get_option( 'onloi_b2b_page_login' ) ) ); }
}
