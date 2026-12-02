<?php
/**
 * Plugin Name: Onloi Local Performance
 * Description: Speed tweaks for Docker local development only.
 */


if ( getenv( 'ONLOI_LOCAL_PERF' ) !== '1' ) {
	return;
}

/**
 * @return bool
 */
function onloi_local_is_admin_request() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return true;
	}

	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '';

	return str_contains( $uri, '/wp-admin' ) || str_contains( $uri, '/wp-login.php' );
}

/**
 * Plugins not needed for local frontend preview (admin stays full).
 *
 * @return string[]
 */
function onloi_local_disabled_frontend_plugins() {
	$disabled = array(
		'google-site-kit/google-site-kit.php',
		'tawkto-live-chat/tawkto.php',
		'advanced-google-recaptcha/advanced-google-recaptcha.php',
		'forminator/forminator.php',
		'envato-elements/envato-elements.php',
		'emailkit/EmailKit.php',
		'wp-mail-smtp/wp_mail_smtp.php',
		'simple-history/index.php',
		'imagify/imagify.php',
		'popup-maker/popup-maker.php',
		'popup-builder-block/popup-builder-block.php',
		'wp-fastest-cache/wpFastestCache.php',
		'limit-login-attempts-reloaded/limit-login-attempts-reloaded.php',
		'wp-social/wp-social.php',
		'insert-headers-and-footers/ihaf.php',
		'wordpress-seo/wp-seo.php',
		'code-snippets/code-snippets.php',
		'redirection/redirection.php',
		'metform/metform.php',
		'wp-crontrol/wp-crontrol.php',
		'wp-maximum-upload-file-size/wp-maximum-upload-file-size.php',
	);

	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) $_SERVER['REQUEST_URI'] : '/';
	$needs_translatepress = str_starts_with( $uri, '/en' ) || str_contains( $uri, 'trp-edit-translation' );

	if ( ! $needs_translatepress ) {
		$disabled[] = 'translatepress-business/index.php';
		$disabled[] = 'translatepress-multilingual/index.php';
	}

	return $disabled;
}

add_filter(
	'option_active_plugins',
	static function ( $plugins ) {
		if ( ! is_array( $plugins ) || onloi_local_is_admin_request() ) {
			return $plugins;
		}

		return array_values( array_diff( $plugins, onloi_local_disabled_frontend_plugins() ) );
	}
);

add_filter(
	'site_transient_update_plugins',
	static function ( $value ) {
		return false;
	}
);

add_filter(
	'pre_site_transient_update_themes',
	static function ( $value ) {
		return false;
	}
);

add_filter(
	'pre_site_transient_update_core',
	static function ( $value ) {
		return false;
	}
);

add_filter( 'http_request_timeout', static fn() => 2 );

add_filter(
	'pre_http_request',
	static function ( $pre, $parsed_args, $url ) {
		if ( ! is_string( $url ) || onloi_local_is_admin_request() ) {
			return $pre;
		}

		$host = parse_url( $url, PHP_URL_HOST );
		if ( ! is_string( $host ) || $host === '' ) {
			return $pre;
		}

		$blocked = array(
			'google-analytics.com',
			'googletagmanager.com',
			'tawk.to',
			'woocommerce.com',
			'wp.com',
			'jetpack.com',
			'connect.advancedcustomfields.com',
		);

		foreach ( $blocked as $needle ) {
			if ( str_contains( $host, $needle ) ) {
				return new WP_Error( 'onloi_local_http_blocked', 'Blocked for local dev.' );
			}
		}

		return $pre;
	},
	10,
	3
);

add_action(
	'init',
	static function () {
		if ( ! onloi_local_is_admin_request() ) {
			wp_deregister_script( 'heartbeat' );
		}
	},
	1
);
