<?php
/*
 *	Flyout styles output to wp_head()
 *
 * 	@author		Kerry Kline
 * 	@copyright	Copyright (c) 2015, Kerry Kline
 * 	@link		http://www.bnecreative.com
 *	@package	BNE Flyouts
 *
*/



/*
 *	Per Flyout Custom CSS
 *	Loops through each published Flyout and grabs only the custom CSS styles
 *	then adds it into wp_head.
 *
 *	@since v1.0
 *	@updated v1.3
 *
*/
function bne_flyout_custom_css_wp_head() {

	// Loop through all Flyouts
	$query = new WP_Query( array( 'post_type' => 'bne_flyout', 'posts_per_page' => -1 ) );
	if( $query->have_posts() ) { ?>

<!-- Flyout Custom CSS -->
<style type="text/css">
<?php while( $query->have_posts() ) : $query->the_post();

	// Get Flyout ID
	$flyout_id = get_the_ID();


	/*
	 *	Flyout Size
	 *	The Flyout Size determines the width or height
	 *	of the Flyout and also the off-canvas distance.
	 *
	 *	@since v1.2
	 *
	*/
	$flyout_size = get_post_meta( $flyout_id, 'bne_flyout_size', true );


	/*
	 *	Legacy Flyout Size
	 *	Backwords Compatibility for bne_flyout_container_width meta_key
	 *	shown above. Let's use the previous meta_key for those that
	 *	have not updated their Flyouts yet.
	 *
	 *	@since v1.2
	 *
	*/
	$flyout_size_legacy = get_post_meta( $flyout_id, 'bne_flyout_container_width', true );
	if( !$flyout_size && $flyout_size_legacy ) {
		$flyout_size = $flyout_size_legacy;
	}


	/*
	 *	Flyout Size and Location CSS
	 *	Note: Width is re-added here for top/bottom to satisfy iframes and google maps.
	 *
	*/
	$flyout_location = get_post_meta( $flyout_id, 'bne_flyout_location', true );
	if( 'Left Side' == $flyout_location ) {
		$flyout_size_css = 'width:'.$flyout_size.'px; left:-'.$flyout_size.'px;';
	} elseif( 'Right Side' == $flyout_location ) {
		$flyout_size_css = 'width:'.$flyout_size.'px; right:-'.$flyout_size.'px;';
	} elseif( 'Top Side' == $flyout_location ) {
		$flyout_size_css = 'height:'.$flyout_size.'px; top:-'.$flyout_size.'px; width: 100vw;';
	} elseif( 'Bottom Side' == $flyout_location ) {
		$flyout_size_css = 'height:'.$flyout_size.'px; bottom:-'.$flyout_size.'px; width: 100vw;';
	}


	/*
	 *	Flyout Styles
	 *
	*/
	$flyout_bg_color 		= get_post_meta( $flyout_id, 'bne_flyout_background_color', true );
	$flyout_bg_image 		= get_post_meta( $flyout_id, 'bne_flyout_background_image', true );
	$flyout_bg_repeat 		= get_post_meta( $flyout_id, 'bne_flyout_background_image_repeat', true );
	$flyout_bg_position 	= get_post_meta( $flyout_id, 'bne_flyout_background_image_position', true );
	$body_color 			= get_post_meta( $flyout_id, 'bne_flyout_content_font_color', true );
	$link_color 			= get_post_meta( $flyout_id, 'bne_flyout_content_font_link_color', true );
	$header_color 			= get_post_meta( $flyout_id, 'bne_flyout_content_font_header_color', true );



	/*
	 *	Output the CSS Styles for each Flyout
	*/
	?>
	#flyout-content-id-<?php echo $flyout_id; ?> { <?php echo $flyout_size_css; ?> }
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content { color: <?php echo $body_color; ?>; }
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content a,
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content a:hover,
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content a:visited { color: <?php echo $link_color; ?>; }
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content h1,
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content h2,
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content h3,
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content h4,
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content h5,
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content h6 { color: <?php echo $header_color; ?>; }
	<?php if( $flyout_bg_color && !$flyout_bg_image ) { ?>
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content {
		background-color: <?php echo $flyout_bg_color; ?>;
	}
	<?php } elseif( $flyout_bg_image && $flyout_bg_repeat == 'no-repeat' ) { ?>
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content {
		background-color: <?php echo $flyout_bg_color; ?>;
		background-image: url('<?php echo $flyout_bg_image; ?>') !important;
		background-repeat: <?php echo $flyout_bg_repeat; ?>;
		background-position: <?php echo $flyout_bg_position; ?>;
		background-attachment: scroll;
		background-size: cover;
	}
	<?php } elseif( $flyout_bg_image ) { ?>
	#flyout-content-id-<?php echo $flyout_id; ?> .flyout-content {
		background-color: <?php echo $flyout_bg_color; ?>;
		background-image: url('<?php echo $flyout_bg_image; ?>') !important;
		background-repeat: <?php echo $flyout_bg_repeat; ?>;
		background-position: <?php echo $flyout_bg_position; ?>;
		background-attachment: scroll;
	}
	<?php } ?>

<?php endwhile; ?>
</style>
<!-- END Flyout Custom CSS -->
	<?php }

	// Restore original Post Data
	wp_reset_postdata();

}
add_action( 'wp_head', 'bne_flyout_custom_css_wp_head' );