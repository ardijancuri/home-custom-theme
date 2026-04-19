<?php
get_header();
$is_catalog_view = oninova_home_is_catalog_query();
$catalog_header  = $is_catalog_view ? oninova_home_get_category_slider_markup(
	array(
		'section_class'   => 'onh-home-categories onh-catalog-top',
		'breadcrumb_html' => oninova_home_get_catalog_breadcrumbs(),
	)
) : '';
$catalog_title   = $is_catalog_view ? oninova_home_get_catalog_title_markup( oninova_home_get_catalog_page_title() ) : '';
?>
<main class="onh-main">
	<?php if ( $catalog_header ) : ?>
		<?php echo $catalog_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<?php if ( $catalog_title ) : ?>
		<?php echo $catalog_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<?php endif; ?>
	<section class="onh-page-section onh-page-section--shop">
		<div class="onh-container">
			<?php woocommerce_output_all_notices(); ?>
			<?php if ( $is_catalog_view ) : ?>
				<div class="onh-shop-layout">
					<aside class="onh-shop-sidebar">
						<?php echo oninova_home_get_shop_sidebar_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</aside>
					<div class="onh-shop-main">
						<?php if ( woocommerce_product_loop() ) : ?>
							<div class="onh-shop-toolbar">
								<?php woocommerce_result_count(); ?>
								<?php woocommerce_catalog_ordering(); ?>
							</div>

							<?php woocommerce_product_loop_start(); ?>
								<?php while ( have_posts() ) : ?>
									<?php the_post(); ?>
									<?php wc_get_template_part( 'content', 'product' ); ?>
								<?php endwhile; ?>
							<?php woocommerce_product_loop_end(); ?>

							<?php echo oninova_home_get_load_more_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php else : ?>
							<?php do_action( 'woocommerce_no_products_found' ); ?>
						<?php endif; ?>
					</div>
				</div>
			<?php else : ?>
				<?php woocommerce_content(); ?>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
