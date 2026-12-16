<?php
/**
 * Menu Registration and Mega Menu Walker
 *
 * @package AlifyTheme
 */

/**
 * Register navigation menus
 */
function alifytheme_register_menus() {
	register_nav_menus(
		array(
			'primary'  => esc_html__('Primary Menu', 'alifytheme'),
			'footer'   => esc_html__('Footer Menu', 'alifytheme'),
			'mobile'   => esc_html__('Mobile Menu', 'alifytheme'),
			'mega'     => esc_html__('Mega Menu', 'alifytheme'),
		)
	);
}
add_action('after_setup_theme', 'alifytheme_register_menus');

/**
 * Add Megamenu meta box to menu items
 */
function alifytheme_megamenu_add_meta_box() {
	add_meta_box(
		'alifytheme-megamenu',
		esc_html__('Mega Menu Settings', 'alifytheme'),
		'alifytheme_megamenu_meta_box_callback',
		'nav-menu-item',
		'side',
		'high'
	);
}
add_action('admin_init', 'alifytheme_megamenu_add_meta_box');

/**
 * Mega Menu meta box callback
 */
function alifytheme_megamenu_meta_box_callback($item) {
	$megamenu_enabled = get_post_meta($item->ID, '_megamenu_enabled', true);
	$megamenu_columns = get_post_meta($item->ID, '_megamenu_columns', true);
	$megamenu_icon    = get_post_meta($item->ID, '_megamenu_icon', true);
	$megamenu_subtitle = get_post_meta($item->ID, '_megamenu_subtitle', true);
	?>
	<div class="megamenu-settings">
		<p>
			<label>
				<input type="checkbox" name="megamenu-enabled[<?php echo $item->ID; ?>]" value="1" <?php checked($megamenu_enabled, 1); ?>>
				<?php esc_html_e('Enable Mega Menu', 'alifytheme'); ?>
			</label>
		</p>
		<p>
			<label for="megamenu-columns-<?php echo $item->ID; ?>"><?php esc_html_e('Columns:', 'alifytheme'); ?></label>
			<select name="megamenu-columns[<?php echo $item->ID; ?>]" id="megamenu-columns-<?php echo $item->ID; ?>">
				<option value="2" <?php selected($megamenu_columns, '2'); ?>>2 Columns</option>
				<option value="3" <?php selected($megamenu_columns, '3'); ?>>3 Columns</option>
				<option value="4" <?php selected($megamenu_columns, '4'); ?>>4 Columns</option>
				<option value="5" <?php selected($megamenu_columns, '5'); ?>>5 Columns</option>
			</select>
		</p>
		<p>
			<label for="megamenu-icon-<?php echo $item->ID; ?>"><?php esc_html_e('Icon (Phosphor class):', 'alifytheme'); ?></label>
			<input type="text" name="megamenu-icon[<?php echo $item->ID; ?>]" id="megamenu-icon-<?php echo $item->ID; ?>" value="<?php echo esc_attr($megamenu_icon); ?>" placeholder="ph ph-house" class="widefat">
		</p>
		<p>
			<label for="megamenu-subtitle-<?php echo $item->ID; ?>"><?php esc_html_e('Subtitle:', 'alifytheme'); ?></label>
			<input type="text" name="megamenu-subtitle[<?php echo $item->ID; ?>]" id="megamenu-subtitle-<?php echo $item->ID; ?>" value="<?php echo esc_attr($megamenu_subtitle); ?>" class="widefat">
		</p>
	</div>
	<?php
}

/**
 * Save Mega Menu meta data
 */
function alifytheme_megamenu_save($menu_id, $menu_item_db_id) {
	$fields = array(
		'enabled'  => 'megamenu-enabled',
		'columns'  => 'megamenu-columns',
		'icon'     => 'megamenu-icon',
		'subtitle' => 'megamenu-subtitle',
	);

	foreach ($fields as $key => $field_name) {
		if (isset($_POST[$field_name][$menu_item_db_id])) {
			$value = sanitize_text_field($_POST[$field_name][$menu_item_db_id]);
			update_post_meta($menu_item_db_id, '_megamenu_' . $key, $value);
		} else {
			delete_post_meta($menu_item_db_id, '_megamenu_' . $key);
		}
	}
}
add_action('wp_update_nav_menu_item', 'alifytheme_megamenu_save', 10, 2);

/**
 * Mega Menu Walker
 */
