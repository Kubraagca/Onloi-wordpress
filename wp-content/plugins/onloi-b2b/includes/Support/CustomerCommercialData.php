<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

final class CustomerCommercialData {
	private static $overview_cache = array();

	public static function overview( int $customer_id ): array {
		if ( isset( self::$overview_cache[ $customer_id ] ) ) {
			return self::$overview_cache[ $customer_id ];
		}
		global $wpdb;
		$now      = current_time( 'Y-m-d', true );
		$customer = $wpdb->get_row( $wpdb->prepare( "SELECT category FROM {$wpdb->prefix}onloi_b2b_customers WHERE id = %d", $customer_id ) );
		$rule = $customer ? $wpdb->get_row( $wpdb->prepare( "SELECT pricing_mode, pricing_value FROM {$wpdb->prefix}onloi_b2b_price_rules WHERE is_active = 1 AND product_id = 0 AND (starts_at IS NULL OR starts_at <= %s) AND (ends_at IS NULL OR ends_at >= %s) AND ((target_type = 'customer' AND target_reference = %s) OR (target_type = 'category' AND target_reference = %s)) ORDER BY CASE WHEN target_type = 'customer' THEN 1 ELSE 0 END DESC, id DESC LIMIT 1", $now, $now, (string) $customer_id, $customer->category ) ) : null;
		$discount = $rule && 'discount' === $rule->pricing_mode ? $rule->pricing_value : $wpdb->get_var( $wpdb->prepare( "SELECT discount_rate FROM {$wpdb->prefix}onloi_b2b_discounts WHERE customer_id = %d AND scope_type = 'global' AND (starts_at IS NULL OR starts_at <= %s) AND (ends_at IS NULL OR ends_at >= %s) ORDER BY id DESC LIMIT 1", $customer_id, $now, $now ) );
		$bonus    = $wpdb->get_var( $wpdb->prepare( "SELECT COALESCE(SUM(balance), 0) FROM {$wpdb->prefix}onloi_b2b_bonuses WHERE customer_id = %d AND (expires_at IS NULL OR expires_at >= %s)", $customer_id, $now ) );
		self::$overview_cache[ $customer_id ] = array( 'discount_rate' => null === $discount ? null : (float) $discount, 'bonus_balance' => (float) $bonus );
		return self::$overview_cache[ $customer_id ];
	}
}
