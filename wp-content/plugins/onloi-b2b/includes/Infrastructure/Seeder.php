<?php
namespace OnloiB2B\Infrastructure;

defined( 'ABSPATH' ) || exit;

/** Development-only synthetic data. It is enabled solely by the local Docker config. */
final class Seeder {
	public function seed(): void {
		$this->seed_pending_application();
		$this->seed_demo_partner();
		$this->seed_portal_content();
	}

	private function seed_pending_application(): void {
		global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_applications';
		$email = 'demo.basvuru@example.test';
		if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE email = %s", $email ) ) ) {
			return;
		}
		$wpdb->insert( $table, array(
			'company_name' => 'Demo Başvuru Ltd. Şti.',
			'contact_name' => 'Deniz Demo',
			'email' => $email,
			'phone' => '+90 555 000 00 01',
			'category' => 'dealer',
			'tax_number' => '1111111111',
			'status' => 'pending',
			'created_at' => current_time( 'mysql', true ),
		) );
	}

	private function seed_demo_partner(): void {
		$email = 'demo.partner@example.test';
		$user  = get_user_by( 'email', $email );
		if ( ! $user ) {
			$user_id = wp_insert_user( array(
				'user_login' => 'demo_partner',
				'user_email' => $email,
				'display_name' => 'Demo Partner',
				'user_pass' => 'DemoPartner!2026',
				'role' => 'b2b_partner',
			) );
			if ( is_wp_error( $user_id ) ) {
				return;
			}
			$user = get_user_by( 'id', $user_id );
		}
		$user->set_role( 'b2b_partner' );

		global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_customers';
		if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE user_id = %d", $user->ID ) ) ) {
			return;
		}
		$now = current_time( 'mysql', true );
		$wpdb->insert( $table, array(
			'user_id' => $user->ID,
			'company_name' => 'Demo Yetkili Satıcı A.Ş.',
			'category' => 'authorized_seller',
			'status' => 'active',
			'tax_number' => '2222222222',
			'created_at' => $now,
			'updated_at' => $now,
		) );
	}

	private function seed_portal_content(): void {
		global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_content';
		if ( $wpdb->get_var( "SELECT id FROM $table LIMIT 1" ) ) { return; }
		$now = current_time( 'mysql', true );
		$items = array(
			array( 'sales_suggestion', 'Bu ayın odağı: Demo Seri', 'Müşterilerinizle görüşürken Demo Seri ürün grubuna ağırlık verin. Teknik faydalarını ve hızlı tedarik avantajını öne çıkarın.', 'authorized_seller' ),
			array( 'new_product', 'Demo Pro Serisi yayında', 'Yeni ürün ailesi için güncel katalog ve aylık fiyat listesi yakında portalınıza eklenecek.', 'all' ),
			array( 'announcement', 'Kasım partner bülteni', 'Yeni ürün, güncel doküman ve satış ekiplerimizden öneriler bu ekranda paylaşılacaktır.', 'all' ),
			array( 'campaign', 'Aralık erken planlama fırsatı', 'Gelecek dönem kampanya detayları yayınlandığında yalnızca yetkili müşteri grupları görebilecektir.', 'dealer' ),
		);
		foreach ( $items as $item ) {
			$wpdb->insert( $table, array( 'content_type' => $item[0], 'title' => $item[1], 'body' => $item[2], 'audience' => $item[3], 'published_at' => $now, 'created_at' => $now ) );
		}
	}
}
