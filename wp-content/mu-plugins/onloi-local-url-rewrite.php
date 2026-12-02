<?php
/**
 * Plugin Name: Onloi Local URL Rewrite
 * Description: Rewrites production/localhost asset URLs for LAN and dynamic local hosts.
 */

if ( getenv( 'WP_DYNAMIC_HOME' ) !== '1' ) {
	return;
}

/**
 * @return string|null
 */
function onloi_local_base_url() {
	if ( empty( $_SERVER['HTTP_HOST'] ) ) {
		return null;
	}
	$scheme = ( ! empty( $_SERVER['HTTPS'] ) && 'off' !== $_SERVER['HTTPS'] ) ? 'https' : 'http';

	return $scheme . '://' . $_SERVER['HTTP_HOST'];
}

/**
 * @return string[]
 */
function onloi_local_url_sources() {
	return array(
		'https://onloi.com',
		'http://onloi.com',
		'https://www.onloi.com',
		'http://www.onloi.com',
		'http://localhost:8080',
		'http://127.0.0.1:8080',
		'https://onloi.medicomyazilim.com',
		'http://onloi.medicomyazilim.com',
	);
}

/**
 * @param string $value
 * @return string
 */
function onloi_local_rewrite_string( $value ) {
	if ( ! is_string( $value ) || $value === '' ) {
		return $value;
	}

	$base = onloi_local_base_url();
	if ( ! $base ) {
		return $value;
	}

	return str_replace( onloi_local_url_sources(), $base, $value );
}

add_filter( 'the_content', 'onloi_local_rewrite_string', 9999 );
add_filter( 'widget_text', 'onloi_local_rewrite_string', 9999 );
add_filter( 'widget_text_content', 'onloi_local_rewrite_string', 9999 );
add_filter( 'wp_get_attachment_url', 'onloi_local_rewrite_string', 9999 );
add_filter( 'wp_calculate_image_srcset', 'onloi_local_rewrite_srcset', 9999, 5 );

/**
 * @param array|false $sources
 * @return array|false
 */
function onloi_local_rewrite_srcset( $sources ) {
	if ( ! is_array( $sources ) ) {
		return $sources;
	}
	foreach ( $sources as $width => $source ) {
		if ( isset( $source['url'] ) ) {
			$sources[ $width ]['url'] = onloi_local_rewrite_string( $source['url'] );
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
				return onloi_local_rewrite_string( $html );
			}
		);
	},
	0
);
