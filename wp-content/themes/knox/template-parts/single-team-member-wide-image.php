<?php
/*
 *
 *  Single Team member - Wide image
 *
 */

?>

<div class="tm-team-member-single-content-wrapper tm-team-member-view-<?php echo sanitize_html_class( thememount_team_member_single_view() ); ?>">

	<?php echo thememount_social_share_box('team-member'); /* Social share */ ?>

	<div class="tm-team-member-single-content row">

		<div class="thememount-team-member-single-featured-area col-xs-12 col-sm-6 col-md-6 col-lg-6">
			<?php echo thememount_get_featured_media(); ?>
			
		</div><!-- .thememount-team-member-single-featured-area -->
		
		
		
		<div class="thememount-team-member-single-content-area col-xs-12 col-sm-6 col-md-6 col-lg-6">
			
			<div class="tm-team-member-single-list row">
				
				<div class="tm-team-member-single-title-wrapper col-xs-12 col-sm-6 col-md-6 col-lg-6"><!-- flexible width valo class ahiya lagavvano che.. pending work -->
					<h2 class="tm-team-member-single-title"><?php the_title(); ?></h2>
					<?php echo thememount_wp_kses( thememount_team_member_single_meta( 'position' ) ); ?>
					
				</div>
				
				<div class="tm-team-member-single-social col-xs-12 col-sm-6 col-md-6 col-lg-6">
					<?php echo thememount_wp_kses( thememount_box_team_social_links(), 'box_team_social_links' ); ?>
				</div>
				
			</div><!-- .tm-team-member-single-list.row -->
			
			<div class="tm-team-member-single-excerpt">
				<?php echo thememount_wp_kses( thememount_team_member_single_excerpt() ); ?>
			</div>
			
			<div class="tm-team-member-single-meta-details">
				<?php echo thememount_wp_kses( thememount_team_member_meta_details() ); ?>
				<?php // You can use like this too - thememount_wp_kses( thememount_team_member_single_meta( 'phone' ) ); ?>
				<?php // You can use like this too - thememount_wp_kses( thememount_team_member_single_meta( 'email' ) ); ?>
				<?php // You can use like this too - thememount_wp_kses( thememount_team_member_single_meta( 'website' ) ); ?>
			</div>
			
			<div class="tm-team-member-single-extra-meta-details">
				<?php echo thememount_team_member_extra_details(); ?>
			</div>
		
		</div><!-- .thememount-team-member-single-content-area -->
		
	</div><!-- .row -->
	
	
	<div class="tm-team-member-single-content-wrapper">
		<?php echo thememount_team_member_content(); ?>
	</div><!-- .tm-team-member-single-content-wrapper -->
	
	
	

</div>


<?php edit_post_link( esc_html__( 'Edit', 'knox' ), '<footer class="entry-footer"><span class="edit-link">', '</span></footer><!-- .entry-footer -->' ); ?>
