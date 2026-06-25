				</div><!-- .site-content-inner -->
			</div><!-- .site-content -->
		</div><!-- .site-content-wrapper -->

		<footer id="colophon" class="site-footer">
		<?php if( thememount_socialbar_show()==true ): ?>
		<div class="tm_foter_social_bar"><div class="thememount-socialbox-wrapper"><?php echo thememount_get_socialbar_links(); ?></div></div>
		<?php endif; ?>
		<div class="footer_inner_wrapper footer<?php echo thememount_sanitize_html_classes(thememount_footer_row_class( 'full' )); ?>">
			<div class="site-footer-bg-layer tm-bg-layer"></div>
			<div class="site-footer-w">
				<div class="footer-rows">
					<div class="footer-rows-inner">
						<?php get_sidebar( 'first-footer' ); ?>
						<?php get_sidebar( 'second-footer' ); ?>
					</div><!-- .footer-inner -->
				</div><!-- .footer -->
				
				<?php get_sidebar( 'footer' ); ?>
				</div><!-- .footer-inner-wrapper -->
			</div><!-- .site-footer-inner -->
		</footer><!-- .site-footer -->

	</div><!-- #page .site -->

</div><!-- .main-holder -->

<!-- To Top -->
<a id="totop" href="#top" style="display: inline;"><i class="tm-knox-icon-angle-up"></i></a>

<?php get_template_part('template-parts/footer','search-form'); ?>

<?php wp_footer(); ?>
</body>
</html>
