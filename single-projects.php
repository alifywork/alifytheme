<?php
/**
 * Single Project Template
 *
 * @package AlifyTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>

		<?php
		$client     = get_post_meta(get_the_ID(), '_project_client', true);
		$date       = get_post_meta(get_the_ID(), '_project_date', true);
		$tags       = get_post_meta(get_the_ID(), '_project_tags', true);
		$short_desc = get_post_meta(get_the_ID(), '_project_short_desc', true);
		?>

		<section class="single-project-hero">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<?php if (has_post_thumbnail()) : ?>
							<div class="project-hero-image">
								<?php the_post_thumbnail('large'); ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="single-project-content">
			<div class="container">
				<div class="row">
					<div class="col-md-8">
						<h1 class="project-title"><?php the_title(); ?></h1>
						<?php if ($short_desc) : ?>
							<p class="project-subtitle"><?php echo esc_html($short_desc); ?></p>
						<?php endif; ?>
						<div class="project-body">
							<?php the_content(); ?>
						</div>
					</div>
					<div class="col-md-4">
						<aside class="project-meta-sidebar">
							<?php if ($client) : ?>
								<div class="project-meta-item">
									<span class="project-meta-label"><?php esc_html_e('Client', 'alifytheme'); ?></span>
									<span class="project-meta-value"><?php echo esc_html($client); ?></span>
								</div>
							<?php endif; ?>
							<?php if ($date) : ?>
								<div class="project-meta-item">
									<span class="project-meta-label"><?php esc_html_e('Year', 'alifytheme'); ?></span>
									<span class="project-meta-value"><?php echo esc_html($date); ?></span>
								</div>
							<?php endif; ?>
							<?php if ($tags) : ?>
								<div class="project-meta-item">
									<span class="project-meta-label"><?php esc_html_e('Technologies', 'alifytheme'); ?></span>
									<span class="project-meta-value"><?php echo esc_html($tags); ?></span>
								</div>
							<?php endif; ?>
							<?php
							$categories = get_the_terms(get_the_ID(), 'project_category');
							if ($categories && !is_wp_error($categories)) :
								?>
								<div class="project-meta-item">
									<span class="project-meta-label"><?php esc_html_e('Category', 'alifytheme'); ?></span>
									<span class="project-meta-value">
										<?php echo esc_html(join(', ', wp_list_pluck($categories, 'name'))); ?>
									</span>
								</div>
							<?php endif; ?>
						</aside>
					</div>
				</div>
			</div>
		</section>

		<section class="single-project-nav">
			<div class="container">
				<div class="row">
					<div class="col-12">
						<?php
						$prev = get_previous_post();
						$next = get_next_post();
						?>
						<div class="project-nav-links">
							<?php if ($prev) : ?>
								<a href="<?php echo esc_url(get_permalink($prev)); ?>" class="project-nav-prev">
									&larr; <?php echo esc_html($prev->post_title); ?>
								</a>
							<?php endif; ?>
							<?php if ($next) : ?>
								<a href="<?php echo esc_url(get_permalink($next)); ?>" class="project-nav-next">
									<?php echo esc_html($next->post_title); ?> &rarr;
								</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</section>

	<?php endwhile; ?>
</main>

<?php
get_footer();
