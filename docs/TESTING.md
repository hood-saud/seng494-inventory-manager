# Verification record

Date: **9 December 2026**. These are automated checks performed by ChatGPT/Codex, not an attestation of tests performed by the students.

Environment: Linux, PHP 8.3.11, Laravel 12.74.0, Breeze 2.4.2, Composer 2.11.3, MariaDB 11.8.6 (MySQL-compatible PDO driver), and SQLite for the isolated feature suite. The student's Windows/XAMPP machine was not accessed during this work.

| Check | Observed result |
| --- | --- |
| Laravel authentication, profile and inventory feature suite | **39 passed, 169 assertions**, on SQLite and on MariaDB |
| Real HTTP custom MVC checks | Passed: login/logout, admin/user permissions, product and supplier CRUD, validation, duplicate SKU, foreign-key deletion restriction, escaping, CSRF and internal-file restrictions |
| Real HTTP Laravel checks | Passed: login/logout, actual CSRF rejection and private-file routing |
| Composer manifest and lock validation | Passed with `composer validate --strict` |
| PHP syntax | All 106 packaged PHP source files passed `php -l` |
| Extracted source archive | Bootstrapped successfully; the same 39 tests passed using copied locked dependencies. A new network download of dependencies was not tested. |
| GitHub Actions workflow | Included for future pushes/PRs; no remote workflow run is claimed |
| Browser interaction, responsive appearance and client-side AJAX execution | **Not verified**: installed browser launcher had no browser executable |
| Public hosting and team screen recording | **Not performed** |

The Laravel feature tests exercise Form Requests, old input, product/supplier pagination, AJAX partial responses, both relationship methods, restricted deletes, uploads, replacement/deletion cleanup, rejected non-images/oversized files, escaping, SQL payloads, role injection, password hashing/limits and repeatable seeders. Framework tests normally bypass CSRF, so the separate HTTP checks also verify the real middleware. Passing server-side AJAX tests does not prove the JavaScript works in a browser.

## Re-run the Laravel suite

After the local installation:

```sh
cd phase2-laravel
php artisan test
```

The default `phpunit.xml` uses an in-memory SQLite database. Enable PDO SQLite. Do not override the test database with a database containing data you need; the tests recreate tables.

The optional `tests/http_smoke.py` is for disposable local installations of both phases, never production. It expects `admin@example.com` with role `admin` and `user@example.com` with role `user`, both using the password supplied in the `INVENTORY_TEST_PASSWORD` environment variable. Both servers must be running. It creates/removes temporary fictional data and exercises failed requests. The private test harness used for this verification generated disposable credentials outside the project; those credentials and databases are not included.

## Team browser checklist

Record your own results and actual date after testing on Windows:

- [ ] Sign in to each phase as admin; add a supplier and product, edit quantity, then delete both using confirmation pages.
- [ ] Submit an invalid price and duplicate SKU; confirm useful errors and preserved values.
- [ ] Try to delete a supplier that still has products; deletion must be refused.
- [ ] Sign in as an ordinary user; direct creation/edit/deletion requests must be denied.
- [ ] In Laravel, upload a PNG/JPG/WebP, replace it, and confirm the image displays after refreshing.
- [ ] Type in product search; results should change without a full page reload. Check supplier/low-stock filters and pagination, then disable JavaScript and check the ordinary Search button.
- [ ] Check both layouts on a narrow/mobile window and check the browser console for errors.
- [ ] Confirm internal files are inaccessible and log out of both applications.

Tester / date / results / actual issue or PR links: **pending team review**.
