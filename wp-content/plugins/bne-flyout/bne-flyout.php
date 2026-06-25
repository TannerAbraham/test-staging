<?php
/*
 * Plugin Name: BNE Flyout
 * Version: 1.4.3
 * Plugin URI: http://www.bnecreative.com/products/off-canvas-sidebar-content-for-wordpress/
 * Description:  Adds hidden sidebars or off-canvas content areas (left, right, top, and bottom), including custom menus, to all pages of your website that are triggered from a floating image, button or inline element.
 * Author: Kerry Kline
 * Author URI: http://www.bnecreative.com
 * Requires at least: 4.7
 * License: GPL2

    Copyright 2015-2020 BNE Creative

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License version 2,
    as published by the Free Software Foundation.

    You may NOT assume that you can use any other version of the GPL.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    The license for this software can likely be found here:
    http://www.gnu.org/licenses/gpl-2.0.html

*/


// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;


class BNE_Flyouts {

	
    /*
     * 	Constructor
     *
     *	@since v1.3.8
     *
    */
	function __construct() {
		
		// Set Constants
		define( 'BNE_FLYOUT_VERSION', '1.4.3' );
		define( 'BNE_FLYOUT_DIR', dirname( __FILE__ ) );
		define( 'BNE_FLYOUT_URI', plugins_url( '', __FILE__ ) );
		define( 'BNE_FLYOUT_BASENAME', plugin_basename( __FILE__ ) );
		
		// Textdomain
		add_action( 'plugins_loaded', array( $this, 'text_domain' ) );
		
		// Setup Includes / Files
		add_action( 'after_setup_theme', array( $this, 'setup' ) );
		
		// Scripts 
		add_action( 'wp_enqueue_scripts', array( $this, 'frontend_scripts' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'admin_scripts' ), 11, 1 );

	}


