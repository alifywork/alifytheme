<?php
/**
 * Register Case Studies Custom Post Type
 *
 * @package AlifyTheme
 */

function alifytheme_cpt_case_studies() {
	$labels = array(
		'name'               => esc_html__('Case Studies', 'alifytheme'),
		'singular_name'      => esc_html__('Case Study', 'alifytheme'),
		'menu_name'          => esc_html__('Case Studies', 'alifytheme'),
		'name_admin_bar'     => esc_html__('Case Study', 'alifytheme'),
		'add_new'            => esc_html__('Add New', 'alifytheme'),
		'add_new_item'       => esc_html__('Add New Case Study', 'alifytheme'),
		'new_item'           => esc_html__('New Case Study', 'alifytheme'),
		'edit_item'          => esc_html__('Edit Case Study', 'alifytheme'),
		'view_item'          => esc_html__('View Case Study', 'alifytheme'),
		'all_items'          => esc_html__('All Case Studies', 'alifytheme'),
		'search_items'       => esc_html__('Search Case Studies', 'alifytheme'),
		'not_found'          => esc_html__('No case studies found.', 'alifytheme'),
		'not_found_in_trash' => esc_html__('No case studies found in Trash.', 'alifytheme'),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array('slug' => 'case-study'),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 8,
		'menu_icon'          => 'dashicons-megaphone',
		'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
	);

	register_post_type('case_study', $args);
}
add_action('init', 'alifytheme_cpt_case_studies');

/**
 * Add custom taxonomy for Case Study Categories
 */
function alifytheme_case_study_taxonomies() {
	register_taxonomy('case_study_category', 'case_study', array(
		'labels' => array(
			'name'          => esc_html__('Study Categories', 'alifytheme'),
			'singular_name' => esc_html__('Study Category', 'alifytheme'),
			'add_new_item'  => esc_html__('Add New Category', 'alifytheme'),
		),
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array('slug' => 'case-study-category'),
	));
}
add_action('init', 'alifytheme_case_study_taxonomies');

/**
 * Add custom fields to Case Studies
 */
function alifytheme_case_studies_meta_boxes() {
	add_meta_box(
		'case_study_details',
		esc_html__('Case Study Details', 'alifytheme'),
		'alifytheme_case_study_meta_box_callback',
		'case_study',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'alifytheme_case_studies_meta_boxes');

function alifytheme_case_study_meta_box_callback($post) {
	wp_nonce_field('alifytheme_case_study_meta', 'alifytheme_case_study_nonce');

	$client = get_post_meta($post->ID, '_case_study_client', true);
	$industry = get_post_meta($post->ID, '_case_study_industry', true);
	$result_metric = get_post_meta($post->ID, '_case_study_result', true);
	$short_desc = get_post_meta($post->ID, '_case_study_short_desc', true);
	$slider_image = get_post_meta($post->ID, '_case_study_slider_image', true);
	?>
	<table class="form-table">
		<tr>
			<th><label for="case_study_client"><?php esc_html_e('Client Name', 'alifytheme'); ?></label></th>
			<td><input type="text" id="case_study_client" name="case_study_client" value="<?php echo esc_attr($client); ?>" class="widefat"></td>
		</tr>
		<tr>
			<th><label for="case_study_industry"><?php esc_html_e('Industry', 'alifytheme'); ?></label></th>
			<td><input type="text" id="case_study_industry" name="case_study_industry" value="<?php echo esc_attr($industry); ?>" class="widefat"></td>
		</tr>
		<tr>
			<th><label for="case_study_short_desc"><?php esc_html_e('Short Description', 'alifytheme'); ?></label></th>
			<td><textarea id="case_study_short_desc" name="case_study_short_desc" class="widefat" rows="3"><?php echo esc_textarea($short_desc); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="case_study_result"><?php esc_html_e('Key Result / Metric', 'alifytheme'); ?></label></th>
			<td><input type="text" id="case_study_result" name="case_study_result" value="<?php echo esc_attr($result_metric); ?>" class="widefat" placeholder="e.g. 200% growth"></td>
		</tr>
		<tr>
			<th><label for="case_study_slider_image"><?php esc_html_e('Slider Image URL', 'alifytheme'); ?></label></th>
			<td><input type="text" id="case_study_slider_image" name="case_study_slider_image" value="<?php echo esc_attr($slider_image); ?>" class="widefat"></td>
		</tr>
	</table>
	<?php
}

function alifytheme_case_study_save_meta($post_id) {
	if (!isset($_POST['alifytheme_case_study_nonce']) || !wp_verify_nonce($_POST['alifytheme_case_study_nonce'], 'alifytheme_case_study_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$fields = array('case_study_client', 'case_study_industry', 'case_study_short_desc', 'case_study_result', 'case_study_slider_image');
	foreach ($fields as $field) {
		if (isset($_POST[$field])) {
			update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
		}
	}
}
add_action('save_post_case_study', 'alifytheme_case_study_save_meta');
