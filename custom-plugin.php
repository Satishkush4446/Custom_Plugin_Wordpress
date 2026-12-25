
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



register_activation_hook(__FILE__, "ems_create_table");

function ems_create_table(){

    global $wpdb;
    $table_prefix = $wpdb->prefix; // wp_

    $sql ="
        CREATE TABLE {$table_prefix}ems_form_data (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(120) DEFAULT NULL,
            `email` varchar(80) DEFAULT NULL,
            `phoneNo` varchar(50) DEFAULT NULL,
            `gender` enum('male','female','other') DEFAULT NULL,
            `designation` varchar(50) DEFAULT NULL,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";

    include_once ABSPATH . "wp-admin/includes/upgrade.php";

    dbDelta($sql);

}

//plugin deactivation
register_deactivation_hook(__FILE__, "ems_drop_table");

function ems_drop_table(){

    global $wpdb;
    $table_prefix = $wpdb->prefix;

    $sql = " DROP TABLE IF EXISTS {$table_prefix}ems_form_data"; //WP_ems_form_data

    $wpdb->query($sql);

}

// Add CSS/JS to plugin
add_action("admin_enqueue_scripts", "ems_add_plugin_assets");

function ems_add_plugin_assets() {

    // Style (CSS)
    // Syntax:
    // wp_enqueue_style( string $handle, string $src = '', string[] $deps = array(), string|bool|null $ver = false, string $media = 'all' )

    wp_enqueue_style("ems-bootstrap-css", EMS_PLUGIN_URL . "css/bootstrap.min.css", array(), "1.0.0", "all");
    wp_enqueue_style("ems-datatables-css", EMS_PLUGIN_URL . "css/datatables.min.css", array(), "1.0.0", "all");
    wp_enqueue_style("ems-custom-css", EMS_PLUGIN_URL . "css/custom.css", array(), "1.0.0", "all");



    // js (javascript plugin files)
    // syntax 
    // wp_enqueue_script( string $handle, string $src = '', string[] $deps = array(), string|bool|null $ver = false, array|bool $args = array() )

    wp_enqueue_script("ems-bootstrap-js", EMS_PLUGIN_URL."js/bootstrap.min.js", array("jquery"), "1.0.0");
    wp_enqueue_script("ems-datatable-js", EMS_PLUGIN_URL."js/datatables.min.js", array("jquery"), "1.0.0");
    wp_enqueue_script("ems-validate-js", EMS_PLUGIN_URL."js/jquery.validate.min.js", array("jquery"), "1.0.0");
    wp_enqueue_script("ems-custom-js", EMS_PLUGIN_URL."js/custom.js", array("jquery"), "1.0.0");

}