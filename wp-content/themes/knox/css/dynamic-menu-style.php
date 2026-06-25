.headerlogo,
.tm-header-icon, 
.tm-header-text-area,
.thememount-fbar-btn{
    height: <?php echo esc_html($header_height); ?>px;
    line-height: <?php echo esc_html($header_height); ?>px !important;
}


/**
* Responsive Menu
* ----------------------------------------------------------------------------
*/
@media (max-width: <?php echo esc_html($breakpoint); ?>px){
	.tm-header-style-classic2 .headerlogo{
		height: <?php echo esc_html($header_height); ?>px;
		line-height: <?php echo esc_html($header_height); ?>px !important;
	}
	.tm-header-style-classic2 #tm-stickable-header-w {
		height: <?php echo esc_html($header_height); ?>px !important;
	}
	.header-classic-vertical .thememount-slider-wrapper .rev_slider li.tp-revslider-slidesli {
		left: initial !important;
	}
	/* Responsive Header bg color */
	<?php if( !empty($responsive_header_bg_custom_color) ) : ?>
	.tm-header-overlay #site-header.site-header.tm-bgcolor-custom{
		background-color: <?php echo esc_html($responsive_header_bg_custom_color); ?> !important;
	}
	<?php endif; ?> 
    #site-header-menu #site-navigation .menu-toggle,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap .mega-menu-toggle {
    	top: <?php echo esc_html(ceil($header_height/2)-20); ?>px;
        display: block;
        position: absolute; 
        left: 0;       
        width: 40px;       
        background: none;
        z-index: 1;
        outline: none;
        padding: 0;
    }    
    .tm-header-invert #site-header-menu #site-navigation .menu-toggle,
    .tm-header-invert .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap .mega-menu-toggle {
        right: 0; 
        left: auto;
    }    
    .tm-header-invert .tm-header-icons {
        left: 0;
        right: auto;
    }    
    #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-right{
        float: none;
    }    
    #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1 {
        display: inline-block;
        width: 4rem;
        height: 1px;
        background: #ecf0f1;
        border-radius: 0.28571rem;
        transition: 0.3s;
        position: relative;
    }
	#site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:before,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before {
        top: 1rem;
    }
    #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:after,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after {
        top: -1rem;
    }    
    #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:before, 
    #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:after,
    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after {
        display: inline-block;
        width: 4rem;
        height: 1px;
        background: #ecf0f1;
        border-radius: 0.28571rem;
        transition: 0.3s;
        position: absolute;
        left: 0;
        content: '';
        -webkit-transform-origin: 0.28571rem center;
        transform-origin: 0.28571rem center;
        margin: 0;
    }
    #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars,    	
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1 {
        background: transparent;
    }    
    #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars:before,
    #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars:after,
    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1:before, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1:after {
        -webkit-transform-origin: 50% 50%;
        transform-origin: 50% 50%;
        top: 0;
        width: 4rem;
    }    
    #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars:before,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1:before {
        -webkit-transform: rotate3d(0, 0, 1, 45deg);
        transform: rotate3d(0, 0, 1, 45deg);
    }
    #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars:after,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1:after {
        -webkit-transform: rotate3d(0, 0, 1, -45deg);
        transform: rotate3d(0, 0, 1, -45deg);
    }	
	
	
	/*** Header Section ***/
	.site-header-main.tm-wrap{
		margin: 0 30px;
		width: auto;
		display: block;
	}	
	.site-header-main.tm-wrap .tm-wrap-cell {
		display: block;		
	}	
    .tm-header-icon{
        padding-right: 0px;
        padding-left: 20px;
        position: relative;
    } 
    .site-title{
        width: inherit;
        margin: 0 auto;
    }   	
    /*** Navigation ***/
    .main-navigation {
    	clear: both;
    }    
   	.site-branding,
    #site-header-menu #site-navigation li.mega-menu-megamenu > ul.mega-sub-menu,
    #site-header-menu #site-navigation div.mega-menu-wrap,
	.menu-tm-main-menu-container,
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-flyout ul.mega-sub-menu,
	#site-header-menu {
		float: none;	
    }      
	
    /*** Responsive Menu ***/    
    .righticon{
        position: absolute;
        right: 0px;
        z-index: 33;
        top: 15px;
        display: block;
    }    
	.righticon i{
		font-size:20px;
		cursor:pointer;
        display:block;
        line-height: 0px;
	} 
    /*** Default menu box ***/ 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal,
    #site-header-menu #site-navigation div.nav-menu > ul{
    	position: absolute;
        padding: 10px 20px; 
        left: 0px;	
        box-shadow: rgba(0, 0, 0, 0.12) 3px 3px 15px;
        border-top: 3px solid <?php echo esc_html($skincolor); ?>;	 
        background-color: #333;       
        z-index: 100;
        width: 100%;
        top: <?php echo esc_html($header_height); ?>px;  
    }  
    
    <?php if($headerbg_color=='custom' && !empty($headerbg_customcolor['rgba']) ) : ?>
       	#site-header-menu #site-navigation div.nav-menu > ul,
        #site-header-menu #site-navigation .mega-menu-wrap .mega-menu{
            background-color: <?php  echo esc_html($headerbg_customcolor['rgba']); ?>;
        } 
	<?php endif; ?>
      
    <?php if( !empty($dropmenu_background['color']) ): ?>
    	.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal, 
        #site-header-menu #site-navigation div.nav-menu > ul{
        	background-color: <?php echo esc_html($dropmenu_background['color']); ?>;
        }    
    <?php endif; ?>      
   
   
    #site-header-menu #site-navigation div.nav-menu > ul,
    #site-header-menu #site-navigation div.nav-menu > ul ul {
        overflow: hidden;
        max-height: 0px;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul ul ul{
    	max-height: none;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul > li{
    	position: relative;
        text-align: left;
    }    
    #site-header-menu #site-navigation.toggled-on div.nav-menu > ul{       
        display: block;
        max-height: 10000px;       
    }
    #site-header-menu #site-navigation.toggled-on div.nav-menu > ul ul.open {
    	max-height: 10000px;
    }   
    #site-header-menu #site-navigation div.mega-menu-wrap{
    	  position: inherit;
    }   
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-flyout ul.mega-sub-menu{
    	width: 100%;
    }   
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-toggle-on > a, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item:hover > a,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item a {
    	background: none !important;
    }
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item{
    	float: none;
    }
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu > li{
    	width: 100% !important;
        padding-bottom: 0px;
    }
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-flyout ul.mega-sub-menu{
    	padding-left:15px;        
    }
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-flyout ul.mega-sub-menu li.mega-menu-item ul.mega-sub-menu a {
    	padding-left: 0px;
    }
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal ul.mega-sub-menu a,
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li ul.mega-sub-menu,
    #site-header-menu #site-navigation div.nav-menu > ul ul{
    	  background-color: transparent !important;
    }
    #site-header-menu #site-navigation div.nav-menu > ul > li a,    
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li a{
        display: block;
        padding: 15px 0px;        
        text-decoration: none;
        line-height: 18px;
        height: auto;
        line-height: 18px !important;
    }     
    #site-header-menu #site-navigation div.nav-menu > ul ul a, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li.mega-menu-item a {
        margin: 0;
        display: block;
        padding: 15px 15px 15px 0px;
    }
    #site-header-menu #site-navigation div.nav-menu > ul > li li a:before,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item li.mega-menu-item a:before{
        font-family: "FontAwesome";
        font-style: normal;
        font-weight: normal;
        speak: none;
        display: inline-block;
        text-decoration: inherit;
        margin-right: .2em;
        text-align: center;
        opacity: .8;
        font-variant: normal;
        text-transform: none;
        font-size: 13px;
        content: "\f105";
        margin-right: 8px;
        display: none;
    }  
         
    .tm-mmmenu-override-yes .mega-sub-menu {
     	display: none !important;
    }
    .mega-sub-menu.open, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li .mega-sub-menu .mega-sub-menu {
    	display: block !important;
    }
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu > li  {
        padding: 0px;
        padding-left: 0px;
    }  
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item > h4.mega-block-title{
    	margin-top:30px;
    }
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item:first-child > h4.mega-block-title{
    	margin-top: 0px;
    }      
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item{
   		position: relative;
    }
    #site-header-menu #site-navigation div.nav-menu > ul > li a, 
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li a{
    	display: inline-block;
    } 
 	
    /*** Defaultmenu ***/
    .tm-mmenu-active-color-skin #site-header-menu #site-navigation div.nav-menu > ul > li > a:hover,   
    .tm-mmenu-active-color-skin .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:hover  
    
    .tm-dmenu-active-color-skin #site-header-menu #site-navigation div.nav-menu > ul  ul > li > a:hover, 
    .tm-dmenu-active-color-skin #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li > a:hover{
    	color: <?php echo esc_html($skincolor); ?>;
    }    
    
    <?php if( $mainmenu_active_link_color=='custom' && !empty($mainmenu_active_link_custom_color) ){ ?>
     /* Main Menu Active Link Color --------------------------------*/        
    .tm-mmenu-active-color-custom #site-header-menu #site-navigation div.nav-menu > ul > li > a:hover,   
    .tm-mmenu-active-color-custom .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:hover{
         color: <?php echo esc_html($mainmenu_active_link_custom_color); ?>;
     }
    <?php } ?> 
    

	<?php if( $dropmenu_active_link_color=='custom' && !empty($dropmenu_active_link_custom_color) ){ ?>      
    .tm-dmenu-active-color-custom #site-header-menu #site-navigation div.nav-menu > ul  ul > li > a:hover, 
    .tm-dmenu-active-color-custom #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li > a:hover{
        color: <?php echo esc_html($dropmenu_active_link_custom_color); ?>;
    }    
    <?php } ?>    
 
    
    <?php if( !empty($dropdownmenufont['color']) ): ?>
    #site-header-menu #site-navigation div.nav-menu > ul > li > a,     
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal > li.mega-menu-item > a,    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item > h4.mega-block-title,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item-type-widget,
    .righticon i  {
    	color: rgba( <?php echo thememount_hex2rgb($dropdownmenufont['color']); ?> , 1);
    } 
    #site-header-menu #site-navigation div.nav-menu > ul li,
  	.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li {
    	border-bottom: 1px solid rgba( <?php echo thememount_hex2rgb($dropdownmenufont['color']); ?> , 0.15);
    }  
    #site-header-menu #site-navigation div.nav-menu > ul li li:last-child,
  	.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li:last-child{
    	border-bottom: none;
    }     
    <?php endif; ?>
    
    

	/* Dynamic main menu color applying to responsive menu link text */           
    .menu-toggle i,     
    .tm-header-icons a{
		color: rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 1) ;
	}            
    .menu-toggle span,
    .menu-toggle span:after,
    .menu-toggle span:before,
    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap .mega-menu-toggle span,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap .mega-menu-toggle span:after,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap .mega-menu-toggle span:before{
    	background-color: rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 1) ;
    }	
    #site-header-menu #site-navigation div.nav-menu > ul{
        padding-right: 15px;
        padding-left: 15px;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul ul{
    	list-style: none;
    }      
    .tm-header-icons{
        position: absolute;
        top: 0;
        float: none;
        right: 0px;
        margin-right: 0px;
    }   
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu.open, 
    #site-header-menu #site-navigation div.nav-menu > ul > li ul{       
        display: block !important;
        height: auto !important;  
    }    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu{
        opacity: 1;   
    }    
	.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-flyout ul.mega-sub-menu ul.mega-sub-menu,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu, 
    #site-header-menu #site-navigation div.nav-menu > ul > li ul{
        background-image: none !important;      
    }   
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu{
    	margin-top: 0;
    }      
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu, 
    #site-header-menu #site-navigation div.nav-menu > ul > li ul,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a.mega-menu-link{
    	background: none;
        background-image: none;
    }    
    .tm-header-overlay .tm-titlebar-wrapper .tm-titlebar-inner-wrapper{
    	padding-top: 0px;
    } 
    .tm-header-style-classic-box.tm-header-overlay .site-header.tm-bgcolor-custom:not(.is_stuck) .tm-container-for-header,
    .tm-header-style-classic-box.tm-header-overlay .site-header .container{
    	background-color: transparent !important;
    }
    
    
    /*** Responsive icon color( If custom header background color ) ***/     
    
    /* White color */   
    
    .site-header.tm-bgcolor-skincolor .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1,
    .site-header.tm-bgcolor-skincolor .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before, 
    .site-header.tm-bgcolor-skincolor .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after,  
     
    .site-header.tm-bgcolor-darkgrey .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1,
    .site-header.tm-bgcolor-darkgrey .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before, 
    .site-header.tm-bgcolor-darkgrey .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after,  
    
	.tm-responsive-icon-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1,
    .tm-responsive-icon-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before, 
    .tm-responsive-icon-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after,


    .tm-responsive-icon-white #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars,
    .tm-responsive-icon-white #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:before, 
    .tm-responsive-icon-white #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:after {
         background-color: #fff;
    }    
    .site-header.tm-bgcolor-skincolor .menu-toggle i, 
    .site-header.tm-bgcolor-skincolor .tm-header-icons a,      
    
    .site-header.tm-bgcolor-darkgrey .menu-toggle i, 
    .site-header.tm-bgcolor-darkgrey .tm-header-icons a,  
    
    .tm-responsive-icon-white .menu-toggle i, 
    .tm-responsive-icon-white .tm-header-icons a {
    	color: #fff;
    }      
      
     /* Dark color */  
    .site-header.tm-bgcolor-white #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars,
    .site-header.tm-bgcolor-white #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:before,
    .site-header.tm-bgcolor-white #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:after,     
      
    .site-header.tm-bgcolor-grey.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1,
    .site-header.tm-bgcolor-grey.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before, 
    .site-header.tm-bgcolor-grey.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after,         
      
    .site-header.tm-bgcolor-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1,
    .site-header.tm-bgcolor-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before, 
    .site-header.tm-bgcolor-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after,        
    
	.tm-responsive-icon-dark.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1,
    .tm-responsive-icon-dark.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:before, 
    .tm-responsive-icon-dark.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle .mega-toggle-block-1:after,

    .tm-responsive-icon-dark #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars,
    .tm-responsive-icon-dark #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:before, 
    .tm-responsive-icon-dark #site-header-menu #site-navigation .menu-toggle .tm-knox-icon-bars:after{
         background-color: #262626;
    }      
    
    .site-header.tm-bgcolor-grey .menu-toggle i, 
    .site-header.tm-bgcolor-grey .tm-header-icons a,  
    
    .site-header.tm-bgcolor-white .menu-toggle i, 
    .site-header.tm-bgcolor-white .tm-header-icons a,    
    
    .tm-responsive-icon-dark .menu-toggle i, 
    .tm-responsive-icon-dark .tm-header-icons a {
    	color: #262626;
    }      
    
    .tm-responsive-icon-white #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars,
    .tm-responsive-icon-dark #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars,

    .site-header.tm-bgcolor-white #site-header-menu #site-navigation.toggled-on .menu-toggle .tm-knox-icon-bars,
    .site-header.tm-bgcolor-darkgrey #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1,
    .site-header.tm-bgcolor-skincolor #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1,
    
    .site-header.tm-bgcolor-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1,
    .site-header.tm-bgcolor-grey.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1,
    
    .tm-responsive-icon-dark.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1,
    .tm-responsive-icon-white.tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu-toggle.mega-menu-open .mega-toggle-block-1{
    	background-color: transparent;
    } 
		
    
    /* Display None */
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:after,  
	.tm-header-text-area,
	.tm-header-style-classic2 .tm-classicheader-text-area,
    #site-header-menu #site-navigation div.nav-menu > ul{
    	display: none;
    }
    .tm-header-style-toplogo .tm-stickable-header-w{
    	height: auto !important;
    }    
    
    /* tm-header-style-infostack */ 
    
    .tm-header-style-infostack .tm-header-icon.tm-header-btn-w,
    .tm-header-style-infostack .tm-header-widgets-wrapper{
    	display: none;    
    }    
    .tm-header-style-infostack .tm-stickable-header-w{
    	height: auto !important;
    }
    .tm-header-style-toplogo .tm-stickable-header-w,
    .tm-header-style-infostack.tm-header-overlay .tm-stickable-header-w{        
        top: 0;
    }
	/* classic-vertical header */
	
	.tm-header-style-classic-vertical {
		background-color: inherit;
		position: initial;
		width: auto;
		height: auto;
	}
    body.header-classic-vertical {
		padding-left: 0px;
	} 
	.tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li > a {
		height: auto;
		line-height: inherit !important;
	}	
	.tm-header-style-classic-vertical .tm-header-block.ps-container {
		overflow: visible !important;
	}
	.tm-header-style-classic-vertical .tm-stickable-header-w {
		display: block;
	}
	
	/* sticky footer bottom margin */	
	body .site-content-wrapper {
		margin-bottom: 0px !important;
	}
}



