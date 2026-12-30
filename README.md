# Custom_Plugin_Wordpress — Employee Management System (EMS)

A custom WordPress CRUD plugin for managing employees from the WordPress Admin dashboard.

## Project Structure

```text
custom-plugin/
├── custom-plugin.php        # Plugin bootstrap, constants, and admin menu/submenu registration
├── pages/
│   ├── add-employee.php     # Add Employee form layout
│   └── list-employee.php    # Employee listing table layout (DataTables)
├── css/
│   ├── bootstrap.min.css
│   ├── datatables.min.css
│   └── custom.css
├── js/
│   ├── jquery.min.js
│   ├── bootstrap.min.js
│   ├── datatables.min.js
│   ├── jquery.validate.min.js
│   └── custom.js
└── images/
    └── palaceholder.jpg
```

---

## Commit History & Code Changes

### 1. `07c6883` — Custom plugin build (Add Plugin Menus in Admin) *(2026-12-21)*
- Initialized the repository with `README.md` and `custom-plugin.php`.
- Added the WordPress plugin header and direct-access guard (`if ( ! defined( 'ABSPATH' ) ) exit;`).
- Registered the top-level admin menu (`add_menu_page`) hooked to `admin_menu` with a basic callback.
- **Hint**: Always keep `if ( ! defined( 'ABSPATH' ) ) exit;` at the top of plugin PHP files so they cannot be executed directly via URL outside WordPress.

### 2. `90f8de9` — Add Plugin Sub-Menus To Admin EMS *(2026-12-22)*
- Updated plugin metadata to **Employee Management System**.
- Registered the `Employee Management System` top-level menu (`employee-system`) and two sub-menus using `add_submenu_page`:
  - **Add Employee** (`employee-system`)
  - **List Employee** (`list-employee`)
- Added separate callback functions (`ems_crud_system` and `ems_list_employee`).
- **Hint**: Passing the parent menu slug (`employee-system`) as the first submenu's `$menu_slug` replaces the duplicate top-level submenu label with **Add Employee** cleanly.

### 3. `b17f0f7` — Menus and Sub-Menus Layouts *(2026-12-23)*
- Defined `EMS_PLUGIN_PATH` (`plugin_dir_path(__FILE__)`) in `custom-plugin.php` and updated callbacks to `include_once` external layout templates.
- Created `pages/add-employee.php` and `pages/list-employee.php` to separate page HTML/UI from the main plugin file.
- **Hint**: Use `plugin_dir_path(__FILE__)` (`EMS_PLUGIN_PATH`) for PHP `include`/`require` calls and `plugin_dir_url(__FILE__)` (`EMS_PLUGIN_URL`) for browser URLs (CSS, JS, images)—never mix up filesystem paths and URLs.

### 4. `a9713bf` — WordPress CRUD Plugin Development | Settings of Layout (Add, List) add-employee.php and list-employee.php *(2026-12-23)*
- Built out the Bootstrap panel/form layout in `pages/add-employee.php` with fields for `name`, `email`, `phoneNo`, `gender` (`male`, `female`, `other`), and `designation`.
- Built out the Bootstrap panel/table layout in `pages/list-employee.php` (`#tbl-employee`) with columns `#ID`, `#Name`, `#Email`, `#Gender`, `#Designation`, and `#Action` (`Edit`, `Delete`, `View` buttons) plus sample row markup.
- **Hint**: Admin page templates are rendered inside WordPress's admin wrapper (`wp-admin`), so you can omit `<!DOCTYPE html>`, `<head>`, and `<body>` tags in `pages/*.php` and use `<div class="wrap">` to avoid CSS/layout conflicts with WordPress core.

### 5. `3d87647` — WordPress CRUD Plugin Development | Add CSS/JS /Images to Layouts *(2026-12-23)*
- Defined `EMS_PLUGIN_URL` (`plugin_dir_url(__FILE__)`) in `custom-plugin.php` for referencing local plugin assets.
- Added local `css/`, `js/`, and `images/` assets (`bootstrap.min.css`, `datatables.min.css`, `jquery.min.js`, `bootstrap.min.js`, `datatables.min.js`, `palaceholder.jpg`).
- Linked local Bootstrap, jQuery, and DataTables assets in `pages/add-employee.php` and `pages/list-employee.php`, and initialized `new DataTable('#tbl-employee')`.
- **Hint**: `plugin_dir_url(__FILE__)` already includes a trailing `/`, so write `EMS_PLUGIN_URL . 'css/bootstrap.min.css'` (no leading slash), and prefer `admin_enqueue_scripts` with `wp_enqueue_style()` / `wp_enqueue_script()` so WordPress manages jQuery and asset loading order.

