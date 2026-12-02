<?php
namespace OnloiB2B\Admin;

use OnloiB2B\Integrations\Parasut\Settings;

defined( 'ABSPATH' ) || exit;

final class Parasut {
	public function register(): void { add_action( 'admin_menu', array( $this, 'menu' ), 22 ); add_action( 'admin_post_onloi_b2b_save_parasut', array( $this, 'save' ) ); }
	public function menu(): void { add_submenu_page( 'onloi-b2b', __( 'Paraşüt Entegrasyonu', 'onloi-b2b' ), __( 'Paraşüt Entegrasyonu', 'onloi-b2b' ), 'manage_b2b_portal', 'onloi-b2b-parasut', array( $this, 'page' ) ); }
	public function page(): void {
		$this->guard(); $settings = Settings::get(); $configured = Settings::configured(); ?>
		<div class="wrap"><h1><?php esc_html_e( 'Paraşüt Fatura Entegrasyonu', 'onloi-b2b' ); ?></h1><p><?php esc_html_e( 'Bu ekran canlı API çağrısı yapmadan bağlantı bilgilerini hazırlar. Bağlandıktan sonra fatura senkronu sadece eşleşen B2B müşterilerine gösterilecektir.', 'onloi-b2b' ); ?></p>
		<?php if ( 'config_required' === ( $_GET['notice'] ?? '' ) ) : ?><div class="notice notice-error"><p><?php esc_html_e( 'Önce Client ID, Client Secret ve Firma ID alanlarını kaydedin.', 'onloi-b2b' ); ?></p></div><?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="onloi_b2b_save_parasut"><?php wp_nonce_field( 'onloi_b2b_save_parasut' ); ?><table class="form-table" role="presentation"><tbody><tr><th><?php esc_html_e( 'Redirect URL', 'onloi-b2b' ); ?></th><td><code><?php echo esc_html( Settings::callback_url() ); ?></code><p class="description"><?php esc_html_e( 'Bu adres Paraşüt başvurusundaki URL ile bire bir aynı olmalıdır.', 'onloi-b2b' ); ?></p></td></tr><tr><th><label for="client_id">Client ID</label></th><td><input required class="regular-text code" id="client_id" name="client_id" value="<?php echo esc_attr( $settings['client_id'] ); ?>"></td></tr><tr><th><label for="client_secret">Client Secret</label></th><td><input class="regular-text code" id="client_secret" type="password" name="client_secret" value="" autocomplete="new-password"><p class="description"><?php esc_html_e( 'Boş bırakırsanız kayıtlı değer değişmez. Kaydedilen değer veritabanında şifrelenir.', 'onloi-b2b' ); ?></p></td></tr><tr><th><label for="company_id"><?php esc_html_e( 'Paraşüt Firma ID', 'onloi-b2b' ); ?></label></th><td><input required id="company_id" type="number" min="1" name="company_id" value="<?php echo esc_attr( (string) $settings['company_id'] ); ?>"></td></tr></tbody></table><?php submit_button( __( 'Bağlantı ayarlarını kaydet', 'onloi-b2b' ) ); ?></form>
		<hr><h2><?php esc_html_e( 'Bağlantı durumu', 'onloi-b2b' ); ?></h2><p><?php echo esc_html( $settings['connected_at'] ? sprintf( __( 'Bağlandı: %s', 'onloi-b2b' ), $settings['connected_at'] ) : __( 'Henüz yetkilendirilmedi.', 'onloi-b2b' ) ); ?></p><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><?php wp_nonce_field( 'onloi_b2b_parasut_connect' ); ?><input type="hidden" name="action" value="onloi_b2b_parasut_connect"><button class="button button-primary" <?php disabled( ! $configured ); ?>><?php esc_html_e( 'Paraşüt hesabımı bağla', 'onloi-b2b' ); ?></button></form></div>
		<?php
	}
	public function save(): void { $this->guard(); check_admin_referer( 'onloi_b2b_save_parasut' ); Settings::save_config( wp_unslash( $_POST ) ); wp_safe_redirect( admin_url( 'admin.php?page=onloi-b2b-parasut' ) ); exit; }
	private function guard(): void { if ( ! current_user_can( 'manage_b2b_portal' ) ) { wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'onloi-b2b' ), 403 ); } }
}
