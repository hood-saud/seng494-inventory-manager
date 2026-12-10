# Phase 1 — Custom MVC

PHP 8.2+ with PDO MySQL, mbstring, ctype and session; MySQL 8+ or MariaDB 10.4+.
No Composer packages, frontend libraries, framework or external assets are used.

1. Import `database/schema.sql`; it creates `inventory_mvc`, suppliers, products and users without dropping tables.
2. Give a dedicated database user SELECT/INSERT/UPDATE/DELETE on this database.
3. Copy `config/database.example.php` to `config/database.php`; enter your local connection settings. The example uses TCP `127.0.0.1:3307`.
4. Run `php scripts/create_user.php`. Choose `admin` for the manager and `user` for a read-only account. Password input is visible; use a private terminal. No account is seeded.
5. Run `php -S 127.0.0.1:8001 router.php`, keeping `router.php` in the command. Visit http://127.0.0.1:8001.

On XAMPP, replace `php` with `C:\xampp\php\php.exe`. Full Arabic instructions are in `../START_HERE_AR.md`.

## MVC and routes

`index.php` holds an allowlist of routes and methods. `core/Model.php` owns the prepared PDO executor; Product, Supplier and User extend it. Controllers coordinate models and views. Shared `views/layout/header.php` and `footer.php` wrap all screens.

For `products` and `suppliers`, the route is `index.php?route=RESOURCE.ACTION`:

| Action | Method | Access |
| --- | --- | --- |
| index | GET | Signed-in user |
| create, edit, confirmDelete | GET | Admin |
| store, update, delete | POST | Admin + CSRF |

Edit/update/confirmation/delete require a positive `id`. Login accepts GET/POST; logout accepts POST. A GET never deletes a record. Unknown routes return 404; wrong methods return 405.

## Security

Prepared statements bind all values; native prepares are enabled. Views escape user content with `htmlspecialchars`. Server validation covers name, SKU uniqueness, price, quantity, supplier existence, email and phone. Authentication uses password hashes, session ID regeneration, HttpOnly/SameSite cookies and a 30-minute idle limit. All POST requests require CSRF; every protected route enforces its role on the server. Five failed logins lock an existing account for 60 seconds. A foreign key prevents deleting a supplier in use.

Internal files are blocked by the development router and the included Apache `.htaccess`. For an Apache setup, serve this phase as its own root and ensure overrides are enabled; confirm the SQL/config files return 403/404. Do not expose the whole group repository as a website. Error details are logged rather than displayed. Use HTTPS for public deployment.

Tests and evidence: `../docs/TESTING.md`. AI assistance and sources: `../docs/SOURCES.md`.
