<?php
namespace OnloiB2B\Integrations;

use OnloiB2B\Support\CustomerCategories;
use OnloiB2B\Support\ExternalIO;

defined( 'ABSPATH' ) || exit;

/**
 * Captures the existing corporate Contact Form 7 dealer form as a B2B
 * application without changing Contact Form 7 or the active theme.
 */
final class ContactForm7Bridge {
	private const FORM_ID = 1887;

	public function register(): void {
		add_action( 'wpcf7_before_send_mail', array( $this, 'capture_application' ), 10, 3 );
		add_filter( 'wpcf7_skip_mail', array( $this, 'skip_local_mail' ), 10, 2 );
		add_filter( 'wpcf7_skip_spam_check', array( $this, 'skip_local_spam_check' ), 10, 2 );
		add_filter( 'wpcf7_display_message', array( $this, 'display_message' ), 10, 2 );
	}

	public function capture_application( $contact_form, &$abort, $submission ): void {
		if ( ! $this->is_target_form( $contact_form ) || ! is_object( $submission ) || ! method_exists( $submission, 'get_posted_data' ) ) {
			return;
		}
		$GLOBALS['onloi_b2b_cf7_form'] = self::FORM_ID;

		$posted = (array) $submission->get_posted_data();
		$data   = array(
			'company_name' => $this->value( $posted, 'cari-unvan' ),
			'contact_name' => $this->value( $posted, 'isim-soyisim' ),
			'email'        => sanitize_email( $this->value( $posted, 'email' ) ),
			'phone'        => $this->value( $posted, 'telefon' ),
			'category'     => $this->category( $posted ),
			'tax_number'   => $this->value( $posted, 'vergi-numarasi' ),
		);

		// Contact Form 7 has already validated required fields at this point.
		// Keep this guard so malformed direct requests never create a bad record.
		if ( ! $data['company_name'] || ! $data['contact_name'] || ! is_email( $data['email'] ) || ! $data['phone'] ) {
			return;
		}

		$extra = array();
		foreach ( array( 'il-ilce', 'acik-adres', 'bayilik-durumu', 'pulmer-durumu', 'oncden-satis', 'bayilik-detay' ) as $field ) {
			if ( isset( $posted[ $field ] ) ) {
				$extra[ $field ] = $this->value( $posted, $field );
			}
		}
		$extra['source'] = 'contact-form-7';

		global $wpdb;
		$inserted = $wpdb->insert(
			$wpdb->prefix . 'onloi_b2b_applications',
			$data + array(
				'status'     => 'pending',
				'notes'      => wp_json_encode( $extra, JSON_UNESCAPED_UNICODE ),
				'created_at' => current_time( 'mysql', true ),
			)
		);

		if ( false === $inserted ) {
			$abort = true;
		}
	}

	public function skip_local_mail( bool $skip, $contact_form ): bool {
		if ( $this->is_target_form( $contact_form ) && ! ExternalIO::allowed() ) {
			return true;
		}
		return $skip;
	}

	public function skip_local_spam_check( bool $skip, $submission ): bool {
		if ( ExternalIO::allowed() || ! is_object( $submission ) || ! method_exists( $submission, 'get_contact_form' ) ) {
			return $skip;
		}
		return $this->is_target_form( $submission->get_contact_form() ) ? true : $skip;
	}

	public function display_message( string $message, string $status ): string {
		if ( 'mail_sent_ok' === $status && self::FORM_ID === (int) ( $GLOBALS['onloi_b2b_cf7_form'] ?? 0 ) ) {
			return __( 'Başvurunuz alınmıştır. Bilgileriniz incelendikten sonra sizinle iletişime geçeceğiz.', 'onloi-b2b' );
		}
		return $message;
	}

	private function is_target_form( $contact_form ): bool {
		if ( ! is_object( $contact_form ) || ! method_exists( $contact_form, 'id' ) ) {
			return false;
		}
		return self::FORM_ID === (int) $contact_form->id();
	}

	private function value( array $posted, string $key ): string {
		$value = $posted[ $key ] ?? '';
		if ( is_array( $value ) ) {
			$value = implode( ', ', array_map( 'sanitize_text_field', $value ) );
		}
		return sanitize_text_field( (string) $value );
	}

	private function category( array $posted ): string {
		$category = sanitize_key( $this->value( $posted, 'musteri-kategorisi' ) );
		return CustomerCategories::valid( $category ) ? $category : 'dealer';
	}
}
