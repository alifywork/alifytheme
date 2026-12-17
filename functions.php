<?php
/**
 * Theme functions and definitions
 *
 * This file is the main loader. Each functionality has its own file in inc/.
 *
 * @package AlifyTheme
 */

if (!defined('_S_VERSION')) {
	define('_S_VERSION', '1.0.0');
}

/**
 * Theme Setup
 */
function alifytheme_setup() {
	// Make theme available for translation
	load_theme_textdomain('alifytheme', get_template_directory() . '/languages');

	// RSS feed links
	add_theme_support('automatic-feed-links');

	// Document title
	add_theme_support('title-tag');

	// Post thumbnails
	add_theme_support('post-thumbnails');

	// HTML5 support
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Custom logo
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 300,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// Responsive embeds
	add_theme_support('responsive-embeds');

	// Custom background
	add_theme_support('custom-background');

	// Align wide
	add_theme_support('align-wide');

	// Content width
	$GLOBALS['content_width'] = 1200;
}
add_action('after_setup_theme', 'alifytheme_setup');

/**
 * Require theme functionality files
 *
 * Each file handles a specific feature:
 * - enqueue.php                → CSS & JS loading
 * - menu.php                   → Menu registration & Mega Menu walker
 * - disable-gutenberg.php      → Block editor disable
 * - widgets.php                → Widget area registration
 * - customizer.php             → Theme Customizer options
 * - template-tags.php          → Custom template helper functions
 * - template-functions.php     → WordPress enhancement hooks
 * - theme-activation.php       → Auto-create pages on activation
 * - cpt-services.php           → Services custom post type
 * - cpt-industries.php         → Industries custom post type
 * - cpt-projects.php           → Projects custom post type
 * - cpt-case-studies.php       → Case Studies custom post type
 * - shortcodes-services.php    → Services shortcodes (bento + cards)
 * - shortcodes-industries.php  → Industries shortcodes (slider + cards)
 * - shortcodes-projects.php    → Projects shortcodes (scroll stack + cards)
 * - shortcodes-case-studies.php → Case Studies shortcodes (animated slider + cards)
 */
$alifytheme_includes = array(
	'/inc/enqueue.php',
	'/inc/menu.php',
	'/inc/disable-gutenberg.php',
	'/inc/widgets.php',
	'/inc/customizer.php',
	'/inc/template-tags.php',
	'/inc/template-functions.php',
	'/inc/theme-activation.php',
	'/inc/cpt-services.php',
	'/inc/cpt-industries.php',
	'/inc/cpt-projects.php',
	'/inc/cpt-case-studies.php',
	'/inc/shortcodes-services.php',
	'/inc/shortcodes-industries.php',
	'/inc/shortcodes-projects.php',
	'/inc/shortcodes-case-studies.php',
);

foreach ($alifytheme_includes as $file) {
	$filepath = get_template_directory() . $file;
	if (file_exists($filepath)) {
		require_once $filepath;
	}
}
