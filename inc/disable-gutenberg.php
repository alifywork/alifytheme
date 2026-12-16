<?php
/**
 * Disable Gutenberg Block Editor
 *
 * Forces WordPress to use the Classic Editor instead of Gutenberg.
 *
 * @package AlifyTheme
 */

/**
 * Disable Gutenberg for all post types
 */
function alifytheme_disable_gutenberg() {
	return false;
}
add_filter('use_block_editor_for_post', 'alifytheme_disable_gutenberg');
add_filter('use_block_editor_for_post_type', 'alifytheme_disable_gutenberg');

/**
 * Remove Gutenberg block editor CSS from admin
 */
function alifytheme_remove_gutenberg_css() {
	global $wp_styles;

	if (isset($wp_styles->registered['wp-block-library'])) {
		$wp_styles->registered['wp-block-library']->src = '';
	}
	if (isset($wp_styles->registered['wp-block-library-theme'])) {
		$wp_styles->registered['wp-block-library-theme']->src = '';
	}
}
add_action('wp_print_styles', 'alifytheme_remove_gutenberg_css', 100);

/**
 * Disable block-based widgets editor
 */
function alifytheme_disable_block_widgets() {
	remove_theme_support('widgets-block-editor');
}
add_action('after_setup_theme', 'alifytheme_disable_block_widgets');

/**
 * Disable full-site editing
 */
function alifytheme_disable_full_site_editing() {
	remove_theme_support('block-templates');
}
add_action('after_setup_theme', 'alifytheme_disable_full_site_editing', 11);

/**
 * Remove Gutenberg block-related scripts from frontend
 */
function alifytheme_remove_block_scripts() {
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('wp-block-library-theme');
	wp_dequeue_style('wc-blocks-style');
	wp_dequeue_style('global-styles');
	wp_dequeue_script('wp-block-library');
	wp_dequeue_script('wp-blocks');
	wp_dequeue_script('wp-dom-ready');
	wp_dequeue_script('wp-editor');
	wp_dequeue_script('wp-element');
	wp_dequeue_script('wp-data');
	wp_dequeue_script('wp-components');
}
add_action('wp_enqueue_scripts', 'alifytheme_remove_block_scripts', 100);

/**
 * Disable block directory in admin
 */
function alifytheme_disable_block_directory() {
	remove_action('enqueue_block_editor_assets', 'wp_enqueue_editor_block_directory_assets');
	remove_action('enqueue_block_editor_assets', 'gutenberg_enqueue_block_editor_assets_block_directory');
}
add_action('admin_init', 'alifytheme_disable_block_directory');

/**
 * Add admin notice informing about Classic Editor
 */
function alifytheme_classic_editor_notice() {
	if (!function_exists('is_plugin_active') && !class_exists('Classic_Editor')) {
		?>
		<div class="notice notice-info is-dismissible">
			<p>
				<?php esc_html_e('Alify Theme: Block editor (Gutenberg) has been disabled. The theme works best with the Classic Editor.', 'alifytheme'); ?>
			</p>
		</div>
		<?php
	}
}
add_action('admin_notices', 'alifytheme_classic_editor_notice');
