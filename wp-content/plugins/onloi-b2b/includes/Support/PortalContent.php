<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

final class PortalContent {
	private static $cache = array();

	public const TYPES = array(
		'sales_suggestion' => 'Ayın Satış Önerisi',
		'new_product'      => 'Yeni Ürün',
		'announcement'     => 'Duyuru ve Yenilik',
		'campaign'         => 'Yaklaşan Kampanya',
	);

	public static function for_customer( string $category, string $type, int $limit = 3 ): array {
		if ( ! isset( self::TYPES[ $type ] ) ) { return array(); }
		$limit = max( 1, min( 10, $limit ) );
		$cache_key = $category . ':' . $type . ':' . $limit;
		if ( isset( self::$cache[ $cache_key ] ) ) {
			return self::$cache[ $cache_key ];
		}
		$today = current_time( 'Y-m-d' );
		$posts = get_posts( array(
			'post_type' => 'onloi_b2b_content', 'post_status' => 'publish', 'numberposts' => $limit,
			'orderby' => 'date', 'order' => 'DESC',
			'meta_query' => array(
				'relation' => 'AND',
				array( 'key' => '_onloi_b2b_content_type', 'value' => $type ),
				array( 'relation' => 'OR', array( 'key' => '_onloi_b2b_audience', 'value' => 'all' ), array( 'key' => '_onloi_b2b_audience', 'value' => $category ) ),
				array( 'relation' => 'OR', array( 'key' => '_onloi_b2b_starts_at', 'compare' => 'NOT EXISTS' ), array( 'key' => '_onloi_b2b_starts_at', 'value' => '', 'compare' => '=' ), array( 'key' => '_onloi_b2b_starts_at', 'value' => $today, 'compare' => '<=', 'type' => 'DATE' ) ),
				array( 'relation' => 'OR', array( 'key' => '_onloi_b2b_ends_at', 'compare' => 'NOT EXISTS' ), array( 'key' => '_onloi_b2b_ends_at', 'value' => '', 'compare' => '=' ), array( 'key' => '_onloi_b2b_ends_at', 'value' => $today, 'compare' => '>=', 'type' => 'DATE' ) ),
			),
		) );
		$result = array();
		foreach ( $posts as $post ) {
			$result[] = (object) array( 'id' => $post->ID, 'title' => $post->post_title, 'body' => self::post_body( $post ), 'published_at' => $post->post_date_gmt, 'image_url' => (string) get_the_post_thumbnail_url( $post, 'large' ), 'source' => 'elementor' );
		}
		if ( count( $result ) >= $limit ) {
			self::$cache[ $cache_key ] = $result;
			return self::$cache[ $cache_key ];
		}
		global $wpdb;
		$remaining = $limit - count( $result );
		$sql = $wpdb->prepare( "SELECT id, title, body, published_at FROM {$wpdb->prefix}onloi_b2b_content WHERE content_type = %s AND audience IN ('all', %s) AND published_at IS NOT NULL AND published_at <= %s ORDER BY published_at DESC LIMIT %d", $type, $category, current_time( 'mysql', true ), $remaining );
		self::$cache[ $cache_key ] = array_merge( $result, $wpdb->get_results( $sql ) ?: array() );
		return self::$cache[ $cache_key ];
	}

	private static function post_body( \WP_Post $post ): string {
		if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->db->is_built_with_elementor( $post->ID ) ) {
			return (string) \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $post->ID, true );
		}
		return apply_filters( 'the_content', $post->post_content );
	}

	public static function audience_options(): array {
		return array( 'all' => __( 'Tüm B2B müşterileri', 'onloi-b2b' ) ) + CustomerCategories::all();
	}
}
