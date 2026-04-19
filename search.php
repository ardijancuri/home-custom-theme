<?php
get_header();

$is_product_search = oninova_home_is_product_search_query();
$catalog_header    = $is_product_search ? oninova_home_get_category_slider_markup(
	array(
		'section_class'   => 'onh-home-categories onh-catalog-top',
		'breadcrumb_html' => oninova_home_get_catalog_breadcrumbs(),
	)
) : '';
$catalog_title     = $is_product_search ? oninova_home_get_catalog_title_markup( oninova_home_get_catalog_page_title() ) : '';
?>
<main class="onh-main">
	<?php if ( $catalog_header ) : ?>
		<?php echo $catalog_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<?php if ( $catalog_title ) : ?>
		<?php echo $catalog_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<section class="onh-page-section<?php echo $is_product_search ? ' onh-page-section--shop' : ''; ?>">
		<div class="onh-container">
			<?php if ( $is_product_search ) : ?>
				<?php woocommerce_output_all_notices(); ?>
				<div class="onh-shop-layout">
					<aside class="onh-shop-sidebar">
						<?php echo oninova_home_get_shop_sidebar_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</aside>
					<div class="onh-shop-main">
						<div class="onh-shop-toolbar">
							<p class="woocommerce-result-count">
								<?php
								echo esc_html(
									sprintf(
										/* translators: 1: number of results. 2: search query. */
										_n( '%1$s product found for "%2$s"', '%1$s products found for "%2$s"', max( 0, (int) $GLOBALS['wp_query']->found_posts ), 'oninova-home' ),
										number_format_i18n( max( 0, (int) $GLOBALS['wp_query']->found_posts ) ),
										get_search_query()
									)
								);
								?>
							</p>
							<?php woocommerce_catalog_ordering(); ?>
						</div>
						<?php if ( have_posts() ) : ?>
							<ul class="products onh-products-grid onh-products-grid--dense">
								<?php while ( have_posts() ) : ?>
									<?php the_post(); ?>
									<?php wc_get_template_part( 'content', 'product' ); ?>
								<?php endwhile; ?>
							</ul>
							<?php echo oninova_home_get_load_more_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<?php do_action( 'woocommerce_no_products_found' ); ?>
						<?php endif; ?>
					</div>
				</div>
			<?php else : ?>
				<?php if ( have_posts() ) : ?>
					<div class="onh-search-summary onh-shop-toolbar">
						<p class="woocommerce-result-count">
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: number of results. 2: search query. */
									_n( '%1$s result for "%2$s"', '%1$s results for "%2$s"', max( 0, (int) $GLOBALS['wp_query']->found_posts ), 'oninova-home' ),
									number_format_i18n( max( 0, (int) $GLOBALS['wp_query']->found_posts ) ),
									get_search_query()
								)
							);
							?>
						</p>
					</div>
					<div class="onh-post-grid">
						<?php while ( have_posts() ) : ?>
							<?php the_post(); ?>
							<?php
							$post_title       = wp_strip_all_tags( get_the_title() );
							$post_initial     = function_exists( 'mb_substr' ) ? mb_substr( $post_title, 0, 1 ) : substr( $post_title, 0, 1 );
							$post_type_object = get_post_type_object( get_post_type() );
							$post_type_label  = $post_type_object ? $post_type_object->labels->singular_name : __( 'Result', 'oninova-home' );
							?>
							<article <?php post_class( 'onh-post-card' ); ?>>
								<a class="onh-post-card__thumb" href="<?php the_permalink(); ?>">
									<?php if ( has_post_thumbnail() ) : ?>
										<?php the_post_thumbnail( 'large' ); ?>
									<?php else : ?>
										<span class="onh-post-card__thumb-fallback"><?php echo esc_html( strtoupper( $post_initial ) ); ?></span>
									<?php endif; ?>
								</a>
								<div class="onh-post-card__body">
									<p class="onh-post-card__meta">
										<span><?php echo esc_html( get_the_date() ); ?></span>
										<span><?php echo esc_html( $post_type_label ); ?></span>
									</p>
									<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?></p>
									<a class="onh-post-card__link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'oninova-home' ); ?></a>
								</div>
							</article>
						<?php endwhile; ?>
					</div>
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 1,
							'prev_text' => __( 'Previous', 'oninova-home' ),
							'next_text' => __( 'Next', 'oninova-home' ),
						)
					);
					?>
				<?php else : ?>
					<div class="onh-empty-state">
						<h3><?php esc_html_e( 'No results found.', 'oninova-home' ); ?></h3>
						<p><?php esc_html_e( 'Try a different search term or browse one of the store categories above.', 'oninova-home' ); ?></p>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
