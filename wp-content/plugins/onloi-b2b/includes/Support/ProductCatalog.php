<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Reads products from WooCommerce (or the portal fallback post type).
 * Returned prices are informational only; the portal never performs checkout.
 */
final class ProductCatalog {
	private static $query_cache = array();

	public static function all( ?object $customer = null, int $limit = 100, array $args = array() ): array {
		return self::query( $customer, array_merge( array( 'limit' => $limit, 'orderby' => 'title', 'order' => 'ASC' ), $args ) );
	}

	/** Return newest published products first. */
	public static function latest_products( ?object $customer = null, int $limit = 6, array $args = array() ): array {
		$args = array_merge( array( 'limit' => $limit, 'orderby' => 'date', 'order' => 'DESC', 'filter' => 'all' ), $args );
		return self::query( $customer, $args );
	}

	public static function find( int $id, ?object $customer = null ): ?object {
		foreach ( self::all( $customer, 200 ) as $product ) {
			if ( (int) $product->id === $id ) {
				return $product;
			}
		}
		return null;
	}

	public static function selected( array $ids, ?object $customer = null, string $pricing_filter = 'all' ): array {
		$ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
		if ( ! $ids ) {
			return array();
		}

		$products = array();
		if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' ) ) {
			foreach ( $ids as $id ) {
				$row = wc_get_product( $id );
				if ( ! $row || 'publish' !== get_post_status( $id ) ) {
					continue;
				}
				$products[] = self::map_woocommerce_product( $row );
			}
		} else {
			$posts = get_posts( array( 'post_type' => 'onloi_b2b_product', 'post_status' => 'publish', 'posts_per_page' => count( $ids ), 'post__in' => $ids, 'orderby' => 'post__in' ) );
			$products = self::map_portal_posts( $posts );
		}

		$products = self::hydrate_products( $products, $customer, $pricing_filter );
		$by_id    = array();
		foreach ( $products as $product ) {
			$by_id[ (int) $product->id ] = $product;
		}

