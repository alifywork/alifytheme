<?php
/**
 * Case Studies Shortcodes
 *
 * [case_studies_slider] - Animated slider for homepage (left image, right content)
 * [case_studies_cards]  - Card layout for case studies page
 *
 * @package AlifyTheme
 */

/**
 * Case Studies Animated Slider Shortcode (Homepage)
 *
 * Left side: image slides in from left
 * Right side: content slides in from right
 * Next/Prev animation with directional feel
 *
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_case_studies_slider($atts) {
	$atts = shortcode_atts(array(
		'limit' => 10,
	), $atts, 'case_studies_slider');

	$query = new WP_Query(array(
		'post_type'      => 'case_study',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No case studies found.', 'alifytheme') . '</p>';
	}

	$slider_id = 'case-study-slider-' . uniqid();
	$slides = array();

	while ($query->have_posts()) {
		$query->the_post();
		$slides[] = array(
			'id'         => get_the_ID(),
			'title'      => get_the_title(),
			'url'        => get_permalink(),
			'client'     => get_post_meta(get_the_ID(), '_case_study_client', true),
			'industry'   => get_post_meta(get_the_ID(), '_case_study_industry', true),
			'desc'       => get_post_meta(get_the_ID(), '_case_study_short_desc', true),
			'result'     => get_post_meta(get_the_ID(), '_case_study_result', true),
			'image'      => get_post_meta(get_the_ID(), '_case_study_slider_image', true),
			'thumbnail'  => has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'large') : '',
		);
	}
	wp_reset_postdata();

	$output = '<section class="case-studies-slider" id="' . esc_attr($slider_id) . '">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';
	$output .= '<div class="col-12">';

	// Main display - first slide
	$first = $slides[0];
	$image_url = $first['image'] ?: $first['thumbnail'];

	$output .= '<div class="cs-slider-main">';

	// Left: Image
	$output .= '<div class="cs-slider-left">';
	$output .= '<div class="cs-slider-image">';
	if ($image_url) {
		$output .= '<img src="' . esc_url($image_url) . '" alt="' . esc_attr($first['title']) . '">';
	}
	$output .= '</div>';
	$output .= '</div>';

	// Right: Content
	$output .= '<div class="cs-slider-right">';
	$output .= '<div class="cs-slider-content">';
	if ($first['industry']) {
		$output .= '<span class="cs-slider-tag">' . esc_html($first['industry']) . '</span>';
	}
	$output .= '<h2 class="cs-slider-title">' . esc_html($first['title']) . '</h2>';
	if ($first['client']) {
		$output .= '<span class="cs-slider-client">' . esc_html__('Client:', 'alifytheme') . ' ' . esc_html($first['client']) . '</span>';
	}
	if ($first['desc']) {
		$output .= '<p class="cs-slider-desc">' . esc_html($first['desc']) . '</p>';
	}
	if ($first['result']) {
		$output .= '<span class="cs-slider-result">' . esc_html($first['result']) . '</span>';
	}
	$output .= '<a href="' . esc_url($first['url']) . '" class="cs-slider-link">' . esc_html__('Read Full Study', 'alifytheme') . ' &rarr;</a>';
	$output .= '</div>';
	$output .= '</div>';

	$output .= '</div>'; // .cs-slider-main

	// Navigation
	$output .= '<div class="cs-slider-nav">';
	$output .= '<button class="cs-slider-prev" aria-label="Previous"><span>&larr;</span></button>';
	$output .= '<div class="cs-slider-dots">';
	foreach ($slides as $index => $slide) {
		$active = ($index === 0) ? ' is-active' : '';
		$output .= '<button class="cs-slider-dot' . $active . '" data-index="' . $index . '" aria-label="Slide ' . ($index + 1) . '"></button>';
	}
	$output .= '</div>';
	$output .= '<button class="cs-slider-next" aria-label="Next"><span>&rarr;</span></button>';
	$output .= '</div>';

	$output .= '</div>'; // .col-12
	$output .= '</div>'; // .row
	$output .= '</div>'; // .container
	$output .= '</section>';

	// Slider data + animation script
	$slides_json = wp_json_encode($slides);

	$output .= '<script>';
	$output .= '(function() {';
	$output .= 'var slides = ' . $slides_json . ';';
	$output .= 'var current = 0;';
	$output .= 'var section = document.getElementById("' . esc_js($slider_id) . '");';
	$output .= 'var imgContainer = section.querySelector(".cs-slider-image");';
	$output .= 'var contentContainer = section.querySelector(".cs-slider-content");';
	$output .= 'var dots = section.querySelectorAll(".cs-slider-dot");';
	$output .= 'var prevBtn = section.querySelector(".cs-slider-prev");';
	$output .= 'var nextBtn = section.querySelector(".cs-slider-next");';

	$output .= 'function renderSlide(index, direction) {';
	$output .= 'var slide = slides[index];';
	$output .= 'var imgUrl = slide.image || slide.thumbnail;';
	$output .= 'var imgClass = direction === "next" ? "slide-in-right" : "slide-in-left";';
	$output .= 'var contClass = direction === "next" ? "slide-in-left" : "slide-in-right";';

	$output .= 'imgContainer.style.animation = "none";';
	$output .= 'contentContainer.style.animation = "none";';
	$output .= 'void imgContainer.offsetWidth;';

	$output .= 'if (imgUrl) { imgContainer.innerHTML = "<img src=\'" + imgUrl + "\' alt=\'" + slide.title + "\'>"; }';
	$output .= 'var html = "";';
	$output .= 'if (slide.industry) html += "<span class=\'cs-slider-tag\'>" + slide.industry + "</span>";';
	$output .= 'html += "<h2 class=\'cs-slider-title\'>" + slide.title + "</h2>";';
	$output .= 'if (slide.client) html += "<span class=\'cs-slider-client\'>Client: " + slide.client + "</span>";';
	$output .= 'if (slide.desc) html += "<p class=\'cs-slider-desc\'>" + slide.desc + "</p>";';
	$output .= 'if (slide.result) html += "<span class=\'cs-slider-result\'>" + slide.result + "</span>";';
	$output .= 'html += "<a href=\'" + slide.url + "\' class=\'cs-slider-link\'>Read Full Study &rarr;</a>";';
	$output .= 'contentContainer.innerHTML = html;';

	$output .= 'imgContainer.classList.add("slide-animate-left");';
	$output .= 'contentContainer.classList.add("slide-animate-right");';

	$output .= 'dots.forEach(function(d) { d.classList.remove("is-active"); });';
	$output .= 'if (dots[index]) dots[index].classList.add("is-active");';
	$output .= '}';

	$output .= 'function goNext() { current = (current + 1) % slides.length; renderSlide(current, "next"); }';
	$output .= 'function goPrev() { current = (current - 1 + slides.length) % slides.length; renderSlide(current, "prev"); }';

	$output .= 'if (nextBtn) nextBtn.addEventListener("click", goNext);';
	$output .= 'if (prevBtn) prevBtn.addEventListener("click", goPrev);';
	$output .= 'dots.forEach(function(dot) { dot.addEventListener("click", function() { var idx = parseInt(this.dataset.index); var dir = idx > current ? "next" : "prev"; current = idx; renderSlide(current, dir); }); });';
	$output .= '})();';
	$output .= '</script>';

	return $output;
}
add_shortcode('case_studies_slider', 'alifytheme_shortcode_case_studies_slider');

/**
 * Case Studies Card Shortcode (Case Studies Page)
 *
 * Displays case studies as simple cards.
 * Bootstrap grid: container > row > col
 */
