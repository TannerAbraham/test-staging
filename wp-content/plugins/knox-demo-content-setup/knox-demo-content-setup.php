<?php
/*
 * Plugin Name: Knox Demo Content Setup
 * Plugin URI: http://www.thememount.com
 * Description: Knox Demo Content Setup Plugin By ThemeMount
 * Version: 7.7
 * Author: ThemeMount
 * Author URI: http://www.thememount.com
 * Text Domain: knox-demosetup
 * Domain Path: /languages
 */

 
 
/**
 *  Version and directory
 */
define( 'KNOX_TMDC_VERSION', '7.7' );
define( 'KNOX_TMDC_DIR', plugin_dir_path( __FILE__ ) );
define( 'KNOX_TMDC_URI', plugins_url( '', __FILE__ ) );



/**
 *  Demo Content setup
 */
require_once KNOX_TMDC_DIR . 'one-click-demo/demo-content.php';



/**
 *  Translation
 */
function knox_demosetup_load_plugin_textdomain() {
	$domain = 'knox-demo-content-setup';
	$locale = apply_filters( 'plugin_locale', get_locale(), $domain );
	if ( $loaded = load_textdomain( 'knox-demosetup', trailingslashit( WP_LANG_DIR ) . $domain . '/' . $domain . '-' . $locale . '.mo' ) ) {
		return $loaded;
	} else {
		load_plugin_textdomain( 'knox-demosetup', FALSE, basename( dirname( __FILE__ ) ) . '/languages/' );
	}
}
add_action( 'init', 'knox_demosetup_load_plugin_textdomain' );



/**
 * Load plugin textdomain.
 *
 * @since 1.0.0
 */
function knox_demosetup_load_textdomain() {
	load_plugin_textdomain( 'knox-demosetup', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' ); 
}
add_action( 'plugins_loaded', 'knox_demosetup_load_textdomain' );


