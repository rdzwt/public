<?php

/**
 * Load the theme actions.
 */

if (!defined('ABSPATH')) {
	header('Status: 403 Forbidden');
	header('HTTP/1.1 403 Forbidden');
	exit;
}

/**
 * Removes unnecessary emoji scripts
 */
function disable_wp_emojis()
{
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_styles', 'print_emoji_styles');
}
add_action('init', 'disable_wp_emojis');

// Hook into the ACF validation save post action.
add_action('acf/validate_save_post', 'validate_save_post_callback', 5);

/**
 * Validates ACF values on save post.
 */
function validate_save_post_callback()
{
	// Check if the $_POST array is empty and exit early if true.
	if (empty($_POST)) {
		return;
	}

	// Iterate over each item in the $_POST array.
	foreach ($_POST as $key => $value) {
		// Check if the key starts with 'acf'.
		if (0 === strpos($key, 'acf')) {
			// If the key corresponds to an ACF field and is not empty, validate its values.
			if (isset($_POST[$key]) && !empty($_POST[$key])) {
				acf_validate_values($_POST[$key], $key);
			}
		}
	}
}

/**
 * Enqueue custom JS and CSS for the Gutenberg editor.
 */
function mytheme_gutenberg_setup()
{
	// Enable editor styles support
	add_theme_support('editor-styles');

	// Load the editor stylesheet
	add_editor_style('includes/acf-gutenberg/style-editor.css');
}
add_action('after_setup_theme', 'mytheme_gutenberg_setup');

/**
 * Enqueue custom JS and CSS for the Gutenberg editor.
 */
function mytheme_enqueue_block_editor_assets()
{
	$theme_dir = get_template_directory();
	$theme_uri = get_template_directory_uri();

	// JS
	wp_enqueue_script(
		'mytheme-gutenberg-js',
		$theme_uri . '/includes/acf-gutenberg/script-editor.js',
		array('wp-blocks', 'wp-element', 'wp-editor'),
		filemtime($theme_dir . '/includes/acf-gutenberg/script-editor.js'),
		true
	);
}
add_action('enqueue_block_editor_assets', 'mytheme_enqueue_block_editor_assets');

/**
 * Trigger custom validation on ACF save post.
 */
add_action('acf/validate_save_post', 'my_custom_acf_validate_all', 5);

function my_custom_acf_validate_all()
{
	if (empty($_POST['acf'])) {
		return;
	}

	// Manually validate all ACF values (not usually needed)
	acf_validate_values($_POST['acf'], 'acf');
}

/**
 * Rename the default 'category' taxonomy to 'Asset Types'.
 */
function modify_category_labels()
{
	global $wp_taxonomies;

	if (isset($wp_taxonomies['category'])) {
		$wp_taxonomies['category']->labels = (object) array(
			'name' => __('Asset Types', 'textdomain'),
			'singular_name' => __('Asset Type', 'textdomain'),
			'search_items' => __('Search Asset Types', 'textdomain'),
			'all_items' => __('All Asset Types', 'textdomain'),
			'parent_item' => __('Parent Asset Type', 'textdomain'),
			'parent_item_colon' => __('Parent Asset Type:', 'textdomain'),
			'edit_item' => __('Edit Asset Type', 'textdomain'),
			'update_item' => __('Update Asset Type', 'textdomain'),
			'add_new_item' => __('Add New Asset Type', 'textdomain'),
			'new_item_name' => __('New Asset Type Name', 'textdomain'),
			'menu_name' => __('Asset Types', 'textdomain'),
			'view_item' => __('View Asset Type', 'textdomain'),
			'popular_items' => __('Popular Asset Types', 'textdomain'),
			'separate_items_with_commas' => __('Separate asset types with commas', 'textdomain'),
			'add_or_remove_items' => __('Add or remove asset types', 'textdomain'),
			'choose_from_most_used' => __('Choose from the most used asset types', 'textdomain'),
			'not_found' => __('No asset types found', 'textdomain'),
			'no_terms' => __('No asset types', 'textdomain'),
			'items_list_navigation' => __('Asset Types list navigation', 'textdomain'),
			'items_list' => __('Asset Types list', 'textdomain'),
			'most_used' => __('Most Used', 'textdomain'),
			'back_to_items' => __('← Back to Asset Types', 'textdomain'),
			'filter_by_item' => __('Filter by Asset Type', 'textdomain'),
		);
	}
}
add_action('init', 'modify_category_labels');

