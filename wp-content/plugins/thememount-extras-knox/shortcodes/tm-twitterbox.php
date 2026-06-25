<?php
// [tm-twitterbox consumer_key="v6t8ta31234ZkoljqvBDa" consumer_secret="731111dgQqSflffj1t68e60ly1sy5gvvuBgmCXlGEQg" oauth_token="156789585-yOkqsdefmgnrkgjhnrtfjhlgUXRNwkIIWOSCnk3SMOjzKx" oauth_token_secret="dgthuyjrtfjhka3Vh2J0DGr7oR6pBMLdLtnwo5E"]
if( !function_exists('thememount_sc_twitterbox') ){
function thememount_sc_twitterbox( $atts, $content=NULL ){
	
	$return = '';
	
	if( function_exists('vc_map') ){

		global $tm_sc_params_twitterbox;
		$options_list = tm_create_options_list($tm_sc_params_twitterbox);
		
		extract( shortcode_atts(
			$options_list
		, $atts ) );
		
		if ( function_exists('register_tp_twitter_widget') ){
		
			$return .= thememount_box_wrapper( 'start', 'twitterbox', get_defined_vars() );
			$return .= '<div class="thememount-twitterbox-recent-tweets">';

			// Heading element
			$return .= tm_vc_element_heading( get_defined_vars() );

			$settings = array();
			$settings['consumerkey'] 	= $consumerkey;
			$settings['consumersecret']	= $consumersecret;
			$settings['accesstoken']	= $accesstoken;
			$settings['accesstokensecret']	= $accesstokensecret;
			$settings['cachetime']		= $cachetime;
			$settings['tweetstoshow']			= $tweetstoshow;
			$settings['username']	  		= $username;
			$settings['followustext']	= $followustext;
			$settings['column']		 	= $column;
			//$settings['boxwidth']	  	= $boxwidth;
			$settings['boxview']      	= $boxview;
			$settings['el_class'] 	 	= $el_class;

			$datakey = array();
			$datakey['consumerkey'] 	= $consumerkey;
			$datakey['consumersecret']	= $consumersecret;
			$datakey['accesstoken']		= $accesstoken;
			$datakey['accesstokensecret']	= $accesstokensecret;
			$datakey['cachetime']		= $cachetime;
			$datakey['tweetstoshow']	= $tweetstoshow;
			$datakey['username']	  	= $username;

			//the_widget('tp_widget_recent_tweets', $datakey, array() );
			$return .= $tweetList = thememount_recent_twitterbox($settings, $datakey);

			$return .= '</div>';
			// Ending wrapper of the whole arear
			$return .= thememount_box_wrapper( 'end', 'twitterbox', get_defined_vars() );
			
	
		}
		
		if( function_exists('latest_tweets_render') ){
			
			// Starting wrapper of the whole arear
			$return .= thememount_box_wrapper( 'start', 'twitterbox', get_defined_vars() );
			
				// Heading element
				$return .= tm_vc_element_heading( get_defined_vars() );
				
				
				$settings = array();
				$settings['username']	  = $username;
				$settings['followustext'] = $followustext;
				$settings['tweetstoshow'] = $tweetstoshow;
				//$settings['data']		  = $datatags;
				$settings['column']		  = $column;
				//$settings['boxwidth']	  = $boxwidth;
				$settings['boxview']      = $boxview;
				$settings['el_class'] 	  = $el_class;
				
				/***** Fetching from the plugin code *******/
				
				$screen_name = $username;
				$num         = $tweetstoshow;		
				
				$items = latest_tweets_render( $screen_name, $num, true, true, 0 );
				$list  = apply_filters('latest_tweets_render_list', $items, $screen_name );
				
				// preparing HTML via this function
				$return .= $tweetList = thememount_twitterbox($settings, $list);
				
				/* *********************************** */
						
			// Ending wrapper of the whole arear
			$return .= thememount_box_wrapper( 'end', 'twitterbox', get_defined_vars() );
			
		}

	} else {
		$return .= '<!-- Visual Composer plugin not installed. Please install it to make this shortcode work. -->';
	}
	return $return;

}
}
add_shortcode( 'tm-twitterbox', 'thememount_sc_twitterbox' );

function thememount_recent_twitterbox( $settings, $dataArray ) {
	
	$followustext = '';
	if( !empty($settings['followustext']) ){
		$followustext = '<br><span class="tm-sc-twitterbox-followus-text"><small>' . $settings['followustext'] . '</small></span>';
	}
	
	
	// Screen name
	
	$twitter_handle_link = '';
	if( !empty($settings['username']) ){
		$twitter_handle_link = '<h3><span class="thememount-hide">Twitter link</span><a target="_blank" class="twitter-link" href="http://twitter.com/' . $settings['username'] . '"><i class="fa fa-twitter"></i>'.$followustext.'</a></h3>';
	}
	
	
	$return   = '';
	$dataHTML = $dataArray;
	if( is_array($dataHTML) && count($dataHTML)>0 ){
		
		$dataContent = '';
	
		ob_start();
		the_widget('tp_widget_recent_tweets', $dataHTML, array() );
		$dataContent .= ob_get_contents();
		ob_end_clean();
				
		$return .= '
			<section class="thememount-twitterbox-wrapper thememount-items-wrapper thememount-recent-tweets">
				<div class="thememount-twitterbox-inner">
					' . $twitter_handle_link . '
					<div class="row multi-columns-row thememount-boxes-row-wrapper">
						'.$dataContent.'
					</div>
				</div>
			</section>';
		
	} else {
		$return .= 'Incorrect key or empty key. Please fill correct Twitter keys. You will get keys from <a href="https://dev.twitter.com" target="_blank">https://dev.twitter.com</a>.';
	}
	
	return $return;
	
} // print_footertwitterbar()

function thememount_twitterbox( $settings, $dataArray ) {
	
	$followustext = '';
	if( !empty($settings['followustext']) ){
		$followustext = '<br><span class="tm-sc-twitterbox-followus-text"><small>' . $settings['followustext'] . '</small></span>';
	}
	
	// Screen name
	
	$twitter_handle_link = '';
	if( !empty($settings['username']) ){
		$twitter_handle_link = '<h3><span class="thememount-hide">Twitter link</span><a target="_blank" class="twitter-link" href="http://twitter.com/' . $settings['username'] . '"><i class="fa fa-twitter"></i>'.$followustext.'</a></h3>';
	}
	
	
	$return   = '';
	$dataHTML = $dataArray;
	if( is_array($dataHTML) && count($dataHTML)>0 ){
		
		$dataContent = '';
		
		foreach( $dataHTML as $data ){
			$dataContent .= thememount_column_div('start', $settings['column'] );
			$dataContent .= $data;
			$dataContent .= thememount_column_div('end', $settings['column'] );
		}
		
		$return .= '
			<section class="thememount-twitterbox-wrapper thememount-items-wrapper thememount-latest-tweets">
				<div class="thememount-twitterbox-inner">
					' . $twitter_handle_link . '
					<div class="row multi-columns-row thememount-boxes-row-wrapper">
						'.$dataContent.'
					</div>
				</div>
			</section>';
		
	} else {
		$return .= 'Incorrect key or empty key. Please fill correct Twitter keys. You will get keys from <a href="https://dev.twitter.com" target="_blank">https://dev.twitter.com</a>.';
	}
	
	return $return;
	
} // print_footertwitterbar()

