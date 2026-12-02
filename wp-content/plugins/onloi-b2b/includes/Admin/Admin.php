<?php
namespace OnloiB2B\Admin;

use OnloiB2B\Support\BrandSettings;
use OnloiB2B\Support\CustomerCategories;
use OnloiB2B\Support\ExternalIO;
use OnloiB2B\Support\Mailer;
use OnloiB2B\Support\OrderStatus;

defined( 'ABSPATH' ) || exit;

final class Admin {
	public function register(): void {
		add_action( 'admin_menu', array( $this, 'menu' ) );
		add_action( 'admin_post_onloi_b2b_review_application', array( $this, 'review_application' ) );
		add_action( 'admin_post_onloi_b2b_resend_invitation', array( $this, 'resend_invitation' ) );
		add_action( 'admin_post_onloi_b2b_save_customer', array( $this, 'save_customer' ) );
		add_action( 'admin_post_onloi_b2b_update_order_status', array( $this, 'update_order_status' ) );
		add_action( 'admin_footer', array( $this, 'application_category_selector' ) );
	}

	public function menu(): void {
		add_menu_page( __( 'B2B Partner Portal', 'onloi-b2b' ), __( 'B2B Partner Portal', 'onloi-b2b' ), 'manage_b2b_portal', 'onloi-b2b', array( $this, 'dashboard' ), 'dashicons-groups', 58 );
		add_submenu_page( 'onloi-b2b', 'B2B Talepleri', 'B2B Talepleri', 'manage_b2b_portal', 'onloi-b2b-orders', array( $this, 'orders' ) );
		add_submenu_page( 'onloi-b2b', __( 'Başvurular', 'onloi-b2b' ), __( 'Başvurular', 'onloi-b2b' ), 'manage_b2b_portal', 'onloi-b2b-applications', array( $this, 'applications' ) );
		add_submenu_page( 'onloi-b2b', __( 'Müşteriler', 'onloi-b2b' ), __( 'Müşteriler', 'onloi-b2b' ), 'manage_b2b_portal', 'onloi-b2b-customers', array( $this, 'customers' ) );
	}

	public function orders(): void {
		$this->guard();
		global $wpdb;
		$orders = $wpdb->get_results( "SELECT o.*, c.company_name, u.display_name, u.user_email FROM {$wpdb->prefix}onloi_b2b_orders o LEFT JOIN {$wpdb->prefix}onloi_b2b_customers c ON c.id = o.customer_id LEFT JOIN {$wpdb->users} u ON u.ID = c.user_id ORDER BY o.submitted_at DESC, o.id DESC LIMIT 100" );
		?>
		<div class="wrap"><h1>B2B Talepleri</h1><p>Bayilerden gelen ürün taleplerini buradan inceleyip süreç durumunu güncelleyebilirsiniz.</p><?php $this->notice(); ?><table class="widefat striped"><thead><tr><th>No</th><th>Firma</th><th>Ürünler</th><th>Durum ve işlem</th><th>Tarih</th></tr></thead><tbody>
		<?php foreach ( $orders as $order ) : $items = $wpdb->get_results( $wpdb->prepare( "SELECT product_reference, product_name, quantity FROM {$wpdb->prefix}onloi_b2b_order_items WHERE order_id = %d ORDER BY id ASC", $order->id ) ); ?>
		<tr><td><strong>#<?php echo esc_html( (string) $order->id ); ?></strong></td><td><strong><?php echo esc_html( $order->company_name ?: '—' ); ?></strong><?php if ( $order->user_email ) : ?><br><a href="mailto:<?php echo esc_attr( $order->user_email ); ?>"><?php echo esc_html( $order->user_email ); ?></a><?php endif; ?></td><td><ul style="margin:0;padding-left:18px"><?php foreach ( $items as $item ) : ?><li><?php echo esc_html( $item->product_name ); ?> <strong>× <?php echo esc_html( (string) $item->quantity ); ?></strong></li><?php endforeach; ?></ul><?php if ( ! empty( $order->notes ) ) : ?><p><em>Bayi notu: <?php echo esc_html( $order->notes ); ?></em></p><?php endif; ?></td><td><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="min-width:230px"><?php wp_nonce_field( 'onloi_b2b_update_order_' . (int) $order->id ); ?><input type="hidden" name="action" value="onloi_b2b_update_order_status"><input type="hidden" name="order_id" value="<?php echo esc_attr( (string) $order->id ); ?>"><select name="status" style="max-width:100%" aria-label="Talep durumu"><?php foreach ( OrderStatus::all() as $status_key => $status_label ) : ?><option value="<?php echo esc_attr( $status_key ); ?>" <?php selected( $order->status, $status_key ); ?>><?php echo esc_html( $status_label ); ?></option><?php endforeach; ?></select><textarea name="admin_note" rows="2" style="width:100%;margin-top:6px" placeholder="Bayiye gönderilecek mesaj"><?php echo esc_textarea( $order->admin_note ?? '' ); ?></textarea><button type="submit" class="button button-primary" style="margin-top:6px">Kaydet ve bildir</button></form></td><td><?php echo esc_html( (string) $order->submitted_at ); ?><br><small>Güncelleme: <?php echo esc_html( (string) $order->updated_at ); ?></small></td></tr>
		<?php endforeach; ?>
		<?php if ( ! $orders ) : ?><tr><td colspan="5">Henüz talep bulunmuyor.</td></tr><?php endif; ?></tbody></table></div>
		<?php
	}

