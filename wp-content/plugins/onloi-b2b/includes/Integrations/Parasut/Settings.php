<?php
namespace OnloiB2B\Integrations\Parasut;

defined( 'ABSPATH' ) || exit;

final class Settings {
	private const OPTION = 'onloi_b2b_parasut_settings';
	public static function get(): array { return wp_parse_args( get_option( self::OPTION, array() ), array( 'client_id' => '', 'client_secret' => '', 'company_id' => '', 'refresh_token' => '', 'connected_at' => '' ) ); }
	public static function save_config( array $raw ): void { $old = self::get(); update_option( self::OPTION, array( 'client_id' => sanitize_text_field( $raw['client_id'] ?? '' ), 'client_secret' => ! empty( $raw['client_secret'] ) ? self::encrypt( sanitize_text_field( $raw['client_secret'] ) ) : $old['client_secret'], 'company_id' => absint( $raw['company_id'] ?? 0 ), 'refresh_token' => $old['refresh_token'], 'connected_at' => $old['connected_at'] ), false ); }
	public static function save_refresh_token( string $token ): void { $settings = self::get(); $settings['refresh_token'] = self::encrypt( $token ); $settings['connected_at'] = current_time( 'mysql', true ); update_option( self::OPTION, $settings, false ); }
	public static function configured(): bool { $value = self::get(); return (bool) ( $value['client_id'] && $value['client_secret'] && $value['company_id'] ); }
	public static function callback_url(): string { return rest_url( 'onloi-b2b/v1/parasut/callback' ); }
	public static function secret(): string { return self::decrypt( (string) self::get()['client_secret'] ); }
	private static function encrypt( string $value ): string { $iv = random_bytes( 16 ); $cipher = openssl_encrypt( $value, 'aes-256-cbc', hash( 'sha256', wp_salt( 'auth' ), true ), OPENSSL_RAW_DATA, $iv ); return base64_encode( $iv . $cipher ); }
	private static function decrypt( string $value ): string { $raw = base64_decode( $value, true ); if ( false === $raw || strlen( $raw ) < 17 ) { return ''; } return (string) openssl_decrypt( substr( $raw, 16 ), 'aes-256-cbc', hash( 'sha256', wp_salt( 'auth' ), true ), OPENSSL_RAW_DATA, substr( $raw, 0, 16 ) ); }
}
