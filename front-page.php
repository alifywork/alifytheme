<?php
/**
 * The front page template file
 *
 * @package AlifyTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	while (have_posts()) :
		the_post();
		get_template_part('template-parts/content', 'front-page');
	endwhile;
	?>
</main>

<?php
get_footer();
