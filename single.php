<?php
get_header();
?>
<main class="onh-main">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<section class="onh-page-section">
			<div class="onh-container">
				<article <?php post_class( 'onh-page-shell onh-page-shell--article onh-prose' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="onh-page-shell__media"><?php the_post_thumbnail( 'large' ); ?></div>
					<?php endif; ?>
					<div class="onh-page-shell__body">
						<?php the_content(); ?>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="onh-entry-pagination" aria-label="' . esc_attr__( 'Post content pagination', 'oninova-home' ) . '">',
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
