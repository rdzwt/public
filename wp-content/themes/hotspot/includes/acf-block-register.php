<?php

/**
 * Register ACF Blocks
 */

if (!defined('ABSPATH')) {
    header('Status: 403 Forbidden');
    header('HTTP/1.1 403 Forbidden');
    exit;
}

/**
 * Register the ACF block and sort blocks alphabetically.
 */

if ( function_exists( 'acf_register_block_type' ) ) {
	add_action( 'acf/init', 'register_acf_blocks' );
	add_filter( 'block_categories_all', 'add_custom_block_category', 10, 2 );
	add_filter( 'block_editor_settings_all', 'sort_blocks_alphabetically', 10, 2 );
}

/**
 * Add custom block category in second position and sort all categories alphabetically.
 *
 * @param array   $categories List of block categories.
 * @param WP_Post $post       Current post object.
 * @return array Sorted categories with custom category added.
 */
function add_custom_block_category( $categories, $post ) {
	$custom_category = array(
		'slug'  => 'custom-blocks',
		'title' => __( 'Custom Blocks', 'textdomain' ),
	);

	// Insert custom category after the first existing category.
	array_splice( $categories, 1, 0, array( $custom_category ) );

	// Sort categories alphabetically by title.
	usort(
		$categories,
		function ( $a, $b ) {
			return strcmp( $a['title'], $b['title'] );
		}
	);

	return $categories;
}

/**
 * Sort blocks alphabetically within the block inserter.
 *
 * @param array   $editor_settings Editor settings.
 * @param WP_Post $post            Current post object.
 * @return array Modified editor settings.
 */
function sort_blocks_alphabetically( $editor_settings, $post ) {
	if ( isset( $editor_settings['allowedBlockTypes'] ) && is_array( $editor_settings['allowedBlockTypes'] ) ) {
		usort(
			$editor_settings['allowedBlockTypes'],
			function ( $a, $b ) {
				if ( isset( $a['title'], $b['title'] ) ) {
					return strcmp( $a['title'], $b['title'] );
				}
				return 0;
			}
		);
	}

	return $editor_settings;
}

function register_acf_blocks()
{
    $separate_folder = get_template_directory_uri() . '/assets/js/modules/';
    if (function_exists('acf_register_block_type')) {
        $theme = wp_get_theme();
        $theme_version = $theme->get('Version');
        $separate_folder = get_template_directory_uri() . '/assets';
        $manifest = json_decode(file_get_contents(get_template_directory() . '/assets/manifest.json'), true);

        /** Registered Custom Block
         * displaying custom elements
         **/
        // Registering the WYSIWYG block
        acf_register_block_type(array(
            'name'              => 'wysiwyg',
            'title'             => __('WYSIWYG','textdomain'),
            'description'       => __('A dynamically rendered ACF block.','textdomain'),
            'render_callback'   => 'theme_acf_block_render_callback',
            'category'          => 'custom-blocks',
            'icon'              => 'admin-comments',
            'keywords'          => array('wysiwyg', 'text', 'editor'),
            'supports'          => array(
                'align' => true
            ),
            'mode'              => 'edit',
            'example'           => array(
                'attributes' => array(
                    'mode' => 'preview', // Ensure the mode is set to preview
                    'data' => array(
                        'is_example' => true
                    ),
                ),
            ),
            'enqueue_assets' => function () use ($theme_version, $separate_folder, $manifest) {
                // themeJS('library/gsap.js');
                // if ( isset($manifest['modules/wysiwyg.js']) && !empty($manifest['modules/wysiwyg.js']) ) {
                //     wp_enqueue_script(
                //         THEME_PREFIX . '-wysiwyg',
                //         $separate_folder . $manifest['modules/wysiwyg.js'],
                //         array(),
                //         _THEME_VERSION,
                //         true
                //     );
                // }
            },
        ));

        // Registering the Image Hotspot block
        acf_register_block_type(array(
            'name'              => 'image_hotspot',
            'title'             => __('Image Hotspot','textdomain'),
            'description'       => __('A dynamically rendered ACF block.','textdomain'),
            'render_callback'   => 'theme_acf_block_render_callback',
            'category'          => 'custom-blocks',
            'icon'              => 'admin-comments',
            'keywords'          => array('image-hotspot', 'text', 'editor'),
            'supports'          => array(
                'align' => true
            ),
            'mode'              => 'edit',
            'example'           => array(
                'attributes' => array(
                    'mode' => 'preview', // Ensure the mode is set to preview
                    'data' => array(
                        'is_example' => true
                    ),
                ),
            ),
        ));
    }
}

/**
 * ACF Block Render Callback function
 */
function theme_acf_block_render_callback($block) {
    // Get block name without "acf/" prefix
    $block_name = str_replace('acf/', '', $block['name']);

    // Show preview image if this is a block preview (example mode)
    if (!empty($block['data']['is_example'])) {
        $preview_image = theme_acf_block_preview_image($block_name);
        if ($preview_image) {
            echo '<img src="' . esc_url($preview_image) . '" style="width:100%;height:auto;" />';
            return;
        }
    }

    // Construct template path
    $template_path = "template-parts/blocks/{$block_name}.php";
    $located = locate_template($template_path);

    // Include template if it exists
    if (!empty($located)) {
        include $located;
    } else {
        echo '<p>Template file for "' . esc_html($block_name) . '" not found.</p>';
    }
}
/**
 * ACF Block Render Callback function
 */
function theme_acf_block_preview_image($block) {
    // Get block name without "acf/" prefix
    // $block_name = str_replace('acf/', '', $block['name']);
    $preview_dir = get_template_directory() . '/includes/acf-block-preview/';
    $preview_uri = get_template_directory_uri() . '/includes/acf-block-preview/';
    $extensions = ['webp', 'jpg', 'jpeg', 'png', 'gif', 'avif'];

    foreach ($extensions as $ext) {
        $file_path = $preview_dir . $block . '.' . $ext;
        if (file_exists($file_path)) {
            return $preview_uri . $block . '.' . $ext;
        }
    }

    return '';
}
