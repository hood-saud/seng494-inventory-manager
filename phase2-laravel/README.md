# Phase 2 — Laravel Inventory Manager

Laravel 12, PHP 8.2+, MySQL 8+ / MariaDB 10.4+, Composer 2. Enable PDO MySQL, mbstring, OpenSSL, fileinfo, tokenizer, XML/DOM, ctype and session. For tests also enable PDO SQLite. ZIP/cURL support is recommended for Composer.

## Install

Create an empty `inventory_laravel` MySQL database and a local database account with migration privileges limited to that database.

```sh
composer install
```

Copy `.env.example` to `.env` if it does not exist. Enter DB host, port, database, username and password. The example port is 3307; use the port on your machine. Then, on the initial installation:

```sh
php artisan key:generate
php artisan migrate --seed
php artisan inventory:create-admin admin@example.com
php artisan serve --host=127.0.0.1 --port=8002
```

Visit http://127.0.0.1:8002. The admin command asks for your chosen name and password and refuses to overwrite an existing account. Registration creates ordinary users only. Seeders add 3 fictional suppliers and 26 products, with no login credentials. Re-running the seeders does not duplicate these rows.

Windows commands and exact paths: `../START_HERE_AR.md`. Do not regenerate an existing app key when restarting the app. Do not run destructive migration-reset commands against data you need.

## Implemented requirements

- `Supplier::products()` hasMany and `Product::supplier()` belongsTo; foreign key with restricted deletion.
- Resource controllers/routes for both resources; separate store/update Form Requests for products and a shared SupplierRequest.
- Paginated lists and supplier-specific product list; eager loading avoids per-row supplier queries.
- Shared Blade layouts and field, stock-badge, flash and pagination components; CSRF, method spoofing, old input and field errors.
- Laravel Breeze **2.4.2** authentication scaffold from its official release: controllers, login Form Request, session handling, throttling, registration, logout and password/profile flows. It remains declared in Composer. Blade templates were customized to locally served CSS; there is no required Node build. Re-running `breeze:install` would overwrite custom screens and is not part of setup.
- Admin middleware on every product/supplier write and administration form; users may browse/search only. Registration cannot mass-assign roles.
- JPG/PNG/WebP product image, maximum 2 MB. Stored through Laravel Storage on the private `local` disk, with generated filenames. Authenticated image responses are served through `products.image`; **no `storage:link` is needed**. Replacing/deleting a product removes its old image.
- AJAX product search, supplier and low-stock filters, plus pagination without a page reload. Search is debounced, obsolete requests cancelled. A normal GET search form remains available without JavaScript.

## Tests

```sh
php artisan test
```

The default PHPUnit configuration uses a disposable in-memory SQLite database. The same suite was also checked against MySQL-compatible MariaDB. Real HTTP tests cover CSRF because Laravel disables that middleware during normal feature tests. See `../docs/TESTING.md` for the tested environment, results and limits.

## Local / public configuration

Keep `.env`, runtime files and uploads private. Public hosting must serve **only `public/`**, use HTTPS, set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` to the real URL and `SESSION_SECURE_COOKIE=true`. Use a separate migration account; the runtime account needs only the required CRUD operations on application tables. Give the process write access to `storage/` and `bootstrap/cache/`.

The demonstration mailer is `log`; password-reset messages go to a private local log, not to an email inbox. Configure a real mail service if deploying these flows. Keep logs inaccessible from the web. Deploy with `composer install --no-dev --optimize-autoloader`, `php artisan migrate --force` and `php artisan optimize`. Do not run seeders on production unless fictional demo data is intended. No deployment has been performed by this package.

AI disclosure, framework versions and licenses: `../docs/SOURCES.md`.
