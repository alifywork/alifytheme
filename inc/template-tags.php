<?php
/**
 * Custom template tags for this theme
 *
 * @package AlifyTheme
 */

if (!function_exists('alifytheme_posted_on')) :
	/**
	 * Prints HTML with meta information for the current post-date/time.
	 */
	function alifytheme_posted_on() {
		$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
		if (get_the_time('U') !== get_the_modified_time('U')) {
			$time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
		}

		$time_string = sprintf(
			$time_string,
			esc_attr(get_the_date(DATE_W3C)),
			esc_html(get_the_date()),
			esc_attr(get_the_modified_date(DATE_W3C)),
			esc_html(get_the_modified_date())
		);

		echo '<span class="posted-on">' . $time_string . '</span>';
	}
endif;

if (!function_exists('alifytheme_posted_by')) :
	/**
	 * Prints HTML with meta information for the current author.
	 */
	function alifytheme_posted_by() {
		echo '<span class="byline"><span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span></span>';
	}
endif;

if (!function_exists('alifytheme_entry_footer')) :
	/**
	 * Prints HTML with meta information for the categories, tags and comments.
	 */
	function alifytheme_entry_footer() {
		if ('post' === get_post_type()) {
			$categories_list = get_the_category_list(', ');
			if ($categories_list) {
				printf('<span class="cat-links">' . esc_html__('Posted in %1$s', 'alifytheme') . '</span>', $categories_list);
			}

			$tags_list = get_the_tag_list('<span class="tags-links">', ', ', '</span>');
			if ($tags_list) {
				echo $tags_list;
			}
		}

		if (!is_single() && !post_password_required() && (comments_open() || get_comments_number())) {
			echo '<span class="comments-link">';
			comments_popup_link(
				esc_html__('Leave a Comment', 'alifytheme'),
				esc_html__('1 Comment', 'alifytheme'),
				esc_html__('% Comments', 'alifytheme')
			);
			echo '</span>';
		}
	}
endif;

if (!function_exists('alifytheme_post_thumbnail')) :
	/**
	 * Displays an optional post thumbnail.
	 */
	function alifytheme_post_thumbnail() {
		if (post_password_required() || is_attachment() || !has_post_thumbnail()) {
			return;
		}

		if (is_singular()) :
			?>
			<div class="post-thumbnail">
				<?php the_post_thumbnail(); ?>
			</div>
		<?php else : ?>
			<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
				<?php the_post_thumbnail('post-thumbnail', array('alt' => the_title_attribute('echo=0'))); ?>
			</a>
		<?php endif; ?>
	<?php
	}
endif;
