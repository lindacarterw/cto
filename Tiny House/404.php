<?php
/**
 * 404 template
 *
 * @package Tiny_House
 */

get_header();
?>
<main id="primary" class="site-main" role="main">
	<section class="card" data-animate="fade-up">
		<h1><?php esc_html_e( 'We lost the trail', 'tiny-house' ); ?></h1>
		<p><?php esc_html_e( 'The tiny house you were searching for has moved off-grid. Try a new search or explore the latest journeys.', 'tiny-house' ); ?></p>
		<?php get_search_form(); ?>
		<a class="button button--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to homepage', 'tiny-house' ); ?></a>
	</section>
</main>
<?php get_footer(); ?>
