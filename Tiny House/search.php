<?php
/**
 * Search results template
 *
 * @package Tiny_House
 */

get_header();
?>
<main id="primary" class="site-main" role="main">
	<header class="page-header" data-animate="fade-up">
		<h1 class="page-title"><?php printf( esc_html__( 'Search results for “%s”', 'tiny-house' ), get_search_query() ); ?></h1>
		<p><?php esc_html_e( 'Refine your search or explore suggestions below.', 'tiny-house' ); ?></p>
		<?php get_search_form(); ?>
	</header>
	<div class="search-results__grid">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<?php get_template_part( 'template-parts/content', get_post_type() ); ?>
			<?php endwhile; ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
	<?php the_posts_pagination(); ?>
</main>
<?php get_footer(); ?>
