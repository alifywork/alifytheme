<?php
/**
 * Single Case Study Template
 *
 * @package AlifyTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>

		<?php
		$client     = get_post_meta(get_the_ID(), '_case_study_client', true);
		$industry   = get_post_meta(get_the_ID(), '_case_study_industry', true);
		$result     = get_post_meta(get_the_ID(), '_case_study_result', true);
		$short_desc = get_post_meta(get_the_ID(), '_case_study_short_desc', true);
		?>

		<section class="single-casestudy-hero">
			<div class="container">
				<div class="row">
					<div class="col-md-8">
						<?php if ($industry) : ?>
							<span class="casestudy-hero-tag"><?php echo esc_html($industry); ?></span>
						<?php endif; ?>
						<h1 class="casestudy-hero-title"><?php the_title(); ?></h1>
						<?php if ($client) : ?>
							<span class="casestudy-hero-client"><?php esc_html_e('Client:', 'alifytheme'); ?> <?php echo esc_html($client); ?></span>
						<?php endif; ?>
						<?php if ($short_desc) : ?>
							<p class="casestudy-hero-desc"><?php echo esc_html($short_desc); ?></p>
						<?php endif; ?>
						<?php if ($result) : ?>
							<div class="casestudy-hero-result">
								<span class="result-label"><?php esc_html_e('Key Result', 'alifytheme'); ?></span>
								<span class="result-value"><?php echo esc_html($result); ?></span>
							</div>
						<?php endif; ?>
					</div>
					<div class="col-md-4">
						<?php if (has_post_thumbnail()) : ?>
							<div class="casestudy-hero-image">
								<?php the_post_thumbnail('large'); ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="single-casestudy-content">
			<div class="container">
				<div class="row">
					<div class="col-md-8">
						<div class="casestudy-body">
							<?php the_content(); ?>
						</div>
					</div>
					<div class="col-md-4">
						<aside class="casestudy-sidebar">
							<div class="casestudy-sidebar-item">
								<h4><?php esc_html_e('Overview', 'alifytheme'); ?></h4>
								<?php if ($client) : ?>
									<p><strong><?php esc_html_e('Client:', 'alifytheme'); ?></strong> <?php echo esc_html($client); ?></p>
								<?php endif; ?>
								<?php if ($industry) : ?>
									<p><strong><?php esc_html_e('Industry:', 'alifytheme'); ?></strong> <?php echo esc_html($industry); ?></p>
								<?php endif; ?>
								<?php if ($result) : ?>
									<p><strong><?php esc_html_e('Result:', 'alifytheme'); ?></strong> <?php echo esc_html($result); ?></p>
								<?php endif; ?>
							</div>

							<div class="casestudy-sidebar-item">
								<h4><?php esc_html_e('More Case Studies', 'alifytheme'); ?></h4>
								<ul>
									<?php
									$other_studies = new WP_Query(array(
										'post_type'      => 'case_study',
										'posts_per_page' => 5,
										'post__not_in'   => array(get_the_ID()),
									));
									while ($other_studies->have_posts()) :
										$other_studies->the_post();
										?>
										<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
									<?php endwhile;
									wp_reset_postdata();
									?>
								</ul>
							</div>
						</aside>
					</div>
				</div>
			</div>
		</section>

	<?php endwhile; ?>
</main>

<?php
get_footer();