class AlifyTheme_Mega_Menu_Walker extends Walker_Nav_Menu {

	/**
	 * Start Level
	 */
	public function start_lvl(&$output, $depth = 0, $args = null) {
		$indent = str_repeat("\t", $depth);

		// Check if parent item is mega menu
		$is_mega = false;
		if (!empty($this->current_item)) {
			$is_mega = get_post_meta($this->current_item, '_megamenu_enabled', true);
		}

		$classes = array('sub-menu');
		if ($is_mega && $depth === 0) {
			$classes[] = 'mega-menu';
			$columns = get_post_meta($this->current_item, '_megamenu_columns', true);
			if ($columns) {
				$classes[] = 'mega-menu--cols-' . $columns;
			}
		}

		$output .= sprintf(
			"\n%s<ul class=\"%s\">\n",
			$indent,
			esc_attr(implode(' ', $classes))
		);
	}

	/**
	 * Start Element
	 */
	public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
		$indent    = ($depth) ? str_repeat("\t", $depth) : '';
		$classes   = empty($item->classes) ? array() : (array) $item->classes;
		$classes[] = 'menu-item-' . $item->ID;

		// Add mega menu column class
		$megamenu_enabled = get_post_meta($item->ID, '_megamenu_enabled', true);
		if ($megamenu_enabled && $depth === 0) {
			$classes[] = 'menu-item--has-megamenu';
		}

		$class_names = implode(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
		$class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

		$id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args, $depth);
		$id = $id ? ' id="' . esc_attr($id) . '"' : '';

		$output .= $indent . '<li' . $id . $class_names . '>';

		$atts           = array();
		$atts['title']  = !empty($item->attr_title) ? $item->attr_title : '';
		$atts['target'] = !empty($item->target) ? $item->target : '';
		$atts['rel']    = !empty($item->xfn) ? $item->xfn : '';
		$atts['href']   = !empty($item->url) ? $item->url : '';

		if (!empty($item->attr_title)) {
			$atts['title'] = $item->attr_title;
		}

		$atts = apply_filters('nav_menu_link_attributes', $atts, $item, $args, $depth);

		$attributes = '';
		foreach ($atts as $attr => $value) {
			if (!empty($value)) {
				$value       = ('href' === $attr) ? esc_url($value) : esc_attr($value);
				$attributes .= ' ' . $attr . '="' . $value . '"';
			}
		}

		$item_output  = isset($args->before) ? $args->before : '';
		$item_output .= '<a' . $attributes . '>';
		$item_output .= (isset($args->link_before) ? $args->link_before : '') ;

		// Icon
		$icon = get_post_meta($item->ID, '_megamenu_icon', true);
		if ($icon) {
			$item_output .= '<i class="' . esc_attr($icon) . ' menu-item-icon"></i>';
		}

		$item_output .= apply_filters('the_title', $item->title, $item->ID);

		// Subtitle
		$subtitle = get_post_meta($item->ID, '_megamenu_subtitle', true);
		if ($subtitle) {
			$item_output .= '<span class="menu-item-subtitle">' . esc_html($subtitle) . '</span>';
		}

		$item_output .= (isset($args->link_after) ? $args->link_after : '');
		$item_output .= '</a>';
		$item_output .= isset($args->after) ? $args->after : '';

		$output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
	}

	/**
	 * Set current item for reference
	 */
	public function display_element($element, &$children_elements, $max_depth, $depth, $args, &$output) {
		$this->current_item = $element->ID;
		parent::display_element($element, $children_elements, $max_depth, $depth, $args, $output);
	}
}

/**
 * Display primary navigation menu
 */
function alifytheme_primary_menu() {
	if (has_nav_menu('primary')) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-menu primary-menu',
				'walker'         => new AlifyTheme_Mega_Menu_Walker(),
				'depth'          => 3,
			)
		);
	}
}

/**
 * Display footer navigation menu
 */
function alifytheme_footer_menu() {
	if (has_nav_menu('footer')) {
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'footer-menu',
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
	}
}

/**
 * Display mobile navigation menu
 */
function alifytheme_mobile_menu() {
	if (has_nav_menu('mobile')) {
		wp_nav_menu(
			array(
				'theme_location' => 'mobile',
				'container'      => 'div',
				'container_class' => 'mobile-menu-wrapper',
				'menu_class'     => 'mobile-menu',
				'depth'          => 2,
			)
		);
	}
}
