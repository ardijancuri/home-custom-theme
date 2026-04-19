<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$footer_categories = oninova_home_get_product_categories( 8 );
$footer_social_links = oninova_home_get_footer_social_links();
?>
	<footer class="onh-footer">
		<div class="onh-container">
			<div class="onh-footer__grid">
				<div class="onh-footer__brand">
					<div class="onh-footer__logo">
						<?php $footer_logo = oninova_home_get_footer_logo(); ?>
						<?php if ( $footer_logo ) : ?>
							<?php echo $footer_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<span class="onh-brand__mark">ON</span>
						<?php endif; ?>
					</div>
					<p class="onh-footer__copy"><?php esc_html_e( 'Use this section for your actual brand copy, support details, shipping information, and store policies.', 'oninova-home' ); ?></p>
					<?php if ( ! empty( $footer_social_links ) ) : ?>
						<nav class="onh-footer__social" aria-label="<?php esc_attr_e( 'Social media', 'oninova-home' ); ?>">
							<?php foreach ( $footer_social_links as $social_link ) : ?>
								<a class="onh-footer__social-link" href="<?php echo esc_url( $social_link['url'] ); ?>" target="_blank" rel="noreferrer noopener" aria-label="<?php echo esc_attr( $social_link['label'] ); ?>">
									<span class="onh-icon"><?php echo oninova_home_get_icon( $social_link['network'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</a>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
				</div>

				<div class="onh-footer__column onh-footer__column--categories">
					<h3><?php esc_html_e( 'Categories', 'oninova-home' ); ?></h3>
					<ul class="onh-footer-list">
						<?php foreach ( $footer_categories as $term ) : ?>
							<li><a href="<?php echo esc_url( get_term_link( $term ) ); ?>"><?php echo esc_html( $term->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>

				<div class="onh-footer__column">
					<h3><?php esc_html_e( 'Links', 'oninova-home' ); ?></h3>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'onh-footer-list',
							'fallback_cb'    => 'oninova_home_menu_fallback',
						)
					);
					?>
				</div>
			</div>

			<div class="onh-footer__bottom">
				<p><?php echo esc_html( get_bloginfo( 'name' ) ); ?> &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
				<p>
					<?php esc_html_e( 'Developed by', 'oninova-home' ); ?>
					<a class="onh-footer__credit-link" href="https://oninova.net/" target="_blank" rel="noreferrer noopener">Oninova</a>
				</p>
			</div>
		</div>
	</footer>

	<nav class="onh-mobile-toolbar" aria-label="<?php esc_attr_e( 'Mobile shortcuts', 'oninova-home' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span class="onh-icon"><?php echo oninova_home_get_icon( 'home' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span><?php esc_html_e( 'Home', 'oninova-home' ); ?></span>
		</a>
		<a href="<?php echo esc_url( oninova_home_shop_url() ); ?>">
			<span class="onh-icon"><?php echo oninova_home_get_icon( 'box' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span><?php esc_html_e( 'Store', 'oninova-home' ); ?></span>
		</a>
		<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" data-drawer-open="wishlist" aria-controls="onh-wishlist-drawer">
			<span class="onh-icon"><?php echo oninova_home_get_icon( 'heart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span><?php esc_html_e( 'Wishlist', 'oninova-home' ); ?></span>
		</a>
		<a href="<?php echo esc_url( oninova_home_cart_url() ); ?>" data-drawer-open="cart" aria-controls="onh-cart-drawer">
			<span class="onh-icon"><?php echo oninova_home_get_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span><?php esc_html_e( 'Cart', 'oninova-home' ); ?></span>
		</a>
	</nav>

	<div class="onh-drawer" id="onh-cart-drawer" data-drawer="cart" hidden>
		<div class="onh-drawer__backdrop" data-drawer-close></div>
		<aside class="onh-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Cart', 'oninova-home' ); ?>">
			<div class="onh-drawer__header">
				<div>
					<h3><?php esc_html_e( 'Cart', 'oninova-home' ); ?></h3>
				</div>
				<button class="onh-icon-button" type="button" data-drawer-close>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Close cart sidebar', 'oninova-home' ); ?></span>
				</button>
			</div>
			<div class="onh-drawer__body">
				<?php echo oninova_home_get_cart_sidebar_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</aside>
	</div>

	<div class="onh-drawer" id="onh-wishlist-drawer" data-drawer="wishlist" hidden>
		<div class="onh-drawer__backdrop" data-drawer-close></div>
		<aside class="onh-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Wishlist', 'oninova-home' ); ?>">
			<div class="onh-drawer__header">
				<div>
					<h3><?php esc_html_e( 'Wishlist', 'oninova-home' ); ?></h3>
				</div>
				<button class="onh-icon-button" type="button" data-drawer-close>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="screen-reader-text"><?php esc_html_e( 'Close wishlist sidebar', 'oninova-home' ); ?></span>
				</button>
			</div>
			<div class="onh-drawer__body">
				<?php echo oninova_home_get_wishlist_sidebar_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</aside>
	</div>

</div>
<?php wp_footer(); ?>
</body>
</html>
