<?php
/**
 * Plugin Name: Onloi Fix Localhost URLs
 * Description: Fixes local dev URLs and IP:port preview (icons/CSS) before DNS cutover.
 */

if ( getenv( 'WP_DYNAMIC_HOME' ) === '1' ) {
	return;
}

/**
 * @return string|null Current site origin when previewing via IP:port.
 */
function onloi_fix_request_origin() {
	if ( empty( $_SERVER['HTTP_HOST'] ) ) {
		return null;
	}
	$host = (string) $_SERVER['HTTP_HOST'];
	if ( ! preg_match( '/^\d{1,3}(?:\.\d{1,3}){3}(?::\d+)?$/', $host ) ) {
		return null;
	}
	$scheme = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';

	return $scheme . '://' . $host;
}

/**
 * @return string[]
 */
function onloi_fix_localhost_sources() {
	return array(
		'http://localhost:8080',
		'http://127.0.0.1:8080',
		'https://localhost:8080',
		'https://127.0.0.1:8080',
		'http:\/\/localhost:8080',
		'http:\/\/127.0.0.1:8080',
	);
}

/**
 * @return string[]
 */
function onloi_fix_canonical_site_hosts() {
	return array(
		'https://onloi.com',
		'http://onloi.com',
		'https://www.onloi.com',
		'http://www.onloi.com',
		'//onloi.com',
		'//www.onloi.com',
		'https:\/\/onloi.com',
		'http:\/\/onloi.com',
	);
}

/**
 * Override WP home/siteurl during IP:port preview so canonical redirects keep the port.
 *
 * @param mixed $pre_option
 * @return mixed
 */
function onloi_fix_pre_option_url( $pre_option ) {
	$origin = onloi_fix_request_origin();
	if ( $origin ) {
		return $origin;
	}

	return $pre_option;
}

add_filter( 'pre_option_home', 'onloi_fix_pre_option_url' );
add_filter( 'pre_option_siteurl', 'onloi_fix_pre_option_url' );

add_filter(
	'redirect_canonical',
	static function ( $redirect_url, $requested_url ) {
		if ( onloi_fix_request_origin() ) {
			return false;
		}

		return $redirect_url;
	},
	10,
	2
);

/**
 * @param string $value
 * @return string
 */
function onloi_fix_url_string( $value ) {
	if ( ! is_string( $value ) || $value === '' ) {
		return $value;
	}

	$target = onloi_fix_request_origin();
	if ( ! $target ) {
		$target = home_url() ?: 'https://onloi.com';
	}

	$value = str_replace( onloi_fix_localhost_sources(), $target, $value );
	if ( onloi_fix_request_origin() ) {
		$value = str_replace( onloi_fix_canonical_site_hosts(), $target, $value );
	}

	return $value;
}

add_filter( 'the_content', 'onloi_fix_url_string', 9999 );
add_filter( 'widget_text', 'onloi_fix_url_string', 9999 );
add_filter( 'widget_text_content', 'onloi_fix_url_string', 9999 );
add_filter( 'wp_get_attachment_url', 'onloi_fix_url_string', 9999 );
add_filter( 'style_loader_src', 'onloi_fix_url_string', 9999 );
add_filter( 'script_loader_src', 'onloi_fix_url_string', 9999 );
add_filter( 'plugins_url', 'onloi_fix_url_string', 9999 );
add_filter( 'content_url', 'onloi_fix_url_string', 9999 );
add_filter( 'script_loader_tag', 'onloi_fix_url_string', 9999 );
add_filter( 'style_loader_tag', 'onloi_fix_url_string', 9999 );
add_filter( 'wp_calculate_image_srcset', 'onloi_fix_localhost_srcset', 9999, 5 );

/**
 * @param array|false $sources
 * @return array|false
 */
function onloi_fix_localhost_srcset( $sources ) {
	if ( ! is_array( $sources ) ) {
		return $sources;
	}
	foreach ( $sources as $width => $source ) {
		if ( isset( $source['url'] ) ) {
			$sources[ $width ]['url'] = onloi_fix_url_string( $source['url'] );
		}
	}

	return $sources;
}

add_action(
	'template_redirect',
	static function () {
		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
			return;
		}
		ob_start(
			static function ( $html ) {
				return onloi_fix_url_string( $html );
			}
		);
	},
	0
);
