<?php
/**
 * The Template for displaying all single products
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' ); ?>

<div class="single-product-container">
    <?php custom_breadcrumb(); ?>
    <div class="container">
        <?php while ( have_posts() ) : ?>
            <?php the_post(); ?>
            
            <div class="product-wrapper">
                <div class="row">
                    <!-- Ürün Görselleri -->
                    <div class="col-lg-6">
                        <div class="product-images-section">
                            <?php
                            global $product;
                            $attachment_ids = $product->get_gallery_image_ids();
                            $main_image_id = $product->get_image_id();
                            
                            // Ana görsel varsa gallery'ye ekle
                            if ($main_image_id) {
                                array_unshift($attachment_ids, $main_image_id);
                            }
                            
                            if (!empty($attachment_ids)) {
                                echo '<div class="product-gallery-container">';
                                
                                // Thumbnail gallery (sol taraf)
                                if (count($attachment_ids) > 1) {
                                    echo '<div class="product-thumbnails">';
                                    foreach ($attachment_ids as $index => $attachment_id) {
                                        $thumbnail = wp_get_attachment_image_src($attachment_id, 'thumbnail');
                                        $full_image = wp_get_attachment_image_src($attachment_id, 'full');
                                        if ($thumbnail && $full_image) {
                                            $active_class = $index === 0 ? ' active' : '';
                                            $thumbnail_webp = function_exists('onloi_webp_upload_url') ? onloi_webp_upload_url($thumbnail[0]) : false;
                                            echo '<div class="thumbnail-item' . $active_class . '" data-full="' . esc_url($full_image[0]) . '">';
                                            if ($thumbnail_webp) {
                                                echo '<picture><source type="image/webp" srcset="' . esc_url($thumbnail_webp) . '"><img src="' . esc_url($thumbnail[0]) . '" alt="' . get_the_title() . '"></picture>';
                                            } else {
                                                echo '<img src="' . esc_url($thumbnail[0]) . '" alt="' . get_the_title() . '">';
                                            }
                                            echo '</div>';
                                        }
                                    }
                                    echo '</div>';
                                }
                                
                                // Ana görsel (sağ taraf)
                                $main_image = wp_get_attachment_image_src($attachment_ids[0], 'full');
                                if ($main_image) {
                                    $main_image_webp = function_exists('onloi_webp_upload_url') ? onloi_webp_upload_url($main_image[0]) : false;
                                    echo '<div class="main-product-image">';
                                    if ($main_image_webp) {
                                        echo '<picture><source type="image/webp" srcset="' . esc_url($main_image_webp) . '"><img src="' . esc_url($main_image[0]) . '" alt="' . get_the_title() . '" class="lightbox-trigger" data-lightbox="product-gallery" data-title="' . get_the_title() . '"></picture>';
                                    } else {
                                        echo '<img src="' . esc_url($main_image[0]) . '" alt="' . get_the_title() . '" class="lightbox-trigger" data-lightbox="product-gallery" data-title="' . get_the_title() . '">';
                                    }
                                    echo '</div>';
                                }
                                
                                echo '</div>';
                            } else {
                                echo '<div class="no-product-image">Görsel bulunmamaktadır</div>';
                            }
                            ?>
                        </div>
                    </div>
                    
                    <!-- Ürün Bilgileri -->
                    <div class="col-lg-6">
                        <div class="product-summary">
                            <?php
                            /**
                             * Hook: woocommerce_single_product_summary.
                             *
                             * @hooked woocommerce_template_single_title - 5
                             * @hooked woocommerce_template_single_rating - 10
                             * @hooked woocommerce_template_single_price - 10
                             * @hooked woocommerce_template_single_excerpt - 20
                             * @hooked woocommerce_template_single_add_to_cart - 30
                             * @hooked woocommerce_template_single_meta - 40
                             * @hooked woocommerce_template_single_sharing - 50
                             * @hooked WC_Structured_Data::generate_product_data() - 60
                             */
                            
                            // Ürün başlığı
                            echo '<h2 class="product-title">' . get_the_title() . '</h2>';
                            
                            // Ürün kodu
                            $product_code = get_post_meta(get_the_ID(), '_product_code', true);
                            if ($product_code) {
                                echo '<div class="product-code-display">';
                                echo '<i class="fas fa-barcode"></i> ';
                                echo '<span class="code-label">Ürün Kodu:</span> ';
                                echo '<span class="code-value">' . esc_html($product_code) . '</span>';
                                echo '</div>';
                            }
                            
                            // Ürün kısa açıklaması
                            $short_description = get_the_excerpt();
                            if ($short_description) {
                                echo '<div class="product-short-description">';
                                echo '<p>' . $short_description . '</p>';
                                echo '</div>';
                            }

                            // Yalnızca ortalama değerlendirmeyi göster (detaylar yorum tabında)
                            $average_rating = get_post_meta(get_the_ID(), '_average_rating', true);
                            $rating_count = get_post_meta(get_the_ID(), '_rating_count', true);
                            
                            if (!$average_rating) $average_rating = 0;
                            if (!$rating_count) $rating_count = 0;
                            
                            echo '<div class="rating-summary">';
                            echo '<div class="stars-display">';
                            for ($i = 1; $i <= 5; $i++) {
                                $class = $i <= $average_rating ? 'fas fa-star filled' : 'far fa-star';
                                echo '<i class="' . $class . '"></i>';
                            }
                            echo '</div>';
                            echo '<span class="rating-text">(' . $rating_count . ' değerlendirme)</span>';
                            echo '</div>';
                            
                            // Fiyat
                            do_action( 'woocommerce_single_product_summary' );
                            ?>
                        </div>
                    </div>
                </div>
                
                <!-- Ürün Tab'ları ve Sidebar -->
                <div class="product-tabs-with-sidebar">
                    <div class="product-tabs-section">
                        <div class="custom-tabs">
                            <ul class="tab-nav">
                                <li class="tab-item active">
                                    <a href="#teknik-ozellikler" class="tab-link">
                                        <i class="fas fa-cogs"></i>
                                        Teknik Özellikler
                                    </a>
                                </li>
                                <li class="tab-item">
                                    <a href="#teklif-alin" class="tab-link">
                                        <i class="fas fa-envelope"></i>
                                        Teklif Alın
                                    </a>
                                </li>
                                <li class="tab-item">
                                    <a href="#yazilimlar" class="tab-link">
                                        <i class="fas fa-laptop-code"></i>
                                        Yazılımlar
                                    </a>
                                </li>
                                <li class="tab-item">
                                    <a href="#sss" class="tab-link">
                                        <i class="fas fa-question-circle"></i>
                                        SSS
                                    </a>
                                </li>
                                <li class="tab-item">
                                    <a href="#yorum-degerlendirme" class="tab-link">
                                        <i class="fas fa-comments"></i>
                                        Değerlendirmeler
                                    </a>
                                </li>
                            </ul>
                            
                            <div class="tab-content">
                                <!-- Teknik Özellikler -->
                                <div id="teknik-ozellikler" class="tab-pane active">
                                    <div class="tab-content-wrapper">
                                        <div class="specifications-content">
                                            <?php
                                            global $product;
                                            $description = $product->get_description();
                                            if ($description) {
                                                echo wpautop($description);
                                            } else {
                                                echo '<p>Bu ürün için teknik özellik bilgisi bulunmamaktadır.</p>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Teklif Alın -->
                                <div id="teklif-alin" class="tab-pane">
                                    <div class="tab-content-wrapper">
                                        <div class="quote-form-content">
                                            <p>Bu ürün için özel teklif almak istiyorsanız aşağıdaki formu doldurun:</p>
                                            <!-- Buraya shortcode eklenecek -->
                                            <?php $product_title = get_the_title();
                                            $product_url = get_permalink();
                                            echo do_shortcode('[contact-form-7 id="634433c" title="Teklif Alın" product-title="' . esc_attr($product_title) . '" product-url="' . esc_attr($product_url) . '"]'); ?>
                                        </div>
										<!-- CF7 Success Modal -->
<div id="cf7-success-modal" class="cf7-modal" aria-hidden="true">
  <div class="cf7-modal__backdrop" data-cf7-close></div>

  <div class="cf7-modal__panel" role="dialog" aria-modal="true" aria-labelledby="cf7-modal-title">
    <button type="button" class="cf7-modal__close" data-cf7-close aria-label="Kapat">×</button>

    <h3 id="cf7-modal-title" class="cf7-modal__title">Formunuz başarıyla gönderildi 🎉</h3>
    <p class="cf7-modal__text">
      Talebinizi aldık. En kısa sürede sizinle iletişime geçeceğiz.
    </p>

    <div class="cf7-modal__actions">
      <button type="button" class="cf7-modal__btn" data-cf7-close>Tamam</button>
    </div>
  </div>
</div>

                                    </div>
                                </div>
                                
                                <!-- Yazılımlar -->
                                <div id="yazilimlar" class="tab-pane">
                                    <div class="tab-content-wrapper">
                                        
                                        <div class="software-cards-container">
                                            <?php
                                            $software_cards = get_post_meta(get_the_ID(), '_software_cards', true);
                                            $yazilimlar = get_post_meta(get_the_ID(), '_yazilimlar', true);

                                            if ($software_cards && is_array($software_cards) && !empty($software_cards)) {
                                                // Yeni kart tabanlı sistem
                                                echo '<div class="software-cards-grid">';
                                                foreach ($software_cards as $card) {
                                                    if (empty($card['title']) && empty($card['description'])) continue;

                                                    echo '<div class="software-card">';
                                                    if (!empty($card['photo'])) {
                                                        echo '<div class="software-card-image">';
                                                        echo '<img src="' . esc_url($card['photo']) . '" alt="' . esc_attr($card['title']) . '">';
                                                        echo '</div>';
                                                    }
                                                    echo '<div class="software-card-content">';
                                                    if (!empty($card['title'])) {
                                                        echo '<h4 class="software-card-title">' . esc_html($card['title']) . '</h4>';
                                                    }
                                                    if (!empty($card['description'])) {
                                                        echo '<p class="software-card-description">' . esc_html($card['description']) . '</p>';
                                                    }
                                                    if (!empty($card['button_text']) && !empty($card['button_url'])) {
                                                        echo '<a href="' . esc_url($card['button_url']) . '" class="software-card-button" target="_blank" rel="noopener">';
                                                        echo esc_html($card['button_text']);
                                                        echo '</a>';
                                                    }

                                                    // Son sürümler bölümü
                                                    if (isset($card['versions']) && is_array($card['versions']) && !empty($card['versions'])) {
                                                        echo '<div class="software-versions">';
                                                        if (!empty($card['versions'][1]['version'])) {
                                                        echo '<h5>Önceki Sürümler</h5>';
                                                        }
                                                        echo '<div class="versions-list">';
                                                        for ($v = 1; $v <= 3; $v++) {
                                                            if (!empty($card['versions'][$v]['version']) || !empty($card['versions'][$v]['link'])) {
                                                                echo '<div class="version-item">';
                                                                if (!empty($card['versions'][$v]['version'])) {
                                                                    echo '<span class="version-number">' . esc_html($card['versions'][$v]['version']) . '</span>';
                                                                }
                                                                if (!empty($card['versions'][$v]['link'])) {
                                                                    echo '<a href="' . esc_url($card['versions'][$v]['link']) . '" class="version-link" target="_blank" rel="noopener">İndir</a>';
                                                                }
                                                                echo '</div>';
                                                            }
                                                        }
                                                        echo '</div>';
                                                        echo '</div>';
                                                    }
                                                    echo '</div>';
                                                    echo '</div>';
                                                }
                                                echo '</div>';
                                            } elseif ($yazilimlar) {
                                                // Eski metin tabanlı sistem (geriye uyumluluk)
                                                echo '<div class="software-legacy-content">';
                                                echo '<div class="legacy-notice">';
                                                echo '<p><strong>Not:</strong> Bu ürün için eski yazılım formatı kullanılmaktadır. Yeni kart tabanlı sisteme geçmek için ürün düzenleme sayfasından yeni yazılım kartları ekleyebilirsiniz.</p>';
                                                echo '</div>';
                                                echo wpautop($yazilimlar);
                                                echo '</div>';
                                            } else {
                                                echo '<div class="no-software-content">';
                                                echo '<p>Bu ürün için yazılım bilgisi bulunmamaktadır.</p>';
                                                echo '</div>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- SSS (Sıkça Sorulan Sorular) -->
                                <div id="sss" class="tab-pane">
                                    <div class="tab-content-wrapper">
                                        
                                        <div class="faq-content">
                                            <?php
                                            $faqs = get_post_meta(get_the_ID(), '_product_faqs', true);
                                            
                                            if ($faqs && is_array($faqs) && !empty($faqs)) {
                                                echo '<div class="faq-accordion">';
                                                $index = 0;
                                                foreach ($faqs as $faq) {
                                                    if (empty($faq['question']) && empty($faq['answer'])) continue;
                                                    $index++;
                                                    
                                                    echo '<div class="faq-item">';
                                                    echo '<div class="faq-question" data-toggle="faq-' . $index . '">';
                                                    echo '<i class="fas fa-plus faq-icon"></i>';
                                                    echo '<h4>' . esc_html($faq['question']) . '</h4>';
                                                    echo '</div>';
                                                    echo '<div class="faq-answer" id="faq-' . $index . '">';
                                                    echo '<p>' . wp_kses_post(wpautop($faq['answer'])) . '</p>';
                                                    echo '</div>';
                                                    echo '</div>';
                                                }
                                                echo '</div>';
                                            } else {
                                                echo '<div class="no-faq-content">';
                                                echo '<p>Bu ürün için henüz sıkça sorulan soru eklenmemiştir.</p>';
                                                echo '</div>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Yorum ve Değerlendirme -->
                                <div id="yorum-degerlendirme" class="tab-pane">
                                    <div class="tab-content-wrapper">
                                        
                                        
                                        <!-- Değerlendirme Bölümü -->
                                        <div class="custom-rating-section">
                                            <h4><i class="fas fa-star"></i> Ürün Değerlendirmesi</h4>
                                            <div class="rating-display">
                                                <?php
                                                $average_rating = get_post_meta(get_the_ID(), '_average_rating', true);
                                                $rating_count = get_post_meta(get_the_ID(), '_rating_count', true);
                                                
                                                if (!$average_rating) $average_rating = 0;
                                                if (!$rating_count) $rating_count = 0;
                                                
                                                echo '<div class="stars-display">';
                                                for ($i = 1; $i <= 5; $i++) {
                                                    $class = $i <= $average_rating ? 'fas fa-star filled' : 'far fa-star';
                                                    echo '<i class="' . $class . '"></i>';
                                                }
                                                echo '</div>';
                                                echo '<span class="rating-text">(' . $rating_count . ' değerlendirme)</span>';
                                                ?>
                                            </div>
                                            
                                            <!-- Yıldız verme formu -->
                                            <div class="rating-form">
                                                <h5>Bu ürünü değerlendirin:</h5>
                                                <div class="star-rating-input">
                                                    <?php for ($i = 1; $i <= 5; $i++) : ?>
                                                        <i class="far fa-star rating-star" data-rating="<?php echo $i; ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                                <div class="g-recaptcha" data-sitekey="6LdejOIrAAAAAFLO8D77R0aZmEq9Yi1dFR2HRNJl" data-callback="enableRatingSubmit"></div>
                                                <button type="button" id="submit-rating" class="btn btn-primary" disabled>Değerlendirmeyi Gönder</button>
                                            </div>
                                        </div>
                                        
                                        <!-- Yorum Bölümü -->
                                        <div class="comments-section">
                                            <h4><i class="fas fa-comment"></i> Yorumlar</h4>
                                            
                                            <!-- Yorum Yazma Formu -->
                                            <div class="comment-form-section">
                                                <h5>Yorum Yapın:</h5>
                                                <form id="product-comment-form" class="product-comment-form">
                                                    <div class="form-group">
                                                        <label for="comment-name">Adınız:</label>
                                                        <input type="text" id="comment-name" name="comment_name" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="comment-email">E-posta:</label>
                                                        <input type="email" id="comment-email" name="comment_email" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="comment-text">Yorumunuz:</label>
                                                        <textarea id="comment-text" name="comment_text" rows="4" required></textarea>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="g-recaptcha" data-sitekey="6LdejOIrAAAAAFLO8D77R0aZmEq9Yi1dFR2HRNJl" data-callback="enableCommentSubmit"></div>
                                                    </div>
                                                    <button type="submit" id="submit-comment" class="btn btn-primary" disabled>Yorum Gönder</button>
                                                </form>
                                            </div>
                                            
                                            <!-- Mevcut Yorumlar -->
                                            <div class="existing-comments">
                                                <h5>Mevcut Yorumlar:</h5>
                                                <div id="comments-list">
                                                    <?php
                                                    // Onaylanmış yorumları getir
                                                    $comments = get_product_comments(get_the_ID());
                                                    if (!empty($comments)) {
                                                        foreach ($comments as $comment) {
                                                            echo '<div class="comment-item">';
                                                            echo '<div class="comment-header">';
                                                            echo '<strong class="comment-author">' . esc_html($comment->comment_name) . '</strong>';
                                                            echo '<span class="comment-date">' . date('d.m.Y H:i', strtotime($comment->comment_date)) . '</span>';
                                                            echo '</div>';
                                                            echo '<div class="comment-content">' . esc_html($comment->comment_text) . '</div>';
                                                            echo '</div>';
                                                        }
                                                    } else {
                                                        echo '<p class="no-comments">Henüz yorum yapılmamış. İlk yorumu siz yapın!</p>';
                                                    }
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- İlgili Ürünler Sidebar -->
                    <div class="related-products-sidebar">
                        <div class="sidebar-header">
                            <h3><i class="fas fa-boxes"></i> İlgili Ürünler</h3>
                        </div>
                        <div class="sidebar-content">
                            <?php ilgili_urunler_tab_content(); ?>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php endwhile; ?>
    </div>
</div>

<style>
	.cf7-modal { 
  position: fixed; inset: 0; display: none; z-index: 999999;
}

.cf7-modal.is-open { 
  display: block; 
}

.cf7-modal__backdrop {
  position: absolute; inset: 0;
  background: rgba(0,0,0,.65);
}

.cf7-modal__panel{
  position: relative;
  max-width: 520px;
  margin: 10vh auto 0;
  background: #fff;
  border-radius: 16px;
  padding: 22px 22px 18px;
  box-shadow: 0 20px 60px rgba(0,0,0,.35);
}

.cf7-modal__title{
  margin: 0 0 8px;
  font-size: 20px;
  font-weight: 700;
}

.cf7-modal__text{
  margin: 0 0 16px;
  line-height: 1.5;
  opacity: .9;
}

.cf7-modal__actions{
  display: flex; justify-content: flex-end; gap: 10px;
}

.cf7-modal__btn{
  border: 0;
  padding: 10px 14px;
  border-radius: 10px;
  cursor: pointer;
}

.cf7-modal__close{
  position: absolute; right: 10px; top: 10px;
  width: 36px; height: 36px;
  border: 0; background: transparent;
  font-size: 26px; line-height: 1;
  cursor: pointer;
}

/* Single Product Stilleri */
.single-product-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    min-height: 100vh;
    padding: 40px 0;
}

/* Product Gallery Styles */
.product-gallery-container {
    position: relative;
    display: flex;
    gap: 20px;
    align-items: flex-start;
}

.main-product-image {
    flex: 1;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(36, 19, 95, 0.1);
}

.main-product-image img {
    width: 100%;
    height: 400px;
    object-fit: contain;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.main-product-image img:hover {
    transform: scale(1.05);
}

.product-thumbnails {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100px;
    flex-shrink: 0;
}

.thumbnail-item {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    overflow: hidden;
    cursor: pointer;
    border: 3px solid transparent;
    transition: all 0.3s ease;
}

.thumbnail-item.active,
.thumbnail-item:hover {
    border-color: #79be20;
    transform: scale(1.05);
}

.thumbnail-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-product-image {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 400px;
    background: #f8f9fa;
    border-radius: 15px;
    color: #666;
    font-size: 1.1rem;
}

/* Lightbox Styles */
.lightbox-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
    text-align: center;
}

.lightbox-image {
    max-width: 100%;
    max-height: 100%;
    border-radius: 10px;
    width: 50%;
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    color: white;
    font-size: 30px;
    cursor: pointer;
    background: none;
    border: none;
    padding: 5px;
}

.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    font-size: 24px;
    padding: 10px 15px;
    cursor: pointer;
    border-radius: 5px;
    transition: background 0.3s ease;
}

.lightbox-nav:hover {
    background: rgba(255, 255, 255, 0.4);
}

.lightbox-prev {
    left: -60px;
}

.lightbox-next {
    right: -60px;
}

.product-wrapper {
    background: #ffffff;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 15px 40px rgba(36, 19, 95, 0.1);
    border: 1px solid rgba(36, 19, 95, 0.05);
    margin-bottom: 40px;
}

/* Ürün Kodu Display */
.product-code-display {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #79be20 0%, #6ba01b 100%);
    color: #ffffff;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 20px;
    box-shadow: 0 4px 12px rgba(121, 190, 32, 0.2);
    transition: all 0.3s ease;
}

.product-code-display:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(121, 190, 32, 0.3);
}