	public function update_order_status(): void {
		$this->guard();
		$order_id = absint( $_POST['order_id'] ?? 0 );
		check_admin_referer( 'onloi_b2b_update_order_' . $order_id );
		$status = sanitize_key( wp_unslash( $_POST['status'] ?? '' ) );
		if ( ! $order_id || ! OrderStatus::is_valid( $status ) ) {
			$this->redirect( 'onloi-b2b-orders', 'order_update_error' );
		}

		global $wpdb;
		$order    = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_orders WHERE id = %d", $order_id ) );
		$customer = $order ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE id = %d", (int) $order->customer_id ) ) : null;
		if ( ! $order || ! $customer ) {
			$this->redirect( 'onloi-b2b-orders', 'order_update_error' );
		}

		$admin_note = sanitize_textarea_field( wp_unslash( $_POST['admin_note'] ?? '' ) );
		$changed    = (string) $order->status !== $status || (string) ( $order->admin_note ?? '' ) !== $admin_note;
		$updated    = $wpdb->update(
			$wpdb->prefix . 'onloi_b2b_orders',
			array( 'status' => $status, 'admin_note' => $admin_note, 'updated_at' => current_time( 'mysql', true ) ),
			array( 'id' => $order_id ),
			array( '%s', '%s', '%s' ),
			array( '%d' )
		);
		if ( false === $updated ) {
			$this->redirect( 'onloi-b2b-orders', 'order_update_error' );
		}
		$email_sent = true;
		if ( $changed ) {
			$order->status     = $status;
			$order->admin_note = $admin_note;
			$email_sent = Mailer::send_order_status_notice( $order, $customer, $status, $admin_note );
		}
		$this->redirect( 'onloi-b2b-orders', $email_sent ? 'order_updated' : 'order_updated_email_blocked' );
	}

