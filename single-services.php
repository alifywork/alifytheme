<?php
/**
 * Single Service Template
 *
 * @package AlifyTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php while (have_posts()) : ?>
		<?php the_post(); ?>

		<?php
		$icon       = get_post_meta(get_the_ID(), '_service_icon', true);
		$short_desc = get_post_meta(get_the_ID(), '_service_short_desc', true);
		?>

		<section class="single-service-hero">
			<div class="container">
				<div class="row">
					<div class="col-md-8">
						<?php if ($icon) : ?>
							<i class="<?php echo esc_attr($icon); ?> service-hero-icon"></i>
						<?php endif; ?>
						<h1 class="service-hero-title"><?php the_title(); ?></h1>
						<?php if ($short_desc) : ?>
							<p class="service-hero-desc"><?php echo esc_html($short_desc); ?></p>
						<?php endif; ?>
					</div>
					<div class="col-md-4">
						<?php if (has_post_thumbnail()) : ?>
							<div class="service-hero-image">
								<?php the_post_thumbnail('large'); ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<section class="single-service-content">
			<div class="container">
				<div class="row">
					<div class="col-md-8">
						<div class="service-body">
							<?php the_content(); ?>
						</div>
					</div>
					<div class="col-md-4">
						<aside class="service-sidebar">
							<h3><?php esc_html_e('Other Services', 'alifytheme'); ?></h3>
							<ul>
								<?php
								$other_services = new WP_Query(array(
									'post_type'      => 'service',
									'posts_per_page' => 6,
									'post__not_in'   => array(get_the_ID()),
								));
								while ($other_services->have_posts()) :
									$other_services->the_post();
									?>
									<li><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></li>
								<?php endwhile;
								wp_reset_postdata();
								?>
							</ul>
						</aside>
					</div>
				</div>
			</div>
		</section>

	<?php endwhile; ?>
</main>

<?php
get_footer();
