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

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (07c6883)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Direct access guard | `if ( ! defined( 'ABSPATH' ) ) { exit; }` | Block direct PHP file access outside WordPress |
| Hook into Admin Menu | `add_action( 'admin_menu', 'callback_fn' );` | Run menu registration when WP builds admin sidebar |
| Top-level Admin Page | `add_menu_page( $page_title, $menu_title, $capability, $menu_slug, $callback, $icon_url, $position );` | Add a new top-level menu item in WP Admin |

</details>

### 2. `90f8de9` — Add Plugin Sub-Menus To Admin EMS *(2026-12-22)*
- Updated plugin metadata to **Employee Management System**.
- Registered the `Employee Management System` top-level menu (`employee-system`) and two sub-menus using `add_submenu_page`:
  - **Add Employee** (`employee-system`)
  - **List Employee** (`list-employee`)
- Added separate callback functions (`ems_crud_system` and `ems_list_employee`).
- **Hint**: Passing the parent menu slug (`employee-system`) as the first submenu's `$menu_slug` replaces the duplicate top-level submenu label with **Add Employee** cleanly.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (90f8de9)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Sub-menu Admin Page | `add_submenu_page( $parent_slug, $page_title, $menu_title, $capability, $menu_slug, $callback );` | Attach child pages under a top-level admin menu |
| Replace default 1st child | Match `$menu_slug` to `$parent_slug` (`'employee-system'`) | Rename the auto-generated first submenu item cleanly |

</details>

### 3. `b17f0f7` — Menus and Sub-Menus Layouts *(2026-12-23)*
- Defined `EMS_PLUGIN_PATH` (`plugin_dir_path(__FILE__)`) in `custom-plugin.php` and updated callbacks to `include_once` external layout templates.
- Created `pages/add-employee.php` and `pages/list-employee.php` to separate page HTML/UI from the main plugin file.
- **Hint**: Use `plugin_dir_path(__FILE__)` (`EMS_PLUGIN_PATH`) for PHP `include`/`require` calls and `plugin_dir_url(__FILE__)` (`EMS_PLUGIN_URL`) for browser URLs (CSS, JS, images)—never mix up filesystem paths and URLs.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (b17f0f7)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Plugin folder path | `define( 'EMS_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );` | Get absolute server filesystem path (for PHP `include`) |
| Load template file | `include_once( EMS_PLUGIN_PATH . 'pages/add-employee.php' );` | Separate UI templates from main plugin bootstrap |

</details>

### 4. `a9713bf` — WordPress CRUD Plugin Development | Settings of Layout (Add, List) add-employee.php and list-employee.php *(2026-12-23)*
- Built out the Bootstrap panel/form layout in `pages/add-employee.php` with fields for `name`, `email`, `phoneNo`, `gender` (`male`, `female`, `other`), and `designation`.
- Built out the Bootstrap panel/table layout in `pages/list-employee.php` (`#tbl-employee`) with columns `#ID`, `#Name`, `#Email`, `#Gender`, `#Designation`, and `#Action` (`Edit`, `Delete`, `View` buttons) plus sample row markup.
- **Hint**: Admin page templates are rendered inside WordPress's admin wrapper (`wp-admin`), so you can omit `<!DOCTYPE html>`, `<head>`, and `<body>` tags in `pages/*.php` and use `<div class="wrap">` to avoid CSS/layout conflicts with WordPress core.

<details>
<summary><strong>Quick Revision: Concepts &amp; Patterns (a9713bf)</strong></summary>

| Concept | Pattern / Markup | Purpose |
| :--- | :--- | :--- |
| Bootstrap Form Layout | `.panel.panel-primary` + `.form-group` + `.form-control` | Structure Add Employee inputs cleanly |
| Table Layout | `<table class="table" id="tbl-employee"><thead>...</thead><tbody>...</tbody></table>` | Prepare table structure for DataTables |

</details>

