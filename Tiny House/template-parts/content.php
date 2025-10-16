<?php
/**
 * Template part for displaying posts.
 *
 * @package Tiny_House
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?> data-animate="fade-up">
	<?php if ( has_post_thumbnail() ) : ?>
		<a href="<?php the_permalink(); ?>" class="card__media" aria-label="<?php the_title_attribute(); ?>">
			<?php the_post_thumbnail( 'tiny-house-card', array( 'loading' => 'lazy' ) ); ?>
		</a>
	<?php endif; ?>
	<div class="card__meta">
		<span><?php echo esc_html( get_the_date() ); ?></span>
		<span><?php echo esc_html( tiny_house_get_reading_time() . ' ' . __( 'min read', 'tiny-house' ) ); ?></span>
	</div>
	<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
	<p class="card__excerpt"><?php echo wp_kses_post( wp_trim_words( get_the_excerpt(), 26 ) ); ?></p>
	<footer class="card__footer">
		<a class="button button--secondary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Continue Reading', 'tiny-house' ); ?></a>
	</footer>
</article>
