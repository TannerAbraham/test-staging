<?php

/* Options for ThemeMount Blogbox */

// Team Group
$teamGroupList = array();
if( taxonomy_exists('tm_team_group') ){
	$teamGroups    = get_terms( 'tm_team_group', array( 'hide_empty' => false ) );
	$teamGroupList = array();
	foreach($teamGroups as $teamGroup){
		$name                   = $teamGroup->name.' ('.$teamGroup->count.')';
		$teamGroupList[ $name ] = $teamGroup->slug;
	}
}


// Getting Options
$knox_theme_options      = get_option('knox_theme_options');
$team_type_title           = ( !empty($knox_theme_options['team_type_title']) ) ? $knox_theme_options['team_type_title'] : 'Team Members' ;
$team_type_title_singular  = ( !empty($knox_theme_options['team_type_title_singular']) ) ? $knox_theme_options['team_type_title_singular'] : 'Team Member' ;
$team_group_title          = ( !empty($knox_theme_options['team_group_title']) ) ? $knox_theme_options['team_group_title'] : 'Team Groups' ;
$team_group_title_singular = ( !empty($knox_theme_options['team_group_title_singular']) ) ? $knox_theme_options['team_group_title_singular'] : 'Team Group' ;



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

/**
 * Box Design options
 */
$boxParams = tm_box_params();



$allParams = array_merge(

	$heading_element,
	array(
		array(
			"type"        => "dropdown",
			"holder"      => "div",
			"class"       => "",
			"heading"     => sprintf( esc_html__("Show Sortable %s Links",'knox'), $team_group_title ),
			"description" => sprintf( esc_html__("Show sortable %s links above box items so user can sort by just single click.",'knox'), $team_group_title ),
			"param_name"  => "sortable",
			"value"       => array(
				esc_html__('No','knox')  => 'no',
				esc_html__('Yes','knox') => 'yes',
			),
			"std"         => "no",
			'dependency'  => array(
				'element'            => 'boxview',
				'value_not_equal_to' => array( 'carousel' ),
			),
		),
		array(
			'type'        => 'textfield',
			'heading'     => esc_html__( 'Replace ALL word', 'knox' ),
			'param_name'  => 'allword',
			'description' => esc_html__( 'Replace ALL word in sortable group links. Default is ALL word.', 'knox' ),
			"std"         => "All",
			'dependency'  => array(
				'element'   => 'sortable',
				'value'     => array( 'yes' ),
			),
		),
		array(
			"type"        => "dropdown",
			"holder"      => "div",
			"class"       => "",
			"heading"     => esc_html__("Show Pagination",'knox'),
			"description" => sprintf( esc_html__("Show pagination links below %s boxes.",'knox'), $team_type_title_singular ),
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
			"type"        => "checkbox",
			"heading"     => sprintf( esc_html__("From %s", "knox"), $team_group_title_singular ),
			"param_name"  => "category",
			"description" => sprintf( esc_html__("If you like to show %s from selected %s than select the category here.", "knox"), $team_type_title, $team_group_title ),
			"value"       => $teamGroupList,
		),
		array(
			"type"        => "dropdown",
			"holder"      => "div",
			"class"       => "",
			"heading"     => esc_html__("Order by",'knox'),
			"description" => sprintf( esc_html__("Sort retrieved %s by parameter.",'knox'), $team_type_title_singular ),
			"param_name"  => "orderby",
			"value"       => array(
				esc_html__('No order (none)','knox')           => 'none',
				esc_html__('Order by post id (ID)','knox')     => 'ID',
				esc_html__('Order by author (author)','knox')  => 'author',
				esc_html__('Order by title (title)','knox')    => 'title',
				esc_html__('Order by slug (name)','knox')      => 'name',
				esc_html__('Order by date (date)','knox')      => 'date',
				esc_html__('Order by last modified date (modified)','knox') => 'modified',
				esc_html__('Random order (rand)','knox')       => 'rand',
				esc_html__('Order by number of comments (comment_count)','knox') => 'comment_count',
				
			),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
			"std"              => "date",
		),
		array(
			"type"        => "dropdown",
			"holder"      => "div",
			"class"       => "",
			"heading"     => esc_html__("Order",'knox'),
			"description" => esc_html__("Designates the ascending or descending order of the 'orderby' parameter.",'knox'),
			"param_name"  => "order",
			"value"       => array(
				esc_html__('Ascending (1, 2, 3; a, b, c)','knox')  => 'ASC',
				esc_html__('Descending (3, 2, 1; c, b, a)','knox') => 'DESC',
			),
			'edit_field_class' => 'vc_col-sm-6 vc_column',
			"std"              => "DESC",
		),
		array(
			"type"        => "dropdown",
			"heading"     => esc_html__("Show", "knox"),
			"param_name"  => "show",
			"description" => sprintf( esc_html__("How many %s item you want to show.", "knox"), $team_type_title ),
			"value"       => array(
				esc_html__("All", "knox") => "-1",
				esc_html__("1", "knox")  => "1",
				esc_html__("2", "knox") => "2",
				esc_html__("3", "knox") => "3",
				esc_html__("4", "knox") => "4",
				esc_html__("5", "knox") => "5",
				esc_html__("6", "knox") => "6",
				esc_html__("7", "knox") => "7",
				esc_html__("8", "knox") => "8",
				esc_html__("9", "knox") => "9",
				esc_html__("10", "knox") => "10",
			),
			"std"  => "4",
		),
		array(
			"type"        => "dropdown",
			"holder"      => "div",
			"class"       => "",
			"heading"     => esc_html__("Box Design",'knox'),
			"description" => esc_html__("Select box design.",'knox'),
			"param_name"  => "view",
			"value"       => thememount_global_team_member_template_list( true ),
			"std"         => "overlay",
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
		)
	),
	$boxParams,
	array(
		tm_vc_ele_css_editor_option(),
	)
	
);





$params = $allParams;



// Changing default values
$i = 0;
foreach( $params as $param ){
	$param_name = (isset($param['param_name'])) ? $param['param_name'] : '' ;
	if( $param_name == 'column' ){
		$params[$i]['std'] = 'four';
		
	} else if( $param_name == 'h2' ){
		$params[$i]['std'] = 'Our Team';
	
	} else if( $param_name == 'h2_use_theme_fonts' ){
		$params[$i]['std'] = 'yes';
		
	} else if( $param_name == 'h4_use_theme_fonts' ){
		$params[$i]['std'] = 'yes';
			
	} else if( $param_name == 'txt_align' ){
		$params[$i]['std'] = 'center';
		
	}
	
	$i++;
}



global $tm_sc_params_teambox;
$tm_sc_params_teambox = $params;


vc_map( array(
	"name"     => sprintf( esc_html__("ThemeMount %s Box", "knox"), $team_type_title_singular ),
	"base"     => "tm-teambox",
	"icon"     => "icon-thememount-vc",
	'category' => esc_html__( 'ThemeMount Special Elements', 'knox' ),
	"params"   => $params,
) );