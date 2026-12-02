<?php
namespace OnloiB2B\Admin;

defined( 'ABSPATH' ) || exit;

final class Products {
	public function register(): void {
		$this->post_type();
		add_action( 'init', array( $this, 'post_type' ) );
		add_action( 'add_meta_boxes', array( $this, 'meta_boxes' ) );
		add_action( 'save_post_onloi_b2b_product', array( $this, 'save_meta' ), 10, 2 );
		add_action( 'save_post_onloi_b2b_product', array( $this, 'save_visibility_meta' ), 10, 2 );
		add_action( 'woocommerce_product_options_general_product_data', array( $this, 'woocommerce_meta_box' ) );
		add_action( 'woocommerce_admin_process_product_object', array( $this, 'save_woocommerce_meta' ) );
		add_action( 'admin_menu', array( $this, 'hide_legacy_product_menus' ), 999 );
	}

	/** WooCommerce is the active catalog; keep the legacy post type out of the admin menu. */
	public function hide_legacy_product_menus(): void {
		remove_submenu_page( 'onloi-b2b', 'edit.php?post_type=onloi_b2b_product' );
		remove_submenu_page( 'onloi-b2b', 'edit-tags.php?taxonomy=onloi_b2b_product_category&post_type=onloi_b2b_product' );
	}