### 6. `df625fc` — Document commit history and next steps in README *(2026-12-23)*
- Added project structure, descriptive commit history, and next-step roadmap to `README.md`.
- **Hint**: Keeping `README.md` updated alongside each commit makes it easy to track schema changes, hooks, and pending CRUD tasks.

### 7. `b6e58d3` — (#12) WordPress CRUD Plugin Development  | Plugin Activate - Create Table *(2026-12-24)*
- Registered a plugin activation hook (`register_activation_hook(__FILE__, "ems_create_table")`) in `custom-plugin.php`.
- Implemented `ems_create_table()` using `$wpdb->prefix` and `dbDelta()` (via `wp-admin/includes/upgrade.php`) to create the `{$table_prefix}ems_form_data` table with columns `id`, `name`, `email`, `phoneNo`, `gender` (`enum('male','female','other')`), and `designation`.
- Cleaned up an HTML comment in `pages/add-employee.php`.
- **Hint**: `dbDelta()` is strict about SQL formatting—always include two spaces after `PRIMARY KEY` (e.g. `PRIMARY KEY  (id)`) and put each column on its own line so future schema updates work smoothly. Also note `register_activation_hook` only runs when the plugin is activated (deactivate and re-activate if you edit the table SQL).

### 8. `b6b5e28` — (#13) WordPress CRUD Plugin Development  | Plugin Deactivate - Drop Table *(2026-12-24)*
- Registered a plugin deactivation hook (`register_deactivation_hook(__FILE__, "ems_drop_table")`) in `custom-plugin.php`.
- Implemented `ems_drop_table()` to run `DROP TABLE IF EXISTS {$table_prefix}ems_form_data` via `$wpdb->query($sql)`.
- **Hint**: Dropping tables on `register_deactivation_hook` is convenient for local development/testing, but in production it is safer to move `DROP TABLE` to `register_uninstall_hook` or `uninstall.php` so deactivating the plugin temporarily does not delete employee records.

### 9. `89dffa3` — Add hints for all commits in README *(2026-12-24)*
- Added practical **Hint** notes to every previous commit entry in `README.md`.

### 10. `1582d7b` — (#14) WordPress CRUD Plugin Development  | Add CSS / JS by Action Hook *(2026-12-25)*
- Registered `ems_add_plugin_assets()` on the `admin_enqueue_scripts` action hook in `custom-plugin.php`.
- Enqueued plugin styles (`ems-bootstrap-css`, `ems-datatables-css`) with `wp_enqueue_style()` and scripts (`ems-bootstrap-js`, `ems-datatable-js`, `ems-custom-js`) with `wp_enqueue_script()` using `array("jquery")` as a dependency.
- Created `js/custom.js` to initialize `new DataTable("#tbl-employee")`.
- Removed duplicate `<!DOCTYPE html>`, `<head>`, `<body>`, `<link>`, and `<script>` tags from `pages/add-employee.php` and `pages/list-employee.php` so they render cleanly inside WordPress Admin.
- **Hint**: WordPress loads jQuery in `noConflict` mode under `jQuery` (capital `Q`), so use `jQuery(function () { ... })` instead of `jquery(...)` in `js/custom.js`. Also, consider checking `$hook_suffix` inside `ems_add_plugin_assets($hook_suffix)` so Bootstrap/DataTables only load on your plugin's admin pages and don't affect other WordPress admin screens.

### 11. `8eb9a6c` — (#15) WordPress CRUD Plugin Development | Add Validation Using jQuery *(2026-12-25)*
- Added `css/custom.css` and `js/jquery.validate.min.js` and enqueued both (`ems-custom-css`, `ems-validate-js`) in `ems_add_plugin_assets()` in `custom-plugin.php`.
- Fixed `jquery(...)` to `jQuery(...)` in `js/custom.js` and initialized `jQuery("#ems-frm-add-employee").validate()` for client-side form validation.
- Updated `pages/add-employee.php` form (`id=ems-frm-add-employee`, `method="post"`, `action="javascript:void(0)"`) and added `required` attributes to `name`, `email`, and `designation` fields.
- **Hint**: Client-side jQuery Validation improves UX, but always pair it with server-side validation, sanitization (`sanitize_text_field()`, `sanitize_email()`), and WordPress nonce verification (`wp_nonce_field()` / `check_admin_referer()`) before inserting into the database. Also quote HTML attributes like `id="ems-frm-add-employee"` and restore a real `action` (or empty `action=""`) once you wire up PHP form submission.

### 12. `c027b78` — (#16) WordPress CRUD Plugin Development | What is Global Database Object *(2026-12-26)*
- Added `$wpdb` (WordPress Global Database Object) reference notes in `README.md` covering `insert_id`, `update()`, `delete()`, `get_results()`, `get_row()`, `get_var()`, and `prepare()`.
- **Hint**: The WordPress method for fetching multiple rows is `$wpdb->get_results()` (plural, with an `s`). Always use `$wpdb->prepare()` whenever passing user input into SQL queries (`get_results`, `get_row`, `get_var`, `query`) to prevent SQL injection, and use `global $wpdb;` inside functions before calling any `$wpdb` method.

