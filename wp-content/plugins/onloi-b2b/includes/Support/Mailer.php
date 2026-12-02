<?php
namespace OnloiB2B\Support;

defined( 'ABSPATH' ) || exit;

final class Mailer {
	public static function send_partner_invitation( \WP_User $user, object $application, string $reset_url ): bool {
		if ( ! ExternalIO::allowed() ) {
			return false;
		}

		$brand   = BrandSettings::get();
		$subject = sprintf( __( '%s B2B hesabınız onaylandı', 'onloi-b2b' ), $brand['brand_name'] );
		$message = sprintf(
			__( "Merhaba %1\$s,\n\n%2\$s B2B başvurunuz onaylandı.\n\nBayi hesabınızı kullanmaya başlamak için aşağıdaki bağlantıdan parolanızı oluşturun:\n\n%3\$s\n\nBu bağlantı tek kullanımlıktır.\n\nB2B giriş sayfası: %4\$s", 'onloi-b2b' ),
			$user->display_name,
			$brand['brand_name'],
			$reset_url,
			self::login_url()
		);

		return (bool) wp_mail( $user->user_email, $subject, $message, array( 'Content-Type: text/plain; charset=UTF-8' ) );
	}

	public static function send_new_order_notice( int $order_id, object $customer, array $items ): bool {
		$brand = BrandSettings::get();
		$to    = sanitize_email( $brand['contact_email'] ?: get_option( 'admin_email' ) );
		if ( ! $to ) {
			return false;
		}

		$user  = get_user_by( 'id', (int) $customer->user_id );
		$lines = array();
		foreach ( $items as $item ) {
			$lines[] = sprintf( '- %s (%s) | adet: %d', $item['product']->name, $item['product']->reference, (int) $item['quantity'] );
		}
		$subject = sprintf( '%s B2B yeni talep #%d', $brand['brand_name'], $order_id );
		$message = sprintf(
			"Yeni bir B2B talebi alındı.\n\nTalep no: #%1\$d\nFirma: %2\$s\nBayi hesabı: %3\$s\n\nÜrünler:\n%4\$s\n\nB2B yönetim panelindeki Talepler bölümünden talebi inceleyebilirsiniz.",
			$order_id,
			$customer->company_name,
			$user ? $user->user_email : '',
			implode( "\n", $lines )
		);

		return (bool) wp_mail( $to, $subject, $message, array( 'Content-Type: text/plain; charset=UTF-8' ) );
	}

	public static function send_order_status_notice( object $order, object $customer, string $status, string $admin_note = '' ): bool {
		if ( ! ExternalIO::allowed() ) {
			return false;
		}

		$user = get_user_by( 'id', (int) $customer->user_id );
		$to   = $user ? sanitize_email( $user->user_email ) : '';
		if ( ! $to ) {
			return false;
		}

		$brand   = BrandSettings::get();
		$subject = sprintf( '%s B2B talep #%d güncellendi: %s', $brand['brand_name'], (int) $order->id, OrderStatus::label( $status ) );
		$message = sprintf(
			"Merhaba %1\$s,\n\nB2B talep #%2\$d numaralı talebinizin durumu güncellendi.\n\nYeni durum: %3\$s\n",
			$user->display_name,
			(int) $order->id,
			OrderStatus::label( $status )
		);
		if ( '' !== trim( $admin_note ) ) {
			$message .= "\nEkibimizin mesajı:\n" . $admin_note . "\n";
		}
		$message .= "\nTalebinizi B2B portalındaki Taleplerim bölümünden takip edebilirsiniz.\n";

		return (bool) wp_mail( $to, $subject, $message, array( 'Content-Type: text/plain; charset=UTF-8' ) );
	}

	private static function login_url(): string {
		$page_id = absint( get_option( 'onloi_b2b_page_login' ) );
		return $page_id ? (string) get_permalink( $page_id ) : wp_login_url();
	}
}
