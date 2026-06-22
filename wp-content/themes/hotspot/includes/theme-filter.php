<?php

/**
 * Load the theme filters.
 */

if (!defined('ABSPATH')) {
    header('Status: 403 Forbidden');
    header('HTTP/1.1 403 Forbidden');
    exit;
}

add_filter( 'acf/settings/save_json', 'acf_json_save_point' );
add_filter( 'acf/settings/load_json', 'acf_json_load_point' );

/**
 * Save ACF JSON files to custom directory.
 *
 * @param string $path Default save path.
 * @return string Custom path to save JSON.
 */
function acf_json_save_point( $path ) {
	return get_stylesheet_directory() . '/includes/acf-json';
}

/**
 * Load ACF JSON files from custom directory.
 *
 * @param array $paths Default load paths.
 * @return array Modified paths to include custom directory.
 */
function acf_json_load_point( $paths ) {
	// Remove default path (optional).
	$paths = array();

	// Add your custom path.
	$paths[] = get_stylesheet_directory() . '/includes/acf-json';

	return $paths;
}

// Gutenberg Disable
// Uncomment the line below to disable the Gutenberg editor for posts
// add_filter('use_block_editor_for_post', '__return_false', 10);

/*-------------------------------------
    Move Yoast SEO Metabox to the Bottom
---------------------------------------*/

/**
 * Change the priority of the Yoast SEO metabox to "low" to move it to the bottom.
 *
 * @return string The priority level for the Yoast SEO metabox.
 */
function yoasttobottom() {
    return 'low'; // Set Yoast metabox priority to 'low' to display it at the bottom.
}
add_filter( 'wpseo_metabox_prio', 'yoasttobottom' );

/**
 * Allow and fix custom MIME types for file uploads.
 *
 * Supports SVG and JSON file types.
 */

/**
 * Add custom MIME types.
 *
 * @param array $mimes Allowed MIME types.
 * @return array Modified MIME types.
 */
function allow_custom_upload_types( $mimes ) {
	// Restrict SVG and JSON uploads strictly to administrators for safety
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg']  = 'image/svg+xml';
		$mimes['json'] = 'application/json';
	}
	$mimes['webp'] = 'image/webp';
	return $mimes;
}
add_filter( 'upload_mimes', 'allow_custom_upload_types' );

/**
 * Fix MIME type check for SVG files.
 *
 * @param array  $data     File type data.
 * @param string $file     Full path to the file.
 * @param string $filename The name of the file.
 * @param array  $mimes    Allowed MIME types.
 * @return array Modified file type data.
 */
function fix_svg_filetype_check( $data, $file, $filename, $mimes ) {
	$ext = pathinfo( $filename, PATHINFO_EXTENSION );
	if ( strtolower( $ext ) === 'svg' ) {
		$data['type'] = 'image/svg+xml';
		$data['ext']  = 'svg';
	}
	return $data;
}
add_filter( 'wp_check_filetype_and_ext', 'fix_svg_filetype_check', 10, 4 );

/**
 * Set login logo URL to site URL.
 *
 * @param string $url The login header URL.
 * @return string
 */
function custom_loginlogo_url( $url ) {
	return site_url();
}
add_filter( 'login_headerurl', 'custom_loginlogo_url' );