### 13. `95408b4` — (#17) WordPress CRUD Plugin Development | Save Plugin Form Data *(2026-12-26)*
- Implemented POST form handling (`$_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_submit'])`) in `pages/add-employee.php`.
- Sanitized `name`, `email`, `phoneNo`, `gender`, and `designation` with `sanitize_text_field()` and inserted records into `{$wpdb->prefix}ems_form_data` using `$wpdb->insert()`.
- Checked `$wpdb->insert_id` to display Bootstrap `alert-success` / `alert-danger` status messages above the form.
- Updated `<form>` `action` to `<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?page=employee-system`, quoted `id="ems-frm-add-employee"`, and added `name="btn_submit"` to the Submit button.
- **Hint**: Add `wp_nonce_field()` inside the form and `check_admin_referer()` on submit for CSRF protection, use `sanitize_email()` for `$email`, and escape output with `esc_html($message)` / `esc_url(admin_url('admin.php?page=employee-system'))` instead of `$_SERVER['PHP_SELF']`.

### 14. `aefc071` — (#18) WordPress CRUD Plugin Development  | Display Data To List Page *(2026-12-29)*
- Queried all rows from `{$wpdb->prefix}ems_form_data` in `pages/list-employee.php` using `global $wpdb;` and `$wpdb->get_results(..., ARRAY_A)`.
- Replaced the static sample row in `#tbl-employee` with a `foreach` loop rendering `id`, `name`, `email`, `ucfirst(gender)`, and `designation`, plus a `"No Employee Found"` fallback when empty.
- Wired **Edit**, **Delete**, and **View** action links using query parameters (`admin.php?page=employee-system&action=edit|view&empId=...` and `admin.php?page=list-employee&action=delete&empId=...`).
- **Hint**: Escape all echoed database values with `esc_html()` and IDs with `absint()` to prevent XSS. Also, DataTables works best when `<tbody>` has no `colspan` row (DataTables shows its own empty-table message automatically if `<tbody>` is empty).

### 15. `(#19) WordPress CRUD Plugin Development | View Single Employee Data` *(2026-12-30)*
- Shortened the top-level admin menu title in `custom-plugin.php` from `"Employee Management System"` to `"Employee System"`.
- Added `$_GET['action']` (`view` / `edit`) and `$_GET['empId']` handling in `pages/add-employee.php`, fetching the single employee record with `$wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}ems_form_data WHERE id = %d", $empId), ARRAY_A)`.
- Updated the page heading, panel heading, form inputs (`readonly='readonly'`), `<select>` (`disabled='disabled'`), and Submit button visibility to support **View Employee** mode.
- **Hint**: Cast `$empId = absint($_GET['empId'])`, check `if (!empty($employee))` before accessing `$employee['name']` in case an invalid ID is passed, and escape prefilled values with `esc_attr()`.

---

## What's Next

- **Edit Employee**: Prefill `pages/add-employee.php` when `$action == 'edit'` and update the existing record with `$wpdb->update()` on submit.
- **Delete Employee**: Handle `action=delete&empId=...` in `pages/list-employee.php` with nonce verification (`wp_nonce_url` / `check_admin_referer`) and `$wpdb->delete()`.
- **Security hardening**: Add `wp_nonce_field()` / `check_admin_referer()` to `pages/add-employee.php`, use `sanitize_email()`, and escape output with `esc_html()` / `esc_attr()`.
- **Scope admin assets**: Check `$hook_suffix` in `ems_add_plugin_assets($hook_suffix)` so plugin CSS/JS only load on EMS admin pages.




Notes Extra
(#16) WordPress CRUD Plugin Development | What is Global Database Object

$wpdb->insert_id

// Update Command
$wpdb->update("<table name>", array(SET OF DATA), array(SET OF CONDITIONS))

// Delete Command
$wpdb->delete("<table name>", array(SET OF CONDITIONS))

// Select statements
$wpdb->get_result() // List all data

$wpdb->get_row() // single row data

$wpdb->get_var() //

$wpdb->prepare();

---

(#18) WordPress CRUD Plugin Development  | Display Data To List Page

```text
// Add Employee
http://localhost/yt/wordpress/wp-admin/admin.php?page=employee-system

// Edit Employee
http://localhost/yt/wordpress/wp-admin/admin.php?page=employee-system&action=edit&empId=1

// View Employee
http://localhost/yt/wordpress/wp-admin/admin.php?page=employee-system&action=view&empId=1

// Delete Employee
http://localhost/yt/wordpress/wp-admin/admin.php?page=list-employee&action=delete&empId=1
```
