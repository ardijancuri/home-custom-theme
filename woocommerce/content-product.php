<?php
defined( 'ABSPATH' ) || exit;

global $product;

if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$product_id    = $product->get_id();
$permalink     = $product->get_permalink();
$category_line = oninova_home_get_product_category_line( $product );
$brand         = oninova_home_get_product_brand( $product );
$show_sale_badge = $product->is_on_sale();
$cart_classes  = array(
	'onh-product-card__icon-link',
	'onh-product-card__icon-link--cart',
	'product_type_' . $product->get_type(),
);
$cart_attrs    = array(
	'href'       => $product->add_to_cart_url(),
	'aria-label' => $product->add_to_cart_text(),
	'data-cart-toggle' => 'true',
	'data-product-id'  => (string) $product_id,
);

if ( $product->is_purchasable() && $product->is_in_stock() && $product->supports( 'ajax_add_to_cart' ) ) {
	$cart_classes[]            = 'add_to_cart_button';
	$cart_classes[]            = 'ajax_add_to_cart';
	$cart_attrs['data-product_id'] = (string) $product_id;
	$cart_attrs['data-quantity']   = '1';
	$cart_attrs['rel']             = 'nofollow';

	if ( $product->get_sku() ) {
		$cart_attrs['data-product_sku'] = $product->get_sku();
	}
}

$cart_attrs['class'] = implode( ' ', array_map( 'sanitize_html_class', $cart_classes ) );

$sale_badge_label = '';

if ( $show_sale_badge ) {
	if ( $product->is_type( 'variable' ) ) {
		$regular_price_value = (float) $product->get_variation_regular_price( 'min', true );
		$sale_price_value    = (float) $product->get_variation_sale_price( 'min', true );
	} else {
		$regular_price_value = (float) wc_get_price_to_display(
			$product,
			array(
				'price' => $product->get_regular_price(),
			)
		);
		$sale_price_value    = (float) wc_get_price_to_display(
			$product,
			array(
				'price' => $product->get_sale_price(),
			)
		);
	}

	if ( $regular_price_value > 0 && $sale_price_value > 0 && $sale_price_value < $regular_price_value ) {
		$discount_percent = (int) round( ( ( $regular_price_value - $sale_price_value ) / $regular_price_value ) * 100 );

		if ( $discount_percent > 0 ) {
			$sale_badge_label = '-' . $discount_percent . '%';
		}
	}
}
?>
<li <?php wc_product_class( 'product onh-product-card', $product ); ?> data-carousel-item>
	<div class="onh-product-card__inner">
		<div class="onh-product-card__media">
			<a href="<?php echo esc_url( $permalink ); ?>" class="onh-product-card__image">
				<?php echo $product->get_image( 'oninova-home-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>

			<div class="onh-product-card__badges">
				<?php if ( $show_sale_badge && $sale_badge_label ) : ?>
					<span class="onh-price-badge onh-price-badge--sale" aria-label="<?php esc_attr_e( 'Sale percentage', 'oninova-home' ); ?>">
						<span class="onh-price-badge__sale"><?php echo esc_html( $sale_badge_label ); ?></span>
					</span>
				<?php endif; ?>
			</div>
		</div>

		<div class="onh-product-card__body">
			<?php if ( $category_line ) : ?>
				<p class="onh-product-card__meta"><?php echo esc_html( $category_line ); ?></p>
			<?php endif; ?>
			<h2 class="woocommerce-loop-product__title onh-product-card__title">
				<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
			</h2>
			<div class="onh-product-card__price"><?php echo wp_kses_post( oninova_home_get_product_card_price_html( $product ) ); ?></div>
			<?php if ( $brand ) : ?>
				<div class="onh-product-card__details">
					<?php if ( $brand ) : ?>
						<span><?php echo esc_html( $brand ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<div class="onh-product-card__footer">
				<button class="onh-product-card__icon-link" type="button" data-wishlist-toggle data-product-id="<?php echo esc_attr( $product_id ); ?>" aria-label="<?php esc_attr_e( 'Save product', 'oninova-home' ); ?>">
					<span class="onh-icon onh-icon--default"><?php echo oninova_home_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="onh-icon onh-icon--active"><?php echo oninova_home_get_icon( 'heart-filled' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</button>
				<a <?php echo wc_implode_html_attributes( $cart_attrs ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
					<span class="onh-icon onh-icon--default"><?php echo oninova_home_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="onh-icon onh-icon--active"><?php echo oninova_home_get_icon( 'cart-filled' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			</div>
		</div>
	</div>
</li>
