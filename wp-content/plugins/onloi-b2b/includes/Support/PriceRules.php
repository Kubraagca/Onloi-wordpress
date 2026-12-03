<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

/**
 * Resolves the effective B2B price rule for a customer.
 *
 * Customer rules win over category rules. Within the same target, the newest
 * rule wins, whether it was applied to one product or the whole catalog.
 */
final class PriceRules {
	private static $customer_cache = array();

	public static function for_customer( object $customer, array $product_ids ): array {
		$product_ids = array_values( array_unique( array_filter( array_map( 'absint', $product_ids ) ) ) );
		if ( ! $product_ids ) {
			return array();
		}
		$cache_key = (int) $customer->id . ':' . implode( ',', $product_ids );
		if ( isset( self::$customer_cache[ $cache_key ] ) ) {
			return self::$customer_cache[ $cache_key ];
		}

		global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_price_rules';
		$now   = current_time( 'Y-m-d', true );
		$placeholders = implode( ',', array_fill( 0, count( $product_ids ), '%d' ) );
		$sql = "SELECT * FROM $table
			WHERE is_active = 1
				AND ( starts_at IS NULL OR starts_at <= %s )
				AND ( ends_at IS NULL OR ends_at >= %s )
				AND ( product_id = 0 OR product_id IN ($placeholders) )
				AND ( ( target_type = 'customer' AND target_reference = %s ) OR ( target_type = 'category' AND target_reference = %s ) )
			ORDER BY id DESC";
		$args = array_merge( array( $now, $now ), $product_ids, array( (string) absint( $customer->id ), (string) $customer->category ) );
		$rules = $wpdb->get_results( $wpdb->prepare( $sql, ...$args ) );
		$resolved = array();

		foreach ( $rules as $rule ) {
			$ids = (int) $rule->product_id ? array( (int) $rule->product_id ) : $product_ids;
			foreach ( $ids as $product_id ) {
				if ( ! isset( $resolved[ $product_id ] ) || self::wins( $rule, $resolved[ $product_id ]['rule'] ) ) {
					$resolved[ $product_id ] = array( 'rule' => $rule );
				}
			}
		}

		self::$customer_cache[ $cache_key ] = array_map( static fn( array $item ) => $item['rule'], $resolved );
		return self::$customer_cache[ $cache_key ];
	}

	public static function calculate( ?float $list_price, ?object $rule ): array {
		if ( ! $rule ) {
			return array( 'price' => $list_price, 'discount_rate' => 0.0, 'rule' => null );
		}
		$value = max( 0, (float) $rule->pricing_value );
		if ( 'fixed' === $rule->pricing_mode ) {
			$price = $value;
			$discount = null !== $list_price && $list_price > 0 ? max( 0, min( 100, ( 1 - ( $price / $list_price ) ) * 100 ) ) : 0.0;
		} elseif ( null === $list_price ) {
			// A list price is required to calculate a monetary partner price, but
			// not to show the percentage rule available for a request.
			return array( 'price' => null, 'discount_rate' => min( 100, $value ), 'rule' => $rule );
		} else {
			$discount = min( 100, $value );
			$price = round( $list_price * ( 1 - ( $discount / 100 ) ), 2 );
		}
		return array( 'price' => $price, 'discount_rate' => $discount, 'rule' => $rule );
	}

	private static function wins( object $candidate, object $current ): bool {
		$candidate_scope = 'customer' === $candidate->target_type ? 1 : 0;
		$current_scope   = 'customer' === $current->target_type ? 1 : 0;
		if ( $candidate_scope !== $current_scope ) {
			return $candidate_scope > $current_scope;
		}

		$candidate_created = (string) ( $candidate->created_at ?? '' );
		$current_created   = (string) ( $current->created_at ?? '' );
		if ( $candidate_created !== $current_created ) {
			return $candidate_created > $current_created;
		}
		return (int) $candidate->id > (int) $current->id;
	}
}
