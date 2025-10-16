<?php
/**
 * Tiny House Gemini Beta functions and definitions
 *
 * @package Tiny_House
 */

define( 'TINY_HOUSE_THEME_NAME', 'Tiny House Gemini Beta' );
define( 'TINY_HOUSE_VERSION', '1.0.0' );
define( 'TINY_HOUSE_PATH', get_template_directory() );
define( 'TINY_HOUSE_URI', get_template_directory_uri() );

if ( ! function_exists( 'tiny_house_setup' ) ) {
    function tiny_house_setup() {
        load_theme_textdomain( 'tiny-house', TINY_HOUSE_PATH . '/languages' );
        add_theme_support( 'automatic-feed-links' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'responsive-embeds' );
        add_theme_support( 'editor-styles' );
        add_theme_support( 'align-wide' );
        add_theme_support( 'custom-logo', array(
            'height'      => 120,
            'width'       => 120,
            'flex-width'  => true,
            'flex-height' => true,
        ) );
        add_theme_support( 'customize-selective-refresh-widgets' );
        add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
        add_theme_support( 'wp-block-styles' );
        add_theme_support( 'editor-font-sizes', array(
            array( 'name' => __( 'XS', 'tiny-house' ), 'shortName' => 'XS', 'size' => 12, 'slug' => 'xs' ),
            array( 'name' => __( 'SM', 'tiny-house' ), 'shortName' => 'SM', 'size' => 14, 'slug' => 'sm' ),
            array( 'name' => __( 'MD', 'tiny-house' ), 'shortName' => 'MD', 'size' => 16, 'slug' => 'md' ),
            array( 'name' => __( 'LG', 'tiny-house' ), 'shortName' => 'LG', 'size' => 20, 'slug' => 'lg' ),
            array( 'name' => __( 'XL', 'tiny-house' ), 'shortName' => 'XL', 'size' => 28, 'slug' => 'xl' ),
        ) );
        add_theme_support( 'editor-color-palette', array(
            array( 'name' => __( 'Brand Teal', 'tiny-house' ), 'slug' => 'brand-primary', 'color' => 'hsl(193, 95%, 45%)' ),
            array( 'name' => __( 'Noir', 'tiny-house' ), 'slug' => 'noir', 'color' => '#0f172a' ),
            array( 'name' => __( 'Slate', 'tiny-house' ), 'slug' => 'slate', 'color' => '#334155' ),
            array( 'name' => __( 'Snow', 'tiny-house' ), 'slug' => 'snow', 'color' => '#f8fafc' ),
            array( 'name' => __( 'Accent Violet', 'tiny-house' ), 'slug' => 'accent', 'color' => '#7c3aed' ),
        ) );

        register_nav_menus( array(
            'primary' => __( 'Primary Menu', 'tiny-house' ),
            'footer'  => __( 'Footer Menu', 'tiny-house' ),
            'mobile'  => __( 'Mobile Menu', 'tiny-house' ),
        ) );

        add_image_size( 'tiny-house-featured', 1600, 900, true );
        add_image_size( 'tiny-house-card', 960, 540, true );
        add_image_size( 'tiny-house-portrait', 600, 800, true );
    }
}
add_action( 'after_setup_theme', 'tiny_house_setup' );

function tiny_house_content_width() {
    $GLOBALS['content_width'] = 1300;
}
add_action( 'after_setup_theme', 'tiny_house_content_width', 0 );

function tiny_house_widgets_init() {
    $shared_args = array(
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<p class="widget-title">',
        'after_title'   => '</p>',
    );

    register_sidebar( array_merge( $shared_args, array(
        'name'        => __( 'Primary Sidebar', 'tiny-house' ),
        'id'          => 'sidebar-1',
        'description' => __( 'Main sidebar displayed on articles and archives.', 'tiny-house' ),
    ) ) );

    register_sidebar( array_merge( $shared_args, array(
        'name'        => __( 'Footer Column One', 'tiny-house' ),
        'id'          => 'footer-1',
        'description' => __( 'First footer column.', 'tiny-house' ),
    ) ) );

    register_sidebar( array_merge( $shared_args, array(
        'name'        => __( 'Footer Column Two', 'tiny-house' ),
        'id'          => 'footer-2',
        'description' => __( 'Second footer column.', 'tiny-house' ),
    ) ) );

    register_sidebar( array_merge( $shared_args, array(
        'name'        => __( 'Footer Column Three', 'tiny-house' ),
        'id'          => 'footer-3',
        'description' => __( 'Third footer column.', 'tiny-house' ),
    ) ) );
}
add_action( 'widgets_init', 'tiny_house_widgets_init' );

