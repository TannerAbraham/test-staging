<?php


/**
 * Register widget areas.
 *
 * @since Knox 1.0
 *
 * @return void
 */
function knox_widgets_init() {
	register_sidebar( array(
		'name' => esc_html__( 'Left Sidebar for Blog', 'knox' ),
		'id' => 'sidebar-left-blog',
		'description' => esc_html__( 'This is left sidebar for blog section', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );

	register_sidebar( array(
		'name' => esc_html__( 'Right Sidebar for Blog', 'knox' ),
		'id' => 'sidebar-right-blog',
		'description' => esc_html__( 'This is right sidebar for blog section', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	register_sidebar( array(
		'name' => esc_html__( 'Left Sidebar for Pages', 'knox' ),
		'id' => 'sidebar-left-page',
		'description' => esc_html__( 'This is left sidebar for pages', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );

	register_sidebar( array(
		'name' => esc_html__( 'Right Sidebar for Pages', 'knox' ),
		'id' => 'sidebar-right-page',
		'description' => esc_html__( 'This is right sidebar for pages', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	// Portfolio - Left
	register_sidebar( array(
		'name' => esc_html__( 'Left Sidebar for Portfolio', 'knox' ),
		'id' => 'sidebar-left-portfolio',
		'description' => esc_html__( 'This is left sidebar for Portfolio', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	// Portfolio - Right
	register_sidebar( array(
		'name' => esc_html__( 'Right Sidebar for Portfolio', 'knox' ),
		'id' => 'sidebar-right-portfolio',
		'description' => esc_html__( 'This is right sidebar for Portfolio', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	// Portfolio Category - Left
	register_sidebar( array(
		'name' => esc_html__( 'Left Sidebar for Portfolio Category', 'knox' ),
		'id' => 'sidebar-left-portfoliocat',
		'description' => esc_html__( 'This is left sidebar for Portfolio Category pages.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	// Portfolio Category - Right
	register_sidebar( array(
		'name' => esc_html__( 'Right Sidebar for Portfolio Category', 'knox' ),
		'id' => 'sidebar-right-portfoliocat',
		'description' => esc_html__( 'This is right sidebar for Portfolio Category pages.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	// Team Member - Left
	register_sidebar( array(
		'name' => esc_html__( 'Left Sidebar for Team Member', 'knox' ),
		'id' => 'sidebar-left-team-member',
		'description' => esc_html__( 'This is left sidebar for Team Member', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	// Team Member - Right
	register_sidebar( array(
		'name' => esc_html__( 'Right Sidebar for Team Member', 'knox' ),
		'id' => 'sidebar-right-team-member',
		'description' => esc_html__( 'This is right sidebar for Team Member', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	// Team Member Group - Left
	register_sidebar( array(
		'name' => esc_html__( 'Left Sidebar for Team Member Group pages', 'knox' ),
		'id' => 'sidebar-left-team-member-group',
		'description' => esc_html__( 'This is left sidebar for Team Member Group.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	// Team Member Group - Right
	register_sidebar( array(
		'name' => esc_html__( 'Right Sidebar for Team Member Group pages', 'knox' ),
		'id' => 'sidebar-right-team-member-group',
		'description' => esc_html__( 'This is right sidebar for Team Member Group', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	register_sidebar( array(
		'name' => esc_html__( 'Left Sidebar for Search', 'knox' ),
		'id' => 'sidebar-left-search',
		'description' => esc_html__( 'This is left sidebar for search', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );

	register_sidebar( array(
		'name' => esc_html__( 'Right Sidebar for search', 'knox' ),
		'id' => 'sidebar-right-search',
		'description' => esc_html__( 'This is right sidebar for search', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	if( function_exists('is_woocommerce') ){
		// WooCommerce - Left
		register_sidebar( array(
			'name' => esc_html__( 'Left Sidebar for WooCommerce Shop', 'knox' ),
			'id' => 'sidebar-left-woocommerce',
			'description' => esc_html__( 'This is left sidebar for WooCommerce shop pages.', 'knox' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget' => '</aside>',
			'before_title' => '<h3 class="widget-title">',
			'after_title' => '</h3>',
		) );
		// WooCommerce - Right
		register_sidebar( array(
			'name' => esc_html__( 'Right Sidebar for WooCommerce Shop', 'knox' ),
			'id' => 'sidebar-right-woocommerce',
			'description' => esc_html__( 'This is right sidebar for WooCommerce shop pages.', 'knox' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget' => '</aside>',
			'before_title' => '<h3 class="widget-title">',
			'after_title' => '</h3>',
		) );
	}
	
	if( function_exists('is_bbpress') ){
		// BBPress - Left
		register_sidebar( array(
			'name'          => esc_html__( 'Left Sidebar for BBPress', 'knox' ),
			'id'            => 'sidebar-left-bbpress',
			'description'   => esc_html__( 'This is left sidebar for BBPress.', 'knox' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
		// BBPress - Right
		register_sidebar( array(
			'name'          => esc_html__( 'Right Sidebar for BBPress', 'knox' ),
			'id'            => 'sidebar-right-bbpress',
			'description'   => esc_html__( 'This is right sidebar for BBPress.', 'knox' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
	
	if( function_exists('tribe_is_upcoming') ){
		// The Events Calendar - Left
		register_sidebar( array(
			'name'          => esc_html__( 'Left Sidebar for Events', 'knox' ),
			'id'            => 'sidebar-left-events',
			'description'   => esc_html__( 'This is left sidebar for "The Events Calendar" plugin only.', 'knox' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
		// The Events Calendar - Right
		register_sidebar( array(
			'name'          => esc_html__( 'Right Sidebar for Events', 'knox' ),
			'id'            => 'sidebar-right-events',
			'description'   => esc_html__( 'This is right sidebar for "The Events Calendar" plugin only.', 'knox' ),
			'before_widget' => '<aside id="%1$s" class="widget %2$s">',
			'after_widget'  => '</aside>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		) );
	}
	
	register_sidebar( array(
		'name'          => esc_html__( 'Floatingbar Widget - Top', 'knox' ),
		'id'            => 'floating-widgets-top',
		'description'   => esc_html__( 'This widget will appear (as full width) before the widget columns. So you can set any full width content here.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Floatingbar Widget - 1st column', 'knox' ),
		'id'            => 'floating-widgets-1',
		'description'   => esc_html__( 'Set 1st column widgets for Floatingbar area.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Floatingbar Widget - 2nd column', 'knox' ),
		'id'            => 'floating-widgets-2',
		'description'   => esc_html__( 'Set 2nd column widgets for Floatingbar area.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Floatingbar Widget - 3rd column', 'knox' ),
		'id'            => 'floating-widgets-3',
		'description'   => esc_html__( 'Set 3rd column widgets for Floatingbar area.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Floatingbar Widget - 4th column', 'knox' ),
		'id'            => 'floating-widgets-4',
		'description'   => esc_html__( 'Set 4th column widgets for Floatingbar area.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar( array(
		'name'          => esc_html__( 'Floatingbar Widget - Bottom', 'knox' ),
		'id'            => 'floating-widgets-bottom',
		'description'   => esc_html__( 'This widget will appear (as full width) after the widget columns. So you can set any full width content here.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	
	
	
	
	
	
	// First Footer widgets
	register_sidebar( array(
		'name' => esc_html__( 'First Footer - 1st Widget Area', 'knox' ),
		'id' => 'first-footer-1-widget-area',
		'description' => esc_html__( 'This is first footer widget area for first row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => esc_html__( 'First Footer - 2nd Widget Area', 'knox' ),
		'id' => 'first-footer-2-widget-area',
		'description' => esc_html__( 'This is second footer widget area for first row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => esc_html__( 'First Footer - 3rd Widget Area', 'knox' ),
		'id' => 'first-footer-3-widget-area',
		'description' => esc_html__( 'This is third footer widget area for first row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => esc_html__( 'First Footer - 4th Widget Area', 'knox' ),
		'id' => 'first-footer-4-widget-area',
		'description' => esc_html__( 'This is fourth footer widget area for first row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	// Second Footer widgets
	register_sidebar( array(
		'name' => esc_html__( 'Second Footer - 1st Widget Area', 'knox' ),
		'id' => 'second-footer-1-widget-area',
		'description' => esc_html__( 'This is first footer widget area for second row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Second Footer - 2nd Widget Area', 'knox' ),
		'id' => 'second-footer-2-widget-area',
		'description' => esc_html__( 'This is second footer widget area for second row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Second Footer - 3rd Widget Area', 'knox' ),
		'id' => 'second-footer-3-widget-area',
		'description' => esc_html__( 'This is third footer widget area for second row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	register_sidebar( array(
		'name' => esc_html__( 'Second Footer - 4th Widget Area', 'knox' ),
		'id' => 'second-footer-4-widget-area',
		'description' => esc_html__( 'This is fourth footer widget area for second row of footer.', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	// InfoStack header widgets
	register_sidebar( array(
		'name' => esc_html__( 'InfoStack header widgets', 'knox' ),
		'id' => 'infostack-header-widget-area',
		'description' => esc_html__( 'This widget will appear in InfoStack header (after logo).', 'knox' ),
		'before_widget' => '<aside id="%1$s" class="widget header-widget %2$s">',
		'after_widget' => '</aside>',
		'before_title' => '<h3 class="widget-title">',
		'after_title' => '</h3>',
	) );
	
	
	
	// Dynamic Sidebars (Unlimited Sidebars)
	global $knox_theme_options;
	$knox_theme_options = get_option('knox_theme_options');
	if( isset($knox_theme_options['custom_sidebars']) && is_array($knox_theme_options['custom_sidebars']) && count($knox_theme_options['custom_sidebars'])>0 ){
		foreach( $knox_theme_options['custom_sidebars'] as $custom_sidebar ){
			
			if( isset($custom_sidebar['custom_sidebar']) && trim($custom_sidebar['custom_sidebar'])!='' ){
				$custom_sidebar = $custom_sidebar['custom_sidebar'];
				if( trim($custom_sidebar)!='' ){
					$custom_sidebar_key = sanitize_title($custom_sidebar);
					register_sidebar( array(
						'name'          => $custom_sidebar,
						'id'            => $custom_sidebar_key,
						'description'   => esc_html__( 'This is custom widget developed from "Knox Options".', 'knox' ),
						'before_widget' => '<aside id="%1$s" class="widget %2$s">',
						'after_widget'  => '</aside>',
						'before_title'  => '<h3 class="widget-title">',
						'after_title'   => '</h3>',
					) );
				}
			}
			
		}
	}
	
}
add_action( 'widgets_init', 'knox_widgets_init' );