function alifytheme_shortcode_case_studies_cards($atts) {
	$atts = shortcode_atts(array(
		'limit'   => 12,
		'columns' => 3,
	), $atts, 'case_studies_cards');

	$query = new WP_Query(array(
		'post_type'      => 'case_study',
		'posts_per_page' => intval($atts['limit']),
		'post_status'    => 'publish',
	));

	if (!$query->have_posts()) {
		return '<p>' . esc_html__('No case studies found.', 'alifytheme') . '</p>';
	}

	$col_class = 'col-md-' . intval(12 / intval($atts['columns']));

	$output = '<section class="case-studies-cards">';
	$output .= '<div class="container">';
	$output .= '<div class="row">';

	while ($query->have_posts()) {
		$query->the_post();

		$client     = get_post_meta(get_the_ID(), '_case_study_client', true);
		$industry   = get_post_meta(get_the_ID(), '_case_study_industry', true);
		$result     = get_post_meta(get_the_ID(), '_case_study_result', true);
		$short_desc = get_post_meta(get_the_ID(), '_case_study_short_desc', true);

		$output .= '<div class="' . esc_attr($col_class) . '">';
		$output .= '<a href="' . esc_url(get_permalink()) . '" class="case-study-card">';

		if (has_post_thumbnail()) {
			$output .= '<div class="case-study-card__image">' . get_the_post_thumbnail(null, 'medium') . '</div>';
		}

		$output .= '<div class="case-study-card__content">';
		if ($industry) {
			$output .= '<span class="case-study-card__tag">' . esc_html($industry) . '</span>';
		}
		$output .= '<h3 class="case-study-card__title">' . get_the_title() . '</h3>';
		if ($client) {
			$output .= '<span class="case-study-card__client">' . esc_html($client) . '</span>';
		}
		if ($result) {
			$output .= '<span class="case-study-card__result">' . esc_html($result) . '</span>';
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
add_shortcode('case_studies_cards', 'alifytheme_shortcode_case_studies_cards');
