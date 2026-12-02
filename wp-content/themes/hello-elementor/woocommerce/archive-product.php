<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' ); ?>

<div class="woocommerce-archive-container">
    <div class="container-fluid">
                <?php custom_breadcrumb(); ?>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 col-md-4">
                <div class="woocommerce-sidebar">
                    <div class="sidebar-widget">
                        <h3 class="widget-title">
                            <i class="fas fa-list"></i>
                            Ürün Kategorileri
                        </h3>
                        <div class="product-categories">
                            <?php
                            // Şu anki kategoriyi tespit et
                            $current_category_id = 0;
                            if (is_product_category()) {
                                $current_category = get_queried_object();
                                $current_category_id = $current_category->term_id;
                                
                                // Eğer alt kategorideyse, ana kategoriyi bul
                                if ($current_category->parent != 0) {
                                    $current_category_id = $current_category->parent;
                                }
                            }
                            
                            $product_categories = get_terms(array(
                                'taxonomy' => 'product_cat',
                                'hide_empty' => true,
                                'parent' => 0
                            ));
                            
                            if (!empty($product_categories)) {
                                echo '<ul class="category-list">';
                                foreach ($product_categories as $category) {
                                    $category_link = get_term_link($category);
                                    $product_count = $category->count;
                                    
                                    echo '<li class="category-item">';
                                    echo '<div class="category-header" data-category-id="' . $category->term_id . '">';
                                    echo '<a href="' . esc_url($category_link) . '" class="category-link">';
                                    echo '<span class="category-name">' . esc_html($category->name) . '</span>';
                                  	//echo '<span class="product-count">(' . $product_count . ')</span>';
                                    echo '</a>';
                                    
                                    // Alt kategorileri göster
                                    $child_categories = get_terms(array(
                                        'taxonomy' => 'product_cat',
                                        'hide_empty' => true,
                                        'parent' => $category->term_id
                                    ));
                                    
                                    if (!empty($child_categories)) {
                                        echo '<button class="toggle-subcategory" type="button">';
                                        echo '<i class="fas fa-chevron-down"></i>';
                                        echo '</button>';
                                    }
                                    echo '</div>';
                                    
                                    if (!empty($child_categories)) {
                                        // Şu anki kategoride miyiz kontrol et
                                        $is_current_category = ($category->term_id == $current_category_id);
                                        $subcategory_class = $is_current_category ? 'subcategory-list open' : 'subcategory-list closed';
                                        $subcategory_style = $is_current_category ? '' : ' style="display: none;"';
                                        echo '<ul class="' . $subcategory_class . '"' . $subcategory_style . '>';
                                        foreach ($child_categories as $child_category) {
                                            $child_link = get_term_link($child_category);
                                            echo '<li><a href="' . esc_url($child_link) . '">' . esc_html($child_category->name) . ' </a></li>';
                                        }
                                        echo '</ul>';
                                    }
                                    echo '</li>';
                                }
                                echo '</ul>';
                            }
                            ?>
                        </div>
                    </div>
                    
    
                </div>
            </div>
            
            <!-- Ana İçerik -->
            <div class="col-lg-9 col-md-8">
                <div class="woocommerce-main-content">
                    <?php if (apply_filters('woocommerce_show_page_title', true)) : ?>
                        <div class="page-header">
                            <h1 class="woocommerce-products-header__title page-title">
                                <?php woocommerce_page_title(); ?>
                            </h1>
                            <?php
                            /**
                             * Hook: woocommerce_archive_description.
                             *
                             * @hooked woocommerce_taxonomy_archive_description - 10
                             * @hooked woocommerce_product_archive_description - 10
                             */
                            do_action('woocommerce_archive_description');
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Sıralama ve Görünüm Seçenekleri -->
                    <div class="woocommerce-toolbar">
                        <div class="toolbar-left">
                            <?php woocommerce_result_count(); ?>
                        </div>
                        <div class="toolbar-right">
                            <form class="toolbar-search" method="get" action="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
                                <label class="screen-reader-text" for="product-code-search">Ürün kodu ile ara</label>
                                <input
                                    id="product-code-search"
                                    type="search"
                                    name="product_code"
                                    value="<?php echo isset($_GET['product_code']) ? esc_attr(wp_unslash($_GET['product_code'])) : ''; ?>"
                                    placeholder="Ürün kodu ile ara (örn: PRD-001)"
                                    autocomplete="off"
                                />
                                <button type="submit" aria-label="Ara">
                                    <i class="fas fa-search"></i>
                                </button>
                            </form>
                            <?php woocommerce_catalog_ordering(); ?>
                            <div class="view-switcher">
                                <button class="view-grid active" data-view="grid">
                                    <i class="fas fa-th"></i>
                                </button>
                                <button class="view-list" data-view="list">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (woocommerce_product_loop()) : ?>
                        
                        <?php
                        /**
                         * Hook: woocommerce_before_shop_loop.
                         *
                         * @hooked woocommerce_output_all_notices - 10
                         * @hooked woocommerce_result_count - 20
                         * @hooked woocommerce_catalog_ordering - 30
                         */
                        do_action('woocommerce_before_shop_loop');
                        ?>
                        
                        <div class="products-container" id="products-container">
                            <?php woocommerce_product_loop_start(); ?>
                            
                            <?php
                            if (wc_get_loop_prop('is_shortcode')) {
                                $columns = absint(wc_get_loop_prop('columns'));
                            } else {
                                $columns = wc_get_default_products_per_row();
                            }
                            ?>
                            
                            <?php while (have_posts()) : ?>
                                <?php
                                the_post();
                                
                                /**
                                 * Hook: woocommerce_shop_loop.
                                 */
                                do_action('woocommerce_shop_loop');
                                
                                wc_get_template_part('content', 'product');
                                ?>
                            <?php endwhile; ?>
                            
                            <?php woocommerce_product_loop_end(); ?>
                        </div>
                        
                        <?php
                        /**
                         * Hook: woocommerce_after_shop_loop.
                         *
                         * @hooked woocommerce_pagination - 10
                         */
                        do_action('woocommerce_after_shop_loop');
                        ?>
                        
                    <?php else : ?>
                        
                        <?php
                        /**
                         * Hook: woocommerce_no_products_found.
                         *
                         * @hooked wc_no_products_found - 10
                         */
                        do_action('woocommerce_no_products_found');
                        ?>
                        
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* WooCommerce Arşiv Sayfası Stilleri */
.woocommerce-archive-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    min-height: 100vh;
    padding: 40px 0;
}

