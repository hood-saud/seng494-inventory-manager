# Stockroom — Inventory Manager

SENG 494 Group Project. Main resource: **products**; second resource: **suppliers**.
One supplier has many products; each product belongs to one supplier.

| Student name | Student ID | Role |
| --- | --- | --- |
| HOUD SAUD ALSHAMMRI | 202206724 | Team leader |
| Mohammed Husain Alhumaid | 202101485 | Team member |
| Saud Abdulaziz Al Subhan | 202205498 | Team member |
| Faisal Al Subhan | 202206519 | Team member |

Actual course deadlines: pending.

Repository: [hood-saud/seng494-inventory-manager](https://github.com/hood-saud/seng494-inventory-manager). Public at the instructor's request, as reported by the team leader.

| Folder | Contents |
| --- | --- |
| `phase1-mvc/` | PHP 8.2+ custom MVC, PDO, MySQL SQL script, sessions, full product and supplier CRUD |
| `phase2-laravel/` | Laravel 12, Breeze 2.4, Eloquent, migrations, seeders, Blade, roles, image upload, pagination and AJAX search |
| `docs/` | Requirements, security, team workflow, contribution record, meeting log, peer evaluation and demonstration guide |
| `tests/http_smoke.py` | Optional HTTP security/CRUD checks against disposable test databases |

**Start:** read `START_HERE_AR.md`, then the README in each phase.
Both phases use the same domain and roles. Signed-in users browse; admins change products and suppliers.
Suppliers with linked products cannot be deleted. Demonstration data is fictional.

**AI disclosure:** OpenAI ChatGPT/Codex generated the initial application code, documentation and tests. Laravel/Breeze are credited in `docs/SOURCES.md`. Team members must record their actual coding, review and presentation contributions. The generated implementation and its commits are not evidence of work by the team members.

**Verification:** local automated checks passed, and the first GitHub Actions run passed. HOUD also reported successful Windows browser checks for both phases; see `docs/TESTING.md` for the exact coverage and remaining checks.

**Submission still needs:** instructor and teammate access; real code contributions in both phases by every member; reviewed pull requests and meeting records; each member's presentation; individual peer evaluations; and a deployed Laravel URL or a team screen recording. See `docs/SUBMISSION.md`.

No default account/password, real credentials, dependencies, runtime logs or private uploads are included in the source archive. Install Laravel dependencies using its committed `composer.lock`.
