<?php
/**
* @package Izzycart Function Code
**/

if ( ! defined( 'ABSPATH' ) )
	exit;

/************************************
********Core Code *******************
*************************************/
/**
* Table Of Content
* 1. Hide Admin Bar
* 3. Changing Howdy Text
* 4. Remain Footer Backend Text
* 5. Rebranding
* 6. Defer parsing of javascript.
* 7. Remove Toolbar Items, Dashbaord Widget and Help Tab.
* 8. Removing Specific Menu Item
* 9. Send From Name and Email
* 10. Get Year for Website copyright
* 11. Disable Gutenberg Editor
* 12. Get SITE NAME
**/

/*************************
* 1. Hide Admin Bar      *
*************************/
show_admin_bar(false);


/********************************
* 3. Changing Howdy Text        *
********************************/

function change_howdy($translated, $text, $domain) {
    if (!is_admin() || 'default' != $domain)
    return $translated;

    if (false !== strpos($translated, 'Howdy'))
    return str_replace('Howdy', 'Welcome', $translated);

    return $translated;
}
add_filter('gettext', 'change_howdy', 10, 3);

/**************************************
* 4. Remain Footer Backend Text       *
***************************************/
function wpse_edit_footer() {
    add_filter( 'admin_footer_text', 'wpse_edit_text', 11 );
}
function wpse_edit_text($content) {
	$site_name = get_bloginfo( 'name' );
	$site_url = site_url();
    return 'Copyright &copy;'. '<a href="' . $site_url . ' " target="_blank">' . $site_name . '</a>' . '. All Rights Reserved';
}
add_action( 'admin_init', 'wpse_edit_footer' );

function change_footer_version() {
	$ver = get_bloginfo( 'version' );
	$my_email = 'mailto:lildwake@gmail.com';
	return 'By <a href="'.$my_email.'" target="_blank">Izzycart</a> '. '(v.'.$ver .')';
}
add_filter( 'update_footer', 'change_footer_version', 9999);

/**************************************
* 5. Rebranding                       *
***************************************/
function custom_admin_title( $admin_title ) {
    return str_replace( ' &#8212; WordPress', '', $admin_title );
}
add_filter( 'admin_title', 'custom_admin_title' );
add_filter( 'login_title', 'custom_admin_title' );

/**************************************
* 6. Defer parsing of javascript.     *
***************************************/

if (!(is_admin() )) {
    // function defer_parsing_of_js ( $url ) {
    //     if ( FALSE === strpos( $url, '.js' ) ) return $url;
    //     if ( strpos( $url, 'jquery' ) || strpos( $url, 'vendor' ) || strpos( $url, 'dist' ) ||  strpos( $url, 'owl.carousel' )  ) return $url;
    //     return "$url' defer ";
    //     // return "$url' defer onload='";
    // }
    // add_filter( 'clean_url', 'defer_parsing_of_js', 11, 1 );
}


/**************************************************************
* 7. Remove Toolbar Items, Dashbaord Widget and Help Tab.     *
***************************************************************/
//Tool Bar
function izzycart_remove_toolbar_node($wp_admin_bar) {
	$wp_admin_bar->remove_node('options-framework-parent');
	$wp_admin_bar->remove_node('updates');
	$wp_admin_bar->remove_node('comments');
	$wp_admin_bar->remove_node('new-content');
	$wp_admin_bar->remove_node('wp-logo');
}
add_action('admin_bar_menu', 'izzycart_remove_toolbar_node', 999);

//Dashboard Widgets
function remove_dashboard_widgets() {
	remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
	remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
	remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
}
add_action( 'wp_dashboard_setup', 'remove_dashboard_widgets' );
remove_action('welcome_panel', 'wp_welcome_panel');
remove_action('try_gutenberg_panel', 'wp_try_gutenberg_panel');

//Help Tab::UPDATED
function sendmunk_remove_help(){
    $screen = get_current_screen();
	$screen->remove_help_tabs();
}
add_action( 'admin_head', 'sendmunk_remove_help' );

/*************************************
* 8. Removing Specific Menu Item     *
**************************************/
function custom_menu_page_removing() {
    $menus_to_remove = [
        'the7-dashboard',
        'about-ultimate',
        'uavc',
        'swal-cf7-info',
        // 'wp-hide',
    ];

    $submenu_to_remove = [
        'edit.php'                          => 'the7-import-post-by-url',
        'edit.php?post_type=page'           => 'the7-import-page-by-url',
        'edit.php?post_type=dt_portfolio'   => 'the7-import-dt_portfolio-by-url',
    ];

    if ( count($menus_to_remove) > 0 ) {
        foreach ($menus_to_remove as $menu_slug) {
            @remove_menu_page($menu_slug);
        }
    }

    if ( count($submenu_to_remove) > 0 ) {
        foreach ($submenu_to_remove as $menu_slug => $submenu_slug) {
            @remove_submenu_page($menu_slug, $submenu_slug);
        }
    }
}

if ( ! IzzycartCore()->iamthatiam() ) {
    add_action( 'admin_init', 'custom_menu_page_removing' );
}

/*************************************
* 9. Send From Name and Email       *
**************************************/
// Function to change sender Email
function izzy_sender_email( $original_email_address ) {
	$get_sender_email = get_bloginfo( 'admin_email' );
    return $get_sender_email;
}
add_filter( 'wp_mail_from', 'izzy_sender_email' );
// Function to change sender name
function izzy_sender_name( $original_email_from ) {
	$original_email_from = get_bloginfo( 'name' );
    return strtoupper( $original_email_from );
}
add_filter( 'wp_mail_from_name', 'izzy_sender_name' );


///////////////////////////////////////////
// 10. Get Year for Website copyright   //
/////////////////////////////////////////
function izzycart_get_current_year () {
	return date('Y');
}
add_shortcode('izzy-getYear', 'izzycart_get_current_year');

///////////////////////////////////////
// 11. Disable Gutenberg Editor    //
///////////////////////////////////
require( dirname ( __FILE__ ) . '/core/LoadClassicEditor.php' );

///////////////////////////
// 12. Get SITE NAME   //
///////////////////////
function izzycart_get_site_name () {
	return get_bloginfo('name');
}
add_shortcode('izzy-getSiteName', 'izzycart_get_site_name');