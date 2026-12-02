<?php
/**
 * Search results – all on one page inside accordions
 * Theme: Hello Elementor (custom)
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Tüm sonuçları tek sayfada çek
$search_term = get_search_query();
$q = new WP_Query( array(
	's'                   => $search_term,
	'post_type'           => 'any',
	'posts_per_page'      => -1, // tek sayfa
	'post_status'         => 'publish',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true
) );

// Sonuçları post type’a göre grupla
$results_by_type = array(
	'product' => array(),
	'post'    => array(),
	'page'    => array(),
	'other'   => array()
);

if ( $q->have_posts() ) {
	foreach ( $q->posts as $p ) {
		$pt = get_post_type( $p );
		if ( $pt === 'product' )       $results_by_type['product'][] = $p;
		elseif ( $pt === 'post' )      $results_by_type['post'][]    = $p;
		elseif ( $pt === 'page' )      $results_by_type['page'][]    = $p;
		else                           $results_by_type['other'][]   = $p;
	}
}

// “Diğer”i göstermiyoruz, Sayfalar’a ekle
if ( ! empty( $results_by_type['other'] ) ) {
	$results_by_type['page'] = array_merge( $results_by_type['page'], $results_by_type['other'] );
	$results_by_type['other'] = array();
}
?>

<style>
/* ——— Stil ——— */
.search-results-container{max-width:1200px;margin:0 auto;padding:60px 20px}
.search-page-header{margin-bottom:50px;text-align:center}
.search-page-header h1{font-size:1.8rem;color:#2d3561;margin-bottom:8px;font-weight:600}
.search-term{color:#8bc34a;font-weight:700;font-size:2rem}
.results-count{color:#666;font-size:.95rem;margin-top:10px}
.search-section{margin-bottom:20px}
.section-header{background:linear-gradient(135deg,#2d3561 0%,#3d4571 100%);color:#fff;padding:18px 30px;border-radius:8px;margin-bottom:0;display:flex;align-items:center;justify-content:space-between;cursor:pointer;transition:all .3s ease;user-select:none}
.section-header:hover{background:linear-gradient(135deg,#3d4571 0%,#4d5581 100%);transform:translateY(-2px);box-shadow:0 4px 12px rgba(45,53,97,.2)}
.section-header.active{border-radius:8px 8px 0 0}
.section-header-left{display:flex;align-items:center;gap:12px}
.section-header h2{font-size:1.4rem;margin:0;font-weight:600;display:flex;align-items:center;gap:12px}
.section-icon{width:28px;height:28px;background:#8bc34a;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem}
.section-header-right{display:flex;align-items:center;gap:15px}
.section-count{background:rgba(255,255,255,.2);padding:5px 15px;border-radius:20px;font-size:.9rem;font-weight:500}
.toggle-icon{width:24px;height:24px;display:flex;align-items:center;justify-content:center;font-size:1.2rem;transition:transform .3s ease}
.section-header.active .toggle-icon{transform:rotate(180deg)}
.search-results-list{background:#fff;border:1px solid #e0e0e0;border-top:none;border-radius:0 0 8px 8px;padding:20px;max-height:0;overflow:hidden;opacity:0;transition:max-height .4s ease,opacity .3s ease,padding .4s ease;display:grid;grid-template-columns:repeat(3,1fr);gap:25px}
.search-results-list.active{opacity:1;padding:20px} /* max-height JS ile ayarlanacak */
.search-result-item{background:#fff;border-left:4px solid #8bc34a;padding:25px;margin-bottom:0;border-radius:12px;box-shadow:0 4px 16px rgba(45,53,97,.08);transition:all .3s ease;border:1px solid #f0f0f0;    display: flex;
    flex-direction: column;
    justify-content: space-between;}
.search-result-item:hover{box-shadow:0 8px 32px rgba(45,53,97,.15);transform:translateY(-5px);border-left-color:#2d3561;border-color:#e0e0e0}
.result-thumbnail-wrapper{margin-bottom:20px}
.result-thumbnail-wrapper a{display:block;overflow:hidden;border-radius:6px}
.result-thumbnail-wrapper img{width:100%;height:200px;object-fit:contain;transition:transform .4s ease;border-radius:8px}
.search-result-item:hover .result-thumbnail-wrapper img{transform:scale(1.03)}
.result-title-link{font-size:1.3rem;color:#2d3561;text-decoration:none;font-weight:600;line-height:1.4;display:block;margin-bottom:15px;transition:color .2s ease;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.result-title-link:hover{color:#8bc34a}
.result-excerpt-text{color:#555;line-height:1.8;font-size:.98rem}
.result-excerpt-text p{margin:0}
.result-meta{margin-top:12px;padding-top:12px;border-top:1px solid #f0f0f0;display:flex;gap:15px;flex-wrap:wrap}
.result-meta-item{font-size:.85rem;color:#999}
.woocommerce-price{color:#8bc34a;font-weight:700;font-size:1.1rem}
.no-results-box{text-align:center;padding:80px 30px;background:linear-gradient(135deg,#f8f9fc 0%,#fff 100%);border-radius:12px;border:2px dashed #e0e0e0}
.no-results-box p{font-size:1.15rem;color:#666;margin:0;line-height:1.6}
.product-code-badge{background:linear-gradient(135deg,#2d3561 0%,#3d4571 100%);color:#fff;padding:8px 16px;border-radius:25px;font-size:.9rem;font-weight:700;display:inline-flex;align-items:center;gap:8px;margin-bottom:15px;box-shadow:0 2px 8px rgba(45,53,97,.2);transition:all .3s ease}
.product-code-badge:hover{background:linear-gradient(135deg,#8bc34a 0%,#7cb342 100%);transform:scale(1.05)}
.product-code-badge .code-icon{font-size:1rem}
.product-code-badge .code-text{font-weight:600;color:rgba(255,255,255,.8);font-size:.8rem}
@media (max-width:1024px){.search-results-list{grid-template-columns:1fr;gap:20px}}
@media (max-width:768px){
	.search-results-container{padding:40px 15px}
	.search-page-header h1{font-size:1.4rem}
	.search-term{font-size:1.6rem}
	.section-header{flex-direction:column;gap:10px;text-align:center;padding:15px 20px}
	.section-header-left,.section-header-right{width:100%;justify-content:center}
	.search-result-item{padding:20px}
	.result-title-link{font-size:1.3rem}
	.search-results-list{grid-template-columns:1fr;gap:15px}
	.product-code-badge{font-size:.85rem;padding:6px 12px}
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const headers = document.querySelectorAll('.section-header');

  function openSection(header){
    const list = header.nextElementSibling;
    header.classList.add('active');
    list.classList.add('active');
    // Gerçek yüksekliği ver, kesilmesin
    list.style.maxHeight = list.scrollHeight + 'px';
  }

  function closeSection(header){
    const list = header.nextElementSibling;
    header.classList.remove('active');
    list.style.maxHeight = 0;
    list.classList.remove('active');
  }

  // İlk bölümü aç
  if (headers.length){ openSection(headers[0]); }

  headers.forEach(h=>{
    h.addEventListener('click', ()=>{
      const isOpen = h.classList.contains('active');
      if (isOpen) closeSection(h); else openSection(h);
    });
  });

  // Resize’da açık bölümlerin yüksekliğini güncelle
  window.addEventListener('resize', ()=>{
    document.querySelectorAll('.search-results-list.active').forEach(list=>{
      list.style.maxHeight = list.scrollHeight + 'px';
    });
  });
});
</script>

<main id="content" class="site-main">
  <div class="search-results-container">
    <header class="search-page-header">
      <h1>Arama Sonuçları</h1>
      <div class="search-term">"<?php echo esc_html( $search_term ); ?>"</div>
      <?php if ( $q->found_posts ) : ?>
        <div class="results-count"><?php echo intval( $q->found_posts ); ?> sonuç bulundu</div>
      <?php endif; ?>
    </header>

    <div class="page-content">
    <?php if ( $q->have_posts() ) : ?>

      <?php if ( ! empty( $results_by_type['product'] ) ) : ?>
      <div class="search-section">
        <div class="section-header">
          <div class="section-header-left">
            <span class="section-icon">🛒</span>
            <h2>Ürünler</h2>
          </div>
          <div class="section-header-right">
            <span class="section-count"><?php echo count( $results_by_type['product'] ); ?> ürün</span>
            <span class="toggle-icon">▼</span>
          </div>
        </div>
        <div class="search-results-list">
          <?php foreach ( $results_by_type['product'] as $product_post ) :
            $link = get_permalink( $product_post->ID ); ?>
            <article class="search-result-item">
				<div class="spacebet">
					
			
              <?php if ( has_post_thumbnail( $product_post->ID ) ) : ?>
                <div class="result-thumbnail-wrapper">
                  <a href="<?php echo esc_url( $link ); ?>">
                    <?php echo get_the_post_thumbnail( $product_post->ID, 'large' ); ?>
                  </a>
                </div>
              <?php endif; ?>
              <h3 class="entry-title">
                <a class="result-title-link" href="<?php echo esc_url( $link ); ?>">
                  <?php echo esc_html( get_the_title( $product_post->ID ) ); ?>
                </a>
              </h3>
              <div class="result-excerpt-text">
                <?php echo wp_kses_post( wp_trim_words( get_the_excerpt( $product_post->ID ), 30 ) ); ?>
              </div>
						</div>
              <?php
              $product_code = get_post_meta( $product_post->ID, '_product_code', true );
              if ( ! empty( $product_code ) ) : ?>
                <div class="product-code-badge">
                  <span class="code-icon">🏷️</span>
                  <span class="code-text">Ürün Kodu:</span>
                  <strong><?php echo esc_html( $product_code ); ?></strong>
                </div>
              <?php endif; ?>
      
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ( ! empty( $results_by_type['page'] ) ) : ?>
      <div class="search-section">
        <div class="section-header">
          <div class="section-header-left">
            <span class="section-icon">📄</span>
            <h2>Sayfalar</h2>
          </div>
          <div class="section-header-right">
            <span class="section-count"><?php echo count( $results_by_type['page'] ); ?> sayfa</span>
            <span class="toggle-icon">▼</span>
          </div>
        </div>
        <div class="search-results-list">
          <?php foreach ( $results_by_type['page'] as $page_post ) :
            $link = get_permalink( $page_post->ID ); ?>
            <article class="search-result-item">
              <?php if ( has_post_thumbnail( $page_post->ID ) ) : ?>
                <div class="result-thumbnail-wrapper">
                  <a href="<?php echo esc_url( $link ); ?>">
                    <?php echo get_the_post_thumbnail( $page_post->ID, 'large' ); ?>
                  </a>
                </div>
              <?php endif; ?>
              <h3 class="entry-title">
                <a class="result-title-link" href="<?php echo esc_url( $link ); ?>">
                  <?php echo esc_html( get_the_title( $page_post->ID ) ); ?>
                </a>
              </h3>
              <div class="result-excerpt-text">
                <?php echo wp_kses_post( wp_trim_words( get_the_excerpt( $page_post->ID ), 30 ) ); ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

      <?php if ( ! empty( $results_by_type['post'] ) ) : ?>
      <div class="search-section">
        <div class="section-header">
          <div class="section-header-left">
            <span class="section-icon">📝</span>
            <h2>Blog Yazıları</h2>
          </div>
          <div class="section-header-right">
            <span class="section-count"><?php echo count( $results_by_type['post'] ); ?> yazı</span>
            <span class="toggle-icon">▼</span>
          </div>
        </div>
        <div class="search-results-list">
          <?php foreach ( $results_by_type['post'] as $blog_post ) :
            $link = get_permalink( $blog_post->ID ); ?>
            <article class="search-result-item">
              <?php if ( has_post_thumbnail( $blog_post->ID ) ) : ?>
                <div class="result-thumbnail-wrapper">
                  <a href="<?php echo esc_url( $link ); ?>">
                    <?php echo get_the_post_thumbnail( $blog_post->ID, 'large' ); ?>
                  </a>
                </div>
              <?php endif; ?>
              <h3 class="entry-title">
                <a class="result-title-link" href="<?php echo esc_url( $link ); ?>">
                  <?php echo esc_html( get_the_title( $blog_post->ID ) ); ?>
                </a>
              </h3>
              <div class="result-excerpt-text">
                <?php echo wp_kses_post( wp_trim_words( get_the_excerpt( $blog_post->ID ), 30 ) ); ?>
              </div>
              <div class="result-meta">
                <span class="result-meta-item">📅 <?php echo esc_html( get_the_date( '', $blog_post->ID ) ); ?></span>
                <span class="result-meta-item">✍️ <?php echo esc_html( get_the_author_meta( 'display_name', $blog_post->post_author ) ); ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    <?php else : ?>
      <div class="no-results-box">
        <p>Üzgünüz, aradığınız kriterlere uygun içerik bulunamadı.<br>Lütfen farklı anahtar kelimeler ile tekrar deneyin.</p>
      </div>
    <?php endif; ?>
    </div>
  </div>
</main>
