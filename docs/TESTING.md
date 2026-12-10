# Verification record

Date: **9 December 2026**. The first section records automated checks performed by ChatGPT/Codex. The separate manual section records only the checks HOUD reported completing during guided setup.

Automated environment: Linux, PHP 8.3.11, Laravel 12.74.0, Breeze 2.4.2, Composer 2.11.3, MariaDB 11.8.6 (MySQL-compatible PDO driver), and SQLite for the isolated feature suite. ChatGPT/Codex did not directly access the student's Windows/XAMPP machine.

| Check | Observed result |
| --- | --- |
| Laravel authentication, profile and inventory feature suite | **39 passed, 169 assertions**, on SQLite and on MariaDB |
| Real HTTP custom MVC checks | Passed: login/logout, admin/user permissions, product and supplier CRUD, validation, duplicate SKU, foreign-key deletion restriction, escaping, CSRF and internal-file restrictions |
| Real HTTP Laravel checks | Passed: login/logout, actual CSRF rejection and private-file routing |
| Composer manifest and lock validation | Passed with `composer validate --strict` |
| PHP syntax | All 106 packaged PHP source files passed `php -l` |
| Extracted source archive | Bootstrapped successfully; the same 39 tests passed using copied locked dependencies. A new network download of dependencies was not tested. |
| GitHub Actions workflow | [First push run passed](https://github.com/hood-saud/seng494-inventory-manager/actions/runs/48300435532), at commit `cb7fd25a1df5bb6e6738bf2efe93190bc1afa9e5`: PHP syntax, locked dependency installation and Laravel tests |
| Automated browser interaction and responsive appearance | **Not verified automatically**: installed browser launcher had no browser executable; see HOUD's manual results below |
| Public hosting and team screen recording | **Not performed** |

The Laravel feature tests exercise Form Requests, old input, product/supplier pagination, AJAX partial responses, both relationship methods, restricted deletes, uploads, replacement/deletion cleanup, rejected non-images/oversized files, escaping, SQL payloads, role injection, password hashing/limits and repeatable seeders. Framework tests normally bypass CSRF, so the separate HTTP checks also verify the real middleware. Passing server-side AJAX tests does not prove the JavaScript works in a browser.

## Manual checks reported by HOUD

Tester: **HOUD SAUD ALSHAMMRI — 202206724**. Date: **9 December 2026**. Environment: local Windows/XAMPP with database port 3307. These results were reported by HOUD in the guided setup conversation, not observed through remote browser control.

| Check | Reported result |
| --- | --- |
| MVC setup and administrator login | Passed |
| MVC supplier creation | Passed |
| MVC product creation, listing, price/quantity update and confirmed deletion | Passed on completion |
| Laravel Composer install, migrations and seeders | Completed successfully; PHP ZIP was enabled to resolve the initial dependency download error |
| Laravel administrator creation and login | Passed |
| Laravel live search for `Notebook`, without Enter or the Search button | Results changed automatically |
| Laravel product creation with an image | Image appeared on the product page |
| Laravel price/quantity update | New values appeared and the existing image remained visible |
| Laravel confirmed product deletion | Success message appeared |
| Ordinary-user registration and direct access to `/products/create` | Correctly returned **403: Only administrators can change inventory** |

An initial MVC deletion attempt produced a generic error and connection loss; a later retry succeeded. The original cause was not diagnosed. These manual results do not establish mobile compatibility, image replacement, all permission endpoints or every validation case. They do not attest to tests or code contributions by other members.

## Re-run the Laravel suite

After the local installation:

```sh
cd phase2-laravel
php artisan test
```

The default `phpunit.xml` uses an in-memory SQLite database. Enable PDO SQLite. Do not override the test database with a database containing data you need; the tests recreate tables.

The optional `tests/http_smoke.py` is for disposable local installations of both phases, never production. It expects `admin@example.com` with role `admin` and `user@example.com` with role `user`, both using the password supplied in the `INVENTORY_TEST_PASSWORD` environment variable. Both servers must be running. It creates/removes temporary fictional data and exercises failed requests. The private test harness used for this verification generated disposable credentials outside the project; those credentials and databases are not included.

## Team browser checklist

The broader checks below remain unconfirmed as a complete manual set; the narrower completed checks are recorded above. Add actual results and dates after testing:

- [ ] Sign in to each phase as admin; add a supplier and product, edit quantity, then delete both using confirmation pages.
- [ ] Submit an invalid price and duplicate SKU; confirm useful errors and preserved values.
- [ ] Try to delete a supplier that still has products; deletion must be refused.
- [ ] Sign in as an ordinary user; direct creation/edit/deletion requests must be denied.
- [ ] In Laravel, upload a PNG/JPG/WebP, replace it, and confirm the image displays after refreshing.
- [ ] Type in product search; results should change without a full page reload. Check supplier/low-stock filters and pagination, then disable JavaScript and check the ordinary Search button.
- [ ] Check both layouts on a narrow/mobile window and check the browser console for errors.
- [ ] Confirm internal files are inaccessible and log out of both applications.

Further testers / dates / results / actual issue or PR links: **pending team review**.
