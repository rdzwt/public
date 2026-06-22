<?php

/**
 * The template for displaying archive pages.
 *
 * @package ThemeName
 */

if (!defined('ABSPATH')) {
    header('Status: 403 Forbidden');
    header('HTTP/1.1 403 Forbidden');
    exit;
}

get_header();
echo '<main class="main-content" id="main_content" role="main">';
    // Display archive title and description
    echo "<h1>" . get_the_archive_title() . "</h1>";
    echo "<p>" . get_the_archive_description() . "</p>";
    // Load the archive posts and category filter
    echo mytheme_archive_post();
get_footer();
