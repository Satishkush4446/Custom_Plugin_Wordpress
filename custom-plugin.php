
<?php
/**
 * Plugin Name: Custom Plugin
 * Plugin URI: https://example.com/custom-plugin
 * Description: A sample WordPress plugin created for learning purposes.
 * Version: 1.0.0
 * Requires at least: 6.3.2
 * Requires PHP: 7.4
 * Author: Sample User
 * Author URI: https://example.com
 * License: GPL-2.0-or-later
 * Text Domain: custom-plugin
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Calling action hook to add menu
add_action("admin_menu", "cp_add_admin_menu");

//add menu
function cp_add_admin_menu(){
    add_menu_page("Custom plugin Menu", "Custom Plugin", "manage_options", "cp-plugin", "cp_handle_admin_menu", "dashicons-admin-home", 23);
}

//menu handle callback
function cp_handle_admin_menu(){
    echo "<h2>Welcome to Custom Plugin Menu</h2>";
}
