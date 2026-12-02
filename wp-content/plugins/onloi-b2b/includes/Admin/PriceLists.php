<?php
namespace OnloiB2B\Admin;

defined( 'ABSPATH' ) || exit;

final class PriceLists {
	public function register(): void { add_action( 'admin_menu', array( $this, 'menu' ), 24 ); add_action( 'admin_post_onloi_b2b_save_price_list', array( $this, 'save' ) ); }

	public function menu(): void { add_submenu_page( 'onloi-b2b', __( 'Aylık fiyat listeleri', 'onloi-b2b' ), __( 'Fiyat listeleri', 'onloi-b2b' ), 'manage_b2b_portal', 'onloi-b2b-price-lists', array( $this, 'page' ) ); }

	public function page(): void {
		$this->guard();
		global $wpdb;
		$rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}onloi_b2b_price_lists ORDER BY valid_month DESC, id DESC LIMIT 100" ); ?>
		<div class="wrap"><h1><?php esc_html_e( 'Aylık fiyat listeleri', 'onloi-b2b' ); ?></h1><p><?php esc_html_e( 'Yüklediğiniz listeler partner panelinde kategori hedeflemesine göre görünür. Bu modül fiyat hesaplaması veya ödeme yapmaz.', 'onloi-b2b' ); ?></p><div class="card" style="max-width:820px;padding:18px;margin:20px 0"><h2><?php esc_html_e( 'Yeni fiyat listesi yükle', 'onloi-b2b' ); ?></h2><form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="onloi_b2b_save_price_list"><?php wp_nonce_field( 'onloi_b2b_save_price_list' ); ?><p><label><?php esc_html_e( 'Başlık', 'onloi-b2b' ); ?><br><input required class="regular-text" name="title" maxlength="190" placeholder="Örn. Aralık 2026 fiyat listesi"></label></p><p><label><?php esc_html_e( 'Geçerli ay', 'onloi-b2b' ); ?><br><input required type="month" name="valid_month"></label></p><p><label><?php esc_html_e( 'Hedef kitle', 'onloi-b2b' ); ?><br><select name="visibility_scope"><option value="all"><?php esc_html_e( 'Tüm B2B müşterileri', 'onloi-b2b' ); ?></option><option value="main_distributor"><?php esc_html_e( 'Ana Dağıtıcı', 'onloi-b2b' ); ?></option><option value="dealer"><?php esc_html_e( 'Bayi', 'onloi-b2b' ); ?></option><option value="authorized_seller"><?php esc_html_e( 'Yetkili Satıcı', 'onloi-b2b' ); ?></option><option value="special"><?php esc_html_e( 'Özel Sınıflandırma', 'onloi-b2b' ); ?></option></select></label></p><p><label><?php esc_html_e( 'Dosya (PDF, XLSX veya CSV)', 'onloi-b2b' ); ?><br><input required type="file" name="price_file" accept=".pdf,.xlsx,.xls,.csv"></label></p><?php submit_button( __( 'Fiyat listesini yükle', 'onloi-b2b' ), 'primary', 'submit', false ); ?></form></div><h2><?php esc_html_e( 'Yüklenen listeler', 'onloi-b2b' ); ?></h2><table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Başlık', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Geçerli ay', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Hedef kitle', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Dosya', 'onloi-b2b' ); ?></th></tr></thead><tbody><?php foreach ( $rows as $row ) : $url = wp_get_attachment_url( (int) $row->attachment_id ); ?><tr><td><?php echo esc_html( $row->title ); ?></td><td><?php echo esc_html( $row->valid_month ); ?></td><td><?php echo esc_html( $this->scope_label( $row->visibility_scope ) ); ?></td><td><?php if ( $url ) : ?><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Görüntüle', 'onloi-b2b' ); ?></a><?php else : ?>—<?php endif; ?></td></tr><?php endforeach; ?><?php if ( ! $rows ) : ?><tr><td colspan="4"><?php esc_html_e( 'Henüz fiyat listesi yüklenmedi.', 'onloi-b2b' ); ?></td></tr><?php endif; ?></tbody></table></div>
		<?php
	}

	public function save(): void {
		$this->guard(); check_admin_referer( 'onloi_b2b_save_price_list' );
		$title = sanitize_text_field( wp_unslash( $_POST['title'] ?? '' ) ); $month = sanitize_text_field( wp_unslash( $_POST['valid_month'] ?? '' ) ); $scope = sanitize_key( wp_unslash( $_POST['visibility_scope'] ?? 'all' ) );
		if ( ! $title || ! preg_match( '/^\d{4}-\d{2}$/', $month ) || ! in_array( $scope, array( 'all', 'main_distributor', 'dealer', 'authorized_seller', 'special' ), true ) ) { wp_die( esc_html__( 'Lütfen geçerli fiyat listesi bilgileri girin.', 'onloi-b2b' ), 422 ); }
		if ( empty( $_FILES['price_file']['name'] ) ) { wp_die( esc_html__( 'Bir fiyat listesi dosyası seçin.', 'onloi-b2b' ), 422 ); }
		require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
		$filetype = wp_check_filetype( sanitize_file_name( $_FILES['price_file']['name'] ), array( 'pdf' => 'application/pdf', 'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'xls' => 'application/vnd.ms-excel', 'csv' => 'text/csv' ) );
		if ( empty( $filetype['type'] ) ) { wp_die( esc_html__( 'Sadece PDF, XLSX, XLS veya CSV yükleyebilirsiniz.', 'onloi-b2b' ), 422 ); }
		$attachment_id = media_handle_upload( 'price_file', 0, array( 'post_title' => $title ), array( 'test_form' => false ) );
		if ( is_wp_error( $attachment_id ) ) { wp_die( esc_html( $attachment_id->get_error_message() ), 422 ); }
		global $wpdb; $wpdb->insert( $wpdb->prefix . 'onloi_b2b_price_lists', array( 'title' => $title, 'valid_month' => $month . '-01', 'attachment_id' => (int) $attachment_id, 'visibility_scope' => $scope, 'created_at' => current_time( 'mysql', true ) ) );
		wp_safe_redirect( admin_url( 'admin.php?page=onloi-b2b-price-lists' ) ); exit;
	}

	public function scope_label( string $scope ): string { $labels = array( 'all' => __( 'Tüm B2B müşterileri', 'onloi-b2b' ), 'main_distributor' => __( 'Ana Dağıtıcı', 'onloi-b2b' ), 'dealer' => __( 'Bayi', 'onloi-b2b' ), 'authorized_seller' => __( 'Yetkili Satıcı', 'onloi-b2b' ), 'special' => __( 'Özel Sınıflandırma', 'onloi-b2b' ) ); return $labels[ $scope ] ?? $scope; }
	private function guard(): void { if ( ! current_user_can( 'manage_b2b_portal' ) ) { wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'onloi-b2b' ), 403 ); } }
}
