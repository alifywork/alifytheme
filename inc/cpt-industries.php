<?php
/**
 * Register Industries Custom Post Type
 *
 * @package AlifyTheme
 */

function alifytheme_cpt_industries() {
	$labels = array(
		'name'               => esc_html__('Industries', 'alifytheme'),
		'singular_name'      => esc_html__('Industry', 'alifytheme'),
		'menu_name'          => esc_html__('Industries', 'alifytheme'),
		'name_admin_bar'     => esc_html__('Industry', 'alifytheme'),
		'add_new'            => esc_html__('Add New', 'alifytheme'),
		'add_new_item'       => esc_html__('Add New Industry', 'alifytheme'),
		'new_item'           => esc_html__('New Industry', 'alifytheme'),
		'edit_item'          => esc_html__('Edit Industry', 'alifytheme'),
		'view_item'          => esc_html__('View Industry', 'alifytheme'),
		'all_items'          => esc_html__('All Industries', 'alifytheme'),
		'search_items'       => esc_html__('Search Industries', 'alifytheme'),
		'not_found'          => esc_html__('No industries found.', 'alifytheme'),
		'not_found_in_trash' => esc_html__('No industries found in Trash.', 'alifytheme'),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array('slug' => 'industry'),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 6,
		'menu_icon'          => 'dashicons-building',
		'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
	);

	register_post_type('industry', $args);
}
add_action('init', 'alifytheme_cpt_industries');

/**
 * Add custom fields to Industries
 */
function alifytheme_industries_meta_boxes() {
	add_meta_box(
		'industry_details',
		esc_html__('Industry Details', 'alifytheme'),
		'alifytheme_industry_meta_box_callback',
		'industry',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'alifytheme_industries_meta_boxes');

function alifytheme_industry_meta_box_callback($post) {
	wp_nonce_field('alifytheme_industry_meta', 'alifytheme_industry_nonce');

	$icon = get_post_meta($post->ID, '_industry_icon', true);
	$short_desc = get_post_meta($post->ID, '_industry_short_desc', true);
	$slider_image = get_post_meta($post->ID, '_industry_slider_image', true);
	?>
	<table class="form-table">
		<tr>
			<th><label for="industry_icon"><?php esc_html_e('Phosphor Icon Class', 'alifytheme'); ?></label></th>
			<td><input type="text" id="industry_icon" name="industry_icon" value="<?php echo esc_attr($icon); ?>" class="widefat" placeholder="ph ph-factory"></td>
		</tr>
		<tr>
			<th><label for="industry_short_desc"><?php esc_html_e('Short Description', 'alifytheme'); ?></label></th>
			<td><textarea id="industry_short_desc" name="industry_short_desc" class="widefat" rows="3"><?php echo esc_textarea($short_desc); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="industry_slider_image"><?php esc_html_e('Slider Image URL', 'alifytheme'); ?></label></th>
			<td><input type="text" id="industry_slider_image" name="industry_slider_image" value="<?php echo esc_attr($slider_image); ?>" class="widefat"></td>
		</tr>
	</table>
	<?php
}

function alifytheme_industry_save_meta($post_id) {
	if (!isset($_POST['alifytheme_industry_nonce']) || !wp_verify_nonce($_POST['alifytheme_industry_nonce'], 'alifytheme_industry_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$fields = array('industry_icon', 'industry_short_desc', 'industry_slider_image');
	foreach ($fields as $field) {
		if (isset($_POST[$field])) {
			update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
		}
	}
}
add_action('save_post_industry', 'alifytheme_industry_save_meta');
