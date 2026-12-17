<?php
/**
 * Register Services Custom Post Type
 *
 * @package AlifyTheme
 */

function alifytheme_cpt_services() {
	$labels = array(
		'name'               => esc_html__('Services', 'alifytheme'),
		'singular_name'      => esc_html__('Service', 'alifytheme'),
		'menu_name'          => esc_html__('Services', 'alifytheme'),
		'name_admin_bar'     => esc_html__('Service', 'alifytheme'),
		'add_new'            => esc_html__('Add New', 'alifytheme'),
		'add_new_item'       => esc_html__('Add New Service', 'alifytheme'),
		'new_item'           => esc_html__('New Service', 'alifytheme'),
		'edit_item'          => esc_html__('Edit Service', 'alifytheme'),
		'view_item'          => esc_html__('View Service', 'alifytheme'),
		'all_items'          => esc_html__('All Services', 'alifytheme'),
		'search_items'       => esc_html__('Search Services', 'alifytheme'),
		'not_found'          => esc_html__('No services found.', 'alifytheme'),
		'not_found_in_trash' => esc_html__('No services found in Trash.', 'alifytheme'),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array('slug' => 'service'),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 5,
		'menu_icon'          => 'dashicons-admin-tools',
		'supports'           => array('title', 'editor', 'thumbnail', 'excerpt'),
	);

	register_post_type('service', $args);
}
add_action('init', 'alifytheme_cpt_services');

/**
 * Add custom fields to Services
 */
function alifytheme_services_meta_boxes() {
	add_meta_box(
		'service_details',
		esc_html__('Service Details', 'alifytheme'),
		'alifytheme_service_meta_box_callback',
		'service',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'alifytheme_services_meta_boxes');

function alifytheme_service_meta_box_callback($post) {
	wp_nonce_field('alifytheme_service_meta', 'alifytheme_service_nonce');

	$icon = get_post_meta($post->ID, '_service_icon', true);
	$bento_image = get_post_meta($post->ID, '_service_bento_image', true);
	$bento_color = get_post_meta($post->ID, '_service_bento_color', true);
	$short_desc = get_post_meta($post->ID, '_service_short_desc', true);
	?>
	<table class="form-table">
		<tr>
			<th><label for="service_icon"><?php esc_html_e('Phosphor Icon Class', 'alifytheme'); ?></label></th>
			<td><input type="text" id="service_icon" name="service_icon" value="<?php echo esc_attr($icon); ?>" class="widefat" placeholder="ph ph-gear"></td>
		</tr>
		<tr>
			<th><label for="service_short_desc"><?php esc_html_e('Short Description', 'alifytheme'); ?></label></th>
			<td><textarea id="service_short_desc" name="service_short_desc" class="widefat" rows="3"><?php echo esc_textarea($short_desc); ?></textarea></td>
		</tr>
		<tr>
			<th><label for="service_bento_image"><?php esc_html_e('Bento Grid Image URL', 'alifytheme'); ?></label></th>
			<td><input type="text" id="service_bento_image" name="service_bento_image" value="<?php echo esc_attr($bento_image); ?>" class="widefat"></td>
		</tr>
		<tr>
			<th><label for="service_bento_color"><?php esc_html_e('Bento Grid Background Color', 'alifytheme'); ?></label></th>
			<td><input type="color" id="service_bento_color" name="service_bento_color" value="<?php echo esc_attr($bento_color ?: '#1032CF'); ?>"></td>
		</tr>
	</table>
	<?php
}

function alifytheme_service_save_meta($post_id) {
	if (!isset($_POST['alifytheme_service_nonce']) || !wp_verify_nonce($_POST['alifytheme_service_nonce'], 'alifytheme_service_meta')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$fields = array('service_icon', 'service_short_desc', 'service_bento_image', 'service_bento_color');
	foreach ($fields as $field) {
		if (isset($_POST[$field])) {
			update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
		}
	}
}
add_action('save_post_service', 'alifytheme_service_save_meta');