	public function dashboard(): void {
		$this->guard();
		global $wpdb;
		$pending = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}onloi_b2b_applications WHERE status = 'pending'" );
		$active  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}onloi_b2b_customers WHERE status = 'active'" );
		$brand   = BrandSettings::get();
		?>
		<div class="wrap"><h1><?php esc_html_e( 'B2B Partner Portal', 'onloi-b2b' ); ?></h1>
		<p><?php echo esc_html( sprintf( __( '%s için bağımsız B2B altyapısı etkin.', 'onloi-b2b' ), $brand['brand_name'] ) ); ?></p>
		<p><strong><?php echo esc_html( (string) $pending ); ?></strong> <?php esc_html_e( 'bekleyen başvuru', 'onloi-b2b' ); ?> · <strong><?php echo esc_html( (string) $active ); ?></strong> <?php esc_html_e( 'aktif müşteri', 'onloi-b2b' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=onloi-b2b-applications' ) ); ?>"><?php esc_html_e( 'Başvuruları yönet', 'onloi-b2b' ); ?></a> <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=onloi-b2b-customers' ) ); ?>"><?php esc_html_e( 'Müşterileri yönet', 'onloi-b2b' ); ?></a></p></div>
		<?php
	}

	public function settings(): void {
		$this->guard();
		$brand = BrandSettings::get();
		$elementor_templates = get_posts( array( 'post_type' => 'elementor_library', 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC' ) );
		?>
		<div class="wrap"><h1><?php esc_html_e( 'B2B Marka Ayarları', 'onloi-b2b' ); ?></h1><?php $this->notice(); ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php wp_nonce_field( 'onloi_b2b_save_brand_settings' ); ?><input type="hidden" name="action" value="onloi_b2b_save_brand_settings">
			<table class="form-table" role="presentation"><tbody>
			<tr><th scope="row"><label for="brand_name"><?php esc_html_e( 'Marka adı', 'onloi-b2b' ); ?></label></th><td><input class="regular-text" id="brand_name" name="brand_name" value="<?php echo esc_attr( $brand['brand_name'] ); ?>" required></td></tr>
			<tr><th scope="row"><label for="logo_url"><?php esc_html_e( 'Logo URL', 'onloi-b2b' ); ?></label></th><td><input class="regular-text code" id="logo_url" type="url" name="logo_url" value="<?php echo esc_attr( $brand['logo_url'] ); ?>"><p class="description"><?php esc_html_e( 'WordPress Medya Kütüphanesi’nden alınan görsel adresi kullanılabilir.', 'onloi-b2b' ); ?></p></td></tr>
			<tr><th scope="row"><label for="primary_color"><?php esc_html_e( 'Ana renk', 'onloi-b2b' ); ?></label></th><td><input id="primary_color" type="color" name="primary_color" value="<?php echo esc_attr( $brand['primary_color'] ); ?>"> <code><?php echo esc_html( $brand['primary_color'] ); ?></code></td></tr>
			<tr><th scope="row"><label for="contact_email"><?php esc_html_e( 'İletişim e-postası', 'onloi-b2b' ); ?></label></th><td><input class="regular-text" id="contact_email" type="email" name="contact_email" value="<?php echo esc_attr( $brand['contact_email'] ); ?>"></td></tr>
			<tr><th scope="row"><label for="contact_phone"><?php esc_html_e( 'İletişim telefonu', 'onloi-b2b' ); ?></label></th><td><input class="regular-text" id="contact_phone" name="contact_phone" value="<?php echo esc_attr( $brand['contact_phone'] ); ?>"></td></tr>
			<tr><th scope="row"><label for="corporate_site_url"><?php esc_html_e( 'Kurumsal site bağlantısı', 'onloi-b2b' ); ?></label></th><td><input class="regular-text code" id="corporate_site_url" type="url" name="corporate_site_url" value="<?php echo esc_attr( $brand['corporate_site_url'] ); ?>"><p class="description"><?php esc_html_e( 'Portalın “Kurumsal Siteye Dön” bağlantısı bu adrese gider.', 'onloi-b2b' ); ?></p></td></tr>
			<tr><th scope="row"><label for="elementor_portal_template_id"><?php esc_html_e( 'Elementor portal şablonu', 'onloi-b2b' ); ?></label></th><td><select id="elementor_portal_template_id" name="elementor_portal_template_id"><option value="0"><?php esc_html_e( 'Varsayılan portal düzeni', 'onloi-b2b' ); ?></option><?php foreach ( $elementor_templates as $template ) : ?><option value="<?php echo esc_attr( (string) $template->ID ); ?>" <?php selected( (int) $brand['elementor_portal_template_id'], $template->ID ); ?>><?php echo esc_html( $template->post_title ); ?></option><?php endforeach; ?></select><p class="description"><?php esc_html_e( 'Elementor Şablonları altında oluşturduğunuz şablonda [onloi_b2b_portal_navigation] ve [onloi_b2b_portal_view] kısa kodlarını kullanın. Böylece yerleşim, görseller ve sabit metinler Elementor ile düzenlenir; bayi verileri eklenti tarafından güvenli biçimde gösterilir.', 'onloi-b2b' ); ?></p></td></tr>
			</tbody></table><?php submit_button( __( 'Ayarları kaydet', 'onloi-b2b' ) ); ?>
		</form></div>
		<?php
	}

	public function save_brand_settings(): void {
		$this->guard();
		check_admin_referer( 'onloi_b2b_save_brand_settings' );
		BrandSettings::update( wp_unslash( $_POST ) );
		$this->redirect( 'onloi-b2b-settings', 'brand_saved' );
	}

	public function customers(): void {
		$this->guard();
		$customer_id = absint( $_GET['customer_id'] ?? 0 );
		if ( $customer_id || 'new' === ( $_GET['view'] ?? '' ) ) {
			$this->customer_form( $customer_id );
			return;
		}
		global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_customers';
		$rows  = $wpdb->get_results( "SELECT c.*, u.display_name, u.user_email FROM $table c INNER JOIN {$wpdb->users} u ON c.user_id = u.ID ORDER BY c.company_name ASC" );
		?>
		<div class="wrap"><h1 class="wp-heading-inline"><?php esc_html_e( 'B2B Müşterileri', 'onloi-b2b' ); ?></h1><a class="page-title-action" href="<?php echo esc_url( admin_url( 'admin.php?page=onloi-b2b-customers&view=new' ) ); ?>"><?php esc_html_e( 'Müşteri ekle', 'onloi-b2b' ); ?></a><?php $this->notice(); ?>
		<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Firma', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'WordPress hesabı', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Kategori', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Durum', 'onloi-b2b' ); ?></th><th></th></tr></thead><tbody>
		<?php foreach ( $rows as $row ) : ?><tr><td><strong><?php echo esc_html( $row->company_name ); ?></strong></td><td><?php echo esc_html( $row->display_name ); ?><br><a href="mailto:<?php echo esc_attr( $row->user_email ); ?>"><?php echo esc_html( $row->user_email ); ?></a></td><td><?php echo esc_html( CustomerCategories::label( $row->category ) ); ?></td><td><?php echo esc_html( 'active' === $row->status ? __( 'Aktif', 'onloi-b2b' ) : __( 'Pasif', 'onloi-b2b' ) ); ?></td><td><a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=onloi-b2b-customers&customer_id=' . absint( $row->id ) ) ); ?>"><?php esc_html_e( 'Düzenle', 'onloi-b2b' ); ?></a></td></tr><?php endforeach; ?>
		<?php if ( ! $rows ) : ?><tr><td colspan="5"><?php esc_html_e( 'Henüz müşteri kaydı yok.', 'onloi-b2b' ); ?></td></tr><?php endif; ?></tbody></table></div>
		<?php
	}

	private function customer_form( int $customer_id ): void {
		global $wpdb;
		$customer = $customer_id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_customers WHERE id = %d", $customer_id ) ) : null;
		if ( $customer_id && ! $customer ) { wp_die( esc_html__( 'Müşteri bulunamadı.', 'onloi-b2b' ), 404 ); }
		$managers = get_users( array( 'capability' => 'manage_b2b_portal', 'orderby' => 'display_name' ) );
		?>
		<div class="wrap"><h1><?php echo esc_html( $customer ? __( 'B2B Müşterisini Düzenle', 'onloi-b2b' ) : __( 'B2B Müşterisi Ekle', 'onloi-b2b' ) ); ?></h1>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="onloi_b2b_save_customer"><input type="hidden" name="customer_id" value="<?php echo esc_attr( (string) $customer_id ); ?>"><?php wp_nonce_field( 'onloi_b2b_save_customer_' . $customer_id ); ?>
		<table class="form-table" role="presentation"><tbody>
		<?php if ( $customer ) : $user = get_user_by( 'id', $customer->user_id ); ?><tr><th><?php esc_html_e( 'WordPress hesabı', 'onloi-b2b' ); ?></th><td><strong><?php echo esc_html( $user ? $user->display_name : __( 'Silinmiş hesap', 'onloi-b2b' ) ); ?></strong><input type="hidden" name="user_id" value="<?php echo esc_attr( (string) $customer->user_id ); ?>"></td></tr><?php else : ?><tr><th><label for="user_id"><?php esc_html_e( 'WordPress hesabı', 'onloi-b2b' ); ?></label></th><td><?php wp_dropdown_users( array( 'name' => 'user_id', 'id' => 'user_id', 'show_option_none' => __( 'Hesap seçin', 'onloi-b2b' ), 'role__in' => array( 'b2b_partner' ) ) ); ?></td></tr><?php endif; ?>
		<tr><th><label for="company_name"><?php esc_html_e( 'Firma adı', 'onloi-b2b' ); ?></label></th><td><input class="regular-text" required id="company_name" name="company_name" value="<?php echo esc_attr( $customer->company_name ?? '' ); ?>"></td></tr>
		<tr><th><label for="category"><?php esc_html_e( 'Kategori', 'onloi-b2b' ); ?></label></th><td><select id="category" name="category"><?php foreach ( CustomerCategories::all() as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>" <?php selected( $customer->category ?? '', $key ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></td></tr>
		<tr><th><label for="status"><?php esc_html_e( 'Erişim durumu', 'onloi-b2b' ); ?></label></th><td><select id="status" name="status"><option value="active" <?php selected( $customer->status ?? 'active', 'active' ); ?>><?php esc_html_e( 'Aktif', 'onloi-b2b' ); ?></option><option value="inactive" <?php selected( $customer->status ?? '', 'inactive' ); ?>><?php esc_html_e( 'Pasif', 'onloi-b2b' ); ?></option></select></td></tr>
		<tr><th><label for="tax_number"><?php esc_html_e( 'Vergi numarası', 'onloi-b2b' ); ?></label></th><td><input class="regular-text" id="tax_number" name="tax_number" value="<?php echo esc_attr( $customer->tax_number ?? '' ); ?>"></td></tr>
		<tr><th><label for="account_manager_user_id"><?php esc_html_e( 'Hesap yöneticisi', 'onloi-b2b' ); ?></label></th><td><select id="account_manager_user_id" name="account_manager_user_id"><option value="0"><?php esc_html_e( 'Atanmadı', 'onloi-b2b' ); ?></option><?php foreach ( $managers as $manager ) : ?><option value="<?php echo esc_attr( (string) $manager->ID ); ?>" <?php selected( $customer->account_manager_user_id ?? 0, $manager->ID ); ?>><?php echo esc_html( $manager->display_name ); ?></option><?php endforeach; ?></select></td></tr>
		</tbody></table><?php submit_button( __( 'Müşteriyi kaydet', 'onloi-b2b' ) ); ?> <a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=onloi-b2b-customers' ) ); ?>"><?php esc_html_e( 'Listeye dön', 'onloi-b2b' ); ?></a></form></div>
		<?php
	}

	public function save_customer(): void {
		$this->guard();
		$customer_id = absint( $_POST['customer_id'] ?? 0 );
		check_admin_referer( 'onloi_b2b_save_customer_' . $customer_id );
		$user_id  = absint( $_POST['user_id'] ?? 0 );
		$category = sanitize_key( wp_unslash( $_POST['category'] ?? '' ) );
		$status   = sanitize_key( wp_unslash( $_POST['status'] ?? '' ) );
		$data     = array( 'user_id' => $user_id, 'company_name' => sanitize_text_field( wp_unslash( $_POST['company_name'] ?? '' ) ), 'category' => $category, 'status' => $status, 'tax_number' => sanitize_text_field( wp_unslash( $_POST['tax_number'] ?? '' ) ), 'account_manager_user_id' => absint( $_POST['account_manager_user_id'] ?? 0 ) ?: null, 'updated_at' => current_time( 'mysql', true ) );
		if ( ! get_user_by( 'id', $user_id ) || ! $data['company_name'] || ! CustomerCategories::valid( $category ) || ! in_array( $status, array( 'active', 'inactive' ), true ) ) { wp_die( esc_html__( 'Lütfen geçerli müşteri bilgileri girin.', 'onloi-b2b' ), 422 ); }
		global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_customers';
		if ( $customer_id ) {
			if ( ! $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE id = %d", $customer_id ) ) ) { wp_die( esc_html__( 'Müşteri bulunamadı.', 'onloi-b2b' ), 404 ); }
			$wpdb->update( $table, $data, array( 'id' => $customer_id ) );
		} else {
			if ( $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE user_id = %d", $user_id ) ) ) { wp_die( esc_html__( 'Bu WordPress hesabı zaten bir B2B müşterisine bağlı.', 'onloi-b2b' ), 409 ); }
			$data['created_at'] = current_time( 'mysql', true );
			$wpdb->insert( $table, $data );
		}
		$this->redirect( 'onloi-b2b-customers', 'customer_saved' );
	}

	private function render_applications_page(): void {
		$this->guard();
		$this->notice();
		global $wpdb;
		$rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}onloi_b2b_applications ORDER BY created_at DESC LIMIT 100" );
		?>
		<div class="wrap"><h1><?php esc_html_e( 'B2B Başvuruları', 'onloi-b2b' ); ?></h1>
		<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Firma', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'İletişim', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Kategori', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Durum', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'İşlem', 'onloi-b2b' ); ?></th></tr></thead><tbody>
		<?php foreach ( $rows as $row ) : ?><tr><td><?php echo esc_html( $row->company_name ); ?></td><td><?php echo esc_html( $row->contact_name ); ?><br><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td><td><?php echo esc_html( CustomerCategories::label( $row->category ) ); ?></td><td><?php echo esc_html( $row->status ); ?><?php if ( ! empty( $row->invite_last_error ) ) : ?><br><small><?php echo esc_html( $row->invite_last_error ); ?></small><?php endif; ?></td><td><?php if ( 'pending' === $row->status ) : ?><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="onloi_b2b_review_application"><input type="hidden" name="application_id" value="<?php echo esc_attr( (string) $row->id ); ?>"><?php wp_nonce_field( 'onloi_b2b_review_' . $row->id ); ?><button class="button button-primary" name="decision" value="approve"><?php esc_html_e( 'Onayla', 'onloi-b2b' ); ?></button> <button class="button" name="decision" value="reject"><?php esc_html_e( 'Reddet', 'onloi-b2b' ); ?></button></form><?php elseif ( 'approved' === $row->status ) : ?><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="onloi_b2b_resend_invitation"><input type="hidden" name="application_id" value="<?php echo esc_attr( (string) $row->id ); ?>"><?php wp_nonce_field( 'onloi_b2b_resend_invitation_' . $row->id ); ?><button class="button" type="submit"><?php esc_html_e( 'Daveti yeniden gönder', 'onloi-b2b' ); ?></button></form><?php endif; ?></td></tr><?php endforeach; ?>
		<?php if ( ! $rows ) : ?><tr><td colspan="5"><?php esc_html_e( 'Henüz başvuru yok.', 'onloi-b2b' ); ?></td></tr><?php endif; ?></tbody></table></div>
		<?php
	}

	public function applications(): void {
		$this->render_applications_page();
		return;
		$this->guard(); $this->notice(); global $wpdb;
		$rows = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}onloi_b2b_applications ORDER BY created_at DESC LIMIT 100" );
		?>
		<div class="wrap"><h1><?php esc_html_e( 'B2B Başvuruları', 'onloi-b2b' ); ?></h1><table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Firma', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'İletişim', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Kategori', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Durum', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'İşlem', 'onloi-b2b' ); ?></th></tr></thead><tbody><?php foreach ( $rows as $row ) : ?><tr><td><?php echo esc_html( $row->company_name ); ?></td><td><?php echo esc_html( $row->contact_name ); ?><br><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td><td><?php echo esc_html( CustomerCategories::label( $row->category ) ); ?></td><td><?php echo esc_html( $row->status ); ?></td><td><?php if ( 'pending' === $row->status ) : ?><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="onloi_b2b_review_application"><input type="hidden" name="application_id" value="<?php echo esc_attr( (string) $row->id ); ?>"><?php wp_nonce_field( 'onloi_b2b_review_' . $row->id ); ?><button class="button button-primary" name="decision" value="approve"><?php esc_html_e( 'Onayla', 'onloi-b2b' ); ?></button> <button class="button" name="decision" value="reject"><?php esc_html_e( 'Reddet', 'onloi-b2b' ); ?></button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div>
		<?php
	}

	public function review_application(): void {
		$this->guard();
		$id = absint( $_POST['application_id'] ?? 0 ); $decision = sanitize_key( wp_unslash( $_POST['decision'] ?? '' ) );
		if ( ! $id || ! in_array( $decision, array( 'approve', 'reject' ), true ) ) { wp_die( esc_html__( 'Geçersiz istek.', 'onloi-b2b' ), 403 ); }
		check_admin_referer( 'onloi_b2b_review_' . $id ); global $wpdb;
		$table = $wpdb->prefix . 'onloi_b2b_applications'; $row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ) );
		if ( ! $row || 'pending' !== $row->status ) { wp_die( esc_html__( 'Başvuru bulunamadı veya daha önce işlendi.', 'onloi-b2b' ), 404 ); }
		$category = sanitize_key( wp_unslash( $_POST['category'] ?? '' ) );
		if ( ! CustomerCategories::valid( $category ) ) { $category = $row->category; }
		if ( 'approve' === $decision ) { $wpdb->update( $table, array( 'category' => $category ), array( 'id' => $id ) ); $row->category = $category; }
		$status = 'approve' === $decision ? 'approved' : 'rejected';
		$wpdb->update( $table, array( 'status' => $status, 'reviewed_by' => get_current_user_id(), 'reviewed_at' => current_time( 'mysql', true ) ), array( 'id' => $id ) );
		if ( 'approve' === $decision && ! $this->create_customer_and_invite( $row ) ) {
			$wpdb->update( $table, array( 'status' => 'pending', 'reviewed_by' => null, 'reviewed_at' => null ), array( 'id' => $id ) );
			$this->redirect( 'onloi-b2b-applications', 'application_invite_error' );
		}
		$notice = 'application_' . $status;
		if ( 'approve' === $decision && ! ExternalIO::allowed() ) { $notice = 'application_approved_email_blocked'; }
		$this->redirect( 'onloi-b2b-applications', $notice );
	}

	public function application_category_selector(): void {
		if ( ! is_admin() || 'onloi-b2b-applications' !== (string) ( $_GET['page'] ?? '' ) ) { return; }
		$options = '';
		foreach ( CustomerCategories::all() as $key => $label ) {
			$options .= '<option value="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</option>';
		}
		?>
		<script>
		document.querySelectorAll('form[action*="admin-post.php"]').forEach(function(form) {
			var action = form.querySelector('input[name="action"][value="onloi_b2b_review_application"]');
			if (!action || form.querySelector('select[name="category"]')) return;
			var select = document.createElement('select');
			select.name = 'category';
			select.setAttribute('aria-label', '<?php echo esc_js( __( 'Müşteri türü', 'onloi-b2b' ) ); ?>');
			select.innerHTML = <?php echo wp_json_encode( $options ); ?>;
			var categoryCell = form.closest('tr') && form.closest('tr').querySelector('td:nth-child(3)');
			var labels = <?php echo wp_json_encode( CustomerCategories::all() ); ?>;
			if (categoryCell) {
				Object.keys(labels).forEach(function(key) {
					if (labels[key] === categoryCell.textContent.trim()) select.value = key;
				});
			}
			form.insertBefore(select, form.querySelector('button[name="decision"]'));
		});
		</script>
		<?php
	}

	private function create_customer( object $application ): void {
		$user = get_user_by( 'email', $application->email );
		if ( ! $user ) {
			$base = sanitize_user( strtok( $application->email, '@' ), true ) ?: 'partner'; $login = $base; $suffix = 1;
			while ( username_exists( $login ) ) { $login = $base . $suffix++; }
			$user_id = wp_insert_user( array( 'user_login' => $login, 'user_email' => $application->email, 'display_name' => $application->contact_name, 'user_pass' => wp_generate_password( 24, true ), 'role' => 'b2b_partner' ) );
			if ( is_wp_error( $user_id ) ) { return; } $user = get_user_by( 'id', $user_id );
		}
		global $wpdb; $now = current_time( 'mysql', true );
		$wpdb->replace( $wpdb->prefix . 'onloi_b2b_customers', array( 'user_id' => $user->ID, 'company_name' => $application->company_name, 'category' => $application->category, 'status' => 'active', 'tax_number' => $application->tax_number, 'created_at' => $now, 'updated_at' => $now ) );
	}

	private function create_customer_and_invite( object $application ): bool {
		$user = get_user_by( 'email', $application->email );
		$created = false;
		if ( ! $user ) {
			$base = sanitize_user( strtok( $application->email, '@' ), true ) ?: 'partner';
			$login = $base;
			$suffix = 1;
			while ( username_exists( $login ) ) { $login = $base . $suffix++; }
			$GLOBALS['onloi_b2b_user_provisioning'] = true;
			try {
				$user_id = wp_insert_user( array(
					'user_login'   => $login,
					'user_email'   => $application->email,
					'display_name' => $application->contact_name,
					'user_pass'    => wp_generate_password( 32, true, true ),
					'role'         => 'b2b_partner',
				) );
			} finally {
				unset( $GLOBALS['onloi_b2b_user_provisioning'] );
			}
			if ( is_wp_error( $user_id ) ) {
				$this->record_invite_error( (int) $application->id, $user_id->get_error_message() );
				return false;
			}
			$user = get_user_by( 'id', $user_id );
			$created = true;
		}

		if ( ! $user instanceof \WP_User ) {
			$this->record_invite_error( (int) $application->id, 'user_not_found' );
			return false;
		}
		if ( ! in_array( 'b2b_partner', (array) $user->roles, true ) ) {
			$GLOBALS['onloi_b2b_user_provisioning'] = true;
			try {
				$user->add_role( 'b2b_partner' );
			} finally {
				unset( $GLOBALS['onloi_b2b_user_provisioning'] );
			}
		}
		if ( '' === (string) get_user_meta( $user->ID, 'phone', true ) && ! empty( $application->phone ) ) {
			update_user_meta( $user->ID, 'phone', sanitize_text_field( $application->phone ) );
		}

		global $wpdb;
		$now = current_time( 'mysql', true );
		$customer_saved = $wpdb->replace( $wpdb->prefix . 'onloi_b2b_customers', array(
			'user_id'     => $user->ID,
			'company_name'=> $application->company_name,
			'category'    => $application->category,
			'status'      => 'active',
			'tax_number'  => $application->tax_number,
			'created_at'  => $now,
			'updated_at'  => $now,
		) );
		if ( false === $customer_saved ) {
			if ( $created ) { wp_delete_user( $user->ID ); }
			$this->record_invite_error( (int) $application->id, 'customer_save_failed' );
			return false;
		}

		$this->send_invitation( $user, $application );
		return true;
	}

	public function resend_invitation(): void {
		$this->guard();
		$id = absint( $_POST['application_id'] ?? 0 );
		check_admin_referer( 'onloi_b2b_resend_invitation_' . $id );
		global $wpdb;
		$application = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_applications WHERE id = %d", $id ) );
		$user = $application ? get_user_by( 'email', $application->email ) : false;
		if ( ! $application || 'approved' !== $application->status || ! $user instanceof \WP_User ) {
			$this->redirect( 'onloi-b2b-applications', 'application_invite_error' );
		}
		if ( ! in_array( 'b2b_partner', (array) $user->roles, true ) ) {
			$GLOBALS['onloi_b2b_user_provisioning'] = true;
			try { $user->add_role( 'b2b_partner' ); } finally { unset( $GLOBALS['onloi_b2b_user_provisioning'] ); }
		}
		$this->send_invitation( $user, $application );
		$this->redirect( 'onloi-b2b-applications', ExternalIO::allowed() ? 'application_invitation_sent' : 'application_invitation_blocked' );
	}

	private function send_invitation( \WP_User $user, object $application ): void {
		global $wpdb;
		$key = get_password_reset_key( $user );
		if ( is_wp_error( $key ) ) {
			$this->record_invite_error( (int) $application->id, $key->get_error_message() );
			return;
		}
		$reset_url = network_site_url( 'wp-login.php?action=rp&key=' . rawurlencode( $key ) . '&login=' . rawurlencode( $user->user_login ), 'login' );
		$sent = Mailer::send_partner_invitation( $user, $application, $reset_url );
		if ( $sent ) {
			$wpdb->update( $wpdb->prefix . 'onloi_b2b_applications', array( 'invite_sent_at' => current_time( 'mysql', true ), 'invite_last_error' => '' ), array( 'id' => (int) $application->id ) );
		} else {
			$this->record_invite_error( (int) $application->id, ExternalIO::allowed() ? 'mail_failed' : 'external_io_disabled' );
		}
	}

	private function record_invite_error( int $application_id, string $error ): void {
		global $wpdb;
		$wpdb->update( $wpdb->prefix . 'onloi_b2b_applications', array( 'invite_last_error' => sanitize_text_field( $error ) ), array( 'id' => $application_id ) );
	}

	private function notice(): void {
		$message = sanitize_key( $_GET['onloi_b2b_notice'] ?? '' );
		$messages = array( 'brand_saved' => __( 'Marka ayarları kaydedildi.', 'onloi-b2b' ), 'customer_saved' => __( 'Müşteri kaydedildi.', 'onloi-b2b' ), 'application_approved' => __( 'Başvuru onaylandı.', 'onloi-b2b' ), 'application_rejected' => __( 'Başvuru reddedildi.', 'onloi-b2b' ), 'order_updated' => __( 'Talep durumu ve bayi mesajı kaydedildi.', 'onloi-b2b' ) );
		$extra = array(
			'application_invitation_sent'    => 'Bayi daveti gönderildi.',
			'application_invitation_blocked' => 'Davet hazırlandı ancak yerel ortamda gerçek e-posta gönderimi kapalı.',
			'application_approved_email_blocked' => 'Başvuru onaylandı; yerel ortamda gerçek e-posta gönderimi kapalı.',
			'application_invite_error'       => 'Bayi hesabı veya davet bağlantısı oluşturulamadı.',
			'order_update_error'             => 'Talep güncellenemedi. Lütfen tekrar deneyin.',
			'order_updated_email_blocked'    => 'Talep güncellendi; yerel ortamda e-posta gönderimi kapalı olduğu için bayi portal üzerinden bilgilendirildi.',
		);
		if ( isset( $extra[ $message ] ) ) { echo '<div class="notice notice-warning is-dismissible"><p>' . esc_html( $extra[ $message ] ) . '</p></div>'; }
		if ( isset( $messages[ $message ] ) ) { echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $messages[ $message ] ) . '</p></div>'; }
	}

	private function redirect( string $page, string $notice ): void { wp_safe_redirect( add_query_arg( 'onloi_b2b_notice', $notice, admin_url( 'admin.php?page=' . $page ) ) ); exit; }
	private function guard(): void { if ( ! current_user_can( 'manage_b2b_portal' ) ) { wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'onloi-b2b' ), 403 ); } }
}
