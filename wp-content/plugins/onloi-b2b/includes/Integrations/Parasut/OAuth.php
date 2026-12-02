<?php
namespace OnloiB2B\Integrations\Parasut;

use OnloiB2B\Support\ExternalIO;

defined( 'ABSPATH' ) || exit;

final class OAuth {
	private const AUTH_URL = 'https://id.parasut.com/realms/parasut/protocol/openid-connect/auth';
	private const TOKEN_URL = 'https://id.parasut.com/realms/parasut/protocol/openid-connect/token';

	public function register(): void { add_action( 'rest_api_init', array( $this, 'routes' ) ); add_action( 'admin_post_onloi_b2b_parasut_connect', array( $this, 'connect' ) ); }
	public function routes(): void { register_rest_route( 'onloi-b2b/v1', '/parasut/callback', array( 'methods' => 'GET', 'callback' => array( $this, 'callback' ), 'permission_callback' => '__return_true' ) ); }
	public function connect(): void {
		if ( ! current_user_can( 'manage_b2b_portal' ) ) { wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'onloi-b2b' ), 403 ); }
		check_admin_referer( 'onloi_b2b_parasut_connect' );
		if ( ! ExternalIO::allowed() ) { wp_safe_redirect( admin_url( 'admin.php?page=onloi-b2b-parasut&notice=external_io_disabled' ) ); exit; }
		if ( ! Settings::configured() ) { wp_safe_redirect( admin_url( 'admin.php?page=onloi-b2b-parasut&notice=config_required' ) ); exit; }
		$state = bin2hex( random_bytes( 24 ) ); $verifier = rtrim( strtr( base64_encode( random_bytes( 64 ) ), '+/', '-_' ), '=' );
		set_transient( 'onloi_b2b_parasut_' . $state, array( 'verifier' => $verifier, 'user_id' => get_current_user_id() ), 15 * MINUTE_IN_SECONDS );
		$query = array( 'client_id' => Settings::get()['client_id'], 'redirect_uri' => Settings::callback_url(), 'response_type' => 'code', 'scope' => 'openid offline_access', 'state' => $state, 'code_challenge' => rtrim( strtr( base64_encode( hash( 'sha256', $verifier, true ) ), '+/', '-_' ), '=' ), 'code_challenge_method' => 'S256', 'kc_idp_hint' => 'parasut' );
		wp_redirect( self::AUTH_URL . '?' . http_build_query( $query, '', '&', PHP_QUERY_RFC3986 ) ); exit;
	}
	public function callback( \WP_REST_Request $request ): \WP_REST_Response {
		if ( ! ExternalIO::allowed() ) { return new \WP_REST_Response( array( 'message' => 'Yerel ortamda dış API bağlantıları kapalı.' ), 403 ); }
		$state = sanitize_text_field( (string) $request->get_param( 'state' ) ); $code = sanitize_text_field( (string) $request->get_param( 'code' ) ); $pending = $state ? get_transient( 'onloi_b2b_parasut_' . $state ) : false;
		if ( ! $pending || ! $code ) { return new \WP_REST_Response( array( 'message' => 'Paraşüt yetkilendirmesi doğrulanamadı.' ), 400 ); }
		delete_transient( 'onloi_b2b_parasut_' . $state );
		$response = wp_remote_post( self::TOKEN_URL, array( 'timeout' => 20, 'body' => array( 'grant_type' => 'authorization_code', 'client_id' => Settings::get()['client_id'], 'client_secret' => Settings::secret(), 'code' => $code, 'redirect_uri' => Settings::callback_url(), 'code_verifier' => $pending['verifier'] ) ) );
		if ( is_wp_error( $response ) || 200 !== wp_remote_retrieve_response_code( $response ) ) { return new \WP_REST_Response( array( 'message' => 'Paraşüt token isteği başarısız oldu.' ), 502 ); }
		$payload = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $payload['refresh_token'] ) ) { return new \WP_REST_Response( array( 'message' => 'Paraşüt yenileme anahtarı alınamadı.' ), 502 ); }
		Settings::save_refresh_token( $payload['refresh_token'] );
		return new \WP_REST_Response( array( 'message' => 'Paraşüt hesabı bağlandı. Bu pencereyi kapatabilirsiniz.' ), 200 );
	}
}
