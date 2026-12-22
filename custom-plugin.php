
<?php
/**
 * Plugin Name: Employee Management System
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
        "ems-add-employee",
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
    echo "<h2>Welcome to Add Employee</h2>";
}

// SubMenu callback function.
function ems_list_employee() {
    echo "<h2>Welcome to List Employee System</h2>";
}
