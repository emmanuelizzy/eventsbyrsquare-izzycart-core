<?php
/**
* @package Izzycart Function Code
**/

if ( ! defined( 'ABSPATH' ) )
	exit;


/********************************
* Custom Login Functions        *
********************************/

//Custom Login Style
function izzy_custom_login_load() {
	$plugin_url = IzzycartCore()->plugin_url();
	echo '<link rel="stylesheet" type="text/css" href="' . $plugin_url . 'includes/modules/login/assets/css/custom-login-styles-1.css" />';
}
add_action('login_head', 'izzy_custom_login_load');

//Login Shake OFF
function wpb_remove_loginshake() {
    remove_action('login_head', 'wp_shake_js', 12);
}
add_action('login_head', 'wpb_remove_loginshake');


//Logo to Login
function izzy_add_login_message() {
	$login_logo_url = IzzycartCore()->plugin_url() . 'includes/modules/login/assets/images/login-logo.png';
	$the_img_path = do_shortcode ( '<a href="[site-url-codi]"><div class="login-logo"><img src="' .$login_logo_url . '" draggable="false" width="auto" height="auto"/></div></a>' );
	return $the_img_path;
}
add_filter('login_message', 'izzy_add_login_message');

//Site_url Shotcode for above code
function izy_site_url_code() {
	return home_url();
}
add_shortcode('site-url-codi', 'izy_site_url_code');
//Changing Login Error Text
function custom_login_error_message() {
    return "Username or Password incorrect, please try again.";
}
add_filter('login_errors', 'custom_login_error_message');
