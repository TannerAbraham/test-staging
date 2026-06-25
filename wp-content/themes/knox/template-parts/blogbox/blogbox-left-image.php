<article class="thememount-box thememount-box-blog thememount-blogbox-format-<?php echo get_post_format() ?> <?php echo thememount_sanitize_html_classes(thememount_post_class()); ?> thememount-box-view-left-image thememount-blog-box-view-left-image">
	<div class="post-item">
        <div class="col-md-6 thememount-box-img-left">
			<?php // You can use like this too - thememount_featured_media(); ?>
			<div class="tm-featured-outer-wrapper tm-post-featured-outer-wrapper">
				<?php echo thememount_get_post_format_icon(); ?>
				<?php echo thememount_get_featured_media( '', 'thememount-img-blog' ); // Featured content ?>
			</div>
		</div>
        <div class="thememount-box-content col-md-6">
			<div class="thememount-box-content-inner">
				<?php echo thememount_box_title(); ?>
				<?php echo knox_entry_meta(); ?>
				<div class="thememount-box-desc">
					<div class="thememount-box-desc-text"><?php echo thememount_blogbox_description(); ?></div>
					<div class="thememount-box-desc-footer">
						<?php // You can use like this too - thememount_blogbox_footer(); ?>
						<div class="thememount-blogbox-desc-footer">
							<div class="thememount-blogbox-footer-readmore">
								<?php echo thememount_blogbox_readmore(); ?>
							</div>
						</div>
					</div>
				</div>
            </div>
        </div>
	</div>
</article>
