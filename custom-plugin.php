
<?php
/**
 * Plugin Name: Employee Management System
 * Plugin URI: https://example.com/custom-plugin
 * Description: This is a CRUD Employee Management System.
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

// use to get the current file path
define("EMS_PLUGIN_PATH", plugin_dir_path(__FILE__));

// use to get the current file URL
define("EMS_PLUGIN_URL", plugin_dir_url(__FILE__));

// Calling action hook to add menu.
add_action( "admin_menu", "cp_add_admin_menu" );

// Add menu.


function cp_add_admin_menu() {
    // Syntax:
// add_menu_page( string $page_title, string $menu_title, string $capability, string $menu_slug, callable|string|null $callback = '', string $icon_url = '', int|float $position = null ): string

    add_menu_page(
        "Employee System",
        "Employee Management System",
        "manage_options",
        "employee-system",
        "ems_crud_system",
        "dashicons-admin-home",
        23
    );

    // Sub menus.
    // Syntax:
    // add_submenu_page( string $parent_slug, string $page_title, string $menu_title, string $capability, string $menu_slug, callable|string|null $callback = '', int|float $position = null ): string|false

    add_submenu_page(
        "employee-system",
        "Add Employee",
        "Add Employee",
        "manage_options",
        "employee-system",
        "ems_crud_system"
    );

    add_submenu_page(
        "employee-system",
        "List Employee",
        "List Employee",
        "manage_options",
        "list-employee",
        "ems_list_employee"
    );
}

// Menu handle callback.
function ems_crud_system() {
    //concatination to link page
    include_once(EMS_PLUGIN_PATH."pages/add-employee.php");
}

// SubMenu callback function.
function ems_list_employee() {

    include_once(EMS_PLUGIN_PATH."pages/list-employee.php");
}


