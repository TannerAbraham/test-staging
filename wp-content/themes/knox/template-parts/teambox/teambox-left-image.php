<article class="thememount-box thememount-box-team thememount-box-view-left-image thememount-team-box-view-left-image">
	<div class="col-md-6 thememount-box-img-left">
		<?php echo thememount_wp_kses(thememount_featured_image('thememount-img-team-member')); ?>
		<div class="thememount-box-social-links">
			<?php echo thememount_box_team_social_links(); ?>
		</div>	
	</div>
	<div class="col-md-6 thememount-box-img-right thememount-box-content">
		<div class="thememount-box-content-inner">
			<div class="thememount-box-title"><?php echo thememount_wp_kses(thememount_box_title()); ?></div>
			<div class="thememount-box-footer"><?php echo thememount_get_meta( 'thememount_team_member_details', 'tm_team_info' , 'team_details_line_position' ); ?></div>
			<?php echo thememount_wp_kses( thememount_short_desc(), 'short_desc' ); ?>
			<?php echo thememount_wp_kses( thememount_team_member_meta_details() ); ?>
		</div>
	</div>
</article>
