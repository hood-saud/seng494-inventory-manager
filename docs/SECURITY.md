# Security checklist

| Measure | Evidence |
| --- | --- |
| SQL injection | Native PDO prepared statements in Phase 1; Eloquent query binding in Phase 2 |
| Output escaping | `e()` in MVC views; escaped `{{ }}` in Blade, including AJAX fragments |
| Passwords | Password hashes only; no default accounts; private interactive admin setup |
| Input validation | Server-side bounds, unique SKU, valid supplier IDs, numeric prices/stock, email/phone rules |
| Authorization | Authenticated read access; admin-only create/update/delete, including direct requests |
| CSRF | Tokens on all changing forms; Laravel framework middleware and MVC hash_equals checks |
| Sessions | Session ID regeneration at login, HttpOnly and SameSite cookies, complete logout; MVC idle timeout, Laravel session lifetime |
| Throttling | MVC account lock after five failures; official Breeze login rate limiter |
| Relationships | Foreign key with restricted deletion; useful message instead of silently losing linked products |
| Upload | Actual image MIME validation, JPG/PNG/WebP allowlist, 2 MB maximum, generated path, private Storage disk, authenticated delivery, old-file cleanup |
| Secrets and files | Ignored `.env` and local DB config; restricted MVC internal files; Laravel served only from public/ |
| Error handling | Generic browser errors, private logs, debug disabled in example configuration |
| Browser headers | Content security policy, nosniff, same-origin referrer policy, no-store |

Use a separate database account for deployment/migrations. It needs DDL rights only on the target database. After migrating, the web process account needs SELECT/INSERT/UPDATE/DELETE on the inventory tables plus Laravel users, sessions, cache/cache_locks and password_reset_tokens as used by the app. Do not use a server administrator/root account for the deployed application. Local MySQL tests also exercise a CRUD-only runtime account.

Public deployments additionally require HTTPS, correct APP_URL, secure cookies, non-public logs, backed-up persistent storage and real email configuration if reset emails are needed. This project has not been penetration-tested or publicly deployed. Security test results cover the listed behaviors only.
