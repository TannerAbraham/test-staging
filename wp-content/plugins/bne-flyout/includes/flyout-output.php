<?php
/*
 *	Flyout output to wp_footer()
 *
 * 	@author		Kerry Kline
 * 	@copyright	Copyright (c) 2015, Kerry Kline
 * 	@link		http://www.bnecreative.com
 *	@package	BNE Flyouts
 *
 *
*/


/*
 *	Loop through available Flyouts and sent to frontend.
 *	Output to wp_footer()
 *
 *	@since 		v1.0
 *	@updated 	v1.4.1
 *
*/
function bne_flyout_footer_output() {


	// Get Current Page ID for Restrictions
	$page_id = get_the_ID();


	// Query args
	$query_args = array(
		'post_type' 		=> 	'bne_flyout',
		'posts_per_page'	=> 	-1
	);


	// Setup the Query
	$flyout_query = new WP_Query( $query_args );
	if( $flyout_query->have_posts() ) { 
		
		
		?>

		<!-- BNE Flyouts -->
		<div class="bne-flyout-wrapper">

			<div class="flyout-overlay flyout-overlay-ios"></div>


			<?php while ( $flyout_query->have_posts() ) : $flyout_query->the_post();
				
				
				// Set the Flyout ID
				$flyout_id = get_the_id();
 			 	
 			 			 	
				/*
				 *	Flyout Display Restrictions
				 *
				 *	Check if the Flyout settings have a page, user role,
				 *	or custom restriction set. By default, all Flyouts
				 *	are shown on all pages.
				 *
				*/
  			 	$skip = false;
				$restricted_pages = get_post_meta( $flyout_id, 'bne_flyout_restrictions', true );
 				$restricted_users = get_post_meta( $flyout_id, 'bne_flyout_restrictions_user_role', true );
 								
				// Check Page Restrictions
				if( $restricted_pages ) {
					if( !in_array( $page_id, $restricted_pages ) ) {
						$skip = true;
					}
				}
					
					
				// Check User Role Restrictions
				if( $restricted_users ) {
					// Set role for non-logged in users
					$current_user_role = 'non_users';
					// If logged in get their role
					if( is_user_logged_in() ) {
						$user = wp_get_current_user();
						$current_user_role = $user->roles[0];
					}
					if( !in_array( $current_user_role, $restricted_users ) ) {
						$skip = true;
					}
				}


				// Check Custom Restrictions
				$skip = apply_filters( 'bne_flyout_custom_restrictions', $skip, $flyout_id );
				

				
				/*
				 *	Skip It!
				 *
				 *	If restriction is found to be true,
				 *	let's skip this Flyout and go onto the next one
				 *	in the query.
				 *
				*/
				if( $skip === true ) { continue; }
				
				
				/*
				 *	Set the Flyout Location
				 *
				 *	For backwards compadibility, we only need the first word
				 *	of the meta_value, and then lowercase it.
				 *
				*/
				$flyout_location = strtolower( strtok( get_post_meta( $flyout_id, 'bne_flyout_location', true ), ' ' ) );



				/*
				 *	Set the Flyout Displacement for sidr.js
				 *
				 *	Note: (true = push, false = slide)
				 *
				*/
				$displacement = get_post_meta( $flyout_id, 'bne_flyout_displacement', true );
				if( 'true' == $displacement ) {
					$displacement_class = 'push';
				} else {
					$displacement_class = 'slide';
				}


	
				/*
				 *	Get Trigger Fields and defaults
				 *
				 *	Note: $trigger_location - For backwards compadibility, we only
				 *	need the first word of the meta_value, and then lowercase it.
				 *
				*/
				$trigger_type 				= strtolower( get_post_meta( $flyout_id, 'bne_flyout_trigger_type', true ) );
				$trigger_location 			= strtolower( strtok( get_post_meta( $flyout_id, 'bne_flyout_trigger_location', true ), ' ' ) );
				$trigger_position 			= get_post_meta( $flyout_id, 'bne_flyout_trigger_position_top', true );
				$trigger_btn_label 			= get_post_meta( $flyout_id, 'bne_flyout_trigger_button_label', true );
				$trigger_btn_color 			= get_post_meta( $flyout_id, 'bne_flyout_trigger_background_color', true );
				$trigger_image_id 			= get_post_meta( $flyout_id, 'bne_flyout_trigger_image_id', true );
				$trigger_page 				= get_post_meta( $flyout_id, 'bne_flyout_trigger_page', true );
				$trigger_page_target 		= get_post_meta( $flyout_id, 'bne_flyout_trigger_page_target', true );
				$trigger_visibilities 		= get_post_meta( $flyout_id, 'bne_flyout_trigger_visibility', true );
				$trigger_styles 			= '';
				$trigger_visiblity_class 	= null;
			
			
			
				/*
				 *	Set Trigger Position
				 *
				 *	@legacy prior to v1.2.7 - If the position is "only" a number
				 *	and does not include %, px, em, etc... add the "%" after it.
				 *	This field is now a text field and not a numeric field to allow unit choices.
				 *
				*/
				if( is_numeric( $trigger_position ) ) {
					$trigger_position = $trigger_position.'%';
				}
			
			
			
				/*
				 *	Set Trigger Position from Browser Edge
				 *
				 *	The trigger position is based on the browser side. If left/right
				 *	we need to start from the top of the window. If top/bottom start
				 *	from the left.
				 *
				*/
				if( 'left' == $trigger_location ||  'right' == $trigger_location ) {
					$trigger_styles .= 'top: '.$trigger_position.'; ';
				} else {
					$trigger_styles .= 'left: '.$trigger_position.'; ';
				}
			
			
			
				/*
				 *	Set Trigger Styles
				 *
				*/
				if( $trigger_btn_color && 'button' == $trigger_type ) {
					$trigger_styles .= 'background-color: '.$trigger_btn_color.'; ';
				}
			
			

				/*
				 *	Trigger Visibility Class
				 *
				 *	Used for responsive hiding of the trigger based on screen size.
				 *
				*/
				if( $trigger_visibilities ) {
					$trigger_visiblity_class = implode( ' ', $trigger_visibilities );
				}
				

				/*
				 *	Set Final Trigger Classes
				 *	Includes the ID, location, and responsive visibility options
				 *
				*/
				$trigger_class = 'flyout-trigger-id-'.$flyout_id.' flyout-trigger trigger-'.$trigger_location.' '.$trigger_visiblity_class;
			
	

				// Build out individual Flyout containers
				echo '<div id="flyout-container-id-'.$flyout_id.'">';


					// Output the Trigger
					if( 'hide' != $trigger_type ) {
					
						echo '<div class="'.$trigger_class.' trigger-'.$trigger_type.'" style="'.$trigger_styles.'">';
							
							// Check if this trigger is actually just a link.
							if( $trigger_page ) {
								echo '<a href="'.esc_url( $trigger_page ).'" target="'.$trigger_page_target.'" title="'.the_title_attribute( 'echo=0' ).'">';
							}
							
								// Button Trigger
								if( 'button' == $trigger_type ) {
									echo $trigger_btn_label;
								
								// Image Trigger
								} elseif( 'image' == $trigger_type ) {
									echo wp_get_attachment_image ( $trigger_image_id, 'full' );
								}
							
							// Close the link
							if( $trigger_page ) {
								echo '</a>';
							}
	
						echo '</div>';
						
						
						/*
						 *	Because this Flyout is set with a Page Link Trigger, we can
						 *	skip the rest of the flyout output and continue on to the
						 *	next one.
						 *
						*/
						if( $trigger_page ) {
							echo '</div><!-- #flyout-container (end) -->';
							continue;
						}

					} // END TRIGGER



					/*
					 *	Enqueue sidr.js and Init Sidr to this Flyout
					 *
					 *	Outputs the needed Sidr config for this Flyout and attaches it
					 *	after sidr.js is called allowing jquery to also be in the footer.
					 *
					*/
					wp_enqueue_script( 'sidr' );
					
					wp_add_inline_script( 'sidr', '
						jQuery(document).ready(function($){
						    $(".flyout-trigger-id-'.$flyout_id.'").sidr({
								name: "flyout-content-id-'.$flyout_id.'",
								side: "'.$flyout_location.'",
								displace: '.$displacement.',
								speed: 300,
								onOpen: function(name) {
									$(".flyout-overlay").fadeIn(300).toggleClass("active");
									$("#flyout-content-id-'.$flyout_id.'").toggleClass("flyout-open");
								    $(".flyout-overlay, .flyout-close").on("click", function() {
										$.sidr("close", "flyout-content-id-'.$flyout_id.'");
									});
								},
								onClose: function(name) {
									$(".flyout-overlay").fadeOut(300).toggleClass("active");
									$("#flyout-content-id-'.$flyout_id.'").toggleClass("flyout-open");
								}
						    });
						});
					');
					?>

					<!-- Build Flyout Content -->
					<div id="flyout-content-id-<?php echo $flyout_id; ?>" class="sidr">
						<div class="flyout-content <?php echo $displacement_class; ?>">

							<!-- Flyout Header Buttons -->
							<div class="flyout-header-buttons">
								<div class="flyout-close-button flyout-close">
									<svg class="bne-icon-svg bne-icon-close" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"><path d="M24 20.188l-8.315-8.209 8.2-8.282-3.697-3.697-8.212 8.318-8.31-8.203-3.666 3.666 8.321 8.24-8.206 8.313 3.666 3.666 8.237-8.318 8.285 8.203z"/></svg>
								</div>
								<?php if( current_user_can( 'edit_pages' ) ) { ?>
									<a class="flyout-edit-button" href="<?php echo get_edit_post_link( $flyout_id ); ?>" target="_blank">
										<svg class="bne-icon-svg bne-icon-edit" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24"><path d="M7.127 22.562l-7.127 1.438 1.438-7.128 5.689 5.69zm1.414-1.414l11.228-11.225-5.69-5.692-11.227 11.227 5.689 5.69zm9.768-21.148l-2.816 2.817 5.691 5.691 2.816-2.819-5.691-5.689z"/></svg>
									</a>
								<?php } ?>
							</div>


							<?php
								
								/*
								 *	Dev - bne_flyout_content_before()
								 *	Allows Devs to hook custom content BEFORE Flyout content
								 *
								*/
								do_action( 'bne_flyout_content_before' );
								
								
								/*
								 *	Flyout Content
								 *	
								 *	Just in case, let's pull in the v1.2.x content field if the user
								 *	has not updated the flyout database yet. If the Flyout has been
								 *	updated, use the default WP Editor and apply bne_flyout_the_content filter
								 *	to get_the_content to allow oembeds, formatting, and shortcodes.
								 *
								*/
								if( !get_the_content() ) {
									$flyout_content = apply_filters( 'bne_flyout_the_content', get_post_meta( $flyout_id, 'bne_flyout_content', true ) );
								} else {
									$flyout_content = apply_filters( 'bne_flyout_the_content', get_the_content() );
								}


								/*
								 *	Flyout Menu
								 *
								*/
								$flyout_menu = get_post_meta( $flyout_id, 'bne_flyout_custom_menu', true );
								$has_menu = false;
								if( $flyout_menu ) {
									$has_menu = true;
									$flyout_menu = wp_nav_menu( array( 
										'menu' 				=> 	$flyout_menu,
										'menu_class' 		=> 	'menu flyout-menu-wrapper',
										'echo' 				=> 	false,
										'container_class' 	=> 	'flyout-menu'
									) );
								}
								

								/*
								 *	Setup the Flyout Content Order
								 *
								*/
								$flyout_content_order = get_post_meta( $flyout_id, 'bne_flyout_content_order', true );
								
								// Content then Menu
								if( !$flyout_content_order || $flyout_content_order == 1 ) {
									echo '<div class="flyout-content-body">';
										echo $flyout_content;
									echo '</div>';
									if( $has_menu ) { echo $flyout_menu; }
								
								// Menu then Content
								} else {
									if( $has_menu ) { echo $flyout_menu; }
									echo '<div class="flyout-content-body">';
										echo $flyout_content;
									echo '</div>';
								} // End Content Order


								/*
								 *	Dev - bne_flyout_content_after()
								 *	Allows Devs to hook custom content AFTER Flyout content
								 *
								*/
								do_action( 'bne_flyout_content_after' );
								
							?>

							<div class="clear"></div>
						</div><!-- .flyout-content (end) -->
					</div><!-- #flyout-content-ID.sidr (end) -->


				</div><!-- #flyout-container (end) -->


			<?php endwhile; ?>

		</div><!-- .bne-flyout-wrapper (end) -->

	<?php } // END QUERY


	// Additional JS needed for iOS to prevent body scrolling
	// Only added if sidr.js is enqueued.
	wp_add_inline_script( 'sidr','
		var flyout_overlay = document.getElementsByClassName("flyout-overlay")[0];
		flyout_overlay.addEventListener("touchmove", function(e) {
			e.preventDefault();
		}, false);
	');

	// Reset Post Query
	wp_reset_postdata();

}
add_action( 'wp_footer', 'bne_flyout_footer_output' );