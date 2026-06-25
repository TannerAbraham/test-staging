<?php



/*************** Demo Content Settings *******************/
function thememount_action_rss2_head(){
	// Get theme configuration
	$sidebars = get_option('sidebars_widgets');
	// Get Widgests configuration
	$sidebars_config = array();
	foreach ($sidebars as $sidebar => $widget) {
		if ($widget && is_array($widget)) {
			foreach ($widget as $name) {
				$name = preg_replace('/-\d+$/','',$name);
				$sidebars_config[$name] = get_option('widget_'.$name);
			}
		}
	}
	
	// Get Menus
	$locations = get_nav_menu_locations();
	$menus     = wp_get_nav_menus();
	$menuList  = array();
	foreach( $locations as $location => $menuid ){
		if( $menuid!=0 && $menuid!='' && $menuid!=false ){
			if( is_array($menus) && count($menus)>0 ){
				foreach( $menus as $menu ){
					if( $menu->term_id == $menuid ){
						$menuList[$location] = $menu->name;
					}
				}
			}
		}
	}
	
	$config = array(
			'page_for_posts'   => get_the_title( get_option('page_for_posts') ),
			'show_on_front'    => get_option('show_on_front'),
			'page_on_front'    => get_the_title( get_option('page_on_front') ),
			'posts_per_page'   => get_option('posts_per_page'),
			'sidebars_widgets' => $sidebars,
			'sidebars_config'  => $sidebars_config,
			'menu_list'        => $menuList,
		);            
	if ( defined('THEMEMOUNT_THEME_DEVELOPMENT') ) {
		echo sprintf('<wp:theme_custom>%s</wp:theme_custom>', base64_encode(serialize($config)));
	}
}

if ( defined('THEMEMOUNT_THEME_DEVELOPMENT') ) {
	add_action('rss2_head', 'thememount_action_rss2_head');
}

/**********************************************************/




/********************* Ajax Callback Init **************************/
add_action( 'admin_footer', 'thememount_one_click_js_code' );
function thememount_one_click_js_code() {
	$images   = array();
	$images[] = get_template_directory_uri() . '/cs-framework-override/fields/thememount_one_click_demo_content/import-alert.jpg';
	$images[] = get_template_directory_uri() . '/cs-framework-override/fields/thememount_one_click_demo_content/import-loader.gif';
	$images[] = get_template_directory_uri() . '/cs-framework-override/fields/thememount_one_click_demo_content/import-success.jpg';
	
	?>
	<script type="text/javascript" >
	jQuery(document).ready(function($) {
		
		/*********** Preload images **************/
		function preload(arrayOfImages) {
			$(arrayOfImages).each(function(){
				$('<img/>')[0].src = this;
				// Alternatively you could use:
				// (new Image()).src = this;
			});
		}
		preload([
			<?php
			$total = count($images);
			$x     = 1;
			foreach( $images as $image ){
				echo '"'. $image . '"' ;
				if( $total != $x ){
					echo ',';
				}
				$x++;
			}
			?>
		]);
		/*****************************************/
		
	});
	</script>
	<?php
}




