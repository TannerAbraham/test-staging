<?php
/*
 *	Register Flyouts Custom Post Type
 *
 * 	@author		Kerry Kline
 * 	@link		http://www.bnecreative.com
 *	@package	BNE Flyouts
 *
*/


// Exit if accessed directly
if( ! defined( 'ABSPATH' ) ) exit; 


class BNE_Flyout_CPT {


	/*
	 *	Post type name
	 *
	 *	@var string $post_type_name Holds the name of the post type.
	 *
	*/
	public $post_type_name = 'bne_flyout';
	

    /*
     * 	Constructor
     *
     *	@since 	v1.3.8
     *
    */
	function __construct() {

		
	    /*
	     * 	Hook into BNE_CPT and register a new custom post type.
	     *	Translation is taken care of in the BNE_CPT class.
	     *
	    */
		$cpt = new BNE_CPT( $this->post_type_name, array(
			'singular'		=> 	esc_html__( 'Flyout', 'bne-flyout' ),
			'plural'		=> 	esc_html__( 'Flyouts', 'bne-flyout' ),
			'args'			=>	array(
				'labels'		=>	array(
					'menu_name' 	=> 	esc_html__( 'Flyouts', 'bne-flyout' ),
				),
				'supports'				=>	array( 'title', 'editor' ),
			    'public'             	=> 	false,
			    'publicly_queryable' 	=> 	false,
			    'show_ui'            	=> 	true,
			    'show_in_menu'       	=> 	true,
			    'show_in_nav_menus'  	=> 	false,
			    'show_in_admin_bar'  	=> 	false,
			    'hierarchical'       	=> 	false,
			    'has_archive'        	=> 	false,
			    'menu_icon'				=>	'dashicons-share-alt2'
			),
		));
		
		
	    /*
	     * 	Hook into BNE_CPT's set_taxomony function
	     *	and set our translation slug.
	     *
	    */
		$cpt->set_textdomain( 'bne-flyout' );


	    // Post List Columns
		add_filter( "manage_edit-{$this->post_type_name}_columns", array( $this, 'columns' ), 10, 1 );
		add_action( "manage_{$this->post_type_name}_posts_custom_column",  array( $this, 'column_content' ), 10, 2 );
				
		// CPT CMB2 Fields
		add_action( 'cmb2_admin_init', array( $this, 'cmb2_metabox' ) );
		add_action( "cmb2_before_post_form_{$this->post_type_name}_content_metabox", array( $this, 'cmb2_metabox_scripts' ), 10, 2 );
		
	}


	/*
	 *	Add/Remove Columns on Post List Admin Screen
	 *
	 *	@since 		v1.0
	 *	@updated 	v1.3.8
	 *
	*/
	function columns( $columns ) {
		
		// Remove Columns
		unset( $columns['date'] );
		unset( $columns['author'] );
	
		// Add Columns
	    $columns['bne_flyout_classname'] = esc_html__( 'Classname', 'bne-flyout' );

	    return $columns;
	
	}




	/*
	 *	Add Content to Columns on Post List Admin Screen
	 *
	 *	@since 		v1.0
	 *	@updated 	v1.3.8
	 *
	*/
	function column_content( $column, $post_id ) {
	
		// Trigger Classname
		if( $column === 'bne_flyout_classname' ) {
			echo 'flyout-trigger-id-'.$post_id;
		}
	
	
	}