	public function post_type(): void {
		register_post_type( 'onloi_b2b_product', array( 'labels' => array( 'name' => __( 'B2B Ürünleri', 'onloi-b2b' ), 'singular_name' => __( 'B2B Ürünü', 'onloi-b2b' ), 'add_new_item' => __( 'B2B Ürünü Ekle', 'onloi-b2b' ), 'edit_item' => __( 'B2B Ürününü Düzenle', 'onloi-b2b' ) ), 'public' => false, 'show_ui' => true, 'show_in_menu' => 'onloi-b2b', 'show_in_rest' => true, 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ), 'capability_type' => 'post', 'map_meta_cap' => true ) );
		register_taxonomy( 'onloi_b2b_product_category', 'onloi_b2b_product', array( 'labels' => array( 'name' => __( 'B2B Ürün Kategorileri', 'onloi-b2b' ), 'singular_name' => __( 'B2B Ürün Kategorisi', 'onloi-b2b' ) ), 'public' => false, 'show_ui' => true, 'show_in_menu' => 'onloi-b2b', 'show_in_rest' => true, 'hierarchical' => true ) );
	}

	public function meta_boxes(): void {
		add_meta_box( 'onloi_b2b_product_customer_visibility', 'Musteriye ozel gorunurluk', array( $this, 'customer_visibility_meta_box' ), 'onloi_b2b_product', 'side' );
		add_meta_box( 'onloi_b2b_product_visibility', __( 'B2B ürün görünürlüğü', 'onloi-b2b' ), array( $this, 'meta_box' ), 'onloi_b2b_product', 'side' );
	}

	public function customer_visibility_meta_box( \WP_Post $post ): void {
		wp_nonce_field( 'onloi_b2b_product_visibility', 'onloi_b2b_product_visibility_nonce' );
		$scope = get_post_meta( $post->ID, '_onloi_b2b_visibility_scope', true ) ?: 'all';
		$customer_ids = get_post_meta( $post->ID, '_onloi_b2b_customer_ids', true );
		$customer_categories = get_post_meta( $post->ID, '_onloi_b2b_customer_categories', true );
		?><p><label><?php esc_html_e( 'Görünürlük', 'onloi-b2b' ); ?><select name="onloi_b2b_visibility_scope" style="width:100%"><option value="all" <?php selected( $scope, 'all' ); ?>><?php esc_html_e( 'Tüm müşteriler', 'onloi-b2b' ); ?></option><option value="category" <?php selected( $scope, 'category' ); ?>><?php esc_html_e( 'Müşteri kategorisi', 'onloi-b2b' ); ?></option><option value="customer" <?php selected( $scope, 'customer' ); ?>><?php esc_html_e( 'Belirli müşteriler', 'onloi-b2b' ); ?></option></select></label></p><p><label><?php esc_html_e( 'Kategori anahtarları', 'onloi-b2b' ); ?><input name="onloi_b2b_customer_categories" value="<?php echo esc_attr( $customer_categories ); ?>" placeholder="dealer, authorized_seller" style="width:100%"></label></p><p><label><?php esc_html_e( 'Müşteri ID’leri', 'onloi-b2b' ); ?><input name="onloi_b2b_customer_ids" value="<?php echo esc_attr( $customer_ids ); ?>" placeholder="12, 18" style="width:100%"></label></p><?php
	}

	public function meta_box( \WP_Post $post ): void {
		wp_nonce_field( 'onloi_b2b_product_meta', 'onloi_b2b_product_meta_nonce' );
		$is_new = (bool) get_post_meta( $post->ID, '_onloi_b2b_new_product', true ); $price = get_post_meta( $post->ID, '_onloi_b2b_list_price', true ); $currency = get_post_meta( $post->ID, '_onloi_b2b_currency', true ) ?: 'TRY'; $code = get_post_meta( $post->ID, '_onloi_b2b_product_code', true );
		?><p><label><?php esc_html_e( 'Ürün kodu', 'onloi-b2b' ); ?><input name="onloi_b2b_product_code" value="<?php echo esc_attr( $code ); ?>" style="width:100%"></label></p><label><input type="checkbox" name="onloi_b2b_new_product" value="1" <?php checked( $is_new ); ?>> <?php esc_html_e( 'Ana sayfada yeni ürün olarak göster', 'onloi-b2b' ); ?></label><p><label><?php esc_html_e( 'Liste fiyatı', 'onloi-b2b' ); ?><input type="number" min="0" step="0.01" name="onloi_b2b_list_price" value="<?php echo esc_attr( $price ); ?>" style="width:100%"></label></p><p><label><?php esc_html_e( 'Para birimi', 'onloi-b2b' ); ?><select name="onloi_b2b_currency" style="width:100%"><option value="TRY" <?php selected( $currency, 'TRY' ); ?>>TRY</option><option value="USD" <?php selected( $currency, 'USD' ); ?>>USD</option><option value="EUR" <?php selected( $currency, 'EUR' ); ?>>EUR</option></select></label></p><p class="description"><?php esc_html_e( 'Kapak görseli, açıklama ve kategori standart WordPress düzenleyicisi ile yönetilir. Taslak ürünler portalda görünmez.', 'onloi-b2b' ); ?></p><?php
	}

	public function woocommerce_meta_box(): void {
		global $post;
		$id = $post instanceof \WP_Post ? $post->ID : 0;
		$scope = $id ? get_post_meta( $id, '_onloi_b2b_visibility_scope', true ) : 'all';
		echo '<div class="options_group">';
		woocommerce_wp_select( array( 'id' => '_onloi_b2b_visibility_scope', 'label' => __( 'B2B görünürlüğü', 'onloi-b2b' ), 'options' => array( 'all' => __( 'Tüm müşteriler', 'onloi-b2b' ), 'category' => __( 'Müşteri kategorisi', 'onloi-b2b' ), 'customer' => __( 'Belirli müşteriler', 'onloi-b2b' ) ), 'value' => $scope ?: 'all', 'desc_tip' => true, 'description' => __( 'B2B kataloğunda bu ürünün hangi müşterilere gösterileceğini belirler.', 'onloi-b2b' ) ) );
		woocommerce_wp_text_input( array( 'id' => '_onloi_b2b_customer_categories', 'label' => __( 'B2B müşteri kategorileri', 'onloi-b2b' ), 'placeholder' => 'dealer, authorized_seller', 'description' => __( 'Virgülle ayırın. Kategori görünürlüğünde kullanılır.', 'onloi-b2b' ), 'desc_tip' => true ) );
		woocommerce_wp_text_input( array( 'id' => '_onloi_b2b_customer_ids', 'label' => __( 'B2B müşteri ID’leri', 'onloi-b2b' ), 'placeholder' => '12, 18', 'description' => __( 'Virgülle ayırın. Belirli müşteri görünürlüğünde kullanılır.', 'onloi-b2b' ), 'desc_tip' => true ) );
		echo '</div>';
	}

	public function save_woocommerce_meta( $product ): void {
		$scope = sanitize_key( wp_unslash( $_POST['_onloi_b2b_visibility_scope'] ?? 'all' ) );
		$product->update_meta_data( '_onloi_b2b_visibility_scope', in_array( $scope, array( 'all', 'category', 'customer' ), true ) ? $scope : 'all' );
		$product->update_meta_data( '_onloi_b2b_customer_categories', sanitize_text_field( wp_unslash( $_POST['_onloi_b2b_customer_categories'] ?? '' ) ) );
		$product->update_meta_data( '_onloi_b2b_customer_ids', sanitize_text_field( wp_unslash( $_POST['_onloi_b2b_customer_ids'] ?? '' ) ) );
	}

	public function save_visibility_meta( int $post_id, \WP_Post $post ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
		if ( ! isset( $_POST['onloi_b2b_product_visibility_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_product_visibility_nonce'] ) ), 'onloi_b2b_product_visibility' ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
		$scope = sanitize_key( wp_unslash( $_POST['onloi_b2b_visibility_scope'] ?? 'all' ) );
		update_post_meta( $post_id, '_onloi_b2b_visibility_scope', in_array( $scope, array( 'all', 'category', 'customer' ), true ) ? $scope : 'all' );
		update_post_meta( $post_id, '_onloi_b2b_customer_categories', sanitize_text_field( wp_unslash( $_POST['onloi_b2b_customer_categories'] ?? '' ) ) );
		update_post_meta( $post_id, '_onloi_b2b_customer_ids', sanitize_text_field( wp_unslash( $_POST['onloi_b2b_customer_ids'] ?? '' ) ) );
	}

	public function save_meta( int $post_id, \WP_Post $post ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
		if ( ! isset( $_POST['onloi_b2b_product_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_product_meta_nonce'] ) ), 'onloi_b2b_product_meta' ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
		update_post_meta( $post_id, '_onloi_b2b_new_product', empty( $_POST['onloi_b2b_new_product'] ) ? 0 : 1 ); update_post_meta( $post_id, '_onloi_b2b_product_code', sanitize_text_field( wp_unslash( $_POST['onloi_b2b_product_code'] ?? '' ) ) ); $price = isset( $_POST['onloi_b2b_list_price'] ) ? (float) $_POST['onloi_b2b_list_price'] : 0; update_post_meta( $post_id, '_onloi_b2b_list_price', max( 0, $price ) ); update_post_meta( $post_id, '_onloi_b2b_currency', in_array( $_POST['onloi_b2b_currency'] ?? 'TRY', array( 'TRY', 'USD', 'EUR' ), true ) ? sanitize_key( $_POST['onloi_b2b_currency'] ) : 'TRY' );
	}
}