	/*
	 * 	Textdomain for Localization
	 *
     *	@since 		v1.0
     *	@udpated 	v1.3.8
     *
	*/
	function text_domain() {
		load_plugin_textdomain( 'bne-flyout', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
	}



	/*
	 *	Plugin Setup
	 *	
     *	@since 		v1.0
     *	@udpated 	v1.4
	 *
	*/
	function setup() {
	
		// CPT
		include_once( BNE_FLYOUT_DIR . '/includes/lib/bne-cpt.php' );
		include_once( BNE_FLYOUT_DIR . '/includes/cpt.php' );
		
		// Admin
		if( is_admin() ) {
			
			// CMB2 Library
			include_once( BNE_FLYOUT_DIR . '/includes/lib/cmb2/init.php' );
			if( !class_exists( 'PW_CMB2_Field_Select2', false ) ) {
				include_once( BNE_FLYOUT_DIR . '/includes/lib/cmb-field-select2/cmb-field-select2.php' );
			}
					
		// Frontend
		} else {
			include_once( BNE_FLYOUT_DIR . '/includes/flyout-styles.php' );
			include_once( BNE_FLYOUT_DIR . '/includes/flyout-output.php' );
		}

	
		// Custom Menu Walker
		add_filter( 'walker_nav_menu_start_el', array( $this, 'flyout_nav_walker'), 10, 4 );

		
		/*
		 * 	Duplicate 'the_content' filters for Flyout get_the_content()
		 * 
		 * 	@author Bill Erickson
		 * 	@link http://www.billerickson.net/code/duplicate-the_content-filters/
		 *
		 *	This allows us to duplicate the benefits of the_content() filter
		 *	without having to worry about other plugins altering it.
		 *	Supports formatting, oembeds, and shortcodes.
		 *
		 *	@since v1.3.2
		*/
		global $wp_embed;
		add_filter( 'bne_flyout_the_content', 'wptexturize' );							// Converts quotes/ dashes etc.
		//add_filter( 'bne_flyout_the_content', 'convert_chars' );						// Converts numbe characters
		add_filter( 'bne_flyout_the_content', 'wpautop' ); 								// Apply formatting to hte content.
		add_filter( 'bne_flyout_the_content', 'shortcode_unautop' ); 					// Don't wrap shortcodes with <p> tags
		add_filter( 'bne_flyout_the_content', 'do_shortcode' );							// Allows shortcodes
		add_filter( 'bne_flyout_the_content', array( $wp_embed, 'run_shortcode' ), 8 );	// Allows Oembed shortcodes
		add_filter( 'bne_flyout_the_content', array( $wp_embed, 'autoembed'), 8 );		// Allows Oembed links
		

		/*
		 *	Plugin Update Function (BNE Server)
		 *	Allows updating the plugin from the WP Dashboard.
		 *
		*/
		require( BNE_FLYOUT_DIR .'/includes/lib/update-checker/plugin-update-checker.php' );
		$BNE_flyouts_update = Puc_v4_Factory::buildUpdateChecker(
			'https://updates.bnecreative.com/?action=get_metadata&slug=bne-flyout',
			__FILE__,
			'bne-flyout'
		);

		
	}




	/*
	 *	Register frontend CSS and JS
	 *
	 *	@since 		v1.0
	 *	@updated 	v1.3.8
	 *
	*/
	function frontend_scripts() {
		
		//$min = ( defined('WP_DEBUG') && true === WP_DEBUG ) ? '' : '.min';

		// Register the CSS
		wp_register_style( 'bne_flyouts', BNE_FLYOUT_URI . '/assets/css/bne-flyout.css', '', BNE_FLYOUT_VERSION, 'all' );
	
		// Dev version
		//wp_register_script( 'sidr', BNE_FLYOUT_URI . '/assets/js/jquery.sidr.dev.js', array('jquery'), BNE_FLYOUT_VERSION, true );
	
		// Register Sidr JS
		wp_register_script( 'sidr', BNE_FLYOUT_URI . '/assets/js/jquery.sidr.min.js', array('jquery'), BNE_FLYOUT_VERSION, true );
	
		// Enqueue the plugin CSS and JS
		wp_enqueue_style( 'bne_flyouts' );
		//wp_enqueue_script( 'sidr' ); // Moved to flyout-output.php
		
	}



	/*
	 *	
	 *	Register Admin CSS and JS
	 *
	 *	@since 		v1.3
	 *	@updated	v1.4.3
	 *
	*/
	function admin_scripts( $hook ) {

		global $post;
		
		if( $hook == 'post-new.php' || $hook == 'post.php' ) {
			if( 'bne_flyout' === $post->post_type ) {     
				if( !defined('BNE_FRAMEWORK_VERSION') ) {
					wp_enqueue_style( 'bne-cmb-admin', BNE_FLYOUT_URI . '/assets/css/bne-flyout-admin.css', '', BNE_FLYOUT_VERSION, 'all'  );

					// July 2020 : compatibility with WP5.5 => wpColorPickerL10n are not loaded by WP core anymore, but we need the alpha colorpickers
					// @note https://core.trac.wordpress.org/ticket/50857
					// @note https://themes.trac.wordpress.org/browser/customizr/4.3.0/core/czr-base-fmk/czr-base-fmk.php?marks=201-217#L195
					// @note https://github.com/CMB2/CMB2/pull/1374/commits/7d7545012245d793efc55b51d65560e8c94f5788
					global $wp_version;
					if( version_compare( $wp_version, '5.4.2' , '>=' ) ) {
						wp_localize_script(
							'wp-color-picker',
							'wpColorPickerL10n',
							array(
								'clear'            => __( 'Clear', 'bne-navbar' ),
								'clearAriaLabel'   => __( 'Clear color', 'bne-navbar' ),
								'defaultString'    => __( 'Default', 'bne-navbar' ),
								'defaultAriaLabel' => __( 'Select default color', 'bne-navbar' ),
								'pick'             => __( 'Select Color', 'bne-navbar' ),
								'defaultLabel'     => __( 'Color value', 'bne-navbar' )
							)
						);
					}				
	
				}
			}
		}
		
	}



	/*
	 *	
	 *	Flyout Nav Walker
	 *	
	 *	Replaces the font icons used to indicate a dropdown menu with SVG
	 *
	 *	@since 		v1.4.2
	 *
	*/
	function flyout_nav_walker( $item_output, $item, $depth, $args ) {

		if( is_array( $item->classes ) ) {
			if( in_array( 'menu-item-has-children', $item->classes ) && strpos( $args->menu_class, 'flyout-menu-wrapper' ) !== false ) {
				// FA Chevron Right
				$indicator = '<svg class="bne-icon-svg bne-icon-submenu" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 512"><path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34z"></path></svg>';
				$item_output = str_replace( '</a>', $indicator.'</a>', $item_output );
			}
			
		}
	
		return $item_output;
	}
	




} // END Class
$BNE_Flyouts = new BNE_Flyouts();