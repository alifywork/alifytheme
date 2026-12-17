<?php
/**
 * Register Projects Custom Post Type
 *
 * @package AlifyTheme
 */

function alifytheme_cpt_projects() {
	$labels = array(
		'name'               => esc_html__('Projects', 'alifytheme'),
		'singular_name'      => esc_html__('Project', 'alifytheme'),
		'menu_name'          => esc_html__('Projects', 'alifytheme'),
		'name_admin_bar'     => esc_html__('Project', 'alifytheme'),
		'add_new'            => esc_html__('Add New', 'alifytheme'),
		'add_new_item'       => esc_html__('Add New Project', 'alifytheme'),
		'new_item'           => esc_html__('New Project', 'alifytheme'),
		'edit_item'          => esc_html__('Edit Project', 'alifytheme'),
		'view_item'          => esc_html__('View Project', 'alifytheme'),
		'all_items'          => esc_html__('All Projects', 'alifytheme'),
		'search_items'       => esc_html__('Search Projects', 'alifytheme'),
		'not_found'          => esc_html__('No projects found.', 'alifytheme'),
		'not_found_in_trash' => esc_html__('No projects found in Trash.', 'alifytheme'),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array('slug' => 'project'),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 7,
		'menu_icon'          => 'dashicons-portfolio',
		'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
	);

	register_post_type('project', $args);
}
add_action('init', 'alifytheme_cpt_projects');

/**
 * Add custom taxonomy for Project Categories
 */
function alifytheme_project_taxonomies() {
	register_taxonomy('project_category', 'project', array(
		'labels' => array(
			'name'          => esc_html__('Project Categories', 'alifytheme'),
			'singular_name' => esc_html__('Project Category', 'alifytheme'),
			'add_new_item'  => esc_html__('Add New Category', 'alifytheme'),
		),
		'hierarchical' => true,
		'show_in_rest' => true,
		'rewrite'      => array('slug' => 'project-category'),
	));
}
add_action('init', 'alifytheme_project_taxonomies');

/**
 * Add custom fields to Projects
 */
function alifytheme_projects_meta_boxes() {
	add_meta_box(
		'project_details',
		esc_html__('Project Details', 'alifytheme'),
		'alifytheme_project_meta_box_callback',
		'project',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'alifytheme_projects_meta_boxes');

function alifytheme_project_meta_box_callback($post) {
	wp_nonce_field('alifytheme_project_meta', 'alifytheme_project_nonce');

	$client = get_post_meta($post->ID, '_project_client', true);
	$date = get_post_meta($post->ID, '_project_date', true);
	$tags = get_post_meta($post->ID, '_project_tags', true);
	$stack_image = get_post_meta($post->ID, '_project_stack_image', true);
	$short_desc = get_post_meta($post->ID, '_project_short_desc', true);
	?>
	<table class="form-table">
		<tr>
			<th><label for="project_client"><?php esc_html_e('Client Name', 'alifytheme'); ?></label></th>
			<td><input type="text" id="project_client" name="project_client" value="<?php echo esc_attr($client); ?>" class="widefat"></td>
		</tr>
		<tr>
			<th><label for="project_short_desc"><?php esc_html_e('Short Description', 'alifytheme'); ?></label></th>
			<td><textarea id="project_short_desc" name="project_short_desc" class="widefat" rows="3"><?php echo esc_textarea($short_desc); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="project_date"><?php esc_html_e('Project Date', 'alifytheme'); ?></label></th>
			<td><input type="text" id="project_date" name="project_date" value="<?php echo esc_attr($date); ?>" class="widefat" placeholder="2024"></td>
		</tr>
		<tr>
			<th><label for="project_tags"><?php esc_html_e('Tags (comma separated)', 'alifytheme'); ?></label></th>
			<td><input type="text" id="project_tags" name="project_tags" value="<?php echo esc_attr($tags); ?>" class="widefat"></td>
		</tr>
		<tr>
			<th><label for="project_stack_image"><?php esc_html_e('Stack Card Image URL', 'alifytheme'); ?></label></th>
			<td><input type="text" id="project_stack_image" name="project_stack_image" value="<?php echo esc_attr($stack_image); ?>" class="widefat"></td>
		</tr>
	</table>
	<?php
}

function alifytheme_project_save_meta($post_id) {
	if (!isset($_POST['alifytheme_project_nonce']) || !wp_verify_nonce($_POST['alifytheme_project_nonce'], 'alifytheme_project_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$fields = array('project_client', 'project_date', 'project_tags', 'project_stack_image', 'project_short_desc');
	foreach ($fields as $field) {
		if (isset($_POST[$field])) {
			update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
		}
	}
}
add_action('save_post_project', 'alifytheme_project_save_meta');
