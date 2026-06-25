<?php
global $knox_theme_options;

$search_input = ( !empty($knox_theme_options['search_input']) ) ? esc_attr($knox_theme_options['search_input']) :  esc_attr_x("WRITE SEARCH WORD...", 'Search placeholder word', 'knox');

$searchform_title = ( !empty($knox_theme_options['searchform_title']) ) ? esc_attr($knox_theme_options['searchform_title']) :  esc_attr_x("Hi, How Can We Help You?", 'Search form title word', 'knox');

if( !empty( $knox_theme_options['header_search'] ) && $knox_theme_options['header_search'] == true ){

?>

<div class="tm-search-overlay">
<div class="tm-search-outer">
<div class="tm-form-title"><?php echo esc_attr($searchform_title); ?></div>
	<form method="get" class="tm-site-searchform" action="<?php echo esc_url( home_url() ); ?>">
		<input type="search" class="field searchform-s" name="s" placeholder="<?php echo esc_attr($search_input); ?>" />
		<button type="submit"><span class="tm-knox-icon-search"></span></button>
	</form>
</div>
</div>
<?php } ?>