=== BNE Flyout ===
Author URI: http://www.bnecreative.com
Contributors: bluenotes
Tags: sidebar, flyout, off-canvas, hidden sidebars, sidebar content, hidden content
Requires at least: 5.0
Tested up to: 5.5.1
Stable tag: 1.4.3
Requires PHP: 7.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html


Adds unlimited off-canvas content and menus to your WordPress website triggered with floating buttons, images, or inline links.


== Description ==

Adds hidden sidebars (left, right, top, and bottom) to all pages of your website that are triggered (shown) from a clicked action. These sidebars will "flyout" from the edge of the browser window pushing your content out of the way or sliding on top. Each Flyout includes an optional button or image trigger that is floated on the left/right/top/bottom side of the browser window. In addition, any HTML element on your page can trigger the Flyout including links, images, buttons, or menu items, using the Flyout's classname.

== Installation ==

1. Upload "bne-flyout" folder to the "/wp-content/plugins/" directory
2. Activate the plugin through the "Plugins" menu in WordPress
3. A new menu item will be added called "Flyouts."


== Frequently Asked Questions ==


== Changelog ==

= 1.4.3 - September 19, 2020 =
* Fix alpha control on colorpickers.

= 1.4.2 March 13, 2020 =
* Update: CMB2 Library to v2.7.0
* Update: Updater script to v1.4
* Fix: In some cases, a PHP error would throw checking for the Flyout menu.
* Fix: In some cases, mobile webkit browsers would crash if using over 20 active flyouts due to using the -webkit-overflow-scrolling CSS property.

= 1.4.1 August 1, 2018 =
* Fix: Submenu icon indicators were missed in replacing to SVG from previous update.

= 1.4 June 16, 2018 =
* Update CMB2 Library to v2.4.2
* Update Plugin updater library to v4.4 and will check via HTTPS.
* Replace font icons with SVG
* Minor CSS adjustments

= 1.3.9 December 23, 2017 =
* Update CMB2 Library to v2.3.0
* Compatibility with PHP v7.2

= 1.3.8 December 3, 2017 =
* Updated CMB2 Library to v2.2.6.2
* Removed the CMB2 alpha colorpicker add-on as it is now merged into CMB2 core.
* Minor adjustments to CSS
* Move sidr.js to only enqueue when Flyouts are available within the page.
* Attempt to address iOS behavior with the page still being able to scroll while a Flyout is open.
* Moved codebase to OOP for future re-write.
* Add escaping to translation strings
* Update translations strings

= 1.3.7 November 17, 2017 =
* Compatibility with WP v4.9 - colorpicker fields where having too much fun...
* Updated: jw-cmb2-rgba-picker.js to v2.1.2
* Updated: CMB2 Library to v2.2.6

= 1.3.6 October 24, 2017 =
* Fix: Flyout triggers that were set to a page link were not working due to a bug introduced in the previous update.

= 1.3.5 October 22, 2017 =
* Updated: CMB2 Library to v2.2.5.3
* Updated: CMB2 Select2 library to v3.0.3
* Fix: Changed the output crop used for trigger images to full from large. 
* Fix: On iOS, the close button was going wonkers due to a webkit/iOS bug with absolute positions.
* Enhancement: compatibility with BNE Theme Framework v1.4.8+
* Enhancement: Move inline JS to the footer using wp_add_inline_script().

= 1.3.4 ( August 3, 2016 ) =
* Update: CMB2 library to v2.2.1.
* Fix: If using a Flyout trigger as a link to a page, the closing container div was missing.
* Enhance: Replace the close button within the Flyout from an anchor to a div tag to prevent possible conflicts with ajax plugins.
* Enhance: Adjust where core files are included on admin and frontend pages.

= 1.3.3 ( February 13, 2016 ) =
* New: Replaced the Flyout and Trigger color background options with an RGBA color picker allowing transparency in the background color.
* Enhance: Adjust conditional logic in admin fields, specifically in regards to the trigger type option.

* !! Reminder: On October 5, 2015, an important upgrade was required in v1.3.0 to move legacy flyout settings into their new fields in the database that are currently used since then. Make sure you have done this as that upgrade script and legacy Flyout code will be removed from the plugin. This will occur within or after April 2016 providing you a 6 month window from the original announcement. If you have already done this or did not use Flyouts prior to October 5, 2015, then you have nothing to worry about.

= 1.3.2 ( November 21, 2015 ) =
* Fix a bug where oembeds were not showing in the flyout.

= 1.3.1 ( November 5, 2015 ) =
* Attempt to correct an issue that caused a few users experiencing a server 500 (white screen) when activating the plugin.

= 1.3 ( October 5, 2015 ) = 
* Note #1: This is a major update and requires an update to existing Flyout meta data. This release removes the internal ACF Pro library. By removing the ACF library, we have reduced dependencies, reduce compatibility issues with other plugins, reduce plugin size by 75%, and improved performance by 40%. This is an important change going forward. Upon updating your plugin, you will see notice to upgrade your existing Flyouts to the new field arrays.
* Note #2: Before applying this update and upgrading the flyout fields, please take a backup of your database and or test in a staging environment first. In addition, if you are using a management system such as MainWP, you need to go into the site and finish the upgrade as it is not automatic and requires an admin action.

= CORE =
* Removed ACF library dependency
* Improved overall performance by 40%
* Decreased plugin sized by 75%
* Improve translation strings.
* Moved Flyout content to the default WP Editor.
* Adjust responsive visibility break points to better match responsive standards (480px and 768px).
* Moved options out of a tabbed UI in favor of separated metaboxes.


