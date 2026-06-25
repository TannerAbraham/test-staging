jQuery( document ).ready(function($) {
	
	
	
	// Demo content thumbnail click event
	/*jQuery( 'a.import-demo-thumb' ).click(function() {
		jQuery('.import-demo-data-layout a').removeClass('import-demo-thumb-active');
		jQuery(this).addClass('import-demo-thumb-active');
		var layout = jQuery(this).data('layout');
		jQuery( 'input#import-layout-type' ).val(layout);
		return false;
	});*/
	
	
	// On change the dropdown to select the demo client like to import 
	jQuery( "#import-layout-type" ).change(function() {
		var selected = jQuery(this).val().toLowerCase().replace(' ', '-');
		jQuery('.import-demo-thumb-w').css('display','none');
		jQuery( '.import-demo-thumb-'+selected ).css('display','inline-block');
	});
	
	
	jQuery('.thememount-one-click-demo-content-wrapper').each(function(){
		
		var thisWrapper = jQuery(this);
		
		jQuery( '#thememount_one_click_demo_content_btn, .tm-one-click-error-close', thisWrapper ).click(function() {
			
			console.log('clicked');
			
			if( !jQuery(this).hasClass('disabled') ){
				
				if( jQuery( '#import-demo-data-results-wrapper', thisWrapper ).css('display') == 'none' ){
					console.log('slide down');
					jQuery( '#import-demo-data-results-wrapper', thisWrapper ).slideDown();
					jQuery( '#thememount_one_click_demo_content_btn', thisWrapper ).addClass('disabled');
					
				} else {
					console.log('slide up');
					jQuery( '#import-demo-data-results-wrapper', thisWrapper ).slideUp();
					jQuery( '#thememount_one_click_demo_content_btn', thisWrapper ).removeClass('disabled');
				}
				
			}
			
			return false;
		});
		
		
		
		
		
		
		/*** Ajax process ***/
		jQuery('#thememount_one_click_demo_content').click(function() {
			
			if( $(this).attr('disabled') == 'disabled' ) {
				return false;
			}
			
			$(this).attr('disabled', 'disabled');
			$('#import-layout-type').prop('disabled', 'disabled');
			
			var button = $(this);
			var resultDiv = $('.import-demo-data-text');
			
			resultDiv.addClass('thememount-import-demo-progress'); /* Adding loader class */
			
			// Layout Type
			var layout_type		 = '';
			var layout_type_name = '';
			if( jQuery('#import-layout-type').length>0 && jQuery('#import-layout-type').val()!='' ){
				layout_type_name = jQuery('#import-layout-type').val();
				layout_type		 = jQuery('#import-layout-type').val().toLowerCase().replace(' ', '-');
			}
			
		
			$.ajax({
				url: ajaxurl,
				type: "POST",
				dataType: "json",
				data: {
					'action'		: 'knox_install_demo_data',
					'layout_type'	: layout_type,
					'subaction'		: 'start'
				},
				beforeSend: function() {
					//resultDiv.html('<p id="install-demo-data-started">' + knoxVars.strInstallingDemoData + '</p>').show().removeClass('error');
					resultDiv.html('<p id="install-demo-data-started">Starting <strong>'+layout_type_name+'</strong> Demo Content Setup</p>').show().removeClass('error');
				},
				success: function( result ) {
					function demoInstallerStep( result ) {
						
						if( result != null && typeof( result ) == 'object' ) {
						
							if( result.answer == 'ok' ) {
							
								resultDiv.append('<p>' + result.message + '</p>');
								
								/*** Extra data for next processing ***/
								var missing_menu_items = '';
								if( typeof result.missing_menu_items != "undefined" ){
									missing_menu_items = result.missing_menu_items;
								}
								
								var processed_terms = '';
								if( typeof result.processed_terms != "undefined" ){
									processed_terms = result.processed_terms;
								}
								
								var processed_posts = '';
								if( typeof result.processed_posts != "undefined" ){
									processed_posts = result.processed_posts;
								}
								
								var processed_menu_items = '';
								if( typeof result.processed_menu_items != "undefined" ){
									processed_menu_items = result.processed_menu_items;
								}
								
								var menu_item_orphans = '';
								if( typeof result.menu_item_orphans != "undefined" ){
									menu_item_orphans = result.menu_item_orphans;
								}
								
								var url_remap = '';
								if( typeof result.url_remap != "undefined" ){
									url_remap = result.url_remap;
								}
								
								var featured_images = '';
								if( typeof result.featured_images != "undefined" ){
									featured_images = result.featured_images;
								}
								/***********************************/
								
								
								
								
								$.ajax({
									url: ajaxurl,
									type: "POST",
									dataType: "json",
									data: {
										'action'		: 'knox_install_demo_data',
										'layout_type'	: layout_type,
										'subaction'		: result.next_subaction,
										'data'			: result.data,
										'missing_menu_items'   : result.missing_menu_items,
										'processed_terms'      : result.processed_terms,
										'processed_posts'      : result.processed_posts,
										'processed_menu_items' : result.processed_menu_items,
										'menu_item_orphans'    : result.menu_item_orphans,
										'url_remap'            : result.url_remap,
										'featured_images'      : featured_images
									},
									success: function( result ) {
										demoInstallerStep( result );
									},
									error: function(request, status, error) {
										//resultDiv.html( '<p><strong style="color: red">' + knoxVars.strError + ": " + request.status + '</p>' );
										resultDiv.html( '<p><strong style="color: red"> Error: ' + request.status + '</p>' );
										button.removeAttr('disabled');
									}
								});
							
							}
						
							if( result.answer == 'finished' ) {
								//$('#install-demo-data-started').remove();
								
								
								if( result.reload == 'yes' ){
									resultDiv.append('<p><strong>All finished :) ... Please wait while we are saving the settings... </strong></p>');
									//location.reload();
									window.location = window.location.href + '&tmdemosuccess=yes';
								} else {
									resultDiv.append('<p><strong>All finished... Enjoy :)</strong></p>');
								}
								
								//button.removeAttr('disabled');
							}
						
						} else {
						
							resultDiv.append( '<p><strong style="color: red">' + knoxVars.strError + ":</strong> " + knoxVars.strWrongServerAnswer + '</p>' ).addClass('error');
							button.removeAttr('disabled');
							$('#install-demo-data-started').remove();
							
						}
						
					}

					demoInstallerStep( result );
			
				},
				error: function(request, status, error) {
					//resultDiv.html( '<p><strong style="color: red">' + knoxVars.strError + ": " + request.status + '</p>' );
					resultDiv.html( '<p><strong style="color: red">: ERROR ' + request.status + '</p>' );
					button.removeAttr('disabled');
				}
			});
			
			return false;
		

		});
		
		
		
	});
	
	
}); // document.ready END