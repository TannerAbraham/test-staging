<?php


/*
 * Shortcode list and their calls - Depends on Visual Composer
 */
$shortcodeList = array(
	'tm-blogbox',
	'tm-btn',
	'tm-cta',
	'tm-clientsbox',
	'tm-contactbox',
	'tm-custom-heading',
	'tm-heading',
	'tm-facts-in-digits',
	'tm-heading',
	'tm-icon',
	'tm-icontext',
	'tm-wpml-language-switcher',
	'tm-icon-separator',
	'tm-portfoliobox',
	'tm-eventsbox',
	'tm-servicebox',
	'tm-list',
	'tm-teambox',
	'tm-testimonialbox',
	'tm-twitterbox',
	'tm-socialbox',
	'tm-progress-bar',
	
	'tm-current-year',
	'tm-social-links',
	'tm-site-tagline',
	'tm-site-title',
	'tm-site-url',
	'tm-footermenu',
	'tm-logo',
	'tm-dropcap',
	'tm-skincolor',
	'tm-pricelistbox',
	'tm-servicebox',
);
//if( function_exists('vc_map') && class_exists('WPBMap') ){
	foreach( $shortcodeList as $shortcode ){
		if( file_exists(get_template_directory() . '/inc/shortcodes/'.$shortcode.'.php') ){
			include_once( get_template_directory() . '/inc/shortcodes/'.$shortcode.'.php');
		} else {
			require_once TMTE_DIR . 'shortcodes/'.$shortcode.'.php';
		}
	}
//}

/*
 * Shortcode list and their calls - Not depended on Visual Composer
 */
/*
$shortcodeList = array(
	'tm-current-year',
	'tm-social-links',
	'tm-site-tagline',
	'tm-site-title',
	'tm-site-url',
	'tm-footermenu',
	'tm-logo',
	'tm-dropcap',
	'tm-skincolor',
);
foreach( $shortcodeList as $shortcode ){
	include_once( get_template_directory() . '/inc/shortcodes/'.$shortcode.'.php');
}
*/
