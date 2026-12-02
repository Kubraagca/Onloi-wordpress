<?php
/**
 * The template for displaying product content within loops
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}
?>
<li <?php wc_product_class( 'product-item', $product ); ?>>
	<div class="product-card">
		<?php
		/**
		 * Hook: woocommerce_before_shop_loop_item.
		 *
		 * @hooked woocommerce_template_loop_product_link_open - 10
		 */
		do_action( 'woocommerce_before_shop_loop_item' );
		?>
		
		<div class="product-image-wrapper">
			<a href="<?php echo esc_url( get_permalink() ); ?>" class="product-image-link">
				<?php
				/**
				 * Hook: woocommerce_before_shop_loop_item_title.
				 *
				 * @hooked woocommerce_show_product_loop_sale_flash - 10
				 * @hooked woocommerce_template_loop_product_thumbnail - 10
				 */
				do_action( 'woocommerce_before_shop_loop_item_title' );
				?>
			</a>
		</div>
		
		<div class="product-info">
			<!-- Ürün Başlığı (Permalink) -->
			<h2 class="product-title">
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="product-title-link">
					<?php echo get_the_title(); ?>
				</a>
			</h2>
			
			<!-- Ürün Kodu Gösterimi -->
			<div class="product-code-display">
				<?php
				$product_code = get_post_meta( $product->get_id(), '_product_code', true );
				
				if ( $product_code ) {
					echo '<div class="product-code-wrapper">';
					echo '<i class="fas fa-barcode"></i>';
					echo '<span class="product-code-text">' . esc_html( $product_code ) . '</span>';
					echo '</div>';
				} else {
					echo '<div class="product-code-wrapper no-code">';
					echo '<i class="fas fa-barcode"></i>';
					echo '<span class="product-code-text">Kod Yok</span>';
					echo '</div>';
				}
				?>
			</div>
			
			<?php
			/**
			 * Hook: woocommerce_after_shop_loop_item.
		 *
		 * @hooked woocommerce_template_loop_product_link_close - 5
		 * @hooked woocommerce_template_loop_add_to_cart - 10
		 */
		do_action( 'woocommerce_after_shop_loop_item' );
		?>
	</div>
</li>

<style>
/* Ürün Kartı Stilleri */
.product-item {
	margin-bottom: 0 !important;
}

.product-card {
	background: #ffffff;
	border-radius: 20px;
	overflow: hidden;
	box-shadow: 0 8px 25px rgba(36, 19, 95, 0.1);
	transition: all 0.4s ease;
	border: 1px solid rgba(36, 19, 95, 0.05);
	height: 100%;
	display: flex;
	flex-direction: column;
}

.product-card:hover {
	transform: translateY(-8px);
	box-shadow: 0 15px 35px rgba(36, 19, 95, 0.15);
	border-color: rgba(121, 190, 32, 0.3);
}

.product-image-wrapper {
	position: relative;
	overflow: hidden;
	background: #f8f9fa;
}

.product-image-link {
	display: block;
	width: 100%;
	height: 100%;
}

.product-image-wrapper img {
	width: 100%;
	height: 250px;
	object-fit: contain;
	transition: transform 0.4s ease;
}

.product-card:hover .product-image-wrapper img {
	transform: scale(1.05);
}

/* Ürün Bilgileri */
.product-info {
	padding: 25px;
	flex-grow: 1;
	display: flex;
	flex-direction: column;
	justify-content: space-between;
}

.product-title {
	color: #24135f;
	font-size: 1.3rem;
	font-weight: 700;
	margin-bottom: 15px;
	line-height: 1.3;
	min-height: 2.6rem;
}

.product-title-link {
	color: inherit;
	text-decoration: none;
	transition: color 0.3s ease;
}

.product-title-link:hover {
	color: #79be20;
}

/* Ürün Kodu Sistemi */
.product-code-display {
	margin-bottom: 15px;
}