function tiny_house_enqueue_assets() {
	$style_deps = array();
	wp_enqueue_style( 'tiny-house-style', get_stylesheet_uri(), $style_deps, TINY_HOUSE_VERSION );

	$critical_css = '.site-header{backface-visibility:hidden}.back-to-top{display:grid}';
	wp_add_inline_style( 'tiny-house-style', $critical_css );

	wp_enqueue_script( 'tiny-house-theme', TINY_HOUSE_URI . '/assets/js/theme.js', array(), TINY_HOUSE_VERSION, true );
	wp_script_add_data( 'tiny-house-theme', 'defer', true );

	wp_localize_script( 'tiny-house-theme', 'tinyHouseData', array(
		'restUrl'        => esc_url_raw( rest_url( 'tiny-house/v1/search' ) ),
		'nonce'          => wp_create_nonce( 'wp_rest' ),
		'siteName'       => get_bloginfo( 'name' ),
		'serviceWorker'  => esc_url( TINY_HOUSE_URI . '/service-worker.js' ),
		'pwaAssets'      => array(
			'icon'    => esc_url( TINY_HOUSE_URI . '/assets/images/pwa-icon.svg' ),
			'offline' => esc_url( home_url( '/offline/' ) ),
		),
		'labels'         => array(
			'searchPlaceholder' => __( 'Search Tiny House experiences…', 'tiny-house' ),
			'loading'            => __( 'Loading…', 'tiny-house' ),
		),
	) );
}
add_action( 'wp_enqueue_scripts', 'tiny_house_enqueue_assets' );

function tiny_house_editor_assets() {
    wp_enqueue_style( 'tiny-house-editor', TINY_HOUSE_URI . '/assets/css/editor.css', array(), TINY_HOUSE_VERSION );
}
add_action( 'enqueue_block_editor_assets', 'tiny_house_editor_assets' );

function tiny_house_preload_fonts() {
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />';
    echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" as="style" />';
}
add_action( 'wp_head', 'tiny_house_preload_fonts', 1 );

function tiny_house_meta_tags() {
    if ( is_singular() ) {
        global $post;
        $description = get_the_excerpt( $post );
    } elseif ( is_category() ) {
        $description = strip_tags( category_description() );
    } else {
        $description = get_bloginfo( 'description' );
    }

    $description = wp_trim_words( $description, 40, '' );
    $description = esc_attr( $description );
    $title       = wp_get_document_title();
    $canonical   = esc_url( get_permalink() );
    $site_name   = get_bloginfo( 'name' );
    $logo_id     = get_theme_mod( 'custom_logo' );
    $logo        = $logo_id ? wp_get_attachment_image_src( $logo_id, 'full' ) : false;

    echo '<meta name="description" content="' . $description . '" />';
    echo '<link rel="canonical" href="' . $canonical . '" />';
    echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />';
    echo '<meta property="og:description" content="' . $description . '" />';
    echo '<meta property="og:url" content="' . $canonical . '" />';
    echo '<meta property="og:site_name" content="' . esc_attr( $site_name ) . '" />';
    echo '<meta property="og:type" content="' . ( is_singular() ? 'article' : 'website' ) . '" />';

    if ( $logo ) {
        echo '<meta property="og:image" content="' . esc_url( $logo[0] ) . '" />';
        echo '<meta name="twitter:image" content="' . esc_url( $logo[0] ) . '" />';
    }

    echo '<meta name="twitter:card" content="summary_large_image" />';
    echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />';
    echo '<meta name="twitter:description" content="' . $description . '" />';

    if ( is_singular() ) {
        $article_tags = wp_json_encode( wp_get_post_tags( get_the_ID(), array( 'fields' => 'names' ) ) );
        echo '<meta property="article:tag" content="' . esc_attr( $article_tags ) . '" />';
        if ( has_post_thumbnail() ) {
            $image = wp_get_attachment_image_src( get_post_thumbnail_id(), 'full' );
            echo '<meta property="og:image" content="' . esc_url( $image[0] ) . '" />';
            echo '<meta property="og:image:width" content="' . intval( $image[1] ) . '" />';
            echo '<meta property="og:image:height" content="' . intval( $image[2] ) . '" />';
        }
    }
}
add_action( 'wp_head', 'tiny_house_meta_tags', 3 );

