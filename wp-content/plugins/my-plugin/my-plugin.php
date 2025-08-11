<?php
/**
 * Plugin Name: My Plugin
 * Description: Hi, this is my first plugin development.
 * Version: 1.0
 * Author: Nikhil Pandey
 * Author URI: https://nikhilpandey.in
 */

if (!defined('ABSPATH')) {
    header("Location: /plugin-devlopment");
    exit("Can't access");
}

// Debug or testing message (Not recommended in production)
echo 'Hi from Nikhil Pandey';


function my_plugin_activation(){
    // This will execute when user click on activate plugin
    global $wpdb,$table_prefix;
    $wp_emp=$table_prefix.'emp';

    $q="";
}
register_activation_hook(__FILE__,'my_plugin_activation');


function my_plugin_deactivation(){
    // This will  execute when user click on  deactivate plugin
}

register_deactivation_hook(__FILE__,'my_plugin_deactivation');



function my_sc_fun(){
    return 'Function Call';
}
add_shortcode('my-sc', 'my_sc_fun');