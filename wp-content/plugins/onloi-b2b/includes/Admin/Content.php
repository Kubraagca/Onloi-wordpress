<?php
namespace OnloiB2B\Admin;

use OnloiB2B\Support\PortalContent;

defined( 'ABSPATH' ) || exit;

final class Content {
	public function register(): void {
		$this->post_type();
		if ( did_action( 'elementor/loaded' ) ) { $this->enable_elementor(); }
		add_action( 'init', array( $this, 'post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'meta_boxes' ) );
		add_action( 'save_post_onloi_b2b_content', array( $this, 'save_meta' ), 10, 2 );
		add_action( 'elementor/init', array( $this, 'enable_elementor' ) );
	}

	/** Content is a normal WordPress post type so administrators can use Elementor's standard editor. */
	public function post_type(): void {
		register_post_type( 'onloi_b2b_content', array(
			'labels' => array( 'name' => __( 'B2B Elementor İçerikleri', 'onloi-b2b' ), 'singular_name' => __( 'B2B İçeriği', 'onloi-b2b' ), 'add_new_item' => __( 'B2B İçeriği Ekle', 'onloi-b2b' ), 'edit_item' => __( 'B2B İçeriğini Düzenle', 'onloi-b2b' ) ),
			'public' => false, 'show_ui' => false, 'show_in_menu' => false, 'show_in_rest' => true,
			'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ), 'capability_type' => 'post', 'map_meta_cap' => true,
		) );
	}

	public function enable_elementor(): void {
		$supported = get_option( 'elementor_cpt_support', array( 'post', 'page' ) );
		if ( ! is_array( $supported ) ) { $supported = array( 'post', 'page' ); }
		if ( ! in_array( 'onloi_b2b_content', $supported, true ) ) { $supported[] = 'onloi_b2b_content'; update_option( 'elementor_cpt_support', array_values( array_unique( $supported ) ), false ); }
	}

	public function meta_boxes(): void { add_meta_box( 'onloi_b2b_content_visibility', __( 'Portal Yayın Ayarları', 'onloi-b2b' ), array( $this, 'meta_box' ), 'onloi_b2b_content', 'side' ); }

	public function meta_box( \WP_Post $post ): void {
		wp_nonce_field( 'onloi_b2b_content_meta', 'onloi_b2b_content_meta_nonce' );
		$type = get_post_meta( $post->ID, '_onloi_b2b_content_type', true ) ?: 'announcement'; $audience = get_post_meta( $post->ID, '_onloi_b2b_audience', true ) ?: 'all';
		$starts = get_post_meta( $post->ID, '_onloi_b2b_starts_at', true ); $ends = get_post_meta( $post->ID, '_onloi_b2b_ends_at', true ); ?>
		<p><label for="onloi_b2b_content_type"><?php esc_html_e( 'İçerik türü', 'onloi-b2b' ); ?></label><select class="widefat" id="onloi_b2b_content_type" name="onloi_b2b_content_type"><?php foreach ( PortalContent::TYPES as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>" <?php selected( $type, $key ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></p>
		<p><label for="onloi_b2b_audience"><?php esc_html_e( 'Hedef kitle', 'onloi-b2b' ); ?></label><select class="widefat" id="onloi_b2b_audience" name="onloi_b2b_audience"><?php foreach ( PortalContent::audience_options() as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>" <?php selected( $audience, $key ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></p>
		<p><label for="onloi_b2b_starts_at"><?php esc_html_e( 'Başlangıç tarihi', 'onloi-b2b' ); ?></label><input class="widefat" id="onloi_b2b_starts_at" type="date" name="onloi_b2b_starts_at" value="<?php echo esc_attr( $starts ); ?>"></p><p><label for="onloi_b2b_ends_at"><?php esc_html_e( 'Bitiş tarihi', 'onloi-b2b' ); ?></label><input class="widefat" id="onloi_b2b_ends_at" type="date" name="onloi_b2b_ends_at" value="<?php echo esc_attr( $ends ); ?>"></p>
		<p class="description"><?php esc_html_e( 'Başlık, metin ve kapak görselini normal editör veya Elementor ile düzenleyin.', 'onloi-b2b' ); ?></p><?php
	}

	public function save_meta( int $post_id, \WP_Post $post ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
		if ( ! isset( $_POST['onloi_b2b_content_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_content_meta_nonce'] ) ), 'onloi_b2b_content_meta' ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
		$type = sanitize_key( wp_unslash( $_POST['onloi_b2b_content_type'] ?? '' ) ); $audience = sanitize_key( wp_unslash( $_POST['onloi_b2b_audience'] ?? '' ) );
		if ( ! isset( PortalContent::TYPES[ $type ], PortalContent::audience_options()[ $audience ] ) ) { return; }
		$starts = $this->date_or_empty( $_POST['onloi_b2b_starts_at'] ?? '' ); $ends = $this->date_or_empty( $_POST['onloi_b2b_ends_at'] ?? '' );
		if ( $starts && $ends && $starts > $ends ) { return; }
		update_post_meta( $post_id, '_onloi_b2b_content_type', $type ); update_post_meta( $post_id, '_onloi_b2b_audience', $audience ); update_post_meta( $post_id, '_onloi_b2b_starts_at', $starts ); update_post_meta( $post_id, '_onloi_b2b_ends_at', $ends );
	}

	private function date_or_empty( $value ): string { $value = sanitize_text_field( wp_unslash( $value ) ); return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : ''; }

	public function menu(): void {
		add_submenu_page( 'onloi-b2b', __( 'Portal İçerikleri', 'onloi-b2b' ), __( 'Portal İçerikleri', 'onloi-b2b' ), 'manage_b2b_portal', 'onloi-b2b-content', array( $this, 'page' ) );
	}

	public function page(): void {
		$this->guard();
		$content_id = absint( $_GET['content_id'] ?? 0 );
		if ( $content_id || 'new' === ( $_GET['view'] ?? '' ) ) { $this->form( $content_id ); return; }
		global $wpdb;
		$items = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}onloi_b2b_content ORDER BY published_at DESC, id DESC LIMIT 100" );
		?>
		<div class="wrap"><h1 class="wp-heading-inline"><?php esc_html_e( 'Portal İçerikleri', 'onloi-b2b' ); ?></h1><a class="page-title-action" href="<?php echo esc_url( admin_url( 'admin.php?page=onloi-b2b-content&view=new' ) ); ?>"><?php esc_html_e( 'İçerik ekle', 'onloi-b2b' ); ?></a><p><?php esc_html_e( 'Bu içerikler yalnızca yetkili partnerlerin B2B ana ekranında görünür.', 'onloi-b2b' ); ?></p>
		<table class="widefat striped"><thead><tr><th><?php esc_html_e( 'Başlık', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Tür', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Hedef kitle', 'onloi-b2b' ); ?></th><th><?php esc_html_e( 'Yayın', 'onloi-b2b' ); ?></th><th></th></tr></thead><tbody><?php foreach ( $items as $item ) : ?><tr><td><strong><?php echo esc_html( $item->title ); ?></strong></td><td><?php echo esc_html( PortalContent::TYPES[ $item->content_type ] ?? $item->content_type ); ?></td><td><?php echo esc_html( PortalContent::audience_options()[ $item->audience ] ?? $item->audience ); ?></td><td><?php echo esc_html( $item->published_at ?: __( 'Taslak', 'onloi-b2b' ) ); ?></td><td><a class="button button-small" href="<?php echo esc_url( admin_url( 'admin.php?page=onloi-b2b-content&content_id=' . absint( $item->id ) ) ); ?>"><?php esc_html_e( 'Düzenle', 'onloi-b2b' ); ?></a></td></tr><?php endforeach; ?></tbody></table></div>
		<?php
	}

	private function form( int $content_id ): void {
		global $wpdb;
		$item = $content_id ? $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$wpdb->prefix}onloi_b2b_content WHERE id = %d", $content_id ) ) : null;
		if ( $content_id && ! $item ) { wp_die( esc_html__( 'İçerik bulunamadı.', 'onloi-b2b' ), 404 ); }
		?>
		<div class="wrap"><h1><?php echo esc_html( $item ? __( 'Portal İçeriğini Düzenle', 'onloi-b2b' ) : __( 'Portal İçeriği Ekle', 'onloi-b2b' ) ); ?></h1><form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"><input type="hidden" name="action" value="onloi_b2b_save_content"><input type="hidden" name="content_id" value="<?php echo esc_attr( (string) $content_id ); ?>"><?php wp_nonce_field( 'onloi_b2b_save_content_' . $content_id ); ?>
		<table class="form-table" role="presentation"><tbody><tr><th><label for="title"><?php esc_html_e( 'Başlık', 'onloi-b2b' ); ?></label></th><td><input required class="large-text" id="title" name="title" value="<?php echo esc_attr( $item->title ?? '' ); ?>"></td></tr><tr><th><label for="content_type"><?php esc_html_e( 'Tür', 'onloi-b2b' ); ?></label></th><td><select id="content_type" name="content_type"><?php foreach ( PortalContent::TYPES as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>" <?php selected( $item->content_type ?? '', $key ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></td></tr><tr><th><label for="audience"><?php esc_html_e( 'Hedef kitle', 'onloi-b2b' ); ?></label></th><td><select id="audience" name="audience"><?php foreach ( PortalContent::audience_options() as $key => $label ) : ?><option value="<?php echo esc_attr( $key ); ?>" <?php selected( $item->audience ?? 'all', $key ); ?>><?php echo esc_html( $label ); ?></option><?php endforeach; ?></select></td></tr><tr><th><label for="body"><?php esc_html_e( 'Açıklama', 'onloi-b2b' ); ?></label></th><td><textarea class="large-text" rows="7" id="body" name="body"><?php echo esc_textarea( $item->body ?? '' ); ?></textarea></td></tr><tr><th><label for="published_at"><?php esc_html_e( 'Yayın zamanı', 'onloi-b2b' ); ?></label></th><td><input id="published_at" type="datetime-local" name="published_at" value="<?php echo esc_attr( $item && $item->published_at ? gmdate( 'Y-m-d\TH:i', strtotime( $item->published_at ) ) : current_time( 'Y-m-d\TH:i' ) ); ?>"><p class="description"><?php esc_html_e( 'Alanı boş bırakmak içerği taslak yapar.', 'onloi-b2b' ); ?></p></td></tr></tbody></table><?php submit_button( __( 'İçeriği kaydet', 'onloi-b2b' ) ); ?></form></div>
		<?php
	}

	public function save(): void {
		$this->guard(); $id = absint( $_POST['content_id'] ?? 0 ); check_admin_referer( 'onloi_b2b_save_content_' . $id );
		$type = sanitize_key( wp_unslash( $_POST['content_type'] ?? '' ) ); $audience = sanitize_key( wp_unslash( $_POST['audience'] ?? '' ) ); $published = sanitize_text_field( wp_unslash( $_POST['published_at'] ?? '' ) );
		if ( ! isset( PortalContent::TYPES[ $type ], PortalContent::audience_options()[ $audience ] ) || ! sanitize_text_field( wp_unslash( $_POST['title'] ?? '' ) ) ) { wp_die( esc_html__( 'Lütfen geçerli içerik bilgileri girin.', 'onloi-b2b' ), 422 ); }
		$data = array( 'content_type' => $type, 'title' => sanitize_text_field( wp_unslash( $_POST['title'] ) ), 'body' => wp_kses_post( wp_unslash( $_POST['body'] ?? '' ) ), 'audience' => $audience, 'published_at' => $published ? gmdate( 'Y-m-d H:i:s', strtotime( $published ) ) : null );
		global $wpdb; $table = $wpdb->prefix . 'onloi_b2b_content';
		if ( $id ) { if ( ! $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE id = %d", $id ) ) ) { wp_die( esc_html__( 'İçerik bulunamadı.', 'onloi-b2b' ), 404 ); } $wpdb->update( $table, $data, array( 'id' => $id ) ); } else { $data['created_at'] = current_time( 'mysql', true ); $wpdb->insert( $table, $data ); }
		wp_safe_redirect( admin_url( 'admin.php?page=onloi-b2b-content' ) ); exit;
	}

	private function guard(): void { if ( ! current_user_can( 'manage_b2b_portal' ) ) { wp_die( esc_html__( 'Bu işlem için yetkiniz yok.', 'onloi-b2b' ), 403 ); } }
}