/**
 * Customize login logo.
 */
function admin_login_page_logo()
{
	if (function_exists('get_field')) {
		$admin_logo = get_field('brand_logo', 'option');
		if (!empty($admin_logo) && is_array($admin_logo) && isset($admin_logo['url'])) {
			echo '<style type="text/css">
				#login h1 a,
				.login h1 a {
					width: 50%;
					background-image: url(' . esc_url($admin_logo['url']) . ');
					background-size: contain;
					background-repeat: no-repeat;
					background-position: bottom center;
				}
			</style>';
		}
	}
}
add_action('login_enqueue_scripts', 'admin_login_page_logo');

/**
 * Replace WordPress logo in admin bar.
 */
function wp_admin_left_corner_icon()
{
	$icon_url = get_site_icon_url();
	if ($icon_url) {
		echo '<style type="text/css">
			#wpadminbar #wp-admin-bar-wp-logo > .ab-item .ab-icon:before {
				background-image: url(' . esc_url($icon_url) . ') !important;
				background-position: 0 0;
				background-size: contain;
				color: rgba(0, 0, 0, 0);
			}
			#wpadminbar #wp-admin-bar-wp-logo.hover > .ab-item .ab-icon {
				background-position: 0 0;
			}
			#wpadminbar #wp-admin-bar-wp-logo.hover > .ab-item {
				pointer-events: none;
			}
			#wpadminbar #wp-admin-bar-wp-logo.hover > .ab-sub-wrapper {
				display: none;
			}
		</style>';
	}
}
add_action('wp_before_admin_bar_render', 'wp_admin_left_corner_icon');

/**
 * Register a custom top-level admin menu page.
 */
function register_my_custom_menu_page()
{
	add_menu_page(
		__('Custom Logo Title', 'textdomain'),
		__('Brand Icon', 'textdomain'),
		'manage_options',
		'logo_based_menu',
		'',
		'',
		1
	);
}
add_action('admin_menu', 'register_my_custom_menu_page');

/**
 * Style the custom admin menu with logo.
 */
function wp_sidebar_logo_style()
{
	if (function_exists('get_field')) {
		$dash_logo = get_field('footer_logo', 'option');
		$dash_logo = $dash_logo ? $dash_logo : get_field('brand_logo', 'option');

		if (!empty($dash_logo) && is_array($dash_logo) && isset($dash_logo['url'])) {
			echo '<style>
				#toplevel_page_logo_based_menu {
					background: url(' . esc_url($dash_logo['url']) . ') no-repeat center/contain;
					margin: 10px 0 !important;
					pointer-events: none;
					transform: scale(0.9);
				}
				#toplevel_page_logo_based_menu > a,
				#toplevel_page_logo_based_menu > a > div.wp-menu-image,
				#toplevel_page_logo_based_menu .wp-menu-name {
					display: none;
				}
			</style>';
		}
	}
}
add_action('admin_enqueue_scripts', 'wp_sidebar_logo_style');

/**
 * Enables excerpt support for the 'page' post type.
 *
 * Hooked to the 'init' action.
 */
function wp_admin_excerpt_init()
{
	add_post_type_support('page', 'excerpt');
}
add_action('init', 'wp_admin_excerpt_init');

/**
 * Output custom head code from ACF options.
 */
