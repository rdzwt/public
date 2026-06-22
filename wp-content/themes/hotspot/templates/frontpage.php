<?php

/**
 * Template Name: Front Page
 *
 * @package ThemeName
 */

if (!defined('ABSPATH')) {
    header('Status: 403 Forbidden');
    header('HTTP/1.1 403 Forbidden');
    exit;
}

get_header();
?>

<main class="main-content" id="main_content" role="main">

    <?php if (have_posts()) :
        // Start the Loop.
        while (have_posts()) :
            the_post();

            the_content();

        endwhile;
    endif; ?>
<?php
get_footer();
