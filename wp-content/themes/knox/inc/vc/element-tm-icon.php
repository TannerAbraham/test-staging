<?php

/* Options for ThemeMount Icon */


/*
 * Icon Element
 * @since 4.4
 */


/**
 *  Show selected icon library only
 */
global $knox_theme_options;

// Temporary new list of icon libraries
$icon_library_array = array( // all icon library list array
	'fontawesome5'   => array( esc_html__( 'Font Awesome v5', 'knox' ),   'fas fa-ok'),
	'themify'        => array( esc_html__( 'Themify icons', 'knox' ),   'themifyicon ti-thumb-up'),
	'linecons'       => array( esc_html__( 'Linecons', 'knox' ), 'vc_li vc_li-star'),
);


$icon_library = array();
if( isset($knox_theme_options['icon_library']) && is_array($knox_theme_options['icon_library']) && count($knox_theme_options['icon_library'])>0 ){
	// if selected icon library
	foreach( $knox_theme_options['icon_library'] as $i_library ){
		$icon_library[$i_library] = $icon_library_array[$i_library];
	}
}

$icon_element_array  = array();
$icon_dropdown_array = array( esc_html__( 'Font Awesome', 'knox' )    => 'fontawesome' );

if( is_array($icon_library) && count($icon_library)>0 ){
foreach( $icon_library as $library_id=>$library ){
	
	$icon_dropdown_array[$library[0]] = $library_id;
	
	$icon_element_array[]  = array(
		'type'        => 'thememount_iconpicker',
		'heading'     => esc_html__( 'Icon', 'knox' ),
		'param_name'  => 'icon_'.$library_id,
		'value'       => $library[1], // default value to backend editor admin_label
		'settings'    => array(
			'emptyIcon'    => false, // default true, display an "EMPTY" icon?
			'type'         => $library_id,
		),
		'dependency'  => array(
			'element'   => 'type',
			'value'     => $library_id,
		),
		'description' => esc_html__( 'Select icon from library.', 'knox' ),
		'edit_field_class' => 'vc_col-sm-9 vc_column',
	);
	
	
}
}
/* Select icon library code end here */




// All icon related elements
$icon_elements = array_merge(
	array(
		array(
			'type'        => 'dropdown',
			'heading'     => esc_html__( 'Icon library', 'knox' ),
			'value'       => $icon_dropdown_array,
			'std'         => '',
			'admin_label' => true,
			'param_name'  => 'type',
			'description' => esc_html__( 'Select icon library.', 'knox' ),
			'edit_field_class' => 'vc_col-sm-3 vc_column',
		)
	),
	array(
		array(  // Font Awesome icons
			'type'       => 'thememount_iconpicker',
			'heading'    => esc_html__( 'Icon', 'knox' ),
			'param_name' => 'icon_fontawesome',
			'value'      => 'fa fa-thumbs-o-up', // default value to backend editor admin_label
			'settings'   => array(
				'emptyIcon'    => false, // default true, display an "EMPTY" icon?
				'type'         => 'fontawesome',
			),
			'dependency' => array(
				'element'  => 'type',
				'value'    => 'fontawesome',
			),
			'description' => esc_html__( 'Select icon from library.', 'knox' ),
			'edit_field_class' => 'vc_col-sm-9 vc_column',
		)
	),
	
	$icon_element_array
	
	
);