function tiny_house_schema_markup() {
    $data = array(
        '@context'  => 'https://schema.org',
        '@graph'    => array(),
    );

    $site_url = get_home_url();
    $logo_id  = get_theme_mod( 'custom_logo' );
    $logo     = $logo_id ? wp_get_attachment_image_url( $logo_id, 'full' ) : ''; 

    $data['@graph'][] = array(
        '@type'        => 'Organization',
        '@id'          => $site_url . '#organization',
        'name'         => get_bloginfo( 'name' ),
        'url'          => $site_url,
        'logo'         => $logo,
        'sameAs'       => array_filter( array(
            get_theme_mod( 'tiny_house_social_twitter' ),
            get_theme_mod( 'tiny_house_social_instagram' ),
            get_theme_mod( 'tiny_house_social_youtube' ),
        ) ),
    );

    $data['@graph'][] = array(
        '@type'        => 'WebSite',
        '@id'          => $site_url . '#website',
        'url'          => $site_url,
        'name'         => get_bloginfo( 'name' ),
        'description'  => get_bloginfo( 'description' ),
        'publisher'    => array( '@id' => $site_url . '#organization' ),
        'inLanguage'   => get_bloginfo( 'language' ),
        'potentialAction' => array(
            '@type'       => 'SearchAction',
            'target'      => $site_url . '?s={search_term_string}',
            'query-input' => 'required name=search_term_string',
        ),
    );

    if ( is_front_page() ) {
        $data['@graph'][] = array(
            '@type' => 'CollectionPage',
            '@id'   => $site_url . '#webpage',
            'name' => get_bloginfo( 'name' ),
            'isPartOf' => array( '@id' => $site_url . '#website' ),
            'about'    => get_bloginfo( 'description' ),
        );
    }

    if ( is_single() ) {
        global $post;
        $author_id = $post->post_author;
        $author    = array(
            '@type' => 'Person',
            '@id'   => $site_url . '#/schema/person/' . $author_id,
            'name'  => get_the_author_meta( 'display_name', $author_id ),
            'url'   => get_author_posts_url( $author_id ),
        );

        $data['@graph'][] = $author;

        $featured_image = get_the_post_thumbnail_url( $post, 'full' );
        $article_data   = array(
            '@type'            => 'Article',
            '@id'              => get_permalink( $post->ID ) . '#article',
            'headline'         => get_the_title( $post ),
            'description'      => wp_strip_all_tags( get_the_excerpt( $post ) ),
            'author'           => array( '@id' => $author['@id'] ),
            'datePublished'    => get_the_date( DATE_W3C, $post ),
            'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
            'isPartOf'         => array( '@id' => $site_url . '#website' ),
            'publisher'        => array( '@id' => $site_url . '#organization' ),
            'mainEntityOfPage' => array( '@id' => get_permalink( $post->ID ) ),
            'wordCount'        => str_word_count( wp_strip_all_tags( $post->post_content ) ),
        );

        if ( $featured_image ) {
            $article_data['image'] = array(
                '@type'  => 'ImageObject',
                'url'    => $featured_image,
            );
        }

        $categories = wp_get_post_terms( $post->ID, 'category', array( 'fields' => 'names' ) );
        if ( $categories ) {
            $article_data['articleSection'] = $categories;
        }

        $data['@graph'][] = $article_data;
    }

    if ( is_page() ) {
        $data['@graph'][] = array(
            '@type'            => 'WebPage',
            '@id'              => get_permalink() . '#webpage',
            'name'             => get_the_title(),
            'isPartOf'         => array( '@id' => $site_url . '#website' ),
            'datePublished'    => get_post_time( DATE_W3C ),
            'dateModified'     => get_post_modified_time( DATE_W3C ),
        );
    }

    if ( is_page_template( 'front-page.php' ) || is_front_page() ) {
        $faq_items = tiny_house_get_faq_items();
        if ( $faq_items ) {
            $faq_schema = array(
                '@type' => 'FAQPage',
                'mainEntity' => array(),
            );

            foreach ( $faq_items as $faq ) {
                $faq_schema['mainEntity'][] = array(
                    '@type' => 'Question',
                    'name'  => wp_strip_all_tags( $faq['question'] ),
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => wp_kses_post( $faq['answer'] ),
                    ),
                );
            }

            $data['@graph'][] = $faq_schema;
        }
    }

    echo '<script type="application/ld+json">' . wp_json_encode( $data ) . '</script>';
}
add_action( 'wp_head', 'tiny_house_schema_markup', 20 );