.product-code-display i {
    font-size: 1.2rem;
}

.product-code-display .code-label {
    font-weight: 500;
}

.product-code-display .code-value {
    font-family: 'Courier New', monospace;
    font-weight: 700;
    letter-spacing: 1px;
}

/* Ürün Kısa Açıklaması */
.product-short-description {
    margin-bottom: 25px;
}

.product-short-description p {
    color: #555;
    font-size: 0.9rem;
    line-height: 1.6;
    margin: 0;
    font-weight: 400;
}

/* Rating Summary (Product Info Section) */
.rating-summary {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
    border: 1px solid rgba(36, 19, 95, 0.1);
    display: flex;
    align-items: center;
    gap: 15px;
}

/* Özel Rating Sistemi (Tab İçinde) */
.custom-rating-section {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 15px;
    margin-bottom: 30px;
    border: 1px solid rgba(36, 19, 95, 0.1);
}

.custom-rating-section h4 {
    color: #24135f;
    margin-bottom: 20px;
    font-size: 1.3rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.custom-rating-section h5 {
    color: #24135f;
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.rating-display {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.stars-display {
    display: flex;
    gap: 5px;
}

.stars-display i {
    font-size: 1.5rem;
    color: #ddd;
    transition: color 0.3s ease;
}

.stars-display i.filled {
    color: #79be20;
}

.rating-text {
    color: #666;
    font-size: 0.9rem;
}

.rating-form h4 {
    color: #24135f;
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.star-rating-input {
    display: flex;
    gap: 5px;
    margin-bottom: 20px;
}

.rating-star {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
    transition: all 0.3s ease;
}

.rating-star:hover,
.rating-star.active {
    color: #79be20;
    transform: scale(1.1);
}

#submit-rating {
    background: #79be20;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

#submit-rating:hover {
    background: #24135f;
    transform: translateY(-2px);
}

/* Tab Sistemi */
.product-tabs-section {
    background: #ffffff;
    border-radius: 20px;
    padding: 10px;
    box-shadow: 0 15px 40px rgba(36, 19, 95, 0.1);
    border: 1px solid rgba(36, 19, 95, 0.05);
	margin-top:20px;
}

/* Sidebar Layout */
.product-tabs-with-sidebar {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 20px;
    margin-bottom: 40px;
}

.related-products-sidebar {
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(36, 19, 95, 0.1);
    border: 1px solid rgba(36, 19, 95, 0.05);
    height: fit-content;
    position: sticky;
    top: 20px;
	margin-top:20px;
}

.sidebar-header {
    background-color: #24135f;
    color: #ffffff;
    padding: 20px;
    border-radius: 20px 20px 0 0;
    text-align: center;
}

.sidebar-header h3 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.sidebar-header h3 i {
    font-size: 1.2rem;
}

.sidebar-content {
    padding: 25px;
}

/* Sidebar Related Products */
.sidebar-content .related-products-grid {
    display: flex;
    flex-direction: column;
    gap: 20px;
    margin-top: 0;
}

.sidebar-content .related-product-item {
    background: #f8f9fa;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid rgba(36, 19, 95, 0.1);
    margin-bottom: 0;
}

.sidebar-content .related-product-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(36, 19, 95, 0.12);
}

.sidebar-content .product-image {
    height: 120px;
    background: #ffffff;
}

.sidebar-content .product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.sidebar-content .product-info {
    padding: 15px;
    text-align: center;
}

.sidebar-content .product-name {
    color: #24135f;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 8px;
    line-height: 1.3;
}

.sidebar-content .product-price {
    color: #79be20;
    font-size: 1rem;
    font-weight: 700;
}

.custom-tabs {
    width: 100%;
}

.tab-nav {
    display: flex;
    list-style: none;
    padding: 0;
    margin: 0 0 30px 0;
    border-bottom: 2px solid #f8f9fa;
    overflow-x: auto;
}

.tab-item {
    margin-right: 5px;
}

.tab-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 15px 25px;
    background: #f8f9fa;
    color: #24135f;
    text-decoration: none;
    border-radius: 10px 10px 0 0;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid transparent;
    white-space: nowrap;
}

.tab-item.active .tab-link,
.tab-link:hover {
    background: #24135f;
    color: #ffffff;
    border-color: #24135f;
}

.tab-item.active .tab-link i,
.tab-link:hover i {
    color: #79be20;
}

.tab-content {
    min-height: 400px;
}

.tab-pane {
    display: none;
    animation: fadeIn 0.5s ease-in-out;
}

.tab-pane.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.tab-content-wrapper {
    padding: 20px 0;
}

.tab-content-wrapper h3 {
    color: #24135f;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.tab-content-wrapper h3 i {
    color: #79be20;
    font-size: 1.5rem;
}

/* Yazılım Kartları */
.software-cards-container {
    width: 100%;
}

.software-cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.software-card {
    background: #ffffff;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(36, 19, 95, 0.1);
    transition: all 0.3s ease;
    border: 1px solid rgba(36, 19, 95, 0.05);
}

.software-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(36, 19, 95, 0.15);
}

