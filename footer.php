<?php
/**
 * The template for displaying the footer
 *
 * @package AlifyTheme
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="container">
			<?php if (is_active_sidebar('footer-1')) : ?>
				<div class="footer-widgets">
					<?php dynamic_sidebar('footer-1'); ?>
				</div>
			<?php endif; ?>

			<div class="site-info">
				<nav class="footer-navigation">
					<?php alifytheme_footer_menu(); ?>
				</nav>

				<p class="copyright">
					&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>.
					<?php esc_html_e('All rights reserved.', 'alifytheme'); ?>
				</p>
			</div>
		</div>
	</footer>
</div>

<?php wp_footer(); ?>
</body>
</html>
