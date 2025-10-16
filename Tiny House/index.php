<?php
/**
 * Main index template
 *
 * @package Tiny_House
 */

global $wp_query;

get_header();
?>
<main id="primary" class="site-main" role="main">
	<header class="page-header" data-animate="fade-up">
		<h1 class="page-title gradient-text"><?php esc_html_e( 'Latest Stories', 'tiny-house' ); ?></h1>
		<p><?php esc_html_e( 'Discover modern tiny house adventures, design journeys, and sustainable nomad tips.', 'tiny-house' ); ?></p>
	</header>
	<div class="grid-masonry">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;
			?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
	<?php the_posts_pagination( array(
		'prev_text' => __( 'Previous', 'tiny-house' ),
		'next_text' => __( 'Next', 'tiny-house' ),
	) ); ?>
</main>
<?php get_footer(); ?>
