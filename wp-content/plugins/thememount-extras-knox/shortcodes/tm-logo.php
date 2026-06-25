<?php
// [tm-logo]
if( !function_exists('thememount_sc_logo') ){
function thememount_sc_logo( $atts, $content=NULL ){
	
	
	
	$knox_theme_options = get_option('knox_theme_options');
	
	if( !empty($knox_theme_options['logotype']) ){
	
		$return = '<span class="tm-sc-logo tm-sc-logo-type-'.$knox_theme_options['logotype'].'">';
		
		if( $knox_theme_options['logotype']=='image' ){
			if( isset($knox_theme_options['logoimg']) && is_array($knox_theme_options['logoimg']) ){
				
				// standard logo
				if( isset($knox_theme_options['logoimg']['full-url']) && trim($knox_theme_options['logoimg']['full-url'])!='' ){
					$image = $knox_theme_options['logoimg']['full-url'];
					$return .= '<img class="thememount-logo-img standardlogo" alt="' . get_bloginfo( 'name' ) . '" src="'.$knox_theme_options['logoimg']['full-url'].'">';
				
				} else if( isset($knox_theme_options['logoimg']['thumb-url']) && trim($knox_theme_options['logoimg']['thumb-url'])!='' ){
					$image = $knox_theme_options['logoimg']['thumb-url'];
					$return .= '<img class="thememount-logo-img standardlogo" alt="' . get_bloginfo( 'name' ) . '" src="'.$knox_theme_options['logoimg']['thumb-url'].'">';

				} else if( isset($knox_theme_options['logoimg']['id']) && trim($knox_theme_options['logoimg']['id'])!='' ){
					$image   = wp_get_attachment_image_src( $knox_theme_options['logoimg']['id'], 'full' );
					$return .= '<img class="thememount-logo-img standardlogo" alt="' . get_bloginfo( 'name' ) . '" src="'.$image[0].'" width="'.$image[1].'" height="'.$image[2].'">';
					
					
				}
				
				
				// stikcy logo
				if( isset($knox_theme_options['logoimg_sticky']) && is_array($knox_theme_options['logoimg_sticky']) ){
					
					if( isset($knox_theme_options['logoimg_sticky']['full-url']) && trim($knox_theme_options['logoimg_sticky']['full-url'])!='' ){
						$sticky_image   = $knox_theme_options['logoimg_sticky']['full-url'];
						$return .= '<img class="thememount-logo-img stickylogo" alt="' . get_bloginfo( 'name' ) . '" src="'.$knox_theme_options['logoimg_sticky']['full-url'].'">';
					
					} else if( isset($knox_theme_options['logoimg_sticky']['thumb-url']) && trim($knox_theme_options['logoimg_sticky']['thumb-url'])!='' ){
						$sticky_image   = $knox_theme_options['logoimg_sticky']['thumb-url'];
						$return .= '<img class="thememount-logo-img stickylogo" alt="' . get_bloginfo( 'name' ) . '" src="'.$knox_theme_options['logoimg_sticky']['thumb-url'].'">';
					
					} else if( isset($knox_theme_options['logoimg_sticky']['id']) && trim($knox_theme_options['logoimg_sticky']['id'])!='' ){
						$sticky_image   = wp_get_attachment_image_src( $knox_theme_options['logoimg_sticky']['id'], 'full' );
						$return .= '<img class="thememount-logo-img stickylogo" alt="' . get_bloginfo( 'name' ) . '" src="'.$sticky_image[0].'" width="'.$sticky_image[1].'" height="'.$image[2].'">';
						
					}
					
				}
				
				
			}
		} else {
			if( !empty($knox_theme_options['logotext']) ){
				$return = $knox_theme_options['logotext'];
			}
		}
		
		$return .= '</span>';
		
	}
	
	return $return;
}
}
add_shortcode( 'tm-logo', 'thememount_sc_logo' );