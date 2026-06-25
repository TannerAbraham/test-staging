<?php

/* Options */



$allParams = array(
		array(
			"type"			=> "textfield",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> '<p style="color: red;">This widget/shortcode is deprecated because the Twitter changed the API code. So we request you to replace this widget/shortcode with any plugin.</p></br>'.esc_html__("Twitter handle (Twitter Username)",'knox'),
			"param_name"	=> "username",
			"description"	=> esc_html__('Twitter user name. Example "envato".','knox')
		),
		array(
			"type"			=> "textfield",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> esc_html__("Consumer Key:",'knox'),
			"param_name"	=> "consumerkey"
		),
		array(
			"type"			=> "textfield",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> esc_html__("Consumer Secret:",'knox'),
			"param_name"	=> "consumersecret"
		),
		array(
			"type"			=> "textfield",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> esc_html__("Access Token:",'knox'),
			"param_name"	=> "accesstoken"
		),
		array(
			"type"			=> "textfield",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> esc_html__("Access Token Secret:",'knox'),
			"param_name"	=> "accesstokensecret"
		),
		array(
			"type"			=> "textfield",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> esc_html__('Cache Tweets in every Hour:','knox'),
			"param_name"	=> "cachetime"
		),
		array(
			"type"			=> "dropdown",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> esc_html__("Show Tweets",'knox'),
			"param_name"	=> "tweetstoshow",
			"description"	=> esc_html__('How many Tweets you like to show.','knox'),
			'value' => array(
				esc_html__( '1', 'knox' ) => '1',
				esc_html__( '2', 'knox' ) => '2',
				esc_html__( '3', 'knox' ) => '3',
				esc_html__( '4', 'knox' ) => '4',
				esc_html__( '5', 'knox' ) => '5',
				esc_html__( '6', 'knox' ) => '6',
				esc_html__( '7', 'knox' ) => '7',
				esc_html__( '8', 'knox' ) => '8',
				esc_html__( '9', 'knox' ) => '9',
				esc_html__( '10', 'knox' ) => '10',
			),
			'std' => '3',
		),
		array(
			"type"			=> "textfield",
			"holder"		=> "div",
			"class"			=> "",
			"heading"		=> esc_html__('"Follow us" text after big icon','knox'),
			"param_name"	=> "followustext",
			"description"	=> esc_html__('(optional) Follow us text after the big Twitter icon so user can click on it and go to Twitter profile page.','knox')
		),
		
	);


$boxParams  = tm_box_params();
$css_editor = array( tm_vc_ele_css_editor_option() );

$params = array_merge( $allParams, $boxParams, $css_editor );



// Changing default values
$i = 0;
foreach( $params as $param ){
	
	$param_name = (isset($param['param_name'])) ? $param['param_name'] : '' ;
	
	if( $param_name == 'column' ){
		$params[$i]['std'] = 'one';
	
	} else if( $param_name == 'view' ){
		$params[$i]['std'] = 'carousel';
		
	} else if( $param_name == 'carousel_dots' ){
		$params[$i]['std'] = 'true';
		
	} else if( $param_name == 'carousel_nav' ){ // Removing "About Carousel" option as it's not used here.
		unset( $params[$i]['value']["Above Carousel"] );
		
	}
	
	
	
	
	$i++;
}



global $tm_sc_params_twitterbox;
$tm_sc_params_twitterbox = $params;




vc_map( array(
	"name"        => esc_html__("ThemeMount Twitter Box",'knox'),
	"base"        => "tm-twitterbox",
	"class"       => "",
	'category' => esc_html__( 'ThemeMount Special Elements', 'knox' ),
	"icon"        => "icon-thememount-vc",
	"params"      => $params,
) );