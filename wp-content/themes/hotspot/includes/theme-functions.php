<?php

/**
 * Load the theme functions.
 */

if (!defined('ABSPATH')) {
    header('Status: 403 Forbidden');
    header('HTTP/1.1 403 Forbidden');
    exit;
}

/**
 * Placeholder image.
 */
function placeholder_banner($title = 'Banner')
{
    $placeholder_url = get_template_directory_uri() . '/assets/images/placeholder-banner.jpg';
    return '<img src="' . esc_url($placeholder_url) . '" alt="' . esc_attr($title) . '">';
}

/**
 * SVG image.
 *
 * * @param int $attachment_id  The image attachment ID.
 */
function acf_svg($attachment_id)
{
    $file_path = get_attached_file($attachment_id);

    if (! $file_path || ! file_exists($file_path)) {
        return '';
    }

    $mime = mime_content_type($file_path);
    if (strpos($mime, 'svg') !== false) {
        return file_get_contents($file_path);
    }

    return '';

    /**
     * Example Usage
     * echo acf_svg( $attachment_id );
     */
}

/**
 * Entry banner.
 */
function entry_banner()
{
    if (is_singular()) {
        $banner_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
        $title = get_the_title();
    } elseif (is_category()) {
        $banner_image = '';
        $title = single_cat_title('', false);
    } elseif (is_tag()) {
        $banner_image = '';
        $title = single_tag_title('', false);
    } elseif (is_post_type_archive()) {
        $banner_image = '';
        $title = post_type_archive_title('', false);
    } elseif (is_archive()) {
        $banner_image = '';
        $title = get_the_archive_title();
    } elseif (is_home()) {
        $banner_image = '';
        $title = get_the_title(get_option('page_for_posts'));
    } elseif (is_search()) {
        $banner_image = '';
        $title = 'Search Results for: ' . get_search_query();
    } elseif (is_404()) {
        $banner_image = '';
        $title = 'Page Not Found';
    } else {
        $banner_image = '';
        $title = get_the_title();
    }

    echo '<section class="entry-banner">';

    if (!empty($banner_image)) {
        echo '<img src="' . esc_url($banner_image) . '" alt="' . esc_attr($title) . '">';
    } else {
        echo placeholder_banner($title);
    }

        echo '<div class="entry-header">';
            echo '<h1 class="entry-title">' . esc_html($title) . '</h1>';
        echo '</div>';
    echo '</section>';

    /**
     * Example Usage
     * echo hero_innerbanner();
     */
}

/**
 * Generate an accessible ACF link with fallback title.
 *
 * @param array  $link        The ACF link array.
 * @param string $link_class  Additional CSS classes for styling.
 * @return string             HTML anchor tag or empty string.
 */
function acf_link($link, $link_class = '')
{
    if (! is_array($link) || empty($link['url'])) {
        return ''; // Return empty string if the link is invalid.
    }

    // Extract link values.
    $link_url    = esc_url($link['url']);
    $link_title  = ! empty($link['title']) ? esc_html($link['title']) : __('Read More', 'textdomain' ); // Fallback title.
    $link_target = ! empty($link['target']) ? '_blank' : '_self';
    $rel_attr    = ('_blank' === $link_target) ? 'noopener noreferrer' : 'nofollow';
    $link_class  = esc_attr($link_class ? $link_class : 'btn');

    // Return formatted accessible link.
    return sprintf(
        '<a class="%s" href="%s" target="%s" rel="%s" aria-label="%s">%s</a>',
        $link_class,
        $link_url,
        esc_attr($link_target),
        esc_attr($rel_attr),
        esc_attr($link_title), // `aria-label` improves accessibility.
        $link_title
    );
    /**
     * Example Usage
     * echo acf_link( $link, 'custom-button' );
     */
}

/**
 * Optimized function for rendering an ACF image using Image ID.
 *
 * @param int    $image_id   The image attachment ID.
 * @param string $size       Image size ('full', 'medium_large', etc.).
 * @param string $class      Additional CSS classes.
 * @return string            HTML img tag or empty string.
 */
