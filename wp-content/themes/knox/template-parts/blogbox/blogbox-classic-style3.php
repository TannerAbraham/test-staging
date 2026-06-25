<article <?php thememount_sanitize_html_classes( post_class( 'thememount-box post thememount-box-blog-style3 thememount-blogbox-format-'.get_post_format() )); ?>>



		<div class="thememount-post-wrapper">
			<?php echo thememount_get_featured_media(); // Featured content ?>
			
		<div class="postcontent">	
			<?php if( 'quote' != get_post_format() ) : ?>
			<div class="thememount-post-left">
				<?php thememount_entry_date(); ?>
				<?php echo thememount_social_share_box('post'); ?>
			</div>
			<?php endif; ?>
			
			<header class="entry-header">
				<?php if( !is_single() ) : ?>
					<?php if( 'quote' != get_post_format() && 'link' != get_post_format() ) : ?>
						<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
					<?php endif; ?>
				<?php endif; ?>
					<?php if( 'quote' != get_post_format() && 'link' != get_post_format() ) : ?>
		
	<?php endif; ?>
			</header><!-- .entry-header -->
			<div class="categorytag"><?php echo knox_blogstyle2_meta('blogclassic');  // blog post meta details ?></div>
			<div class="thememount-post-righticon">
				<div class="thememount-entry-icon-wrapper">
			<?php echo thememount_get_post_format_icon(); ?>
				</div>
			</div>
			<?php if( 'quote' != get_post_format() ) : ?>
			<div class="entry-content">
			<?php
			the_content( sprintf(
				esc_html__( 'Read More %s', 'knox' ),
				the_title( '<span class="screen-reader-text">', '</span>', false )
			) );
			
			// pagination if any
			wp_link_pages( array(
				'before'      => '<div class="page-links">' . esc_html__( 'Pages:', 'knox' ),
				'after'       => '</div>',
				'link_before' => '<span class="page-number">',
				'link_after'  => '</span>',
			) );
			?>
			
		</div><!-- .entry-content -->
			<?php endif; ?>
	
		

		</div>
	</div>
	<div class="clearfix"></div>
</article>
