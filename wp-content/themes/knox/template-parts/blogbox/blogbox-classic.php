<article <?php thememount_sanitize_html_classes( post_class( 'thememount-box post thememount-box-blog-classic thememount-blogbox-format-'.get_post_format() )); ?>>
	<div class="tm-featured-outer-wrapper tm-post-featured-outer-wrapper">
		<?php //echo thememount_get_post_format_icon(); ?>
		<?php echo thememount_get_featured_media(); // Featured content ?>
	</div>
	<div class="tm_classicpost_meta">
	<?php
		echo thememount_social_share_box('post');
		echo thememount_get_post_format_icon();
	?>
	</div>
	<header class="entry-header">
		<?php if( !is_single() ) : ?>
			<?php if( 'quote' != get_post_format() && 'link' != get_post_format() ) : ?>
					<div class="tm-post-cat"><?php echo thememount_box_postcategory(); ?></div>
				<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
			<?php endif; ?>
		<?php endif; ?>
	</header><!-- .entry-header -->
	<?php if( 'quote' != get_post_format() ) : ?>
	<?php echo knox_entry_meta('blogclassic');  // blog post meta details ?>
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
</article>