function acf_image($image_id, $size = 'full', $class = '', $loading = 'lazy', $fetchpriority = '')
{
    if (empty($image_id)) {
        return ''; // Return empty string if image ID is not valid.
    }

    // Get image attributes.
    $image_url  = wp_get_attachment_image_url($image_id, $size);
    $image_alt  = get_post_meta($image_id, '_wp_attachment_image_alt', true);
    $image_alt  = ! empty($image_alt) ? esc_attr($image_alt) : esc_attr(get_the_title()) . ' Image';
    $srcset     = wp_get_attachment_image_srcset($image_id, $size);
    $meta       = wp_get_attachment_metadata($image_id);
    $width      = (is_array($meta) && isset($meta['width'])) ? $meta['width'] : '';
    $height     = (is_array($meta) && isset($meta['height'])) ? $meta['height'] : '';

    // Return optimized image tag.
    return sprintf(
        '<img src="%s" srcset="%s" alt="%s" class="%s" loading="%s" decoding="async" width="%s" height="%s"%s>',
        esc_url($image_url),
        esc_attr($srcset),
        $image_alt,
        esc_attr($class),
        esc_attr($loading), // Set loading attribute dynamically based on the passed value.
        esc_attr($width),
        esc_attr($height),
        $fetchpriority ? ' fetchpriority="' . esc_attr($fetchpriority) . '"' : ''
    );
    /**
     * Example Usage
     * echo acf_image( $image_id, 'full', 'banner-image', 'eager' );
     * This will override the default "lazy" with "eager".
     * Add 'fetchpriority="high"' into the sprintf format
     */
}

/**
 * Trim text to a specific word count.
 *
 * @param string $text   The text to trim.
 * @param int    $limit  The word limit.
 * @return string        Trimmed text.
 */
function trim_excerpt($text, $limit = 55)
{
    if (str_word_count($text, 0) > $limit) {
        $words = str_word_count($text, 2);
        $pos   = array_keys($words);
        $text  = substr($text, 0, $pos[$limit]) . '...';
    }
    return esc_html($text);
}

function mytheme_archive_post()
{
    ob_start();

    // Display search heading and search form
    echo "<div>" . esc_html__('Search', 'textdomain' ) . "</div>";

    get_search_form();

    // Fetch categories excluding 'Uncategorized'
    $categories = get_categories(
        array(
            'exclude' => 1 // Replace 1 with the actual ID of "Uncategorized" if different
        )
    );

    // Display category dropdown if categories exist
    if (!empty($categories)) {
        echo "<div>" . esc_html__('Filter by Category', 'textdomain' ) . "</div>";
        echo "
        <select name='postcategory' id='postcategory'>
            <option value=''>" . esc_html__('Select Category', 'textdomain' ) . "</option>";
        foreach ($categories as $category) {
            echo '<option value="' . esc_attr($category->slug) . '">' . esc_html($category->name) . '</option>';
        }
        echo "</select>";
    }

    // Loading indicator for AJAX requests
    echo "
    <div class='loading' style='display:none;'>" . esc_html__('Loading...', 'textdomain' ) . "</div>
    <div class='blog-listing'>";

    // Check if there are posts available
    if (have_posts()) :
        while (have_posts()) :
            the_post();
            echo '
            <article>
                <h2><a href="' . esc_url(get_the_permalink()) . '">' . esc_html(get_the_title()) . '</a></h2>
                <p>' . esc_html(get_the_excerpt()) . '</p>
            </article>';
        endwhile;

        // Pagination Section
        echo "<div class='pagination'>";

        global $wp_query;
        $big = 999999999; // Need an unlikely integer to replace with the actual page number
        echo paginate_links(array (
            'base'      => str_replace($big, '%#%', esc_url(get_pagenum_link($big))), // Base URL format
            'format'    => '?paged=%#%', // Pagination format
            'current'   => max(1, get_query_var('paged')), // Current page number
            'total'     => $wp_query->max_num_pages, // Total number of pages
            'mid_size'  => 2, // Number of pagination links to show around the current page
            'end_size'  => 1, // Number of pagination links to show at the beginning and end
            'prev_next' => false, // Removes "Prev" and "Next" links
        ));

        echo "</div>"; // End of pagination
    else :
        // Display message if no posts are found
        echo "<p>" . esc_html__('No posts found.', 'textdomain' ) . "</p>";
    endif;

    echo "</div>"; // End of blog listing container

    // Reset post data after custom query
    wp_reset_postdata();

    // Return the buffered content
    return ob_get_clean();
}

/**
 * Splits a given statistic string into three parts: prefix, number, and suffix.
 *
 * Handles currency symbols, percentages, multipliers (K, M, B), and arbitrary suffixes.
 *
 * @param string $statistic The statistic string to split.
 * @return array {
 *     @type string $prefix Prefix before the number (e.g., '$').
 *     @type string $number Numeric portion (e.g., '1,234.56').
 *     @type string $suffix Suffix after the number (e.g., '%', 'M', ' people').
 * }
 */
