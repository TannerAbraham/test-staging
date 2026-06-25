<?php

/*
 *  WooCommerce Settings
 */
if( function_exists('is_woocommerce') ){  /* Check if WooCommerce plugin activated */
	
	
	// Remove breadcrumb from woocommerce_before_main_content
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20);
	remove_action( 'woocommerce_before_main_content', 'woocommerce_page_title', 20);
	
	
	// Remove Page Title
	function thememount_wc_title(){return '';}
	add_action( 'woocommerce_show_page_title', 'thememount_wc_title' );
	
	
	// Change number or products per row to 3
	add_filter('loop_shop_columns', 'thememount_wc_loop_columns');
	if (!function_exists('thememount_wc_loop_columns')){
		function thememount_wc_loop_columns() {
			$woocommerce_column = thememount_get_option('woocommerce-column');
			$woocommerce_column = !empty($woocommerce_column) ? $woocommerce_column : 3 ;
			return $woocommerce_column; // 3 products per row
		}
	}
	
	// Display xx products per page. Goes in functions.php
	
	add_filter( 'loop_shop_per_page', function($cols) {
		$woocommerce_product_per_page = thememount_get_option('woocommerce-product-per-page');
		$wc_productPerPage = !empty($woocommerce_product_per_page) ? trim(esc_attr($woocommerce_product_per_page)) : 9 ;
		return $wc_productPerPage;
	}, 20 ); 
	
	// Remove "product" class from product thumb LI
	if( !function_exists('thememount_wc_remove_product_class') ){
		function thememount_wc_remove_product_class($classes) {
			$classes = array_diff($classes, array("product"));
			return $classes;
		}
	}
	
	
	// Remove "first" and "last" class
	add_filter( 'post_class', 'thememount_wc_post_class', 21, 3 ); //woocommerce use priority 20, so if you want to do something after they finish be more lazy
	function thememount_wc_post_class( $classes ) {
		if ( 'product' == get_post_type() ) {
			$classes = array_diff( $classes, array( 'last','first' ) );
		}
		return $classes;
	}

	
	
	// WooCommerce: Ensure cart contents update when products are added to the cart via AJAX
	add_filter('add_to_cart_fragments', 'thememount_woocommerce_header_add_to_cart_fragment');
	if (!function_exists('thememount_woocommerce_header_add_to_cart_fragment')) {
	function thememount_woocommerce_header_add_to_cart_fragment( $fragments ) {
		global $woocommerce;
		ob_start();
		?><span class="number-cart"><?php echo esc_attr($woocommerce->cart->cart_contents_count); ?></span><?php
		$fragments['span.number-cart'] = ob_get_clean();
		return $fragments;
	}
	}

	
	
	
	
	/*
	 *  WooCommerce : Settings for related products on single page
	 */
	$show_related = thememount_get_option('wc-single-show-related');
	if( $show_related==true ){
		
		// Single product related products : Setting Column AND also setting how many products like to show
		add_filter( 'woocommerce_output_related_products_args', 'jk_related_products_args' );
		function jk_related_products_args( $args ) {
			$related_product_column = thememount_get_option('wc-single-related-column');
			$related_product_show   = thememount_get_option('wc-single-related-count');
			$wc_related_column = ( !empty($related_product_column) ) ? intval($related_product_column) : 3 ;
			$wc_related_show   = ( !empty($related_product_show) ) ? intval($related_product_show) : 3 ;
			$args['columns']        = $wc_related_column; // arranged in columns
			$args['posts_per_page'] = $wc_related_show; // arranged in columns
			return $args;
		}
		
		
	} else {
		
		// Remove related products from single view
		remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

	}

}




/**
 * Define image sizes
 */
if( !function_exists('thememount_woocommerce_image_dimensions') ){
function thememount_woocommerce_image_dimensions() {
	
	$tm_wc_sizeadded = get_option('tm_wc_sizeadded');
	
	if( $tm_wc_sizeadded!='yes' ){
		$catalog = array(
			'width' 	=> '520',	// px
			'height'	=> '520',	// px
			'crop'		=> 1 		// true
		);

		$single = array(
			'width' 	=> '800',	// px
			'height'	=> '800',	// px
			'crop'		=> 1 		// true
		);

		$thumbnail = array(
			'width' 	=> '120',	// px
			'height'	=> '120',	// px
			'crop'		=> 0 		// false
		);

		// Image sizes
		update_option( 'shop_catalog_image_size', $catalog ); 		// Product category thumbs
		update_option( 'shop_single_image_size', $single ); 		// Single product image
		update_option( 'shop_thumbnail_image_size', $thumbnail ); 	// Image gallery thumbs
		
		update_option('tm_wc_sizeadded','yes');
		
	}
}
}
add_action( 'init', 'thememount_woocommerce_image_dimensions', 1 );