		$result = array();
		foreach ( $ids as $id ) {
			if ( isset( $by_id[ $id ] ) ) {
				$result[] = $by_id[ $id ];
			}
		}
		return $result;
	}

	public static function new_products( ?object $customer = null, int $limit = 6 ): array {
		return self::latest_products( $customer, $limit, array( 'filter' => 'marked_new' ) );
	}

	/** Options used by Elementor's multi-select control. */
	public static function product_options( int $limit = 200 ): array {
		$options = array();
		if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_products' ) ) {
			$rows = wc_get_products( array( 'status' => 'publish', 'limit' => max( 1, min( 200, $limit ) ), 'orderby' => 'title', 'order' => 'ASC', 'visibility' => 'visible' ) );
			foreach ( $rows as $row ) {
				$options[ (string) $row->get_id() ] = $row->get_name();
			}
			return $options;
		}

		$posts = get_posts( array( 'post_type' => 'onloi_b2b_product', 'post_status' => 'publish', 'posts_per_page' => max( 1, min( 200, $limit ) ), 'orderby' => 'title', 'order' => 'ASC' ) );
		foreach ( $posts as $post ) {
			$options[ (string) $post->ID ] = $post->post_title;
		}
		return $options;
	}

	public static function category_options(): array {
		$options = array( '' => __( 'Tüm kategoriler', 'onloi-b2b' ) );
		$taxonomy = taxonomy_exists( 'product_cat' ) ? 'product_cat' : 'onloi_b2b_product_category';
		$terms    = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) );
		if ( is_wp_error( $terms ) ) {
			return $options;
		}
		foreach ( $terms as $term ) {
			$options[ $term->slug ] = $term->name;
		}
		return $options;
	}

	private static function query( ?object $customer, array $args ): array {
		$limit    = max( 1, min( 200, absint( $args['limit'] ?? 6 ) ) );
		$orderby  = sanitize_key( (string) ( $args['orderby'] ?? 'date' ) );
		$order    = 'ASC' === strtoupper( (string) ( $args['order'] ?? 'DESC' ) ) ? 'ASC' : 'DESC';
		$filter   = sanitize_key( (string) ( $args['filter'] ?? 'all' ) );
		$requested_pricing_filter = $args['pricing_filter'] ?? 'all';
		$pricing_filter = in_array( $requested_pricing_filter, array( 'all', 'defined' ), true ) ? $requested_pricing_filter : 'all';
		$category = sanitize_title( (string) ( $args['category'] ?? '' ) );
		$cache_key = md5( serialize( array( (int) ( $customer->id ?? 0 ), $limit, $orderby, $order, $filter, $pricing_filter, $category ) ) );
		if ( isset( self::$query_cache[ $cache_key ] ) ) {
			return self::$query_cache[ $cache_key ];
		}
		// Dashboard widgets only need a small visibility buffer. The full catalog
		// still loads the complete allowed window because filtering is post-query.
		$fetch_limit = 'marked_new' === $filter ? 200 : ( $limit <= 12 ? min( 200, max( 24, $limit * 4 ) ) : 200 );

		$query_args = array(
			'status'     => 'publish',
			'limit'      => $fetch_limit,
			'orderby'    => in_array( $orderby, array( 'date', 'modified', 'title', 'menu_order', 'rand' ), true ) ? $orderby : 'date',
			'order'      => $order,
			'visibility' => 'visible',
		);
		if ( $category ) {
			$query_args['category'] = $category;
		}
		if ( 'featured' === $filter ) {
			$query_args['featured'] = true;
		}
		if ( 'in_stock' === $filter ) {
			$query_args['stock_status'] = 'instock';
		}

		$products = class_exists( 'WooCommerce' ) ? self::woocommerce_products( $fetch_limit, $query_args ) : array();
		if ( ! $products ) {
			$products = self::portal_products( $fetch_limit, $query_args );
		}
		$products = apply_filters( 'onloi_b2b_product_catalog', $products, $customer, 200 );
		$products = self::hydrate_products( $products, $customer, $pricing_filter );

		if ( 'marked_new' === $filter ) {
			$products = array_values( array_filter( $products, static fn( object $product ): bool => ! empty( $product->new_product ) ) );
		}

		self::$query_cache[ $cache_key ] = array_slice( $products, 0, $limit );
		return self::$query_cache[ $cache_key ];
	}

	private static function hydrate_products( array $products, ?object $customer, string $pricing_filter = 'all' ): array {
		$products = self::visible_products( $products, $customer );
		$rules   = $customer ? PriceRules::for_customer( $customer, array_map( static fn( object $product ): int => (int) $product->id, $products ) ) : array();
		$legacy_discount = $customer ? CustomerCommercialData::overview( (int) $customer->id )['discount_rate'] : null;

		foreach ( $products as &$product ) {
			$rule                        = $rules[ (int) $product->id ] ?? null;
			$product->has_customer_price = $rule && (int) $rule->product_id > 0 && ! ( 'discount' === $rule->pricing_mode && 0.0 === (float) $rule->pricing_value );
			$product->has_price_rule     = (bool) $rule || null !== $legacy_discount;
			$product->long_description   = (string) $product->description;
			if ( $rule ) {
				$calculation           = PriceRules::calculate( $product->list_price, $rule );
				$product->partner_price = $calculation['price'];
				$product->discount_rate = $calculation['discount_rate'];
				$product->price_rule    = $rule;
			} else {
				$product->partner_price = null === $legacy_discount || null === $product->list_price ? null : round( (float) $product->list_price * ( 1 - ( (float) $legacy_discount / 100 ) ), 2 );
				$product->discount_rate = null === $legacy_discount ? 0.0 : (float) $legacy_discount;
				$product->price_rule    = null;
			}
		}
		unset( $product );

		if ( $customer && 'defined' === $pricing_filter ) {
			// "Defined products" means an explicit product-level rule. A
			// customer-wide catalog rule must not make every product appear here.
			$products = array_values( array_filter( $products, static fn( object $product ): bool => ! empty( $product->has_customer_price ) ) );
		}
		return $products;
	}

	private static function woocommerce_products( int $limit, array $query_args = array() ): array {
		if ( ! function_exists( 'wc_get_products' ) ) {
			return array();
		}
		$args = array_merge( array( 'status' => 'publish', 'limit' => max( 1, min( 200, $limit ) ), 'orderby' => 'date', 'order' => 'DESC', 'visibility' => 'visible' ), $query_args );
		return array_map( array( self::class, 'map_woocommerce_product' ), wc_get_products( $args ) );
	}

	private static function map_woocommerce_product( object $row ): object {
		$price = $row->get_regular_price();
		if ( '' === $price ) {
			$price = $row->get_price();
		}
		$id         = (int) $row->get_id();
		$categories = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'all' ) );
		return (object) array(
			'id'                  => $id,
			'reference'           => (string) ( get_post_meta( $id, '_product_code', true ) ?: 'wc:' . $id ),
			'name'                => $row->get_name(),
			'description'         => wp_trim_words( wp_strip_all_tags( $row->get_short_description() ?: $row->get_description() ), 28 ),
			'long_description'    => (string) ( $row->get_description() ?: $row->get_short_description() ),
			'image_url'           => (string) wp_get_attachment_image_url( $row->get_image_id(), 'full' ),
			'permalink'           => (string) get_permalink( $id ),
			'categories'          => is_wp_error( $categories ) ? array() : $categories,
			'list_price'          => '' === $price ? null : (float) $price,
			'currency'            => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'TRY',
			'source'              => 'woocommerce',
			'visibility_scope'    => (string) get_post_meta( $id, '_onloi_b2b_visibility_scope', true ),
			'customer_ids'        => (string) get_post_meta( $id, '_onloi_b2b_customer_ids', true ),
			'customer_categories' => (string) get_post_meta( $id, '_onloi_b2b_customer_categories', true ),
			'new_product'         => ( method_exists( $row, 'is_featured' ) && $row->is_featured() ) || (bool) get_post_meta( $id, '_onloi_b2b_new_product', true ),
		);
	}

	private static function portal_products( int $limit, array $query_args = array() ): array {
		$args = array( 'post_type' => 'onloi_b2b_product', 'post_status' => 'publish', 'posts_per_page' => max( 1, min( 200, $limit ) ), 'orderby' => $query_args['orderby'] ?? 'date', 'order' => $query_args['order'] ?? 'DESC' );
		if ( ! empty( $query_args['category'] ) ) {
			$args['tax_query'] = array( array( 'taxonomy' => 'onloi_b2b_product_category', 'field' => 'slug', 'terms' => $query_args['category'] ) );
		}
		return self::map_portal_posts( get_posts( $args ) );
	}

	private static function map_portal_posts( array $posts ): array {
		$result = array();
		foreach ( $posts as $post ) {
			$price      = get_post_meta( $post->ID, '_onloi_b2b_list_price', true );
			$categories = wp_get_post_terms( $post->ID, 'onloi_b2b_product_category', array( 'fields' => 'all' ) );
			$result[] = (object) array(
				'id'                  => (int) $post->ID,
				'reference'           => (string) ( get_post_meta( $post->ID, '_onloi_b2b_product_code', true ) ?: 'portal:' . $post->ID ),
				'name'                => $post->post_title,
				'description'         => wp_trim_words( wp_strip_all_tags( $post->post_content ), 28 ),
				'long_description'    => (string) $post->post_content,
				'image_url'           => (string) get_the_post_thumbnail_url( $post, 'full' ),
				'permalink'           => (string) get_permalink( $post->ID ),
				'categories'          => is_wp_error( $categories ) ? array() : $categories,
				'list_price'          => '' === $price ? null : (float) $price,
				'currency'            => get_post_meta( $post->ID, '_onloi_b2b_currency', true ) ?: 'TRY',
				'source'              => 'portal',
				'visibility_scope'    => (string) get_post_meta( $post->ID, '_onloi_b2b_visibility_scope', true ),
				'customer_ids'        => (string) get_post_meta( $post->ID, '_onloi_b2b_customer_ids', true ),
				'customer_categories' => (string) get_post_meta( $post->ID, '_onloi_b2b_customer_categories', true ),
				'new_product'         => (bool) get_post_meta( $post->ID, '_onloi_b2b_new_product', true ),
			);
		}
		return $result;
	}

	private static function visible_products( array $products, ?object $customer ): array {
		if ( ! $customer ) {
			return $products;
		}
		return array_values( array_filter( $products, static function ( object $product ) use ( $customer ): bool {
			$scope              = sanitize_key( (string) ( $product->visibility_scope ?? '' ) );
			$customer_ids       = self::csv_values( (string) ( $product->customer_ids ?? '' ) );
			$customer_categories = self::csv_values( (string) ( $product->customer_categories ?? '' ) );
			if ( ! $scope && $customer_ids ) {
				$scope = 'customer';
			}
			if ( ! $scope && $customer_categories ) {
				$scope = 'category';
			}
			$restricted = in_array( $scope, array( 'customer', 'category', 'customer_category', 'special' ), true );
			if ( 'customer' === $scope ) {
				$allowed = in_array( (string) absint( $customer->id ), $customer_ids, true );
			} elseif ( in_array( $scope, array( 'category', 'customer_category', 'special' ), true ) ) {
				$allowed = in_array( sanitize_key( (string) $customer->category ), $customer_categories, true );
			} else {
				$allowed = true;
			}
			$product->is_customer_specific = $restricted || ! empty( $product->has_customer_price );
			return $allowed;
		} ) );
	}

	private static function csv_values( string $value ): array {
		return array_values( array_filter( array_map( static fn( string $item ): string => sanitize_key( trim( $item ) ), explode( ',', $value ) ) ) );
	}
}
