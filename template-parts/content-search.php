<?php
/**
 * Template part for displaying results in search pages
 *
 * @package AlifyTheme
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<header class="entry-header">
		<?php the_title(sprintf('<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>

		<?php if ('post' === get_post_type()) : ?>
			<div class="entry-meta">
				<span class="posted-on"><?php echo get_the_date(); ?></span>
				<span class="byline"> by <?php echo get_the_author(); ?></span>
			</div>
		<?php endif; ?>
	</header>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>

	<footer class="entry-footer">
		<?php
		$categories_list = get_the_category_list(', ');
		if ($categories_list) {
			printf('<span class="cat-links">' . esc_html__('Posted in %1$s', 'alifytheme') . '</span>', $categories_list);
		}
		?>
	</footer>
</article>
