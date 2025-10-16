<?php
/**
 * Header template
 *
 * @package Tiny_House
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="no-js">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#site-content"><?php esc_html_e( 'Skip to content', 'tiny-house' ); ?></a>
<div class="progress-bar" aria-hidden="true"><div class="progress-bar__indicator"></div></div>
<header id="masthead" class="site-header" data-component="header" itemscope itemtype="https://schema.org/WPHeader">
    <div class="container site-header__inner">
        <div class="branding" itemscope itemtype="https://schema.org/Brand">
            <?php if ( has_custom_logo() ) : ?>
                <div class="branding__logo" itemprop="logo"><?php the_custom_logo(); ?></div>
            <?php else : ?>
                <a class="branding__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" itemprop="url" aria-label="<?php esc_attr_e( 'Back to homepage', 'tiny-house' ); ?>">
                    <span><?php echo esc_html( substr( get_bloginfo( 'name' ), 0, 2 ) ); ?></span>
                </a>
            <?php endif; ?>
            <div class="branding__text">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="branding__title" rel="home" itemprop="name"><?php bloginfo( 'name' ); ?></a>
                <span class="branding__subtitle"><?php bloginfo( 'description' ); ?></span>
            </div>
        </div>
        <nav class="primary-navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'tiny-house' ); ?>" role="navigation" itemscope itemtype="https://schema.org/SiteNavigationElement">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => false,
                )
            );
            ?>
        </nav>
        <div class="header-actions">
            <button class="theme-toggle" type="button" aria-pressed="false" aria-label="<?php esc_attr_e( 'Toggle color mode', 'tiny-house' ); ?>">
                <span class="theme-toggle__icon" aria-hidden="true"></span>
            </button>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="<?php esc_attr_e( 'Open menu', 'tiny-house' ); ?>">
                <span class="menu-toggle__bars" aria-hidden="true"></span>
            </button>
        </div>
    </div>
    <div class="mobile-menu" id="mobile-menu" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'tiny-house' ); ?>">
        <?php get_search_form(); ?>
        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'mobile',
                'menu_class'     => 'mobile-menu__list',
                'container'      => false,
                'fallback_cb'    => '__return_false',
            )
        );
        ?>
    </div>
</header>
<div id="site-content" class="site-content container container--wide">