.software-card-image {
    width: 100%;
    height: 180px;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
}

.software-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.software-card:hover .software-card-image img {
    transform: scale(1.05);
}

.software-card-content {
    padding: 20px;
    text-align: center;
}

.software-card-title {
    color: #24135f;
    font-size: 1.3rem;
    font-weight: 600;
    margin-bottom: 15px;
    line-height: 1.3;
}

.software-card-description {
    color: #666;
    font-size: 0.95rem;
    line-height: 1.5;
    margin-bottom: 20px;
    text-align: left;
}

.software-card-button {
    display: inline-block;
    background: #79be20;
    color: #ffffff;
    padding: 12px 25px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    border: 2px solid #79be20;
}

.software-card-button:hover {
    background: #24135f;
    border-color: #24135f;
    transform: translateY(-2px);
}
.software-card-button:hover a {
    color: #fff;
}

/* Yazılım Sürümleri */
.software-versions {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
}

.software-versions h5 {
    color: #24135f;
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 10px;
    text-align: center;
}

.versions-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.version-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 12px;
    background: #f8f9fa;
    border-radius: 6px;
    border: 1px solid #e9ecef;
}

.version-number {
    color: #24135f;
    font-weight: 600;
    font-size: 0.9rem;
}

.version-link {
    background: #79be20;
    color: #ffffff;
    padding: 4px 12px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 0.8rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.version-link:hover {
    background: #24135f;
    transform: translateY(-1px);
}

/* Eski yazılım içeriği için */
.software-legacy-content {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.legacy-notice {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.legacy-notice p {
    margin: 0;
    color: #856404;
    font-size: 0.9rem;
}

.no-software-content {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.no-software-content p {
    font-size: 1.1rem;
    margin: 0;
}

/* FAQ Styles */
.faq-content {
    margin-top: 20px;
}

.faq-accordion {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.faq-item {
    background: #ffffff;
    border: 2px solid #e9ecef;
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.faq-item:hover {
    border-color: #79be20;
    box-shadow: 0 4px 12px rgba(121, 190, 32, 0.1);
}

.faq-question {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px 25px;
    cursor: pointer;
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    transition: all 0.3s ease;
    user-select: none;
}

.faq-question:hover {
    background: linear-gradient(135deg, #79be20 0%, #6ba01b 100%);
    color: #ffffff;
}

.faq-question:hover .faq-icon {
    color: #ffffff;
}

.faq-question h4 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: #24135f;
    flex: 1;
    transition: color 0.3s ease;
}

.faq-question:hover h4 {
    color: #ffffff;
}

.faq-icon {
    color: #79be20;
    font-size: 1.2rem;
    transition: all 0.3s ease;
    min-width: 20px;
}

.faq-item.active .faq-icon {
    transform: rotate(45deg);
    color: #79be20;
}

.faq-item.active .faq-question {
    background: linear-gradient(135deg, #79be20 0%, #6ba01b 100%);
    color: #ffffff;
}

.faq-item.active .faq-question h4 {
    color: #ffffff;
}

.faq-item.active .faq-icon {
    color: #ffffff;
}

.faq-answer {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.4s ease, padding 0.4s ease;
    background: #ffffff;
}

.faq-answer.active {
    max-height: 1000px;
    padding: 20px 25px;
    border-top: 2px solid #e9ecef;
}

.faq-answer p {
    margin: 0;
    color: #555;
    line-height: 1.8;
    font-size: 1rem;
}

.no-faq-content {
    text-align: center;
    padding: 40px 20px;
    color: #666;
    background: #f8f9fa;
    border-radius: 12px;
    border: 2px dashed #ddd;
}

.no-faq-content p {
    font-size: 1.1rem;
    margin: 0;
}

/* Yorum Bölümü Stilleri */
.comments-section {
    background: #ffffff;
    padding: 25px;
    border-radius: 15px;
    border: 1px solid rgba(36, 19, 95, 0.1);
    margin-top: 30px;
}

.comments-section h4,
.comments-section h5 {
    color: #24135f;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.comments-section h4 {
    font-size: 1.3rem;
    border-bottom: 2px solid #f8f9fa;
    padding-bottom: 15px;
}

.comments-section h5 {
    font-size: 1.1rem;
}

/* Yorum Formu */
.comment-form-section {
    background: #f8f9fa;
    padding: 25px;
    border-radius: 10px;
    margin-bottom: 30px;
}

.product-comment-form .form-group {
    margin-bottom: 20px;
}

.product-comment-form label {
    display: block;
    margin-bottom: 8px;
    color: #24135f;
    font-weight: 600;
    font-size: 0.95rem;
}

.product-comment-form input,
.product-comment-form textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: inherit;
}

.product-comment-form input:focus,
.product-comment-form textarea:focus {
    outline: none;
    border-color: #79be20;
    box-shadow: 0 0 0 3px rgba(121, 190, 32, 0.1);
}

.product-comment-form textarea {
    resize: vertical;
    min-height: 100px;
}

#submit-comment {
    background: #79be20;
    border: none;
    padding: 12px 25px;
    border-radius: 8px;
    color: #ffffff;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 1rem;
}

#submit-comment:hover:not(:disabled) {
    background: #24135f;
    transform: translateY(-2px);
}

#submit-comment:disabled {
    background: #ccc;
    cursor: not-allowed;
    transform: none;
}

/* Mevcut Yorumlar */
.existing-comments {
    margin-top: 30px;
}

.comment-item {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 15px;
    border-left: 4px solid #79be20;
    transition: all 0.3s ease;
}

.comment-item:hover {
    box-shadow: 0 5px 15px rgba(36, 19, 95, 0.1);
    transform: translateY(-2px);
}

.comment-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e9ecef;
}

.comment-author {
    color: #24135f;
    font-size: 1rem;
    font-weight: 600;
}

.comment-date {
    color: #666;
    font-size: 0.9rem;
}

.comment-content {
    color: #555;
    line-height: 1.6;
    font-size: 0.95rem;
}

.no-comments {
    text-align: center;
    color: #666;
    font-style: italic;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 2px dashed #ddd;
}

/* Form Stilleri */
.temporary-quote-form {
    max-width: 600px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #24135f;
    font-weight: 600;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #79be20;
    box-shadow: 0 0 0 3px rgba(121, 190, 32, 0.1);
}

/* İlgili Ürünler Grid */
.related-products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.related-product-item {
    background: #f8f9fa;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid rgba(36, 19, 95, 0.1);
}

.related-product-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(36, 19, 95, 0.15);
}

.product-link {
    display: block;
    text-decoration: none;
    color: inherit;
}

.product-image {
    position: relative;
    overflow: hidden;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #ffffff;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.related-product-item:hover .product-image img {
    transform: scale(1.05);
}

.no-image {
    color: #999;
    font-size: 0.9rem;
    text-align: center;
    padding: 20px;
}

.product-info {
    padding: 20px;
    text-align: center;
}

.product-name {
    color: #24135f;
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.3;
}

.product-price {
    color: #79be20;
    font-size: 1.2rem;
    font-weight: 700;
}

/* Responsive */
@media (max-width: 768px) {
    .product-wrapper {
        padding: 20px;
    }
    
    .product-title {
        font-size: 2rem;
    }
    
    .product-short-description p {
        font-size: 1rem;
    }
    
    /* Mobile Gallery Styles */
    .product-gallery-container {
        flex-direction: column;
        gap: 15px;
    }
    
    .main-product-image {
        order: 1;
    }
    
    .main-product-image img {
        height: 300px;
    }
    
    .product-thumbnails {
        order: 2;
        flex-direction: row;
        justify-content: center;
        gap: 8px;
        width: 100%;
        flex-wrap: wrap;
    }
    
    .thumbnail-item {
        width: 60px;
        height: 60px;
    }
    
    /* Mobile Lightbox Styles */
    .lightbox-nav {
        font-size: 20px;
        padding: 8px 12px;
    }
    
    .lightbox-prev {
        left: 10px;
    }
    
    .lightbox-next {
        right: 10px;
    }
    
    .lightbox-close {
        top: 10px;
        right: 10px;
        font-size: 25px;
    }
    
    .lightbox-content {
        max-width: 95%;
        max-height: 85%;
    }
    
    /* Mobile Rating Styles */
    .rating-star {
        font-size: 1.5rem;
    }
    
    .stars-display i {
        font-size: 1.2rem;
    }
    
    .g-recaptcha {
        transform: scale(0.85);
        transform-origin: 0 0;
        margin-bottom: 10px;
    }
    
    .tab-nav {
        flex-direction: column;
    }
    
    .tab-item {
        margin-right: 0;
        margin-bottom: 5px;
    }
    
    .tab-link {
        border-radius: 10px;
        justify-content: center;
    }
    
    .related-products-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .custom-rating-section {
        padding: 20px;
    }
    
    .rating-summary {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
        padding: 15px;
    }
    
    /* Mobile Yorum Stilleri */
    .comments-section {
        padding: 20px;
    }
    
    .comment-form-section {
        padding: 20px;
    }
    
    .comment-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
    
    .comment-item {
        padding: 15px;
    }
    
    .rating-display {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    /* Mobile Sidebar Layout */
    .product-tabs-with-sidebar {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .related-products-sidebar {
        position: static;
        order: -1; /* Move sidebar to top on mobile */
    }
    
    .sidebar-content .related-products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .sidebar-content .related-product-item {
        margin-bottom: 0;
    }
    
    .sidebar-content .product-image {
        height: 100px;
    }
    
    .sidebar-content .product-name {
        font-size: 0.9rem;
    }
    
    .sidebar-content .product-price {
        font-size: 0.95rem;
    }
    
    /* Mobile Software Cards */
    .software-cards-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .software-card-image {
        height: 150px;
    }
    
    .software-card-title {
        font-size: 1.2rem;
    }
    
    .software-card-description {
        font-size: 0.9rem;
    }
    
    /* Mobile Software Versions */
    .software-versions {
        margin-top: 15px;
        padding-top: 12px;
    }
    
    .software-versions h5 {
        font-size: 0.95rem;
    }
    
    .version-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .version-number {
        font-size: 0.85rem;
    }
    
    .version-link {
        font-size: 0.75rem;
        padding: 3px 10px;
    }
    
    /* Mobile Software Cards */
    .software-cards-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .software-card-image {
        height: 150px;
    }
    
    .software-card-title {
        font-size: 1.2rem;
    }
    
    .software-card-description {
        font-size: 0.9rem;
    }
    
    /* Mobile Software Versions */
    .software-versions {
        margin-top: 15px;
        padding-top: 12px;
    }
    
    .software-versions h5 {
        font-size: 0.95rem;
    }
    
    .version-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .version-number {
        font-size: 0.85rem;
    }
    
    .version-link {
        font-size: 0.75rem;
        padding: 3px 10px;
    }
}

@media (max-width: 480px) {
    .single-product-container {
        padding: 20px 0;
    }
    
    .product-wrapper,
    .product-tabs-section {
        padding: 15px;
        margin: 0 10px;
    }
    
    .product-short-description p {
        font-size: 0.95rem;
        line-height: 1.5;
    }
    
    /* Extra small mobile gallery */
    .main-product-image img {
        height: 250px;
    }
    
    .product-thumbnails {
        gap: 5px;
        justify-content: center;
    }
    
    .thumbnail-item {
        width: 50px;
        height: 50px;
    }
    
    /* Extra small mobile lightbox */
    .lightbox-nav {
        font-size: 18px;
        padding: 6px 10px;
    }
    
    .lightbox-prev {
        left: 5px;
    }
    
    .lightbox-next {
        right: 5px;
    }
    
    /* Extra small mobile rating */
    .rating-star {
        font-size: 1.3rem;
    }
    
    .stars-display i {
        font-size: 1rem;
    }
    
    .g-recaptcha {
        transform: scale(0.75);
    }
    
    .product-comment-form .g-recaptcha {
        transform: scale(0.75);
        transform-origin: 0 0;
    }
    
    #submit-rating {
        width: 100%;
        padding: 15px;
        font-size: 1rem;
    }
    
    .related-products-grid {
        grid-template-columns: 1fr 1fr;
    }
    
    /* Extra Small Mobile Sidebar */
    .product-tabs-with-sidebar {
        gap: 25px;
    }
    
    .sidebar-content {
        padding: 20px;
    }
    
    .sidebar-content .related-products-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    
    .sidebar-content .product-image {
        height: 80px;
    }
    
    .sidebar-content .product-info {
        padding: 12px;
    }
    
    .sidebar-content .product-name {
        font-size: 0.85rem;
    }
    
    .sidebar-content .product-price {
        font-size: 0.9rem;
    }
    
    /* Extra Small Mobile Software Cards */
    .software-cards-grid {
        gap: 15px;
    }
    
    .software-card-image {
        height: 120px;
    }
    
    .software-card-title {
        font-size: 1.1rem;
    }
    
    .software-card-description {
        font-size: 0.85rem;
    }
    
    .software-card-button {
        padding: 10px 20px;
        font-size: 0.85rem;
    }
    
    /* Extra Small Mobile Software Versions */
    .software-versions {
        margin-top: 12px;
        padding-top: 10px;
    }
    
    .software-versions h5 {
        font-size: 0.9rem;
        margin-bottom: 8px;
    }
    
    .versions-list {
        gap: 6px;
    }
    
    .version-item {
        padding: 6px 10px;
    }
    
    .version-number {
        font-size: 0.8rem;
    }
    
    .version-link {
        font-size: 0.7rem;
        padding: 2px 8px;
    }
}
</style>

<!-- Lightbox HTML -->
<div class="lightbox-overlay" id="lightbox">
    <div class="lightbox-content">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <button class="lightbox-nav lightbox-prev" onclick="prevImage()">&#8249;</button>
        <img class="lightbox-image" id="lightbox-img" src="" alt="">
        <button class="lightbox-nav lightbox-next" onclick="nextImage()">&#8250;</button>
    </div>
</div>

<!-- reCAPTCHA Script -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>


	<script>
(function () {
  const modal = document.getElementById('cf7-success-modal');
  if (!modal) return;

  const openModal = () => {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.documentElement.style.overflow = 'hidden';
  };

  const closeModal = () => {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    document.documentElement.style.overflow = '';
  };

  // Kapatma butonları / backdrop
  modal.addEventListener('click', function (e) {
    if (e.target && e.target.matches('[data-cf7-close]')) closeModal();
  });

  // ESC ile kapat
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
  });

  // ✅ CF7 başarıyla gönderildi event'i
  document.addEventListener('wpcf7mailsent', function (event) {
    // Eğer sayfada birden fazla CF7 formu varsa, sadece belirli formu hedeflemek için:
    // if (event.detail.contactFormId !== 123) return;

    openModal();

    // İstersen 3 sn sonra otomatik kapat:
    // setTimeout(closeModal, 3000);
  }, false);

})();