if( !class_exists( 'thememount_knox_one_click_demo_setup' ) ) {
	

	class thememount_knox_one_click_demo_setup{
		
		
		function __construct(){
			add_action( 'wp_ajax_knox_install_demo_data', array( &$this , 'ajax_install_demo_data' ) );
		}
		
		
		/**
		 * Decide if the given meta key maps to information we will want to import
		 *
		 * @param string $key The meta key to check
		 * @return string|bool The key if we do want to import, false if not
		 */
		function is_valid_meta_key( $key ) {
			// skip attachment metadata since we'll regenerate it from scratch
			// skip _edit_lock as not relevant for import
			if ( in_array( $key, array( '_wp_attached_file', '_wp_attachment_metadata', '_edit_lock' ) ) )
				return false;
			return $key;
		}
		
		
		
		
		/**
		 * Added to http_request_timeout filter to force timeout at 60 seconds during import
		 * @return int 60
		 */
		function bump_request_timeout() {
			return 600;
		}
		
		
		
		/**
		 * Map old author logins to local user IDs based on decisions made
		 * in import options form. Can map to an existing user, create a new user
		 * or falls back to the current user in case of error with either of the previous
		 */
		function get_author_mapping() {
			
			if ( ! isset( $_POST['imported_authors'] ) )
				return;

			$create_users = $this->allow_create_users();

			foreach ( (array) $_POST['imported_authors'] as $i => $old_login ) {
				// Multisite adds strtolower to sanitize_user. Need to sanitize here to stop breakage in process_posts.
				$santized_old_login = sanitize_user( $old_login, true );
				$old_id = isset( $this->authors[$old_login]['author_id'] ) ? intval($this->authors[$old_login]['author_id']) : false;

				if ( ! empty( $_POST['user_map'][$i] ) ) {
					$user = get_userdata( intval($_POST['user_map'][$i]) );
					if ( isset( $user->ID ) ) {
						if ( $old_id )
							$this->processed_authors[$old_id] = $user->ID;
						$this->author_mapping[$santized_old_login] = $user->ID;
					}
				} else if ( $create_users ) {
					if ( ! empty($_POST['user_new'][$i]) ) {
						$user_id = wp_create_user( $_POST['user_new'][$i], wp_generate_password() );
					} else if ( $this->version != '1.0' ) {
						$user_data = array(
							'user_login' => $old_login,
							'user_pass' => wp_generate_password(),
							'user_email' => isset( $this->authors[$old_login]['author_email'] ) ? $this->authors[$old_login]['author_email'] : '',
							'display_name' => $this->authors[$old_login]['author_display_name'],
							'first_name' => isset( $this->authors[$old_login]['author_first_name'] ) ? $this->authors[$old_login]['author_first_name'] : '',
							'last_name' => isset( $this->authors[$old_login]['author_last_name'] ) ? $this->authors[$old_login]['author_last_name'] : '',
						);
						$user_id = wp_insert_user( $user_data );
					}

					if ( ! is_wp_error( $user_id ) ) {
						if ( $old_id )
							$this->processed_authors[$old_id] = $user_id;
						$this->author_mapping[$santized_old_login] = $user_id;
					} else {
						printf( __( 'Failed to create new user for %s. Their posts will be attributed to the current user.', 'knox-demosetup' ), esc_html($this->authors[$old_login]['author_display_name']) );
						if ( defined('IMPORT_DEBUG') && IMPORT_DEBUG )
							echo ' ' . $user_id->get_error_message();
						echo '<br />';
					}
				}

				// failsafe: if the user_id was invalid, default to the current user
				if ( ! isset( $this->author_mapping[$santized_old_login] ) ) {
					if ( $old_id )
						$this->processed_authors[$old_id] = (int) get_current_user_id();
					$this->author_mapping[$santized_old_login] = (int) get_current_user_id();
				}
			}
		}
		
		
		
		
		
		
		
		
		
		
		
		
		
		
		/**
		 * Install demo data
		 **/
		function ajax_install_demo_data() {
		
			// Maximum execution time
			@ini_set('max_execution_time', 60000);
			@set_time_limit(60000);

			define('WP_LOAD_IMPORTERS', true);
			include_once( KNOX_TMDC_DIR .'one-click-demo/wordpress-importer/wordpress-importer.php' );
			$included_files = get_included_files();


			$WP_Import = new thememount_WP_Import;
			
			$WP_Import->fetch_attachments = true;
			
			// Getting layout type
			$layout_type = 'corporate';
			if( isset($_POST['layout_type']) && !empty($_POST['layout_type']) ){
				$layout_type = strtolower($_POST['layout_type']);
				$layout_type = str_replace(' ','-',$layout_type);
				$layout_type = str_replace(' ','-',$layout_type);
				$layout_type = str_replace(' ','-',$layout_type);
				$layout_type = str_replace(' ','-',$layout_type);
			}
			
			// getting layout type for correct XML file
			$filename = 'demo-'.$layout_type.'.xml';
			
			
			$WP_Import->import_start( KNOX_TMDC_DIR .'one-click-demo/'.$filename );
			
			
			$_POST     = stripslashes_deep( $_POST );
			$subaction = $_POST['subaction'];
			$data      = isset( $_POST['data'] ) ? unserialize( base64_decode( $_POST['data'] ) ) : array();
			$answer    = array();
			echo '';  //Patch for ob_start()   If you remove this the ob_start() will not work.
			
			
			switch( $subaction ) {
				
				case( 'start' ):
				
					$answer['answer']         = 'ok';
					$answer['next_subaction'] = 'install_demo_cat';
					$answer['message']        = __('Inserting Categories...', 'knox-demosetup');
					$answer['data']           = '';
				
					die( json_encode( $answer ) );
				
				break;
				
				
				case( 'install_demo_cat' ):
					wp_suspend_cache_invalidation( true );
					$WP_Import->process_categories();
					wp_suspend_cache_invalidation( false );
					
					// Output message
					$answer['answer']         = 'ok';
					$answer['next_subaction'] = 'install_demo_tags';
					$answer['message']        = __('All Categories were inserted successfully. Inserting Tags...', 'knox-demosetup');
					$answer['data']           = base64_encode( serialize( $data ) );
					
					die( json_encode( $answer ) );
				break;
				
				case( 'install_demo_tags' ):
					wp_suspend_cache_invalidation( true );
					$WP_Import->process_tags();
					wp_suspend_cache_invalidation( false );
					
					// Output message
					$answer['answer']         = 'ok';
					$answer['next_subaction'] = 'install_demo_terms';
					$answer['message']        = __('All Tags were inserted successfully. Inserting Terms...', 'knox-demosetup');
					$answer['data']           = base64_encode( serialize( $data ) );
					
					die( json_encode( $answer ) );
				break;
				
				case( 'install_demo_terms' ):
					
					wp_suspend_cache_invalidation( true );
					ob_start();
					$WP_Import->process_terms();
					ob_end_clean();
					wp_suspend_cache_invalidation( false );
					
					// Output message
					$answer['answer']         = 'ok';
					$answer['next_subaction'] = 'install_demo_posts';
					$answer['message']        = __('All Terms were inserted successfully. Inserting Posts...', 'knox-demosetup');
					$answer['data']           = base64_encode( serialize( $data ) );
					
					die( json_encode( $answer ) );
				break;
				
				
				case( 'install_demo_posts' ):
					//wp_suspend_cache_invalidation( true );
					echo '';  //Patch for ob_start()   If you remove this the ob_start() will not work.
					ob_start();
					echo '';  //Patch for ob_start()   If you remove this the ob_start() will not work.
					$WP_Import->process_posts();
					ob_end_clean();
					//wp_suspend_cache_invalidation( false );
					
					// Output message
					$answer['answer']         = 'ok';
					$answer['next_subaction'] = 'install_demo_images';
					$answer['message']        = __('All Posts were inserted successfully. Importing images...', 'knox-demosetup');
					$answer['data']           = base64_encode( serialize( $data ) );
					$answer['missing_menu_items']   = base64_encode( serialize( $WP_Import->missing_menu_items ) );
					$answer['processed_terms']      = base64_encode( serialize( $WP_Import->processed_terms ) );
					$answer['processed_posts']      = base64_encode( serialize( $WP_Import->processed_posts ) );
					$answer['processed_menu_items'] = base64_encode( serialize( $WP_Import->processed_menu_items ) );
					$answer['menu_item_orphans']    = base64_encode( serialize( $WP_Import->menu_item_orphans ) );
					$answer['url_remap']            = base64_encode( serialize( $WP_Import->url_remap ) );
					$answer['featured_images']      = base64_encode( serialize( $WP_Import->featured_images ) );
					
					die( json_encode( $answer ) );
				break;
				
				
				
				case( 'install_demo_images' ):
					$WP_Import->missing_menu_items   = unserialize( base64_decode( $_POST['missing_menu_items'] ) );
					$WP_Import->processed_terms      = unserialize( base64_decode( $_POST['processed_terms'] ) );
					$WP_Import->processed_posts      = unserialize( base64_decode( $_POST['processed_posts'] ) );
					$WP_Import->processed_menu_items = unserialize( base64_decode( $_POST['processed_menu_items'] ) );
					$WP_Import->menu_item_orphans    = unserialize( base64_decode( $_POST['menu_item_orphans'] ) );
					$WP_Import->url_remap            = unserialize( base64_decode( $_POST['url_remap'] ) );
					$WP_Import->featured_images      = unserialize( base64_decode( $_POST['featured_images'] ) );
					
					//var_dump($WP_Import->missing_menu_items);
					//var_dump($WP_Import->processed_terms);
					//var_dump($WP_Import->processed_posts);
					//var_dump($WP_Import->processed_menu_items);
					//var_dump($WP_Import->menu_item_orphans);
					
					ob_start();
					$WP_Import->backfill_parents();
					$WP_Import->backfill_attachment_urls();
					$WP_Import->remap_featured_images();
					$WP_Import->import_end();
					ob_end_clean();
					
					// Output message
					$answer['answer']         = 'ok';
					$answer['next_subaction'] = 'install_demo_slider';
					$answer['message']        = __('All Images were inserted successfully. Inserting demo sliders...', 'knox-demosetup');
					$answer['data']           = base64_encode( serialize( $data ) );
					
					die( json_encode( $answer ) );
				break;
				
				
				
				
				case( 'install_demo_slider' ):
					
					$json_message		= __('RevSlider plugin not found. Setting the widgets and options...', 'knox-demosetup');
					
					if ( class_exists( 'RevSlider' ) ){
						$json_message	= __('All demo sliders inserted successfully. Setting the widgets and options...', 'knox-demosetup');
						
						// List of slider backup ZIP that we will import
						$slider_array	= array(
							KNOX_TMDC_DIR . 'sliders/home-classic-slider.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-agency.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-barber.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-golf.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-gym.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-hotel.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-interior.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-restaurant.zip',
							KNOX_TMDC_DIR . 'sliders/knox-slider-megastore.zip',
						);
						
						$slider			= new RevSlider();
						foreach($slider_array as $filepath){
							if( file_exists($filepath) ){
								$result = $slider->importSliderFromPost(true,true,$filepath);  
							}
						}

					}
					
					// Output message
					$answer['answer']         = 'ok';
					$answer['next_subaction'] = 'install_demo_settings';
					$answer['message']        = $json_message;
					$answer['data']           = base64_encode( serialize( $data ) );
					
					die( json_encode( $answer ) );
					
				break;
				
				
				
				
				
				case( 'install_demo_settings' ):
					
					
					/**** Breacrumb NavXT related changes ****/
					$breadcrumb_navxt_settings						= array();
					$breadcrumb_navxt_settings['hseparator']		= '<span class="tm-bread-sep"> &nbsp; &rarr; &nbsp;</span>';  // General > Breadcrumb Separator
					$breadcrumb_navxt_settings['Hhome_template']	= '<span typeof="v:Breadcrumb"><a rel="v:url" property="v:title" title="Go to %title%." href="%link%" class="%type%"><i class="fa fa-home"></i><span class="hide">%htitle%</span></a></span> ';  // General > Home Template
					$breadcrumb_navxt_settings['Hhome_template_no_anchor']	= '<span property="itemListElement" typeof="ListItem"><span property="name">%htitle%</span><meta property="position" content="%position%"></span>';  // General > Home Template
					
					// Getting existing settings
					$bcn_options    = get_option('bcn_options');
					if( !empty($bcn_options) && is_array($bcn_options) ){
						// options already exists... so merging changes with existing options
						$breadcrumb_navxt_settings = array_merge($bcn_options, $breadcrumb_navxt_settings);
					}
					update_option( 'bcn_options', $breadcrumb_navxt_settings );
					
					/**** Finish Breadcrumb NavXT changes ****/
					
					
					
					/**** START CodeStart theme options import ****/
					
					$theme_options = array();
					
					$theme_options['corporate']	= 'eNrVXFz9cts4kv9_q_YduNra2k2daIsf-hzHu1lcJ7tzdzvJVOK5qamrKRZEQRLHFMFcIkE7vpk80L3GPdl144sgJdJyYlwncZzENtlcMBq_bjS6Gw2RhR-Ei1_LxXwxKK-SLGYpKwbflIvpYvDH0WgaxDH-NlkMUnLLKo6_hIvBTbKi-KM3WwzWVZpG-CCiKd3RjJeDb8jCX_yaLEay6ZaSFYVek4VcJx-sGeP44AP0XDADbVK2JGm0JPHVpmBVtsIOpsjVeDFIdmQjxhotBoox8ShZWQ-hz4LmlHDrGbCWszLhCcuspx58XCeck3iLrFovYFZl8j_2SDB4A471DL8k1zBgkmW0-PqZFn8E0yDilKEkkt3G7nxWPwcWo7gqOdvZBD6IiMJkQUZrhuMT5OhXKUqyS9JbJIPu3-Q0c96RrBTNgsVcMNGpcrcm8qHJJdmyHRk6_4Q-r-F7CQ3cEoZfK6avSZEQOc8pYrSpUlwiJuTBfDl9z11eQJs1K2w256hXGXc1IMC1F4pWHkwwyai7pclmy9U7P9Q9ppSDNrplTuIkE8hcMOejk_EhOKcz_NKokDR1kVmp9KJbKbdQ8qKkvGFsk1KpOCPBy5Vr97qia1Kl3AjDvHetuYdiQY4E0aRBtGXXtJb3dDn15NoE3rdehIsPpmUkN98THOLzusoSzu6QHfD2AiSTDp1vaXpNeRLfIT3oZaZYvqfkglm35MIeyUED75DcRmQUj2i_aBAv_6niNenBK-jVdO-wph-LWPBFEfs0--D7PfZh8nhaFj5hzLyelemPHg-z8VPGrGd1KjwfBbPJU8asZ-_2Hmlt-tJXfYLmvwescPSI5r-slncjdpxn-Ln1a_7RvmEHZBOCX3dqWAxvwGF8cniFD41X7Ut34-WJWHND--BCPXzHqlwipgIx5_uCPeyinPQtSoCqynNaxKSkH6NqQa8pGx0Czh_h153ALSvOWWaAm3xeSzY9wpL1W_DuyUH3KtcQ8YTj04PTe1S9-MTVNO2dIbZYklwiKrfsZvDNUuRNkG986NoJAphiobVJE0TLTWT0Bea1XCLF1aagBhNJ05-3mALrW87zxelpymKSblnJT68y9v70JneVBTvlW5BBKR-LluXpOmWEgxyRz-Xm5Jd8s5_-CDAk8R4-A1wilokKhe0l44NCFcDRX7xgNAwmQ9-fDkdcJ9PwmdnFBFwiKL4aN3h6s024lJffIBH5kaixXCJXq1ww_ghGp4p2S7JVSosoiXFcImQhsmxTNAHLghS3qiVCmKylaObmpViz5IaWbEd1wL8mzpq4pCjYjbtiN1mdCJBN0LTAUKXOXCJcXMfwyBH_u8tquUxNUkC3aI2tfkV-HZ64gHMlXDDygwMziuKUlfST5xU251XlDzorf7Q3K8W2LXc5HS3NUK6XhtglxQGxz7zVNBQxpK97U7sVkFW7LKqTpkAeROLLdG0vlYKSq5wlmU6wer40n_68i9Ct83QWPc6Ks_wOK4DDW1StmaHAxHoZDf0gHAZjWC3z2TOt3aphz3IJW0St_s16HA0d-OuPx_D9xB8_08JXjVO65qIHKUvg-axKnTglZfkcaYQdXCIxH5yfpcn5WaJfSY3Ktyyj8Oo0Ob8gaepUpZOxmz84ZyUvWLY5H3l-4IRh6MDCPTtVD89OsacDvdHsmqYspy6TXZ4RZ1vQ9fPBjiQpZ4skW7O_0fdkl6f0JAaxnLefnJ0S1f1plZ63wBQ23MwVX_w337kli2FHcjHVV_7cbNGjMeEBmg5lwe5w_7xr05jbdP0bx2T6cRuH7r9v1_DHk71dA1jLmFv_3to-cE-MYUhaOPLbp24maISE8gZDLxj6Ym3oncSGqWd5eBbZ1xxuHuHZhl5P3DntdfH8Q57tajWfy3200zUS-q3h-5LhXCf0EnxcXLTeGw_4909t3Bc1tAuruKh2y68zCD0mpAo_Ogt5MKSi8EdC3xt1GAivE3qjqHGbMltvva41Q7WaoDtiQQ8-xZJxYZUJ8KWOS4H8lpb7MtviAWvdWk01Y3pksrqOOBLGhJNcItZm-4JwumHFrfOiiLfJNS0Xzl4LTja6RYinc5sWMTqAhhiMKxc7Y7JO6EpvON_D09KpnzuwPdBCjTWzmpOKb1mhhwPkX4gHbfYCfWgcNSQ7NT6OemtvWm2P3VwiOeix6zWDR5Jg6FF100g3-lpOdTu3oYnxocTXyciTm1AQ4PhlDj4z4Bl1g4AQiR6E_1X_5z3TC1u1tXpruso24OIMecP4ba7ZNmDpV8q5gcn9XCfs-2pd45seIzQW5mX39cTtfk8m358-SipnKlESh_YE7MOvYjDjFM3mE8Ur34JhcKtcIhV9fGRcMI9DneSSaVXc8XBdqrBLCH1H3jcXdzjWUi5Bile3kS4bkekPtJ4NmxBJsoZpQKVutO62EPNDlF2Rih_MhvgPwiHw94JnRtBSMIaVtnxqRWoIpzYLNr7i6Qc5iRZEzbnWSCnWSwoWdWsSRQiCeBIlWV6ZzemdeOZsaUFPTk4cbUYkKaq-TqZJm_5tAmuK3TgXJHN-pLi8cudcJ1b9VS9cMDl2yW9Tvcyl_Y_9JkUd1mAIh3HNkmMsDkM9H1xcvHl9-eLicuDgGns-KHcDB8Od5wPAZIHK9qfgxZ_8f8Bf1KgToV07sMv8JsegCp6rINCtSkE3-u233wY_a-FZHERkCYZUZjVg4XyecBIsQKb72VJgxcWBSppjT_jy0SPOYznAoLQdczqcsZRcJ_lz9DMOYroEFm80pkqrrYWKb6KudCXqmKJTSZP-DJzVXCcBP6hpPCYmoJVhXiQWEPTLtzp4rEnWCaitZG5Hik2S6XMKf3RoArYJaZfJ-dN92nY6pb1VB2qLnbYt0J2jBWFnk7blGumcpz8f-t54OJlgztMYLm3zeBYp6wOS_WPbu4K3evECs3__4Vwn5_WbH9VvCHBJmXZktt6W7SjL6tS7ZK0rTYFy2NENQSoXPZxClBQqW-_tNa8TGCCoueoDBA-rIUPSLxRATz4yAhw_7OG2t_I9v_9IwTcbqw1ZRy_oE2uyCGxcIjp_aBIaeVJUTQFD0EV81HY6m5vE36pgOea2v5RAv0zFQne1ob_Er36xKtiOltRh4kPJbd8PaaADSdPsoUKjuxJ3I5O4gw3rU8MlURkZrlwn66lZC1rXpAmFDZEUhBvETKbcq82U2ab0kePTqA3pLT56JFvjHVSYyPv6aqSN093Bsv_0WA6eHsvh8SyjDzGVqbp72RNfuZ6OTrp9mkW5a0bjp1wnhMnTY3n69FiePT2W518xy37HTjP6inkOTVGbcCWiJSvsTArmZPBncxIkY_J2PRCGeOLulbxN1QgccbcX7gF4NYpFc1WrJlwnaXr4DHf8kcU_oue-E9zZzHukE1xcrL9I3tPVsTVBOj4ORkMPwmNvjpH5_JnxqWWOQGG1V82BrpOv_cMG6V1SmO_Td4nhoVxc6U6t7cDsgOrWJVR2OiHwn9UVQvakehI5mPTAip5VXCe2QB5GYRSafG6D_A58Ua57DT4Z4MewBqbKxve94Vj8HZ1MnhkL0ZxFN6IBQCQNSLSk_IbSTLVRJgZzZV1giaboDd0D3b0Gj62-n2ZcMHqV2a4HnI1r7Jtz7K90auEhJKGPwTA2Z5UqUkOrcoi4u0rErJD8VhYI6aPmGYB6oZ86__e_jj_ypo7JECvbfTBjPjjH0zdMDZ84L9LUEV2UTkEh7rymqxNTndYeuy4zHcssvqTAjfdnU7XHNkl2Z4VQ-NHHSEnWubmIsCD0HiPNcM-tBS9q-higqNOuJTAudShNdokO5kH39K4sCPBkf8cKahKuwPjbVy9eOt-9eftK_S4IdeXB1Jy3aDcBXy_Ze2VR1Tj8hunwR7_XPcxFoZhrBIMKisf7kfQ3wNmAhR-hXiQxLVWtp6xSQF-CxHTJ2JW-1o21ZDcJ5_Kity9B2eRpVeLvgToITrIrusJklHI3kVwnNY1oRzkBjEqu7o-LPmlGYP2szNEa8ChrCJSkX5hfROUm11dWXqofESa206Kc4brZqUvqH2ShW1KaEcSgaG4I16qgCigSWmpAyUYNcUk22MsHuavtzQSZwewM0QmS75xfhs5Pxm606aFjhMe4d4dogLEGzaFxJTw2mTethX8XyH4_yN3g7KMp5HVYKgdw7BeV8jIas-gDeNSibYPbft8Gtj3WPqhY8Zuzgq9ZmrAoL9gvNObRCoiTtLTdg7lNh2vPOPpW8RCa3JoK3XywCClMcGWzVFOol_WJLZrft6_-9eLy1Uvn-7dv_uPVxeW7_Y51s04TEB6irg0KljjBHkO7e5YRisgeBnq3yNcaF1HPjboxlpZEn5d7e0TWzGDi30t4nUtzQD3ab9FTaS9NT11JfkxJelklXFxXoHWWpE-aJekZ471l9qJEzMVtDzcgN1eWUC4SotRYH3V9QMN6DEKzus7rcbEZaWyWlBa9uIybuKjF_lCw-McpDrS_SPHDGZyX9bL8HOiQoryP1lSlQvOB4AmOg8ev19W_hGF7RHBmGht21YvMtIlMnLJq9ZDQhPeG5lL58veE5ug7MMdcInPfyy-Bt3f5BS_wuPI-gPLmu6FSXk1rT7I9Q7MxzRpktu9oXDDF6iPZRjLWQf9wviZuugm69bSU0wxGjVGTbJMCfyyXRQ72XvNfsDc6SvqlLhXrbJqqlWPKXCeEmoA62o46hgkpudWqJd8f3lXr9npcJ8VcXFN9s4OSXQQRQkEammgjphV83kltzRdGe_U-p3jMGFN9MtnVrEfdPU-eBdr28EFM5b1vsn38FnsMYKjIyWeFylxc_cMFsCPFlcu-LGD-vVwwg7Y_1lwnzp9ZuZj6UKUvhlVwX6y-_cxYNS9glu71l8RL5QTErHd0t6RFM15qfVSWL0ltW6suNop4xpXJNpVRqitcJ2SLDutr9blnf9E5oVwwUxGOwmiZbB5QDHMtBlEmXFy67M4rvjq6vB_we1Owsk3wyHn19u2bt9rbMYQ7ukqqXV0KCJvk5TYpnRxQdnbk1tmSa-pATJA5O9jqVg4rnBVNKcSDXCfO36lTVgV1OHPiLY2vnFtWFU6Z0xSmsznR3JrBWrXMoS5Qzhjs5Ub0XDDv2TY4f834Fnpx1phtPDuFXCdn-fk7VhS3Q2dZcVwnU-93hMPgKzW2rIPG5GV54nyfUgjyHF7cOmRDkswBx2LroGScVbJeU8x9O1f09oYVq_Lk7DQ_14pSJiuqr8Ts3cW336vguvF-Xr-39L2dFRgfpIowu5q3rx9NbY6Ut9K4JoT5vT0KzHyYyNHuLqyJtUjsK0cW_zeMibxNEe9P05rAcpmDBMs9Emsgeq0_Sa9BMdVHoGLFlSZ9JRyeiU5aCZaUNyn9yCgjlo-tXciDlE03Tlnuu7q13dDjeh0d0Stu-GkSXx3d6fw4BOrca2-38pT6g7T2lmjd2mLq3I7fosgLtqpi7oI_6WqlB9q5tsw3sSu9Zxdtq9tOcIU2hXp5aNTgMF2ljLxOPOEtQlQXXlwwT2AE630WIxBhwMqEUwe-_4C31ZwLi1hvd80etnyXynUJvJ6tkmtdWV9lLlbAilnrM4zB-e9_16I59FpU3WMx9c9np_hrs1FJc5EyOzcvt15dzi9uvg7Of3j98tVb5-LN63eXb3-4uPz3N6_BFHqCODQdmZuyAzCQOyrtotqDHI5o3IAlB1lSMIrvOPzMq4yu_lwwXYXQFXSmORDfdUDSBOiuTxXxP-7opzFI5xHQI1WZfsLxDyp9E6C4LMH1WNlHkxhz5usIzwxrFZ3jnUrbiPstXCIRh-pK5Ta1Z1GXabVRNPkBGvR0uJ1VNR05zaMPlTAx9A0GcKnsNTSOkGqmOfHshIFr7z_CbcF9rgkGsnoJj53vxPZXNoLhDkhwXFyrje3-NXHxlMfp1juw-AwKJBT7rMWH7vOf-LzUO3SbtMnHyG7TmKRsYvgYKT7M5o6Kkew2opbXxdMIc6gyFgVE5mqLKgwWn7RsXTsemzvhcSGV27pcXIxCMJ1binG_EWaz7hFQmcwIDYQPjzE5PIZ63DELvGmHl1KN62198nQjO1lcJ460l_xBagTJSHrLk3h_XY51aHJw1Ybm7S89TXHHEHd1WhekrLdLtrotOSl46zOZWyQ0a_Th6dP2HhbnexOItJXDqpG_JTsUvFMV6V_-jGa5BLuMkUl5XCJruUmelFgzcArN_yqL15_L6vZ_w-p2mMhoCP-SYVwwPwT4Qwg_hPgDSA3_JcMp_DDFH0CF8F8ynMMP8C_587Nvfv87JXHJScsoMoh0cceMSlETsRRCxTUoUpHyM07046Aul-grrbM-0VrehdGfRK46r0WuXFzSsiVycDzk5ShXBn-qXdCy8_oFXqNJMqFu8oG49IZX-Vd0B763-ihAlteNPvw_eMY8sw';
					$theme_options['barber']	= 'eNrVHGtv47jxe4H-Bzf3pQGiWC8_N7ftdu9wB_SKFrcLHIqiEGiZtnWRREGi400X-UH9G_1lneFLlCwp3jxuk3gXScQhOe8ZDkchSz8Il5-r5WJ5Vl1cJ3nMUlaevamWs-XZN-sJCSYB_jZdnqXklu05_hIuzw7JmuKP3nx5ttmnaYQPXCKa0ozmvDp7Q5be8nOydOXUDWOcwqp3MAHW3aZsRdJoReLrbcn2-RrhZ4jEZHmWZGQrlnaXZwoP8ShZWw9hzZIWlHDrGWBSsCrhCcutpx58XCeck3iHmFkDQESV_MfeCTZvUL-Z40diDRsmeU7Ll4-0-BJIg0RTRta0TLKtvfi8fg4oRvG-4iyzAXwQEQViQUYbhvsTxOizFCXJkvRW4fIT4UzMCJZnyJh94dTjPkB_JDuWkYvRD7DcDXyvSF45Fey8UfjekDIhksQZsme7T4mgxYPlOf3EHV7CnA0rbQwXqFI5dzQvXDBhLxSzPKAtyamzo8l2x9WYH-oVU8pBEZ2qIHGSC6bABK-Lj_NcMD-aHSRNHURVKrdYVAoslJgo8W4Z26ZUaowrMLl27FXXdEP2KTdSMOOORTks-Y3rugJo2lww2rEbWgt6tpp50gYB950X7ShZA1FGZIsjiSF3fmYrxtnoQ0pW_ZID3N6BXFzSi9GPNL2hPImfVXaB2y-7YFh2bpfsXFwPP8PiQZ75X5VnsMpMifkp-eX28wt29C5cJ4_hWPCKtcz3BjyE-3xaFr5innmLfp558-fj2eQ182z2dXg2fc08mwzwbPo8PIOlX6n7H3BkwbCCBY9QsGq_up9f9yaFD-HT4mF8UorzkJTQf4RSxTACeeJvyqSvljt3MmomvoYZ5Ykz5JbyF-utgFH7oqBlTCr6gPDoB1_utnwXP_cybrXnnOWGcdOX6eaHz1v9BAKiqo4Q8YTj004SgXcf2L6M6egD7D36R8leWAYwSOFmRUrHPvkDOaXWHg0QrbaR0Q-gYU3K621JDf0SZrggMQM0d5wXy_E4ZTFJd6zi4-ucfRofCke5qjHfAb8r-VjMrMablBEOMkM8V9vLX4vtb1TXEDahzrm2ffigOSWg80cvcC-C6YXvzy7cy1l4bgKUYAfKqWYaPD3sEi4F4zdARNUjapa71gF8CURnCnZH8nVKyyiJkRCyFKWyGdr7qiSlMTYUNDnQimXyRL4wEFF7SGjxaEMcUpbs4KzZIa-P-nIKOhPYr1J4pUlUcaWJkxoKhZZsjDLwxEEBI8edXCLJBVf8oIOMKE5ZRZ-GmLBJzL54NlKMgCUJgwKWIB0CDsjM32wMrK3iJSXXBUtyXeD0fJl0-Is-QKcunFnwAn9W3GO9uL0F1UIVOS5U3b3wg_BcIpiAoi_m51ox1cQBTQ9bQK31jSm5FyP4508m8P3Sn5xr6anJKd1wsYKY5ALOV_t0FKekqr5FGOE_SMzP3l6lydurRA9JlSh2LKcwNE7evlwnaTraV6OcHf4wuqp4yfLtW9fzg1EYhiOwuauxeng1xpU6VqP5DU1ZQR0ml7xcIqNdSTffnmUkSTlbJvmG_Zl-XCJZkdLLGMTytv3kakzU8uN9-rbFTOF7Da048C-eORWLIWo4WIKr_t2cMaAxYQdMj7Lgchjj7nP2Cxtu2OFPZw9z-Hr9Xm8PvsSf-0cOH1DLmVP_3vL86PJj2JKWI2DKY4NcMCqn0lxc8bkMPeX_bQ4NWIZngb3k098JyWc4kLWHky_P2tfrxUJGv97MRai2Zt9XOg8-sgg4UDr1_S-_JvhSpqFHWMflPlu9OKadct554ksWCl-S64PJsuHeTUIPHVcpk4ZRa5xg4sTyyAZcMC8qazEo7HOmV1wi65uIIyAkIKSM7ezVHuVk2xzFXFzLjIIH5FwifCWbhK5bl28Giuz5jpWtTQJZlqItUry5SS_UsB0vgGd1gPH9Bkw7uQiaLvRcXN_VgbtFRUojPfel3HSeHAxcXBUMAiSRVgXknckNjQZ4oRMtz72Q_9zL-eJcXNuYmmgt1Z98ikvVLeO3hcbZcEoPqeSidk74dMANTISVZy_IeQ4V1GbPUu6YSS6JG2wCdvBZbCaVDeOcp1DlO7BlZ1-mj0mBcFwnBwxzRcvLQqKu2huefGV1ohEakJFPLVtXFV74sQKZXt8qFT57s1p6XCIVb_mISILp6crr-a3pgweSRRdw37nBD-YX-B8OXCdwMgnOjeilqAw6bYnVqtWQV-0hbF6Lp3eSjhafLHphUHlGJJeCM91FSV7sbVNDRyGHUMd1VUnGhR8TMB52GL1cJ_noF4p2VIz-yfZ_0pouuVHx29T0u8h0VogU3VJKbpvAUcvS_eZIRFYwDdzdflwwZgWHnUMbphY7jkR95SMkS8GpEutwUcRak0BcXIwadj01BxVJdiREAevynVK3wDMgmwQ4JZHLSLlNctv62-jb2thuPvJnx7Bt3932_oF3rqc2Nfne3YKwd0rbAlxcHTD8xYXvTS6mUyxCGQPQtsPzqKnbdtyGwZaGKC9XUaZj4s7bsYyyvC52SpT6Dp3I_YxuCUIJrSxFg5byF97R9O7jKMgbjtM5wr7mqnz44MtEf6ilaijHN67a5l_PKphsabCIxBwTCywx1GoWSgUVuhn0AZ_knFU2g8ayLlmB1cZ7pPusdfVcMB3K4469nv8w6cLWbnfzy2qBn2H5Kv6dLLJu4I6S5Nz3QxroZNRMe6rk--tWZ4T2KfPQ6lwnfWtFC1LCGbdsnL-ko5JezMQufQe0eIF3QKfo6_xpWxtO8UZepyZF3strWcVmRx9LXDADaPuvE-3gdaIdvk60XCevE-3p60R79jrRnr9OtBcvHG2_XCfcuC8c79D0IIkkI1qx0j7rY9VcMH8W2Vng6ddYolPmhPq0KF6OURN7K7bmLZoakKTp82Z-gcn85LfHJn-iQ47ix2TMshygaALAfZZH9VtEMDmMwijUiV8D-p7L0DZsH7fmC1Ovw3LcpSjNZaCd_FDgnfBY1uTs6t2-wJdjqjGwilZjf-y73mzsBgrSwTaH1dbvvlwiBUOYTV5YDr6wcvAG24aLQhW2bay7xIGprEiCIYNX6KGiH014tAY_h_2bir_vexcT8c-9nJ4bf9Ckop9FAbBImn60ovxAaa7mKOeAhbQ-ZompHE-C9_kF5OsR6Iv1DD1vpNlOIWzTM9zE0qJd8FvfsIRIRU51QaULtL8HwPik4lZ2fmCriyyBARXv9ePR__47QvsfmW6TE5zJ2du_wujoL-IXbDq5HL1L05FYsBqVFI6bN3R9-fvfdXaYiMakNnamtGsVtFO2TfJ7m0HCB99XJPkX9f09gZPDDq_kk7wuPcHT2aEcKwErQFrqU5pkiS43-cFER1gBgBe_GStpdHwdXCfG9RUzHsrlDW7siIhumgMQbMU-qYCmtlGaiBVUPa5XWoh2IMfIBLUV74cjKfuo2oFriFArkphW6tJEvjqLaQGJ6Yqx67M3iajlYsfQIeHCLJOlL3myLdJ9ZVJIREChHmWUE-BHJap9vur3ozlZpXRt7mdcMCF5Fa2k-s78EmLo5drevlM_4mVcMMu02OZoMJl67_dOhuukMjuITdGlSL1Asb-HdbasTGiluMfJVm3xkWxxlTtZxz-iBJHB2ksjQHizmun30SsedVPVx4VjkgJFUhvtYTqHuKbic4OKTlr9CSpPyTcsTVhUlOxXGvNoDfBJqnf5rv4Nw10NjhpZ32T56roNtGmn3hBG51ODVzt2XDB7SQGPtblKCGwINVjfqKFj-vn7n959_P670Ycf__7L-3cfvj9eWE-zbU3dpFm2hgHgeE5tddj1AU6Z9q-PBNgvvqCXKDaaW6I31Zibby4rvSOgmr65Eeqtjs9t2Fwn6xQWpwfR-2iaYUWX7bO12EqzIIrO2NB5lyyDk7hjGdOzcqZuO4aQRvM1KX8LnhivAfyYnKotP6kFn59cJ6avPCMF_C-v6W_CFStf1V675UHsMGfcyLwBZgdCwz0s7ss58vTdA28HzskDA1wnKrgI1EAgXDBQDB_JMlS9O5Cb0bWiPHAbiCT5NgWUWSFvdTXq2lkvBoBx2dZ5pthcMJ_v8YrotiVcXLdcJ6zX0d4P7xlcXNP8SkkG4SWD1LQZDlotdb4EtfGZGXTq-xAJ0YOJtcYRLhizKXizMnTDaJVsn9AQFtoQRI9J5bDnfcfiiJJ294drjWegSPusDeKFuj8lh8y0UjKw_hpHlaypbis8elkI-x2kQSAPK5P9hGgMns55kC3abqTFRDnJtOiNZXQCalUFOXwj3J9_wqoNEzxt2eCEZWujPW3N8IQ1m4Z_yrp38kRxYEykdGVMndoIdLrhtyAgW1vvY-4UtHQKdRhcMNiFTnYOcNIQPsJRCUzXmkE33F5mlSbTwYtJ1AZewo6grke-CdFvQux4ZnesIEZNgPveNPMfdtZsbPKKzpyYczYZFFcV-MI1bbXzQszHosVxePBbY1wiROgLZ8v8NVCV7rfHQ-hfj5b2mkOdK9cw7YVcJypQNNHG_T7C49HfRPyoTGt1E7SxF25izbEjR5MmTwVcJ1wnqwGnChCVrrDw0Gv-gM8rfSxqgzbxcO05DVwi5RSDh6vw2BrAXDAVcSvu9B08oZkj4ETcH5hGuLnsbJlip5fdhG7eD4hLqYbw8JbKwzKaoVnc5ApfuMMsdPt3wPhjdmhwuHuPafce8_l0gArs8MTWaBO1hdM1uVgdbOtcXExH1jupESRcJ-ktT-JjC5roDLPTvkIz-uvAVPRtorevFZit0RVb32IKwFtOsgVC83XLzmQhblwwxcURAZHyR7VTSzIUfstxMDggYKCIKlG6XFwJdi7US44ypZLPfP1ypKo-H921WCYvcnL5fpqZjmXm-sUUdPWimqrHrXcSZJpiBkyLsf4Lb-p5qAPoEaazdo29D1c_7Kj_cLKVkVit1gUDDq0B01VHkoWeBpjbKr-0t2qPt7dpl286ttCOD7K_kjTOgVVLa03C2OJ3bQsqJaz6MsXmpYDIaNSQdQRoFZY6IFwi4watYludjhp_Va8z7RiPYqtoYlwnvQpQU9mJr5VCtbikIVarAlK3qmdxeqP_aps1CDmU1GhHHjyUhHw7u0K9daz6lzaFRtDXA9jTmeTCo9XSFu8arWkGDFB_FIQV9aS7_wNObiOo';
					$theme_options['hotels']	= 'eNrdHNtu28j1V1TtSwOYFm-6xkm7SIEu0Jeiu2hRFAtiRI4krkkOQY4su0E-qL_RL-s5c-OQXCJpx7EDq1F2bXMOZ879NlwnJhs_CDef6816M61v01wiZhmrpu_rzXIz_WG3JquFhz8tNtOMPLAjxx_CzfSUJhS_9VwwbJ-xLcmiLYlv9xU7Fsn0PYHXYc_5ZprmZC8g3c1UbSsepYn1EHavaEkJt56tNtOS1SlPWWE99eAr4ZzEh5wWNjjgVKf_tk-Cw9vErPAzff8FdoED06Kg1dtHWvwRSIOAMkYSWqX53t581TwHFKP4WHOW21wwPoiIArEgox3D8wli9FlQsCN5mj0ocv7Gtowz8U6wmVwia46l00D4XDDyCzmwnFxcTf4MG97B15oUtVPD2TuF8R2pUlwiiVxcXCKD9seMCGo8IJbTe-7wCt7ZscrGEWhD1BzNDUDZC8VbHlCXFtQ50HR_4GrND_WOGeWcVk5dkjgtBFtcMHP3et7Hy6WHH80SkmUOXCILEqnVtlJoocRF8WTP2D6jUmtcXIHLrWN2hfWG3UIQZtmxSIcdf3BdV1wwLVpAB3ZHG1kvt0tPWhWgfvCiAyUJUGWktj4TGhz5d5Zlt6wqhsUGQD-CULKryU80u6M8jV9VcMFqWHDhiODgBa9PbP4KP-OSQX75l8qvxTC_AneUX24vv1xc_DzOr-BC-eX7I45h8Xr8Ci-UX96IPfqvqF_zS-XXiD0qXr4KvxaXyq-RQO29kj3C1hfq7N0RZ796TlbjrvHzqHrVx-3jHHtCDvjV_AqQaPdZirV86Qxw4ePnUdWKYQXSwu_MqFdMl_1vS5eHmeWJSnBP-Zs0Q2DTsSxpFZOaDrFtPcK24HWcF7y7PXLOCsO0xXdiGuwSPsEWx_PzYcJge5pRrHEjnnJ8-uZIG3Qzo1TttqRy7MIexF5pTdFcMNF2HxldXDD8E1Ld7iv6oAs6CTPeb1jBXgfOy81sdluw-2t-XDB25lwwzk_ldczy2YFxms1OpaN81ExA1AJ6JrapZ7uMEQ5CQ6S3--vfyv136mEIY1AFrW0YPqhOBej83gvcq2Bx5fvLK_d6Gb4z0UnwBoXWcBCeng4pl1LyWyCi5I5adpckAfzRHSkBeyBFktEqSmMkhGxEl2uJhr6tSPWg7R6lTk60ZrksvdcGXCLqLgk1nuyIQ6qKnZyEnYqmppevoBeB82qFV5ZGNVcuat5AodDSndEMnjoZiwly3CnTQnDFD3rIiOKM1fRliAnbxBzLVyPFCFiSMCpgCdIj4IAs_Z2we19vp1wiD4Ad81wiatqTXDAeROJjtrYtoqLktmRpoVuZni_9hr8eAnSaJo8FL8hl5SOWj8dbUB3KUEDCMtwrPwivgjnYxXr1TuuxenHEMMIOUGd_Y3nu1QT--vM5fL325--0sNXLGd1xsYN4yQWcb47ZJM5IXX9AGOFuSMynH2-y9ONNqpekBpUHVlBYmqUfP5EsmxzrScFOv5vc1Lxixf6j6_nBJAzDCZjozUw9vJnhTj270eKOZqykDpNb3pDJoaK7D9OcpBlnm7TYsT_Se5KXGUWfOP3YfXIzI2r72TH72GGm8NuGVlxc-BfPnZrFEG0cbM3Vv7bfGNGYsAdmQFlwO4yJjwWKtQ33SLCYf22wOJbYKa5n4N0hTgQz3_WWMzec_QVedwS01x8uMIk3FwFNxFwwZAvmND93QgfGjBjOpdUE2PTNUcRVuuz73tVcXPx1r0NPBRGbbyP24llgb7mCfELqGo6VkuvnZPxJsl7LIDqYDQmV1wy8wJrSd59XJg01p7-WZehcJ5K4Oubb_5_q0v1aXbPuQ0bTbsO1u5SeFBEJ3ZFjxpt8wxizRgleXFzMXe0xLIZDZgFMFb6ZgEA_pxtXgj_Q-lxcUoc0oZa4FLEF01wnk-Qu4ggI2Q6pYjtVtlc52bdXMbEzq-AtuQh-6S6lSedWz0CRIz-wqnNIIFtgtEO6H5jkRC3b0aZ1YeX7LZiepKvpLeHdH_hk1LMs0i894-4UMJyvV9-v9MAcRyVA4nPtqoARBHh-XUKCm97RaJgPyCUZdjB5av7nvdOGqN61dhtOdMVl7Z7xh1Kj3YRztaQyk8YY8emIt5gLV5C_HWfhjzTQ_eWr9FSWkkviZpyAkn0WhxmVW0hngznCAWzZOVaZ4PjiZRKoxQwPdzzfv_fm7nUpyQGu745Zpg9brl7yMHmIKq6EguTkvu0JvMYJthwFlHFpfPugBLJytZLLx1GP1-iWNOs-4KHKww9WV_gflDdQ2wTvjPylvAw2XbE1-tWSWeMpbOaKp18kHR1utMkN5vr-v6bgUA9RWpRH297QYcglVHTdx5Kx4acULIidJp9IMfkHRWMqXCf_ZMc_aHWX3Kj5Q2b6BdK5x472nW3QqGPsfnslXCJb8Gng9I4jMFsolk4axguwdAO2TgQWH7A7yw-bie_Py_v30wnJ-IcpZvvTSV3FH15IIfF0Z0twoEbo5WT2saN5CBENNdCQtQpOlfTjnSBrTwLxOWo5mIUpt2TlEQl1EGzQEbIB2aUgLYlcXE6qfVpo0_HdPgJsm-iOS_nLc9husd-NRYGKIcuuPT16WhAOvtK1Q101ef76yvfmV4sF9t6MGWoL5kXUtjA7g4DFjqYqh1tTpiP0wTuwnLJcIjO9IInSUPGM_M_pngjlwdBdiZGy7cZTSt553cpbYBNXm3FO0gIhL2yGwXve1dZQGaLHxMbKkECrjM2ygV0w3dNgEYk5JjXYG4nsHB41UihjMAT8pJiwWptuVFKxEruqb1WgT7lQeuZt-HBVvl3jZ1xctop3TxZXP3BPBbDy_ZAGujNlXnupscnv2kA6879C85RpaNWTjrSmJakIV2qryz7plaTLMqFKX3Sd6yn6wJ_ZsYrp5GdQoslfK_YG9XX1stMbT_FEXq8mRd7bG8HFToWPfaERtP3LRDu4TLTDy0R7fploLy4T7eVlor26TLTXbxxtfyDcuG8c79AMV4kkI9qyym4vYKMCvxcFQSAu_xm3auhH38HSEJsokXpxsFHsrc5cMEmWvW7mF5jMT3751uTPbmerjFlW_4qmsykCzH98nfW1QG0-YeIkUi7IFxVOmCh34V-bXYNah7MS6b28WhhXvWZIx24UBH6TXCK3iBpp0WA7A1wnR5JB3gJ4GIVRaFqPLfBH-Itqe_bCNzP4NazZTHfYN9aLd8a621QMcxSbetKQoy3lXCdKC_WOMnXsgvU1yuRt11ew9eyFN2Lmz9Fie9RsNW-Y3qZxfLSmww8hAn11g64UaiHVHV70Aw9PIRjTKB_kRAqO4EjqgaxP-vHkv_-ZYJt1YqZgHm_ZTj9ih3fyE35f4yzM9eTHLJuI_epJRaGgvKPJtRmO6mLSTDbO5XCMhMD4-asZEmP7tHisDbBcXL7ANKM46avmGF-gqTCgcEPBxQ7byLQtIC1VK0vztLmanSv0xLp1qa1uCXS1jctbdq_8pjqMg_ip7npqCL3HWgxcIjmG8xixxSF4f52zivbdNCCAOjnKKVwngGwtWm6-Gi6kBdlmNDF3M8BleRWtWP6j-SHEG1wiqdzw7Z_Ut0gZyzVPV6jW4lwneduOt0ppbU4Qh6I7IFxcy-QT7LNnVUprxUFO9uqIX8ged_lcIsPNGSWIDDZBWr7dWzaMe4xe8aifqiEunJMUKJK6aI_TOcY1FYlbVPTSikOSJav4jmUpi8qK_UZjHiVcMJ9mtc2TtQ2H6mRyRdH2kT4Jz2ygKprBkUlzN6bP9PugLDVH04EkQHvXc9h-he_ftz6wk2pEBbqD1kDJeT5cMFwiqPsdRAO3BSq8eAT2Iy86ulStR4Cxb9rJE8odSHaAajRduT5g2uZ9TZ256xCTa5TkIPN8S6u2qDpzMb4EHcEjbCCGnYyGOMMFDYlWFatCN4y26f4FR6zXeipZXFz61g573SnrM0q6btK11nOapMe8C-KF-sK4XDA_WysZWC5HqVwi8qg2LlwnxPEjTzsaJFtrLATnNKZRQXItWn5KuU6NzgG1CgKff1wwmtKN_4RdsaAjMd0ydvvUbYNcJ2yLRVWWxrdPxjV8wqZofymGa1rzp-37RQbAE2PCkVYxdRott_2FDQE-MjnG3Clp5ZQ6jG6ma-2tTrEjjd9RHqhvz6Af7qgqQwWGFBxRHXgFXCeCPp45HUS_DXHguX07ixi1AV58WLhcJxdrnXhBORlGkDa34roGz5fQzkRduYswv-8PbfaaCAT68sX6RRsaqM6O-_Ml9KZnW3vtpd6dG5juxnMVFvrRDs9We7dvgXVPWKhFVK7y_Ij5-XLvGW247iEBatBeXFxMOZjdmPRpvpnawxsrOTyAg1v2rNPczODGldQfa6wTjclsbkL5156wWg2fgGHCnIBUOjJKD52x6D9jtVqMUIGTUThXaIKrcJ1yiFX-6hEVE1MxQoGBQwfAL1LGpCDZA0_jc9Wf63Zfr2GEZvW3kVfRQ4lplE78tFa3LHnASM07rq4DQoukYyCy3BxBcX1GQKQcSeON0hyF3zla9DXxtxlF6p8u1jiD4iqdZAWNMBhEtSjd5cJa_fsjmRcpYEASf47kvwex92jN6dgLarpGJg9mwUziyarbPA911Osejb0HnCNu57wqNBpq_LCnTILCRIbOERhwOi2YvnJL1kMtMLdTpXSP6q53j-lWOT1HtMoCwXwVcQ3P5sJtqqpHZI22Xi3P3rc5qDfBzvpAXdHHY-HjIEOsSOvcumMyJqnsSL8xxBp0EkRdd6KIeiwmx4eW2k06kS-pJauC6PjwHgjpqrvZrDnf-NFmn0XPOkoWq9uHbs6sXDA1A3rxtRK0DgM1xHZbQmJYD2xO7_Svd7IWIUOTpufIuqVRpyZ3Q3VwuuoUdLIIvYDDUmkhPG2jCOLfDySQYkX61wmwsnnpy_9cMIRyxL4';
					$theme_options['golf']		= 'eNrdXFx7c9w2kv_7UpXvgExqq9ZV4oiveUbWrVbWJdnd2C5ZOVfqKsXCzGBmGJEEi8TocY4_0H2N-2TXjQcJch4aWZJtXSRHGrIBNH7daHQ3GqJjP-iNP5Tj0bhTXsbZlFwnvOj8UI4H4873o_lkEgT4qT_uJPSWrwR-GI4781WSXFzHM4YfPf05wgcRS1jKMlF2fqBjb_whHruq-ZLRGYOeP0ID6HuR8AlNogmdXi4KvspmSD9ARnrjTpzShezaHXc0L_JRPLMeQp8FyxkV1jPgJOdlLGKeWU89-EmFoNMlcma9CGHO8X_bI8HgDQTmQ_xSXFzDgHGWseLrZ1r-XCeZBqkmHIGP04Xd-bB-DixG01UpeGoT-CBcIgaTBRnNOY5PkaMPcgZzmsbJLZJB929ylpF3NCtls2DcQXRWuVMT-dDkgi55Sg_Ij9DnFfwsoYFTwvBzzfQVLWKq5jlAjBarhMoJeTBfwW6EIwpoM-eFzSaMj9w5BhDg2gtlKw8mGGfMWbJ4sRT6nR-aHhMmBCucMqfTOJPIXDDnbre3Cc7BEL8MKjRJHGRW6bjsVsktVLxoKS84XyRMKY4rebl07F5nbE5XiaiEUb13rLlDl9-7riuJ-g2iJb9itbwHk4Gnllwi8L70XCJcXGswrUpyozXBIT6vV1ks-B2yA95OQDLJAfmJJVdMxNM7pAe9DDTL95RcXOBul1xcsENy0MDbJDffxa_dokG8_GeKl9_bgZf7dHgFzxUvf4dl6D8dXuEzxcsb7sDrCfWr91xc8epvx0tj-SR49Z8rXjt2au-J1qOvHNH_Z5tjb6db4212a_ZUr3I1uRux_fzAT4EreALb9Qm-xNAfekPvTt2awhtwDD8_Uk_oM_sP85m34wXDQcS4YOJLLcX-Lt0CmFZ5zoopLdk22EY7YAt2Kpn7qSsS2k5WQvCsAq3_FerYXeqyfX5AozMIkYgFPt00QzRM7_iqmDI5SfK24F_PYhrcOcP5hBaOHfPDdAqjPIYgmiyiSj2A4HoZiyrIUwS78xBD3OyEyMeHh5cZv-mKJeCaArm4zrtTnh4ueDI_vM4dbbUOJUEpiQ9lL-XhPOFUgPiQ4cmi-0e--EypDbk2dIxrrxMfFkAB7PzVC9yDoH_g-4MDtzsIX1QbloQGBbYZPd9vkMjER9RYhrNZEKisFyaqJO2SZrOEFVE8xYlQYPSDpE3iSUGLW90S8YvnSkFH1Uu5UOk1K3nKTCQ_p2ROHVoU_NqZ8eusjvBVE7RcJzBUadIDV1N4ROT_nclqMkkqRTAtWmPrj8gvEbEDOK8kQH6wYUbRNOEle_C8wua8Vvmjzsp312al2bblrqazU-6KZIPcAzrw59Ic-KY7vT8B2SrNojoDCuRBJL-qru2FUjB6mfNY6TbA4vlqp_FH2widOgNn0eO0BM_bxlwwoJvRApY-uzXDW1StmaHE5IJxD_wgPAh6sFxcRsMXRr11wx3rJWwRtfqvFqR7QODb7_XgZ9fvvTDS140TNheyByVM4PlolZBpQsvyJdJIK0SnonN8lMTHR7F5pVQqX_KMwavD-PiUJglZlSTj19-Ro1IUPFscu54fkDAMCazco0P98OgQe9rQG8uuWMJz5nDV5REly4LNX3ZSGlwngo_jbM7_xm5omlwnDC1l57j95OiQ6u4PV8lxC0xpyqu54ov_EqlT8ilsQg4m8crfmy12aEy4gWaLsmB3uGW21QVkUDeQxqGiumMD6d9zA1nlmFQuD8Hiw94RHvquNzh0e4cLEBkrbh3pIG3eRMAu-crBbuwjwG3Gnfpza0PBvXIKI7OCqB8P3V5QYbU2y6_uoKd3Fhu3HavFs8i-cKQ5fKB7G-4KOUefEnLOZqOR2lm3ukdS4Q2AzzP29N0HRFPhY-CGpmI2LVbp5OuMRPeJrT49ObQxtmLwnwJ_p2deQXgVs-sNRzW9xvI2PEHDnrbXoBYW-uBpTLiQptc6DQXyW1aui22J56d1az3bjJuR6ewqEkg4pYIWU2POT6lgC17ckpNiuoyvWDkmay0EXZgWIZ7GLVrE6BdWxGBhhdwv43nMZmYbegtPS1I_XCewbbBCjzW0mtOVWPLCDAdcMJ7IB232AnMm3ATSq10f_foO18ei2ub6oFNi_rkvzJkkmH9U5yQyPXwtx7p7b06upzanIMDxyxx8a1wwOPo0RIYVlFZX2_1peYK84OI2NzzXfoN-pR0gmNk_wX3QCx3f7LBKPWlv0q9cJ5z3d2T1_cGTJHkGCiV5ZE9hTXyQg1V-UtjvaV7FEsyEsyoSiXr4SN4aju14PfdmGHRzNRld4WGGGgwecSg1hg7ipHak9CZq4NwbmqUj30NUJpY2xqgoJSjC5W1kykwmY0-b44aRiRSZ7nfoGiPSaL3T4ow2EW-LifxgeID_IPCCqCt4UamLEm_FTVvKtTo2RFxcWxZbGvLpRzWPFn7N6fb6xlwi1zBaFDaaem4lAzO-NGhihls9ieIsV5EwTvX9-c8XZ-Td2cn56U_k_ZvzV91ulxiDpRrgOjMJPbWd_BTDAubX5JRm5D3DtZyT3_jq381qUxyU4rbOCqi9Z-qgbYRYvElZx1vBUAVcXBOBWQIY8mXn4uyMXFz8_MvZuw7Bpf2yU6YdgpHYyw6AOEZd_ktw8hf_P-B7o0bDc9Rp-CEYc0ScshJ-__PPPzu_k3ZwRwTniYjzl7h1_25AsriM6ASmoHIylVDbNBOIUK_bNLU645toWwoR8dV0OoOxOx9m9UnB_Wguvn4VXaoQK2quQQzcapJ5DFwiU8yltFjEmdnVfXfTBOyF1i5A8wfrtO3trL0hBt4L07S5SO8cLQi3NmkvbtdkIP3Rge_1Dvp9jBOrtW3MgshcIr1AQbLft30aeGsUFpj9-6-_kddv3utPCHDJuLF5S2_JU8azOvWtWNuWM0A5pGxBkUqulUIW6mmL6K01r5MD6Fu7ptAppXGGlDui1y-ehf8CgYQprtsVi1XbkY3hll7QEzVkEZ0K9LrQjNQKFypVlVoabCPeawcajqqs3KzgOWaev6SEH-MIzv806W4_uZyM8Gu3fDV-e4tsM_GGFPTQ90MWGE-9avZYkcld2TS3yqYJnj96tFwitU8vD6N-ysqWLKcFFVp1TcirTJWyY9U-Zs4En6s1Gn5-a-Rt1KTI-_qKl7He1ccszQ62_efJdvA82Q6fXCfbvefJdv95sj14nmwPn1wn26OvnG1_y3bjfuV8h1U5mnQyogkv7AQEpjLwd3lGGXi423JhBdh3tvGqNJNqaeeo5PUp3aEdpaKjIF0M8I_0xKrbVjU5TZL9scV4fTR6wEGrOdB4YB2PiaID98CDINoboYtoPMS-ySToSa4VYEBXYRRGofETG9S74nz0q9vE2_AbBo-U5qQTYHtVbq2gQpn0gi9--F3XVtmZjcCv3fYGcjtySph_wVKf2X4C9Nvkd6wBVJ61BvdaBZ_LwtQHLr530JPfbrf_orI4zVlsRzRcMIiUcYkmTFxcM5bpNtr8YNpuG1iyKa7ZTei209vuBuIHI_s4ioxFWfGNOpDcjfrmXCLBYa_GvTnH3dVPLTykFMyxV4gzy5hJ5GxcIt1eKFKtjfxWlQxhjZTECyA9NU_J__4PQUNCqiqlO21S5xgP3MiP8CsWKnXJSZIQ2VlJCgYR7hWbdavKtTYXVRrZqH5fpiTj7K48xKD_8IJTOdC9Sk0fIamxRbO22UnbbcCswwSYVjqUxGlsUlu-vpYx1AR4rp_yglV5X2D8_OzkFfnlzfmZ_iwJrdIDfeJh8gL4esJvtDXVbAlQCmYcDENh-hjJ8jGnEhEqKR7vR-rAXCIql2BcJ1wi1Ih4ykpdAqqqFNDPoFM24fyy80MsXRWsMLuOhVxcofHYV-Mv8mRV4udAH_3G2SWbYfJLO7HIk55IlDJBAaVS5ht9XW3KMjpJ2Kw6BgMeVQ2BlvVJ9SFEayXMynulf0WgeGqEOcS1k-o76B-VhYvLagQ5KBocpS2oDLqAXCJmpRadoAs9xAVdYC8f1Z62NhNkBrM_1ORdfiF_HJDfKsvRpoeOEZ7K9dtEA4w1aDaNq-CxybxBLfy7QJaPNkO5Dfp1HAONYxur3eDuEpX2MRqz2AWw26Jtg9t-3wa2PdY6qFgHnPNCzHkS8ygv-B9sKqIZEMdJaVvIkU2Ha68KAWQ2b15txDVVueTXYBMSmODMZqmm0C_rY1M0xOdn_zq5OHtF3p6_-cfZ6cW79Y5NM8uMWAemqHLrtJsNyuZ-kXGdkgxM3jWfG1RkkTfqR0_ZEXOy7a0RWfOCab9V4JKL6ozYXW-xo_xeGZ66vHyfOvVyFQuTq91ap95v1qlnXFzsrL2XBWJOwkHZYANycm0H1WqjrXLcj2hW90FoWFd5PS02rsFmwlixE5deExdtBh4LFn8_xYH2pwn-KQbyql6UnwMdWpT30ZpVqdF8JHiC_eDx63X1L2nWnhCcocGGX-5EZtBEZprw1ewxoQnvDc2F9uXvCc3eF2P2Rea-N2IwCdW6EYO3ehx1R0B78duh0j5Na0ey_cJqWxo2yGzPsQIUD99UG8XYFvrH8zRxy43RrWelmmbgNkaNs0UC_PFcXNVa2HvNf8LOSLT0S1PUtbVpoldOVcUh1QTUccsOi6ql3m9x06v2ZlwnrcouZDUwo2kEEUJBG5poI2YUfLSV2povjHZ2kzM8yJwyc_a5rdkOdfc8dcBo28NHMZX3vt726VvsPoChXCLHnxWq6j4gLoCUFpcO_7KA-fcCDNq-r4-xP7NycV2X_8WwCu6L1U-fGavmrczSufqSeOmMgJx1ytIJK5rRUuu2ha9Id9jasKbYnhQxFGv2Fp0RBrAUoRtGk3jxiLCPDOyygLd0-J33fE0seT-g16ZgZZfgETk7P39zbrybijBls3iV1hWIsCleLOOS5HTBSEpvyZJeMQIxQEZSgHtGeEFmLGEQ_3XJ3xkpVwUjgpPpkk0vyS1fFaTMWQLTWXQNt9VgrVwi4tDUBGcc9u5K1Fww79EyOH7NxRJ6IXPMMh4dwpOj_PgdL4rbAzJZCZLp9ykVMPhMjy37I-AMpGWXvE0YBHVEFLeELmicEXAklgQlQ2bxfM4wMU4u2e01L2Zl9-gwP66O5-IZMxdg1q7l2-91Nq3xflS_t_S7nQPobaSKMKuat2hRtDVH2jtpVkj1N1BgnqOKFO3uwprYiMS-YGTxf825zNIU0_VpWhOYTHKQYLlGYg3ErszfyWtQ4MyUW4grrqySVZWDI1NUkiXtPSq_McpoagxF5R9uJGx6bdoLuKvXhiO6X7fBHt2O8A9HlhAhFzTdt19_j35rl3ifPj8qyVxcTx1Vg-woY6dXJUzdkrpTG1OT5vFbFHnBZ6upcMC1dMx6XDDakUkcwTjKkXbQ7DrtTFdoU-iXm0YNNtOt9GG4yUFh6R1qkiiAXCewj_WWi8GItG14KEvg5694bY2cWsRm52v2sBRpopYs8Ho0i6_MHfJV5mANrpy1OcroHH_7TYtm0-tjvCuA5d2_Hx3ix2ajkuUye3ZcXL1cXHrmnb4H2zn-9fWrs3Ny-ub1u4vzX08vfn7zGqykXCeJw6qj6t5sB2xnypTJ1NsTEYjGNRh5kCUDe_lOwO9ilbHZd9BVCF1BZ4YD-dPEJk2A7ro9Hj78NKgx4DM6FcIF0ARrWpbgoczsE0sMRfN5hEeJtbqO8KKlbev9FpEMT00dapvas6jLZLXQNPkGGnSIhJ1srTpcIs2Uvc6jVPQNBnDZrDWs_CXdzHDi2XkEx96mpHeD22ETDGT1Ah6TX-QuWTZi5C2Q4LhWG9tLbOLiaUfUqTdq-ecqkFBuxxYfps8f8XlpNvI2aZMP127TmKRqUvHhaj4qH1wwFSNOF7Ju2MEjiuq8pVwna5Sqizf6hr_868r2XeTqrvi0UMpt3ThGIVSdW4pxvxGGw-0joDJVIzQQ3jxGf_MY-vGWWeBVObybWnnocrus8km1Y13nk4wzrU9tTf29tTAHsFb-hr4xJX9N6Y0juRyTQX-Y37z48O03XVWu4agjc3jwb-qSkwM2ZEzc_IZ8F6eIKc3ED99-8xG-jf7p0f5YtwIVK7jhyMtHrRtf1tsJn92CI1GI1t9ybpGwbNa6WabO7zdM2TrBar2NtGGsrauaW8uCcYhWcauLSlnZMJESGOm_n6NcIi71DBeRTDGqv2dSPQ6N47LWoBaSdlwny9bYDRNrmuF9mjiTklYP5G04vFo_g-1cJzJ_oo_ndaOP_weOAwSN';
					$theme_options['agency']	= 'eNrVXFx7c9tGkv_7UpXvMFH-WVcJJF4UH9Hq1iurNnu7sV2ycq7U1RZqSAxJRFwwBgWAonQuf6D9GvfJrnteeBCgJIeyJSuxTKBnpufXPd09PT2kM9fzZ5-K2XR2VFxcR-mCxzw_-qmYjWdHPy6XvutO8dPJ7Cimd3xT4ofJ7Gi5ieNtFDL86KjPAT4IWMwSlpbF0U905sw-RTNbNl9yXjLo-TM0gL5XMZ_TOJjTxfUq55s0RPoxMjKaHUUJXYmu7dmR4kU8isLaQ-gzZxmjZe0ZcJLxXCIqI57Wnjrwm5YlXayRs9oLH-Yc_W99JBi8icAEfyTXMGCUpix__kyLP4JpkGrMacjyKFnVO59Uz4HFYLEpSp7UCVxcEBGDyYKMlhzHp8jRXCcpSppE8Z0a7ZLGbEvFXCfHmx0hNpvMqkhcXGhwRdc8ocfkb9DjDfwuaFpYBQy-VJ3c0DyicpZjRGi1iamYjgOzLdltaZU5tFnyvM7kFLUqLS0NB_Ds-KKVA9OLUmatWbRal-qd6-seY1aCLlpFRhdRKnCBBk4XlOMJ_mhEaBxbyKrUb9GplJkvOVESXnG-iplUGltwcm3Vew3Zkm7i0gjCvLdqM4cuf7RtWxCdNIjW_IZVsh7Px45cXIbA-9oJ1oyGMCkjtemO0FwwtncZS8kHQLRfbMDYaxBKfEx-ZvENK6PFkwrOs_sF532B4DzxZ79sEDD3pQLmjvZcMGY_HWDeiwXM3WMaTp4OMP-lAuZM9lww9oQaNnqxgJ30A6bAfBLATl4sYHu8tfNESxK6_mZoQS9j2z60e_Sfbi0Wm_n9YD0kCHxOpusLogl_hD_3KtYC3kBs-MKwerKQuR8raAubxRUrX9IadL09QI2eZg1C2_mmLHlqgDp5ZkDtn3P_zKB7lSoIyqjEp19xbn9wxYzvndpyTnOrvqsH4edaXzRBMF8FRiNgDiHNr1c5u9O7OUmzP9kwATbWZZnNhsPrlN8OyjVgmlwwebnNBgueDIEuXdwNt5mlrNNQkBSCfCj6KYbLmNMSRIdcXM9Xg9-z1VfKYIg1obaz9fXhggLlwM6fHM8-9k6OXXd8bA_G_ivjmgQ4KLUKQni6XUelFJPbIBH5jaCx_MJQLz_MRwnaNU3DmOVBtMCJ0JlIjI1xvc9zmmsDjvhFSymlqXkpFijdsoJcJ0xv2peULKlF85xvrZBv02ozL5ugHYGhCp0JuFnAI1wi_rbmm_k8Nht73aI1tvqI_JIyslww541cMMj1OmYULGJesD88L785r0120Fm59s6sFNt1ucvp7JW7JOmQu0fH7lLYBFd3p3wRkG2SNKgSnUDuBeLHdF1fKDmj1xmPpG4DLI4r7aU77SO0qkRbjR6nVfLsHouAw9eoWjNDiYkFYx-7nn_sjWC5TFwnr7R6q4Z71ovfXCJq9W8WpH1M4D93NILfA3f0SktfNY7ZshQ9SGECz6ebmCxiWhR_RhphheiiPDo7jaOz00i_kiqVrXnK4NUwOjuncUw2BUn59gdyWpQ5T1dntuN6xPd9Aiv3dKgeng6xp47eWHrDYp4xi8suTylZ52z556OERnHJZ1G65H9htzTJYoa28uis_eR0SFX3w0181gJT2HMzV3zxP2ViFXwBnsjCfF3xr2aLPRrjd9D0KAt2hw7zPgcyrdPd40RGj3ZcIpsM88fFEKw--I_R0LWd8dAeDQEBtArz1bTbi4BhGslMTMORXDCzKbeqzy2Pgq5kAcOynFwwTH_YudhKl13XOR6J_-yB7yjfUsdtz3pxamT375FwiX_gm3zBRChD3uf8sKHayb5QDaa0yTKWL2jBemIaf1_-dbo30LO7gtswnE7vCW6F0msIH7TTfHIUvS_cGewBT6UdO8GDEUHxDgEfWo1wkW-S-TeD7yEx9QMU8Q_khDoVkcEfKYO9AbtB8iZi245zmlFjuWueqoXXkMYaD0IrkSjuU657ouFNUFwi4YKWNF9oc31OS7bi-R15nS_W0Q0rZmSnRUlXuoWPB2urFjFGfoYYTGgpPGK0jFio2XwPTwtSPVwn4BZYrsaa1JrTTbnmuR4OXDB5LR602fNkRo21gHGq4Ea9rnurdsxWI-mI2fSJpjxOBJOO6hgHutFzOY_tczgYH6ngSfwMbOVsPA_HLzKIlgHQoB8EhEi6LAy8qr-cV3qxqra13vqDZHH6u-LlXabZrkIB9UpFNTC5f0BEoNYqvtljX0bCZCT8-Rz57EnIu-PH2xKIZ21p63ttyViiJI7bKSyDT2IwE_ucyMyk2LqBZbA2eSxQPzlQXDA2HuLoljOyb_3xIJPTUfUZerDx9KCDyVHU7kxoSEJvgy6sYf4FiPz6Tin60U_zmaPisYYFCSSZaj2x9QpotN67V5p2EfdtaVxcb3KM_8O-CTZN3iujGFKQhptOeU675Dn1DitPycF-sR5ah-SYRrqIf0u6TTFVQlaQFwxcXMdaCxnz4_JJEKWZ3F-jBD5e_v3qgny4eH15_jP5-O7yzWAwINpoyga40HWSULqwnyOwIHxLzmlKPjI0Jhn5jW_-Uy93yUFR3qlcXAPIR_q7hTXntxba6Fil4A212ckpe-I23wR0Ds1khqWXZg77zW2bptJufBP0ZQVxXopO5SP2Z7dqfVIINZor7sTsFeW2KRCig37LtdJcXLdcIllGXDCVZC6h-SpKtQeXtq49gfq6a1eNueNd2namou0MPeXExu01e-9ont_bpL3W9ZbPcafHrjM6PjnBfKJZ6tpKlGmglhNI9sd2_AJvtZJcMLN__fU38vbdR_UJAS4Y16HC2lnzhPG0irwla30ZXDCUQ8JWFKmEfuaiuk4ZSGeneZUbwLjY1hVKCY1SpHx2xypPG_l3nq-4S_zZv4cyLqkO3J7QU5MFdFFijIVpnkrLfKmfAg-vj_hBXmgyNYm1MOcZJo-_iVgPtalzv0y0YoM86hLufIo_-4WrwHuwvLqJO7YjE9f1mac9i2l2qH3IV02G7ZhjoXpqbWjdk3a1YBnNaan0Vm9opXGSlst4Ln2i91KTEJPDJiEqI9KvrU6nJgXO86sxxtJUF3Mqe9h2Xybb3stk23-ZbI9eJttcJy-T7fHLZHvyMtmePnO23R53Yz9zvn1TOiaCjGDO8_pWH5MG-G8RcHqOvncUPKSNr3eK4jaTaljff2JAIEIJiIPUBMzlp4qcxvHTxn-eif_kr4Odh3r2sQN7Y2eKcaAOA090gkDNcKdKwsT3uBQapPccT7dp-4CbTA92PJ3z7XxliZ6BrveI2nfcby8Vpytl4blVdN7Ar5ks8iXaJq-CBTlhrwR361xcmg3qcgRMarkHu4P0D-v_U92LY3P8MWakyXgvfh7AIQ1GMGfllrFUNVEmBZNvPcbBFU1L3D92INlI6NkdlM_EkGCVVHQrzw_3g9xdtTcZvTKYN-fYr7M7pFIC-sTKx4mlTGdlukj7yzbMKsjuZAkP1izJqcPbc_2Y_N-_CZoNYsqGHmCDjs7wuIy8Fh-wemhAXscxER0WJGewbb1h4cCUk7VZMdlgre1cJ1wisxil9yUXxpND1IGKoR5VAXqAXFxFj3712cV6NIDJhDkwLTUpjpJIXCcjXW-k2BPv9ak-btv1SYDw-Z5-imRzfquMoxq0BMEznVvVFLqvqajZsowIMBQQg-HBf8JzZpLFQHl58foN-eXd5YXWWTybD2SxWFCswWQEqBvRghWqQlPenMbwgi7YnHNYGJHIBmMB2DYqxXqNZq7kdJXFmwI_e-oQN0qvWYi5LRWjXCJnauZBwkoKaBVcIpfoqmJQltJ5zEJTHwo8ygJcMCXz1-aDWKilXohv1D_xrIFcJ1qoE1xcSUmib8qipaGllr8qdIhwrp9laBAVZnQHR8eSDLpSQ1xc0RVSfpbObGcmyAwmd6hOq_xCfj8mvxlD0qaHjhEek13vogFuGzRd40p46mTOuFKT-0AWj7qh7IN-FyuvB6t9iO8V1WcVWzRmsQ9gu0XbBrf9vg1se6xdULFMN-N5ueRxxIMs57-zRRmEQBzFRd1WTut0uEpNhC-SdUvjkyuqYs23sF5jmGBYZ6miUC-r80c0yZcX_3x9dfGGvL98918X51cfdjvWzWrlRLVTR1S5Xdpu09PdLzKuMo6eTqtmS42KqMFG_RhJO6JPrp0dotq8YNrvJbjkyhy22rst9lTHS8NTVX8_pIy82ESlTsX2lpGfNMvIU17uLY0X1VpWzEHZwBFZmbKDcrXRVhj7Gc3qQxCaVCVaT4uNrbGZM5bvxWXUxEWZgUPB4j5McaD9eYxfikDeVIvya6BD8-IxWrMpFJoHgsd7GDxuta7-KczaE4Iz0djw673IjJvILGK-CQ8Jjf9oaK5UaP9IaB58b-WhyDz2wgrmmFoXVvDSjSVL-FU83w-VimlaHqkeFxq3NGmQ1SNHAyierck2krEe-sNFmuhyIwzvWSGn6dmNUaN0FQN_PJPFE3Vf89_gGYmSfqGLtnqbxmrlmLIMoSagjj0eFlVLvu8J6E177UlNHYUo5WU0CSB6z2lDE-uIaQWf9lLX5gujXdxmDM8pF0wfbfY126PujiPPD-v28CCm8tG3z77cxT4EMFTk6KtCZa7r4QJIaH5t8W8LmPsowKDtx-qU-isrF1dF8t8MK--xWP38lbFqXposrJtviZfKCIhZXCcsmbO8uVtqXX1wJekeW-tXFP3pE02xY28xGGFcMEvu234wj1YHhH2qYRfVuYXF772Gq_eSjwN6Zwq1zA88XCIXl5fvLnV0YwgTFkabpCopBKd4tY4KktEVIwm9I2t6wwjsAVKSXDDcIeE5CVnMYP83IH9lpNjkjJScLNZscU3u-CZcJ0XGYpjOaqC5NYO1qnF9XVxcm3Lw3UbUXDDv6do7e8vLNfRClphvPB3Ck9Ps7APP87tjMt-UJFXvE1rC4KEaW_RHIBhIigF5HzPY1JEyvyN0RaOUQCCxJigZEkbLJcMcOblmd1ueh8XgdJidaUUpopDp2ys7V-fr71XerfF-Wr2v6Xc7BzDqpAowv5q1aFG0FUcqOmkWQJ10UGCew-wU6935FbEWSf12UI3_LedcIkuTL3anWZvAfJ6BBIsdktpA7Ebn4RoUODMZFuKKK0yyytMBjkhRCZZU9CjjxiCliTYUJj7sJGxGbSoKeECveDC1mbOH9uo-oFdMnOXR3FjSe7v9LDHcLixZ_mtJs6TWD3RXk49VmT2dkHFbFFnOw82itCAItLTmAu1Up3hgHBnyWmggrXZOyq9TqJddo3rddBt1Wq2zRVgDhzIvc-AJLFnlHHHbIKwQHp0S-P0r3g4j5zVi7aOaPazLJJaLC3g9DaMbfRl7k1pYCStmrQ8fjs6-_65F0_X6DG9UY2X1v06H-LHZqGCZyHOdmZdrR79Tl0mPzn59--bikpy_e_vh6vLX86u_v3sL9swRxL7pyFxcPj0CK5cwadyUIyElorEFcwyyZGDZPpTw73KTsvAH6MqHrqAzzYH4rXcRTYDuu4R9cogTnMaQL-gkB5dAE65FUUA0EdbPGnHbmC0DPAWsFHaKNxrrdtltEYmtpC4JbVM7NepcIt6sFE3WQYPBS1lPjJqOSDO9rnIehr7BXDAunJ2GJrZRzTRcJ059z2_VXYqIRNB1NcFAVq_gMflFeLSisZ_tgQTHrbWpR3RNXFwcFTRalVMV3_yAhMJ11vjQff4Nnxfa6bZJm3zY9TaNScomhg9b8WH8NSpGlKxECa-FxwnmbGQkyoXMrZeJvKOAS61-V3Vk7lovcqnc8PBOHU-hEEznNcV43AiTSf8IqExmhAbC3WP4PWNM7T2zwGtreCPURNPCZ5rcTxUEV7kfHfgqV0hTGt-V0WJ3XY707qKxah0U1F8wyqXkTwm9tcQcZnjlJbt99en77_5jgF8XwQpWKldmyftHFpKQAex-1GPxvcvYgBBJMSPQBfkhSlAeNC1_gnefv__usznjldz8vodV9Ffi2lDrrlbt7ZyHd0VJ87L11cktEpaGrTth8si-A5LaUVXrbaCsamWa5eRa5o_DthQ9ZVCIioa5EN9UfY-N3FrJZ7gCRS5Rfq-IfizO46ovC0C3JIpcJ0wzc81Sf2G3eu7reGlnoEr4Kt4sWjw37LpuhpdpolSol-IMr2HhxfkQvF6gv0qPZ1Wjz_8PYczzpw';
					$theme_options['gym']		= 'eNrdXFx7b9xGkv__gPsOXFzlnzMgzvA1z2i165WFJHuJbcjKGYtDQDQ5PTOMSDbBh-S5wB9ov8Z-sqvqFx8zpKR45Ehr2ZaGrO6u_lV1VXV1tcjScb3lb8VysTwpbqI0ZDHLT74tlrPlyTf2PPRmIX6aLk9ismNViR-85cldtKL4oz1fnqyrOPbxgU9jmtC0LE6-JUt7-Vu0tETTLSUrCr1-hgbQ7yZmAYn9gIQ3m5xV6QrpZ8jEZHkSJWTDu7aWXCeSD_4oWjUeQp85zSgpG8-Ak4wVURmxtPHUhu-kLEm4Rc4aL2ASRfR_zZFg8Nbs13P8Elxcw4BRmtL8-TPN_3CmQaIxQ-CjZNPsfF4_Bxb9sCpKljQJHBARhcmCjNYMx1wnyNFvfAZrkkTxDsmg-3cZTY0PJC14M3d5guhUmVkTOdDkmmxZQk6N76DPW_heQAOzgOHXkulbkkdEzHOGGG2qmPAJ2TDfkn4qzTKHNmuWN9mE8ZE7UwECXFzbHm9lwwSjlJpbGm22pXzneKrHmJYlzc1cIiNhlHJkgHNrNDkE54Til0KFxLGJzAod590KuXmCFynlDWObmArFsTgvN2az1xVdkyoutTD0e7Mxd-jyG8uyONG0RbRlt7SW9yyY2YJB4H1r-7jWYFpacos9wSFPP8FbEEEulPGw6IC11yCY-NT4nsa3tIzCXCcVnmv1C88dEB40sA-Jzlrg17B0EDLn5ULmTAYgs54OMvcFQ-YMmIjp00HmvVxcyOz5XDBkT6hlkxcM2bQfMgnnk0A2fcGQDfhu-4kWpiNC0387d-lZv1wn1nmgkhVVcD9oDwsOv7aKzY4dHk4d_LpXyUJ4AzHjXDBe0PxHUrIXsRqlCz0Ilcehmv9erGy-s9zQ8rmuR4CqyjKah6SgfRHGwMJ03EFDZh3CzbHw617cgqosWapxmz4vFRu23f0TA0ZlUsEvoxKfHprac3Vps3tcJ7cOSG42M1wwIP1cXCmMXCLwg42vVQLmsFwi-c0mpzu16xM0w4mJObCxLctsOR7fpOzTqNwCqgmQl3fZKGTJeLNLxneZKU3VuMowR1CMgTNajKdjx7JnY2syLhPchZrBhqV09Gu22c92wMRn1vHzHXxZyI1vc4k4oET5JiD_ZbvWqTs9dZzZqTWaea-0w-LwoNxqEOHp3RZmxjtwWiQ8G-K3VuBq5cIfzuhM0m5Juopp7kchToQseQpthks-yEm-ky0R5Ggt5LTQL_kaJXe0YAlV2_s1MdbEJHnO7swVu0vrbb9ogqYEhipUzuA2hEcG_98MqiCIdQpAteiMLT9cIr9GGZmAc8UBctwDM_LDmBX0i-fltedVZUedlWPtzUqy3ZS7mM6g3AXJAbm7ZOasuVVwVHfSOwFZlaR-nRIFctfnX7prWD8l2DlcXOBBTslNxqJUpU9tR2R2nEUfoVmn5Rr0OK2SZffYBBy-QdWZGUqMLxjr1HG9U3cCy2Uxf6XUWzYcWC9eh6jTv16Q1qkBf53JBL6PnMkrJX3ZOKbrkvcghAk8n1WxEcakKP6MNNwUkbA8OT-Lo_OzSL0SKpVtwVwwwatxdH5B4tioCiNld38yzooyZ-nm3LId1_A8z4CVezaWD8_G2NOB3mh6S2OWUZOJLs-Isc3p-s9cJwmJ4pIto3TN_ko_kSSLKVrLk_Puk7Mxkd2Pq_i8Aya36Hqu-OJ_wY4WLARfZGJmr_il3WJAY7wDND3Kgt2h07zPhSyadPe4kenR3EgQs40ZJf2OBCyTLULJllwnAW5TZtafOy4FnWYIQ9PcCFgpUflcIgdjSX12HPt0wv9aI8-W_qWJ3cCasRtkz3zL-YAQ1xtK1S4ev1dfrRYL4WB7gyWu9wrBl7sFHdwcOPdsQb1jYIdWYxXmVRK8uO3778wQ9W_fKfxxnHuDdI3dbUTvDpzhTFqLW3HlYo7GUhakATtEG8oyNY5JgXxHi315bfFgtW4t55syNTJZ3folEoakJHmoDPoFKemG5TvjdR5uo1taLI29FiXZqBYeHtNtOsQYG2pisLEl95nROqIr5Yrew9PCqJ8b4DhoLseaN5qTqtyyXFwNB1wwvuYPuuy56rC4DaRt6_BHvm76s25U1yA5ENWpE1JxOAkGH_U29lWj53K-2-eOMIKS4RX_GlnSFbkujl9kEE8DoH4_CAiRcGgYmtX_2a_UqpZtG731h9H8NHnDyl2m2K6DBflKxj0wuf-GmEGubnwzYIEm3LYkz1wnI-YMpPSd2ZOkdWYCJX58T2AZ_MYH08GRZ00lr-UWLINZ5TFH3T1OiIZDm_bE-jRfjDIxF1nsoUaaTY83khhC7ty4biTkk9_Oai-UMhQg7Judr8pKgqUtrWzLdviCTLaeW0r3W60H91GLQ8R92x3HnZ_iP9hTwYbKfaVVQohQc9OVZK1yLTHWBqQJOX_6Wcyjg1J7uu6kY08LCsZ3q8DCrLR44kdpJvawOJOPVz9cXF8aHy5fX118b3x8d_VmNBoZyuyIBrhUVDJOOIHvI1iD7M64IKnxkeJyzIx_sOovasEIDopyF6uAEndPBdi_mzaJ3lwiyck77Tc-CcBcIorURS9NXDAbubsuTa0a-MbvS7jhZCSd3OgPp40afRLw0G11nepNmNiO-FxcXtBvuZUL2KlJ1hHgI5hLSL6JUuX4HOvQBJpK2y3ccmb7tN0UQNeHuNL2z7oKf-9ortfbpLtQ1D7Kdhanjj05nU4xUafXiVpiZepLZQfJftN1-_BWKQksjb-_--Gt8fbdR2lUEeGCMuVit_aWJZSlsc6UCt769tYoiIRuCFKZ6HtzXuUmzYu917zedWMEaqkqoYREKVI-y_D6Abu7LziJtYZK0oZ2KNqoN8EbCNsUmU_CEuMTTKLUqgYEtWwwLjpMPhQXqX_WaL7QmatVzjLMzg5LFxXtA6vykHIBG-_zY0YxLloW68sE7Bx7IxUs8GtYxBK_fql5wrQomR0mPhDQzx3Ho67a-Ohmx4rk78s3WTrfVLLs6NE91z65QpT6CRNb0IzkpJS6q7aEwkwJG6admDo5-9q6eiyDNP_6Bsk-qEm-_fyqfrFQ1MEsxlww287LZNt9mWx7L5Ptyctke_oy2Z69TLbnL5PtxTNn2-lxN9Yz59vTBVs8yPADlje3-pg0wJ95dOba6G1Z2dhdD7Wx1aaR3y-SDYeOMed7pCSOD59izo52iikGCzbmUD2MSMb8oaeYGOi1AsvpKx2Wi-SDhG2vtAE3HP5UxZYt2qY0MDzjgR1EpZI7DMe79H1cIjlWON6r21jBEX0SXCcXwwpeVxQ1ExWuUwfirUkNpIgwnYIFLqtecPfrRtoN7kEYl8degy-G-Cmshq46aZ6iKx30urPox9QFiITB8ANa3lGayjbSpGAerg8s3hQX0yPQ3Wvw1ArcWPni2_HUuVkgN5_U2LfnOFxc-dPBg0tCnf3gDp9VsmoLDcsh4v4CCb1Gsp0omMEKIY4YUF6op8a__mmg_TV0jc59lvzkHI-djO92vEhnZLyOY4N3VRg5hZ3rLV2NdNVWl4e6GHNcIqp2BAU66l90ORvbROl9-YbZ5HE-h78vOO2Yd1KM-ThmsDnsZ54od9GjaH1-phkdIGRY5SNUKo6SSDkURx5PzCUBHm9cJyynOrcLjF9dvn5j_PTu6lJ-5oSNE3hx6KyPr_F1wD5JEyvZKkFD9O1NRaH6WPBKKlNLCDUWT7l9UZjlF1uwBD4qSBTSQlZDisN6DDVISAPGbk6-jXh-GIut7qKSL9ho6YjxN1lcXBX42ZXHoVF6Q1eY45KxKvIkXCfiXCe0JIBSwdOKjiy8pCmBBbXSx0bAozhKl7J-rT94GA6J1QQ_vpE_XCJQLFHCnONCSuQd7c9cIoSKCj0CHxTtjyw6snQdQUQLKbqSqEL_a7LBXj4LR7c3E2QGkzxEpVd-Mn49Nf6hDUmXHjpGeHS-_RANMNaiOTSugKdJZs9q4d8HMn90GMo-6PdxdCWOXayGwR0SlQw8WrMYAtjq0HbB7b7vAtsdax9ULInNWF6uWRwxP8vZrzQs_RUQR3HRjBcWTTpcXHs60udJu7X2zTVVsWV3YBNimOCqyVJNIV_W55Boh68uf3x9ffnGeH_17u-XF9cf9jtWzRpmBI0YxGNKLfdpDxuUw_1cIuMy8-gqp5GtFSq83hn1Y1wi7Ig6Cbb3iBrzgmm_F-Aa1_rQ1dpvMVCJLgxPXWn9kJLtoopKlZLtLdmetku2U1YOlqHzOikzZqBs4IDMTNpBsdpI5-DmM5rVhyA0r4udnhYbS2ETUJoP4jJp41wizcCxYHEepjjQ_lwixl9VYLypF-XXQIfkxWO0pipofkx43IfB49Tr6kdu1p4QnLnCht0MXCIzayMTxqxaHRMa79HQXFzL0P6R0Dz4jshDkXns5RDMNXUuh-AFF1OUy8ugvh8qGdN0PFIzLtRuad5cImtGjhpQPGMTbQRjPfTHizTR5UYY1tNCTNO1WqNG6SYG_lgm6imavuZ_wDMaUvqFKoLqbRrLlaMrNbiagDr2eFhULfG-XCdM1-2VXCfVlRW8KJaSxIcdQk5amthETCn4ope6MV8Y7fJTRvG8MqTqiLOv2YC627Y4R2zaw6OYykff9Pr9LvYhgKFcIkdfFSp9NQ4XQELyG5P9sYA5jwIM2n6sT6u_snIxWZ7-h2HlPhar778yVu0LioV5-0fiJTMCfNYJTQKat3dLnUsHjiAdsLVeTdGfFFEUe_YWgxEKsOSe5flBtDlcIuwLBTsveC1Mdu-VV7WXfBzQe1NoZJfgkXF5dfXuSkU3mjChq6hKNO0MnOL1NiqMjGyokZCdsSW31IA9QGokXDD3ymC5saIxhf3fyPgbNYoqp0bJjHBLwxtjx6rcKDIaw3Q2I8WtHqxTleupXCLblIHv1qIGeM-27vlbVm6hF2ONScazMTw5y84_sDzfnRpBVRqpfJ-QEgZfybF5fwbmLIuR8T6msKkzynxnkA2JUgMCia2BkjFW0XpNMfVt3NDdHctXxehsnJ0rRSmiFVX3QDqb99ZrmUxr3WNf1O8b6t2uW5ocpPExo5p1x5s12ZGhSbu36QEKTHLobWKzO68mVvJoXrJpcH_HGE_R5OH-JBsTCIIMxFfskTQGorfql8i1KHBmXCImxOVW6EyVq6Ibnp_iLMnQUQSNfkoSZSV0cHiQsB2yyRDgAb3iiVUV0If26jygV8ya5VGgzei93X4WGN6FpigHNoVNkosHumvIx6xtnsrGOB2KLGerKixNiFwwTaW3QLtQ-R0YR8S7JlpHs5uQ8poU8uWhUd3DdJU8JFWpXCIshEOZlznwBGas9oy4Z-AmCM-fDfj-M16yMi4axMpBtXvYlkksFhfweraKbtWt5yo1sSSWz1qdOJyc_-d_dGgOvT7HQxAstP7lbIwf240KmvEk17l-ubXVO3ll8-T857dvLq-Mi3dvP1xcX_18cf3Du7dgzGxO7OmO9BXPEzBxCRWWTXoRo0Q07sAWgywpmLUPJfxcXFYpXf0JuvKgK-hMccC_qy1EG6D7bju7X3xm0xrvBZ3doP63sQqLAuKIVfOYETeM2drH879aWxd4K7BplJ0OEd9EqqLQLrXdoC7iaiNpsgM0GLaUzZSo7shoXCfWZbZD07cYwFWz11BHNbKZ4sRu7vbNpj_hMQj6rTYYyOo1PDZ-4u6saO1keyDBcRttmrFcXBsXW4aLZu1P-e9XQELuNxt8qD6_w-eF8rhd0jYfVrNNa5KiiebDknxoZ42KESUbXsTLL_rrU5EJLxjSV2DmlvpVMa37nhN9oznMhXI3rseiEHTnDcV43Ajzef8IqEx6hBbCh8fwesZYWAOzwAtgeKtSx9HcYeqsTx3-1lkfFfJKP0hSEu_KKNxflxO1rzi4aj399teBpug8-J2ezkWqxtuArXZFSfKy8-uFOyQ0XXUubIkT8wEWF3sT8KWVq01llKDwO-aIwQYR3ZZf8MqCgMO5kL-9RWxyxDNcXBE8q1wnfpuGfqwvCIqDfv3cU8HJXkc12DK4Kzo8teyoaoaXWKKUi1M84JfP8LL3ClxcjK9-ZRzL6kaf_x9S7qAF';
					$theme_options['interior']	= 'eNrdXFzrctu4kv6_VfsOPJo_mypT4k3X8fFujuM6M7tnkpTj2dTU1hQLoiCJY5Jg8WLFm8oD7Wvsk203brxIpOVEztgbZ8YR0FwwGl83Go1GQ2ThuJPF53wxXwzy2zAJWMSywY_5YroY_LBeL-eWjZ8mi0FE7llZ4IfZYrAuo2gXrih-tOVnHwt8GtGYJkU--JEs7MXncGGJ5ltKVhR6_gINoO9NxJYk8pckuN1krExWSD9FRsaLQRiTDe_aWgwkL7woXFzhXCdnMZjMJVMZTSnhTAH_CTOrz8BUyvKwCFnCmYSuAuCLZkbBUlVCioIEW-QXS2DkdfiJ8kE8gCP8byqLA3ZHM_3vOkIz_BGzAnbCJKHZV01KFjamJMtaM5Gl--zLihrnsmSPaf6HMw2oRQwFE8abeuezqhxY9IMyL1hcXFwncBcDllA_xVrgDYZbLmysXDDpbCigXDDCXTNkjCCrn_nU1iQOo3sprXcpTYwPJMlVfwhbmZoVkQNNbsiWxeTM-Dv0eQe_c2hg5sDXWs7mjmQhEVwwTBG8TRkRPlMbgCjop8IsMmizZlmdfxgfuTMVUsC17fFWNsw8TKi5peFmW8g6x1M9RrRcMB0y85QEYcIhA86t4fgQztMZ_gwkKiSKTGRWLA7erRCoXCd4keLfMLaJqNAoi_Nya9Z7XdE1KaNCS0nXm7W5Q5c_WJbFiSYNoq3SZK4I0-XUFmsYeN_aPi5SmJaW3HxPcMjTL1ALXCLIhJYeFh2w9hoEE50ZP9HojhZh8KTCc61u4bk9woMG1iHRWTb-9EsHIXNeLmTOuAcy6-kgc18wZE6PiZg8HWTey4XMnvVA9oRaNn7BkE26IZNwPglkkxcMWc_ebT_RwnSET_v_b7sc9-Jlf4OK5eXyYciOcw2fkxnzHg-Yx_88qGAB1IC_-OLQ6nOlnccvx8qR7kYL2sL5c0OL57oaAacyTWkWkJx24Tbvwc19PG58VVq9uDmexq0Ii4j6S5bBsS8v7iMqqfm_udRcXBu7YTC6f0wbW81mWRYFS7RgJs9Qi_uB7VY7YFRGPAQWz3V-h7Rt-uDU1kuSmfXgA2hYppRSEfjLja_VDuawXCLZ7Saj9-pcXClo-mNcIjOMEBVFuhiNbhP2aVhsAdMYyItdOgxYPAoxdBOybLRLTWkVR5wo5w1GvKd8tI4YKUB4yPdyM_wj3XynUEtXkMgBFcqAnX-xXevMnZw5zvTMGk69V3pT5PCg3CoQoXS35UEV6MBpkPBAjN9Y5auVC384o1NJuyXJKoJVGgY4EQKMfua0UbjMSHYvW1wifuFayGmuK_kyJTuas5iqXDDCmhhrYpIsYztzxXZJFVgQTdBcXMFQuYpK3AVQZPD_m8tyuYx0kEG1aI0tP1wiv0YRmoBzKcyTe2BGfhCxnH7zvLzmvMr0pLNyrL1ZSbbrchfT6ZW7IDkgd5dMnTW3Co7qTlplICvjxK9cIrZA7vr8R3ddXygZJbcpC4VuAyy2I2JHzryL0KxcIoI1epxWwdIHbAIOX6NqzQwlxheMdea43pk7huUyn71S6i0b9qwXr0XU6l8vSOvMgL_OeAy_h874lZK-bBzRdcF7EMIEns_LyAhcIpLnf0UaboVIUAwuzqPw4jxUVUKl0i1LKFSNwotLEkVGmRsJ2_3FOM-LjCWbC8t2XFwDPEADVu75SBaej7CnA73R5I5GLKUmE12eE2Ob0fVfBzEJo4ItwmTN_o1-XCJxGlG0loOLdsn5iMjuR2V00QKTW3Q9V6z4r1wiNnMWwF5kYuww_73ZokdjvAM0HcqC3eGW-dAWMq_TPbCNOF-xjZQphrrzEYax89F05Fj2dGRNRmlm2tPDWwhYJdt6DncQaGW4NjuOfTbmf62hZ8vdpY5cXM-KsWtkRxxpoe0HVmYB5e6M8T5jXCd0aaCXiWV9kxft9R1u54_3oler-Vxc7K-9XrSG8KhT7pOj6Pah2BPitL7u6MZvQbxTwId2YxVkZbz80-A71XHuxFEpCn-EDHqddo3kXUh3B26Nxo3lrniChmNpw0E7akJcMO9jyQpuv2s3ukB-T_N96W3xDrhqPaiRiqHJ6s4vkDIgBckCZeEvSUE3LLs3XmfBNryj-cLYa1GQjWrh4c3gpkWMzqImBsNb8E00XFyHwpxcIp_voTQ3qnIDdhKaybFmteakLLYsU8MBgq95QZs9V11sN5G0K39IVtc3OBBZtSM6ToOm7Q1N1PHBOhN_rVfqahS2A1TlyFfNn8u1c9dmpVwnA7PAn6ElNyrXxfHzFHxtwNY_Ag7Vw3z-Si1x2arWT7dzza-3N6y4TxXDlQshq6Q3BNP6D_Ak5ArHmh6rNOaGJmbP58Kq5yrBmT7eAoEfbDn9EZGpQInnExBYC5_5YJXbNPUkr8UW7INZZhFHfXZCxw3HN-2x9WluDVMxIZmiooezTzycGEee7LiWxOST38BbuiUuBsfC4PbeVxkxXCJxAq1uw5T4gky2nlnKWDRa956z5oeIu45Djjs7w__gzAXLyn2llUMIU3PTlmmlfA2BVkakjjsv_Vwi5tFCqTndCizJek7BFm_rWSaixA-TVJxxcSYfr3--uTI-XFy9vr78yfj47vrNcDg0lOEQDXDRqFCd2BN-CmE1sp1xSRLjI8WFmRq_sfJf1dIRHOjoJkpYbCCBiVYOTtlNSn2Skhg4zRqfLKGZiHB00izhvLdr01QagjV-V1xcDuck6VSUtje6VOuTwMbd1NqJPquJk4vPxQb9Flu5op2KZB0CTIK5mGSbMFGL3rEOTaCuu-30M2e6T_vQZuDar1TTpt4_OJrrdTZprxd14LKd-Zljj88mE4zn6eWiVlqR-FLnQbI_tJ0BqFVKAsz-7dffjLfvPspPCHBOmdpst_aWxZQlld8rWOs6gaMcYrohSMX1M-NpetLI2HvNa54I-i0qWykmYYKUz_Lm6Wl9b6cvZ67vFKNNex28jl7QgVNkPgkK9Fcw1FJpmlwndJSrp9tFfJQ1n811cGuVsRQDuC9atM7XibY7UW85x59-4UrwjpbXYeIDYdyZ43jUVecg3exU3vwJYlLf4OFz1ZNrQ-mesK05TUlGCqm3yORAGyhhvRp3jC85DDA7bRjgGFNkH9Qk335-CcmYqupgVKOHbedlsu2-TLa9l8n2-GWyPXmZbE9fJtuzl8n2_Jmz7XRsN9Yz59uSL5dkUlPfLeRsj5RE0eFLSO-Ul5AsL0zL7r6GdJ1Hu3yudvnEr2_OcVFnYtc6s-FIbM95aPaVdpxFXFxAXCK3l5xcMF15vud7yv9rUNdFgi4Ud77Ac5RMosvcpu-Sy6lcXOZO_eu4uz2ghFVWUD2K4DqVs9yYVE_8pj1_6TODd92LG4-RYHLLqlMs-zkjzQYPSAaVYq_BN4vmKSyCzjip36FPXum7reYsumXh7s34SGG4gK1IofSXtNhRmsgOZHuMyh0K3IlruUfIY6_BUy-VI03N1yycejrdbFxcSas5x_48oRYeXFwE6k4IA8ZwEJNh4slh4u6ECr2q0nuRXoP5RGL2QHqpio3__R8DTb2hU3qO2jkGF3gpZfwsP2J2z9B4HUUG7zQ3MgpH2ju6Gup0rzY7VRbnWKT7CArcwX_XeXBsEyYPptxYp8nc5IM9Kmfz-2fb1H0HxG0JTAsVi8I4VJe_jnhBMZf16hYeD_nq3qBKqcZSJFuyT9IEy0ELUAeqorGKQvU151lWphYCelwnfDC8eI9ZRnV4GSivr16_MX55d32lNBl9Cl-kd_n5FiyEj9oSBjSXOZXiih89HhLQJWO3gx9DHj_GlK1dWPCFHC4cwekmjcocP7vy-jRMbukKI2HSo0XO5Mz9mBYE0Mp55NGR6Zs0IcuIrvTlEvAo7t-lzF_rDx56ZWKVwT_fyH_i7QSLlVBnuL5i-Qj9i_Dkwlxcj8AHRbskX1wwWDr5IBRZCphCQTZyiBuywV6-iC1zbybIDIaCiArC_GL8cWb8pg1Mmx46Rnh0PP4QDTDWoDk0roCnTmZPKzV5CGRedBjKLuj3cXQljm2s-sHtE5V0fRqz6APYatG2wW3Xt4Ftj7UPKibWpiwr1iwKmZ9m7A8aFP4KiMMor3se8zodrlJ9XchDe8L0oyGuqPIt28F6jWCCqzpLFYWsrG4r0ShfX_3j9c3VG-P99bt_v7q8-bDfsWpWS_-p3VOiyu3THjY9h_tFxmV80lU7SLpWqPCsadSPsbAj6r7Y3iOqzQum_V6Aa9zoq1lrv0VPPrswPFW-9jGJ33kZFipw25n4PWkmflwnrOhNZufZVWbEQNlgIzJTaQfFaiOt9J8vaFaPQWhWZUg9LTaWwmZJadaLy7iJizQDp4LFOU5xoP1lhF-pYLypFuX3QIdk-WO0pswlmlwngsc9Dh6nWlf_4GbtCcGZKWzYbS8y0yYyQcTK1Smh8R4NzY10-R8JzdEvTY5F5rFPTPA5XuuJCT6TMUXSvfTwu6GSPk1rR6r7hXpbmjXI6p6jBhRv4kQbwVgH_ek8Tdxy-dmC5mKaeP6ujcoPbz64yVwi3aK-1_xcJ-yMhpR-rsIonU0juXJ0XCIHVxNQx44dFlVL1Hc49Lq92kl15gVPpaUk9sF7z0hDE-uIKQWfd1LX5gujXX1KKd5qBlRdhHY161F32xa3jXV7eBJT-ej3Yl-_xR4DGCpy-F2h0g_scAHEJLs12Z8LmPMowKDtx-pO-zsrF5NJ7X8aVu5jsfrpO2PVfOaYm3d_Jl4yXCLAZx3TeEmz5mmp9VTBEaQ9ttarKLrDXCeKYs_eojNCAZbMszx_GW5OCPtcXMHO02Jzkz34cFadJR8H9N4UapEfKDKurq_fXSvvRhPGdBWWcZWECJvizTbMDfw-NyMm98aW3FEDzlwwiRED3CuDZcaKRhTOf0Pjb9TIy4waBTOCLQ1ujXtWZkae0gimsxkqbvVgrdxdT6XiJgz2bi1qgPd86168ZcUWejHWGHE8H0HJeXrxgWXZ_ZmxLAsjkfUxKWDwlRyb92dgXDAzHxrvIwqHOqPI7g2yIWFigCOxNVAyxipcXK8phsSNW3q_Y9kqH56P0gulKHm4ourxyN5z93q9jLs16udVfU2_2zGA8UEqHyOsaYsWRVtxJL2TZrrU5FwwBcY59Emx3p1XESuR1Pqq879jjEdpsmB_mrUJLJcpSDDfI6kNRO_U9901KHBmwi3EFZfrYJWrHBweouIsSe9R-I1-QmJlKLR_eJCw6bVJL-CIXvH6q1xc0mN7dY7oFQNnWbjUlvTBbr8IDHeBKRKGTWGW5PqB7mryMSuzpwIyTotcIs3YqgwKE5xAU2ku0M5ViAfGES6viQbSbMekvDqFrDw0qnuYrpQ3tSpahBlzKPNcIgOewJJVmyMeG7gVwktwA37_io-zjMsasdqjmj1sizgSiwt4PV-Fd-r5dJmYmDfLZ60uHwYX__xPLZpD1Rd4KYK52L-fj_Bjs1FOUx7nutCVW1vVycefg4tf3765ujYu3739cHP96-XNz-_egj2zObGnO9KPRQdg5WIqjJvcSIwC0diBOQZZUrBsHwr4d1EmdPUX6MqDrqAzxQH_rU4RTYAeusOZneYOpzHoC7rLwUXQBCzIc_BcJ1a09ZWn6drH-8FKZef4pLBumZ0WET9MqhTSNrVdo86jciNp0gM06L4U9dCo7shoBthl1EPTNxjApbPXUHs3spnixK6f-s36psJ9Edy8mmAgqzdQbPzC97S8caLtgATHrbWp-3RNXFxs6Taa1bbKv60BCfnmWeND9fl3LM_VttsmbfJh1ds0JimaaD4syYfesVExwnjDU35NvFDQtyNj_t1K-qXMTLzQ4F-GXFx_dqtfRweZUO7a41oUgu68phiPG2E26x4BlUmP0ED48BiTw2PMZpOeWeBzMXyNqf1pvmvq6E_lBlfRH-X6ys2QJCS6L8Jgf12O1fni4Kr1dO0fPU1xB-FPf1rvrWq1S7a6zwuSFa3vSW6R0GTVetclrtF7WJzvTcCXVq4ylWGMwm-99uSeHD_TLDmSqPg8iFwnvoJDF-tXg-KSX5d7yhHZ66jCVDpyecsSNsylaoZvWsKES00U8Kdo-FwifAXbia--zY6lVaMv_wdHa-6R';
					$theme_options['restaurant']	= 'eNrdXFx7c9w2kv9_q_Y7cJU_dl1cJ2r4mqcV7Xpt12bvNnZKdi6VukqxMEPMDCOSYPEhWZfyB7qvcZ_suvFcIsghqZEtOdbZcaQhG0Dj143uRqMxZOX5_uq3crVcXJ2UV3G2YQkrTp6Xq_nq5JutM3O9CD_NVlwnCblldYUfgtXJTRxR_NVdrE62dZKE-CCkCU1pVpVcJ8_Jyl39Fq8c0XRPSUSh14_QXDD63SVsTZJwTTZXu4LVWYT0c2RiujqJU7LjXTurE8kHfxRHxkPos6A5JZXxDDjJWRlXMcuMpy78JFVFNnvkzHgBkyjj_zZHgsHbs1_gX8E1DBhnGS2-fqb5H840SDRhCHyc7szOF81zYDHc1GXFUpPAAxFRmCzIaMtwfIIc_cZnsCVpnNxcIhl0_zanmfWOZCVv5q9OEJ06txtcIg-avFwne5aSU-sf0Oc1_CyhgV3C8FvJ9DUpYlwi5jlHjHZ1QviEXFyYb0U_VHZVQJstK0w2YXzkzlaAXDDXbsBbuTDBOKP2nsa7fSXfeYHqMaFVRQu7zMkmzjgywLlzNu2Dc77AvwoVkiQ2Mit0nHcr5BYIXqSUd4ztEioUx-G8XFzZZq8R3ZI6qbQw9HvbmDt0-Y3jOJxo1lwi2rNrqhl0nLm_2XAq4H3vhrjWYFpacssDwcGHS5Jt9mxYasDVC5BJcmp9R5NrWsWbR5WbvxiWWzAuN7dfbg5xNg4dFw3i5T1NvGYjePmPiZf_NPFyRuzC7DHxCp4kXt7i98Jr-jTxmg7j5S4eE6_Z08RrZD26j6ZfnghEnxpY0xGwAueTwOJ_7lSusl7_f1Mu_5PwarZBo8q1gTcQGY6AdVxcyPyF8XKnnxw0D-DlLb25d8didPkeckerp6VbyxHdmn4SVg7-vROrdV1VLNNYzb5C1eqfOfDujs8OGJV5g7CKK3z6dc6vb-nMR6eGLdakCMs9uzl5vl65km98aJvbflCKQmmSXCII17tQawrMK1wixdWuoLdqq1wnaMazEUvgYF9V-WoyucrYh7NqDzinQF7d5Gcblk4KWlakhslWk5vclgZsUueYHyhcJ8AgLVwnnjvxHHc-ceaTKoXZZzA9gPMaKCnNzn7Nd4cZD5jDzA8ePunBV4_c_ZoryQM1K3Zr8hfXd0792annzU-ds3nwTDszDhfKtgEVnt7sYYq8A69FwlNcImFroUaRD384o3NJu1wnWZTQXCKMNzgRAoz-xmmTeF2Q4la2RNDjrZDbUr_kS5nc0JKlVO3xt8TaEpsUBbuxI3aTNXt_0QRtDgxVqsTB9QYeWfz_9rperxOqlEO16IwtP1wiv1YV24BzzQHy_J4ZhZuElfSz5xW051XnDzorzzmYlWTblLuYzqjcBUmP3H0y97bccniqO-m4gKxOs7DJiwK5H_K_umtYSBWsGFxc8OuCkqucxZnKobqeCMK85RCh3eTmDHr0B2hSworlazRcXNKyXDB74smY6UCuDKrOhFGQfB05p54fnPpTWEXLxTOl9bLhyDIKOkSd_vU6dU4t-M-bTuHnmTd9ppRCNk7otuI9CBmDep7XibVJSFl-izTcVJFNdXJxnsQX57F6JTQt37OMwqtJfPGSJIlVl1bGbv5knZdVwbLdheN6vhUEgQUL-nxcIh-eT7Cnnt5odk0TllObiS7PibUv6Pbbk5TEScVWcbZlf6MfSJpcJxSN6slF98n5hMjuXCd1cmF10OSWX08WX_wX2lm2AT9mY9qv_KXdYkSTgh6aASXC7tDddvUFhNA04EZDU93hbNyHdDaLCYxLEz6V3aCTmc_8A1wnAyxnzG4-d7wN-tcN-q7CEj8-1_eg2kqd5n_PpgvpdkzwRtaMa5DdveHC1f-mzuKKPXQsBL0sHGc4DoLp1HlOiw0p6VCibWQvEUxHo0SvLzqOouVSON3BIIvrvILvqC3rI4WSPm4vnU8KI0d2FZ53d2z9uaihrYg2RZ2uv8696xGKN3ry44xC6PRBSOGPgH5046IhvI7pTc_pzrS1tBVPPiZuHBW-GOhDCLJmFbe9xgEqkN_S8lBsezxybVrL2WZMjUyi67BCwg2pSLFR9vwlqeiOFbfWi2Kzj69pubIOWlRkp1oEeIC36xBjwKiJwbpW3GPG25hGyg_9XDBPS6t5boHfoIUca2E0XCd1tWeFGg5cMHzBH3TZ89UxchtIVy65qX59R_BjUPVG-Wrp4MklWHvU4CRUjb6Ww9-jfZHjCl_k-zh-mUOcDZiGwyAgRLwHHps1_3OfqfUt2xq9DYfX_Kh5x6rbXFyxrcFSr2TcA5P7D4ga5PLGNyO2aMqtTPoV5YVGDuS8-f3NzxFZoblAiZ_tkxUv4YDBjMhoLnmt9mAc7LpIHj5IW06QBdudOh-W_lku5iQrQtSIi-DhRxRDyR0e15WUfAj7jkEBiRKEf3UbqhoUsVlCw9syXCehIJOt545aC63WLdvSiuGWfZRDmx_PX5ziP9hhwfbKf6b1Q8hTs9Ir1kWvWBcPC7LgwL5bug-tT8bAWsgoho6Q29KSpyCNhygpuJO93hijGPmTMM7yWnvmd_yZtacFPTs7s5T9FKS45lU-Uji072IwJuzGekky61wninYlt35m9V_Vyhdjl9Vtk7AQ3m9jo6lOyG2bUm_5pFnx2m9CsoZmXCJFA6J3vC-2Bwb7lKnO9hT4sXG0kubYHb78XCLb5CPY6O6TrYqxpIrzbzEI-qUP0zWweKMwVbg3plww34RDiVnUAUlcJxNA4-lEo08CQVrbPM30JlxcbEJDruDQb7WXK91rSLYxqJVgLiXFLs5U7OM5fRMwjVS3qs-bH9J2c0DdGMKXvn_etXF3juYHg026ttFRCVxcb3nqudPT2QwTuNo0KqtaZaG0PCDZb7qRH7xViwqY_fuPP1tv3v4kPyHAJWUqwtq7e5ZSliU6oS5YG0qtoBxSuiNIxddzwSsgpTdxD5o3ORTcnTiqggwWQ4aUv8fudP6Zm_uxPdbYqf3QNlWVKo5tU7X_NoFr9eJGnitCLIzYFVkIhhFDU7QLjZYFQj85Hv4Q8VFee7HUKcuoYDlm68fF-qhpm9nnStb75HoM55PrMTyJ3dHi6lwn7tnELTwvoL7a7-pmD7V7uyvB6OgEIzisz93R8YUSbGfbuV4QSuGEMQWHSApSacT0XtdtDJZ2WOp89Uvq50NleGYPa30auzGsoW6v9oTuV1_6PcS592Q5958s58GT5Xz6ZDmfPVnO50-W88WT5Xz59XPuDXhcIufrZz3QlX48_AjXrDDzJAFGUxn_1XfRE7PK2GHf0QK3jfz6mWw2VjO1OCAlSdJ_ku098El2aotBx46yg8X8kY6ysWwl_kCjY2up1Fbcd05d2Im7S0wCLJ_poF2kIySMB0Uw0FUQBmGgYtAWtSkfDOV4EAjxq-QUw_Uu_ZCQHipcXB9U9gHYejS-qT4zkxe-96wprjJcJzWSNsIUCxZDRYPw6t0aT063aO9cMBfletDgs9F9DAuiq5A8zz2d8v-cs9kzbU7asxiG0weIhO0I17S6oTSTbaR1wbTcEFi8KR7F3gPdgwaPrbufZ1wwRjXZrKNcXEwb7NtzHK8E6-DBJaGOAnHzz2pZ3IdWpY94uGBGL4_8VtRPYcWYmD2QvlSPrf_9HwutsKWz0cfa9ZOLS_0BE9Nn1osksXinpQV0tLim0Zmu8-uyo7PGaiXMeAYyzu7KQswd7XsStiHJnpXVgL_h7Jd8KhPevpzwIQa9zCMlM-7pX_Biq4e1FfL8bg1MC0VK4jTW5_ryqsZCEmCZQ8oKqhO8wPjl6xevrO_fXr6WnzmhUYkhj19UblwwX6_ZB2lTJVsVqAVV2VlFofpY8nI6WwsH9RSrHUJx6hCWe1j_IepCvKGlLJUVRRsYbZANXTN2dfI85llirLi7iSu-TOOVXCfG3-VJXeJnX56Jx9kVjTDpJQNW5ElOJExpRVwwpZLnGD1ZlUszAsso0seFwKMoqZCyfqE_BBgRVSqGeiV_RaBYqoS5wNWTylv8H0UUFZd6BD4oWh1SKWWQ9SQxLaXoKrKTQ7xcJzvs5aPwbAczQWYwA0RU7uV769dT62dtPrr00DHCo7PufTTAWIumb1xcAY9J5s4b4d8FsjcO8jA4h2hyefVLpQfHcVHJSKM1izGAnQ5tF9zu-y6w3bEOQcV66ZwV1ZYlMQvzgv1KN1UYAXGclKZtXFyadLj2zFBfGXY0sw0Vr38uaAITjEyWGgr5sjnDRRN8-fpfL96_fmX9cPn231-_fP_usGPVbNAEBH3U_Salv2dxG4RcJyZ9dfaUbxUuvBwedWMqLImqAXAPiIyZwcR_EPBa7_WRtXPYYuSigjA9TSH-MRX9ZR1XKmM7WNE_a1f0Z6wavaXAK-ZsdH3oguxcXFpCsUhIp0D5IxrWYxBaNGVvj4uNo7BZU1qM4jJt41wiF_tDweIdpzjQ_mWCX2dhvWqW5ZdAhxTlfbSmLiWaDwSPfxw8XrOu_sUN2yOCs1DYsKtRZOZtZDYJq6OHhCa4NzTvZUh_T2iOvkJ0LDL3vTuE6abO3SG8_2SLWxMygh-GSkY1HZ9kRobaMS1aZGbsqAHFeiTRRjA2QP9wsSY63RgDe1qKafpOa1R-zw-vGImyCtPX_Fwn-EZLSr9U5W-DTRO5cnTBBlcTUEczVDcrpDz1fiBQ1-2VXCfVFRa8PJqSNIQ9QkFammhcIqYUfDlIbcwXRnv9Iad4nLmh6gR0qNmIuruuOGY07eGDmMp7XwT8dBd7DGCoyPEXhUrfnMQFkJLiyma_L2DevVwwg7Y_NYfZX1i5mLyo8Lth5d8Xq---MFbt-6ulff174iVzAnzWKU3XtGjvlzrXTzxBatpaef-T72dskXOT-aSmOkO0GE6TKIoD-4vBCQWYisAJwnW8e0AxLJUYeN1zabM7b0ir3eX9gD-YgpFvgkfW68vLt5cq2tGEKY3iOm2KD8FJvt_HpZUDylZKbq09uaYW7AkyKwVXF1mssFwimlDYD55Zf6dWWRfUqpi12dPNlXXL6sIqc5rAdHZnils9WKe6OVAlyxkDX65FD_Ce7_2LN6zaQy_WFjOO5xN4cp5fvGNFcXtqrevKyuT7lFQweCTHFpXREByk5Zn1Q0Jhk2dVxa1FdiTOLAgs9hZKxori7ZZiCty6orc3rIjKs_NJfqEUpYwjqm4IHXzPgflebq5b75fNe0PfW7ecMMPQQxNifjXv5A9QsA0_MlZp9zbrocC8h943mt0FDbESiHn_yuD-hjGetSk2h5M0JrBe5yC_8oDEGIh_6cIhBc5MBIm43kqdvNLhDk9ZcZZkLCmiyDAjRoStAsheynYQXCeDgru6NYPQ43r1jugV3X0Sb66O7tQ_DoEm8zraLTcraIhRMDcbW9Qe28LSySUJvRlCtxtLqnI-XodcIi9YVG8qG-JMWy0GoF0qiw3jqC_eXDCba3cTX4FJIV_2jer309XS-KuEFFbjoVwiVQXwBMax8b-4M-GGDc-4Lfj5I17qs14axMoNtnvYV2lcIlYs8Hoexdeqsr_ObCzD5bNWXCcbXCcXf_xDh6bvNa__x7LuX85cJ_ix3aikOU-lXeiXe7e5TsDvCJ9cXPz45tXrS-vl2zfv3l_--PL9P9--ARPpcuJAd6TvFJ-A4UypsJfSN1kVonEDFh5kScFYvqvg96rOaPRcJ-gqgK6gM8UB_6k2Km2A7joWWnzOsVBrqFwndDyEqt-GaVOWEJhE5vkl7kjzbYgHi42iLvECqmnkvQ4R36WqotQutWtQl0m9kzR5Dw3GQZWZc9UdWe2DEZlO0fQtBnDBHDTUYZJspjhxzXSCbfpcJx7UoB9sg4GsvofH1vfcPZatrfJcMCQ4rtHGDA7buLgyHrUb_8y_yAMJuR82-FB9_gOfl8qDd0nbfDhmm9YkRRPNhyP50M4fFSNOd7yI2MazCn3kMuUlSfqqjfzWA_5F1cbV4qm-Q78phHIbN7FRCLpzQzHuN8JiMTwCKpMeoYVw_xiz_jFm-pv--maBdwvx9q4OzLmr1GmlJp5u0koqhpbHt6pcMN9YmC4WXvwtThEWqy6Sv_wZTVcJtguj-vJMlFiTPC75qTs0_asoMP9WVKD_G1agw_ydU_gXn_rwi4-_BPBLgL_AnPBffDqHX-b4C1wwjP_i0yX8Av_iPz97_sc_KK2VPP56aDv0BNBB8UtKnZthxts1i27B4BZV58u0OyQ0izq3-sTBfw9QxgFY520ozWljkwWcHbvHYKuLrjEseW3EmsvN1ddWRVmCfh6ooMb8UjKnBUMoQ82yM1DLCqtmeN8mzrgyiAf8ihx-K0FEU4ic5fchsrxp9PH_XDDmeJM6';
					$theme_options['megastore']		= 'eNrtXFz9cts4kv_7pmregav5Yze1psQvSZbG8W42Se3s3U6SSjI3NXW1xYIoSOKYJFgkZceXygPda9yTXTe-CFIkLVwndmJXnRXHEtFcMBo_NLobjYbI0vP95cdyuViOyos4i1jCitGP5XK-HP1AfW_lrfDTbDlKyDXbV_ghWI6u4jXFt-7pcrTZXCdJiA9CmtCUZlU5-pEs3eXHeOmIqjtK1hRa_QQVoN1twlYkCVckutgWbJ-tkX6OTEyXozglW960sxxJPvijeG08hDYLmlNSGc-Ak5yVcRWzzHjqwl9SVSTaIWdGAQyijP_b7Ak6b4x-c4ovwTV0GGcZLR4-0_yHMw0zmjAEPk63ZuOn9XNgMYz2ZcVSk8CDKaIwWJijDcP-CXL0kY9gQ9I4uUYyaP51TjPrHclKXs1fjhCdfW7XRB5UeU92LCVcJ9bfoc1L-FtCBbuE7jeS6UtSxESMc44YbfcJ4QNyYbwV_VDZVQF1Nqww2YT-kTtbAQJcXLsBr-XCXDDjjNo7Gm93lSzzPNViQquKFnaZkyjOODLAuTOedsE5P8WXQoUkiY3MChnnzYp5CwQvcpa3jG0TKgTH4bxcXNhmq2u6Ifuk0pOhy21j7NDkD47jcKJZg2jHLqlm0HHmfhRxKuB954a41mBYeuYWBxOH-LzaZ3HFbpg74O0ZzExyYv1Ek0taxdENswetnEqWbzlzvtM_c37QP3NQwe2aN4c4kUOHpwbx8h4pXt50XDAvZ1DS3W5JPxYx_5tcIvZl-kHqgG79MLs_KQseMWbu6VwwZs79YTZ9zJjN-jGTeN4LZrPHjNmA7XbvaW16wjV9hOZyQMCC-1T_5X51M2LHeYYPaE16nwXZZuNIB21QwlwiKAGH8dHhNeRLB5-DV-1L9-Pl8q3llg7BhXL4ju2LiHLErDcFu9tFORtalFww1T7PaRGRkvZBtxiAzh9UZU4XcJ6DrxuBW-2rimUauNnX1WTzIzTZsAbvHxw0L0MLYRVX-LRzePcqF1-4muY3jnCzXCKFbQYDYDiFkhxFEK62oZYNGMOaFBfbgurxC5rhGMUpmr2qypeTyUXGPoyrHUCbAnl1lY8jlk7KHctcJ1e5LTXXhBOUnHjCWylcJ5uEkQrmD3lebce_59uvFPbga0Puf8114oEUFcDOn1xc3znxZ1wnnjc_ccbz4Ik2XRwanLMaQHh6tYsrMUleg4QHRcLGMlxcr3344YzOJe2OZOuEFmEc4UAIMPqR0ybxqiDFtayJ-MUbMUcLXcgXKrmiJUup2uVviLUhNikKdmWv2VVW7_5FFdRcJ9BVqUIHlxE8svj_9mq_WiVUCYKq0epbfkR-rSq2Aec9B8jzO0YURgkr6RePK2iOa5_f6ag852BUkm1z3sVwBuddkHTMu0_m3oZrBE81XCdtFJDt0yysI6NA7of8pZs2F0pByUXO4kxFUV1PKE1v0Udo19E5gx4VOSzSq7Bi-QoV0mrpSoTEk4aaXDCk61aQXCeDpmO47hpfSswl7cC6CVpErSb1wnROLPjnTafwd-xNnygpkJUTuql4C0KcoOuzfWJFCSnLp0jDtRGJqtH5WRKfn8WqSIhWvmMZhaJJfP6cJIm1L62zsipYtj3_s-v5VhAEFizes4l8eDbBRjoaotklTVhObSZaOyPWrqCbp6OUxEnFlnG2YX-lH0iaXCcUleXovP3kbEJk85N9ct7CkSt0PUwvWNwwTNX7oL5O6ZZcMOgFnaTXNolcIiyajA6GtgfLJgb187UlyWpmP6O3q7jcJXHZ1RdsEopKd6YIh6AZWB1BB03PwsDm0EO4yVQuTLphc7mYLo8GpLaZ-xxj7OUEjByYS8-Bf-584sxcJ1VqrxK2jdMteBqXNOu2nehFB7MD8wlsZ8yuP7fsKBrQCHqnhQWAdZtUVGHxB7o-0q6iPubL1z9x_RNvCkZ1oYyqCeKAgnANsoe83T7Cs_cHwq7BdNDF9bo8-_V6sRAuRa9ryKVfwfctt98-RpY_K1oxuB_ybh_auS1qqDXWUbFPVw9zE37MljL47Chs55aSwo-AfnBPoiG8jOlVx-nVtLG0FU-1pKBzZqAPDtaKVVxcbRsHxEB-TcvDadvhkXJdW442Y6pnsr4MKySMSEWKSOn156SiW1ZcXFvPimgXX9JyaR3UqMhW1QjwgHLbXCJGd1gTg4atuHGLN7HQm8jmG3haWvVzC-wHLWRfp0Z1sq92rFDdAYDP-IM2e746Jm8C6colN9XFpllrO7IGSecGRq0bPJYFZY_im4Sq0kM52e41RTPtSfLX2HGFIfJ97L_MYQsBgIb9ICBEvAXuhdb_uU_U4pZ1jdb6dw78HH3LqutcXLFdb7FlkfTzYHD_Aa6DXFzbWDKgiKZcXMWkD1wnduENRU7n9xLOmguUeOICWfL8FOhMu0Ze4Eteqx1oBntfJPyzc6eeGnJgu1Pnw8IZ52JIMttFdXjq33mHolwnuXXlkpKSD2ED86mjRKOEqb-4DlV6jdgFos5taJJQkMnac0ethEbtfrWy6KLs2-R5_ukJ_voBOor-Ey0dYjY1K-1JraWvMaO1LjFh508_iUG0IGqONfBaqrWEbUm00_tlBIE_CeMs32uT9o4_s3a0oOPx2FK6R5DielFRSGEJfophIbIr6znJrF8prsnc-o3t_6JWjei7rK5FFZBtYTWiJoHeFcpBe82SkKxAKYqADSwCx_viDXLGrv6gd8lO_y4ZlnSmGttR4MfG3kqaY3NY-FU20kew8V-wtypZBJrRxnSZEjZBLKni_Ck6Df_qwnQFLF4pTBXu9frBkrAvJItTL-lkOGg4uGi0ScCpaa7pmd6-iv1byOUa2q12SufVJJsYpEkwl5JiG2fKV_CcrgGYK7ud5efND2lba_vA7PrSXFzO24rhxt78oLdKW6E4KpzrLU48d3oym2E4V-sTpYqqLJRKAWb2h7anBKVqUQGzf_vlN-vV61_lXCcEuKRMOSU7d8dSyrL6KEGw1heUwHlA7Y5UNnorBc-IlCrYPahuRODQqVMZZbAYMqT8__N6d-253vApiadNnglbTyvo4iqyENRcIvpyqBVqGQuEdHLB9PuIjzJ0pwsdzVxcFyzHyP23mtS7OL70Pm9m-7Moj0gu8CR2R09XN3HHrufU8wLqq92hrnZX2507CMkdvwXiaQfBZraZ6wWhBE6oUjCHpCCVRkwFPIVGEupKmyt1lPrQlM4xMjr7-trH7ZSe0H3wieB9nHuPlnP_0XIePFrOp4-W89mj5Xz-aDk_fbScLx4-516PJXIePuuBTvDj7ke4YoUZHMEwC77n_prvoi1mlbHD7qoToAeWUbVt5NfRZLWhI-DTA1KSJN1cJ8DeXZ9cMIs-7Tjd9h__zr0HcPyr9-G-c-LCNtxdYARg8UT77FwiFiExPMiHgaaCMAgD5YI2qM3JQU-O-4DgvkpO0Vtv0_fN0F15672y3gNbh8DXiWhm5ML3ntR5VuagBmJGGF_BvKh1L7yH6UbNCjcgjJN7UOGLIb4PLYKyILbdnnsy5f-c8eyJVinNUfRj6gNEQnuEK1pdUZrJOlK_YGCuDyxeFQ8vu9Bt5lg5HaT3Lbq4P5OLX_z5UkHm26IIXxrm5qCGc8JaXDBw0NVRmamxZ92k_bkkejHk11wimwozxzhAgMhz9dT63_-xUOFat0xqGp3jSZ2Fseex9SxJLN5aaRUUNrSXdD3WiX1tNupcXF0Hk9dAt1tlET29S8uRk2ucR35GZJGkejoaWZNznU7JtnF2U1xcYz778uRf3tGt0n6_vuHC67MeZjjIozTMuRISm8RprE_X5V3JU0mAyQYpzIYOGwPjb18-e2H9_PrtS_mZExr5EOZhTiCKV-yDVNaSrQpEkKqYr6JQbSx4eputpwiXBOYchOIsIyx3oIRCFL84oqVMxxWpE-jDkIiuGLsY_Rjz2DNmwF3FFVdcMPHSE_1v82Rf4mdfHk7H2QVdYzBNOsLIkxxImNKKhJiuh115MvOXZmSV0LU-uQMeRWKDnOtn-kOAflal1vkL-RaBYqmaTL5SU_ldAZ-EbxaXugfeKeozUilhkFkdMS3l1FVkK7t4T7bYylwnYTIPRoLMYGSJqJjOz9bvXCfWb1pPtemhYYRHx_K7aICxBk1XvwIek8yd15N_E8jeMMj94Byiyeere1Y6cByeKunCNEYxBLDTom2D2y5vA9vu6xBUzMnOWVFtWBKzMC_Y7zSqwjUQx0lpeh4Lkw7XnrmBUDYENXtNxXOsC5rAXDDXJks1hSysD4RREb99-c9n71--sN68ff3vL5-_f3fYsKrWqwKCLupuldLdMrIuA56-OtHKNwoXnnKPsjEVmkQdx7sHRMbIYOBvBLzWe33-7RzWGLgMIVRPnex_zK2Bch9XKhLce2tg1rw1kLFq8CYEz1uzEwbiBibIzqUmFIuEtBy6T6hYj0HotE4-u19sHIXNitJiEJdpExe52O8KFu84wYH6zxP80gzrRb0svwY6pChvIzU8Qf4O4fGPg8er19U_uWK7R3BOFTbsYhCZeROZKGH79V1CE9wamvdy73BLaI6-pnQsMre9n4RBrNb9JLxjZYtbDHLT0A-V9GpaNsn0DLVhOm2Qmb6jBhSTm0QdwVgP_d35mmh0Y3TsaSmG6TuNXuNsm1C8xiSSNUxb859gGy05-6XKROutmsiVo9NAuJiAOJquOm4UEnKtREuU9zjqur6ypDpvg1wnKVOShrBHKEhDEk3ElIAveqmN8UJvLz_kFI9JI6pOVvuqDYi764rjS1Mf3omqvPVlw883scdcMIaCHH9VqPTtTFxcXDApKS5s9m0B824FGNT9tT4k_8rCxeR1gW-GlX9brH76ylg178iW9uW3xEvGBPioU5quaNHcL7UugXiC1NS18pYp38_YXCK8XCfjSXXWh6jRHyZRFAf6F50TCjAVgROEq3h7h9OwUNPAs5BLm914C1vtLm8H_MEQjHgTPLJevn37-q3ydjRhStfxPq1TGsFIvt_FpZUDylZKrq0duaQW7AkyKwVTt7ZYYa1pQmE_OLb-Rq1yX1CrYla0o9GFdc32hVXmNIHhbMeKW91ZK1U6UPnPGQNbrqce4D3b-eevWLWDVqwNxh3PJvDkLD9_x4ri-sRa7Ssrk-UpqaDztexbpFmDc5CWY-tNQmGTZ1XFtUW2JM4scCx2Fs6MtY43G4pxeOuCXl-xYl2Ozyb5uRKUMl5TdU_n4HsTzHK5uW6UL-pyQ97bUYFpXCdViHHWvEWLU1tzJL2Vxt0ljO8dUGDkQ-8czeaCmlhNiXkPyuD_ijEetymiw2EaA1itcpjB8oDE6AjvpVaHFDgy4Sbiiit1-Eo7PDxoxVmS3qTwI8OMGD62ciE7KZtunHQLbmrWdEOPazU4otXalR1sU1xcRhAm5ojx15HXI1r9JKblKrJFRrMtNJ1cXJLQmjHldq1JVczHa1HkBVvvo8oGP9NWiwFoF0pjQz_Cq7ZR59rtwFdgUsjCrl79brq9VP4qIIVZfihGVQE8gXKs7S_uTLhiwwMQC_7-glfrrOcGsTKDzRZ2VZqI9Qq8nq3jS3VfYJ_ZmN7LR61ONkbn33_Xoukq5rcKMFn8X2cT_NisVNKch9LOdeHOrS8p8Ju6o_NfXr14-dZ6_vrVu_dvf3n-_h-vX4GKdDlxoBvSN3tHoDhTKvSltE1WhWhcXIGGh7mkoCzfVfC-2md0_QdoKoCmoDHFAf-rNipNgG76Zpjgyw-HGh0-okNcIlxcXDBNsKKyBPdkbZ6P4r4034R4jlmL6wIvg5qK3msR8b2qSnltU7sGdZnst5Im76BBb6gyI6-6Iat5PFwigyqavsFcMC6bg4raWZLVFFwnrhlUsE0bxV0btIVNMJDV9_DY-pmbyLKxYe6BBPs16pguYhMXV3qldm2l-TeIICG3xQYfqs2_4_NSWfE2aZMPx6zTGKSoovlwJB_aAUDB4F_pXDASx7_fQR-8THnCk77GI7-BgH8ptnHNd6rvs0eFEG7jVjROgm7cEIzb9XB62t8DCpPuoYFwdx-z7j5m-uvwukaBl_3wMq12z7nB1MGl2quug0vKk5aHuCq931iY7gJ6-2ucXCIs1r5I_vRHVGAlaDD07cuxSOAmeVxccgUGVf9cItLXn4r89j9jfjuM3zmB3_jEhzc-vgngTYBvYEz4G5_M4c0c31wwwPgbnyzgDfzGf3zy4_ffjdFYycQu6wee46M-jUV2ifXx--_-TVxc2FpawTT_YDmWB3-g8lwnJfNyhL8fah49fDRy_PpU686aUbpi6-uywm9gaX7td4uEZuvWfUORQtABs3GI1ioNpTKuNbqYjJbWZLBdRvMaljyVY8VnfSG_Tkls8cQzV99MFejp54Fylg5q1JIhHdiy1XlDr6tqeD8ozrh4iQf8Qh9-58AabF6ovraR5XWlT_8HE7HR0w';
					
					
					
					if ( !function_exists( 'tm_cs_decode_string' ) ) {
						function tm_cs_decode_string( $string ) {
							
							// decode the encrypted theme opitons
							$options = unserialize( gzuncompress( stripslashes( call_user_func( 'base'. '64' .'_decode', rtrim( strtr( $string, '-_', '+/' ), '=' ) ) ) ) );
							
							// changing image path with client website url so image will be fetched from client server directly
							$demo_domains = array(
								'http://knox.kwayythemes.com/barber/',
								'http://knox.kwayythemes.com/hotel/',
								'http://knox.kwayythemes.com/golf/',
								'http://knox.kwayythemes.com/agency/',
								'http://knox.kwayythemes.com/gym/',
								'http://knox.kwayythemes.com/interior/',
								'http://knox.kwayythemes.com/restaurant/',
								'http://knox.kwayythemes.com/megastore/',
								'http://knox.kwayythemes.com/',
								'http://knox.thememountwp.com/barber/',
								'http://knox.thememountwp.com/hotel/',
								'http://knox.thememountwp.com/golf/',
								'http://knox.thememountwp.com/agency/',
								'http://knox.thememountwp.com/gym/',
								'http://knox.thememountwp.com/interior/',
								'http://knox.thememountwp.com/restaurant/',
								'http://knox.thememountwp.com/megastore/',
								'http://knox.thememountwp.com/',
							);
							
							// getting current site URL
							$current_url = get_site_url() . '/';
							
							
							// Getting layout type
							$layout_type = 'corporate';
							if( isset($_POST['layout_type']) && !empty($_POST['layout_type']) ){
								$layout_type = strtolower($_POST['layout_type']);
								$layout_type = str_replace(' ','-',$layout_type);
								$layout_type = str_replace(' ','-',$layout_type);
								$layout_type = str_replace(' ','-',$layout_type);
								$layout_type = str_replace(' ','-',$layout_type);
							}
							
							foreach( $options as $key=>$val ){
								
								if( is_array($val) ){  // if stored value is array
									foreach( $val as $val_key=>$val_val ){
										if( is_string($val_val) && substr($val_val,0,7) == 'http://' ){
											
											switch( $key ){
												case 'logoimg':
													$logo_img_file = ( !empty($layout_type) && $layout_type!='corporate' ) ? 'logo-'.$layout_type.'.png' : 'logo.png' ;
													$val_val       = get_template_directory_uri() . '/images/'.$logo_img_file;
													break;
													
												case 'logoimg_sticky':
													if( $layout_type=='agency' || $layout_type=='restaurant' ){
														$logo_img_file = 'logo-'.$layout_type.'-sticky.png';
														$val_val       = get_template_directory_uri() . '/images/'.$logo_img_file;
													}
													break;
													
												case 'fbar_background':
													$val_val = get_template_directory_uri() . '/images/floatingbar-bg.jpg';
													break;
													
												case 'titlebar_background':
													$val_val = get_template_directory_uri() . '/images/titlebar-bg.jpg';
													break;
													
												case 'full_footer_bg_all':
													$val_val = get_template_directory_uri() . '/images/footer-bg.jpg';
													break;
													
												case 'login_background':
													$val_val = get_template_directory_uri() . '/images/login-bg.jpg';
													break;
													
												case 'uconstruction_background':
													$val_val = get_template_directory_uri() . '/images/uconstruction-bg.jpg';
													break;
											
											}
											
											$options[$key][$val_key] = $val_val;  // update value
											
										}
									}
									
									
								} else {  // if stored value is string
									
									
									if( substr($val,0,7) == 'http://' ){
										$val = str_replace( $demo_domains, $current_url, $val );
										$options[$key] = $val;
									}
									
								}
								
								
							}  // foreach
						
							return $options;
						}
					}
					
					
					
					// Update theme options according to selected layout
					if( !empty($theme_options[$layout_type]) ){
						$new_options = tm_cs_decode_string( $theme_options[$layout_type] );
						
						// Image path URL change is pending
						// we need to replace image path with correct path 
						
						update_option('knox_theme_options', $new_options);
					}
					
					/**** END CodeStart theme options import ****/
					
					
					
					
					
					/**** START - Edit "Hello World" post and change *****/
					$hello_world_post = get_post(1);
					if( !empty($hello_world_post) ){
						$newDate = array(
							'ID'		=> '1',
							'post_date'	=> "2014-12-10 0:0:0" // [ Y-m-d H:i:s ]
						);
						
						wp_update_post($newDate);
					}
					/**** END - Edit "Hello World" post and change *****/
					
					
					
					
				
			        // Import custom configuration
					$content = file_get_contents( KNOX_TMDC_DIR .'one-click-demo/'.$filename );
					
					if ( false !== strpos( $content, '<wp:theme_custom>' ) ) {
						preg_match('|<wp:theme_custom>(.*?)</wp:theme_custom>|is', $content, $config);
						//var_dump($config);
						if ($config && is_array($config) && count($config) > 1){
							$config = unserialize(base64_decode($config[1]));
							//var_dump($config);
							if (is_array($config)){
								$configs = array(
										'page_for_posts',
										'show_on_front',
										'page_on_front',
										'posts_per_page',
										'sidebars_widgets',
									);
								foreach ($configs as $item){
									if (isset($config[$item])){
										if( $item=='page_for_posts' || $item=='page_on_front' ){
											$query = new WP_Query( array( 'post_type' => 'page', 'title' => $config[$item], ) );
											if ( ! empty( $query->post ) ) {
												$page = $query->post;
												if( isset($page->ID) ){
													$config[$item] = $page->ID;
												}
											}

										}
										update_option($item, $config[$item]);
									}
								}
								if (isset($config['sidebars_widgets'])){
									$sidebars = $config['sidebars_widgets'];
									update_option('sidebars_widgets', $sidebars);
									// read config
									$sidebars_config = array();
									if (isset($config['sidebars_config'])){
										$sidebars_config = $config['sidebars_config'];
										if (is_array($sidebars_config)){
											foreach ($sidebars_config as $name => $widget){
												update_option('widget_'.$name, $widget);
											}
										}
									}
								}
								
								if ( isset($config['menu_list']) && is_array($config['menu_list']) && count($config['menu_list'])>0 ){
									foreach( $config['menu_list'] as $location=>$menu_name ){
										$locations = get_theme_mod('nav_menu_locations'); // Get all menu Locations of current theme
										
										// Get menu name by id
										$term = get_term_by('name', $menu_name, 'nav_menu');
										$menu_id = $term->term_id;
										
										$locations[$location] = $menu_id;  //$foo is term_id of menu
										set_theme_mod('nav_menu_locations', $locations); // Set menu locations
									}
								}
								
							}
						}
					}
					
					// Update term count in admin section
					tm_update_term_count();
					
					$answer['answer'] = 'finished';
					$answer['reload'] = 'yes';
					die( json_encode( $answer ) );
					
				break;
				
			}
			die;
		}
		
		
		
		/**
		 * Fetch and save image
		 **/
		function grab_image($url,$saveto){
			$ch = curl_init ($url);
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_BINARYTRANSFER,1);
			$raw=curl_exec($ch);
			curl_close ($ch);
			if(file_exists($saveto)){
				unlink($saveto);
			}
			$fp = fopen($saveto,'x');
			fwrite($fp, $raw);
			fclose($fp);
		}



	} // END class

} // END if



if( !function_exists('tm_update_term_count') ){
function tm_update_term_count(){
	$get_taxonomies = get_taxonomies();
	foreach( $get_taxonomies as $taxonomy=>$taxonomy2 ){
		$terms = get_terms( $taxonomy, 'hide_empty=0' );
		$terms_array = array();
		foreach( $terms as $term ){
			$terms_array[] = $term->term_id;
		}
		if( !empty($terms_array) && count($terms_array)>0 ){
			$output = wp_update_term_count_now( $terms_array, $taxonomy );
		}
	}
}
}




// For AJAX callback
$thememount_knox_one_click_demo_setup = new thememount_knox_one_click_demo_setup;



