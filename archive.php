<?php
get_header();
?>
<main class="onh-main">
	<section class="onh-page-section">
		<div class="onh-container">
			<?php if ( have_posts() ) : ?>
				<div class="onh-post-grid">
					<?php while ( have_posts() ) : ?>
						<?php the_post(); ?>
						<?php
						$post_type_object = get_post_type_object( get_post_type() );
						$post_type_label  = $post_type_object ? $post_type_object->labels->singular_name : __( 'Article', 'oninova-home' );
						$post_title       = wp_strip_all_tags( get_the_title() );
						$post_initial     = function_exists( 'mb_substr' ) ? mb_substr( $post_title, 0, 1 ) : substr( $post_title, 0, 1 );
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
					<h3><?php esc_html_e( 'No content found.', 'oninova-home' ); ?></h3>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
