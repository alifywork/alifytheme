<?php
/**
 * Industries Shortcodes
 *
 * [industries_slider] - Slider card layout for homepage
 * [industries_cards]  - Card layout for industries page
 *
 * @package AlifyTheme
 */

/**
 * Industries Slider Card Shortcode (Homepage)
 *
 * Displays industries as a sliding carousel.
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_industries_slider($atts) {
	$atts = shortcode_atts(array(
		'limit' => 10,
	), $atts, 'industries_slider');

	$query = new WP_Query(array(
		'post_type'      => 'industry',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No industries found.', 'alifytheme') . '</p>';
	}

	$slider_id = 'industries-slider-' . uniqid();

	$output = '<section class="industries-slider">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';
	$output .= '<div class="col-12">';

	$output .= '<div class="industry-slider-wrapper" id="' . esc_attr($slider_id) . '">';
	$output .= '<div class="industry-slider-track">';

	while ($query->have_posts()) {
		$query->the_post();

		$icon         = get_post_meta(get_the_ID(), '_industry_icon', true);
		$slider_image = get_post_meta(get_the_ID(), '_industry_slider_image', true);
		$short_desc   = get_post_meta(get_the_ID(), '_industry_short_desc', true);

		$output .= '<a href="' . esc_url(get_permalink()) . '" class="industry-slide">';

		$output .= '<div class="industry-slide__image">';
		if ($slider_image) {
			$output .= '<img src="' . esc_url($slider_image) . '" alt="' . esc_attr(get_the_title()) . '">';
		} elseif (has_post_thumbnail()) {
			$output .= get_the_post_thumbnail(null, 'large');
		}
		$output .= '</div>';

		$output .= '<div class="industry-slide__content">';
		if ($icon) {
			$output .= '<i class="' . esc_attr($icon) . ' industry-slide__icon"></i>';
		}
		$output .= '<h3 class="industry-slide__title">' . get_the_title() . '</h3>';
		if ($short_desc) {
			$output .= '<p class="industry-slide__desc">' . esc_html($short_desc) . '</p>';
		}
		$output .= '</div>';

		$output .= '</a>';
	}

	$output .= '</div>'; // .industry-slider-track

	// Navigation
	$output .= '<button class="industry-slider-prev" aria-label="Previous">&larr;</button>';
	$output .= '<button class="industry-slider-next" aria-label="Next">&rarr;</button>';

	$output .= '</div>'; // .industry-slider-wrapper

	$output .= '</div>'; // .col-12
	$output .= '</div>'; // .row
	$output .= '</div>'; // .container
	$output .= '</section>';

	// Inline script for slider
	$output .= '<script>';
	$output .= '(function() {';
	$output .= 'var track = document.querySelector("#' . esc_js($slider_id) . ' .industry-slider-track");';
	$output .= 'var prev = document.querySelector("#' . esc_js($slider_id) . ' .industry-slider-prev");';
	$output .= 'var next = document.querySelector("#' . esc_js($slider_id) . ' .industry-slider-next");';
	$output .= 'var pos = 0;';
	$output .= 'var slideWidth = 300;';
	$output .= 'if (prev) prev.addEventListener("click", function() { pos = Math.min(pos + slideWidth, 0); track.style.transform = "translateX(" + pos + "px)"; });';
	$output .= 'if (next) next.addEventListener("click", function() { var max = -(track.scrollWidth - track.parentElement.offsetWidth); pos = Math.max(pos - slideWidth, max); track.style.transform = "translateX(" + pos + "px)"; });';
	$output .= '})();';
	$output .= '</script>';

	wp_reset_postdata();
	return $output;
}
add_shortcode('industries_slider', 'alifytheme_shortcode_industries_slider');

/**
 * Industries Card Shortcode (Industries Page)
 *
 * Displays industries as simple cards.
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_industries_cards($atts) {
	$atts = shortcode_atts(array(
		'limit'   => 12,
		'columns' => 3,
	), $atts, 'industries_cards');

	$query = new WP_Query(array(
		'post_type'      => 'industry',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No industries found.', 'alifytheme') . '</p>';
	}

	$col_class = 'col-md-' . intval(12 / intval($atts['columns']));

	$output = '<section class="industries-cards">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';

	while ($query->have_posts()) {
		$query->the_post();

		$icon       = get_post_meta(get_the_ID(), '_industry_icon', true);
		$short_desc = get_post_meta(get_the_ID(), '_industry_short_desc', true);

		$output .= '<div class="' . esc_attr($col_class) . '">';
		$output .= '<a href="' . esc_url(get_permalink()) . '" class="industry-card">';

		if (has_post_thumbnail()) {
			$output .= '<div class="industry-card__image">' . get_the_post_thumbnail(null, 'medium') . '</div>';
		}

		$output .= '<div class="industry-card__content">';
		if ($icon) {
			$output .= '<div class="industry-card__icon"><i class="' . esc_attr($icon) . '"></i></div>';
		}
		$output .= '<h3 class="industry-card__title">' . get_the_title() . '</h3>';
		if ($short_desc) {
			$output .= '<p class="industry-card__desc">' . esc_html($short_desc) . '</p>';
		}
		$output .= '</div>';

		$output .= '</a>';
		$output .= '</div>';
	}

	$output .= '</div>'; // .row
	$output .= '</div>'; // .container
	$output .= '</section>';

	wp_reset_postdata();
	return $output;
}
add_shortcode('industries_cards', 'alifytheme_shortcode_industries_cards');
