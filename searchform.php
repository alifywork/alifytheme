<?php
/**
 * Template for displaying the search form
 *
 * @package AlifyTheme
 */

?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
	<label class="screen-reader-text" for="search-field">
		<?php esc_html_e('Search for:', 'alifytheme'); ?>
	</label>
	<input
		type="search"
		id="search-field"
		class="search-field"
		placeholder="<?php echo esc_attr_x('Search &hellip;', 'placeholder', 'alifytheme'); ?>"
		value="<?php echo get_search_query(); ?>"
		name="s"
	/>
	<button type="submit" class="search-submit">
		<?php echo esc_html_x('Search', 'submit button', 'alifytheme'); ?>
	</button>
</form>
