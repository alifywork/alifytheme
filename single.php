<?php
/**
 * The template for displaying all single posts
 *
 * @package AlifyTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while (have_posts()) :
		the_post();
		get_template_part('template-parts/content', get_post_format());

		the_post_navigation(
			array(
				'prev_text' => '<span class="screen-reader-text">' . esc_html__('Previous Post', 'alifytheme') . '</span><span>%title</span>',
				'next_text' => '<span class="screen-reader-text">' . esc_html__('Next Post', 'alifytheme') . '</span><span>%title</span>',
			)
		);

		if (comments_open() || get_comments_number()) :
			comments_template();
		endif;

	endwhile;
	?>
</main>

<?php
get_sidebar();
get_footer();