### 5. `3d87647` — WordPress CRUD Plugin Development | Add CSS/JS /Images to Layouts *(2026-12-23)*
- Defined `EMS_PLUGIN_URL` (`plugin_dir_url(__FILE__)`) in `custom-plugin.php` for referencing local plugin assets.
- Added local `css/`, `js/`, and `images/` assets (`bootstrap.min.css`, `datatables.min.css`, `jquery.min.js`, `bootstrap.min.js`, `datatables.min.js`, `palaceholder.jpg`).
- Linked local Bootstrap, jQuery, and DataTables assets in `pages/add-employee.php` and `pages/list-employee.php`, and initialized `new DataTable('#tbl-employee')`.
- **Hint**: `plugin_dir_url(__FILE__)` already includes a trailing `/`, so write `EMS_PLUGIN_URL . 'css/bootstrap.min.css'` (no leading slash), and prefer `admin_enqueue_scripts` with `wp_enqueue_style()` / `wp_enqueue_script()` so WordPress manages jQuery and asset loading order.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (3d87647)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Plugin public URL | `define( 'EMS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );` | Get browser-accessible base URL for CSS/JS/images |
| Init DataTable | `new DataTable('#tbl-employee');` | Add search, pagination, and sorting to HTML table |

</details>

### 6. `df625fc` — Document commit history and next steps in README *(2026-12-23)*
- Added project structure, descriptive commit history, and next-step roadmap to `README.md`.
- **Hint**: Keeping `README.md` updated alongside each commit makes it easy to track schema changes, hooks, and pending CRUD tasks.

### 7. `b6e58d3` — (#12) WordPress CRUD Plugin Development  | Plugin Activate - Create Table *(2026-12-24)*
- Registered a plugin activation hook (`register_activation_hook(__FILE__, "ems_create_table")`) in `custom-plugin.php`.
- Implemented `ems_create_table()` using `$wpdb->prefix` and `dbDelta()` (via `wp-admin/includes/upgrade.php`) to create the `{$table_prefix}ems_form_data` table with columns `id`, `name`, `email`, `phoneNo`, `gender` (`enum('male','female','other')`), and `designation`.
- Cleaned up an HTML comment in `pages/add-employee.php`.
- **Hint**: `dbDelta()` is strict about SQL formatting—always include two spaces after `PRIMARY KEY` (e.g. `PRIMARY KEY  (id)`) and put each column on its own line so future schema updates work smoothly. Also note `register_activation_hook` only runs when the plugin is activated (deactivate and re-activate if you edit the table SQL).

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#12 / b6e58d3)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Activation Hook | `register_activation_hook( __FILE__, 'ems_create_table' );` | Run setup code once when plugin is activated |
| Table Prefix | `global $wpdb; $table_prefix = $wpdb->prefix;` | Match WordPress's configured table prefix (e.g. `wp_`) |
| Create / Update Table | `include_once ABSPATH . 'wp-admin/includes/upgrade.php'; dbDelta( $sql );` | Safely create or alter custom DB tables |

</details>

### 8. `b6b5e28` — (#13) WordPress CRUD Plugin Development  | Plugin Deactivate - Drop Table *(2026-12-24)*
- Registered a plugin deactivation hook (`register_deactivation_hook(__FILE__, "ems_drop_table")`) in `custom-plugin.php`.
- Implemented `ems_drop_table()` to run `DROP TABLE IF EXISTS {$table_prefix}ems_form_data` via `$wpdb->query($sql)`.
- **Hint**: Dropping tables on `register_deactivation_hook` is convenient for local development/testing, but in production it is safer to move `DROP TABLE` to `register_uninstall_hook` or `uninstall.php` so deactivating the plugin temporarily does not delete employee records.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#13 / b6b5e28)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Deactivation Hook | `register_deactivation_hook( __FILE__, 'ems_drop_table' );` | Run cleanup when plugin is deactivated |
| Execute Raw SQL | `$wpdb->query( "DROP TABLE IF EXISTS {$table_prefix}ems_form_data" );` | Run DDL/custom SQL queries via `$wpdb` |

</details>

### 9. `89dffa3` — Add hints for all commits in README *(2026-12-24)*
- Added practical **Hint** notes to every previous commit entry in `README.md`.

