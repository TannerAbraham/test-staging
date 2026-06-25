<?php

/* Options */

$allParams = array(
	array(
		"type"        => "dropdown",
		"holder"      => "div",
		"class"       => "",
		"heading"     => esc_html__("Show Pagination",'knox'),
		"description" => esc_html__("Show pagination links below Event boxes.",'knox'),
		"param_name"  => "pagination",
		"value"       => array(
			esc_html__('No','knox')  => 'no',
			esc_html__('Yes','knox') => 'yes',
		),
		"std"         => "no",
		'dependency'  => array(
			'element'    => 'sortable',
			'value_not_equal_to' => array( 'yes' ),
		),
	),
	array(
		"type"        => "dropdown",
		"holder"      => "div",
		"class"       => "",
		"heading"     => esc_html__("Show Events Item",'knox'),
		"description" => esc_html__("How many events you want to show.",'knox'),
		"param_name"  => "show",
		"value"       => array(
			esc_html__('All','knox') => '-1',
			esc_html__('1','knox')  => '1',
			esc_html__('2','knox') => '2',
			esc_html__('3','knox')=>'3',
			esc_html__('4','knox')=>'4',
			esc_html__('5','knox')=>'5',
			esc_html__('6','knox')=>'6',
			esc_html__('7','knox')=>'7',
			esc_html__('8','knox')=>'8',
			esc_html__('9','knox')=>'9',
			esc_html__('10','knox')=>'10',
			esc_html__('11','knox')=>'11',
			esc_html__('12','knox')=>'12',
			esc_html__('13','knox')=>'13',
			esc_html__('14','knox')=>'14',
			esc_html__('15','knox')=>'15',
			esc_html__('16','knox')=>'16',
			esc_html__('17','knox')=>'17',
			esc_html__('18','knox')=>'18',
			esc_html__('19','knox')=>'19',
			esc_html__('20','knox')=>'20',
			esc_html__('21','knox')=>'21',
			esc_html__('22','knox')=>'22',
			esc_html__('23','knox')=>'23',
			esc_html__('24','knox')=>'24',
		),
		"std"  => "3",
	),
	array(
		"type"        => "dropdown",
		"heading"     => esc_html__("Box Style", "knox"),
		"description" => esc_html__("Select box style.", "knox"),
		"group"       => esc_html__( "Box Design", "knox" ),
		"param_name"  => "view",
		"value"       => array(
			esc_html__("Default Style", "knox")  => "top-image",
			esc_html__("Detailed Style", "knox") => "top-image-details",
		),
		"std"         => "default",
	),
	array(
		"type"        => "dropdown",
		"heading"     => esc_html__("Box Spacing", "knox"),
		"param_name"  => "box_spacing",
		"description" => esc_html__("Spacing between each box.", "knox"),
		"value"       => array(
			esc_html__("Default", "knox")                        => "",
			esc_html__("0 pixel spacing (joint boxes)", "knox")  => "0px",
			esc_html__("5 pixel spacing", "knox")                => "5px",
			esc_html__("10 pixel spacing", "knox")               => "10px",
		),
		"std"  => "",
	),
	
);


/**
 * Heading Element
 */
$heading_element = vc_map_integrate_shortcode( 'tm-heading', '', '',
	array(
		'exclude' => array(
			'el_class',
			'css',
			'css_animation'
		),
	)
);

$boxParams = tm_box_params();
$params    = array_merge( $heading_element, $allParams, $boxParams );


// Changing default values
$i = 0;
foreach( $params as $param ){
	$param_name = (isset($param['param_name'])) ? $param['param_name'] : '' ;
	if( $param_name == 'h2' ){
		$params[$i]['std'] = 'Latest Events';
		
	} else if( $param_name == 'h2_use_theme_fonts' ){
		$params[$i]['std'] = 'yes';
		
	} else if( $param_name == 'h4_use_theme_fonts' ){
		$params[$i]['std'] = 'yes';
		
	}
	$i++;
}


global $tm_sc_params_eventsbox;
$tm_sc_params_eventsbox = $params;


vc_map( array(
	"name"     => esc_html__("ThemeMount Events Box", "knox"),
	"base"     => "tm-eventsbox",
	"icon"     => "icon-thememount-vc",
	'category' => esc_html__( 'ThemeMount Special Elements', 'knox' ),
	"params"   => $params
) );