function split_statistic( $statistic ) {
    $prefix = '';
    $number = '';
    $suffix = '';

    // Improved regex to match:
    // 1. Optional prefix: non-digit characters (e.g., "$", "Approx. ")
    // 2. Main number: digits with optional commas and decimal
    // 3. Optional suffix: e.g., "%", "M", " people"
    if ( preg_match( '/^([^\d\-+.,]*?)?([\-+]?[0-9]{1,3}(?:,[0-9]{3})*(?:\.\d+)?|\d+(?:\.\d+)?)(.*)?$/u', trim( $statistic ), $matches ) ) {
        $prefix = isset( $matches[1] ) ? trim( $matches[1] ) : '';
        $number = isset( $matches[2] ) ? trim( $matches[2] ) : '';
        $suffix = isset( $matches[3] ) ? trim( $matches[3] ) : '';
    }

    return [
        'prefix' => $prefix,
        'number' => $number,
        'suffix' => $suffix,
    ];
}

/**
 * Render ACF block preview image in the editor with lazy loading and alt text.
 *
 * This function displays a preview image for an ACF block in the WordPress admin
 * editor when a preview image URL is provided in the block's data. It includes
 * lazy loading for better performance and an alt text for accessibility.
 *
 * @param array $block Block settings and attributes.
 * @return void
 */
function render_acf_block_preview( $block ) {
	if ( is_admin() && !empty( $block['data']['preview_image'] ) ) {
		$preview_image_url = esc_url( $block['data']['preview_image'] );
		$alt_text = !empty( $block['data']['preview_image_alt'] ) ? esc_attr( $block['data']['preview_image_alt'] ) : 'Preview Image';

		printf(
			'<img src="%s" alt="%s" loading="lazy" style="width:100%%;height:auto;object-fit:cover;" />',
			$preview_image_url,
			$alt_text
		);
	}
}

/**
 * Debug function to print or log an array/object.
 *
 * @param mixed $data The data to debug.
 * @param bool  $exit Optional. Stop execution after printing. Default false.
 * @param bool  $log  Optional. Log to error_log instead of printing. Default false.
 */
function printr( $data, $exit = false, $log = false ) {
    if ( $log ) {
        // Log to error_log instead of printing.
        error_log( print_r( $data, true ) );
    } else {
        echo '<pre style="background: #222; color: #0f0; padding: 10px; border-radius: 5px;">';
        print_r( $data );
        echo '</pre>';
    }

    if ( $exit ) {
        exit;
    }
    /**
     * Example Usage:
     * printr( $my_array );               // Print for debugging.
     * printr( $my_array, true );         // Print and stop execution.
     * printr( $my_array, false, true );  // Log to error_log.
     */
}

/**
 * Extracts the YouTube video ID from a given URL.
 *
 * Supports both standard and short YouTube URLs.
 *
 * @param string $link The full YouTube URL.
 * @return string|null The YouTube video ID or null if not found.
 */
function get_youtube_id( $link ) {
    $url_parts = parse_url( $link );

    if ( ! isset( $url_parts['host'] ) ) {
        return null;
    }

    // Handle https://www.youtube.com/watch?v=VIDEOID
    if ( isset( $url_parts['path'] ) && $url_parts['path'] === '/watch' && isset( $url_parts['query'] ) ) {
        parse_str( $url_parts['query'], $query_vars );
        return isset( $query_vars['v'] ) ? $query_vars['v'] : null;
    }

    // Handle https://youtu.be/VIDEOID or /embed/VIDEOID
    if ( isset( $url_parts['path'] ) ) {
        $segments = explode( '/', trim( $url_parts['path'], '/' ) );
        return end( $segments );
    }

    return null;
}

/**
 * Extracts the Vimeo video ID from a given URL.
 *
 * Supports standard Vimeo URLs and embedded video URLs.
 *
 * @param string $link The full Vimeo video URL.
 * @return string|null The Vimeo video ID, or null if not found.
 */
function get_vimeo_id( $link ) {
    $url_parts = parse_url( $link );

    if ( ! isset( $url_parts['path'] ) ) {
        return null;
    }

    // Remove leading/trailing slashes and split the path
    $segments = explode( '/', trim( $url_parts['path'], '/' ) );

    // Get the last segment which usually contains the video ID
    $last = end( $segments );

    // Remove "video" if present (e.g., /video/12345678)
    $video_id = str_replace( 'video', '', $last );

    // Make sure the remaining part is numeric
    return is_numeric( $video_id ) ? $video_id : null;
}