$allparams = array(
	array(
		'type'        => 'dropdown',
		'heading'     => esc_html__( 'Icon color', 'knox' ),
		'param_name'  => 'color',
		'value'       => array_merge( array(
				__( 'Classic Grey', 'knox' ) => 'bar_grey',
				__( 'Classic Blue', 'knox' ) => 'bar_blue',
				__( 'Classic Turquoise', 'knox' ) => 'bar_turquoise',
				__( 'Classic Green', 'knox' ) => 'bar_green',
				__( 'Classic Orange', 'knox' ) => 'bar_orange',
				__( 'Classic Red', 'knox' ) => 'bar_red',
				__( 'Classic Black', 'knox' ) => 'bar_black',
			), tm_getVcShared( 'colors' ), array( esc_html__( 'Custom color', 'knox' ) => 'custom' ) ),
		'std'         => 'skincolor',
		'description' => esc_html__( 'Select icon color.', 'knox' ),
		'param_holder_class' => 'tm_vc_colored-dropdown',
	),
	array(
		'type'        => 'colorpicker',
		'heading'     => esc_html__( 'Custom color', 'knox' ),
		'param_name'  => 'custom_color',
		'description' => esc_html__( 'Select custom icon color.', 'knox' ),
		'dependency'  => array(
			'element'   => 'color',
			'value'     => 'custom',
		),
	),
	array(
		'type'        => 'dropdown',
		'heading'     => esc_html__( 'Background shape', 'knox' ),
		'param_name'  => 'background_style',
		'value'       => array(
			esc_html__( 'None', 'knox' ) => '',
			esc_html__( 'Circle', 'knox' ) => 'rounded',
			esc_html__( 'Square', 'knox' ) => 'boxed',
			esc_html__( 'Rounded', 'knox' ) => 'rounded-less',
			esc_html__( 'Outline Circle', 'knox' ) => 'rounded-outline',
			esc_html__( 'Outline Square', 'knox' ) => 'boxed-outline',
			esc_html__( 'Outline Rounded', 'knox' ) => 'rounded-less-outline',
		),
		'std'         => '',
		'description' => esc_html__( 'Select background shape and style for icon.', 'knox' ),
		'param_holder_class' => 'tm-simplify-textarea',
	),
	array(
		'type'        => 'dropdown',
		'heading'     => esc_html__( 'Background color', 'knox' ),
		'param_name'  => 'background_color',
		'value'       => array_merge( array( esc_html__( 'Transparent', 'knox' ) => 'transparent' ), tm_getVcShared( 'colors' ), array( esc_html__( 'Custom color', 'knox' ) => 'custom' ) ),
		'std'         => 'grey',
		'description' => esc_html__( 'Select background color for icon.', 'knox' ),
		'param_holder_class' => 'tm_vc_colored-dropdown',
		'dependency'  => array(
			'element'   => 'background_style',
			'not_empty' => true,
		),
	),
	array(
		'type'        => 'colorpicker',
		'heading'     => esc_html__( 'Custom background color', 'knox' ),
		'param_name'  => 'custom_background_color',
		'description' => esc_html__( 'Select custom icon background color.', 'knox' ),
		'dependency'  => array(
			'element'   => 'background_color',
			'value'     => 'custom',
		),
	),
	array(
		'type'        => 'dropdown',
		'heading'     => esc_html__( 'Size', 'knox' ),
		'param_name'  => 'size',
		'value'       => array_merge( tm_getVcShared( 'sizes' ), array( 'Extra Large' => 'xl' ) ),
		'std'         => 'md',
		'description' => esc_html__( 'Icon size.', 'knox' )
	),
	array(
		'type'       => 'dropdown',
		'heading'    => esc_html__( 'Icon alignment', 'knox' ),
		'param_name' => 'align',
		'value'      => array(
			esc_html__( 'Left', 'knox' )   => 'left',
			esc_html__( 'Right', 'knox' )  => 'right',
			esc_html__( 'Center', 'knox' ) => 'center',
		),
		'std'         => 'left',
		'description' => esc_html__( 'Select icon alignment.', 'knox' ),
	),
	array(
		'type'        => 'vc_link',
		'heading'     => esc_html__( 'URL (Link)', 'knox' ),
		'param_name'  => 'link',
		'description' => esc_html__( 'Add link to icon.', 'knox' )
	),
	vc_map_add_css_animation(),
	tm_vc_ele_extra_class_option(),
	tm_vc_ele_css_editor_option(),
);


// All params
$params = array_merge( $icon_elements, $allparams );

	
	
global $tm_sc_params_icon;
$tm_sc_params_icon = $params;


	
	

vc_map( array(
	'name'     => esc_html__( 'ThemeMount Icon', 'knox' ),
	'base'     => 'tm-icon',
	'icon'     => 'icon-thememount-vc',
	'category' => array( esc_html__( 'ThemeMount Special Elements', 'knox' ) ),
	'admin_enqueue_css' => array(get_template_directory_uri().'/assets/themify-icons/themify-icons.css', get_template_directory_uri().'/assets/twemoji-awesome/twemoji-awesome.css' ),
	'params'   => $params,
	'js_view'  => 'VcIconElementView_Backend',
) );
