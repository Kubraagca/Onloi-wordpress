<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

final class OrderStatus {
	public static function all(): array {
		return array(
			'requested'  => __( 'Talep alındı', 'onloi-b2b' ),
			'processing' => __( 'İnceleniyor', 'onloi-b2b' ),
			'approved'   => __( 'Onaylandı', 'onloi-b2b' ),
			'rejected'   => __( 'Reddedildi', 'onloi-b2b' ),
			'completed'  => __( 'Tamamlandı', 'onloi-b2b' ),
			'cancelled'  => __( 'İptal edildi', 'onloi-b2b' ),
		);
	}

	public static function label( string $status ): string {
		$statuses = self::all();
		return $statuses[ $status ] ?? $status;
	}

	public static function is_valid( string $status ): bool {
		return isset( self::all()[ $status ] );
	}
}
