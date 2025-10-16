<?php
/**
 * Single post template
 *
 * @package Tiny_House
 */

global $post;

get_header();
?>
<main id="primary" class="site-main" role="main">
	<?php
	while ( have_posts() ) :
		the_post();
		$reading_time = tiny_house_get_reading_time();
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'article article--single' ); ?> itemscope itemtype="https://schema.org/Article">
		<header class="article__header">
			<div class="article__breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'tiny-house' ); ?>">
				<?php tiny_house_breadcrumbs(); ?>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="article__hero" data-component="hero">
					<div class="article__hero-media" role="img" aria-label="<?php the_title_attribute(); ?>">
						<?php the_post_thumbnail( 'tiny-house-featured', array( 'itemprop' => 'image' ) ); ?>
					</div>
					<div class="article__hero-overlay"></div>
				</div>
			<?php endif; ?>
			<div class="article__intro" data-animate="fade-up">
				<h1 class="hero__title" itemprop="headline"><?php the_title(); ?></h1>
				<div class="post-meta" itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
					<span><?php echo esc_html( get_the_date() ); ?></span>
					<span><?php echo esc_html( sprintf( __( 'Updated %s', 'tiny-house' ), human_time_diff( get_the_modified_time( 'U' ), current_time( 'timestamp' ) ) ) ); ?></span>
					<span><?php echo esc_html( $reading_time . ' ' . __( 'min read', 'tiny-house' ) ); ?></span>
				</div>
				<div class="article__meta-grid">
					<div class="article__author" itemprop="author" itemscope itemtype="https://schema.org/Person">
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 72, '', get_the_author(), array( 'class' => 'author-avatar' ) ); ?>
						<div>
							<p class="author-name" itemprop="name"><?php the_author(); ?></p>
							<p class="author-bio"><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
							<ul class="author-links">
								<?php if ( $website = get_the_author_meta( 'user_url' ) ) : ?>
								<li><a href="<?php echo esc_url( $website ); ?>" rel="nofollow noopener" target="_blank"><?php esc_html_e( 'Website', 'tiny-house' ); ?></a></li>
								<?php endif; ?>
							</ul>
						</div>
					</div>
					<div class="article__taxonomy">
						<?php the_category( ' ' ); ?>
						<div class="article__tags"><?php the_tags( '', ' ', '' ); ?></div>
					</div>
					<div class="article__share" data-component="share">
						<p><?php esc_html_e( 'Share this story', 'tiny-house' ); ?></p>
						<ul>
							<li><a href="https://twitter.com/share?url=<?php the_permalink(); ?>&text=<?php echo rawurlencode( get_the_title() ); ?>" target="_blank" rel="noopener noreferrer">Twitter</a></li>
							<li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank" rel="noopener noreferrer">Facebook</a></li>
							<li><a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php the_permalink(); ?>&title=<?php echo rawurlencode( get_the_title() ); ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
							<li><a href="https://pinterest.com/pin/create/button/?url=<?php the_permalink(); ?>&description=<?php echo rawurlencode( get_the_excerpt() ); ?>" target="_blank" rel="noopener noreferrer">Pinterest</a></li>
						</ul>
					</div>
				</div>
			</div>
		</header>
		<div class="article__layout">
			<div class="article__content" itemprop="articleBody">
				<?php the_content(); ?>
				<?php
				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'tiny-house' ),
					'after'  => '</div>',
				) );
				?>
			</div>
			<aside class="sidebar" role="complementary">
				<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
					<?php dynamic_sidebar( 'sidebar-1' ); ?>
				<?php endif; ?>
				<section class="widget">
					<h2 class="widget-title"><?php esc_html_e( 'Latest Stories', 'tiny-house' ); ?></h2>
					<ul>
						<?php
						$recent = wp_get_recent_posts( array(
							'numberposts' => 20,
							'post_status' => 'publish',
						) );
						foreach ( $recent as $r ) {
							printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( get_permalink( $r['ID'] ) ), esc_html( get_the_title( $r['ID'] ) ) );
						}
						?>
					</ul>
				</section>
				<section class="widget">
					<h2 class="widget-title"><?php esc_html_e( 'Popular Topics', 'tiny-house' ); ?></h2>
					<div class="tag-cloud">
						<?php wp_tag_cloud( array( 'number' => 18, 'smallest' => 0.85, 'largest' => 1.4 ) ); ?>
					</div>
				</section>
				<section class="widget">
					<h2 class="widget-title"><?php esc_html_e( 'Categories', 'tiny-house' ); ?></h2>
					<ul>
						<?php wp_list_categories( array( 'title_li' => '' ) ); ?>
					</ul>
				</section>
				<section class="widget">
					<h2 class="widget-title"><?php esc_html_e( 'Stay in the loop', 'tiny-house' ); ?></h2>
					<form class="newsletter" data-component="newsletter" novalidate>
						<label class="screen-reader-text" for="newsletter-side"><?php esc_html_e( 'Email address', 'tiny-house' ); ?></label>
						<input id="newsletter-side" type="email" name="email" placeholder="<?php esc_attr_e( 'Email', 'tiny-house' ); ?>" required />
						<button class="button button--secondary" type="submit"><?php esc_html_e( 'Join', 'tiny-house' ); ?></button>
					</form>
				</section>
			</aside>
		</div>
		<footer class="article-footer">
			<section class="author-card">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 96 ); ?>
				<div>
					<h2><?php the_author(); ?></h2>
					<p><?php echo esc_html( get_the_author_meta( 'description' ) ?: __( 'Adventurer exploring mindful micro-living.', 'tiny-house' ) ); ?></p>
				</div>
			</section>
			<section class="related-posts" aria-label="<?php esc_attr_e( 'Related posts', 'tiny-house' ); ?>">
				<h2><?php esc_html_e( 'Related journeys', 'tiny-house' ); ?></h2>
				<div class="related-posts__grid">
				<?php
				$related = tiny_house_get_related_posts( get_the_ID(), 3 );
				if ( $related->have_posts() ) :
					while ( $related->have_posts() ) :
						$related->the_post();
						?>
						<article class="related-posts__card">
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 20 ) ); ?></p>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
				</div>
			</section>
			<nav class="navigation-posts" aria-label="<?php esc_attr_e( 'Post navigation', 'tiny-house' ); ?>">
				<div><?php previous_post_link( '%link', __( 'Previous', 'tiny-house' ) . ' &raquo;' ); ?></div>
				<div><?php next_post_link( '%link', '&laquo; ' . __( 'Next', 'tiny-house' ) ); ?></div>
			</nav>
			<div class="article__share" data-component="share">
				<p><?php esc_html_e( 'Spread the micro-living mindset', 'tiny-house' ); ?></p>
				<ul>
					<li><a href="https://twitter.com/share?url=<?php the_permalink(); ?>" target="_blank" rel="noopener">Twitter</a></li>
					<li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank" rel="noopener">Facebook</a></li>
					<li><a href="mailto:?subject=<?php echo rawurlencode( get_the_title() ); ?>&body=<?php the_permalink(); ?>">Email</a></li>
				</ul>
			</div>
		</footer>
		<?php if ( comments_open() || get_comments_number() ) : ?>
			<div class="comments-area">
				<?php comments_template(); ?>
			</div>
		<?php endif; ?>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
