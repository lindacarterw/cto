<?php
/**
 * Page template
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
    ?>
    <article id="page-<?php the_ID(); ?>" <?php post_class( 'page' ); ?>>
        <section class="hero" data-component="parallax" data-animate="fade-up">
            <div class="hero__content">
                <div>
                    <h1 class="hero__title"><?php the_title(); ?></h1>
                    <p class="hero__lead"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p>
                    <div class="hero__actions">
                        <a class="button button--primary" href="#content"><?php esc_html_e( 'Explore Details', 'tiny-house' ); ?></a>
                        <a class="button button--secondary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Plan a Stay', 'tiny-house' ); ?></a>
                    </div>
                </div>
                <div class="hero__media">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <?php the_post_thumbnail( 'tiny-house-featured', array( 'loading' => 'lazy' ) ); ?>
                    <?php else : ?>
                        <figure class="glass-panel">
                            <img src="<?php echo esc_url( 'https://images.unsplash.com/photo-1505691723518-36a5ac3be353?auto=format&fit=crop&w=1200&q=80' ); ?>" alt="<?php esc_attr_e( 'Tiny House', 'tiny-house' ); ?>" loading="lazy" />
                        </figure>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <div class="page__content" id="content">
            <?php the_content(); ?>
        </div>
        <section class="cta" data-animate="fade-up">
            <h2><?php esc_html_e( 'Ready for your next micro-adventure?', 'tiny-house' ); ?></h2>
            <p><?php esc_html_e( 'Let our concierge craft a bespoke itinerary with design-forward stays and regenerative travel experiences.', 'tiny-house' ); ?></p>
            <a class="button button--primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Start Planning', 'tiny-house' ); ?></a>
        </section>
        <section class="contact-form" data-animate="fade-up" aria-labelledby="contact-heading">
            <h2 id="contact-heading"><?php esc_html_e( 'Contact the team', 'tiny-house' ); ?></h2>
            <form class="glass-panel" data-component="contact" novalidate>
                <div class="form-grid">
                    <label>
                        <span><?php esc_html_e( 'Name', 'tiny-house' ); ?></span>
                        <input type="text" name="name" required />
                    </label>
                    <label>
                        <span><?php esc_html_e( 'Email', 'tiny-house' ); ?></span>
                        <input type="email" name="email" required />
                    </label>
                    <label>
                        <span><?php esc_html_e( 'Preferred travel date', 'tiny-house' ); ?></span>
                        <input type="date" name="date" />
                    </label>
                    <label>
                        <span><?php esc_html_e( 'Message', 'tiny-house' ); ?></span>
                        <textarea name="message" rows="4" required></textarea>
                    </label>
                </div>
                <button class="button button--secondary" type="submit"><?php esc_html_e( 'Send Message', 'tiny-house' ); ?></button>
                <p class="form-feedback" role="alert" hidden></p>
            </form>
        </section>
    </article>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
