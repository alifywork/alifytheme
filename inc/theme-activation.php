<?php
/**
 * Theme Activation - Auto Create Pages
 *
 * Creates required pages when theme is activated.
 *
 * @package AlifyTheme
 */

/**
 * Run on theme activation
 */
function alifytheme_theme_activation() {
	$pages = array(
		'services'     => array(
			'title'   => 'Services',
			'content' => '[services_cards]',
			'slug'    => 'services',
		),
		'industries'   => array(
			'title'   => 'Industries',
			'content' => '[industries_cards]',
			'slug'    => 'industries',
		),
		'projects'     => array(
			'title'   => 'Projects',
			'content' => '[projects_cards]',
			'slug'    => 'projects',
		),
		'case-studies' => array(
			'title'   => 'Case Studies',
			'content' => '[case_studies_cards]',
			'slug'    => 'case-studies',
		),
	);

	foreach ($pages as $key => $page_data) {
		// Check if page already exists
		$existing = get_page_by_path($page_data['slug']);
		if ($existing) {
			continue;
		}

		wp_insert_post(array(
			'post_title'   => $page_data['title'],
			'post_content' => $page_data['content'],
			'post_name'    => $page_data['slug'],
			'post_status'  => 'publish',
			'post_type'    => 'page',
		));
	}

	// Flush rewrite rules for CPTs
	flush_rewrite_rules();
}
add_action('after_switch_theme', 'alifytheme_theme_activation');

/**
 * Check and create pages if they don't exist (runs on every load - lightweight)
 */
function alifytheme_ensure_pages_exist() {
	$already_created = get_option('alifytheme_pages_created', false);
	if ($already_created) {
		return;
	}

	alifytheme_theme_activation();
	update_option('alifytheme_pages_created', true);
}
add_action('init', 'alifytheme_ensure_pages_exist');