### 10. `1582d7b` — (#14) WordPress CRUD Plugin Development  | Add CSS / JS by Action Hook *(2026-12-25)*
- Registered `ems_add_plugin_assets()` on the `admin_enqueue_scripts` action hook in `custom-plugin.php`.
- Enqueued plugin styles (`ems-bootstrap-css`, `ems-datatables-css`) with `wp_enqueue_style()` and scripts (`ems-bootstrap-js`, `ems-datatable-js`, `ems-custom-js`) with `wp_enqueue_script()` using `array("jquery")` as a dependency.
- Created `js/custom.js` to initialize `new DataTable("#tbl-employee")`.
- Removed duplicate `<!DOCTYPE html>`, `<head>`, `<body>`, `<link>`, and `<script>` tags from `pages/add-employee.php` and `pages/list-employee.php` so they render cleanly inside WordPress Admin.
- **Hint**: WordPress loads jQuery in `noConflict` mode under `jQuery` (capital `Q`), so use `jQuery(function () { ... })` instead of `jquery(...)` in `js/custom.js`. Also, consider checking `$hook_suffix` inside `ems_add_plugin_assets($hook_suffix)` so Bootstrap/DataTables only load on your plugin's admin pages and don't affect other WordPress admin screens.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#14 / 1582d7b)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Admin Asset Hook | `add_action( 'admin_enqueue_scripts', 'ems_add_plugin_assets' );` | Load CSS/JS properly inside WP Admin |
| Enqueue CSS | `wp_enqueue_style( $handle, $src, $deps, $ver, $media );` | Register &amp; load stylesheet without duplicates |
| Enqueue JS | `wp_enqueue_script( $handle, $src, array( 'jquery' ), $ver );` | Load script after its dependencies (e.g. `jquery`) |

</details>

### 11. `8eb9a6c` — (#15) WordPress CRUD Plugin Development | Add Validation Using jQuery *(2026-12-25)*
- Added `css/custom.css` and `js/jquery.validate.min.js` and enqueued both (`ems-custom-css`, `ems-validate-js`) in `ems_add_plugin_assets()` in `custom-plugin.php`.
- Fixed `jquery(...)` to `jQuery(...)` in `js/custom.js` and initialized `jQuery("#ems-frm-add-employee").validate()` for client-side form validation.
- Updated `pages/add-employee.php` form (`id=ems-frm-add-employee`, `method="post"`, `action="javascript:void(0)"`) and added `required` attributes to `name`, `email`, and `designation` fields.
- **Hint**: Client-side jQuery Validation improves UX, but always pair it with server-side validation, sanitization (`sanitize_text_field()`, `sanitize_email()`), and WordPress nonce verification (`wp_nonce_field()` / `check_admin_referer()`) before inserting into the database. Also quote HTML attributes like `id="ems-frm-add-employee"` and restore a real `action` (or empty `action=""`) once you wire up PHP form submission.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#15 / 8eb9a6c)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| WP jQuery Wrapper | `jQuery(function () { ... });` | Run DOM-ready code safely in WP `noConflict` mode |
| jQuery Validation | `jQuery('#ems-frm-add-employee').validate();` | Validate `required` / `type="email"` fields client-side |

</details>

### 12. `c027b78` — (#16) WordPress CRUD Plugin Development | What is Global Database Object *(2026-12-26)*
- Added `$wpdb` (WordPress Global Database Object) reference notes in `README.md` covering `insert_id`, `update()`, `delete()`, `get_results()`, `get_row()`, `get_var()`, and `prepare()`.
- **Hint**: The WordPress method for fetching multiple rows is `$wpdb->get_results()` (plural, with an `s`). Always use `$wpdb->prepare()` whenever passing user input into SQL queries (`get_results`, `get_row`, `get_var`, `query`) to prevent SQL injection, and use `global $wpdb;` inside functions before calling any `$wpdb` method.