/* Sidebar Stilleri */
.woocommerce-sidebar {
    background: #ffffff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(36, 19, 95, 0.1);
    border: 1px solid rgba(36, 19, 95, 0.05);
    position: sticky;
    top: 100px;
}

.sidebar-widget {
    margin-bottom: 40px;
}

.sidebar-widget:last-child {
    margin-bottom: 0;
}

.widget-title {
    color: #24135f;
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid #79be20;
    display: flex;
    align-items: center;
    gap: 10px;
}

.widget-title i {
    color: #79be20;
    font-size: 1.1rem;
}

/* Kategori Listesi */
.category-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.category-item {
    margin-bottom: 15px;
}

.category-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 15px;
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: #24135f;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.category-link:hover {
    background: #79be20;
    color: #ffffff;
    transform: translateX(5px);
    border-color: #79be20;
}

.category-name {
    font-weight: 600;
}

.product-count {
    background: #24135f;
    color: #ffffff;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

.category-link:hover .product-count {
    background: #ffffff;
    color: #79be20;
}

.subcategory-list {
    list-style: none;
    padding: 0;
    margin: 10px 0 0 20px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.subcategory-list.closed {
    display: none;
}

.subcategory-list.open {
    display: block;
}

.category-header {
    display: flex;
    align-items: center;
    position: relative;
}

.category-header .category-link {
    flex: 1;
}

.toggle-subcategory {
    background: none;
    border: none;
    color: #24135f;
    font-size: 0.9rem;
    padding: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-left: 10px;
}

.toggle-subcategory:hover {
    color: #79be20;
}

.toggle-subcategory i {
    transition: transform 0.3s ease;
}

.toggle-subcategory.active i {
    transform: rotate(180deg);
}

.subcategory-list li {
    margin-bottom: 8px;
}

.subcategory-list a {
    color: #666;
    text-decoration: none;
    font-size: 0.9rem;
    padding: 5px 10px;
    display: block;
    border-radius: 5px;
    transition: all 0.3s ease;
}

.subcategory-list a:hover {
    background: #79be20;
    color: #ffffff;
}

/* Ana İçerik */
.woocommerce-main-content {
    background: #ffffff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 10px 30px rgba(36, 19, 95, 0.1);
    border: 1px solid rgba(36, 19, 95, 0.05);
}

.page-header {
    text-align: center;
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 2px solid #f8f9fa;
}

.page-title {
    color: #24135f;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 15px;
}

/* Toolbar */
.woocommerce-toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid rgba(36, 19, 95, 0.1);
}

.toolbar-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.toolbar-search {
    display: flex;
    align-items: center;
    gap: 10px;
}

.toolbar-search input[type="search"] {
    width: min(360px, 45vw);
    padding: 10px 12px;
    border: 1px solid rgba(36, 19, 95, 0.2);
    border-radius: 10px;
    background: #ffffff;
    color: #24135f;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.toolbar-search input[type="search"]:focus {
    border-color: #79be20;
    box-shadow: 0 0 0 3px rgba(121, 190, 32, 0.15);
}

.toolbar-search button {
    padding: 10px 12px;
    border: 2px solid #24135f;
    background: transparent;
    color: #24135f;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    line-height: 1;
}

.toolbar-search button:hover {
    background: #24135f;
    color: #ffffff;
}

.view-switcher {
    display: flex;
    gap: 5px;
}

.view-switcher button {
    padding: 10px 12px;
    border: 2px solid #24135f;
    background: transparent;
    color: #24135f;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.view-switcher button.active,
.view-switcher button:hover {
    background: #24135f;
    color: #ffffff;
}

/* Ürün Grid */
.products-container {
    margin-bottom: 40px;
}

.products {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.products.list-view {
    grid-template-columns: 1fr;
}

.products.list-view .product {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    border: 1px solid #e9ecef;
    border-radius: 10px;
}

.products.list-view .product img {
    width: 150px;
    height: 150px;
    object-fit: cover;
}

/* Responsive */
@media (max-width: 768px) {
    .woocommerce-archive-container .row {
        flex-direction: column;
    }
    
    .woocommerce-sidebar {
        position: static;
        margin-bottom: 30px;
    }
    
    .woocommerce-toolbar {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }

    .toolbar-right {
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
    }

    .toolbar-search input[type="search"] {
        width: min(520px, 85vw);
    }
    
    .products {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .page-title {
        font-size: 2rem;
    }
}

@media (max-width: 480px) {
    .products {
        grid-template-columns: 1fr;
    }
    
    .woocommerce-sidebar,
    .woocommerce-main-content {
        padding: 20px;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Görünüm değiştirici
    $('.view-switcher button').on('click', function() {
        var view = $(this).data('view');
        
        $('.view-switcher button').removeClass('active');
        $(this).addClass('active');
        
        if (view === 'list') {
            $('.products').addClass('list-view');
        } else {
            $('.products').removeClass('list-view');
        }
    });
    
    // Subcategory toggle functionality
    $('.toggle-subcategory').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        var $button = $(this);
        var $subcategoryList = $button.closest('.category-item').find('.subcategory-list');
        
        // Toggle current subcategory
        if ($subcategoryList.hasClass('open')) {
            $subcategoryList.removeClass('open').addClass('closed').slideUp(300);
            $button.removeClass('active');
        } else {
            // Close all other subcategories
            $('.subcategory-list.open').removeClass('open').addClass('closed').slideUp(300);
            $('.toggle-subcategory.active').removeClass('active');
            
            // Open clicked subcategory
            $subcategoryList.removeClass('closed').addClass('open').slideDown(300);
            $button.addClass('active');
        }
    });
    
    // Initialize current category as open
    $('.subcategory-list.open').each(function() {
        $(this).closest('.category-item').find('.toggle-subcategory').addClass('active');
    });
});
</script>

<?php
get_footer( 'shop' );
