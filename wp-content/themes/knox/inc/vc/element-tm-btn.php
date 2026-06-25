<?php

/* Options for ThemeMount Button */



global $tm_pixel_icons;
$icons_params = vc_map_integrate_shortcode( 'tm-icon', 'i_', '',
	array(
		'include_only_regex' => '/^(type|icon_\w*)/',
		// we need only type, icon_fontawesome, icon_blabla..., NOT color and etc
	), array(
		'element' => 'add_icon',
		'value' => 'true',
	)
);
// populate integrated tm-icons params.
if ( is_array( $icons_params ) && ! empty( $icons_params ) ) {
	foreach ( $icons_params as $key => $param ) {
		if ( is_array( $param ) && ! empty( $param ) ) {
			if ( 'i_type' === $param['param_name'] ) {
				// Do nothing
			}
			if ( isset( $param['admin_label'] ) ) {
				// remove admin label
				unset( $icons_params[ $key ]['admin_label'] );
			}

		}
	}
}
$params = array_merge(
	array(
		array(
			'type'       => 'textfield',
			'heading'    => esc_html__( 'Text', 'knox' ),
			'param_name' => 'title',
			'value'      => esc_html__( 'Text on the button', 'knox' ),
		),
		array(
			'type' => 'vc_link',
			'heading' => esc_html__( 'URL (Link)', 'knox' ),
			'param_name' => 'link',
			'description' => esc_html__( 'Add link to button.', 'knox' ),
		),
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Style', 'knox' ),
			'description' => esc_html__( 'Select button display style.', 'knox' ),
			'param_name' => 'style',
			'std'		 => 'flat',
			'value' => array(
				esc_html__( 'Flat', 'knox' ) => 'flat',
				esc_html__( 'Modern', 'knox' ) => 'modern',
				esc_html__( 'Classic', 'knox' ) => 'classic',
				esc_html__( 'Outline', 'knox' ) => 'outline',
				esc_html__( '3d', 'knox' ) => '3d',
				esc_html__( 'Simple Text', 'knox' ) => 'text',
				esc_html__( 'Custom', 'knox' ) => 'custom',
				esc_html__( 'Outline custom', 'knox' ) => 'outline-custom',
				esc_html__( 'Gradient', 'knox' ) => 'gradient',
				esc_html__( 'Gradient Custom', 'knox' ) => 'gradient-custom',
			),
		),
		
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Gradient Color 1', 'knox' ),
			'param_name' => 'gradient_color_1',
			'description' => esc_html__( 'Select first color for gradient.', 'knox' ),
			'param_holder_class' => 'tm_vc_colored-dropdown vc_btn3-colored-dropdown',
			'value' => ( ( function_exists('vc_get_shared') ) ? vc_get_shared( 'colors-dashed' ) : getVcShared( 'colors-dashed' ) ),
			'std' => 'turquoise',
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'gradient' ),
			),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
		),
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Gradient Color 2', 'knox' ),
			'param_name' => 'gradient_color_2',
			'description' => esc_html__( 'Select second color for gradient.', 'knox' ),
			'param_holder_class' => 'tm_vc_colored-dropdown vc_btn3-colored-dropdown',
			'value' => ( ( function_exists('vc_get_shared') ) ? vc_get_shared( 'colors-dashed' ) : getVcShared( 'colors-dashed' ) ),
			'std' => 'blue',
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'gradient' ),
			),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
		),
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Gradient Color 1', 'knox' ),
			'param_name' => 'gradient_custom_color_1',
			'description' => esc_html__( 'Select first color for gradient.', 'knox' ),
			'param_holder_class' => 'tm_vc_colored-dropdown vc_btn3-colored-dropdown',
			'value' => '#dd3333',
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'gradient-custom' ),
			),
			'edit_field_class' => 'vc_col-sm-4 vc_column',
		),
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Gradient Color 2', 'knox' ),
			'param_name' => 'gradient_custom_color_2',
			'description' => esc_html__( 'Select second color for gradient.', 'knox' ),
			'param_holder_class' => 'tm_vc_colored-dropdown vc_btn3-colored-dropdown',
			'value' => '#eeee22',
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'gradient-custom' ),
			),
			'edit_field_class' => 'vc_col-sm-4 vc_column',
		),
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Button Text Color', 'knox' ),
			'param_name' => 'gradient_text_color',
			'description' => esc_html__( 'Select button text color.', 'knox' ),
			'param_holder_class' => 'tm_vc_colored-dropdown vc_btn3-colored-dropdown',
			'value' => '#ffffff',
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'gradient-custom' ),
			),
			'edit_field_class' => 'vc_col-sm-4 vc_column',
		),
		
		
		
		
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Background', 'knox' ),
			'param_name' => 'custom_background',
			'description' => esc_html__( 'Select custom background color for your element.', 'knox' ),
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'custom' )
			),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
			'std' => '#ededed',
		),
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Text', 'knox' ),
			'param_name' => 'custom_text',
			'description' => esc_html__( 'Select custom text color for your element.', 'knox' ),
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'custom' )
			),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
			'std' => '#666',
		),
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Outline and Text', 'knox' ),
			'param_name' => 'outline_custom_color',
			'description' => esc_html__( 'Select outline and text color for your element.', 'knox' ),
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'outline-custom' )
			),
			'edit_field_class' => 'vc_col-sm-4 vc_column',
			'std' => '#666',
		),
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Hover background', 'knox' ),
			'param_name' => 'outline_custom_hover_background',
			'description' => esc_html__( 'Select hover background color for your element.', 'knox' ),
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'outline-custom' )
			),
			'edit_field_class' => 'vc_col-sm-4 vc_column',
			'std' => '#666',
		),
		array(
			'type' => 'colorpicker',
			'heading' => esc_html__( 'Hover text', 'knox' ),
			'param_name' => 'outline_custom_hover_text',
			'description' => esc_html__( 'Select hover text color for your element.', 'knox' ),
			'dependency' => array(
				'element' => 'style',
				'value' => array( 'outline-custom' )
			),
			'edit_field_class' => 'vc_col-sm-4 vc_column',
			'std' => '#fff',
		),
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Shape', 'knox' ),
			'description' => esc_html__( 'Select button shape.', 'knox' ),
			'param_name' => 'shape',
			'std'		 => 'square',
			'value' => array(
				esc_html__( 'Square', 'knox' ) => 'square',
				esc_html__( 'Rounded', 'knox' ) => 'rounded',
				esc_html__( 'Round', 'knox' ) => 'round',
			),
		),
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Color', 'knox' ),
			'param_name' => 'color',
			'description' => esc_html__( 'Select button color.', 'knox' ),
			'param_holder_class' => 'tm_vc_colored-dropdown vc_btn3-colored-dropdown',
			'value' => array(
							esc_html__( '[Skin Color]', 'knox' ) => 'skincolor',
							esc_html__( 'Classic Grey', 'knox' ) => 'default',
							esc_html__( 'Classic Blue', 'knox' ) => 'primary',
							esc_html__( 'Classic Turquoise', 'knox' ) => 'info',
							esc_html__( 'Classic Green', 'knox' ) => 'success',
							esc_html__( 'Classic Orange', 'knox' ) => 'warning',
							esc_html__( 'Classic Red', 'knox' ) => 'danger',
							esc_html__( 'Classic Black', 'knox' ) => 'inverse'
					   ) + tm_getVcShared( 'colors-dashed' ),
			'std' => 'skincolor',
			'dependency' => array(
				'element' => 'style',
				'value_not_equal_to' => array( 'custom', 'outline-custom' )
			),
		),
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Button Size', 'knox' ),
			'param_name' => 'size',
			'description' => esc_html__( 'Select button display size.', 'knox' ),
			'std' => 'md',
			'value' => tm_getVcShared( 'sizes' ),
		),
		array(
			'type'        => 'dropdown',
			'heading'     => esc_html__( 'Button Text Bold?', 'knox' ),
			'param_name'  => 'font_weight',
			'description' => esc_html__( 'Select YES if you like to bold the font text.', 'knox' ),
			'std'         => 'no',
			'value'       => array(
				esc_html__( 'Yes', 'knox' ) => 'yes',
				esc_html__( 'No', 'knox' )  => 'no',
			),
		),
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Alignment', 'knox' ),
			'param_name' => 'align',
			'description' => esc_html__( 'Select button alignment.', 'knox' ),
			'value' => array(
				esc_html__( 'Inline', 'knox' ) => 'inline',
				esc_html__( 'Left', 'knox' ) => 'left',
				esc_html__( 'Right', 'knox' ) => 'right',
				esc_html__( 'Center', 'knox' ) => 'center'
			),
		),
		array(
			'type'       => 'dropdown',
			'heading'    => esc_html__( 'Set full width button?', 'knox' ),
			'param_name' => 'button_block',
			'dependency' => array(
				'element'            => 'align',
				'value_not_equal_to' => 'inline',
			),
			'value'      => array(
				esc_html__( 'No', 'knox' )  => 'false',
				esc_html__( 'Yes', 'knox' ) => 'true',
			),
		),
		array(
			'type'       => 'dropdown',
			'heading'    => esc_html__( 'Add icon?', 'knox' ),
			'param_name' => 'add_icon',
			'value'      => array(
				esc_html__( 'No',  'knox' ) => '',
				esc_html__( 'Yes', 'knox' ) => 'true',
			),
		),
		
		array(
			'type' => 'dropdown',
			'heading' => esc_html__( 'Icon Alignment', 'knox' ),
			'description' => esc_html__( 'Select icon alignment.', 'knox' ),
			'param_name' => 'i_align',
			'value' => array(
				esc_html__( 'Left', 'knox' ) => 'left',
				// default as well
				esc_html__( 'Right', 'knox' ) => 'right',
			),
			'dependency' => array(
				'element' => 'add_icon',
				'value' => 'true',
			),
		),
	),
	
	$icons_params,
	
	array(
		vc_map_add_css_animation(),
		tm_vc_ele_extra_class_option(),
		tm_vc_ele_css_editor_option(),
	)
);