function custom_head_code_output()
{
	$custom_head_code = get_field('add_code_in_head', 'options');
	if (!empty($custom_head_code)) {
		echo $custom_head_code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action('wp_head', 'custom_head_code_output');

/**
 * Output custom code right after opening <body> tag.
 */
function custom_body_open_code_output()
{
	$custom_body_code = get_field('add_code_in_body_tag', 'options');
	if (!empty($custom_body_code)) {
		echo $custom_body_code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action('wp_body_open', 'custom_body_open_code_output');

/**
 * Output custom code and SVG icons in the footer.
 */
function custom_footer_code_output()
{
	// Include SVG icons.
	$svg_file = get_template_directory() . '/includes/svg-icons.php';
	if (file_exists($svg_file)) {
		include $svg_file;
	}

	// Output custom code from ACF options.
	$custom_footer_code = get_field('add_code_in_footer', 'options');
	if (!empty($custom_footer_code)) {
		echo $custom_footer_code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}
add_action('wp_footer', 'custom_footer_code_output');

/**
 * Fallback registration for custom ACF/SCF Fluent Forms selection field.
 * Fires only if:
 * 1. The custom fluent-forms-addon-settings plugin is NOT active.
 * 2. Fluent Forms plugin is active.
 * 3. ACF/SCF is active.
 */
add_action('acf/include_field_types', 'cortex_fallback_register_acf_fluent_forms_field');
function cortex_fallback_register_acf_fluent_forms_field()
{
	// 1. Check if the main plugin is active to avoid duplicate registration
	if (defined('FF_ADDON_SETTINGS_VERSION')) {
		return;
	}

	// 2. Check if Fluent Forms is active (so we can query forms)
	if (!defined('FLUENTFORM') && !function_exists('fluentFormApi')) {
		return;
	}

	// 3. Register the field class if ACF/SCF is active
	if (class_exists('acf_field')) {
		require_once get_template_directory() . '/includes/acf-field-fluent-forms.php';
		acf_register_field_type('acf_field_fluent_forms');
	}
}

/**
 * AJAX backend handler for post listing and category filter.
 * Validates nonce, sanitizes parameters, queries database safely, and renders output.
 */
add_action( 'wp_ajax_mytheme_ajaxsearch_filter', 'mytheme_ajaxsearch_filter_callback' );
add_action( 'wp_ajax_nopriv_mytheme_ajaxsearch_filter', 'mytheme_ajaxsearch_filter_callback' );

function mytheme_ajaxsearch_filter_callback() {
	// 1. Verify nonce for security
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'ajax-nonce' ) ) {
		wp_send_json_error( __( 'Security check failed.', 'textdomain' ), 403 );
	}

	// 2. Retrieve and sanitize input fields
	$category_slug = isset( $_POST['postcategory'] ) ? sanitize_text_field( wp_unslash( $_POST['postcategory'] ) ) : '';
	$paged         = isset( $_POST['paged'] ) ? absint( wp_unslash( $_POST['paged'] ) ) : 1;

	// 3. Setup arguments for WP_Query
	$args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => get_option( 'posts_per_page', 10 ),
		'paged'          => $paged,
	);

	if ( ! empty( $category_slug ) ) {
		$args['category_name'] = $category_slug;
	}

	$query = new WP_Query( $args );

	// 4. Render posts
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			echo '
			<article>
				<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>
				<p>' . esc_html( get_the_excerpt() ) . '</p>
			</article>';
		}

		// 5. Render Pagination
		$total_pages = $query->max_num_pages;
		if ( $total_pages > 1 ) {
			echo '<div class="pagination">';
			$big = 999999999;
			echo paginate_links( array(
				'base'      => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
				'format'    => '?paged=%#%',
				'current'   => $paged,
				'total'     => $total_pages,
				'mid_size'  => 2,
				'end_size'  => 1,
				'prev_next' => false,
			) );
			echo '</div>';
		}
	} else {
		echo '<p>' . esc_html__( 'No posts found.', 'textdomain' ) . '</p>';
	}

	// Reset global post object
	wp_reset_postdata();
	wp_die();
}
