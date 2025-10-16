<?php
/**
 * Sidebar template
 *
 * @package Tiny_House
 */
?>
<aside id="secondary" class="sidebar" role="complementary">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php else : ?>
		<section class="widget">
			<h2 class="widget-title"><?php esc_html_e( 'About Tiny House', 'tiny-house' ); ?></h2>
			<p><?php esc_html_e( 'A modern journal documenting tiny house adventures, design insights, and sustainable living inspiration.', 'tiny-house' ); ?></p>
		</section>
	<?php endif; ?>
</aside>
