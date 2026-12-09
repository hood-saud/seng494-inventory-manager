# Team demonstration / recording guide

Target: 6–8 minutes, adjusted to the instructor's allotted time. Use fictional data. Every member speaks and explains code they personally contributed in both phases.

1. Leader introduces the inventory problem, team and supplier-to-products relationship (30 seconds).
2. Phase 1: sign in, add a supplier, create a product, show validation preserving input, edit quantity, confirm deletion (90 seconds). Point to index routing, base PDO Model and shared layout.
3. Phase 2: show migrations/seeders and both Eloquent relationship methods; show paginated products and a supplier's product list (60 seconds).
4. Create/edit a product with a PNG/JPG image. Explain Form Requests, Storage, Blade components, CSRF and old input (90 seconds).
5. Search without a page reload, apply a filter and move between pages (30 seconds).
6. Sign in as an ordinary user; show read access and HTTP 403 for `/products/create`. Show that a supplier with products cannot be deleted (45 seconds).
7. Show actual feature branches, reviewed PRs, member contributions and test results. Briefly disclose AI assistance (45 seconds).

Before recording: close unrelated/private windows; never show `.env` or passwords. No screen recording is included in this source package. Record the working application on your computer, and include every team member's explanation.

Each member should answer: Where does validation happen? Why are prepared statements needed? What prevents direct unauthorized POST/DELETE requests? How does the foreign key work? What differs between custom MVC and Laravel? What code did you personally change in each phase?
