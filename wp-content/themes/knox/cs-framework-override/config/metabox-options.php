<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access pages directly.

/**
 *  Meta Boxes
 */
$tm_metabox_options = array();


/************************* Common Meta Boxes *****************************/



// Slier Area metabox options array
$slider_list_array = array();
$slider_list_array[''] = esc_html__('No Slider', 'knox');
if ( class_exists( 'RevSlider' ) )    { $slider_list_array['revslider']   = esc_html__('Slider Revolution', 'knox'); }
if ( function_exists('layerslider') ) { $slider_list_array['layerslider'] = esc_html__('Layer Slider', 'knox'); }
$slider_list_array['custom']   = esc_html__('Custom Slider', 'knox');

$tm_metabox_slider_area = array(
	array(
		'id'      	=> 'slidertype',
		'type'   	=> 'radio',
		'title'		=> esc_html__('Select Slider Type', 'knox'),
		'desc'    	=> '<div class="cs-text-muted">'.esc_html__('Select slider which you want to show on this page. The slider will appear in header area.', 'knox').'</div>',
		'options'	=> $slider_list_array,
		'default' 	 => '',
	)
);
$tm_metabox_slider_area[] = array(
	'id'      	 => 'revslider',
	'type'   	 => 'select',
	'title'		 => esc_html__('Select Slider', 'knox'),
	'after'    	 => ( thememount_revslider_array(true)==0 ) ? '<div class="cs-text-muted"><div class="tm-no-slider-message">'.esc_html__('No slider found. Plesae create slider from Slider Revolution section.', 'knox') . '<br><a href="'. admin_url( 'admin.php?page=revslider' ) .'">' . esc_html__('Click here to go to Slider Revolution section and create your first slider or import demo slider.', 'knox') . '</a></div></div>' : '<div class="cs-text-muted">'.esc_html__('Select slider created in Revolution Slider. The slider will appear in header area.', 'knox').'</div>',
	'options' 	 => thememount_revslider_array(),
	'dependency' => array( 'slidertype_revslider', '==', 'true' ),
);
$tm_metabox_slider_area[] = array(
	'id'      	 => 'layerslider',
	'type'   	 => 'select',
	'title'		 => esc_html__('Select Slider', 'knox'),
	'after'    	 => ( thememount_layerslider_array(true)==0 ) ? '<div class="cs-text-muted"><div class="tm-no-slider-message">'.esc_html__('No slider found. Plesae create slider from Layer Slider section.', 'knox') . '<br><a href="'. admin_url( 'admin.php?page=layerslider' ) .'">' . esc_html__('Click here to go to Layer Slider section and create your first slider or import demo slider.', 'knox') . '</a></div></div>' : '<div class="cs-text-muted">'.esc_html__('Select slider created in Layer Slider. The slider will appear in header area.', 'knox').'</div>',
	'options' 	 => thememount_layerslider_array(),
	'dependency' => array( 'slidertype_layerslider', '==', 'true' ),
);
$tm_metabox_slider_area[] = array(
	'id'       	 => 'customslider',
	'type'     	 => 'textarea',
	'title'    	 => esc_html__('Custom Slider code', 'knox'),
	'shortcode'	 => true,
	'after'  	 => '<div class="cs-text-muted">'.esc_html__('You can paste custom slider shortcode or HTML code here. The output code will appear in header area.', 'knox').'</div>',
	'dependency' => array( 'slidertype_custom', '==', 'true' ),// Multiple dependency
);
$tm_metabox_slider_area[] = array(
	'id'         => 'slider_width',
	'type'       => 'select',
	'title'      => esc_html__('Boxed or Wide Slider', 'knox'),
	'info'       => esc_html__('Select slider width.', 'knox'),
	'options'    => array(
		'wide'      => esc_html__('Wide Slider', 'knox'),
		'boxed'     => esc_html__('Boxed Slider', 'knox'),
	),
	'default'    => 'wide',
	'dependency' => array( 'slidertype_', '!=', 'true' ),// Multiple dependency
);






// Background metabox options array
$tm_metabox_background = array(
	array(
		'id'      => 'custom_background_switcher',
		'title'   => esc_html__('Custom Background', 'knox'),
		'type'    => 'switcher',
		'default' => false,
		'label'   => '<div class="cs-text-muted">'.esc_html__('If you are using Visual Composer page builder and you are adding ROWs with white background color only than please set this YES. So the spacing between each ROW will be reduced and you can see decent spacing between each ROW.', 'knox').'</div>',
	),
	array(
		'id'		 => 'custom_background',
		'type'		 => 'thememount_background',
		'title'		 => esc_html__('Body Background Properties', 'knox'),
		'after'		 => '<div class="cs-text-muted">'.esc_html__('Set background for main body. This is for main outer body background. For "Boxed" layout only', 'knox').'</div>',
		'dependency' => array( 'custom_background_switcher', '==', 'true' ),// Multiple dependency
	),
);