<details>
<summary><strong>Quick Revision: `$wpdb` Cheat Sheet (#16 / c027b78)</strong></summary>

| Operation | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Insert &amp; get ID | `$wpdb->insert( $table, $data ); $id = $wpdb->insert_id;` | Insert row and read auto-increment ID |
| Update row(s) | `$wpdb->update( $table, $data, $where );` | Update matching rows safely |
| Delete row(s) | `$wpdb->delete( $table, $where );` | Delete matching rows safely |
| Read many / one / value | `$wpdb->get_results()` / `$wpdb->get_row()` / `$wpdb->get_var()` | Fetch table rows, single row, or single scalar |
| Prepare SQL | `$wpdb->prepare( $query, ...$args )` | Bind `%d` / `%s` parameters to prevent SQL injection |

</details>

### 13. `95408b4` — (#17) WordPress CRUD Plugin Development | Save Plugin Form Data *(2026-12-26)*
- Implemented POST form handling (`$_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_submit'])`) in `pages/add-employee.php`.
- Sanitized `name`, `email`, `phoneNo`, `gender`, and `designation` with `sanitize_text_field()` and inserted records into `{$wpdb->prefix}ems_form_data` using `$wpdb->insert()`.
- Checked `$wpdb->insert_id` to display Bootstrap `alert-success` / `alert-danger` status messages above the form.
- Updated `<form>` `action` to `<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?page=employee-system`, quoted `id="ems-frm-add-employee"`, and added `name="btn_submit"` to the Submit button.
- **Hint**: Add `wp_nonce_field()` inside the form and `check_admin_referer()` on submit for CSRF protection, use `sanitize_email()` for `$email`, and escape output with `esc_html($message)` / `esc_url(admin_url('admin.php?page=employee-system'))` instead of `$_SERVER['PHP_SELF']`.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#17 / 95408b4)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Detect POST Submit | `if ( $_SERVER['REQUEST_METHOD'] === 'POST' && isset( $_POST['btn_submit'] ) )` | Run save logic only when form is submitted |
| Sanitize Input | `sanitize_text_field( $_POST['name'] );` | Strip tags/invalid chars before saving |
| Insert into DB | `$wpdb->insert( "{$wpdb->prefix}ems_form_data", array( 'name' => $name, ... ) );` | Insert sanitized form data into custom table |
| Verify Insert | `$last_inserted_id = $wpdb->insert_id;` | Confirm row creation (`> 0`) for alert feedback |

</details>

### 14. `aefc071` — (#18) WordPress CRUD Plugin Development  | Display Data To List Page *(2026-12-29)*
- Queried all rows from `{$wpdb->prefix}ems_form_data` in `pages/list-employee.php` using `global $wpdb;` and `$wpdb->get_results(..., ARRAY_A)`.
- Replaced the static sample row in `#tbl-employee` with a `foreach` loop rendering `id`, `name`, `email`, `ucfirst(gender)`, and `designation`, plus a `"No Employee Found"` fallback when empty.
- Wired **Edit**, **Delete**, and **View** action links using query parameters (`admin.php?page=employee-system&action=edit|view&empId=...` and `admin.php?page=list-employee&action=delete&empId=...`).
- **Hint**: Escape all echoed database values with `esc_html()` and IDs with `absint()` to prevent XSS. Also, DataTables works best when `<tbody>` has no `colspan` row (DataTables shows its own empty-table message automatically if `<tbody>` is empty).

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#18 / aefc071)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Fetch All Rows | `$wpdb->get_results( "SELECT * FROM {$wpdb->prefix}ems_form_data", ARRAY_A );` | Return all records as associative arrays |
| Format String | `ucfirst( $emp['gender'] );` | Capitalize first letter for display |
| Action URL Routing | `admin.php?page=employee-system&action=view&empId=...` | Pass `action` &amp; `empId` via query string |

</details>

### 15. `70e7ac2` — (#19) WordPress CRUD Plugin Development | View Single Employee Data *(2026-12-30)*
- Shortened the top-level admin menu title in `custom-plugin.php` from `"Employee Management System"` to `"Employee System"`.
- Added `$_GET['action']` (`view` / `edit`) and `$_GET['empId']` handling in `pages/add-employee.php`, fetching the single employee record with `$wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}ems_form_data WHERE id = %d", $empId), ARRAY_A)`.
- Updated the page heading, panel heading, form inputs (`readonly='readonly'`), `<select>` (`disabled='disabled'`), and Submit button visibility to support **View Employee** mode.
- **Hint**: Cast `$empId = absint($_GET['empId'])`, check `if (!empty($employee))` before accessing `$employee['name']` in case an invalid ID is passed, and escape prefilled values with `esc_attr()`.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#19 / 70e7ac2)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Check URL params | `isset( $_GET['action'] ) && isset( $_GET['empId'] )` | Detect `view` / `edit` mode safely |
| Safe SQL binding | `$wpdb->prepare( "SELECT * FROM {$wpdb->prefix}ems_form_data WHERE id = %d", $empId )` | Prevent SQL injection (`%d` = int, `%s` = string) |
| Fetch single row | `$wpdb->get_row( $prepared_sql, ARRAY_A )` | Return 1 record as associative array |
| Read-only UI | `readonly="readonly"` / `disabled="disabled"` / `selected` | Lock form fields in `view` mode |

</details>

### 16. `ccd14d7` — Add collapsible Quick Revision cheat sheets for all commits in README *(2026-12-30)*
- Added collapsible `<details>` **Quick Revision: Concepts & Functions** tables to all commit entries in `README.md`.

### 17. `4719da5` — (#20) WordPress CRUD Plugin Development | Update Employee Data Function *(2026-12-30)*
- Added Edit/Update handling in `pages/add-employee.php` when `$_GET['action']` is set on form submission (`$wpdb->update()` against `{$wpdb->prefix}ems_form_data` matching `array("id" => $empId)`), keeping `$wpdb->insert()` in the `else` branch for new employees.
- Updated headings (`"Update Employee"`), `<form action="...">` (`admin.php?page=employee-system&action=edit&empId=...` vs `admin.php?page=employee-system`), field prefill conditions (`$action == 'view' || $action == 'edit'`), and button text (`Update` vs `Submit`).
- **Hint**: Because `$_GET['action']` and `$employee` are read at the top of `pages/add-employee.php` before the `POST` update runs, re-fetch `$employee` after `$wpdb->update()` (or check `$_GET['action'] === 'edit'` specifically, sanitize `$empId = absint($_GET['empId'])`, and verify `$updated !== false`) so the form immediately displays the newly saved values.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#20 / 4719da5)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Update DB Row | `$wpdb->update( $table, $data_array, $where_array );` | Update existing employee matching `array( 'id' => $empId )` |
| Branch Add vs Edit | `if ( isset( $_GET['action'] ) ) { ... } else { ... }` | Reuse one form handler for both Update and Insert |
| Dynamic Form Action | `admin.php?page=employee-system&action=edit&empId=...` | Preserve `action=edit` &amp; `empId` across POST submit |
| Multi-mode Prefill | `if ( $action == 'view' \|\| $action == 'edit' )` | Populate inputs &amp; `<select>` for both View and Edit |

</details>

### 18. `(#21) WordPress CRUD Plugin Development  | Delete Employee Data Function` *(2026-12-31)*
- Added POST delete handling in `pages/list-employee.php` before fetching the employee list, calling `$wpdb->delete("{$wpdb->prefix}ems_form_data", array("id" => intval($_POST['emp_del_id'])))` and setting a success `$message`.
- Added a per-row hidden `<form id="frm-delete-employee-...">` with `emp_del_id` and wired the **Delete** button to `confirm('Are you sure want to delete')` + `jQuery('#frm-delete-employee-...').submit()`.
- Rendered a Bootstrap `alert-success` banner when `$message` is non-empty.
- **Hint**: Using `POST` instead of `GET` for delete is a great practice; take it one step further by adding `wp_nonce_field('ems_delete_emp_' . $emp['id'])` inside the delete form and `check_admin_referer('ems_delete_emp_' . intval($_POST['emp_del_id']))` on POST, and use `esc_url(admin_url('admin.php?page=list-employee'))` as the form `action`.

<details>
<summary><strong>Quick Revision: Concepts &amp; Functions (#21)</strong></summary>

| Concept | Function / Syntax | Purpose |
| :--- | :--- | :--- |
| Delete DB Row | `$wpdb->delete( $table, array( 'id' => intval( $_POST['emp_del_id'] ) ) );` | Delete a specific record safely by integer ID |
| Sanitize Int ID | `intval( $_POST['emp_del_id'] );` | Ensure submitted ID is an integer before querying |
| Confirm + POST Submit | `if(confirm('...')) { jQuery('#frm-delete-employee-ID').submit(); }` | Ask confirmation and submit hidden POST form instead of GET link |
| Post-Delete Refresh | Run `$wpdb->delete(...)` *before* `$wpdb->get_results(...)` | Ensure the table immediately reflects the deletion |

</details>

---

## What's Next

- **Security hardening**: Add `wp_nonce_field()` / `check_admin_referer()` to both `pages/add-employee.php` and `pages/list-employee.php`, cast IDs with `absint()`, use `sanitize_email()`, and escape output with `esc_html()` / `esc_attr()` / `esc_url()`.
- **Scope admin assets**: Check `$hook_suffix` in `ems_add_plugin_assets($hook_suffix)` so Bootstrap/DataTables CSS & JS only load on EMS admin pages.
- **Polish & UX**: Re-fetch `$employee` after `$wpdb->update()` in `pages/add-employee.php` and remove the `colspan='6'` fallback row in `pages/list-employee.php` so DataTables handles empty states cleanly.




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
