<?php if ( ! defined( 'ABSPATH' ) ) { die; } // Cannot access pages directly.
/**
 *
 * Field: Padding
 *
 * @since 1.0.0
 * @version 1.0.0
 *
 */
class CSFramework_Option_thememount_one_click_demo_content extends CSFramework_Options {

  public function __construct( $field, $value = '', $unique = '' ) {
    parent::__construct( $field, $value, $unique );
  }

  public function output(){

    echo wp_kses( $this->element_before(),
		array(
			'div' => array(
				'class' => array(),
				'id'    => array(),
			),
			'a' => array(
				'href'  => array(),
				'title' => array(),
				'class' => array()
			),
			'br'     => array(),
			'em'     => array(),
			'strong' => array(),
			'span'   => array(
				'class'  => array(),
			),
			'ol'     => array(),
			'ul'     => array(
				'class'  => array(),
			),
			'li'     => array(
				'class'  => array(),
			),
		)
	);

	$value        = $this->element_value();
   
   
   
   wp_enqueue_style(
		'tm-one-click-demo-setup',
		get_template_directory_uri() . '/cs-framework-override/fields/thememount_one_click_demo_content/thememount_one_click_demo_content.css',
		time(),
		true
	);
   wp_enqueue_script(
		'tm-one-click-demo-setup',
		get_template_directory_uri() . '/cs-framework-override/fields/thememount_one_click_demo_content/thememount_one_click_demo_content.js',
		array( 'jquery' ),
		time(),
		true
	);
   
   
   
   
   
	// CONTENT START
	$error           = array();
	$button_disabled = "";
	
	// checking if "Knox Demo Content Setup" plugin is installed
	if( class_exists('thememount_knox_one_click_demo_setup') ){
		$button_disabled = "";
	} else {
		$button_disabled = "disabled";
		$error[]         = 'The "Knox Demo Content Setup" plugin is not installed or activated. This plugin is required to Import Demo Content.';
	}
	
	// checking if "Contact Form 7" plugin is installed
	if( !defined('WPCF7_VERSION') ){
		$button_disabled = "disabled";
		$error[]         = 'The "Contact Form 7" plugin is not installed or activated. This plugin is required to Import Demo Content. So please install it.';
	}
	
	
	
	?>

	<div class="thememount-one-click-demo-content-wrapper">
		
		<?php if( !empty($_GET['tmdemosuccess']) && $_GET['tmdemosuccess']=='yes' ) : ?>
		<div class="tm-demo-setup-success-message">
			<i class="fa fa-check"></i> &nbsp; 
			<?php esc_attr_e('Demo setup done successfully! Now you can start to edit your site', 'knox'); ?>
			
			<script style="text/javascript">
				var currurl = window.location.href;
				currurl = currurl.replace('&tmdemosuccess=yes', '');
				console.log(currurl);
				window.history.pushState( {urlPath:currurl} , 'Knox Options ‹ Knox — WordPress', currurl );
			</script>
		</div>
		<?php endif; ?>
		
		<input type="button" class="button button-primary" id="thememount_one_click_demo_content_btn" value="Demo Content Setup" />
		
		
		<div id="import-demo-data-results-wrapper" style="display:none;">
		
			<?php if( count($error)>0 ){ ?>
				<div class="alert-info tm-one-click-error-message">
					<h4><?php esc_attr_e( 'Please correct the errors given below:', 'knox' ) ?></h4>
					<ul>
					<?php
					foreach( $error as $line ){
						echo '<li>' . sprintf( esc_attr__('%s', 'knox' ) , $line ) . '</li>';
					}
					?>
					</ul>
					<a href="<?php echo esc_url( admin_url( 'themes.php?page=tgmpa-install-plugins' ) ) ?>"><?php esc_attr_e('Click here to install the plugin(s)', 'knox' ); ?></a> &nbsp; 
					<a href="#" class="tm-one-click-error-close"><?php esc_attr_e('Close', 'knox' ); ?></a>
				</div>
			
			<?php } else { ?>
			
		
			<div id="import-demo-data-results">
				
				<div class="import-demo-data-text-w">
				
					<div class="import-demo-data-layout">
						<h3>Select demo data type  <small>(select below)</small>: </h3>
						
						<div class="tm-import-demo-left">
							<div class="tm-import-demo-left-inner">
						
								<select id="import-layout-type" name="import-layout-type">
									<option value="Corporate">Corporate</option>
									<option value="Barber">Barber</option>
									<option value="Hotels">Hotels</option>
									<option value="Golf">Golf</option>
									<option value="Agency">Agency</option>
									<option value="Gym">Gym</option>
									<option value="Interior">Interior</option>
									<option value="restaurant">Restaurant</option>
									<option value="megastore">Megastore</option>
								</select>
								
								<br>
								<br>
								<hr>

								
								<div class="import-demo-data-text">
								
									<strong><?php esc_attr_e('NOTE:', 'knox'); ?></strong>
									<?php esc_attr_e('This process may overwrite your existing content or settings. So please do this on fresh WordPress setup only.', 'knox'); ?>
									<br /><br />
									<?php esc_attr_e('Also if you already included demo data than this will add multiple menu links and you need to remove the repeated menu items by going to "Admin > Appearance > menus" section.', 'knox'); ?>
									
								</div>

								
							</div>
						</div>
						
						<div class="tm-import-demo-right">
							<!-- Multi purpose -->
							<span class="import-demo-thumb-w import-demo-thumb-corporate">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-corporate.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							<!-- Barber -->
							<span class="import-demo-thumb-w import-demo-thumb-barber" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/barber/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-barber.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							<!-- Hotels -->
							<span class="import-demo-thumb-w import-demo-thumb-hotels" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/hotel/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-hotels.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							<!-- Golf -->
							<span class="import-demo-thumb-w import-demo-thumb-golf" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/golf/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-golf.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							<!-- Agency -->
							<span class="import-demo-thumb-w import-demo-thumb-agency" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/agency/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-agency.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							<!-- Gym -->
							<span class="import-demo-thumb-w import-demo-thumb-gym" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/gym/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-gym.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							<!-- Interior -->
							<span class="import-demo-thumb-w import-demo-thumb-interior" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/interior/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-interior.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							
							<!-- Restaurant -->
							<span class="import-demo-thumb-w import-demo-thumb-restaurant" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/restaurant/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-restaurant.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							
							<!-- MegaStore -->
							<span class="import-demo-thumb-w import-demo-thumb-megastore" style="display:none;">
								<div class="tm-import-demo-preview-text">Preview:</div>
								<a href="http://knox.thememountwp.com/megastore/" target="_blank">
									<img src="<?php echo get_template_directory_uri() ?>/cs-framework-override/fields/thememount_one_click_demo_content/layout-megastore.png">
									<span class="tm-import-demo-link-text">View demo online</span>
								</a>
							</span>
							
							
						</div>
						
						<div class="clear clr"></div>
						
						<!-- <input type="hidden" id="import-layout-type" name="import-layout-type" value="Multi Biz" /> -->
						
					</div>
				
					
					<br /><br />
					<input type="button" class="button button-primary <?php echo esc_attr($this->field['id']); ?>" id="thememount_one_click_demo_content" value="<?php esc_attr_e('I agree, continue demo content setup', 'knox'); ?>" /> &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
					<a href="#" class="tm-one-click-error-close"><?php esc_attr_e('Cancel', 'knox' ); ?></a>
				</div>
			
			</div>
			
			<div class="clear"></div>
			
			<?php }; ?>
			
		</div>
		
	<div class="clear"></div>
	
	</div><!-- .thememount-one-click-demo-content-wrapper -->
		
   <?php
   
   // CONTENT END
   
   
	
	
	
	
	
	
    echo wp_kses( $this->element_after(),
		array(
			'div' => array(
				'class' => array(),
				'id'    => array(),
			),
			'a' => array(
				'href'  => array(),
				'title' => array(),
				'class' => array()
			),
			'br'     => array(),
			'em'     => array(),
			'strong' => array(),
			'span'   => array(
				'class'  => array(),
			),
			'ol'     => array(),
			'ul'     => array(
				'class'  => array(),
			),
			'li'     => array(
				'class'  => array(),
			),
		)
	);

  }

}