/**
 * Render inline video HTML.
 *
 * @param mixed  $image        Image data.
 * @param array  $video_upload Uploaded video array.
 * @param string $video_url    Video URL.
 * @param string $media_type   Media type.
 * @param string $class_name   CSS class name.
 *
 * @return string HTML output.
 */
function render_inline_media($data_video, $data_image) {
    $thumbnail = '';

    // === Self-hosted video
    if (is_array($data_video) && isset($data_video['url'])) {
        $video_url = esc_url($data_video['url']);

        // Handling image as the poster for video
        if (is_int($data_image)) {
            // Get only the URL for the image (no extra HTML)
            $thumbnail = wp_get_attachment_url($data_image);
        } elseif (is_array($data_video) && isset($data_video['sizes']['large'])) {
            // Use 'large' size as the video poster
            $thumbnail = esc_url($data_video['sizes']['large']);
        }

        // Check if the thumbnail URL is valid
        if ($thumbnail && filter_var($thumbnail, FILTER_VALIDATE_URL)) {
            // Render the <img> tag above the video if a valid image URL is found
            $thumbnail_html = '<img src="' . esc_url($thumbnail) . '" alt="Video thumbnail" class="video-thumbnail">';
        } else {
            // Otherwise, use it as the poster for the video
            $thumbnail_html = '';
        }

        // Return the image above the video (if any) followed by the video element
        return $thumbnail_html . '<video class="video-inner html5" controls muted playsinline ' . ($thumbnail_html ? 'poster="' . esc_url($thumbnail) . '"' : '') . '>
            <source src="' . $video_url . '" type="video/mp4">
        </video>';
    }

    // === External video URL handling (Vimeo, YouTube, Vidyard, Wistia)
    if (is_string($data_video)) {
        $video_url = esc_url($data_video);
        $embed_url = '';
        $fallback  = '';
        $class     = '';
        $allow     = '';

        // Handle image for external video
        if (is_int($data_image)) {
            // Fetch the image URL
            $thumbnail = wp_kses_post(acf_image($data_image, ''));
        }

        // === Vimeo
        if (str_contains($video_url, 'vimeo')) {
            $vimeo_id  = esc_attr(get_vimeo_id($video_url));
            $embed_url = 'https://player.vimeo.com/video/' . $vimeo_id . '?enablejsapi=1&rel=0&title=0&byline=0';
            $fallback  = '<img src="https://vumbnail.com/' . $vimeo_id . '.jpg" alt="Thumbnail">';
            $class     = ' vimeo';
            $allow     = 'allow="accelerometer; autoplay; encrypted-image_video_option; gyroscope;"';
        }
        // === YouTube
        elseif (str_contains($video_url, 'youtube') || str_contains($video_url, 'youtu.be')) {
            $youtube_id = esc_attr(get_youtube_id($video_url));
            $embed_url  = 'https://www.youtube.com/embed/' . $youtube_id . '?enablejsapi=1&rel=0';
            $fallback   = '<img src="https://i.ytimg.com/vi/' . $youtube_id . '/hqdefault.jpg" alt="Thumbnail">';
            $class      = ' youtube';
            $allow      = 'allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"';
        } else {
            $embed_url = $video_url;
        }
        // === Vidyard
        // elseif (str_contains($video_url, 'vidyard')) {
        //     preg_match('/vidyard\.com\/([a-zA-Z0-9]+)/', $video_url, $matches);
        //     $vidyard_id = esc_attr($matches[1] ?? '');
        //     $thumbnail = $thumbnail ?: '<img src="https://play.vidyard.com/' . $vidyard_id . '.jpg" alt="Thumbnail">';
        //     return '
        //         <div class="inline-media">
        //             ' . $thumbnail . '
        //             <div class="video-inner vidyard" data-uuid="' . $vidyard_id . '">
        //                 <img class="vidyard-player-embed"
        //                     src="https://play.vidyard.com/' . $vidyard_id . '.jpg"
        //                     data-uuid="' . $vidyard_id . '"
        //                     data-v="4"
        //                     data-type="background"
        //                     data-autoplay="!1"
        //                     data-controls="1"
        //                     data-loop="1" />
        //             </div>
        //         </div>';
        // }
        // // === Wistia
        // elseif (str_contains($video_url, 'wistia')) {
        //     $path      = parse_url($video_url, PHP_URL_PATH);
        //     $wistia_id = esc_attr(explode('-', basename($path))[0]);
        //     $embed_url = 'https://fast.wistia.net/embed/iframe/' . $wistia_id . '?autoPlay=true';
        //     $fallback  = '<img src="https://fast.wistia.net/embed/medias/' . $wistia_id . '/swatch" alt="Thumbnail">';
        // }

        // Return embedded video with the thumbnail
        if ($embed_url) {
            return  ($thumbnail ?: $fallback) . '
            <iframe class="video-inner'. $class .'" src="' . esc_url($embed_url) . '" frameborder="0" ' . $allow . ' allowfullscreen></iframe>';
        }
    }

    return '';
}

