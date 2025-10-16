<?php
/**
 * Archive template
 *
 * @package Tiny_House
 */

get_header();
?>
<main id="primary" class="site-main" role="main">
	<header class="page-header" data-animate="fade-up">
		<?php the_archive_title( '<h1 class="page-title">', '</h1>' ); ?>
		<?php the_archive_description( '<div class="archive-description">', '</div>' ); ?>
		<div class="archive__filters">
			<?php wp_dropdown_categories( array( 'show_option_none' => __( 'Filter by category', 'tiny-house' ), 'selected' => get_query_var( 'cat' ), 'class' => 'archive-filter__select' ) ); ?>
			<form class="archive__search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="hidden" name="post_type" value="<?php echo esc_attr( get_post_type() ); ?>" />
				<input type="search" name="s" placeholder="<?php esc_attr_e( 'Search within archive…', 'tiny-house' ); ?>" />
			</form>
		</div>
	</header>
	<div class="grid-masonry">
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