function tiny_house_register_rest_routes() {
    register_rest_route(
        'tiny-house/v1',
        '/search',
        array(
            'permission_callback' => '__return_true',
            'args'                => array(
                'q' => array(
                    'required' => true,
                    'type'     => 'string',
                ),
            ),
            'callback'            => function ( WP_REST_Request $request ) {
                $query = new WP_Query( array(
                    's'              => sanitize_text_field( $request->get_param( 'q' ) ),
                    'posts_per_page'  => 6,
                    'post_status'     => 'publish',
                    'fields'          => 'ids',
                ) );

                $results = array();
                foreach ( $query->posts as $post_id ) {
                    $results[] = array(
                        'id'      => $post_id,
                        'title'   => get_the_title( $post_id ),
                        'url'     => get_permalink( $post_id ),
                        'excerpt' => wp_trim_words( get_post_field( 'post_content', $post_id ), 16 ),
                        'image'   => get_the_post_thumbnail_url( $post_id, 'tiny-house-card' ),
                    );
                }

                return rest_ensure_response( $results );
            },
            'methods'             => WP_REST_Server::READABLE,
        )
    );
}
add_action( 'rest_api_init', 'tiny_house_register_rest_routes' );

function tiny_house_table_of_contents( $content ) {
    if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
        return $content;
    }

    libxml_use_internal_errors( true );
    $dom = new DOMDocument();
    $dom->loadHTML( '<?xml encoding="utf-8" ?>' . $content );
    $xpath = new DOMXPath( $dom );
    $headings = $xpath->query( '//h2 | //h3' );

    if ( 0 === $headings->length ) {
        return $content;
    }

    $toc_items = array();
    foreach ( $headings as $heading ) {
        $level   = strtolower( $heading->nodeName );
        $text    = trim( $heading->textContent );
        $slug    = sanitize_title( $text );
        $id_attr = $heading->getAttribute( 'id' );

        if ( ! $id_attr ) {
            $heading->setAttribute( 'id', $slug );
        }

        $toc_items[] = sprintf( '<li class="toc-%1$s"><a href="#%2$s">%3$s</a></li>', esc_attr( $level ), esc_attr( $slug ), esc_html( $text ) );
    }

    $toc_markup = '<div class="table-of-contents" id="article-toc"><p class="table-of-contents__title">' . esc_html__( 'On this page', 'tiny-house' ) . '</p><ol>' . implode( '', $toc_items ) . '</ol></div>';
    $body        = $dom->getElementsByTagName( 'body' )->item( 0 );
    $content     = '';
    foreach ( $body->childNodes as $child ) {
        $content .= $dom->saveHTML( $child );
    }

    return $toc_markup . $content;
}
add_filter( 'the_content', 'tiny_house_table_of_contents', 9 );

function tiny_house_first_paragraph_drop_cap( $content ) {
    if ( ! is_singular( 'post' ) || ! in_the_loop() ) {
        return $content;
    }

    $paragraph_open = strpos( $content, '<p>' );
    if ( false !== $paragraph_open ) {
        $content = substr_replace( $content, '<p class="drop-cap">', $paragraph_open, 3 );
    }

    return $content;
}
add_filter( 'the_content', 'tiny_house_first_paragraph_drop_cap', 10 );

function tiny_house_get_reading_time( $post_id = null ) {
    $post_id   = $post_id ?: get_the_ID();
    $content   = get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( wp_strip_all_tags( $content ) );
    $minutes    = ceil( $word_count / 225 );

    return max( 1, $minutes );
}

function tiny_house_get_related_posts( $post_id = null, $limit = 4 ) {
    $post_id = $post_id ?: get_the_ID();
    $tags    = wp_get_post_tags( $post_id, array( 'fields' => 'ids' ) );

    $args = array(
        'post__not_in'        => array( $post_id ),
        'posts_per_page'      => $limit,
        'ignore_sticky_posts' => 1,
    );

    if ( $tags ) {
        $args['tag__in'] = $tags;
    } else {
        $category = wp_get_post_terms( $post_id, 'category', array( 'fields' => 'ids' ) );
        if ( $category ) {
            $args['category__in'] = $category;
        }
    }

    return new WP_Query( $args );
}

