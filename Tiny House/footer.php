<?php
/**
 * Footer template
 *
 * @package Tiny_House
 */
?>	</div><!-- #site-content -->
<footer id="colophon" class="site-footer" itemscope itemtype="https://schema.org/WPFooter">
	<div class="container site-footer__grid" data-animate="fade-up">
		<section class="site-footer__brand" aria-label="<?php esc_attr_e( 'About Tiny House', 'tiny-house' ); ?>">
			<h2 class="branding__title"><?php bloginfo( 'name' ); ?></h2>
			<p><?php bloginfo( 'description' ); ?></p>
			<div class="newsletter" role="form">
				<h3><?php esc_html_e( 'Join the Tiny House newsletter', 'tiny-house' ); ?></h3>
				<form method="post" action="#" data-component="newsletter" novalidate>
					<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'tiny-house' ); ?></label>
					<input type="email" id="newsletter-email" name="newsletter-email" placeholder="<?php esc_attr_e( 'you@example.com', 'tiny-house' ); ?>" required />
					<button class="button button--primary" type="submit"><?php esc_html_e( 'Subscribe', 'tiny-house' ); ?></button>
				</form>
			</div>
		</section>
		<section aria-label="<?php esc_attr_e( 'Recent posts', 'tiny-house' ); ?>">
			<h3 class="widget-title"><?php esc_html_e( 'Latest Journeys', 'tiny-house' ); ?></h3>
			<ul class="footer-posts">
				<?php
				$recent_posts = wp_get_recent_posts( array(
					'numberposts' => 4,
					'post_status' => 'publish',
				) );
				foreach ( $recent_posts as $recent ) :
					printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $recent['ID'] ) ), esc_html( get_the_title( $recent['ID'] ) ) );
				endforeach;
				wp_reset_postdata();
				?>
			</ul>
		</section>
		<section aria-label="<?php esc_attr_e( 'Footer navigation', 'tiny-house' ); ?>">
			<h3 class="widget-title"><?php esc_html_e( 'Explore', 'tiny-house' ); ?></h3>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'menu_class'     => 'footer-menu',
					'container'      => false,
					'fallback_cb'    => false,
			)
			);
			?>
		</section>
		<section aria-label="<?php esc_attr_e( 'Contact information', 'tiny-house' ); ?>" itemscope itemtype="https://schema.org/Organization">
			<h3 class="widget-title"><?php esc_html_e( 'Contact', 'tiny-house' ); ?></h3>
			<p itemprop="name"><?php bloginfo( 'name' ); ?></p>
			<p itemprop="address" itemscope itemtype="https://schema.org/PostalAddress">
				<span itemprop="streetAddress"><?php esc_html_e( '123 Micro Cabin Way', 'tiny-house' ); ?></span><br />
				<span itemprop="addressLocality"><?php esc_html_e( 'Adventure City', 'tiny-house' ); ?></span>,
				<span itemprop="postalCode">97000</span>
			</p>
			<p><a href="tel:+18005551212" itemprop="telephone">+1 800 555 1212</a></p>
			<p><a href="mailto:hello@tinyhouse.com" itemprop="email">hello@tinyhouse.com</a></p>
			<ul class="social-links">
				<?php foreach ( array( 'twitter', 'instagram', 'youtube' ) as $network ) :
					$url = get_theme_mod( 'tiny_house_social_' . $network );
					if ( $url ) {
						printf( '<li><a href="%1$s" rel="nofollow noopener" target="_blank">%2$s</a></li>', esc_url( $url ), esc_html( ucfirst( $network ) ) );
					}
				endforeach; ?>
			</ul>
		</section>
	</div>
	<div class="container footer-bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> · <?php esc_html_e( 'All rights reserved.', 'tiny-house' ); ?></p>
		<nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal navigation', 'tiny-house' ); ?>">
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'tiny-house' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'tiny-house' ); ?></a></li>
			</ul>
		</nav>
	</div>
</footer>
<a href="#top" class="back-to-top" data-visible="false" aria-label="<?php esc_attr_e( 'Back to top', 'tiny-house' ); ?>">&#8593;</a>
<?php wp_footer(); ?>
</body>
</html>
