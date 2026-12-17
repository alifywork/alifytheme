<?php
/**
 * Services Shortcodes
 *
 * [services_bento]  - Bento grid layout for homepage
 * [services_cards]  - Simple card layout for services page
 *
 * @package AlifyTheme
 */

/**
 * Services Bento Grid Shortcode (Homepage)
 *
 * Displays services in a bento grid layout with varying sizes.
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_services_bento($atts) {
	$atts = shortcode_atts(array(
		'limit'  => 6,
		'columns' => 3,
	), $atts, 'services_bento');

	$query = new WP_Query(array(
		'post_type'      => 'service',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No services found.', 'alifytheme') . '</p>';
	}

	$output = '<section class="services-bento">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';

	$counter = 0;
	while ($query->have_posts()) {
		$query->the_post();

		$icon        = get_post_meta(get_the_ID(), '_service_icon', true);
		$bento_image = get_post_meta(get_the_ID(), '_service_bento_image', true);
		$bento_color = get_post_meta(get_the_ID(), '_service_bento_color', true) ?: '#1032CF';
		$short_desc  = get_post_meta(get_the_ID(), '_service_short_desc', true);

		// Bento layout: first item spans 2 cols, others span 1
		$col_class = ($counter === 0) ? 'col-md-8' : 'col-md-4';
		$height_class = ($counter === 0) ? 'bento-item--large' : 'bento-item--small';

		$output .= '<div class="' . esc_attr($col_class) . '">';
		$output .= '<a href="' . esc_url(get_permalink()) . '" class="bento-card ' . esc_attr($height_class) . '" style="background-color: ' . esc_attr($bento_color) . ';">';

		if ($bento_image) {
			$output .= '<div class="bento-card__image">';
			$output .= '<img src="' . esc_url($bento_image) . '" alt="' . esc_attr(get_the_title()) . '">';
			$output .= '</div>';
		}

		$output .= '<div class="bento-card__content">';
		if ($icon) {
			$output .= '<i class="' . esc_attr($icon) . ' bento-card__icon"></i>';
		}
		if (has_post_thumbnail()) {
			$output .= '<div class="bento-card__thumb">' . get_the_post_thumbnail(null, 'medium') . '</div>';
		}
		$output .= '<h3 class="bento-card__title">' . get_the_title() . '</h3>';
		if ($short_desc) {
			$output .= '<p class="bento-card__desc">' . esc_html($short_desc) . '</p>';
		}
		$output .= '</div>';
		$output .= '</a>';
		$output .= '</div>';

		$counter++;
	}

	$output .= '</div>'; // .row
	$output .= '</div>'; // .container
	$output .= '</section>';

	wp_reset_postdata();
	return $output;
}
add_shortcode('services_bento', 'alifytheme_shortcode_services_bento');

/**
 * Services Simple Card Shortcode (Services Page)
 *
 * Displays services as simple cards in a grid.
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_services_cards($atts) {
	$atts = shortcode_atts(array(
		'limit'  => 12,
		'columns' => 3,
	), $atts, 'services_cards');

	$query = new WP_Query(array(
		'post_type'      => 'service',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No services found.', 'alifytheme') . '</p>';
	}

	$col_class = 'col-md-' . intval(12 / intval($atts['columns']));

	$output = '<section class="services-cards">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';

	while ($query->have_posts()) {
		$query->the_post();

		$icon       = get_post_meta(get_the_ID(), '_service_icon', true);
		$short_desc = get_post_meta(get_the_ID(), '_service_short_desc', true);

		$output .= '<div class="' . esc_attr($col_class) . '">';
		$output .= '<a href="' . esc_url(get_permalink()) . '" class="service-card">';

		if ($icon) {
			$output .= '<div class="service-card__icon"><i class="' . esc_attr($icon) . '"></i></div>';
		}

		if (has_post_thumbnail()) {
			$output .= '<div class="service-card__image">' . get_the_post_thumbnail(null, 'medium') . '</div>';
		}

		$output .= '<div class="service-card__content">';
		$output .= '<h3 class="service-card__title">' . get_the_title() . '</h3>';
		if ($short_desc) {
			$output .= '<p class="service-card__desc">' . esc_html($short_desc) . '</p>';
		} else {
			$output .= '<p class="service-card__desc">' . esc_html(wp_trim_words(get_the_excerpt(), 20)) . '</p>';
		}
		$output .= '</div>';

		$output .= '<span class="service-card__link">' . esc_html__('Learn More', 'alifytheme') . '</span>';
		$output .= '</a>';
		$output .= '</div>';
	}

	$output .= '</div>'; // .row
	$output .= '</div>'; // .container
	$output .= '</section>';

	wp_reset_postdata();
	return $output;
}
add_shortcode('services_cards', 'alifytheme_shortcode_services_cards');