	/*
	 *	Meta Box
	 *
	 *	Defines a set of meta boxes for our CPT.
	 *
	 *	@since 		v1.0
	 *	@updated 	v1.3.8
	 *
	*/
	function cmb2_metabox() {
	
		// Set field prefix
		$prefix = $this->post_type_name.'_';
	

		/*
		 *	Flyout Content Metabox
		 *
		 *	Initiates the Metabox with CMB2 and display
		 *	within the Admin on our CPT.
		 *
		*/
		$cmb = new_cmb2_box( array(
			'id'            	=>	$prefix.'content_metabox',
			'title'         	=>  esc_html__( 'Flyout Content', 'bne-flyout' ),
			'object_types'  	=>  array( $this->post_type_name ),
			'classes'			=>	'bne-cmb-wrapper'
		) );
	
		// Custom Menu
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Custom Menu', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Add an available custom menu (Appearance > Menus) to this Flyout.', 'bne-flyout' ),
			'id'				=> 	$prefix.'custom_menu',
			'type'				=> 	'select',
			'show_option_none'	=> 	true,
			'options_cb'			=> 	array( $this, 'cmb_get_custom_menus'),
		) );
	
	
	
		// Content Order
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Content Order', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'If using a custom menu and content, which order should they be?', 'bne-flyout' ),
			'id'				=> 	$prefix.'content_order',
			'type'				=> 	'select',
			'show_option_none'	=> 	false,
			'options'			=> 	array(
				1 					=> esc_html__( 'Content then Menu', 'bne-flyout' ),
				2 					=> esc_html__( 'Menu then Content', 'bne-flyout' ),
			),
			'default'			=>	1,
		) );
	
	


	
		/*
		 *	Flyout Styles Metabox
		 *
		 *	Initiates the Metabox with CMB2 and display
		 *	within the Admin on our CPT.
		 *
		*/
		$cmb = new_cmb2_box( array(
			'id'            	=>	$prefix.'styles_metabox',
			'title'         	=>  esc_html__( 'Flyout Styles', 'bne-flyout' ),
			'object_types'  	=>  array( 'bne_flyout' ),
			'classes'			=>	'bne-cmb-wrapper'
		) );

		// Header Color
		$cmb->add_field( array(
		    'name'    			=> 	esc_html__( 'Headings', 'bne-flyout' ),
		    'desc'				=>	esc_html__( 'Sets the color for headers (h1-h6) within the Flyout container.', 'bne-flyout' ),
		    'id'      			=> 	$prefix.'content_font_header_color',
		    'type'    			=> 	'colorpicker',
		    'default' 			=> 	'#ffffff',
		) );
	
		// Body Color
		$cmb->add_field( array(
		    'name'    			=> 	esc_html__( 'Body Text', 'bne-flyout' ),
		    'desc'				=>	esc_html__( 'Sets the general font color within the Flyout container.', 'bne-flyout' ),
		    'id'      			=> 	$prefix.'content_font_color',
		    'type'    			=> 	'colorpicker',
		    'default' 			=> 	'#ffffff',
		) );
		
		// Link Color
		$cmb->add_field( array(
		    'name'    			=> 	esc_html__( 'Links', 'bne-flyout' ),
		    'desc'				=>	esc_html__( 'Sets the color for links within the Flyout container.', 'bne-flyout' ),
		    'id'      			=> 	$prefix.'content_font_link_color',
		    'type'    			=> 	'colorpicker',
		    'default' 			=> 	'#eeeeee',
		) );
	
		// Background Color
		$cmb->add_field( array(
		    'name'    			=> 	esc_html__( 'Background Color', 'bne-flyout' ),
		    'desc'				=>	esc_html__( 'Sets a background color to the Flyout container. You can combine this with a repeated semi-transparent background image.', 'bne-flyout' ),
		    'id'      			=> 	$prefix.'background_color',
		    'type'    			=> 	'colorpicker',
		    'default' 			=> 	'#333333',
			'options' 			=> 	array(
				'alpha' 			=> 	true, 
			),
		) );
	
		// Background Image
		$cmb->add_field( array(
			'name'    			=>	esc_html__( 'Background Image', 'bne-flyout' ),
			'desc'    			=>	esc_html__( 'Sets a background image to the Flyout container.', 'bne-flyout' ),
			'id'      			=>	$prefix.'background_image',
			'type'    			=>	'file',
			'options' 			=>	array(
				'url'      				=> 	false,
				'add_upload_file_text' 	=>  esc_html__( 'Select Image', 'bne-flyout' ),
			),
		) );
	
		// Background Image Repeat
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Background Image Repeat', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Sets the image repeat pattern. By selecting "No-Repeat" the background image will fill (cover) the entire Flyout; therefore, use an image size that best fits your desired Flyout size.', 'bne-flyout' ),
			'id'				=> 	$prefix.'background_image_repeat',
			'type'				=> 	'select',
			'show_option_none'	=> 	false,
			'options'			=> 	array(
				'no-repeat' 	=> 	esc_html__( 'No Repeat', 'bne-flyout' ),
				'repeat-x' 		=> 	esc_html__( 'Repeat Horizontally', 'bne-flyout' ),
				'repeat-y' 		=> 	esc_html__( 'Repeat Vertically', 'bne-flyout' ),
				'repeat' 		=> 	esc_html__( 'Repeat All', 'bne-flyout' ),
			),
		) );
	
		// Background Image Position
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Background Image Position', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Sets the image position within the Flyout container.', 'bne-flyout' ),
			'id'				=> 	$prefix.'background_image_position',
			'type'				=> 	'select',
			'show_option_none'	=> 	false,
			'options'			=> 	array(
				'left top' 			=> 	esc_html__( 'Left Top', 'bne-flyout' ),
				'left center' 		=> 	esc_html__( 'Left Center', 'bne-flyout' ),
				'left bottom' 		=> 	esc_html__( 'Left Bottom', 'bne-flyout' ),
				'right top' 		=> 	esc_html__( 'Right Top', 'bne-flyout' ),
				'right center' 		=> 	esc_html__( 'Right Center', 'bne-flyout' ),
				'right bottom' 		=> 	esc_html__( 'Right Bottom', 'bne-flyout' ),
				'center top' 		=> 	esc_html__( 'Center Top', 'bne-flyout' ),
				'center center' 	=> 	esc_html__( 'Center Center', 'bne-flyout' ),
				'center bottom' 	=> 	esc_html__( 'Center Bottom', 'bne-flyout' ),
			),
		) );
	
	

	
		/*
		 *	Flyout Settings Metabox
		 *
		 *	Initiates the Metabox with CMB2 and display
		 *	within the Admin on our CPT.
		 *
		*/
		$cmb = new_cmb2_box( array(
			'id'            	=>	$prefix.'settings_metabox',
			'title'         	=>  esc_html__( 'Flyout Settings', 'bne-flyout' ),
			'object_types'  	=>  array( 'bne_flyout' ),
			'classes'			=>	'bne-cmb-wrapper'
		) );
	
	
	
		// Flyout Location
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Location', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Choose the window side to "flyout" your content from.', 'bne-flyout' ),
			'column' 			=> 	array( 'name' => esc_html__( 'Flyout Location', 'bne-flyout'), 'position' => 2 ),
			'id'				=> 	$prefix.'location',
			'type'				=> 	'select',
			'show_option_none'	=> 	false,
			'options'			=> 	array(
				'Left Side' 		=> 	esc_html__( 'Left Side', 'bne-flyout' ),
				'Right Side' 		=> 	esc_html__( 'Right Side', 'bne-flyout' ),
				'Top Side' 			=> 	esc_html__( 'Top Side', 'bne-flyout' ),
				'Bottom Side' 		=> 	esc_html__( 'Bottom Side', 'bne-flyout' ),
			),
		) );
	
		// Flyout Size
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Size', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Sets the size of the Flyout container in pixels (px). This will be the width for left and right Flyout locations, and the height for top and bottom Flyout locations. The Flyout will automatically adjust if the screen size is smaller than the Flyout container.', 'bne-flyout' ),
			'id'				=> 	$prefix.'size',
			'type'				=> 	'text',
			'before_field'		=>	'<div class="bne-input-append">px</div>',
			'classes'			=>	'has-input-wrap',
			'default'			=>	'300',
		) );
	
		// Flyout Displacement
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Displacement', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Specify how the page content reacts to the Flyout appearing. You can either "Push" the page content out of the way, or you can "Slide" over the content.', 'bne-flyout' ),
			'id'				=> 	$prefix.'displacement',
			'type'				=> 	'select',
			'show_option_none'	=> 	false,
			'options'			=> 	array(
				'true' 				=> esc_html__( 'Push Content (default)', 'bne-flyout' ),
				'false' 			=> esc_html__( 'Slide Over Content', 'bne-flyout' ),
			),
		) );
	
		// Flyout Page Restriction
		// Uses the Field Select2 Add-on (/lib/cmb-field-select2/)
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Page Restrictions', 'bne-flyout' ),
			'desc'				=> 	__( 'Restrict this Flyout to <strong><u>only be available</u></strong> on certain <strong><u>pages</u></strong> within your website. To extend to other post types and conditional logic, see the support docs.', 'bne-flyout' ),
			'id'				=> 	$prefix.'restrictions',
			'type'				=> 	'pw_multiselect',
			'show_option_none'	=> 	false,
			'options_cb'		=> 	array( $this, 'cmb_get_post_objects' ),
			'attributes'		=>	array(
				'data-placeholder'	=>	esc_html__( 'Select Pages', 'bne-flyout' )
			),
	
		) );
	
		// Field - Flyout User Role Restriction
		// Uses the Field Select2 Add-on (/lib/cmb-field-select2/)
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'User Role Restrictions', 'bne-flyout' ),
			'desc'				=> 	__( 'Restrict this Flyout to <strong><u>only be available</u></strong> on certain <strong><u>user roles</u></strong> within your website. To extend to other conditional logic, see the support docs.', 'bne-flyout' ),
			'id'				=> 	$prefix.'restrictions_user_role',
			'type'				=> 	'pw_multiselect',
			'show_option_none'	=> 	false,
			'options_cb'		=> 	array( $this, 'cmb_get_user_roles'),
			'attributes'		=>	array(
				'data-placeholder'	=>	esc_html__( 'Select User', 'bne-flyout' )
			),
	
		) );
	


		/*
		 *	Flyout Trigger Metabox
		 *
		 *	Initiates the Metabox with CMB2 and display
		 *	within the Admin on our CPT.
		 *
		*/
		$cmb = new_cmb2_box( array(
			'id'           		=>	$prefix.'trigger_metabox',
			'title'         	=>  esc_html__( 'Trigger Settings', 'bne-flyout' ),
			'object_types'  	=>  array( 'bne_flyout' ),
			'classes'			=>	'bne-cmb-wrapper'
		) );
	
	
		// Trigger Type
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Type', 'bne-flyout' ),
			'desc'				=> 	__( 'By default, the only way to expose a Flyout is to click on a trigger button or image used on the side of the browser window. However, you can control this: just add the trigger classname for this Flyout to any element on your page (link, button, image). Then that element becomes the trigger for this flyout.<br><br><strong>Note:</strong> Choosing "Hide" will not show the trigger on the side of the browser window at all, but will allow the Flyout to be triggered from a custom page element using a classname.', 'bne-flyout' ),
			'column' 			=> 	array( 'name' => esc_html__( 'Trigger Type', 'bne-flyout'), 'position' => 3 ),
			'id'				=> 	$prefix.'trigger_type',
			'type'				=> 	'select',
			'show_option_none'	=> 	false,
			'options'			=> 	array(
				'Button' 			=> esc_html__( 'Button', 'bne-flyout' ),
				'Image' 			=> esc_html__( 'Image', 'bne-flyout' ),
				'Hide'				=> esc_html__( 'Hide', 'bne-flyout' ),
			),
			'row_classes'		=>	'trigger_type_controller',
		) );
	
		// Trigger Location
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Location', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Set the location of the Flyout trigger.<br><br><strong>Note:</strong> It\'s usually best, for the user, for this to match the same side as the Flyout Location.', 'bne-flyout' ),
			'column' 			=> 	array( 'name' => esc_html__( 'Trigger Location', 'bne-flyout'), 'position' => 4 ),
			'id'				=> 	$prefix.'trigger_location',
			'type'				=> 	'select',
			'show_option_none'	=> 	false,
			'options'			=> 	array(
				'Left Side' 		=> esc_html__( 'Left Side', 'bne-flyout' ),
				'Right Side' 		=> esc_html__( 'Right Side', 'bne-flyout' ),
				'Top Side' 			=> esc_html__( 'Top Side', 'bne-flyout' ),
				'Bottom Side' 		=> esc_html__( 'Bottom Side', 'bne-flyout' ),
			),
			'row_classes'		=>	'flyout-option-hide trigger_type_if_button_or_image',
		) );
	
	
	
		/*
		 *	Trigger Position
		 *
		 *	Note: The ID includes "_top" because it is the legacy field ID from when only a trigger
		 *	could be on the left or right. Starting with v1.2, triggers could also be top and bottom.
		 *	Therefore, the id "_top" was left for legacy users.
		 *
		*/
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Position', 'bne-flyout' ),
			'desc'				=> 	__( 'Enter a numerical value including a css unit such as "px", "%", or "em". Example: "40%" or "150px". The default unit is "%".<br><br>- <strong>Left/Right Trigger Location:</strong> If the trigger is located on either the left or right side, this will be the value from the <strong><u>top</u></strong> of the window.<br> - <strong>Top/bottom Trigger Location:</strong> If the trigger is located on the top or bottom side, this will be the value from the <strong><u>left</u></strong> of the browser window.', 'bne-flyout' ),
			'id'				=> 	$prefix.'trigger_position_top',
			'type'				=> 	'text',
			'default'			=>	'40%',
			'row_classes'		=>	'flyout-option-hide trigger_type_if_button_or_image',
		) );
	
		// Button Label
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Button Label', 'bne-flyout' ),
			'desc'				=> 	__( 'This is the text used for the button label. The following tags are allowed: &lt;i>, &lt;span>, &lt;br>, and &lt;em>.', 'bne-flyout' ),
			'id'				=> 	$prefix.'trigger_button_label',
			'type'				=> 	'text',
			'default'			=>	'Click Here',
			'row_classes'		=>	'flyout-option-hide trigger_type_if_button',
			'sanitization_cb'	=>	array( $this, 'sanitize_btn_label' ),
		) );
	
		// Button Color
		$cmb->add_field( array(
		    'name'    			=> 	esc_html__( 'Button Color', 'bne-flyout' ),
		    'desc'				=>	esc_html__( 'The background color for the button.', 'bne-flyout' ),
		    'id'      			=> 	$prefix.'trigger_background_color',
		    'type'    			=> 	'colorpicker',
		    'default' 			=> 	'#333333',
			'options' 			=> 	array(
				'alpha' 			=> 	true, 
			),
			'row_classes'		=>	'flyout-option-hide trigger_type_if_button',
		) );
		
		// Button Image
		$cmb->add_field( array(
			'name'    			=>	esc_html__( 'Button Image', 'bne-flyout' ),
			'desc'    			=>	esc_html__( 'Choose an image to represent the flyout trigger. For best results, use an image that is already sized for your needs. Left and Right image trigger locations have a max-width of 200px to help prevent covering too much of your content.', 'bne-flyout' ),
			'id'      			=>	$prefix.'trigger_image',
			'type'    			=>	'file',
			'options' 			=>	array(
				'url'      				=> 	false,
				'add_upload_file_text' 	=>  esc_html__( 'Select Image', 'bne-flyout' ),
			),
			'row_classes'		=>	'flyout-option-hide trigger_type_if_image',
		) );
	
		// Trigger Link
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Page Link', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Override this trigger to open another page instead of opening a Flyout. Leave blank to open a Flyout normally.', 'bne-flyout' ),
			'id'				=> 	$prefix.'trigger_page',
			'type'				=> 	'text_url',
			'attributes'		=>	array(
				'placeholder'		=>	'http://www.domain.com/page/'	
			),
			'before_field'		=>	'<div class="bne-input-prepend"><span class="dashicons dashicons-admin-site"></span></div>',
			'classes'			=>	'has-input-wrap flyout-option-hide trigger_type_if_button_or_image',
		) );
	
		// Trigger Link
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Page Target', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'How should the trigger open the page?', 'bne-flyout' ),
			'id'				=> 	$prefix.'trigger_page_target',
			'type'				=> 	'select',
			'options'			=>	array(
				'_self'				=>	esc_html__( 'Open in the same window', 'bne-flyout' ),
				'_blank'			=>	esc_html__( 'Open in a new Window',	 'bne-flyout' ),
			),
			'row_classes'		=>	'flyout-option-hide trigger_type_if_button_or_image',
		) );
	
		// Trigger Visibility
		$cmb->add_field( array(
			'name'				=>	esc_html__( 'Responsive Visibility', 'bne-flyout' ),
			'desc'				=> 	esc_html__( 'Select any responsive class you\'d like to hide this trigger on. This is optional, but can be utilized to deliver different Flyouts to different devices. Also useful to simply hide the trigger for small screens so that they don\'t take up as much space.', 'bne-flyout' ),
			'id'				=> 	$prefix.'trigger_visibility',
			'type'				=> 	'multicheck',
			'select_all_button' => 	false,
			'options'			=> 	array(
				'hide_on_standard' 	=>	esc_html__( 'Hide on Standard Resolutions ( > 1024px)', 'bne-flyout' ),
				'hide_on_tablet' 	=>	esc_html__( 'Hide on Tablets ( 481px to 1024px )', 'bne-flyout' ),
				'hide_on_mobile' 	=>	esc_html__( 'Hide on Mobile Devices ( 0 < 480px )', 'bne-flyout' ),
			),
			'row_classes'		=>	'flyout-option-hide trigger_type_if_button_or_image',
		) );


		
		/*
		 *	Flyout Classname Metabox
		 *
		 *	Initiates the Metabox with CMB2 and display
		 *	within the Admin on our CPT.
		 *
		 *	@TODO: May cause error with the Irish language while doing a bulk trash of post??? (June 4, 2019)
		*/
		if( isset( $_GET['post'] ) ) {
			$cmb = new_cmb2_box( array(
				'id'            =>	$prefix.'classname_metabox',
				'title'         =>  esc_html__( 'Flyout Trigger Class', 'bne-flyout' ),
				'object_types'  =>  array( $this->post_type_name ),
				'context'      	=> 	'side',
				'priority'		=>	'default',
				'classes'		=>	'bne-cmb-wrapper'
			) );
		
			$class_name_text = '<p style="margin-top:0;">'.esc_html__( 'This class allows you use any html element (link, image, menu item, etc) on your page to trigger this flyout.', 'bne-flyout' ).'</p>';
			$class_name_text .= '<p><strong>'.esc_html__( 'Trigger Class', 'bne-flyout' ).':</strong><br> flyout-trigger-id-'.$_GET['post'].'</p>';
			$class_name_text .= '<p><strong>'.esc_html__( 'Example', 'bne-flyout' ).':</strong><br>';
			$class_name_text .= '&lt;a href="#" class="flyout-trigger-id-'.$_GET['post'].'">Click Me!&lt;/a></p>';
			$cmb->add_field( array(
				'name'			=>	'',
				'desc'			=> 	'',
				'id'			=> 	$prefix.'section_classname',
				'type'			=> 	'title',
				'save_field' 	=> 	false,
				'after_field'	=>	$class_name_text
			) );
		}
	

	}
	



	/*
	 *	Meta Box CSS / JS
	 *
	 *	Injects needed scripts/styles for our fields
	 *
	 *	@since 		v1.3
	 *	@updated 	v1.3.8
	 *
	*/
	function cmb2_metabox_scripts( $post_id, $cmb ) {
		?>
		<!-- Admin Form CSS -->
		<style type="text/css">
			p.cmb2-metabox-description { color: #888; }
		</style>
		<!-- Admin Form JS -->
		<script type="text/javascript">
			jQuery(document).ready(function($) { 

				// Wraps input fields to allow append/prepend content.
				$('.bne-cmb-wrapper .has-input-wrap input').wrap('<div class="bne-input-wrap"></div>');
				
				// Hide fields that should be hidden
				$('.flyout-option-hide').hide();
				
				/*
				 *	Set conditional fields on post load based on
				 *	the Trigger Type field.
				*/
				if( $('#bne_flyout_trigger_type').val() === 'Image' ) {
					$('.trigger_type_if_image, .trigger_type_if_button_or_image').show(); 
				}
				
				if( $('#bne_flyout_trigger_type').val() === 'Button' ) {
					$('.trigger_type_if_button, .trigger_type_if_button_or_image').show(); 
				}
				
				/*
				 *	Listen for the Trigger Type field to change
				 *	and adjust the conditional fields appropriately.
				*/
			    $('#bne_flyout_trigger_type').on('change', function() {
					
					// If Button
					if( this.value === 'Button' ) {
						$('.trigger_type_if_button, .trigger_type_if_button_or_image').show(); 
					} else {
						$('.trigger_type_if_button').hide(); 
					}
	
					// If Image
					if( this.value === 'Image' ) {
						$('.trigger_type_if_image, .trigger_type_if_button_or_image').show();
					} else {
						$('.trigger_type_if_image').hide(); 
					}
					
					// If Hide
					if( this.value === 'Hide' ) {
						$('.trigger_type_if_image, .trigger_type_if_button, .trigger_type_if_button_or_image').hide(); 
					}
					
				});
			
			});
		</script>	
		<?php
	}


	
	/*
	 *	Button Label Text field Sanitize Callback
	 *	Allows minor html tags within the tagline textfield.
	 *
	 *	@value	string	The value entered in the field before saving.
	 *
	 *	@note	http://php.net/manual/en/function.strip-tags.php
	 *	@since 		v1.3
	 *	@updated 	v1.3.8
	 *
	*/
	function sanitize_btn_label( $value ) {
	    return strip_tags( $value, '<i><span><br><br/><em>' );
	}



	/*
	 *	CMB Get Custom Menus
	 *
	 *	Grabs the ID and name of any available
	 *	custom menu that has menu items. Then sets
	 *	the array with the ID => Name to be used within
	 *	a select option field.
	 *
	 *	@since 		v1.3
	 *	@updated 	v1.3.8
	 *
	*/
	function cmb_get_custom_menus() {
		
		$menus = get_terms( 'nav_menu', array( 'hide_empty' => true ) );
		
		$items = array();
		foreach( $menus as $menu ) {
			$items[$menu->term_id] = $menu->name;
		}
		
		return $items;
	
	}




	/*
	 *	Get Post Objects
	 *
	 *	A helper function to get available posts from
	 *	any post type and display them in a select field.
	 *
	 *	@since 		v1.3
	 *	@updated 	v1.3.8
	 *
	*/
	function cmb_get_post_objects() {
		
		$post_types = array( 'post', 'page' );
	
		$args = array(
			'post_type'			=>	apply_filters( 'bne_flyout_cmb_get_post_types', $post_types ),
			'posts_per_page'	=>	'-1',
			'order'				=>	'ASC',
			'orderby'			=>	'name',
		);
		
		$posts = get_posts( $args );
		
		$items = array();
		foreach( $posts as $post ) {
			$items[$post->ID] = $post->post_title. ' ('.$post->post_type.' - ID: '.$post->ID.')';
		}
		wp_reset_postdata();
			
		return $items;	
	}
	


	/*
	 *	Get User Roles
	 *
	 *	A helper function to get available user roles
	 *	and display them in a select field.
	 *
	 *	@since v1.3
	*/
	function cmb_get_user_roles() {
	
		global $wp_roles;
		$items = $wp_roles->get_names();
		
		// Add an additional role to select non-users.
		$items['non_users'] = __( 'Non Users (Not Logged In)', 'bne-flyout');
			
		return $items;	
	}

}
$BNE_Flyout_CPT = new BNE_Flyout_CPT();