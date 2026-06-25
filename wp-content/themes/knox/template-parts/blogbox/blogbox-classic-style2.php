<article <?php thememount_sanitize_html_classes( post_class( 'thememount-box post thememount-box-blog-style2 thememount-blogbox-format-'.get_post_format() )); ?>>

	<div class="thememount-post-left">
		<?php thememount_entry_date(); ?>
		<?php echo thememount_get_post_format_icon(); ?>
	</div>

	<div class="thememount-post-right">
			<div class="tm-featured-outer-wrapper tm-post-featured-outer-wrapper">
		<?php echo thememount_get_featured_media(); // Featured content ?>
	</div>
	
	<?php if( 'quote' != get_post_format() && 'link' != get_post_format() ) : ?>
		<?php echo knox_blogstyle2_meta('blogclassic');  // blog post meta details ?>
	<?php endif; ?>
	
	
	<header class="entry-header">
		<?php if( !is_single() ) : ?>
			<?php if( 'quote' != get_post_format() && 'link' != get_post_format() ) : ?>
				<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
			<?php endif; ?>
		<?php endif; ?>
	</header><!-- .entry-header -->
	
	
	<?php if( 'quote' != get_post_format() ) : ?>
		<div class="entry-content">
		
		<div class="thememount-box-desc-text"><?php echo thememount_blogbox_description(); ?></div>
		
			<?php echo thememount_social_share_box('post'); ?>
			<div class="thememount-blogbox-desc-footer">
				<div class="thememount-blogbox-footer-readmore">
					<?php echo thememount_blogbox_readmore(); ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
   </div>
   
   	<div class="clearfix"></div>
</article>