.product-code-wrapper {
	display: flex;
	align-items: center;
	gap: 8px;
	padding: 8px 12px;
	background: linear-gradient(135deg, #79be20, #6ba01b);
	border-radius: 8px;
	color: #ffffff;
	font-weight: 600;
	font-size: 0.9rem;
	box-shadow: 0 2px 8px rgba(121, 190, 32, 0.3);
	transition: all 0.3s ease;
}

.product-code-wrapper.no-code {
	background: linear-gradient(135deg, #e9ecef, #dee2e6);
	color: #6c757d;
	box-shadow: 0 2px 8px rgba(108, 117, 125, 0.2);
}

.product-code-wrapper i {
	font-size: 1rem;
	opacity: 0.9;
}

.product-code-text {
	font-family: 'Courier New', monospace;
	letter-spacing: 0.5px;
}

.product-card:hover .product-code-wrapper {
	transform: translateY(-1px);
	box-shadow: 0 4px 12px rgba(121, 190, 32, 0.4);
}

.product-card:hover .product-code-wrapper.no-code {
	box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

/* Fiyat */
.product-price {
	font-size: 1.4rem;
	font-weight: 700;
	color: #79be20;
	margin-bottom: 20px;
}

.product-price .price {
	color: inherit;
	font-size: inherit;
	font-weight: inherit;
}

.product-price .price del {
	color: #999;
	font-size: 1rem;
	margin-right: 10px;
}

/* Ürün Butonları */
.product-actions {
	display: flex;
	gap: 10px;
	align-items: center;
	margin-top: auto;
	padding-top: 15px;
}

.add-to-cart-btn {
	background: #79be20;
	color: #ffffff;
	border: none;
	padding: 12px 20px;
	border-radius: 8px;
	font-weight: 600;
	cursor: pointer;
	transition: all 0.3s ease;
	display: flex;
	align-items: center;
	gap: 8px;
	flex: 1;
	justify-content: center;
	font-size: 0.9rem;
}

.add-to-cart-btn:hover {
	background: #24135f;
	transform: translateY(-2px);
	box-shadow: 0 5px 15px rgba(36, 19, 95, 0.3);
}

.wishlist-btn {
	background: transparent;
	color: #24135f;
	border: 2px solid #24135f;
	padding: 12px;
	border-radius: 8px;
	cursor: pointer;
	transition: all 0.3s ease;
	display: flex;
	align-items: center;
	justify-content: center;
	width: 48px;
	height: 48px;
}

.wishlist-btn:hover {
	background: #24135f;
	color: #ffffff;
	transform: translateY(-2px);
}

.wishlist-btn.active {
	background: #e74c3c;
	border-color: #e74c3c;
	color: #ffffff;
}

.wishlist-btn.active:hover {
	background: #c0392b;
	border-color: #c0392b;
}

/* Sale Badge */
.onsale {
	position: absolute;
	top: 15px;
	left: 15px;
	background: #e74c3c;
	color: #ffffff;
	padding: 8px 15px;
	border-radius: 20px;
	font-size: 0.8rem;
	font-weight: 700;
	z-index: 2;
}

/* Liste Görünümü */
.products.list-view .product-card {
	flex-direction: row;
	align-items: center;
}

.products.list-view .product-image-wrapper {
	width: 200px;
	flex-shrink: 0;
}

.products.list-view .product-image-wrapper img {
	height: 150px;
}

.products.list-view .product-info {
	padding: 20px 30px;
}

.products.list-view .product-info h2 {
	font-size: 1.5rem;
	min-height: auto;
}

/* Responsive */
@media (max-width: 768px) {
	.product-card {
		border-radius: 15px;
	}
	
	.product-info {
		padding: 20px;
	}
	
	.product-title {
		font-size: 1.2rem;
		min-height: auto;
	}
	
	.product-image-wrapper img {
		height: 200px;
	}
	
	.products.list-view .product-card {
		flex-direction: column;
	}
	
	.products.list-view .product-image-wrapper {
		width: 100%;
	}
	
	.products.list-view .product-image-wrapper img {
		height: 200px;
	}
	
	.add-to-cart-btn {
		padding: 10px 16px;
		font-size: 0.85rem;
	}
	
	.wishlist-btn {
		width: 44px;
		height: 44px;
	}
}

@media (max-width: 480px) {
	.product-info {
		padding: 15px;
	}
	
	.product-actions {
		gap: 8px;
	}
	
	.add-to-cart-btn {
		padding: 10px 14px;
		font-size: 0.8rem;
	}
	
	.add-to-cart-btn span {
		display: none;
	}
	
	.wishlist-btn {
		width: 40px;
		height: 40px;
	}
}
</style>
