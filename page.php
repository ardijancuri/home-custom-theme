<?php
get_header();
?>
<main class="onh-main">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php
		$is_commerce_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
		$page_shell_class = $is_commerce_page ? 'onh-page-shell onh-page-shell--commerce' : 'onh-page-shell onh-prose';
		?>
		<section class="onh-page-section">
			<div class="onh-container">
				<article <?php post_class( $page_shell_class ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="onh-page-shell__media"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<div class="onh-page-shell__body">
						<?php the_content(); ?>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="onh-entry-pagination" aria-label="' . esc_attr__( 'Page content pagination', 'oninova-home' ) . '">',
								'after'  => '</nav>',
							)
						);
						?>
					</div>
				</article>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php
get_footer();
