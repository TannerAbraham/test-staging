<?php

/* Options */


// Social services
$sociallist = array(
	esc_html__('Select service','knox') => '',
	'Twitter'      => 'twitter',
	'YouTube'      => 'youtube',
	'Flickr'       => 'flickr',
	'Facebook'     => 'facebook',
	'LinkedIn'     => 'linkedin',
	'Google+'      => 'gplus',
	'yelp'         => 'yelp',
	'Dribbble'     => 'dribbble',
	'Pinterest'    => 'pinterest',
	'Podcast'      => 'podcast',
	'Instagram'    => 'instagram',
	'Xing'         => 'xing',
	'Vimeo'        => 'vimeo',
	'VK'           => 'vk',
	'Houzz'        => 'houzz',
	'Issuu'        => 'issuu',
	'Google Drive' => 'google-drive',
	'Rss Feed'     => 'rss',
);



/**
 * Box Design options
 */
$boxParams = tm_box_params();


$allParams = array_merge(
	$heading_element,
	array(
		array(
			'type'        => 'textfield',
			'heading'     => esc_html__( 'Extra class name', 'knox' ),
			'param_name'  => 'el_class',
			'description' => esc_html__( 'Style particular content element differently - add a class name and refer to it in custom CSS.', 'knox' ),
		),
		array(
			'type'        => 'param_group',
			'heading'     => esc_html__( 'Social Services List', 'knox' ),
			'param_name'  => 'socialservices',
			'description' => esc_html__( 'Select social service and add URL for it.', 'knox' ).'<br><strong>'.__('NOTE:','knox').'</strong> '.__("You don't need to add URL if you are selecting 'RSS' in the social service",'knox'),
			'group'       => esc_html__( 'Social Services', 'knox' ),
			'params'     => array(
				array( // First social service
					'type'        => 'dropdown',
					'heading'     => esc_html__( 'Select Social Service', 'knox' ),
					'param_name'  => 'servicename',
					'std'         => 'none',
					'value'       => $sociallist,
					'description' => esc_html__( 'Select social service', 'knox' ),
					'group'       => esc_html__( 'Social Services', 'knox' ),
					'admin_label' => true,
					'edit_field_class' => 'vc_col-sm-4 vc_column',
				),
				array(
					'type'        => 'textarea',
					'heading'     => esc_html__( 'Social URL', 'knox' ),
					'param_name'  => 'servicelink',
					'dependency'  => array(
						'element'            => 'servicename',
						'value_not_equal_to' => array( 'rss' )
					),
					'value'       => '',
					'description' => esc_html__( 'Fill social service URL', 'knox' ),
					'group'       => esc_html__( 'Social Services', 'knox' ),
					'admin_label' => true,
					'edit_field_class' => 'vc_col-sm-8 vc_column',
				),
			),
		),
		array( // First social service
			'type'        => 'dropdown',
			'heading'     => esc_html__( 'Select column', 'knox' ),
			'param_name'  => 'column',
			'value'       => array(
				esc_html__('One column','knox')   => 'one',
				esc_html__('Two column','knox')   => 'two',
				esc_html__('Three column','knox') => 'three',
				esc_html__('Four column','knox')  => 'four',
				esc_html__('Five column','knox')  => 'five',
				esc_html__('Six column','knox')   => 'six',
			),
			'std'         => 'six',
			'description' => esc_html__( 'Select how many column will show the social icons', 'knox' ),
			'group'       => esc_html__( 'Social Services', 'knox' ),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
		),
		array( // First social service
			'type'        => 'dropdown',
			'heading'     => esc_html__( 'Social icon size', 'knox' ),
			'param_name'  => 'iconsize',
			'std'         => 'large',
			'value'       => array(
				esc_html__('Small icon','knox')  => 'small',
				esc_html__('Medium icon','knox') => 'medium',
				esc_html__('Large icon','knox')  => 'large',
			),
			'description' => esc_html__( 'Select social icon size', 'knox' ),
			'group'       => esc_html__( 'Social Services', 'knox' ),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
		),
	),
	$boxParams,
	array(
		tm_vc_ele_css_editor_option(),
	)
);


$params = $allParams;


global $tm_sc_params_clients;
$tm_sc_params_clients = $params;


vc_map( array(
	"name"     => esc_html__("ThemeMount Social Box", "knox"),
	"base"     => "tm-socialbox",
	"icon"     => "icon-thememount-vc",
	'category' => esc_html__( 'ThemeMount Special Elements', 'knox' ),
	"params"   => $params,
) );