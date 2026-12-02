<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

final class BrandSettings {
	public const OPTION = 'onloi_b2b_brand_settings';

	public static function defaults(): array {
		return array(
			'brand_name'    => 'Onloi',
			'logo_url'      => '',
			'primary_color' => '#143c5b',
			'contact_email' => '',
			'contact_phone' => '',
			'corporate_site_url'           => home_url( '/' ),
			'elementor_portal_template_id' => 0,
		);
	}

	public static function get(): array {
		$value = get_option( self::OPTION, array() );
		$value = wp_parse_args( is_array( $value ) ? $value : array(), self::defaults() );
		if ( empty( $value['logo_url'] ) ) {
			$value['logo_url'] = self::global_logo_url();
		}
		return $value;
	}

	/**
	 * Resolve the logo used by the site's global header branding.
	 *
	 * The site header is built with an Elementor image widget, so the
	 * WordPress custom_logo setting points to a separate square icon. Prefer
	 * the shared horizontal Onloi logo attachment and retain custom_logo as a
	 * fallback for installations that do not have it.
	 */
	public static function global_logo_url(): string {
		$global_logo = get_page_by_path( 'onloi-logo', OBJECT, 'attachment' );
		if ( $global_logo instanceof \WP_Post ) {
			$url = wp_get_attachment_image_url( (int) $global_logo->ID, 'full' );
			if ( $url ) {
				return (string) $url;
			}
		}

		$custom_logo = absint( get_theme_mod( 'custom_logo' ) );
		return $custom_logo ? (string) wp_get_attachment_image_url( $custom_logo, 'full' ) : '';
	}

	public static function update( array $raw ): void {
		$defaults = self::defaults();
		$color    = sanitize_hex_color( $raw['primary_color'] ?? '' );
		update_option( self::OPTION, array(
			'brand_name'    => sanitize_text_field( $raw['brand_name'] ?? $defaults['brand_name'] ),
			'logo_url'      => esc_url_raw( $raw['logo_url'] ?? '' ),
			'primary_color' => $color ?: $defaults['primary_color'],
			'contact_email' => sanitize_email( $raw['contact_email'] ?? '' ),
			'contact_phone' => sanitize_text_field( $raw['contact_phone'] ?? '' ),
			'corporate_site_url' => esc_url_raw( $raw['corporate_site_url'] ?? $defaults['corporate_site_url'] ),
			'elementor_portal_template_id' => absint( $raw['elementor_portal_template_id'] ?? 0 ),
		), false );
	}
}