@media (min-width: <?php echo esc_html($breakpoint+1); ?>px) {	

    header:not(.tm-header-style-toplogo) #site-header-menu #site-navigation{
        height: <?php echo esc_html($header_height); ?>px;
        line-height: <?php echo esc_html($header_height); ?>px !important;
    }
    
	/* Header full */   
    .tm-header-style-toplogo.tm-header-overlay .site-header,
    .tm-header-overlay .tm-stickable-header-w{
        position: absolute;
        z-index: 21;
        width: 100%;
        box-shadow: none;
        -khtml-box-shadow: none;
        -webkit-box-shadow: none;
        -moz-box-shadow: none;
        -ms-box-shadow: none;
        -o-box-shadow: none;
    } 
	.site-header-main.container-full {
		padding: 0 50px;
	}
	.tm-stickable-header.is_stuck{    	 
        box-shadow: 0 4px 10px 0 rgba(0, 0, 0, 0.06);
    } 
    .tm-stickable-header{
        z-index: 11;      
    }
    .tm-header-style-classic2 .tm-stickable-header{
        transition: all .6s ease-in-out;
        -moz-transition: all .6s ease-in-out;
        -webkit-transition: all .6s ease-in-out;
        -o-transition: all .6s ease-in-out;       
    }

    .tm-header-icon,
    .thememount-fbar-btn,
	.tm-header-text-area,
   	.tm-header-icons .thememount-fbar-btn a i,
	.headerlogo, 
    #site-header-menu #site-navigation div.nav-menu > ul,
	#site-header-menu #site-navigation div.nav-menu > ul > li, 
	.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li, 
	#site-header-menu #site-navigation div.nav-menu > ul > li > a, 
	.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a {
        transition: all .3s ease-in-out;
        -moz-transition: all .3s ease-in-out;
        -webkit-transition: all .3s ease-in-out;
        -o-transition: all .3s ease-in-out;
    }
    .tm-header-icon{       
        position: relative;
    }
    #site-header-menu #site-navigation .nav-menu,
	.tm-header-text-area,    
    #site-header-menu, 
    .tm-header-icons, 
    .tm-header-icon,
    #site-header-menu #site-navigation .mega-menu-wrap, 
    .menu-tm-main-menu-container{
    	float: right;
    }    
	.navbar{
        vertical-align: top;
    }
    .menu-toggle {
        display: none;
        z-index: 10;	
    }
    .menu-toggle i{
        color:#fff;
        font-size:28px;
    }
    .toggled-on li, 
    .toggled-on .children {
        display: block;
    }		
    #site-header-menu #site-navigation div.mega-menu-wrap{
        clear: none;
        position: inherit;
    }
    #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal{
        position: static !important;       
    }
  
    #site-header-menu #site-navigation .nav-menu-wrapper > ul {
        margin: 0;
        padding: 0; 
    }
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li > a{
    	background: none;
    }
 
	#site-header-menu #site-navigation div.nav-menu > ul{
    	margin: 0px;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul > li,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item{
        height: <?php echo esc_html($header_height); ?>px;
        line-height: <?php echo esc_html($header_height); ?>px !important;
    }  
    #site-header-menu #site-navigation div.nav-menu > ul > li {
        margin: 0 0px 0 0;
        display: inline-block;
        position: relative;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul > li > a,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a{
    	display: block;	
        margin: 0px 18px 0px 18px;
        padding:  0px; 
        text-decoration: none;
        position: relative;
        z-index: 1;       
        height: <?php echo esc_html($header_height); ?>px;
        line-height: <?php echo esc_html($header_height); ?>px !important;
        font-weight: normal;
    }	
    #site-header-menu #site-navigation div.nav-menu > ul > li > a:after,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:after {
		width: 0;
		height: 2px;
        display: block;
        opacity: 0 ;
		position: absolute;
		content: "";
		bottom: <?php echo ceil($header_height/2)-15; ?>px;
		left: 0;
		background-color: <?php echo esc_html($skincolor); ?> ;
        -webkit-transition: all 0.3s ease;
        -moz-transition: all 0.3s ease;
        -ms-transition: all 0.3s ease;
        -o-transition: all 0.3s ease;
        transition: all 0.3s ease;
	}	
	.is_stuck #site-header-menu #site-navigation div.nav-menu > ul > li > a:after,
    .is_stuck.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:after {
		bottom: <?php echo ceil($header_height_sticky/2)-15; ?>px;
	}        

    /*** Defaultmenu ***/      
    .tm-dmenu-active-color-skin #site-header-menu #site-navigation div.nav-menu > ul > li li:hover > a,
    .tm-dmenu-active-color-skin .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal ul.mega-sub-menu li:hover > a,    
    .tm-dmenu-active-color-skin #site-header-menu #site-navigation div.nav-menu > ul > li li:hover > a,
    .tm-mmenu-active-color-skin .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item li:hover > a{
        color: <?php echo esc_html($skincolor); ?> ;
    }
    
	<?php if( $mainmenu_active_link_color=='custom' && !empty($mainmenu_active_link_custom_color) ){ ?>
        .tm-mmenu-active-color-custom .tm-header-icons .thememount-fbar-btn a:hover,
    	.tm-mmenu-active-color-custom .site-header .social-icons li > a:hover, 
        .tm-mmenu-active-color-custom .tm-header-icons .tm-header-search-link a:hover, 
        .tm-mmenu-active-color-custom .tm-header-icons .tm-header-wc-cart-link a:hover,        
        .tm-mmenu-active-color-custom #site-header-menu #site-navigation div.nav-menu > ul > li:hover > a,
    	.tm-mmenu-active-color-custom .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item:hover > a{
        	color: <?php echo esc_html($mainmenu_active_link_custom_color); ?> ;
        }        
        .tm-mmenu-active-color-custom #site-header-menu #site-navigation div.nav-menu > ul > li > a:before, 
        .tm-mmenu-active-color-custom .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:before{
            background-color: <?php echo esc_html($mainmenu_active_link_custom_color); ?> ;
        }    
        
    <?php } ?>
    
	<?php if( $dropmenu_active_link_color=='custom' && !empty($dropmenu_active_link_custom_color) ){ ?>        
    /* Dropdown Menu Active Link Color -------------------------------- */        
    .tm-dmenu-active-color-custom #site-header-menu #site-navigation div.nav-menu > ul > li li:hover > a,
    
    .tm-dmenu-active-color-custom #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li.mega-menu-item:hover > a, 
    .tm-dmenu-active-color-custom #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li:hover > a,
    .tm-dmenu-active-color-custom .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal ul.mega-sub-menu li:hover > a, 				
    .tm-mmenu-active-color-custom .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item li:hover > a{
        color: <?php echo esc_html($dropmenu_active_link_custom_color); ?>;
    }
    <?php } ?>   
    
    
         
    #site-header-menu #site-navigation div.nav-menu > ul > li:hover > a:after,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item:hover > a:after{
    	width: 15px;
        opacity:1;
	}
        
    
    .is_stuck .tm-header-icons .tm-header-wc-cart-link a .thememount-cart-qty,
    .is_stuck .tm-header-icons .tm-header-wc-cart-link a, 

    .is_stuck .tm-header-icons .thememount-fbar-btn a,
	.is_stuck .tm-header-icons .tm-header-search-link a,    
    .is_stuck #site-header-menu #site-navigation div.nav-menu > ul > li > a,
    .is_stuck.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a,
    
    #site-header-menu.is_stuck #site-navigation div.nav-menu > ul > li > a,
    .tm-mmmenu-override-yes #site-header-menu.is_stuck #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a{
    	color: <?php echo esc_html($stickymainmenufontcolor); ?>;
    }   
    .site-header .social-icons li > a,
    .tm-header-icons .tm-header-search-link a,    
    .tm-header-icons .tm-header-wc-cart-link a,
    .tm-header-icons .thememount-fbar-btn a{
    	color: rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 1) ;
    }
    .site-header .social-icons li > a:hover,
	.tm-header-icons .tm-header-search-link a:hover,    
    .tm-header-icons .tm-header-wc-cart-link a:hover{
    	color: <?php echo esc_html($skincolor); ?> ;
    }
	.tm-header-icons .tm-header-wc-cart-link a:hover span.number-cart{
		background-color: rgba( 29,33,39 , 1);
		color: #fff;
	}
    .tm-header-style-classic .site-header.tm-bgcolor-white .tm-header-icons .tm-header-wc-cart-link a:hover span.number-cart{
    	color: #fff;
    }    
	.is_stuck  .tm-header-icons .tm-header-wc-cart-link a:hover span.number-cart{
		background-color: rgba( <?php echo thememount_hex2rgb($stickymainmenufontcolor); ?> , 1) ;		
	}   
    
    /*** Sub Navigation Section ***/   

    header#masthead #site-header-menu #site-navigation div.nav-menu > ul li.last ul.sub-menu,
    header#masthead #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal li.mega-menu-flyout.last ul.mega-sub-menu,
    header#masthead #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal li.mega-menu-flyout.mega-last ul.mega-sub-menu{
        left: auto;
        right: 0px !important;
    }    
    header#masthead #site-header-menu #site-navigation div.nav-menu > ul li.last ul.sub-menu ul.sub-menu, 
    header#masthead #site-header-menu #site-navigation div.nav-menu > ul li.lastsecond ul.sub-menu ul.sub-menu, 
    
    header#masthead #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal li.mega-menu-flyout.lastsecond ul.mega-sub-menu ul.mega-sub-menu,
    header#masthead #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal li.mega-menu-flyout.last ul.mega-sub-menu ul.mega-sub-menu,
    header#masthead #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal li.mega-menu-flyout.mega-last ul.mega-sub-menu ul.mega-sub-menu{
    	left: -100%;
    }            
    #site-header-menu #site-navigation div.nav-menu > ul ul,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-flyout ul.mega-sub-menu {
        width: 290px;
        padding: 0px;        
    }    
        
    #site-header-menu #site-navigation div.nav-menu > ul ul li > a,    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li.mega-menu-item > a,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-megamenu .mega-sub-menu a {
        margin: 0;
        display: block;
        padding: 16px 10px 16px 24px;
        position: relative;         
    }    

    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item > h4.mega-block-title{
        padding: 16px 0px 16px 24px;
    }
    

    #site-header-menu #site-navigation div.nav-menu > ul ul li > a,    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li > a{
        -webkit-transition: all .2s ease-in-out;
        transition: all .2s ease-in-out;
    } 

    .tm-dmenu-sep-grey #site-header-menu #site-navigation div.nav-menu > ul ul li:hover > a,    
    .tm-dmenu-sep-grey .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li:hover > a{
        background-color: rgba(255, 255, 255, 0.74);
    } 
    .tm-dmenu-sep-white #site-header-menu #site-navigation div.nav-menu > ul ul li:hover > a,    
    .tm-dmenu-sep-white .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li:hover > a{
        background-color: rgba(0, 0, 0, 0.74);
    } 




    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item{
        padding: 0px;
    } 




    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item:last-child{
    	border-right: none;
    }    
          
    #site-header-menu #site-navigation div.nav-menu > ul li:hover > ul {
        opacity: 1;
        display: block;
        visibility: visible;
        height: auto;
    } 
	#site-header-menu #site-navigation div.nav-menu > ul li > ul ul  {
        border-left: 0;
        left: 100%;
        top: 0;
        border-top: 0;
    }
    #site-header-menu #site-navigation ul ul li {
    	position: relative;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul ul {
    	text-align: left;
        position: absolute;
        visibility: hidden;
        display: block;
        opacity: 0; 
        line-height: 14px;        
        padding-left: 0;
        margin: 0;
        list-style: none;
        left: 0;        
        border-radius: 0;
        -webkit-box-shadow: 0 6px 12px rgba(0,0,0,.175);
        box-shadow: 0 6px 12px rgba(0,0,0,.175);
        background-clip: padding-box;
        transition: all .2s ease;
        z-index: 99;
    }


    /*** Sep Section ***/
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-item:after {
        content: ' ';
        display: block;
        width: 30px;
        height: 1000px;
        right: 0px;
        top: 0;
        position: absolute;
        border-right: 1px solid transparent;
    } 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item > h4.mega-block-title,
    #site-header-menu #site-navigation div.nav-menu ul ul > li,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li:not(.mega-menu-megamenu) ul.mega-sub-menu > li,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-megamenu ul.mega-sub-menu .mega-menu-item li {
    	border-bottom: 1px solid transparent;
    }


    .tm-dmenu-sep-grey .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-item:after {
        border-right-color: rgba(0,0,0,0.10);
    } 
    .tm-dmenu-sep-grey .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item > h4.mega-block-title,
    .tm-dmenu-sep-grey #site-header-menu #site-navigation div.nav-menu ul ul > li,
    .tm-dmenu-sep-grey .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li:not(.mega-menu-megamenu) ul.mega-sub-menu > li,
    .tm-dmenu-sep-grey .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-megamenu ul.mega-sub-menu .mega-menu-item li {
        border-bottom-color: rgba(0, 0, 0, 0.10);
    }

    .tm-dmenu-sep-white .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal>li.mega-menu-megamenu>ul.mega-sub-menu li.mega-menu-item:after {
        border-right-color: rgba(255,255,255,0.10);
    } 
    .tm-dmenu-sep-white .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal .mega-sub-menu > li.mega-menu-item > h4.mega-block-title,
    .tm-dmenu-sep-white #site-header-menu #site-navigation div.nav-menu ul ul > li,
    .tm-dmenu-sep-white .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li:not(.mega-menu-megamenu) ul.mega-sub-menu > li,
    .tm-dmenu-sep-white .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-megamenu ul.mega-sub-menu .mega-menu-item li {
        border-bottom-color: rgba(255, 255, 255, 0.10);
    }


    .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap .mega-menu.mega-menu-horizontal .mega-sub-menu li.mega-menu-item a.mega-menu-link{
        background: none;
    }
    
    /*** Sticky Header Height ***/ 
    header:not(.tm-header-style-toplogo) .is_stuck #site-header-menu #site-navigation,    
	.is_stuck .tm-header-text-area,
    .is_stuck .headerlogo,
    .is_stuck .thememount-fbar-btn,  
    .is_stuck .tm-header-icon,
    .is_stuck #site-header-menu #site-navigation div.nav-menu > ul > li,
    .is_stuck.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li,    
    .is_stuck #site-header-menu #site-navigation div.nav-menu > ul > li > a, 
    .is_stuck.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a{
        height: <?php echo esc_html($header_height_sticky); ?>px ;
        line-height: <?php echo esc_html($header_height_sticky); ?>px !important;
    }
    
    /*** Sub Navigation menu ***/
    #site-header-menu #site-navigation div.nav-menu > ul ul,
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li > ul.mega-sub-menu{
        top: auto;
    }  
	.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu{
		padding: 0px;        
	}    
    .tm-mmmenu-override-yes  #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu {
        overflow: hidden;
    }
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu > li.mega-menu-item:last-child:after {
    	border-right: none;
    } 
   
   
    /*** Sticky Sub Navigation menu ***/
    .is_stuck  #site-header-menu #site-navigation div.nav-menu > ul > li > ul, 
    .is_stuck.tm-mmmenu-override-yes  #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li > ul.mega-sub-menu{
        top: <?php echo esc_html($header_height_sticky); ?>px;
    } 
	
    /*** Header height ***/
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap .mega-menu-toggle + label{
        top: <?php echo esc_html(ceil($header_height/2)); ?>px;
    }    
    
    
  
    .site-header-main.container-fullwide{
    	padding-left: 30px;
        padding-right: 0px;
    }    
    
	/*** Header Icon border ***/
	.tm-header-icons{	
		position: relative;
        height: <?php echo esc_html($header_height); ?>px;
    }       
	.is_stuck .tm-header-icons{	
		border-left-color: rgba( <?php echo thememount_hex2rgb($stickymainmenufontcolor); ?> , 0.15) ;
        height: <?php echo esc_html($header_height_sticky); ?>px;
    }    
	header:not(.tm-header-style-toplogo):not(.tm-header-style-classic-box) .site-header:after{
    	    content: "";
            height: 1px;
            position: absolute;
            bottom: 0px;
            left: 0px;
            width: 100%;           
			
	}
	header:not(.tm-header-style-toplogo):not(.tm-header-style-classic-box) .is_stuck .site-header:after{
			border-bottom-color: rgba( <?php echo thememount_hex2rgb($stickymainmenufontcolor); ?> , 0.15) ;
	}
	
	/*** Header Text Area ***/

    .tm-header-style-classic:not(.tm-header-invert) .container-fullwide #site-header-menu{
        margin-right:20px;
    }
    .tm-header-style-classic.tm-header-invert .container-fullwide #site-header-menu{
        margin-left:20px;
    }


	.tm-header-text-area .tm-vc_btn3.tm-vc_btn3-shape-rounded {
		border-radius: 3px;
	}
	.tm-header-text-area .tm-vc_btn3.tm-vc_btn3-style-outline{
		border-width: 1px;
	}
	.tm-header-text-area .tm-vc_btn3.tm-vc_btn3-size-sm {
        padding: 8px 16px;
        font-size: 13px;
	}	
	.tm-sticky-bgcolor-white.is_stuck .tm-vc_btn3.tm-vc_btn3-color-white.tm-vc_btn3-style-outline {
		border-color: #262626;
		color: #262626;		
	}	
	
	/*** Mega menu widget calendar ***/
	#site-header-menu #site-navigation .mega-menu-item-type-widget.widget_calendar caption {
		padding: 0px;
	}
	#site-header-menu #site-navigation .mega-menu-item-type-widget.widget_calendar .calendar_wrap {
		padding-top:10px;
	}
	
	/*** Header Style 2 ***/
    .tm-header-style-centerlogo .headerlogo {
    	margin: 0 auto;
    	width: <?php echo esc_html($center_logo_width); ?>px;
    }
    .tm-header-style-centerlogo .site-header .site-branding {
        text-align: center;
        position: absolute;
        width: 100%;
        left: 0;
    }
    .tm-header-style-centerlogo #site-header-menu, 
    .tm-header-style-centerlogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap,
    .tm-header-style-centerlogo #site-header-menu #site-navigation .nav-menu {
    	float: none;
    }
    .tm-header-style-centerlogo #site-header-menu #site-navigation div.nav-menu > ul, 
    .tm-header-style-centerlogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal{
    	text-align: center;
    }
    .tm-header-style-centerlogo #site-header-menu #site-navigation div.nav-menu > ul > li{
        float: none;
        display: inline-block;
    }    
    .tm-header-style-centerlogo #site-header-menu #site-navigation div.nav-menu > ul > li.logo-after-this, 
    .tm-header-style-centerlogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-logo-after-this{
        margin-right: <?php echo esc_html($center_logo_width); ?>px;
    }    
    .tm-header-style-centerlogo #site-header-menu #site-navigation div.nav-menu > ul > li:first-child,
    .tm-header-style-centerlogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li:first-child{
        margin-left: <?php echo esc_html($first_menu_margin); ?>px;
 	}
    .tm-header-style-centerlogo span.tm-sc-logo.tm-sc-logo-type-image{
    	display: inline-block;
    }    
    .tm-header-style-toplogo .headercontent .col-md-12,
    .tm-header-style-centerlogo .headercontent .col-md-12{
    	padding: 0;
    }
    
    /*** Header Style 3 ***/
    .tm-header-style-toplogo .site-header .site-branding {
        float: none;
        text-align: center;        
        display: block;
        position: relative;
        z-index: 10;
    }    
    .tm-header-style-toplogo .tm-header-icons,    
    .tm-header-style-toplogo .tm-header-icon, 
    .tm-header-style-toplogo #site-header-menu #site-navigation div.nav-menu > ul > li > a, 
    .tm-header-style-toplogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a {
        height: <?php echo (thememount_header_menuarea_height()); ?>px ;
        line-height: <?php echo (thememount_header_menuarea_height()); ?>px !important;
    }
    .tm-header-style-toplogo #site-header-menu, 
    .tm-header-style-toplogo .tm-mmmenu-override-yes #site-header-menu #site-navigation .mega-menu-wrap,
    .tm-header-style-toplogo div.nav-menu,	
	.tm-header-style-toplogo #site-header-menu #site-navigation .nav-menu	{
        float: none;
    }    
    .tm-header-style-toplogo #site-header-menu #site-navigation div.nav-menu > ul > li, 
    .tm-header-style-toplogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item{
        float: none;
        display: inline-block;
        height: auto;
    }
    .tm-header-style-toplogo #site-header-menu .main-navigation {
        max-width: 1140px;
        margin: 0 auto;
        position: relative;
    }
    .tm-header-style-toplogo #site-header-menu #site-navigation div.nav-menu > ul, 
    .tm-header-style-toplogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal {
    	text-align: center;
    }
    .tm-header-style-toplogo .is_stuck #site-header-menu{
        width: 100%;
        left: 0;
        z-index: 100;
    }    
    .tm-header-style-toplogo #site-header-menu #site-navigation div.nav-menu > ul > li > ul, 
    .tm-header-style-toplogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li > ul.mega-sub-menu, 
    .tm-header-style-toplogo .is_stuck #site-header-menu #site-navigation div.nav-menu > ul > li > ul, 
    .tm-header-style-toplogo .tm-mmmenu-override-yes.is_stuck #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li > ul.mega-sub-menu{
    	 top: auto;
    }
    .tm-header-style-toplogo .site-title {
        display: inline-block;
        height: auto;
        width: auto;
    }    
    .tm-header-style-toplogo .tm-header-icons {
        position: absolute;
        right: 0;
        z-index: 1;
    }
    .tm-header-style-toplogo #site-header-menu{
    	position: relative;
    }    
    
    /*  Floating bar position ( Header Top logo ) */
    .tm-header-style-toplogo .thememount-fbar-btn{
        top: auto;
        position: relative;
        float: right;
        right: auto;        
        height: <?php echo (thememount_header_menuarea_height() ); ?>px;
        line-height: <?php echo (thememount_header_menuarea_height() ); ?>px !important;
        margin-right: 0 ;       
    }
    .tm-header-style-toplogo .is_stuck .thememount-fbar-btn{
    	top: auto;
    }    
    .tm-header-style-toplogo .thememount-fbar-btn a {
        background-color: transparent;
    }    
    .tm-header-style-toplogo .tm-header-icon {        
        padding: 0;
        text-align: center;       
    }
    .tm-header-style-toplogo .tm-header-icons {
		padding-left: 0px;
    } 
    .tm-header-style-toplogo .thememount-fbar-btn a i {
        font-size: 21px;
        position: relative;
        top: 4px;
        left: 0;
    } 
    .tm-header-style-toplogo #site-header-menu #site-navigation div.nav-menu > ul > li > a:after, 
    .tm-header-style-toplogo .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:after,
    .tm-header-style-infostack #site-header-menu #site-navigation div.nav-menu > ul > li > a:after, 
    .tm-header-style-infostack .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:after{
   		bottom: <?php echo (thememount_header_menuarea_height() / 2 - 13); ?>px;
    }   
    
    
    /*** Overlay Header ***/    
    .tm-header-overlay .tm-stickable-header-w{
    	background-color: transparent;
    }   
    .tm-header-overlay .site-header-menu.tm-bgcolor-darkgrey,   
    .tm-header-overlay .site-header.tm-bgcolor-darkgrey{
    	background-color: rgba(0, 0, 0, 0.40);
    }    
    .tm-header-overlay .site-header-menu.tm-bgcolor-grey, 
    .tm-header-overlay .site-header.tm-bgcolor-grey{
    	background-color: rgba(235, 235, 235, 0.38);
    }   
    .tm-header-overlay .site-header-menu.tm-bgcolor-white,
    .tm-header-overlay .site-header.tm-bgcolor-white{
    	background-color: rgba(255, 255, 255, 0.38);
    }   
    .tm-header-overlay .site-header-menu.tm-bgcolor-skincolor,
    .tm-header-overlay .site-header.tm-bgcolor-skincolor{
    	background-color: rgba( <?php echo thememount_hex2rgb($skincolor); ?> , 0.30);
    }    
    .tm-header-overlay .site-header-menu.tm-sticky-bgcolor-darkgrey.is_stuck{
    	background-color: #151515;
    }    
    .tm-header-overlay .site-header-menu.tm-sticky-bgcolor-grey.is_stuck{
    	background-color: #f5f5f5;
    }
    .tm-header-overlay .site-header-menu.tm-sticky-bgcolor-white.is_stuck{
    	background-color: #fff;
    }
    .tm-header-overlay .site-header-menu.tm-sticky-bgcolor-skincolor.is_stuck{
    	background-color: rgba( <?php echo thememount_hex2rgb($skincolor); ?> , 1);
    }          
    .thememount-header-style-4 .is_stuck #stickable-header .headercontent,
    .tm-header-style-toplogo.tm-header-overlay #stickable-header {
        background-color: transparent;
    }    
    body.tm-header-style-toplogo.tm-header-overlay .is_stuck #site-header-menu{
    	background-color: #f5f5f5;
    }
    .tm-header-style-toplogo.tm-header-overlay #stickable-header #site-header-menu {
    	border-top: 1px solid rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 0.20) ;
    } 
    .tm-header-style-toplogo.tm-header-overlay #stickable-header {
    	border-bottom: 1px solid rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 0.20) ;
    }    
    .tm-header-style-toplogo #site-header-menu #site-navigation div.nav-menu > ul > li > a:before, 
    .tm-header-style-toplogo #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:before{
    	 bottom: 15px;
    }    
    
    /*** Thememount Classic Box ***/
	.tm-header-style-classic-box .site-header .container{
    	margin-top: 35px;
        padding: 0;       
    }
    .tm-header-style-classic-box .site-header.is_stuck .container{
    	margin-top: 0px;
    }	
    .tm-header-style-classic-box.tm-header-overlay .site-header:not(.is_stuck){
    	background-color: transparent !important;
    }    
    .tm-header-style-classic-box.tm-header-overlay .site-header:not(.is_stuck) .container-fullwide{
        margin: 30px;
    }    
    .thememount-fullwide .tm-header-style-classic-box.tm-header-overlay .site-header .site-branding{
    	padding-left: 20px;
    }
    .thememount-fullwide .tm-header-style-classic-box.tm-header-overlay .site-header .site-header-menu{
    	padding-right: 20px;
    } 
    .tm-header-overlay.thememount-header-style-4 #stickable-header, 
    .tm-header-overlay.thememount-header-style-4 #stickable-header-sticky-wrapper{
        background-color: transparent;
    }
    .thememount-header-style-4 #stickable-header .container-full .headercontent, 
    .thememount-header-style-4 #stickable-header .container .headercontent{	
        box-shadow: 0 1px 5px rgba(0,0,0,0.2);
        -khtml-box-shadow: 0 1px 5px rgba(0,0,0,0.2);
        -webkit-box-shadow: 0 1px 5px rgba(0,0,0,0.2);
        -moz-box-shadow: 0 1px 5px rgba(0,0,0,0.2);
        -ms-box-shadow: 0 1px 5px rgba(0,0,0,0.2);
        -o-box-shadow: 0 1px 5px rgba(0,0,0,0.2);
    }
    .tm-header-style-classic-box .site-branding{
        padding-left: 20px;
    }  
    .tm-header-style-classic-box #site-header-menu{
        padding-right: 20px;
    }
    .tm-header-style-classic-box.tm-header-invert #site-header-menu{
        padding-left: 20px;
        padding-right: 0px;
    }
    
    /*** thememount-header-style-1 ( Invert) ***/ 	    
    .tm-header-invert .site-header-main.container-fullwide{
    	padding-right: 30px;
        padding-left: 0px;
    }    
    .thememount-header-style-1.tm-header-invert .headerlogo, 
    .thememount-header-style-4.tm-header-invert .headerlogo{
        float:right;	
    }
    .thememount-header-style-1.tm-header-invert #site-header-menu, 
    .thememount-header-style-4.tm-header-invert #site-header-menu{
        float:left;	
    }   
    
    /*** Thememount Center Menu ***/ 	
	.tm-header-menu-position-center #site-header-menu{
		float: none;
	}
	.tm-header-menu-position-center #site-header-menu #site-navigation{
		text-align: center;
		width: 100%;
	}    
    .tm-header-menu-position-center #site-header-menu  #site-navigation .nav-menu,
	.tm-header-menu-position-center.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap {		
		float: none;
		right: 0;
		left: 0;
		text-align: center;      
	}	
	.tm-header-menu-position-center.tm-mmmenu-override-yes  #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal {
		position: static !important;
		display: inline-block;
	}
	.tm-header-menu-position-center .site-header-menu.tm-wrap-cell{
		display: block;
	}
	.tm-header-menu-position-center .headerlogo, 
	.tm-header-menu-position-center .tm-header-icon, 
	.tm-header-menu-position-center .tm-header-text-area{
		position: relative;
		z-index: 2;
	}	

	
	/*** Thememount Left Menu ***/ 	
	.tm-header-menu-position-left #site-header-menu{
		float: none;
		display: block;
    }
    .tm-header-menu-position-left #site-header-menu #site-navigation .nav-menu,
	.tm-header-menu-position-left #site-header-menu #site-navigation div.mega-menu-wrap {
		float: none;
	}
	.tm-header-menu-position-left .site-branding{	
		padding-right: 25px;
	}	
	
	/*** Thememount Dropdown widht narrow ***/ 	
	.site-header-main.container-full #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu > ul.mega-sub-menu{		
		max-width: 1200px;
		right: 0;
		left: -15px;
		margin: 0px auto;
	}
    	
	 /* Header Social link */ 
    .site-header .tm-vc_btn3-container,
    .site-header .thememount-social-links-wrapper{
    	float: right;
    }

	.site-header .tm-vc_btn3-container{
    	margin-bottom: 0px;   
        margin-left: 20px;     
    }
    .tm-header-style-classic.tm-header-invert .tm-vc_btn3-container{        
        margin-left: 0px;
        margin-right: 20px;
    }

    .site-header .social-icons {
        padding-top: 0;
        padding-bottom: 0;
    }
    
    
    /*** Tm-Header-Invert ***/ 	     
    .tm-header-invert #site-header-menu{
    	float: left;
    }
    .tm-header-invert .site-branding{
    	float:right;	
    } 
    .tm-header-invert .tm-header-icons {        
        float: left;
        border-left: none;
        padding-right: 0px;
        padding-left: 0px;
        margin-left: 0px;
        margin-right: 0px;
    }
    .tm-header-invert.tm-header-style-classic-box .site-branding {
        margin-right: 25px;
    }
	.tm-header-invert .tm-header-text-area{
    	float: left;
        padding-left: 0px;
        padding-right: 10px;
    }
    .tm-header-invert .site-header .tm-vc_btn3-container {
        float: left;
    }
    .tm-header-invert .site-header .thememount-social-links-wrapper{
    	padding-right: 0;
        padding-left: 0px;
    } 
    .tm-header-invert .tm-header-search-link,
    .tm-header-invert .tm-header-wc-cart-link{
    	float: left;
        padding-left: 0;        
    }
	.tm-header-invert .site-header .tm-vc_btn3-container{
    	padding-right: 0px;
        padding-left: 0px;
    }
    
    /***  Tm Header Style Infostack ***/     
    .tm-header-style-infostack:not(.tm-header-invert) #site-header-menu #site-navigation .nav-menu{
    	float: left;
    }    
    .tm-header-style-infostack  #site-header-menu{
    	float: none;
    }    
    .tm-header-style-infostack .tm-header-widgets-wrapper{
        position: relative;
        float: right;
        z-index: 112;
        height: <?php echo esc_html($header_height); ?>px;
        text-align: right;
        vertical-align: middle;
        display: table;
    }
    .tm-header-style-infostack .tm-header-widgets-wrapper .header-widget{
        display: table-cell;       
        padding: 0 24px;
        position: relative;
        vertical-align: middle;
        height: 100%;
        margin: 0;
        text-align: left;
        padding-right: 0;
	}
    .tm-header-style-infostack #site-header-menu #site-navigation div.mega-menu-wrap{
    	float: none;
    }    
    .tm-header-style-infostack .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li > ul.mega-sub-menu{
    	top: auto;
    }
  
    .tm-header-style-infostack .header-content-main .header-content,
    .tm-header-style-infostack .header-content-main .header-icon{
        display: table-cell;
        vertical-align: middle;
    }
    .tm-header-style-infostack .tm-vc_icon_element {
        margin-bottom: 0px;
    }    
    .tm-header-style-infostack .tm-bgcolor-grey .header-content-main .header-content,
    .tm-header-style-infostack .tm-bgcolor-white .header-content-main .header-content{
    	color: rgba(0, 0, 0, 0.8);
    }

       

       
    .tm-header-style-infostack .tm-bgcolor-skincolor .header-content-main .header-content,
    .tm-header-style-infostack .tm-bgcolor-darkgrey .header-content-main .header-content {
        color: rgba( 255,255,255,0.7);
    }
 
    .tm-header-style-infostack .tm-bgcolor-skincolor .tm-vc_icon_element.tm-vc_icon_element-outer .tm-vc_icon_element-inner,
    .tm-header-style-infostack .tm-bgcolor-darkgrey .tm-vc_icon_element.tm-vc_icon_element-outer .tm-vc_icon_element-inner,
	
	.tm-header-style-classic2 .tm-bgcolor-skincolor .tm-classicheader-text-area,	
	.tm-header-style-classic2 .tm-bgcolor-darkgrey .tm-classicheader-text-area,

    .tm-header-style-classic2 .tm-bgcolor-darkgrey .tm-classicheader-text-area .social-icons li > a,
    .tm-header-style-classic2 .tm-bgcolor-darkgrey .tm-classicheader-text-area .top-contact li a{	
    	color: #fff;
    }      
    header.tm-header-style-infostack .site-header:after{
        display: none;       
	}    
    .tm-header-style-infostack #site-header-menu{
    	border-bottom: 1px solid rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 0.15) ;
        border-top: 1px solid rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 0.15) ;
    }    
    .tm-header-style-infostack .tm-header-icons{
    	padding-left: 0px;
    }    
    .tm-header-style-infostack .thememount-fbar-btn,
    .tm-header-style-infostack .tm-header-icon{
        padding-right: 0px;
        display: block;
        width: 60px;
        text-align: center;
        border-right: 1px solid rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 0.15) ;
    }    
    .tm-header-style-infostack .thememount-fbar-btn{
        float: right;
        position: relative;
        top: 0;
        right: auto;
        width: 60px;
        padding: 0;
        margin: 0;        
        text-align: center;   
    }    	
	.tm-header-style-classic2 .tm-header-icon.tm-header-wc-cart-link {
		padding-right: 42px;
	}
    .tm-header-style-classic2 .site-header:not(.tm-above-content-no):not(.is_stuck) .headerlogo{
        height: <?php echo esc_html($header_height)+58; ?>px;
        line-height: <?php echo esc_html($header_height)+58; ?>px !important;
    }
    .tm-header-style-classic2 #tm-stickable-header-w:not(.tm-above-content-no){
        height: <?php echo esc_html($header_height)+58; ?>px !important;
    }
    .tm-header-style-classic2 .site-header .tm-classicheader-text-area {
        height: 58px;
        opacity:1;
        transition: all .2s ease-in-out;
        -moz-transition: all .3s ease-in-out;
        -webkit-transition: all .2s ease-in-out;
        -o-transition: all .3s ease-in-out;
    }
    .tm-header-style-classic2 .site-header.is_stuck .tm-classicheader-text-area {
        height:0;
        overflow: hidden;
        opacity:0;
    }	
	.tm-header-icon.tm-header-wc-cart-link + .tm-header-search-link {
		padding-right: 0px;
	}	
    .tm-header-style-infostack .thememount-fbar-btn.animated,
	.tm-header-style-classic2 .thememount-fbar-btn.animated  {
        -webkit-transform: translateX(0px);
        -ms-transform: translateX(0px);
        transform: translateX(0px);
    }
    .tm-header-style-infostack .thememount-fbar-btn a,
	.tm-header-style-classic2 .thememount-fbar-btn a {    	
       background-color: transparent;
    }    
    .tm-header-style-infostack .tm-header-icon.tm-header-btn-w{
        padding-right: 0px;
        display: block;
        text-align: center;
        color: #fff;        
        width: auto;
    }
    #site-header-menu #site-navigation div.nav-menu > ul > li > a{
        margin: 0px 15px 0px 15px;
    }
    .tm-header-style-infostack .tm-header-icon, 
    .tm-header-style-infostack .thememount-fbar-btn{
        margin-left: 0px;
    }
    .tm-header-style-infostack #site-header-menu #site-navigation .tm-header-icon.tm-header-btn-w a{
        color: #fff; 
        font-size: 14px;
        padding: 0px 35px;
        display: block;
        letter-spacing: 1px;      
        background-color: rgba( <?php echo thememount_hex2rgb($skincolor); ?> , 1);
        -webkit-transition: all 0.3s ease;
        -moz-transition: all 0.3s ease;
        -ms-transition: all 0.3s ease;
        -o-transition: all 0.3s ease;
        transition: all 0.3s ease;
    }    
    .tm-header-style-infostack #site-header-menu.tm-bgcolor-skincolor #site-navigation .tm-header-icon.tm-header-btn-w a{
    	background-color: rgba(0, 0, 0, 0.19);
    }
    .tm-header-style-infostack #site-header-menu.tm-bgcolor-skincolor #site-navigation .tm-header-icon.tm-header-btn-w a:hover{
    	background-color: rgba(0, 0, 0, 0.40);
    }    
    .tm-header-style-infostack #site-header-menu #site-navigation .tm-header-icon.tm-header-btn-w a:hover{
        background-color: rgba( <?php echo thememount_hex2rgb($skincolor); ?> , 0.80);
    }
    .tm-header-style-infostack .thememount-fbar-btn,
    .tm-header-style-infostack #site-header-menu #site-navigation div.nav-menu > ul > li, 
    .tm-header-style-infostack .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item,      
    .tm-header-style-infostack #site-header-menu #site-navigation div.nav-menu > ul > li > a, 
    .tm-header-style-infostack .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a,
    .tm-header-style-infostack .tm-header-icon, 
    .tm-header-style-infostack .tm-header-text-area,
    .tm-header-style-infostack .tm-header-icons,	
     header.tm-header-style-infostack #site-header-menu #site-navigation {
        height: <?php echo (thememount_header_menuarea_height() - 2); ?>px;
        line-height: <?php echo (thememount_header_menuarea_height() - 2); ?>px !important;
    }    
    
    /* Header sticky animation */ 
    .tm-header-style-infostack.tm-header-overlay .site-header{
        position: absolute;
        width: 100%;        
    }    
    .tm-header-style-infostack.tm-header-overlay .site-branding,
    .tm-header-style-infostack.tm-header-overlay .tm-header-widgets-wrapper{
        position: relative;     
        z-index: 2;
    }
    .tm-header-style-infostack.tm-header-overlay .tm-titlebar-wrapper{
        z-index: 0;
    }
    .tm-header-style-infostack.tm-header-invert .tm-header-widgets-wrapper {
        float: left;
    }    
    .tm-header-style-infostack.tm-header-invert .tm-header-widgets-wrapper .header-widget {
        padding-right: 24px;
        padding-left: 0;
    }    
    .tm-header-style-infostack.tm-header-invert .thememount-fbar-btn{        
        border-left: 1px solid rgba( <?php echo thememount_hex2rgb($mainMenuFontColor); ?> , 0.09) ;
        left: 0;
        float: left;
    }   
    .tm-header-style-infostack.tm-header-invert .tm-header-icon, 
    .tm-header-style-infostack.tm-header-invert .thememount-fbar-btn {
        margin-right: 0px;
        margin-left: 0px;
    }
    .tm-header-invert #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal {        
        text-align: right;
    }    
    .tm-header-invert #site-header-menu #site-navigation div.nav-menu > ul > li, 
    .tm-header-invert #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item {
        float: right;      
	}    
    .tm-header-invert .tm-header-top-wrapper.container-fullwide{
    	padding-right: 15px;
    }
    .tm-header-style-infostack:not(.tm-header-invert) .tm-header-top-wrapper.container-fullwide{
    	padding-left: 15px;
        padding-right: 15px;
    }    
    
    /* Right to Left Dropdown menu */          
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-align-bottom-right ul.mega-sub-menu li > a:before {
        content: '\E83A';    
        left: auto;
        right: -14px;   
        -webkit-transition: right .2s ease-in-out;
        -moz-transition: right .2s ease-in-out;
        transition: right .2s ease-in-out;
	}    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-menu-megamenu.mega-align-bottom-right ul.mega-sub-menu li.menu-item > a{
    	text-align: right;
    }    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu.mega-align-bottom-right > ul.mega-sub-menu li.mega-menu-item:after {
        right: auto;
        left: 12px;
        position: absolute;
        border-right: none;
        border-left: 1px solid rgba(255,255,255,0.08);
    }  
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu.mega-align-bottom-right > ul.mega-sub-menu > li.mega-menu-item > h4.mega-block-title {
        text-align: right;
    }    
    
   .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-megamenu.mega-align-bottom-right > ul.mega-sub-menu > li.mega-menu-item:first-child:after {
    	border-left: none;
	}    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu:before {
        content: " ";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;		
        display:block;
    }
	.tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-flyout ul.mega-sub-menu ul.mega-sub-menu{
        background-image: none !important;      
    }    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-menu-megamenu.mega-align-bottom-right ul.mega-sub-menu li.menu-item:hover > a,    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-align-bottom-right ul.mega-sub-menu li.mega-menu-item:hover > a {
    	padding-left: 0px;
        padding-right: 20px;
	}
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-align-bottom-right ul.mega-sub-menu li:hover > a:before {
        left: auto;
        right: 0px;
	}    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-align-bottom-right ul.mega-sub-menu > li.mega-menu-item-type-widget div.textwidget{
        padding-left: 15px;
        text-align: right;
    }    
    /* Header sticky animation */        
    @keyframes menu_sticky {
        0%   {margin-top:-120px;opacity: 0;}
        50%  {margin-top: -64px;opacity: 0;}
        100% {margin-top: 0;opacity: 1;}
    }
    .site-header.is_stuck {
        position: fixed;
        width:100%;
        top:0;    
        z-index: 999;
        margin:0;
        animation-name: menu_sticky;
        /*animation-duration: 0.70s;
        animation-timing-function: ease-in-out;*/
        -webkit-box-shadow: 0px 13px 25px -12px rgba(0,0,0,0.25);
        -moz-box-shadow: 0px 13px 25px -12px rgba(0,0,0,0.25);
        box-shadow: 0px 13px 25px -12px rgba(0,0,0,0.25);
        padding: 0;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul > li ul li.page_item_has_children > a:after, 
    #site-header-menu #site-navigation div.nav-menu > ul > li ul li.menu-item-has-children > a:after{
        font-family: "FontAwesome";
        font-style: normal;
        font-weight: normal;
        speak: none;
        display: inline-block;
        text-decoration: inherit;
        text-align: center;
        opacity: .8;
        font-variant: normal;
        text-transform: none;
        font-size: 15px;
        content: "\f105";
        position: absolute;
        background-color: transparent;
        right: 12px;
        top: 15px;
        margin: 0;
    }    
    #site-header-menu #site-navigation div.nav-menu > ul > li.current-menu-item > a,
    #site-header-menu #site-navigation div.nav-menu > ul > li.current-menu-ancestor > a, 
    #site-header-menu #site-navigation div.nav-menu > ul > li.current_page_item > a, 
    #site-header-menu #site-navigation div.nav-menu > ul > li.current_page_ancestor > a, 
    #site-header-menu #site-navigation div.nav-menu > ul > li.current_page_parent > a,     
    
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-current-menu-item > a, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-current-menu-ancestor > a, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-current-menu-item > a, 
    .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item.mega-current-menu-ancestor > a{
    	font-weight: bold;
    }
    .tm-header-icon,
    .thememount-fbar-btn{
        margin-left: 20px;
    }
    .tm-header-invert .tm-header-icon, 
    .tm-header-invert .thememount-fbar-btn {
        margin-right: 20px;
        margin-left: 0px;
    }    

    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap,
    .tm-header-style-classic-vertical #site-header-menu {
        float: none;
    }    
    .tm-header-style-classic-vertical #site-header-menu #site-navigation .nav-menu {
        float:none;        
    }
    .tm-header-style-classic-vertical  .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item,
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li {
        display: block;
        height: auto;
        line-height: normal !important;
    }
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a,
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li > a  {
        height: 38px;
        line-height: 38px !important;
        text-align: center;
    }
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item > a:after,
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li > a:after {
        height: 1px;
        position: static;
        content: "";
        bottom: 4px;
        left: auto;
        right: auto;
        margin: 0 auto;
    }
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul ul,
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal ul{
        position: static;
        opacity: 1;
        visibility: visible;
        width: auto;
        overflow: hidden;
        max-height: 0;
        -webkit-transition: all 0.90s ease-out;
    }
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item:hover ul,
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li:hover ul{
        display: block;
        max-height: 2000px;
    }
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul ul, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-flyout ul.mega-sub-menu {
        width: auto;        
    }
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li ul, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu,

    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li ul:before, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu:before{
        background-color: transparent;
    }
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu ul ul > li, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li:not(.mega-menu-megamenu) ul.mega-sub-menu > li, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-megamenu ul.mega-sub-menu .mega-menu-item li{
        z-index: 1;
    }    
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li ul, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-item ul.mega-sub-menu{
        margin-top:0;
    }
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul ul li > a, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item ul.mega-sub-menu li.mega-menu-item > a, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-megamenu .mega-sub-menu a{
         padding: 10px;
         text-align: center;
    }

    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal  li.mega-menu-item li.mega-menu-item-has-children > a.mega-menu-link:after,

    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li li.current-menu-ancestor > a:after,    
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li li.current-menu-item > a:after,    
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li li.current_page_item > a:after,    
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li li.current_page_ancestor > a:after{
        font-family: FontAwesome;
        content: "\f107";
        margin-left:5px;
        font-size: 15px;
        float: none;
    }

    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-flyout.mega-menu-item-has-children > a.mega-menu-link:after, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal li.mega-menu-flyout li.mega-menu-item-has-children > a.mega-menu-link:after, 
    .tm-header-style-classic-vertical .tm-mmmenu-override-yes #site-header-menu #site-navigation div.mega-menu-wrap ul.mega-menu.mega-menu-horizontal > li.mega-menu-item-has-children > a.mega-menu-link:after {
        font-family: FontAwesome;
        content: "\f107";        
    }

    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li ul li.page_item_has_children > a:after, 
    .tm-header-style-classic-vertical #site-header-menu #site-navigation div.nav-menu > ul > li ul li.menu-item-has-children > a:after{
        position: static;
        font-family: FontAwesome;
        content: "\f107";
        margin-left:5px;
        font-size: 15px;
        float: none;
    }


}
