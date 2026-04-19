<?php
get_header();
?>
<main class="onh-main">
	<section class="onh-page-hero onh-page-hero--shop onh-page-hero--compact">
		<div class="onh-container">
			<?php woocommerce_breadcrumb(); ?>
		</div>
	</section>
	<section class="onh-page-section onh-page-section--shop">
		<div class="onh-container">
			<?php woocommerce_output_all_notices(); ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<?php wc_get_template_part( 'content', 'single-product' ); ?>
			<?php endwhile; ?>
		</div>
	</section>
</main>
<?php
get_footer();