function tiny_house_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    $items = array(
        array(
            'url'   => home_url(),
            'label' => __( 'Home', 'tiny-house' ),
        ),
    );

    if ( is_category() || is_single() ) {
        $category = get_the_category();
        if ( $category ) {
            $primary = $category[0];
            $ancestors = array_reverse( get_ancestors( $primary->term_id, 'category' ) );
            foreach ( $ancestors as $ancestor_id ) {
                $ancestor = get_category( $ancestor_id );
                $items[]  = array(
                    'url'   => get_category_link( $ancestor ),
                    'label' => $ancestor->name,
                );
            }
            $items[] = array(
                'url'   => get_category_link( $primary ),
                'label' => $primary->name,
            );
        }
        if ( is_single() ) {
            $items[] = array(
                'url'   => get_permalink(),
                'label' => get_the_title(),
            );
        }
    } elseif ( is_page() ) {
        global $post;
        if ( $post->post_parent ) {
            $parents = array_reverse( get_post_ancestors( $post ) );
            foreach ( $parents as $parent ) {
                $items[] = array(
                    'url'   => get_permalink( $parent ),
                    'label' => get_the_title( $parent ),
                );
            }
        }
        $items[] = array(
            'url'   => get_permalink(),
            'label' => get_the_title(),
        );
    }

    printf( '<ol class="breadcrumb" itemscope itemtype="https://schema.org/BreadcrumbList">' );
    foreach ( $items as $index => $item ) {
        printf(
            '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem"><a itemprop="item" href="%1$s"><span itemprop="name">%2$s</span></a><meta itemprop="position" content="%3$d" /></li>',
            esc_url( $item['url'] ),
            esc_html( $item['label'] ),
            $index + 1
        );
    }
    echo '</ol>';
}

function tiny_house_search_form( $form ) {
    $form = '<form role="search" method="get" class="search-form" action="' . esc_url( home_url( '/' ) ) . '">
        <label for="search-form-1" class="screen-reader-text">' . esc_html__( 'Search for:', 'tiny-house' ) . '</label>
        <input type="search" id="search-form-1" class="search-field" placeholder="' . esc_attr__( 'Search Tiny House…', 'tiny-house' ) . '" value="' . get_search_query() . '" name="s" />
        <button type="submit" class="search-submit" aria-label="' . esc_attr__( 'Submit search', 'tiny-house' ) . '">
            <span aria-hidden="true">&#x1F50D;</span>
        </button>
    </form>';

    return $form;
}
add_filter( 'get_search_form', 'tiny_house_search_form' );


function tiny_house_send_headers() {
    header( 'Permissions-Policy: interest-cohort=()' );
    header( 'X-Content-Type-Options: nosniff' );
    header( 'X-Frame-Options: SAMEORIGIN' );
}
add_action( 'send_headers', 'tiny_house_send_headers' );

function tiny_house_query_vars( $vars ) {
    $vars[] = 'tiny_house_layout';
    return $vars;
}
add_filter( 'query_vars', 'tiny_house_query_vars' );

