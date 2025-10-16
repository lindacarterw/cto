<?php
/**
 * Front page template
 *
 * @package Tiny_House
 */

get_header();
?>
<main id="primary" class="site-main front-page" role="main">
    <section class="hero parallax" data-component="hero" data-animate="fade-up">
        <div class="hero__content">
            <div>
                <h1 class="hero__title"><?php bloginfo( 'name' ); ?></h1>
                <p class="hero__lead"><?php esc_html_e( 'Elevating tiny house experiences with immersive design, regenerative travel insights, and modern nomad stories.', 'tiny-house' ); ?></p>
                <div class="hero__actions">
                    <a class="button button--primary" href="#premium-posts"><?php esc_html_e( 'Discover Stories', 'tiny-house' ); ?></a>
                    <a class="button button--secondary" href="#faq"><?php esc_html_e( 'Ask a Question', 'tiny-house' ); ?></a>
                </div>
            </div>
            <div class="hero__media parallax__layer" style="--depth:120">
                <video class="hero-video" autoplay muted loop playsinline poster="https://images.unsplash.com/photo-1523419409543-0c1df022bdd6?auto=format&fit=crop&w=1200&q=80">
                    <source src="https://storage.googleapis.com/coverr-main/mp4/Mt_Baker.mp4" type="video/mp4">
                </video>
            </div>
        </div>
        <div class="scroll-indicator" aria-hidden="true"></div>
    </section>
    <section class="about" data-animate="fade-up">
        <div class="container">
            <div class="about__grid">
                <div>
                    <h2 class="gradient-text"><?php esc_html_e( 'Built for future-forward explorers', 'tiny-house' ); ?></h2>
                    <p><?php esc_html_e( 'Tiny House Gemini Beta curates minimalist retreats and tools for mindful travelers. Dive into design frameworks, off-grid itineraries, and community wisdom that redefines what home means on the road.', 'tiny-house' ); ?></p>
                    <div class="stats" data-component="counter">
                        <article class="stat" data-target="87"><span class="stat__number">0</span><p class="stat__label"><?php esc_html_e( 'Destinations mapped', 'tiny-house' ); ?></p></article>
                        <article class="stat" data-target="436"><span class="stat__number">0</span><p class="stat__label"><?php esc_html_e( 'Community stories', 'tiny-house' ); ?></p></article>
                        <article class="stat" data-target="28"><span class="stat__number">0</span><p class="stat__label"><?php esc_html_e( 'Designer guides', 'tiny-house' ); ?></p></article>
                    </div>
                </div>
                <div class="timeline" aria-label="<?php esc_attr_e( 'Featured timeline', 'tiny-house' ); ?>">
                    <div class="timeline__item">
                        <h3><?php esc_html_e( '2021 · Prototype journeys', 'tiny-house' ); ?></h3>
                        <p><?php esc_html_e( 'Documented first micro-retreat pilot across three coastal eco-villages.', 'tiny-house' ); ?></p>
                    </div>
                    <div class="timeline__item">
                        <h3><?php esc_html_e( '2022 · Community map', 'tiny-house' ); ?></h3>
                        <p><?php esc_html_e( 'Launched the interactive atlas with offline navigation cues and geo-tagged stories.', 'tiny-house' ); ?></p>
                    </div>
                    <div class="timeline__item">
                        <h3><?php esc_html_e( '2023 · Design lab', 'tiny-house' ); ?></h3>
                        <p><?php esc_html_e( 'Introduced modular design toolkits enabling DIY micro-dwelling enthusiasts.', 'tiny-house' ); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="feature-showcase" data-animate="fade-up">
        <div class="container container--wide">
            <h2><?php esc_html_e( 'Featured experiences', 'tiny-house' ); ?></h2>
            <div class="featured-posts">
                <?php
                $featured = new WP_Query( array(
                    'posts_per_page'      => 3,
                    'post_status'         => 'publish',
                    'ignore_sticky_posts' => true,
                ) );
                if ( $featured->have_posts() ) :
                    while ( $featured->have_posts() ) :
                        $featured->the_post();
                        get_template_part( 'template-parts/content', get_post_type() );
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>
    </section>
    <section class="premium-posts" id="premium-posts" data-animate="fade-up">
        <div class="container">
            <header class="section-heading">
                <h2><?php esc_html_e( 'Premium stories', 'tiny-house' ); ?></h2>
                <div class="archive__filters" data-component="filters">
                    <button class="button button--secondary" data-filter="all"><?php esc_html_e( 'All', 'tiny-house' ); ?></button>
                    <?php
                    $categories = get_categories();
                    foreach ( $categories as $category ) {
                        printf( '<button class="button button--secondary" data-filter="category-%1$s">%2$s</button>', esc_attr( $category->slug ), esc_html( $category->name ) );
                    }
                    ?>
                </div>
            </header>
            <div class="grid-masonry" data-component="infinite-scroll" data-page="1">
                <?php
                $posts_query = new WP_Query( array(
                    'posts_per_page' => 12,
                    'post_status'    => 'publish',
                ) );
                if ( $posts_query->have_posts() ) :
                    while ( $posts_query->have_posts() ) :
                        $posts_query->the_post();
                        $classes = array_map( function ( $cat ) {
                            return 'category-' . $cat->slug;
                        }, get_the_category() );
                        printf( '<div class="filter-item %1$s">', esc_attr( implode( ' ', $classes ) ) );
                        get_template_part( 'template-parts/content', get_post_type() );
                        echo '</div>';
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
            <button class="button button--primary" data-component="load-more" data-page="1"><?php esc_html_e( 'Load more', 'tiny-house' ); ?></button>
        </div>
    </section>
    <section class="faq" id="faq" data-animate="fade-up">
        <div class="container">
            <header>
                <h2><?php esc_html_e( 'Tiny House FAQ', 'tiny-house' ); ?></h2>
                <p><?php esc_html_e( 'Everything you need to know to plan, build, and explore tiny house escapes.', 'tiny-house' ); ?></p>
            </header>
            <div class="faq__search">
                <label for="faq-search" class="screen-reader-text"><?php esc_html_e( 'Search FAQ', 'tiny-house' ); ?></label>
                <input type="search" id="faq-search" placeholder="<?php esc_attr_e( 'Search FAQs…', 'tiny-house' ); ?>" data-component="faq-search" />
            </div>
            <div class="accordion" data-component="accordion">
                <?php foreach ( tiny_house_get_faq_items() as $faq ) : ?>
                <article class="accordion__item" data-category="general">
                    <button class="accordion__button" type="button" aria-expanded="false">
                        <span><?php echo esc_html( $faq['question'] ); ?></span>
                        <span aria-hidden="true">+</span>
                    </button>
                    <div class="accordion__panel">
                        <p><?php echo esc_html( $faq['answer'] ); ?></p>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="testimonials" data-animate="fade-up">
        <div class="container">
            <h2><?php esc_html_e( 'Traveler testimonials', 'tiny-house' ); ?></h2>
            <div class="testimonials__track">
                <article class="testimonial">
                    <p><?php esc_html_e( '“We followed the Gemini Beta routes through the Cascades and loved the sustainable travel prompts along the way.”', 'tiny-house' ); ?></p>
                    <p class="testimonial__name">Mira S.</p>
                </article>
                <article class="testimonial">
                    <p><?php esc_html_e( '“The design lab resources guided our first tiny house build with confidence and beauty.”', 'tiny-house' ); ?></p>
                    <p class="testimonial__name">Alex and Rowan</p>
                </article>
                <article class="testimonial">
                    <p><?php esc_html_e( '“Offline map downloads kept us on course even when the mountain pass lost signal.”', 'tiny-house' ); ?></p>
                    <p class="testimonial__name">Dre P.</p>
                </article>
            </div>
        </div>
    </section>
    <section class="newsletter" data-animate="fade-up">
        <div class="container">
            <h2><?php esc_html_e( 'Stay inspired', 'tiny-house' ); ?></h2>
            <form class="newsletter" data-component="newsletter" novalidate>
                <label class="screen-reader-text" for="newsletter-main"><?php esc_html_e( 'Email', 'tiny-house' ); ?></label>
                <input id="newsletter-main" type="email" name="email" placeholder="you@example.com" required />
                <button class="button button--primary" type="submit"><?php esc_html_e( 'Subscribe', 'tiny-house' ); ?></button>
            </form>
        </div>
    </section>
    <section class="instagram" data-animate="fade-up">
        <div class="container">
            <h2><?php esc_html_e( 'Instagram feed', 'tiny-house' ); ?></h2>
            <div class="grid-masonry">
                <?php for ( $i = 1; $i <= 6; $i++ ) : ?>
                <figure class="card">
                    <img src="<?php echo esc_url( 'https://images.unsplash.com/flagged/photo-1551298370-9d1c2817eab5?auto=format&fit=crop&w=600&q=80&sig=' . $i ); ?>" alt="<?php esc_attr_e( 'Tiny house inspiration', 'tiny-house' ); ?>" loading="lazy" />
                </figure>
                <?php endfor; ?>

        </div>
    </section>
    <section class="map" data-animate="fade-up">
        <div class="container">
            <h2><?php esc_html_e( 'Explore the Tiny House atlas', 'tiny-house' ); ?></h2>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2689.51394701745!2d-122.35278462374755!3d47.62051398561438!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x5490154f0ab29733%3A0x5739c0a958c43f15!2sClimate%20Pledge%20Arena!5e0!3m2!1sen!2sus!4v1678804822403!5m2!1sen!2sus" width="100%" height="420" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </section>
    <section class="search-enhanced" data-animate="fade-up">
        <div class="container">
            <h2><?php esc_html_e( 'Search stories', 'tiny-house' ); ?></h2>
            <form class="search-form" role="search">
                <input type="search" placeholder="<?php esc_attr_e( 'Search itineraries, builds, and guides…', 'tiny-house' ); ?>" data-component="search-autocomplete" />
                <button class="button button--secondary" type="submit"><?php esc_html_e( 'Search', 'tiny-house' ); ?></button>
            </form>
            <div class="search-autocomplete__results" aria-live="polite"></div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