// Topbar metabox options array
$tm_metabox_topbar = array(
	array(
		'id'      => 'show_topbar',
		'type'    => 'select',
		'title'   => esc_html__('Show Topbar', 'knox'),
		'info'    => esc_html__('For this page only.', 'knox'),
		'options' => array(
			''      => esc_html__('Global', 'knox'),
			'yes'   => esc_html__('Yes, show Topbar', 'knox'),
			'no'    => esc_html__('No, hide Topbar', 'knox'),
		),
		'default' => '',
	),
	array(
		'id'     	 => 'topbar_bg_color',
		'type'   	 => 'select',
		'title'  	 => esc_html__('Background Color', 'knox'),
		'info'   	 => esc_html__('Please select color for background', 'knox'),
		'options' 	 => array(
			''           => esc_html__('Global', 'knox'),
			'darkgrey'   => esc_html__('Dark grey', 'knox'),
			'grey'       => esc_html__('Grey', 'knox'),
			'white'      => esc_html__('White', 'knox'),
			'skincolor'  => esc_html__('Skincolor', 'knox'),
			'custom'     => esc_html__('Custom Color', 'knox'),
		),
		'default'	 => '',
		'dependency' => array( 'show_topbar', '!=', 'no' ),// Multiple dependency
	),
	array(
		'id'		 => 'topbar_bg_custom_color',
		'type'		 => 'color_picker',
		'title'		 => esc_html__('Select Background Color', 'knox'),
		'default'	 => '#dd3333',
		'dependency' => array( 'show_topbar|topbar_bg_color', '!=|==', 'no|custom' ),
	),
	array(
		'id'		 => 'topbar_text_color',
		'type'		 => 'select',
		'title'		 => esc_html__('Text Color', 'knox'),
		'info'		 => esc_html__('Select <code>Dark</code> color if you are going to select light color in above option.', 'knox'),
		'options'	 => array(
			''          => esc_html__('Global', 'knox'),
			'white'     => esc_html__('White', 'knox'),
			'dark'      => esc_html__('Dark', 'knox'),
			'skincolor' => esc_html__('Skin Color', 'knox'),
			'custom'    => esc_html__('Custom color', 'knox'),
		),
		'default' 	 => esc_html__('Global', 'knox'),
		'dependency' => array( 'show_topbar', '!=', 'no' ),// Multiple dependency
	),
	array(
		'id'         => 'topbar_text_custom_color',
		'type'       => 'color_picker',
		'title'      => esc_html__('Custom Text Color', 'knox' ),
		'default'    => 'rgba(0, 0, 255, 0.25)',
		'dependency' => array( 'show_topbar|topbar_text_color', '!=|==', 'no|custom' ),//Multiple dependency
		'after'      => '<div class="cs-text-muted">'.esc_html__('Please select custom color for text', 'knox').'</div>',
	),
	array(
		'id'       	 => 'topbar_left_text',
		'type'     	 => 'textarea',
		'title'    	 =>  esc_html__('Topbar Left Content (overwrite default text)', 'knox'),
		'shortcode'	 => true,
		'after'  	 => '<div class="cs-text-muted">'.esc_html__('Add content for Topbar text for left area. This will overwrite default text set in Theme Options', 'knox').'</div>',
		'dependency' => array( 'show_topbar', '!=', 'no' ),// Multiple dependency
	),
	array(
		'id'         => 'topbar_right_text',
		'type'       => 'textarea',
		'title'      =>  esc_html__('Topbar Right Content (overwrite default text)', 'knox'),
		'shortcode'  => true,
		'after'      => '<div class="cs-text-muted">'.esc_html__('Add content for Topbar text for right area. This will overwrite default text set in Theme Options', 'knox').'</div>',
		'dependency' => array( 'show_topbar', '!=', 'no' ),// Multiple dependency
	),
);





