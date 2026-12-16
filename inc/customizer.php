<?php
/**
 * Theme Customizer
 *
 * @package AlifyTheme
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 */
function alifytheme_customize_register($wp_customize) {
	$wp_customize->get_setting('blogname')->transport        = 'postMessage';
	$wp_customize->get_setting('blogdescription')->transport  = 'postMessage';

	if (isset($wp_customize->selective_refresh)) {
		$wp_customize->selective_refresh->add_partial(
			'blogname',
			array(
				'selector'        => '.site-title a',
				'render_callback' => 'alifytheme_customize_partial_blogname',
			)
		);
		$wp_customize->selective_refresh->add_partial(
			'blogdescription',
			array(
				'selector'        => '.site-description',
				'render_callback' => 'alifytheme_customize_partial_blogdescription',
			)
		);
	}

	// Social Links Section
	$wp_customize->add_section(
		'alifytheme_social',
		array(
			'title'    => esc_html__('Social Links', 'alifytheme'),
			'priority' => 30,
		)
	);

	$social_networks = array(
		'facebook'  => 'Facebook URL',
		'twitter'   => 'Twitter URL',
		'instagram' => 'Instagram URL',
		'linkedin'  => 'LinkedIn URL',
		'youtube'   => 'YouTube URL',
		'github'    => 'GitHub URL',
	);

	foreach ($social_networks as $network => $label) {
		$wp_customize->add_setting(
			'alifytheme_' . $network,
			array(
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			'alifytheme_' . $network,
			array(
				'label'   => esc_html($label),
				'section' => 'alifytheme_social',
				'type'    => 'url',
			)
		);
	}
}
add_action('customize_register', 'alifytheme_customize_register');

/**
 * Render the site title for the selective refresh partial.
 */
function alifytheme_customize_partial_blogname() {
	bloginfo('name');
}

/**
 * Render the site tagline for the selective refresh partial.
 */
function alifytheme_customize_partial_blogdescription() {
	bloginfo('description');
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function alifytheme_customize_preview_js() {
	wp_enqueue_script('alifytheme-customizer', get_template_directory_uri() . '/assets/js/customizer.js', array('customize-preview'), _S_VERSION, true);
}
add_action('customize_preview_init', 'alifytheme_customize_preview_js');
