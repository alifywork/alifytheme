<?php
/**
 * Template part for displaying posts
 *
 * @package AlifyTheme
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php
		if (is_singular()) :
			the_title('<h1 class="entry-title">', '</h1>');
		else :
			the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
		endif;

		if ('post' === get_post_type()) :
			?>
			<div class="entry-meta">
				<?php
				echo '<span class="posted-on">' . get_the_date() . '</span>';
				echo '<span class="byline"> by ' . get_the_author() . '</span>';
				?>
			</div>
		<?php endif; ?>
	</header>

	<?php if (has_post_thumbnail()) : ?>
		<div class="post-thumbnail">
			<?php the_post_thumbnail(); ?>
		</div>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		if (is_singular()) :
			the_content();
		else :
			the_excerpt();
		endif;
		?>
	</div>

	<footer class="entry-footer">
		<?php
		$categories_list = get_the_category_list(', ');
		if ($categories_list) {
			printf('<span class="cat-links">' . esc_html__('Posted in %1$s', 'alifytheme') . '</span>', $categories_list);
		}

		$tags_list = get_the_tag_list('<span class="tags-links">', ', ', '</span>');
		if ($tags_list) {
			echo $tags_list;
		}
		?>
	</footer>
</article>
