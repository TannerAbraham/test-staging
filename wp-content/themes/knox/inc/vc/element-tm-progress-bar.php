<?php



// Icon picker
$icons_params = vc_map_integrate_shortcode( 'tm-icon', 'i_', '',
	array(
		'include_only_regex' => '/^(type|icon_\w*)/',
		// we need only type, icon_fontawesome, icon_blabla..., NOT color and etc
	), array(
		'element' => 'add_icon',
		'value' => 'true',
	)
);

// each progress bar options
$param_group = array(
	array(
		'type' => 'textfield',
		'heading' => esc_html__( 'Label', 'knox' ),
		'param_name' => 'label',
		'description' => esc_html__( 'Enter text used as title of bar.', 'knox' ),
		'admin_label' => true,
	),
	array(
		'type' => 'textfield',
		'heading' => esc_html__( 'Value', 'knox' ),
		'param_name' => 'value',
		'description' => esc_html__( 'Enter value of bar.', 'knox' ),
		'admin_label' => true,
	),
	array(
		'type' => 'dropdown',
		'heading' => esc_html__( 'Color', 'knox' ),
		'param_name' => 'color',
		'value' => array(
				__( 'Default', 'knox' ) => '',
			) + array(
				__( 'Classic Grey', 'knox' ) => 'bar_grey',
				__( 'Classic Blue', 'knox' ) => 'bar_blue',
				__( 'Classic Turquoise', 'knox' ) => 'bar_turquoise',
				__( 'Classic Green', 'knox' ) => 'bar_green',
				__( 'Classic Orange', 'knox' ) => 'bar_orange',
				__( 'Classic Red', 'knox' ) => 'bar_red',
				__( 'Classic Black', 'knox' ) => 'bar_black',
			) + tm_getVcShared( 'colors-dashed' ) /*+ array(
				__( 'Custom Color', 'knox' ) => 'custom',
			)*/,
		'description' => esc_html__( 'Select single bar background color.', 'knox' ),
		'admin_label' => true,
		'param_holder_class' => 'vc_colored-dropdown',
	),
	
	// Show / Hide icon
	array(
		'type'       => 'dropdown',
		'heading'    => esc_html__( 'Show Icon?', 'knox' ),
		'param_name' => 'add_icon',
		'value'      => array(
			esc_html__( 'Yes', 'knox' ) => 'true',
			esc_html__( 'No', 'knox' )  => 'false',
		),
		'std'         => 'true',
		'description' => esc_html__( 'Want to show icon with the progress bar.', 'knox' ),
	)
);



// Merging icon with other options
$param_group = array_merge( $param_group, $icons_params );






$params =  array(
	array(
		'type' => 'textfield',
		'heading' => esc_html__( 'Widget title', 'knox' ),
		'param_name' => 'title',
		'description' => esc_html__( 'Enter text used as widget title (Note: located above content element).', 'knox' ),
	),
	array(
		'type' => 'param_group',
		'heading' => esc_html__( 'Values', 'knox' ),
		'param_name' => 'values',
		'description' => esc_html__( 'Enter values for graph - value, title and color.', 'knox' ),
		'value' => urlencode( json_encode( array(
			array(
				'label' => esc_html__( 'Development', 'knox' ),
				'value' => '90',
			),
			array(
				'label' => esc_html__( 'Design', 'knox' ),
				'value' => '80',
			),
			array(
				'label' => esc_html__( 'Marketing', 'knox' ),
				'value' => '70',
			),
		) ) ),
		'params' => $param_group,
	),
	array(
		'type' => 'textfield',
		'heading' => esc_html__( 'Units', 'knox' ),
		'param_name' => 'units',
		'description' => esc_html__( 'Enter measurement units (Example: %, px, points, etc. Note: graph value and units will be appended to graph title).', 'knox' ),
	),
	array(
		'type' => 'dropdown',
		'heading' => esc_html__( 'Color', 'knox' ),
		'param_name' => 'bgcolor',
		'std' => 'skincolor',
		'value' => array(
				__( 'Classic Grey', 'knox' ) => 'bar_grey',
				__( 'Classic Blue', 'knox' ) => 'bar_blue',
				__( 'Classic Turquoise', 'knox' ) => 'bar_turquoise',
				__( 'Classic Green', 'knox' ) => 'bar_green',
				__( 'Classic Orange', 'knox' ) => 'bar_orange',
				__( 'Classic Red', 'knox' ) => 'bar_red',
				__( 'Classic Black', 'knox' ) => 'bar_black',
			) + tm_getVcShared( 'colors-dashed' ) /* + array(
				__( 'Custom Color', 'knox' ) => 'custom',
			)*/ ,
		'description' => esc_html__( 'Select bar background color.', 'knox' ),
		'admin_label' => true,
		'param_holder_class' => 'vc_colored-dropdown',
	),
	array(
		'type' => 'checkbox',
		'heading' => esc_html__( 'Options', 'knox' ),
		'param_name' => 'options',
		'value' => array(
			esc_html__( 'Add stripes', 'knox' ) => 'striped',
			esc_html__( 'Add animation (Note: visible only with striped bar).', 'knox' ) => 'animated',
		),
	),
);



$params = array_merge(
	$params,
	array( vc_map_add_css_animation() ),
	array( tm_vc_ele_extra_class_option() ),
	array( tm_vc_ele_css_editor_option() )
);
		


global $tm_sc_params_progressbar;
$tm_sc_params_progressbar = $params;


vc_map( array(
	'name'		=> esc_html__( 'ThemeMount Progress Bar', 'knox' ),
	'base'		=> 'tm-progress-bar',
	'class'		=> '',
	'icon'		=> 'icon-thememount-vc',
	'category'	=> esc_html__( 'ThemeMount Special Elements', 'knox' ),
	'params'	=> $params
) );