= NEW =
* Added option to allow Flyouts Triggers to open another page (URL) instead of a Flyout (Found in Trigger Settings).
* Added option to restrict Flyouts based on User Roles (Found in Flyout Settings).
* Add a global class, "flyout-close", to allow closing an active Flyout from any element. Ex: <span class="flyout-close">Close Me</span>


= DEV =
* New - Add support to extend page restrictions for additional post types using the filter bne_flyout_cmb_get_post_types().
* New - Add support to extend custom restrictions even further such as page templates, archive pages, a page meta_key, user ID, etc by using the filter bne_flyout_custom_restrictions().



= 1.2.9 ( Aug 19, 2015 ) = 
* Fix: WordPress v4.3 support and compatibility.




= 1.2.8 ( July 21, 2015 ) = 
* Fix: Image Triggers will now include alt meta information.
* Fix: In certain cases, inline CSS styles were being removed from the HTML tag when a flyout closes.
* New: If using a custom menu and content within a Flyout, you can now specify the order they appear.



= 1.2.7.1 ( April 23, 2015 ) =
* Security - Add additional sanitization checks on output. No threats were reported. This is just a precaution due to recent events with other plugins/themes.
* Update ACF to 5.2.3




= 1.2.7 ( April 19, 2015 ) =
* Fix/Enhancement: Removed forced "display:none" on the flyout and visibility check within sidr.js and css. This allows iframes and Google Maps to display properly after the Flyout opens. This is still experimental.
* New: Allow trigger positions to use em, px, or % units. If no unit type is specified it will default to %. This field is also a textfield and no longer numeric. Max characters allowed is 5, Therefore, you can now specify: 40px, 300px, 2%, 4em, etc.



= 1.2.6 ( March 21, 2015 ) =
* Fix: Flyouts not opening on Windows 8 devices that are touch enabled which can also use a mouse.



= 1.2.5 ( March 12, 2015 ) =
* Fix: Match trigger image output max-width to 200px as it is defined in the trigger settings tab.
* Fix: Compatibility fix with ACF v5.2.1
* Tweak: Changed Step value for trigger position from 10 to 1 in the trigger settings tab. Some users reported not being able to save with non-10 step values.
* Note: Update branding from Bluenotes Entertainment to BNE Creative ( Why? http://www.bnecreative.com/blog/introducing-bne-creative/ )



= 1.2.4 ( January 25, 2015 ) =
* New: Add option to restrict which pages the Flyout will be displayed on. This option is found under the Flyout Settings tab for each one.
* New: Now Localization Ready!
* Fix: CSS Bug with Chrome on Windows where the trigger buttons would jump around randomly while scrolling.



= 1.2.3 ( December 13, 2014 ) =
* Replaced auto-update script from AutoHosted to WP-Updates



= 1.2.2 ( December 9, 2014 ) =
* Fix: Adjust CSS output to account the size of the flyout while off screen. This should fix the slight delay between moving the page body and the flyout appearing for some users.
* Update to ACF 5.1.4



= 1.2.1 ( November 27, 2014 ) =
* Fix: Adjust the logic for browser scrolling when a Flyout is active and not. This also helps correct the issue with certain themes that use animations on elements.
* New: When a Flyout is opening, Triggers will fade out.



= 1.2 ( November 21, 2014 ) =
* Fix: Removed duplicated CSS class ID for trigger images.
* New: Add overlay to body when Flyout is open giving a shading effect.
* New: Allow Flyouts to be closed by clicking anywhere on the body, hence the added overlay.
* New: Added new locations for Flyouts and Triggers. Now they can be positioned on all four sides! Top, Right, Bottom, and Left.
* New: Added option to include a custom menu within the Flyout. This menu will be displayed below the Flyout content if also added.
* New: Added two action hooks for developers: 1) bne_flyout_content_before() - Adds custom content to the top of the flyout. 2) bne_flyout_content_after() - Adds custom content to the bottom of the flyout.
* Tweak: Moved the Flyout admin menu icon into register_post_type() -- no need to further add additional CSS to the admin head.
* Tweak: Adjusted the Flyout width setting. Reworded to also apply to height for top and bottom locations.
* Tweak: Close and Edit button css.
* Tweak: Cleaned and further optimized CSS.
* Tweak: Cleaned and further optimized JS.
* Tweak: Defined the break points for the trigger visibility options on the edit screen.
* Updated to ACF5.



= 1.1.2 ( August 18, 2014 ) =
* Fix: If using the slide displacement option, the utility classes: "sidr-open" and "flyout-content-id-{...}-open" were not being added to the body.



= 1.1.1 ( August 7, 2014 ) =
* Removed a conflict if another plugin is also using the font family "fontello".
* Added compatibility for the BNE WordPress Theme Framework v1.0
* Moved loading ACF to be called with the "after_setup_theme" hook. This allows the plugin to be activated if a theme already has ACF internally included such as the new ACFPro (v5).



= 1.1 (June 13, 2014) =
* Added new option under "Flyout Settings" to either have the Flyout "Slide" above the page content or "Push" the page content as normal.



= 1.0.1 (June 5, 2014) =
* Enhancement: Changed body position to fixed from absolute within jquery.sidr.min.js while flyout is active to prevent scrolling on the pushed body.
* FIX: Added "width:100%" to default trigger images for IE8.



= 1.0 (May 24, 2014) =
* First public relase