<?php
get_header();

$header_categories   = oninova_home_get_product_categories( 20 );
$category_slider     = oninova_home_get_category_slider_markup(
	array(
		'categories' => $header_categories,
	)
);
$slides              = oninova_home_get_home_slides();
$promo_banners       = oninova_home_get_home_promo_banners();
$category_sections   = oninova_home_get_home_sections( 2 );
?>
<main class="onh-main">
	<?php if ( $category_slider ) : ?>
		<?php echo $category_slider; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>

	<section class="onh-hero">
		<div class="onh-container onh-hero__layout">
			<div class="onh-hero-slider" data-hero-slider>
				<?php foreach ( $slides as $index => $slide ) : ?>
					<article class="onh-hero-slide<?php echo 0 === $index ? ' is-active' : ''; ?>" data-hero-slide style="--onh-slide-accent: <?php echo esc_attr( $slide['accent'] ); ?>">
						<div class="onh-hero-slide__content">
							<span class="onh-eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></span>
							<h1><?php echo esc_html( $slide['title'] ); ?></h1>
							<p><?php echo esc_html( $slide['description'] ); ?></p>
							<?php if ( ! empty( $slide['cta_label'] ) && ! empty( $slide['link'] ) ) : ?>
								<div class="onh-hero-slide__actions">
									<a class="onh-button onh-button--accented" href="<?php echo esc_url( $slide['link'] ); ?>">
										<?php echo esc_html( $slide['cta_label'] ); ?>
									</a>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $slide['note'] ) ) : ?>
								<div class="onh-hero-slide__note"><?php echo esc_html( $slide['note'] ); ?></div>
							<?php endif; ?>
						</div>
						<div class="onh-hero-slide__visual">
							<?php if ( ! empty( $slide['image'] ) ) : ?>
								<img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php echo esc_attr( $slide['title'] ); ?>">
							<?php endif; ?>
						</div>
					</article>
				<?php endforeach; ?>
				<?php if ( count( $slides ) > 1 ) : ?>
					<div class="onh-hero-slider__dots">
						<?php foreach ( $slides as $index => $slide ) : ?>
							<button class="onh-hero-slider__dot<?php echo 0 === $index ? ' is-active' : ''; ?>" type="button" data-slide-dot="<?php echo esc_attr( $index ); ?>" aria-label="<?php echo esc_attr( $slide['title'] ); ?>"></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="onh-service-strip">
		<div class="onh-container onh-service-strip__grid">
			<div>
				<span class="onh-eyebrow"><?php esc_html_e( 'Store flow', 'oninova-home' ); ?></span>
				<h2><?php esc_html_e( 'Fast search, clear categories, better discovery.', 'oninova-home' ); ?></h2>
			</div>
			<div class="onh-service-strip__cards">
				<article>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'announce' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php esc_html_e( 'Delivery messaging', 'oninova-home' ); ?></h3>
					<p><?php esc_html_e( 'Top-bar notices and service strips carry high-priority commercial messages.', 'oninova-home' ); ?></p>
				</article>
				<article>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'layout' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php esc_html_e( 'Category-led homepage', 'oninova-home' ); ?></h3>
					<p><?php esc_html_e( 'The layout is designed to push shoppers into high-value departments quickly.', 'oninova-home' ); ?></p>
				</article>
				<article>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'cursor' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<h3><?php esc_html_e( 'Quick product actions', 'oninova-home' ); ?></h3>
					<p><?php esc_html_e( 'Wishlist toggles and clear product CTAs keep product discovery fast and direct.', 'oninova-home' ); ?></p>
				</article>
			</div>
		</div>
	</section>

	<section class="onh-section">
		<div class="onh-container">
			<div class="onh-section__header">
				<div>
					<span class="onh-eyebrow"><?php esc_html_e( 'Top products', 'oninova-home' ); ?></span>
					<h2><?php esc_html_e( 'Featured products', 'oninova-home' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( oninova_home_shop_url() ); ?>">
					<?php esc_html_e( 'More products', 'oninova-home' ); ?>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			</div>
			<?php if ( oninova_home_is_woocommerce_active() ) : ?>
				<?php $featured_query = new WP_Query( oninova_home_get_product_query_args( 'featured', 10 ) ); ?>
				<?php if ( $featured_query->have_posts() ) : ?>
					<div class="onh-category-strip-shell">
						<div class="onh-category-strip onh-category-strip--products" data-horizontal-carousel>
							<div class="onh-category-strip__viewport" data-carousel-viewport>
								<ul class="onh-category-strip__track onh-category-strip__track--products" data-carousel-track>
									<?php while ( $featured_query->have_posts() ) : ?>
										<?php $featured_query->the_post(); ?>
										<?php wc_get_template_part( 'content', 'product' ); ?>
									<?php endwhile; ?>
								</ul>
							</div>
						</div>
					</div>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<div class="onh-empty-state">
						<h3><?php esc_html_e( 'Add featured WooCommerce products to populate this section.', 'oninova-home' ); ?></h3>
						<p><?php esc_html_e( 'The product-grid system is already wired. Once products are assigned, the homepage will fill automatically.', 'oninova-home' ); ?></p>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( ! empty( $promo_banners ) ) : ?>
		<section class="onh-home-promos">
			<div class="onh-container">
				<div class="onh-section__header">
					<div>
						<span class="onh-eyebrow"><?php esc_html_e( 'Category promos', 'oninova-home' ); ?></span>
						<h2><?php esc_html_e( 'Highlighted categories', 'oninova-home' ); ?></h2>
					</div>
				</div>
				<div class="onh-home-promos__grid">
					<?php foreach ( $promo_banners as $banner ) : ?>
						<a class="onh-promo-banner" href="<?php echo esc_url( $banner['link'] ); ?>">
							<div class="onh-promo-banner__visual">
								<?php if ( ! empty( $banner['image'] ) ) : ?>
									<img src="<?php echo esc_url( $banner['image'] ); ?>" alt="<?php echo esc_attr( $banner['title'] ); ?>">
								<?php else : ?>
									<div class="onh-promo-banner__mesh"></div>
								<?php endif; ?>
							</div>
							<div class="onh-promo-banner__content">
								<strong><?php echo esc_html( $banner['title'] ); ?></strong>
								<span>
									<?php esc_html_e( 'Shop category', 'oninova-home' ); ?>
									<span class="onh-icon"><?php echo oninova_home_get_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								</span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="onh-section onh-section--alt">
		<div class="onh-container">
			<div class="onh-section__header">
				<div>
					<span class="onh-eyebrow"><?php esc_html_e( 'New arrivals', 'oninova-home' ); ?></span>
					<h2><?php esc_html_e( 'Latest products', 'oninova-home' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( oninova_home_shop_url() ); ?>">
					<?php esc_html_e( 'View all', 'oninova-home' ); ?>
					<span class="onh-icon"><?php echo oninova_home_get_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				</a>
			</div>
			<?php if ( oninova_home_is_woocommerce_active() ) : ?>
				<?php $latest_query = new WP_Query( oninova_home_get_product_query_args( 'new', 10 ) ); ?>
				<?php if ( $latest_query->have_posts() ) : ?>
					<div class="onh-category-strip-shell">
						<div class="onh-category-strip onh-category-strip--products" data-horizontal-carousel>
							<div class="onh-category-strip__viewport" data-carousel-viewport>
								<ul class="onh-category-strip__track onh-category-strip__track--products" data-carousel-track>
									<?php while ( $latest_query->have_posts() ) : ?>
										<?php $latest_query->the_post(); ?>
										<?php wc_get_template_part( 'content', 'product' ); ?>
									<?php endwhile; ?>
								</ul>
							</div>
						</div>
					</div>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>

	<?php foreach ( $category_sections as $section ) : ?>
		<?php if ( oninova_home_is_woocommerce_active() ) : ?>
			<?php $section_query = new WP_Query( oninova_home_get_product_query_args( 'new', 8, $section['term_id'] ) ); ?>
			<?php if ( $section_query->have_posts() ) : ?>
				<section class="onh-section onh-category-section">
					<div class="onh-container">
						<div class="onh-section__header">
							<div>
								<span class="onh-eyebrow"><?php esc_html_e( 'Category focus', 'oninova-home' ); ?></span>
								<h2><?php echo esc_html( $section['title'] ); ?></h2>
							</div>
							<a href="<?php echo esc_url( $section['url'] ); ?>">
								<?php esc_html_e( 'Shop category', 'oninova-home' ); ?>
								<span class="onh-icon"><?php echo oninova_home_get_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							</a>
						</div>
						<div class="onh-category-strip-shell">
							<div class="onh-category-strip onh-category-strip--products" data-horizontal-carousel>
								<div class="onh-category-strip__viewport" data-carousel-viewport>
									<ul class="onh-category-strip__track onh-category-strip__track--products" data-carousel-track>
										<li class="onh-category-promo-card" data-carousel-item>
											<a class="onh-category-promo-card__inner" href="<?php echo esc_url( $section['url'] ); ?>" draggable="false">
												<div class="onh-category-promo-card__visual">
													<?php if ( ! empty( $section['image'] ) ) : ?>
														<img src="<?php echo esc_url( $section['image'] ); ?>" alt="<?php echo esc_attr( $section['title'] ); ?>" draggable="false">
													<?php else : ?>
														<div class="onh-category-promo-card__pattern"></div>
													<?php endif; ?>
												</div>
												<div class="onh-category-promo-card__content">
													<strong><?php echo esc_html( $section['title'] ); ?></strong>
													<?php if ( ! empty( $section['description'] ) ) : ?>
														<p><?php echo esc_html( $section['description'] ); ?></p>
													<?php endif; ?>
													<span class="onh-category-promo-card__link">
														<?php esc_html_e( 'Shop category', 'oninova-home' ); ?>
														<span class="onh-icon"><?php echo oninova_home_get_icon( 'chevron-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
													</span>
												</div>
											</a>
										</li>
										<?php while ( $section_query->have_posts() ) : ?>
											<?php $section_query->the_post(); ?>
											<?php wc_get_template_part( 'content', 'product' ); ?>
										<?php endwhile; ?>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</section>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>
		<?php endif; ?>
	<?php endforeach; ?>
</main>
<?php
get_footer();