/**
 * Render popup video HTML.
 *
 * @param mixed  $image        Image data.
 * @param array  $video_upload Uploaded video array.
 * @param string $video_url    Video URL.
 * @param string $media_type   Media type.
 * @param string $class_name   CSS class name.
 *
 * @return string HTML output.
 */
function render_popup_media($data_video, $data_image, $className) {
    $video_url   = is_array($data_video) && isset($data_video['url']) ? $data_video['url'] : $data_video;
    $thumbnail   = '';
    $video_link  = '';
    $data_iframe = '';
    $aria_label  = esc_attr__('Play video', 'text-domain');
    $className   = esc_attr($className);

    // === Self-hosted video (uploaded)
    if (is_array($data_video) && isset($data_video['url'])) {
        $video_link = esc_url($data_video['url']);

        if (is_int($data_image)) {
            // Get image URL for poster (not HTML)
            $thumbnail = wp_kses_post(acf_image($data_image, ''));
        } elseif (isset($data_video['sizes']['large'])) {
            // Use 'large' size as poster if available
            $thumbnail = '<img src="' . esc_url($data_video['sizes']['large']) . '" alt="'. __('Video Thumbnail Image', 'text-domain') .'">';
        } else {
            // If no image, fallback to video itself
            $thumbnail = '<video class="video-inner" muted playsinline><source src="' . $video_link . '" type="video/mp4"></video>';
        }
    }

    // === External Video URLs
    if (is_string($data_video)) {
        $video_url = esc_url($data_video);

        if (is_int($data_image)) {
            // Fetch the image URL for poster
            $thumbnail = wp_kses_post(acf_image($data_image, ''));
        }

        if (str_contains($video_url, 'vimeo')) {
            $vimeo_id = esc_attr(get_vimeo_id($video_url));
            $video_link = 'https://vimeo.com/' . $vimeo_id;
            $thumbnail = $thumbnail ?: '<img src="https://vumbnail.com/' . $vimeo_id . '.jpg" alt="Thumbnail">';
        } elseif (str_contains($video_url, 'youtube') || str_contains($video_url, 'youtu.be')) {
            $youtube_id = esc_attr(get_youtube_id($video_url));
            $video_link = $video_url;
            $thumbnail = $thumbnail ?: '<img src="https://i.ytimg.com/vi/' . $youtube_id . '/hqdefault.jpg" alt="Thumbnail">';
        }
        // elseif (str_contains($video_url, 'vidyard')) {
        //     preg_match('/vidyard\.com\/([a-zA-Z0-9]+)/', $video_url, $matches);
        //     $vidyard_id = esc_attr($matches[1] ?? '');
        //     $video_link = $video_url . '?autoplay=1';
        //     $data_iframe = ' data-type="iframe" data-width="640" data-height="360"';
        //     $thumbnail = $thumbnail ?: '<img src="https://play.vidyard.com/' . $vidyard_id . '.jpg" alt="Thumbnail">';
        // } elseif (str_contains($video_url, 'wistia')) {
        //     $path = parse_url($video_url, PHP_URL_PATH);
        //     $wistia_id = esc_attr(explode('-', basename($path))[0]);
        //     $video_link = 'https://fast.wistia.net/embed/iframe/' . $wistia_id . '?autoplay=1';
        //     $data_iframe = ' data-type="iframe" data-width="640" data-height="360"';
        //     $thumbnail = $thumbnail ?: '<img src="https://fast.wistia.net/embed/medias/' . $wistia_id . '/swatch" alt="Thumbnail">';
        // }
        else {
            $video_link = $video_url;
        }
    }

    // === Output anchor with media
    if ($video_link) {
        return sprintf(
            '<a href="%s" class="inline-media %s" data-fancybox %s aria-label="%s">%s<i class="btn-play"></i></a>',
            esc_url($video_link),
            $className,
            $data_iframe,
            $aria_label,
            $thumbnail
        );
    }

    return '';
}