<?php
/**
 * Template part for no posts found.
 *
 * @package Tiny_House
 */
?>
<section class="card" data-animate="fade-up">
	<h2><?php esc_html_e( 'Nothing Found', 'tiny-house' ); ?></h2>
	<p><?php esc_html_e( 'We could not locate any stories yet. Try searching again or explore featured journeys.', 'tiny-house' ); ?></p>
	<?php get_search_form(); ?>
</section>
