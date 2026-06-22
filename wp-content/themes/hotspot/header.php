<?php

/**
 * The template for displaying site header
 *
 * @package ThemeName
 */

if (!defined('ABSPATH')) {
    header('Status: 403 Forbidden');
    header('HTTP/1.1 403 Forbidden');
    exit;
}
?>
<!DOCTYPE html>
<html <?php language_attributes() ?> class="no-js">
<head>
    <meta charset="<?php bloginfo('charset') ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2" />
    <!-- <meta name="theme-color" content="#7b0a2e"/> -->
    <link rel="profile" href="http://gmpg.org/xfn/11" />
    <link rel="pingback" href="<?php bloginfo('pingback_url') ?>" />
    <?php wp_head(); ?>
</head>
<body <?php body_class() ?>>
<?php wp_body_open(); ?>
    <div class="wrapper">
        <a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'textdomain'); ?></a>
        <?php $brand_logo = get_field( 'brand_logo','option' );

        echo '<header class="main-header">
            <div class="container d-flex justify-content-between align-items-center flex-nowrap">';
                // Main Logo
                if ( $brand_logo ) {
                    $default_logo_width  = 147;
                    $default_logo_height = 30;

                    $mime_type = isset( $brand_logo['mime_type'] ) ? $brand_logo['mime_type'] : '';

                    if ( 0 === strpos( $mime_type, 'image/svg' ) ) {
                        $logo_width  = $default_logo_width;
                        $logo_height = $default_logo_height;
                    } else {
                        $logo_width  = ( isset( $brand_logo['width'] ) && $brand_logo['width'] > 0 ) ? $brand_logo['width'] : $default_logo_width;
                        $logo_height = ( isset( $brand_logo['height'] ) && $brand_logo['height'] > 0 ) ? $brand_logo['height'] : $default_logo_height;
                    }

                    printf(
                        '<a href="%1$s" class="brand"><img class="no-lazy" src="%2$s" alt="%3$s" width="%4$d" height="%5$d" loading="eager"></a>',
                        esc_url( home_url( '/' ) ),
                        esc_url( $brand_logo['url'] ),
                        esc_attr( get_bloginfo( 'name' ) ),
                        esc_attr( $logo_width ),
                        esc_attr( $logo_height )
                    );
                }

                echo '<div class="nav-menu d-flex justify-content-end align-items-center flex-nowrap">';
                    // Main Navigation
                    if (has_nav_menu('menu-1')) {
                        echo'<div class="navigation">
                            <nav class="d-flex justify-content-end align-items-center flex-nowrap">';
                                wp_nav_menu(array('theme_location' => 'menu-1','container' => 'ul'));
                            echo'</nav>
                        </div>';
                    }
                    // echo '<a href="#" class="btn">Button</a>';
                    if ( has_nav_menu('menu-1') ) {
                        echo'<!-- Hamburger -->
                        <a href="javascript:;" class="hamburger" role="button" aria-label="Hamburger"><span></span></a>';
                    }
                echo '</div>
            </div>';

            if (has_nav_menu('menu-1')) {
                echo '<!-- Device menu -->
                <div class="mbnav d-md-none">
                    <div class="mbnav__backdrop"></div>
                    <div class="mbnav__state" data-clickable="true">
                        <!--  main responsive menu -->
                        <div class="mbnav__inner">';
                            wp_nav_menu(array('theme_location' => 'menu-1','container' => 'ul'));
                        echo'</div>
                    </div>
                </div>';
            }
        echo '</header>';