// Global variables for lightbox
let currentImageIndex = 0;
let galleryImages = [];

// reCAPTCHA callback functions
function enableRatingSubmit() {
    document.getElementById('submit-rating').disabled = false;
}

function enableCommentSubmit() {
    document.getElementById('submit-comment').disabled = false;
}

// Lightbox functions
function openLightbox(imageSrc, imageIndex) {
    document.getElementById('lightbox').style.display = 'flex';
    document.getElementById('lightbox-img').src = imageSrc;
    currentImageIndex = imageIndex;
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function nextImage() {
    currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
    document.getElementById('lightbox-img').src = galleryImages[currentImageIndex];
}

function prevImage() {
    currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
    document.getElementById('lightbox-img').src = galleryImages[currentImageIndex];
}

jQuery(document).ready(function($) {
    // Initialize gallery images array
    $('.thumbnail-item').each(function(index) {
        galleryImages.push($(this).data('full'));
    });
    
    // Main image lightbox trigger
    $('.main-product-image img').on('click', function() {
        openLightbox($(this).attr('src'), 0);
    });
    
    // Thumbnail clicks
    $('.thumbnail-item').on('click', function() {
        var fullImageSrc = $(this).data('full');
        var index = $(this).index();
        
        // Update main image
        $('.main-product-image img').attr('src', fullImageSrc);
        
        // Update active thumbnail
        $('.thumbnail-item').removeClass('active');
        $(this).addClass('active');
    });
    
    // Close lightbox on overlay click
    $('#lightbox').on('click', function(e) {
        if (e.target === this) {
            closeLightbox();
        }
    });
    
    // Keyboard navigation
    $(document).on('keydown', function(e) {
        if ($('#lightbox').is(':visible')) {
            if (e.key === 'Escape') {
                closeLightbox();
            } else if (e.key === 'ArrowLeft') {
                prevImage();
            } else if (e.key === 'ArrowRight') {
                nextImage();
            }
        }
    });
    
    // Tab sistemi
    $('.tab-link').on('click', function(e) {
        e.preventDefault();
        
        var target = $(this).attr('href');
        
        // Aktif tab'ı değiştir
        $('.tab-item').removeClass('active');
        $(this).parent().addClass('active');
        
        // İçeriği değiştir
        $('.tab-pane').removeClass('active');
        $(target).addClass('active');
    });
    
    // FAQ Accordion
    $('.faq-question').on('click', function() {
        var $faqItem = $(this).parent('.faq-item');
        var $faqAnswer = $(this).next('.faq-answer');
        
        // Toggle active class
        $faqItem.toggleClass('active');
        $faqAnswer.toggleClass('active');
        
        // Close other FAQ items
        $('.faq-item').not($faqItem).removeClass('active');
        $('.faq-answer').not($faqAnswer).removeClass('active');
    });
    
    // Yıldız rating sistemi
    $('.rating-star').on('click', function() {
        var rating = $(this).data('rating');
        
        $('.rating-star').removeClass('active');
        for (var i = 1; i <= rating; i++) {
            $('.rating-star[data-rating="' + i + '"]').addClass('active');
        }
        
        // Rating değerini sakla
        $('#submit-rating').data('rating', rating);
    });
    
    $('.rating-star').on('mouseenter', function() {
        var rating = $(this).data('rating');
        
        $('.rating-star').removeClass('hover');
        for (var i = 1; i <= rating; i++) {
            $('.rating-star[data-rating="' + i + '"]').addClass('hover');
        }
    });
    
    $('.star-rating-input').on('mouseleave', function() {
        $('.rating-star').removeClass('hover');
    });
    
    // Rating gönderme (login gerektirmez)
    $('#submit-rating').on('click', function() {
        var rating = $(this).data('rating');
        var recaptchaResponse = grecaptcha.getResponse();
        
        if (!rating) {
            alert('Lütfen bir yıldız değerlendirmesi seçin.');
            return;
        }
        
        if (!recaptchaResponse) {
            alert('Lütfen reCAPTCHA doğrulamasını tamamlayın.');
            return;
        }
        
        // AJAX ile rating gönder
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'submit_product_rating_anonymous',
                product_id: <?php echo get_the_ID(); ?>,
                rating: rating,
                recaptcha: recaptchaResponse,
                nonce: '<?php echo wp_create_nonce("anonymous_rating_nonce"); ?>'
            },
            success: function(response) {
                if (response.success) {
                    alert('Değerlendirmeniz başarıyla kaydedildi!');
                    location.reload();
                } else {
                    alert('Hata: ' + response.data);
                }
            },
            error: function() {
                alert('Bir hata oluştu. Lütfen tekrar deneyin.');
            }
        });
    });
    
    // Teklif formu
    $('.quote-request-form').on('submit', function(e) {
        e.preventDefault();
        
        var formData = {
            action: 'submit_quote_request',
            product_id: <?php echo get_the_ID(); ?>,
            name: $('#quote-name').val(),
            email: $('#quote-email').val(),
            phone: $('#quote-phone').val(),
            message: $('#quote-message').val(),
            nonce: '<?php echo wp_create_nonce("quote_request_nonce"); ?>'
        };
        
        $.ajax({
            url: ajax_object.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    alert('Teklif talebiniz başarıyla gönderildi!');
                    $('.quote-request-form')[0].reset();
                } else {
                    alert('Hata: ' + response.data);
                }
            },
            error: function() {
                alert('Bir hata oluştu. Lütfen tekrar deneyin.');
            }
        });
    });
    
    // Yorum formu gönderme
    $('#product-comment-form').on('submit', function(e) {
        e.preventDefault();
        
        var name = $('#comment-name').val().trim();
        var email = $('#comment-email').val().trim();
        var comment = $('#comment-text').val().trim();
        var recaptchaResponse = grecaptcha.getResponse(1); // İkinci reCAPTCHA widget için
        
        if (!name || !email || !comment) {
            alert('Lütfen tüm alanları doldurun.');
            return;
        }
        
        if (!recaptchaResponse) {
            alert('Lütfen reCAPTCHA doğrulamasını tamamlayın.');
            return;
        }
        
        // AJAX ile yorum gönder
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'submit_product_comment',
                product_id: <?php echo get_the_ID(); ?>,
                comment_name: name,
                comment_email: email,
                comment_text: comment,
                recaptcha: recaptchaResponse,
                nonce: '<?php echo wp_create_nonce("product_comment_nonce"); ?>'
            },
            beforeSend: function() {
                $('#submit-comment').prop('disabled', true).text('Gönderiliyor...');
            },
            success: function(response) {
                if (response.success) {
                    alert('Yorumunuz başarıyla gönderildi! Onaylanmasını bekleyin.');
                    $('#product-comment-form')[0].reset();
                    $('#submit-comment').prop('disabled', true).text('Yorum Gönder');
                    grecaptcha.reset(1);
                } else {
                    alert('Hata: ' + response.data);
                    $('#submit-comment').prop('disabled', false).text('Yorum Gönder');
                }
            },
            error: function() {
                alert('Bir hata oluştu. Lütfen tekrar deneyin.');
                $('#submit-comment').prop('disabled', false).text('Yorum Gönder');
            }
        });
    });
});
</script>

<?php
get_footer( 'shop' );
