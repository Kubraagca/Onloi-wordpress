<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class Onloi_Blog_Grid_Widget extends \Elementor\Widget_Base {

	public function get_name() { return 'onloi_blog_grid'; }
	public function get_title() { return 'Onloi - Blog Grid'; }
	public function get_icon() { return 'eicon-posts-grid'; }
	public function get_categories() { return ['general']; }
	public function get_style_depends() { return ['onloi-blog-grid']; }
	public function get_script_depends() { return ['onloi-blog-grid']; }

	protected function register_controls() {

		/* ── Query ── */
		$this->start_controls_section('section_query', [
			'label' => 'Query',
		]);

		$this->add_control('posts_per_page', [
			'label'   => 'Sayfa Başına Yazı',
			'type'    => \Elementor\Controls_Manager::NUMBER,
			'default' => 6,
			'min'     => 1,
			'max'     => 30,
		]);

		$this->add_control('orderby', [
			'label'   => 'Sıralama',
			'type'    => \Elementor\Controls_Manager::SELECT,
			'default' => 'date',
			'options' => [
				'date'          => 'Tarih',
				'title'         => 'Başlık',
				'modified'      => 'Güncelleme',
				'rand'          => 'Rastgele',
				'comment_count' => 'Yorum Sayısı',
			],
		]);

		$this->add_control('order', [
			'label'   => 'Yön',
			'type'    => \Elementor\Controls_Manager::SELECT,
			'default' => 'DESC',
			'options' => [
				'DESC' => 'Azalan',
				'ASC'  => 'Artan',
			],
		]);

		$cats = get_categories(['hide_empty' => true]);
		$cat_options = [];
		foreach ( $cats as $cat ) {
			$cat_options[ $cat->term_id ] = $cat->name;
		}

		$this->add_control('categories', [
			'label'       => 'Kategoriler (boş = hepsi)',
			'type'        => \Elementor\Controls_Manager::SELECT2,
			'options'     => $cat_options,
			'multiple'    => true,
			'label_block' => true,
		]);

		$this->add_control('show_category_filter', [
			'label'        => 'Kategori Filtreleri Göster',
			'type'         => \Elementor\Controls_Manager::SWITCHER,
			'default'      => 'yes',
			'label_on'     => 'Evet',
			'label_off'    => 'Hayır',
		]);

		$this->add_control('excerpt_length', [
			'label'   => 'Özet Uzunluğu (kelime)',
			'type'    => \Elementor\Controls_Manager::NUMBER,
			'default' => 18,
			'min'     => 5,
			'max'     => 60,
		]);

		$this->add_control('read_more_text', [
			'label'   => 'Devamını Oku Metni',
			'type'    => \Elementor\Controls_Manager::TEXT,
			'default' => 'Devamını İncele',
		]);

		$this->end_controls_section();

		/* ── Grid ── */
		$this->start_controls_section('section_grid', [
			'label' => 'Grid Ayarları',
		]);

		$this->add_control('columns', [
			'label'   => 'Kolon (Masaüstü)',
			'type'    => \Elementor\Controls_Manager::SELECT,
			'default' => '3',
			'options' => [
				'2' => '2',
				'3' => '3',
				'4' => '4',
			],
		]);

		$this->end_controls_section();

		/* ── Style: Card ── */
		$this->start_controls_section('section_style_card', [
			'label' => 'Kart Stili',
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		]);

		$this->add_control('card_bg', [
			'label'   => 'Kart Arka Plan',
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#ffffff',
			'selectors' => ['{{WRAPPER}} .obg-card' => 'background:{{VALUE}}'],
		]);

		$this->add_control('card_radius', [
			'label'   => 'Köşe Yarıçapı',
			'type'    => \Elementor\Controls_Manager::SLIDER,
			'default' => ['size' => 12, 'unit' => 'px'],
			'range'   => ['px' => ['min' => 0, 'max' => 30]],
			'selectors' => ['{{WRAPPER}} .obg-card' => 'border-radius:{{SIZE}}{{UNIT}}'],
		]);

		$this->end_controls_section();

		/* ── Style: Typography ── */
		$this->start_controls_section('section_style_typo', [
			'label' => 'Tipografi & Renkler',
			'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
		]);

		$this->add_control('title_color', [
			'label'   => 'Başlık Rengi',
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#1a1a2e',
			'selectors' => ['{{WRAPPER}} .obg-title a' => 'color:{{VALUE}}'],
		]);

		$this->add_control('excerpt_color', [
			'label'   => 'Özet Rengi',
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#555555',
			'selectors' => ['{{WRAPPER}} .obg-excerpt' => 'color:{{VALUE}}'],
		]);

		$this->add_control('accent_color', [
			'label'   => 'Accent Renk (Buton & Aktif Tab)',
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#24135f',
			'selectors' => [
				'{{WRAPPER}} .obg-btn'               => 'color:{{VALUE}}',
				'{{WRAPPER}} .obg-filter-btn.active'  => 'background:{{VALUE}}; border-color:{{VALUE}}',
				'{{WRAPPER}} .obg-page-link.current'  => 'background:{{VALUE}}; border-color:{{VALUE}}',
			],
		]);

		$this->add_control('cat_badge_bg', [
			'label'   => 'Kategori Badge Arka Plan',
			'type'    => \Elementor\Controls_Manager::COLOR,
			'default' => '#79BE20',
			'selectors' => ['{{WRAPPER}} .obg-cat-badge' => 'background:{{VALUE}}'],
		]);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$widget_id = $this->get_id();

		$paged = 1;
		if ( ! \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
			$paged = max( 1, intval( get_query_var('paged') ?: get_query_var('page') ?: 1 ) );
		}

		$args = [
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => intval( $s['posts_per_page'] ),
			'orderby'        => $s['orderby'],
			'order'          => $s['order'],
			'paged'          => $paged,
		];

		$selected_cats = ! empty( $s['categories'] ) ? $s['categories'] : [];

		if ( ! empty( $selected_cats ) ) {
			$args['tax_query'] = [[
				'taxonomy' => 'category',
				'field'    => 'term_id',
				'terms'    => array_map( 'intval', $selected_cats ),
			]];
		}

		$q = new \WP_Query( $args );

		$filter_cats = [];
		if ( $s['show_category_filter'] === 'yes' ) {
			if ( ! empty( $selected_cats ) ) {
				foreach ( $selected_cats as $cid ) {
					$term = get_term( intval($cid), 'category' );
					if ( $term && ! is_wp_error( $term ) ) {
						$filter_cats[] = $term;
					}
				}
			} else {
				$filter_cats = get_categories(['hide_empty' => true]);
			}
		}

		$col_class = 'obg-col-' . intval( $s['columns'] );
		$excerpt_len = intval( $s['excerpt_length'] );
		$read_more = esc_html( $s['read_more_text'] );

		?>
		<div class="obg-wrapper" id="obg-<?php echo esc_attr($widget_id); ?>">

			<?php if ( ! empty( $filter_cats ) ) : ?>
			<div class="obg-filters">
				<button class="obg-filter-btn active" data-cat="all">Tümü</button>
				<?php foreach ( $filter_cats as $fc ) : ?>
					<button class="obg-filter-btn" data-cat="<?php echo esc_attr($fc->slug); ?>">
						<?php echo esc_html($fc->name); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<?php if ( $q->have_posts() ) : ?>
			<div class="obg-grid <?php echo esc_attr($col_class); ?>">
				<?php while ( $q->have_posts() ) : $q->the_post();
					$cats_list = get_the_category();
					$cat_slugs = array_map( function($c){ return $c->slug; }, $cats_list );
				?>
				<div class="obg-item" data-cats="<?php echo esc_attr( implode(',', $cat_slugs) ); ?>">
					<div class="obg-card">
						<div class="obg-thumb-wrap">
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="obg-thumb-link">
									<?php the_post_thumbnail('medium_large', ['class' => 'obg-thumb', 'loading' => 'lazy']); ?>
								</a>
							<?php endif; ?>

							<?php if ( ! empty( $cats_list ) ) : ?>
							<div class="obg-cat-badges">
								<?php foreach ( $cats_list as $cat ) : ?>
									<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="obg-cat-badge">
										<?php echo esc_html( $cat->name ); ?>
									</a>
								<?php endforeach; ?>
							</div>
							<?php endif; ?>
						</div>

						<div class="obg-body">
							<h2 class="obg-title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="obg-excerpt"><?php echo wp_trim_words( get_the_excerpt(), $excerpt_len, '...' ); ?></p>
							<div class="obg-footer">
								<a href="<?php the_permalink(); ?>" class="obg-btn">
									<?php echo $read_more; ?>
									<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
								</a>
							</div>
						</div>
					</div>
				</div>
				<?php endwhile; ?>
			</div>

			<?php
			$total_pages = $q->max_num_pages;
			if ( $total_pages > 1 ) :
			?>
			<nav class="obg-pagination">
				<?php
				$big = 999999999;
				$links = paginate_links([
					'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
					'format'    => '?paged=%#%',
					'current'   => $paged,
					'total'     => $total_pages,
					'type'      => 'array',
					'prev_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>',
					'next_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>',
					'mid_size'  => 2,
					'end_size'  => 1,
				]);

				if ( $links ) :
					foreach ( $links as $link ) :
						$link = str_replace( 'page-numbers', 'obg-page-link', $link );
						$link = str_replace( 'current', 'current', $link );
						echo $link;
					endforeach;
				endif;
				?>
			</nav>
			<?php endif; ?>

			<?php else : ?>
				<p class="obg-empty">Henüz yazı bulunamadı.</p>
			<?php endif; wp_reset_postdata(); ?>
		</div>
		<?php
	}
}