# Requirement map

| Criterion | Marks | Evidence |
| --- | ---: | --- |
| Phase 1 schema and FK | 0.5 | `phase1-mvc/database/schema.sql` |
| Base Model, prepared PDO, full main-resource CRUD, front controller | 1.5 | `core/Model.php`, `models/Product.php`, `controllers/ProductController.php`, `index.php` |
| Shared layout, validation, session login | 1 | `views/layout/`, model validation, `AuthController`, `core/bootstrap.php` |
| Laravel migrations, seeders, relationships | 1 | `database/`, `app/Models/Product.php`, `Supplier.php` |
| Resource controllers/routes, Form Requests, pagination | 1 | `routes/web.php`, `app/Http/Controllers/`, `app/Http/Requests/` |
| Blade layout and ≥2 components, CSRF, old input | 1 | `resources/views/layouts/`, `components/`, product and supplier forms |
| Breeze, admin/user middleware, upload via Storage | 1 | `routes/auth.php`, Breeze auth classes, `AdminOnly`, `ProductController` |
| Real branches, reviewed PRs, balanced work and meetings | 1 | Team action required; see `TEAMWORK.md`, `MEETINGS.md` |
| Secure practice, sources and AI disclosure | 1 | Security implementation, this documentation, `SOURCES.md` |
| Deployment/recording and every member presenting | 1 | Team action required; see `DEMO_GUIDE.md` |
| Optional AJAX search bonus | +0.5, total capped at 10 | `public/js/inventory.js`, product partial endpoint |

The team must confirm that the inventory application is available in its section. Technical code alone does not satisfy the team-work or presentation criteria. Actual week-8/week-12 dates have not been provided; no earlier progress is asserted.
