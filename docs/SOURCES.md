# Sources and integrity

OpenAI ChatGPT/Codex generated the initial code, documentation and tests in this work session. The custom MVC phase reuses patterns from HOUD's previously AI-assisted Contact Manager assignment, with a new inventory schema and implementation. The team must record its own subsequent contributions accurately in `TEAMWORK.md`. No other team's application was copied. No peer ratings, meetings, signatures, historic progress or member code contributions have been invented.

Official code and documentation:
- PHP PDO prepared statements: https://www.php.net/manual/en/pdo.prepare.php
- PHP password hashing: https://www.php.net/manual/en/function.password-hash.php
- PHP HTML escaping: https://www.php.net/manual/en/function.htmlspecialchars.php
- Laravel 12 documentation: https://laravel.com/docs/12.x
- Laravel release compatibility: https://laravel.com/docs/12.x/releases
- Laravel Breeze v2.4.2: https://github.com/laravel/breeze/tree/v2.4.2
- Breeze source commit: `4f20e7b2cc8d25daa85d8647241a89c8e0930305`.
- OWASP CSRF guidance: https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html
- The SENG 494 brief and rubric supplied by the team leader.

Laravel 12 supports the PHP 8.2 version in the student's XAMPP setup. The lock currently resolves Laravel v12.74.0 and Breeze v2.4.2. Breeze authentication PHP scaffolding is imported from its official release and adapted to custom Blade styling; its original authentication tests are retained and adjusted for the 12-character password minimum. The project's source archive excludes installed dependencies; Composer restores their original licenses. Breeze's MIT notice is also included here as `BREEZE_LICENSE.md`.

Team acknowledgment after personal review:
We disclose the assistance and sources above. Our actual code contributions, reviews, meetings, tests and presentation roles are recorded honestly. Each member can explain the submitted work.

Record names, review dates and actual PR links in `TEAMWORK.md` when complete.
