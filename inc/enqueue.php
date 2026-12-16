<?php
/**
 * Enqueue Scripts and Styles
 *
 * Handles loading of all CSS and JavaScript files.
 *
 * @package AlifyTheme
 */

if (!defined('_S_VERSION')) {
	define('_S_VERSION', '1.0.0');
}

/**
 * Enqueue frontend styles
 */
function alifytheme_enqueue_styles() {
	// Vendor CSS
	wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/vendor/bootstrap/css/bootstrap.min.css', array(), '5.3.9');

	// Theme CSS
	wp_enqueue_style('alifytheme-common', get_template_directory_uri() . '/assets/css/common.css', array(), _S_VERSION);
	wp_enqueue_style('alifytheme-style', get_stylesheet_uri(), array('alifytheme-common'), _S_VERSION);
}
add_action('wp_enqueue_scripts', 'alifytheme_enqueue_styles');

/**
 * Enqueue frontend scripts
 */
function alifytheme_enqueue_scripts() {
	// Vendor JS
	wp_enqueue_script('bootstrap-bundle', get_template_directory_uri() . '/assets/vendor/bootstrap/js/bootstrap.bundle.min.js', array(), '5.3.9', true);
	wp_enqueue_script('gsap', get_template_directory_uri() . '/assets/vendor/gsap/gsap.min.js', array(), '3.15.1', true);
	wp_enqueue_script('gsap-scrolltrigger', get_template_directory_uri() . '/assets/vendor/gsap/ScrollTrigger.min.js', array('gsap'), '3.15.1', true);

	// Theme JS
	wp_enqueue_script('alifytheme-common', get_template_directory_uri() . '/assets/js/common.js', array(), _S_VERSION, true);

	// Comment reply script
	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'alifytheme_enqueue_scripts');

/**
 * Enqueue admin styles
 */
function alifytheme_admin_styles($hook) {
	wp_enqueue_style('alifytheme-admin', get_template_directory_uri() . '/assets/css/admin.css', array(), _S_VERSION);
}
add_action('admin_enqueue_scripts', 'alifytheme_admin_styles');

/**
 * Enqueue admin scripts
 */
function alifytheme_admin_scripts($hook) {
	wp_enqueue_script('alifytheme-admin', get_template_directory_uri() . '/assets/js/admin.js', array('jquery'), _S_VERSION, true);
}
add_action('admin_enqueue_scripts', 'alifytheme_admin_scripts');

/**
 * Preload critical fonts
 */
function alifytheme_preload_fonts() {
	echo '<link rel="preload" href="' . esc_url(get_template_directory_uri()) . '/assets/font/Poppins-Regular.woff2" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="preload" href="' . esc_url(get_template_directory_uri()) . '/assets/font/Unbounded-Regular.woff2" as="font" type="font/woff2" crossorigin>' . "\n";
}
add_action('wp_head', 'alifytheme_preload_fonts', 1);
