<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product_categories = oninova_home_get_product_categories( 10 );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="onh-page">
	<header class="onh-header">
		<div class="onh-header-main">
			<div class="onh-container">
				<div class="onh-hero-band onh-header-ribbon">
					<button class="onh-icon-button onh-mobile-only onh-header-ribbon__toggle" type="button" data-mobile-nav-toggle aria-expanded="false" aria-controls="onh-mobile-panel">
						<span class="onh-icon"><?php echo oninova_home_get_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="screen-reader-text"><?php esc_html_e( 'Open menu', 'oninova-home' ); ?></span>
					</button>

					<div class="onh-header-ribbon__brand">
						<?php if ( has_custom_logo() ) : ?>
							<?php echo get_custom_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<a class="onh-hero-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
								<strong><?php echo esc_html( strtoupper( get_bloginfo( 'name' ) ) ); ?></strong>
								<span class="onh-hero-brand__dot"></span>
							</a>
						<?php endif; ?>
					</div>

					<nav class="onh-header-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'oninova-home' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'container'      => false,
								'menu_class'     => 'onh-header-menu',
								'fallback_cb'    => 'oninova_home_menu_fallback',
							)
						);
						?>
					</nav>

					<nav class="onh-header-ribbon__utility" aria-label="<?php esc_attr_e( 'Header tools', 'oninova-home' ); ?>">
						<a class="onh-header-ribbon__action" href="<?php echo esc_url( oninova_home_account_url() ); ?>">
							<span class="onh-icon"><?php echo oninova_home_get_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="onh-header-ribbon__label"><?php esc_html_e( 'Account', 'oninova-home' ); ?></span>
						</a>
						<a class="onh-header-ribbon__action" href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" data-drawer-open="wishlist" aria-controls="onh-wishlist-drawer">
							<span class="onh-icon"><?php echo oninova_home_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="onh-header-ribbon__label"><?php esc_html_e( 'Wishlist', 'oninova-home' ); ?></span>
							<span class="onh-tool__count" data-wishlist-count>0</span>
						</a>
						<a class="onh-header-ribbon__action" href="<?php echo esc_url( oninova_home_cart_url() ); ?>" data-drawer-open="cart" aria-controls="onh-cart-drawer">
							<span class="onh-icon"><?php echo oninova_home_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="onh-header-ribbon__label"><?php esc_html_e( 'Cart', 'oninova-home' ); ?></span>
							<span class="onh-tool__count js-onh-cart-count" data-cart-product-ids="<?php echo esc_attr( wp_json_encode( oninova_home_get_cart_product_ids() ) ); ?>"><?php echo esc_html( oninova_home_cart_count() ); ?></span>
						</a>
					</nav>
				</div>
			</div>
		</div>

	</header>

	<div class="onh-mobile-panel" id="onh-mobile-panel" data-mobile-nav hidden>
		<div class="onh-mobile-panel__backdrop" data-mobile-nav-close></div>
		<div class="onh-mobile-panel__content">
			<div class="onh-mobile-panel__header">
				<strong><?php bloginfo( 'name' ); ?></strong>
				<button class="onh-icon-button" type="button" data-mobile-nav-close>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'oninova-home' ); ?></span>
				</button>
			</div>

			<nav class="onh-mobile-panel__nav" aria-label="<?php esc_attr_e( 'Mobile navigation', 'oninova-home' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'onh-mobile-menu',
						'fallback_cb'    => 'oninova_home_menu_fallback',
					)
				);
				?>
			</nav>

			<div class="onh-mobile-panel__categories">
				<h3><?php esc_html_e( 'Product categories', 'oninova-home' ); ?></h3>
				<ul class="onh-mobile-category-list">
					<?php foreach ( $product_categories as $term ) : ?>
						<?php $children = oninova_home_get_category_children( $term->term_id, 5 ); ?>
						<li class="onh-mobile-category-list__item<?php echo ! empty( $children ) ? ' has-children' : ''; ?>">
							<div class="onh-mobile-category-row">
								<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
								<?php if ( ! empty( $children ) ) : ?>
									<button type="button" class="onh-mobile-category-toggle" data-rail-toggle>
										<span class="onh-icon"><?php echo oninova_home_get_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									</button>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $children ) ) : ?>
								<ul class="onh-mobile-subcategories">
									<?php foreach ( $children as $child ) : ?>
										<li><a href="<?php echo esc_url( get_term_link( $child ) ); ?>"><?php echo esc_html( $child->name ); ?></a></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</div>