// Titlebar metabox options array
$tm_metabox_titlebar = array(
	array(
		'id'       			=> 'hide_titlebar',
		'type'      		=> 'checkbox',
		'title'         	=> esc_html__('Hide Titlebar', 'knox'),
		'label'		        =>  esc_html__( 'YES, Hide the Titlebar', 'knox' ),
		'after'   			=> '<div class="cs-text-muted">'.esc_html__('If you want to hide Titlebar than check this option', 'knox').'</div>',
	),
	array(
		'id'		   		=> 'title',
		'type'     			=> 'textarea',
		'title'    		 	=>  esc_html__('Page Title', 'knox'),
		'after'  		 	=> '<div class="cs-text-muted">'.esc_html__('(Optional) Replace current page title with this title. So Search results will show the original page title and the page will show this title', 'knox').'</div>',
		'dependency'        => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	array(
		'id'		   		=> 'subtitle',
		'type'     			=> 'textarea',
		'title'    		 	=>  esc_html__('Page Subtitle', 'knox'),
		'after'  		 	=> '<div class="cs-text-muted">'.esc_html__('(Optional) Please fill page subtitle', 'knox').'</div>',
		'dependency'        => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	array(
		'type'       	 => 'heading',
		'content'    	 => esc_html__('Titlebar Background Options', 'knox'),
		'after'  	  	 => '<small>'.esc_html__('Background options for Titlebar area', 'knox').'</small>',
		'dependency'     => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	array(
		'id'		 => 'titlebar_bg_custom_options',
		'type'		 => 'select',
		'title'		 =>  esc_html__('Titlebar Background Options', 'knox'),
		'options'	 => array(
			''       	=> esc_html__('Use global settings', 'knox'),
			'custom' 	=> esc_html__('Set custom settings', 'knox'),
		),
		'default'	 => '',
		'after'		 => '<div class="cs-text-muted"><br>'.esc_html__('Select predefined color for Titlebar background color', 'knox').'</div>',
		'dependency' => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	array(
		'id'            => 'titlebar_bg_color',
		'type'          => 'select',
		'title'         =>  esc_html__('Titlebar Background Color', 'knox'),
		'options'  => array(
			''           => esc_html__('Global', 'knox'),
			'darkgrey'   => esc_html__('Dark grey', 'knox'),
			'grey'       => esc_html__('Grey', 'knox'),
			'white'      => esc_html__('White', 'knox'),
			'skincolor'  => esc_html__('Skincolor', 'knox'),
			'custom'     => esc_html__('Custom Color', 'knox'),
		),
		'default'       => '',
		'after'  		=> '<div class="cs-text-muted"><br>'.esc_html__('Select predefined color for Titlebar background color', 'knox').'</div>',
		'dependency'    => array( 'hide_titlebar|titlebar_bg_custom_options', '!=|==', 'true|custom' ),//Multiple dependency
	),
	array(
		'id'      		=> 'titlebar_background',
		'type'    		=> 'thememount_background',
		'title'  		=> esc_html__('Titlebar Background Properties', 'knox' ),
		'after'  		=> '<div class="cs-text-muted"><br>'.esc_html__('Set background for Title bar. You can set color or image and also set other background related properties', 'knox').'</div>',
		'color'			=> true,
		'dependency'   => array( 'hide_titlebar|titlebar_bg_custom_options', '!=|==', 'true|custom' ),// Multiple dependency
	),
	
	array(
		'type'       	 => 'heading',
		'content'    	 => esc_html__('Titlebar Font Settings', 'knox'),
		'after'  	  	 => '<small>'.esc_html__('Font Settings for different elements in Titlebar area', 'knox').'</small>',
		'dependency'     => array( 'hide_titlebar', '!=', true ),// Multiple dependency
	),
	array(
		'id'            => 'titlebar_font_custom_options',
		'type'          => 'select',
		'title'         =>  esc_html__('Titlebar Font Options', 'knox'),
		'options'  => array(
						''       => esc_html__('Use global settings', 'knox'),
						'custom' => esc_html__('Set custom settings', 'knox'),
		),
		'default'       => '',
		'after'  		=> '<div class="cs-text-muted"><br>'.esc_html__('Select "Use global settings" to load global font settings.', 'knox').'</div>',
		'dependency'    => array( 'hide_titlebar', '!=', true ),// Multiple dependency
	),
	array(
		'id'            => 'titlebar_text_color',
		'type'          => 'select',
		'title'         =>  esc_html__('Titlebar Text Color', 'knox'),
		'options'  => array(
						'white'  => esc_html__('White', 'knox'),
						'dark'   => esc_html__('Dark', 'knox'),
						'custom' => esc_html__('Custom Color', 'knox'),
					),
		'default'       => '',
		'after'  		=> '<div class="cs-text-muted"><br>'.esc_html__('Select <code>Dark</code> color if you are going to select light color in above option', 'knox').'</div>',
		'dependency'=> array( 'hide_titlebar|titlebar_font_custom_options', '!=|==', 'true|custom' ),// Multiple dependency
	),
	array(
		'id'             => 'titlebar_heading_font',
		'type'           => 'thememount_typography', 
		'title'          => esc_html__('Heading Font', 'knox'),
		'chosen'         => false,
		'text-align'     => false,
		'google'         => true, // Disable google fonts. Won't work if you haven't defined your google api key
		'font-backup'    => true, // Select a backup non-google font in addition to a google font
		'subsets'        => false, // Only appears if google is true and subsets not set to false
		'line-height'    => true,
		'text-transform' => true,
		'word-spacing'   => false, // Defaults to false
		'letter-spacing' => true, // Defaults to false
		'color'          => true,
		'all-varients'   => false,
		'units'       => 'px', // Defaults to px
		'default'     => array(
			"family"      => "Arimo",
			"font"        => "google",  // "google" OR "websafe"
			"font-backup" => "'Trebuchet MS', Helvetica, sans-serif",
			"font-weight" => "400",
			"font-size"   => "14",
			"line-height" => "16",
			"color"       => "#202020"
		),
		'after'  	=> '<div class="cs-text-muted"><br>'.esc_html__('Select font family, size etc. for heading in Titlebar', 'knox').'</div>',
		'dependency'=> array( 'hide_titlebar|titlebar_font_custom_options', '!=|==', 'true|custom' ),// Multiple dependency
	),
	array(
		'id'             => 'titlebar_subheading_font',
		'type'           => 'thememount_typography', 
		'title'          => esc_html__('Sub-heading Font', 'knox'),
		'chosen'         => false,
		'text-align'     => false,
		'google'         => true, // Disable google fonts. Won't work if you haven't defined your google api key
		'font-backup'    => true, // Select a backup non-google font in addition to a google font
		'subsets'        => false, // Only appears if google is true and subsets not set to false
		'line-height'    => true,
		'text-transform' => true,
		'word-spacing'   => false, // Defaults to false
		'letter-spacing' => true, // Defaults to false
		'color'          => true,
		'all-varients'   => false,
		'units'       => 'px', // Defaults to px
		'default'     => array(
			"family"      => "Arimo",
			"font"        => "google",  // "google" OR "websafe"
			"font-backup" => "'Trebuchet MS', Helvetica, sans-serif",
			"font-weight" => "400",
			"font-size"   => "14",
			"line-height" => "16",
			"color"       => "#202020"
		),
		'after'  	=> '<div class="cs-text-muted"><br>'.esc_html__('Select font family, size etc. for sub-heading in Titlebar', 'knox').'</div>',
		'dependency'=> array( 'hide_titlebar|titlebar_font_custom_options', '!=|==', 'true|custom' ),// Multiple dependency
	),
	array(
		'id'             => 'titlebar_breadcrumb_font',
		'type'           => 'thememount_typography', 
		'title'          => esc_html__('Breadcrumb Font', 'knox'),
		'chosen'         => false,
		'text-align'     => false,
		'google'         => true, // Disable google fonts. Won't work if you haven't defined your google api key
		'font-backup'    => true, // Select a backup non-google font in addition to a google font
		'subsets'        => false, // Only appears if google is true and subsets not set to false
		'line-height'    => true,
		'text-transform' => true,
		'word-spacing'   => false, // Defaults to false
		'letter-spacing' => true, // Defaults to false
		'color'          => true,
		'all-varients'   => false,
		'units'       => 'px', // Defaults to px
		'default'     => array(
			"family"      => "Arimo",
			"font"        => "google",  // "google" OR "websafe"
			"font-backup" => "'Trebuchet MS', Helvetica, sans-serif",
			"font-weight" => "400",
			"font-size"   => "14",
			"line-height" => "16",
			"color"       => "#202020"
		),
		'after'  	=> '<div class="cs-text-muted"><br>'.esc_html__('Select font family, size etc. for breadcrumbs in Titlebar', 'knox').'</div>',
		'dependency'=> array( 'hide_titlebar|titlebar_font_custom_options', '!=|==', 'true|custom' ),// Multiple dependency
	),
	
	
	array(
		'type'       	 => 'heading',
		'content'    	 => esc_html__('Titlebar Content Options', 'knox'),
		'after'  	  	 => '<small>'.esc_html__('Content options for Titlebar area', 'knox').'</small>',
		'dependency'     => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	array(
		'id'            	=> 'titlebar_view',
		'type'          	=> 'select',
		'title'         	=>  esc_html__('Titlebar Text Align', 'knox'),
		'options'       	=> array (
						''         => esc_html__('Global', 'knox'),
						'default'  => esc_html__('All Center', 'knox'),
						'left'     => esc_html__('Title Left / Breadcrumb Right', 'knox'),
						'right'    => esc_html__('Title Right / Breadcrumb Left', 	'knox'),
						'allleft'  => esc_html__('All Left', 'knox'),
						'allright' => esc_html__('All Right', 'knox'),
		),
		'default'	 => '',
		'after'  			=> '<div class="cs-text-muted">'.esc_html__('Select text align in Titlebar', 'knox').'</div>',
		'dependency' => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	array(
		'id'     		 => 'titlebar_height',
		'type'   		 => 'number',
		'title'          => esc_html__( 'Titlebar Height', 'knox' ),
		'after'  	  	 => '<div class="cs-text-muted"><br>'.esc_html__('Set height of the Titlebar. In pixel only', 'knox').'</div>',
		'default'		 => '',
		'after'   		 => ' px',
		'dependency'     => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	array(
		'id'            => 'titlebar_hide_breadcrumb',
		'type'          => 'select',
		'title'         =>  esc_html__('Hide Breadcrumb', 'knox'),
		'options'  => array(
						''     => esc_html__('Global', 'knox'),
						'no'   => esc_html__('NO, show the breadcrumb', 'knox'),
						'yes'  => esc_html__('YES, Hide the Breadcrumb', 'knox'),
		),
		'default'       => '',
		'after'  		=> '<div class="cs-text-muted"><br>'.esc_html__('You can show or hide the breadcrumb', 'knox').'</div>',
		'dependency'    => array( 'hide_titlebar', '!=', true ),//Multiple dependency
	),
	
	
);


// Other Options
$tm_other_options =  array(
	array(
		'id'     		 	=> 'skincolor',
		'type'   		 	=> 'color_picker',
		'title'  		 	=> esc_html__('Skin Color', 'knox' ),
		'after'  		 	=> '<div class="cs-text-muted">'.esc_html__('Select Skin Color for this page only. This will override Skin color set under "Theme Options" section. ', 'knox').'<br><br> <strong>' . esc_html__( 'NOTE: ' ,'knox') . '</strong> ' . esc_html__( 'Leave this empty to use "Skin Color" set in the "Theme Options" directly. ' ,'knox') . '</div>',
	),
);









/**** Metabox options - Sidebar ****/

// Getting custom sidebars 
$all_sidebars = thememount_get_all_registered_sidebars();



$tm_metabox_sidebar = array(
	array(
		'id'       => 'sidebar',
		'title'    => esc_html__('Select Sidebar Position', 'knox'),
		'type'     => 'image_select',
		'options'  => array(
			''          => get_template_directory_uri() . '/inc/images/layout_default.png',
			'no'        => get_template_directory_uri() . '/inc/images/layout_no_side.png',
			'left'      => get_template_directory_uri() . '/inc/images/layout_left.png',
			'right'     => get_template_directory_uri() . '/inc/images/layout_right.png',
			'both'      => get_template_directory_uri() . '/inc/images/layout_both.png',
			'bothleft'  => get_template_directory_uri() . '/inc/images/layout_left_both.png',
			'bothright' => get_template_directory_uri() . '/inc/images/layout_right_both.png',
		),
		'default'  => '',
	),
	array(
		'id'      => 'left_sidebar',
		'type'    => 'select',
		'title'   => esc_html__('Select Left Sidebar', 'knox'),
		'options' => $all_sidebars,
		'default' => '',
	),
	array(
		'id'      => 'right_sidebar',
		'type'    => 'select',
		'title'   => esc_html__('Select Right Sidebar', 'knox'),
		'options' => $all_sidebars,
		'default' => '',
	),
);



// Getting name of CPT from Theme Options
$knox_theme_options		  = get_option('knox_theme_options');
$pf_type_title_singular   = ( !empty($knox_theme_options['pf_type_title_singular']) ) ? $knox_theme_options['pf_type_title_singular'] : 'Portfolio' ;
$team_type_title_singular = ( !empty($knox_theme_options['team_type_title_singular']) ) ? $knox_theme_options['team_type_title_singular'] : 'Team Member' ;


// CPT list
$tm_cpt_list = array(
	'page'           => esc_html__('Page', 'knox'),
	'post'           => esc_html__('Post', 'knox'),
	'tm_portfolio'   => esc_html($pf_type_title_singular),
	'tm_team_member' => esc_html($team_type_title_singular),
	'tm_testimonial' => esc_html__('Testimonials', 'knox'),
);

// Foreach loop
foreach( $tm_cpt_list as $cpt_id=>$cpt_name ){
	
	$tm_metabox_options[] = array(
		'id'        => '_thememount_metabox_group',
		'title'     => sprintf( esc_html__('Knox - %s Single view Elements Options', 'knox'), $cpt_name ),
		'post_type' => $cpt_id,
		'context'   => 'normal',
		'priority'  => 'default',
		'sections'  => array(
		
		
			array(
				'name'   => '_thememount_slider_area_options',
				'title'  => esc_html__('Header Slider Options', 'knox'),
				'icon'   => 'fa fa-picture-o',
				'fields' => $tm_metabox_slider_area,
			),
			
			
			array(
				'name'   => '_thememount_background_options',
				'title'  => esc_html__(' Background Options', 'knox'),
				'icon'   => 'fa fa-paint-brush',
				'fields' => $tm_metabox_background,
			),
			
			
			array(
				'name'   => '_thememount_page_topbar_options',
				'title'  => esc_html__('Topbar Options', 'knox'),
				'icon'   => 'fa fa-tasks',
				'fields' => $tm_metabox_topbar,
			),
			
			
			
			array(
				'name'   => '_thememount_titlebar_options',
				'title'  => esc_html__('Titlebar Options', 'knox'),
				'icon'   => 'fa fa-align-justify',
				'fields' => $tm_metabox_titlebar,
			),
			
			
			array(
				'name'   => '_thememount_page_customize',
				'title'  => esc_html__('Other Options', 'knox'),
				'icon'   => 'fa fa-cog',
				'fields' => $tm_other_options,
			),
			
			
		),
	);
	
	
	
	/**
	 *  CPT - Sidebar
	 */
	$tm_metabox_options[]    = array(
		'id'        => '_thememount_metabox_sidebar',
		'title'     => esc_html__('Knox - Sidebar Options', 'knox'),
		'post_type' => $cpt_id,
		'context'   => 'side',
		'priority'  => 'default',
		'sections'  => array(
			array(
				'name'   => 'tm_sidebar_options',
				'fields' => $tm_metabox_sidebar,
			),
		),
	);
	
	$tm_metabox_options[]    = array(
		'id'        => 'thememount_page_row_settings',
		'title'     => esc_html__('Knox - Content ROW settings', 'knox'),
		'post_type' => $cpt_id,
		'context'   => 'side',
		'priority'  => 'default',
		'sections'  => array(
			array(
				'name'   => 'tm_content_row_settings',
				'fields' => array(
					array(
						'id'      => 'row_lower_padding',
						'title'   => esc_html__('Lower ROW Spacing', 'knox'),
						'type'    => 'switcher',
						'default' => false,
						'label'   => '<div class="cs-text-muted">'.esc_html__('If you are using Visual Composer page builder and you are adding ROWs with white background color only than please set this YES. So the spacing between each ROW will be reduced and you can see decent spacing between each ROW.', 'knox').'</div>',
					)
				)
			)
		)
	);
	
	
	
	
	
} // foreach




/* Blog Post Format - Gallery meta box */
$tm_metabox_options[] = array(
	'id'        => '_thememount_metabox_gallery',
	'title'     => esc_html__('Knox - Gallery Images', 'knox'),
	'post_type' => 'post',
	'context'   => 'normal',
	'priority'  => 'default',
	'sections'  => array(
		array(
			'name'   => 'thememount_metabox_gallery_sections',
			'fields' => array(
				array(
					'id'          => 'gallery_images',
					//'debug'       => true,
					'type'        => 'gallery',
					'title'       => esc_attr__('Slider Images', 'knox'),
					'add_title'   => esc_attr__('Add Images', 'knox'),
					'edit_title'  => esc_attr__('Edit Gallery', 'knox'),
					'clear_title' => esc_attr__('Remove Gallery', 'knox'),
					'after'       => '<br><div class="cs-text-muted">'.__('Select images for gallery. Click on "Edit Gallery" button to add images, order images or remove images in gallery.', 'knox').'</div>',
				),
			)
		)
	),
);