function tiny_house_get_faq_items() {
    return array(
        array(
            'question' => __( 'What makes Tiny House travel unique?', 'tiny-house' ),
            'answer'   => __( 'Discover minimalist getaways crafted for immersive nature experiences with curated itineraries, mindful amenities, and sustainable materials.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'How do I prepare for a Tiny House stay?', 'tiny-house' ),
            'answer'   => __( 'Pack light, embrace flexible schedules, and explore our packing checklist for seasonal essentials and digital detox inspiration.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'Can families enjoy Tiny House adventures?', 'tiny-house' ),
            'answer'   => __( 'Absolutely. We highlight layouts with hidden storage, modular sleeping zones, and outdoor extensions perfect for curious travelers of all ages.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'Are Tiny Houses eco-friendly?', 'tiny-house' ),
            'answer'   => __( 'Each feature explores renewable energy systems, water conservation strategies, and planet-positive partnerships certified for sustainability.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'What destinations are featured?', 'tiny-house' ),
            'answer'   => __( 'From coastal hideaways to forest retreats, our curated guides include GPS coordinates, trail maps, and nearby artisan experiences.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'How often is content updated?', 'tiny-house' ),
            'answer'   => __( 'Fresh itineraries, design inspiration, and travel intel arrive weekly, highlighting trending micro-stays and seasonal insights.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'Can I submit my Tiny House story?', 'tiny-house' ),
            'answer'   => __( 'Yes. Share your journey, floor plans, and lessons learned through our submission portal. Selected stories receive editorial support.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'Do you recommend Tiny House gear?', 'tiny-house' ),
            'answer'   => __( 'Explore curated gear lists covering modular furniture, compact tech, and eco-conscious essentials optimized for small-space living.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'Is there an interactive map?', 'tiny-house' ),
            'answer'   => __( 'The homepage map highlights our latest routes with offline navigation support for adventurous trailblazers.', 'tiny-house' ),
        ),
        array(
            'question' => __( 'How do I join the Tiny House community?', 'tiny-house' ),
            'answer'   => __( 'Subscribe to the newsletter, follow our live Q&A events, and join members-only micro-retreats shaped by explorers like you.', 'tiny-house' ),
        ),
    );
}

function tiny_house_customizer_register( WP_Customize_Manager $wp_customize ) {
    $wp_customize->add_section( 'tiny_house_branding', array(
        'title'    => __( 'Tiny House Theme Options', 'tiny-house' ),
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'tiny_house_accent_color', array(
        'default'           => '#38bdf8',
        'sanitize_callback' => 'sanitize_hex_color',
    ) );

    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'tiny_house_accent_color', array(
        'label'    => __( 'Accent Color', 'tiny-house' ),
        'section'  => 'tiny_house_branding',
        'settings' => 'tiny_house_accent_color',
    ) ) );

    $social_networks = array( 'twitter' => 'Twitter', 'instagram' => 'Instagram', 'youtube' => 'YouTube' );

    foreach ( $social_networks as $slug => $label ) {
        $setting = 'tiny_house_social_' . $slug;
        $wp_customize->add_setting( $setting, array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );

        $wp_customize->add_control( $setting, array(
            'label'   => sprintf( __( '%s URL', 'tiny-house' ), $label ),
            'section' => 'tiny_house_branding',
            'type'    => 'url',
        ) );
    }
}
add_action( 'customize_register', 'tiny_house_customizer_register' );

function tiny_house_customizer_css() {
    $accent = get_theme_mod( 'tiny_house_accent_color', '#38bdf8' );
    echo '<style>:root{--color-brand-400:' . esc_html( $accent ) . '}</style>';
}
add_action( 'wp_head', 'tiny_house_customizer_css', 90 );

function tiny_house_register_service_worker() {
    echo '<link rel="manifest" href="' . esc_url( TINY_HOUSE_URI . '/manifest.json' ) . '" />';
    echo '<meta name="theme-color" content="#0f172a" />';
}
add_action( 'wp_head', 'tiny_house_register_service_worker', 2 );

function tiny_house_offline_page() {
    if ( ! function_exists( 'register_block_type' ) ) {
        return;
    }
    do_action( 'tiny_house_generate_offline' );
}
add_action( 'init', 'tiny_house_offline_page' );

function tiny_house_lazy_loading_support( $value ) {
    return true;
}
add_filter( 'wp_lazy_loading_enabled', 'tiny_house_lazy_loading_support' );

function tiny_house_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
    remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
}
add_action( 'init', 'tiny_house_disable_emojis' );

function tiny_house_enable_svg_upload( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter( 'upload_mimes', 'tiny_house_enable_svg_upload' );

function tiny_house_add_filters_to_images( $attr ) {
    $attr['loading'] = 'lazy';
    if ( empty( $attr['alt'] ) ) {
        $attr['alt'] = get_bloginfo( 'name' ) . ' image';
    }
    return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'tiny_house_add_filters_to_images' );

function tiny_house_register_required_pages() {
    if ( ! get_page_by_path( 'offline' ) ) {
        wp_insert_post( array(
            'post_title'   => __( 'Offline', 'tiny-house' ),
            'post_name'    => 'offline',
            'post_status'  => 'publish',
            'post_type'    => 'page',
            'post_content' => __( 'You seem to be offline. Explore saved Tiny House journeys and return once you reconnect.', 'tiny-house' ),
        ) );
    }
}
add_action( 'after_switch_theme', 'tiny_house_register_required_pages' );

function tiny_house_filter_excerpt_length( $length ) {
    return 26;
}
add_filter( 'excerpt_length', 'tiny_house_filter_excerpt_length', 999 );

function tiny_house_filter_excerpt_more( $more ) {
    return '&hellip;';
}
add_filter( 'excerpt_more', 'tiny_house_filter_excerpt_more' );

function tiny_house_perf_headers() {
    header( 'Cache-Control: public, max-age=600' );
}
add_action( 'template_redirect', 'tiny_house_perf_headers' );
