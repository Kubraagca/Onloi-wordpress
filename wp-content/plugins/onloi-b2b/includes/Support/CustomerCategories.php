<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

final class CustomerCategories {
	public static function all(): array {
		return array(
			'main_distributor' => __( 'Ana Dağıtıcı', 'onloi-b2b' ),
			'dealer'           => __( 'Bayi', 'onloi-b2b' ),
			'authorized_seller'=> __( 'Yetkili Satıcı', 'onloi-b2b' ),
			'special'          => __( 'Özel Sınıflandırma', 'onloi-b2b' ),
		);
	}

	public static function label( string $category ): string {
		return self::all()[ $category ] ?? $category;
	}

	public static function valid( string $category ): bool {
		return array_key_exists( $category, self::all() );
	}
}
