<?php
namespace OnloiB2B\Admin;

defined( 'ABSPATH' ) || exit;

/** Reusable Elementor layouts that are visible only in the B2B administration menu. */
final class Templates {
	public function register(): void {
		$this->post_type();
		if ( did_action( 'elementor/loaded' ) ) { $this->enable_elementor(); }
		$this->ensure_defaults();
		add_action( 'init', array( $this, 'post_type' ) );
		add_action( 'elementor/init', array( $this, 'enable_elementor' ) );
		add_action( 'add_meta_boxes_page', array( $this, 'page_meta_box' ) );
		add_action( 'save_post_page', array( $this, 'save_page_template' ), 10, 2 );
	}

	public function post_type(): void {
		register_post_type( 'onloi_b2b_template', array(
			'labels' => array(
				'name' => __( 'B2B Şablonları', 'onloi-b2b' ), 'singular_name' => __( 'B2B Şablonu', 'onloi-b2b' ),
				'add_new_item' => __( 'B2B Şablonu Ekle', 'onloi-b2b' ), 'edit_item' => __( 'B2B Şablonunu Düzenle', 'onloi-b2b' ),
			),
			'public' => false, 'show_ui' => true, 'show_in_menu' => 'onloi-b2b', 'show_in_rest' => true,
			'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ), 'capability_type' => 'post', 'map_meta_cap' => true,
		) );
	}

	public function enable_elementor(): void {
		$supported = get_option( 'elementor_cpt_support', array( 'post', 'page' ) );
		if ( ! is_array( $supported ) ) { $supported = array( 'post', 'page' ); }
		if ( ! in_array( 'onloi_b2b_template', $supported, true ) ) { $supported[] = 'onloi_b2b_template'; update_option( 'elementor_cpt_support', array_values( array_unique( $supported ) ), false ); }
	}

	/** Create one reusable portal layout and assign it only where no template was chosen yet. */
	public function ensure_defaults(): void {
		$template_id = absint( get_option( 'onloi_b2b_default_template_id' ) );
		if ( ! $template_id || 'onloi_b2b_template' !== get_post_type( $template_id ) ) {
			$template_id = wp_insert_post( array(
				'post_type' => 'onloi_b2b_template', 'post_status' => 'publish',
				'post_title' => __( 'Varsayılan B2B Portal Yerleşimi', 'onloi-b2b' ),
				'post_content' => '<div class="onloi-b2b-app"><aside class="onloi-b2b-sidebar">[onloi_b2b_portal_brand][onloi_b2b_portal_navigation]</aside>[onloi_b2b_portal_view]</div>',
			), true );
			if ( is_wp_error( $template_id ) ) { return; }
			update_option( 'onloi_b2b_default_template_id', (int) $template_id, false );
		}
		foreach ( array( 'portal_home', 'portal_request', 'portal_requests', 'portal_purchases', 'portal_price_lists', 'portal_bonuses', 'portal_news', 'portal_support', 'portal_profile' ) as $key ) {
			$page_id = absint( get_option( 'onloi_b2b_page_' . $key ) );
			if ( $page_id && ! self::has_elementor_data( $page_id ) && ! self::selected_for_page( $page_id ) ) { update_post_meta( $page_id, '_onloi_b2b_page_template_id', (int) $template_id ); }
		}
	}

	public function page_meta_box( \WP_Post $post ): void {
		if ( ! self::is_b2b_page( $post->ID ) ) { return; }
		add_meta_box( 'onloi_b2b_page_template', __( 'B2B Sayfa Şablonu', 'onloi-b2b' ), array( $this, 'page_meta_box_content' ), 'page', 'side' );
	}

	public function page_meta_box_content( \WP_Post $post ): void {
		$selected = self::has_elementor_data( $post->ID ) ? 0 : self::selected_for_page( $post->ID ); $templates = get_posts( array( 'post_type' => 'onloi_b2b_template', 'post_status' => 'publish', 'numberposts' => 200, 'orderby' => 'title', 'order' => 'ASC' ) );
		wp_nonce_field( 'onloi_b2b_page_template', 'onloi_b2b_page_template_nonce' ); ?>
		<p><select class="widefat" name="onloi_b2b_page_template_id"><option value="0"><?php esc_html_e( 'Bu sayfanın Elementor içeriğini kullan', 'onloi-b2b' ); ?></option><?php foreach ( $templates as $template ) : ?><option value="<?php echo esc_attr( (string) $template->ID ); ?>" <?php selected( $selected, $template->ID ); ?>><?php echo esc_html( $template->post_title ); ?></option><?php endforeach; ?></select></p><p class="description"><?php esc_html_e( 'Seçilen B2B şablonu sayfanın Elementor tasarımını devralır. Şablonda [onloi_b2b_portal_navigation] ve [onloi_b2b_portal_view] kısa kodlarını kullanın.', 'onloi-b2b' ); ?></p><?php
	}

	public function save_page_template( int $post_id, \WP_Post $post ): void {
		if ( ! self::is_b2b_page( $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) { return; }
		if ( ! isset( $_POST['onloi_b2b_page_template_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['onloi_b2b_page_template_nonce'] ) ), 'onloi_b2b_page_template' ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
		$template_id = absint( $_POST['onloi_b2b_page_template_id'] ?? 0 );
		if ( $template_id && 'onloi_b2b_template' !== get_post_type( $template_id ) ) { return; }
		update_post_meta( $post_id, '_onloi_b2b_page_template_id', $template_id );
	}

	public static function selected_for_page( int $page_id ): int { if ( self::has_elementor_data( $page_id ) ) { return 0; } $template_id = absint( get_post_meta( $page_id, '_onloi_b2b_page_template_id', true ) ); return $template_id && 'onloi_b2b_template' === get_post_type( $template_id ) ? $template_id : 0; }

	private static function has_elementor_data( int $page_id ): bool { return '' !== trim( (string) get_post_meta( $page_id, '_elementor_data', true ) ); }

	private static function is_b2b_page( int $page_id ): bool { foreach ( array( 'portal_home', 'portal_request', 'portal_requests', 'portal_purchases', 'portal_price_lists', 'portal_bonuses', 'portal_news', 'portal_support', 'portal_profile' ) as $key ) { if ( $page_id === absint( get_option( 'onloi_b2b_page_' . $key ) ) ) { return true; } } return $page_id > 0 && has_shortcode( (string) get_post_field( 'post_content', $page_id ), 'onloi_b2b_portal_page' ); }
}
