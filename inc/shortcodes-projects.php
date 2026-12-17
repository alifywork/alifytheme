<?php
/**
 * Projects Shortcodes
 *
 * [projects_scroll_stack] - Scroll stack card layout for homepage
 * [projects_cards]        - Card layout for projects page
 *
 * @package AlifyTheme
 */

/**
 * Projects Scroll Stack Shortcode (Homepage)
 *
 * Displays projects as a scroll-stacking card effect using GSAP.
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_projects_scroll_stack($atts) {
	$atts = shortcode_atts(array(
		'limit' => 6,
	), $atts, 'projects_scroll_stack');

	$query = new WP_Query(array(
		'post_type'      => 'project',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No projects found.', 'alifytheme') . '</p>';
	}

	$section_id = 'projects-stack-' . uniqid();

	$output = '<section class="projects-scroll-stack" id="' . esc_attr($section_id) . '">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';
	$output .= '<div class="col-12">';

	$output .= '<div class="scroll-stack-wrapper">';

	$stack_index = 0;
	while ($query->have_posts()) {
		$query->the_post();

		$client       = get_post_meta(get_the_ID(), '_project_client', true);
		$stack_image  = get_post_meta(get_the_ID(), '_project_stack_image', true);
		$short_desc   = get_post_meta(get_the_ID(), '_project_short_desc', true);
		$project_tags = get_post_meta(get_the_ID(), '_project_tags', true);

		$output .= '<a href="' . esc_url(get_permalink()) . '" class="scroll-stack-card" data-stack-index="' . $stack_index . '" style="z-index: ' . (100 - $stack_index) . ';">';

		$output .= '<div class="scroll-stack-card__image">';
		if ($stack_image) {
			$output .= '<img src="' . esc_url($stack_image) . '" alt="' . esc_attr(get_the_title()) . '">';
		} elseif (has_post_thumbnail()) {
			$output .= get_the_post_thumbnail(null, 'large');
		}
		$output .= '</div>';

		$output .= '<div class="scroll-stack-card__content">';
		$output .= '<span class="scroll-stack-card__number">' . str_pad($stack_index + 1, 2, '0', STR_PAD_LEFT) . '</span>';
		if ($client) {
			$output .= '<span class="scroll-stack-card__client">' . esc_html($client) . '</span>';
		}
		$output .= '<h3 class="scroll-stack-card__title">' . get_the_title() . '</h3>';
		if ($short_desc) {
			$output .= '<p class="scroll-stack-card__desc">' . esc_html($short_desc) . '</p>';
		}
		if ($project_tags) {
			$output .= '<span class="scroll-stack-card__tags">' . esc_html($project_tags) . '</span>';
		}
		$output .= '</div>';

		$output .= '</a>';

		$stack_index++;
	}

	$output .= '</div>'; // .scroll-stack-wrapper

	$output .= '</div>'; // .col-12
	$output .= '</div>'; // .row
	$output .= '</div>'; // .container
	$output .= '</section>';

	// GSAP ScrollTrigger for stacking effect
	$output .= '<script>';
	$output .= '(function() {';
	$output .= 'if (typeof gsap !== "undefined" && typeof ScrollTrigger !== "undefined") {';
	$output .= 'gsap.registerPlugin(ScrollTrigger);';
	$output .= 'var cards = document.querySelectorAll("#' . esc_js($section_id) . ' .scroll-stack-card");';
	$output .= 'cards.forEach(function(card, i) {';
	$output .= 'gsap.to(card, {';
	$output .= 'scale: 1 - (i * 0.05),';
	$output .= 'y: i * 40,';
	$output .= 'borderRadius: "16px",';
	$output .= 'scrollTrigger: {';
	$output .= 'trigger: "#' . esc_js($section_id) . ' .scroll-stack-wrapper",';
	$output .= 'start: "top top",';
	$output .= 'end: "+=" + (cards.length * 400),';
	$output .= 'scrub: 1,';
	$output .= 'pin: true,';
	$output .= '}';
	$output .= '});';
	$output .= '});';
	$output .= '}';
	$output .= '})();';
	$output .= '</script>';

	wp_reset_postdata();
	return $output;
}
add_shortcode('projects_scroll_stack', 'alifytheme_shortcode_projects_scroll_stack');

/**
 * Projects Card Shortcode (Projects Page)
 *
 * Displays projects as simple cards.
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_projects_cards($atts) {
	$atts = shortcode_atts(array(
		'limit'   => 12,
		'columns' => 3,
	), $atts, 'projects_cards');

	$query = new WP_Query(array(
		'post_type'      => 'project',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No projects found.', 'alifytheme') . '</p>';
	}

	$col_class = 'col-md-' . intval(12 / intval($atts['columns']));

	$output = '<section class="projects-cards">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';

	while ($query->have_posts()) {
		$query->the_post();

		$client     = get_post_meta(get_the_ID(), '_project_client', true);
		$short_desc = get_post_meta(get_the_ID(), '_project_short_desc', true);
		$project_tags = get_post_meta(get_the_ID(), '_project_tags', true);

		$output .= '<div class="' . esc_attr($col_class) . '">';
		$output .= '<a href="' . esc_url(get_permalink()) . '" class="project-card">';

		if (has_post_thumbnail()) {
			$output .= '<div class="project-card__image">' . get_the_post_thumbnail(null, 'medium') . '</div>';
		}

		$output .= '<div class="project-card__content">';
		if ($client) {
			$output .= '<span class="project-card__client">' . esc_html($client) . '</span>';
		}
		$output .= '<h3 class="project-card__title">' . get_the_title() . '</h3>';
		if ($short_desc) {
			$output .= '<p class="project-card__desc">' . esc_html($short_desc) . '</p>';
		}
		if ($project_tags) {
			$output .= '<span class="project-card__tags">' . esc_html($project_tags) . '</span>';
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
add_shortcode('projects_cards', 'alifytheme_shortcode_projects_cards');
