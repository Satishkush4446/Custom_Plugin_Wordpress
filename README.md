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
│   └── datatables.min.css
├── js/
│   ├── jquery.min.js
│   ├── bootstrap.min.js
│   └── datatables.min.js
└── images/
    └── palaceholder.jpg
```

---

## Commit History & Code Changes

### 1. `07c6883` — Custom plugin build (Add Plugin Menus in Admin) *(2026-12-21)*
- Initialized the repository with `README.md` and `custom-plugin.php`.
- Added the WordPress plugin header and direct-access guard (`if ( ! defined( 'ABSPATH' ) ) exit;`).
- Registered the top-level admin menu (`add_menu_page`) hooked to `admin_menu` with a basic callback.

### 2. `90f8de9` — Add Plugin Sub-Menus To Admin EMS *(2026-12-22)*
- Updated plugin metadata to **Employee Management System**.
- Registered the `Employee Management System` top-level menu (`employee-system`) and two sub-menus using `add_submenu_page`:
  - **Add Employee** (`employee-system`)
  - **List Employee** (`list-employee`)
- Added separate callback functions (`ems_crud_system` and `ems_list_employee`).

### 3. `b17f0f7` — Menus and Sub-Menus Layouts *(2026-12-23)*
- Defined `EMS_PLUGIN_PATH` (`plugin_dir_path(__FILE__)`) in `custom-plugin.php` and updated callbacks to `include_once` external layout templates.
- Created `pages/add-employee.php` and `pages/list-employee.php` to separate page HTML/UI from the main plugin file.

### 4. `a9713bf` — WordPress CRUD Plugin Development | Settings of Layout (Add, List) add-employee.php and list-employee.php *(2026-12-23)*
- Built out the Bootstrap panel/form layout in `pages/add-employee.php` with fields for `name`, `email`, `phoneNo`, `gender` (`male`, `female`, `other`), and `designation`.
- Built out the Bootstrap panel/table layout in `pages/list-employee.php` (`#tbl-employee`) with columns `#ID`, `#Name`, `#Email`, `#Gender`, `#Designation`, and `#Action` (`Edit`, `Delete`, `View` buttons) plus sample row markup.

### 5. `3d87647` — WordPress CRUD Plugin Development | Add CSS/JS /Images to Layouts *(2026-12-23)*
- Defined `EMS_PLUGIN_URL` (`plugin_dir_url(__FILE__)`) in `custom-plugin.php` for referencing local plugin assets.
- Added local `css/`, `js/`, and `images/` assets (`bootstrap.min.css`, `datatables.min.css`, `jquery.min.js`, `bootstrap.min.js`, `datatables.min.js`, `palaceholder.jpg`).
- Linked local Bootstrap, jQuery, and DataTables assets in `pages/add-employee.php` and `pages/list-employee.php`, and initialized `new DataTable('#tbl-employee')`.

### 6. `df625fc` — Document commit history and next steps in README *(2026-12-23)*
- Added project structure, descriptive commit history, and next-step roadmap to `README.md`.

### 7. `b6e58d3` — (#12) WordPress CRUD Plugin Development  | Plugin Activate - Create Table *(2026-12-24)*
- Registered a plugin activation hook (`register_activation_hook(__FILE__, "ems_create_table")`) in `custom-plugin.php`.
- Implemented `ems_create_table()` using `$wpdb->prefix` and `dbDelta()` (via `wp-admin/includes/upgrade.php`) to create the `{$table_prefix}ems_form_data` table with columns `id`, `name`, `email`, `phoneNo`, `gender` (`enum('male','female','other')`), and `designation`.
- Cleaned up an HTML comment in `pages/add-employee.php`.

### 8. `(#13) WordPress CRUD Plugin Development  | Plugin Deactivate - Drop Table` *(2026-12-24)*
- Registered a plugin deactivation hook (`register_deactivation_hook(__FILE__, "ems_drop_table")`) in `custom-plugin.php`.
- Implemented `ems_drop_table()` to run `DROP TABLE IF EXISTS {$table_prefix}ems_form_data` via `$wpdb->query($sql)`.
- **Hint**: Dropping tables on `register_deactivation_hook` is convenient for local development/testing, but in production it is safer to move `DROP TABLE` to `register_uninstall_hook` or `uninstall.php` so deactivating the plugin temporarily does not delete employee records.

---

## What's Next

- **Create (Add Employee)**: Update `pages/add-employee.php` form `action`/`method="post"`, add WordPress nonce verification (`wp_nonce_field` / `check_admin_referer`), sanitize inputs, and insert records via `$wpdb->insert()` into `{$wpdb->prefix}ems_form_data`.
- **Read (List Employees)**: Query records from `{$wpdb->prefix}ems_form_data` in `pages/list-employee.php` to populate `#tbl-employee` dynamically instead of the static sample row.
- **Update & Delete (Edit / View / Delete)**: Wire the `Edit`, `Delete`, and `View` action buttons to handle viewing, updating (`$wpdb->update()`), and deleting (`$wpdb->delete()`) employee records.
- **Asset cleanup**: Point `datatables.min.css` in `pages/list-employee.php` to `css/datatables.min.css` (currently referencing `js/datatables.min.css`), and consider loading CSS/JS via `admin_enqueue_scripts` (`wp_enqueue_style` / `wp_enqueue_script`).
