<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package AlifyTheme
 */

/**
 * Adds custom classes to the array of body classes.
 */
function alifytheme_body_classes($classes) {
	if (!is_singular()) {
		$classes[] = 'hfeed';
	}

	if (is_front_page()) {
		$classes[] = 'front-page';
	}

	return $classes;
}
add_filter('body_class', 'alifytheme_body_classes');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function alifytheme_pingback_header() {
	if (is_singular() && pings_open()) {
		printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
	}
}
add_action('wp_head', 'alifytheme_pingback_header');

/**
 * Custom excerpt length.
 */
function alifytheme_excerpt_length($length) {
	return 30;
}
add_filter('excerpt_length', 'alifytheme_excerpt_length');

/**
 * Custom excerpt more text.
 */
function alifytheme_excerpt_more($more) {
	return '&hellip;';
}
add_filter('excerpt_more', 'alifytheme_excerpt_more');

/**
 * Add custom image sizes.
 */
function alifytheme_custom_image_sizes() {
	add_image_size('hero-image', 1920, 1080, true);
	add_image_size('card-image', 600, 400, true);
	add_image_size('thumbnail-small', 200, 200, true);
}
add_action('after_setup_theme', 'alifytheme_custom_image_sizes');