// Changing modifying, adding extra options
$i = 0;
foreach( $params as $param ){
	
	$param_name = (isset($param['param_name'])) ? $param['param_name'] : '' ;
	
	
	// Button Icon
	if( $param_name == 'i_align' ){
		$params[$i]['std'] = 'right';
	
	} else if( $param_name == 'i_type' ){
		$params[$i]['std'] = 'themify';
		
	} else if( $param_name == 'i_icon_themify' ){
		$params[$i]['std']   = 'themifyicon ti-arrow-right';
		$params[$i]['value'] = 'themifyicon ti-arrow-right';

	}
	
	
	$i++;
} // Foreach











	
global $tm_sc_params_btn;
$tm_sc_params_btn = $params;



vc_map( array(
	'name'     => esc_html__( 'ThemeMount Button', 'knox' ),
	'base'     => 'tm-btn',
	'icon'     => 'icon-thememount-vc',
	'category' => array( esc_html__( 'ThemeMount Special Elements', 'knox' ) ),
	'params'   => $params,
	'js_view'  => 'VcButton3View',
	'custom_markup' => '{{title}}<div class="vc_btn3-container"><button class="vc_general vc_btn3 vc_btn3-size-sm vc_btn3-shape-{{ params.shape }} vc_btn3-style-{{ params.style }} vc_btn3-color-{{ params.color }}">{{{ params.title }}}</button></div>',
) );


