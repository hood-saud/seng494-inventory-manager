# Team workflow and contributions

| Student name | Student ID | Role |
| --- | --- | --- |
| HOUD SAUD ALSHAMMRI | 202206724 | Team leader |
| Mohammed Husain Alhumaid | 202101485 | Team member |
| Saud Abdulaziz Al Subhan | 202205498 | Team member |
| Faisal Al Subhan | 202206519 | Team member |

Team size: four students, including the leader.

Repository: https://github.com/hood-saud/seng494-inventory-manager (public at the instructor's request, as reported by HOUD). Instructor and teammate GitHub usernames/access: pending. Actual due date: pending.

The initial implementation is an AI-assisted starting version. Each member must personally write code in **both** phases, review a teammate's pull request, test their changes and present. Do not claim the initial AI commits as member work or backdate records.

## Suggested concrete follow-up tasks

| Member | Phase 1 coding task | Phase 2 coding task | Presentation focus |
| --- | --- | --- | --- |
| HOUD SAUD ALSHAMMRI, leader | Add supplier filtering to the product list | Add sorting by price/quantity using an allowlist | Routing, integration, role protection |
| Mohammed Husain Alhumaid | Add supplier search | Add supplier search with preserved pagination filters | SQL/relationships and supplier module |
| Saud Abdulaziz Al Subhan | Add a per-product low-stock threshold | Add the same threshold through a migration and Form Requests | Validation, stock display, tests |
| Faisal Al Subhan | Add a read-only filtered inventory CSV export | Add a matching authorized CSV export | Export safety and test evidence |

These are **proposed, not completed or assigned contributions**. Confirm assignments as a team. The current app works without them; they provide meaningful changes to implement and demonstrate. Any CSV feature should neutralize spreadsheet formula prefixes.

## Working in the shared repository

1. Use the shared public repository linked above and invite all members and the instructor. The original implementation history has been uploaded with its AI authorship intact. Keep credentials and runtime files out of Git.
2. The supplied `main` is the initial scope commit; `feature/initial-implementation` contains the generated implementation. Push both, create a PR for that branch, review it together and merge through GitHub.
3. Each member updates `main`, creates a branch such as `feature/supplier-search`, writes and tests their own change, and commits it using their own configured identity.
4. Open a PR with a short description and test results. Another member reviews the actual diff. Resolve comments and merge through the PR.
5. Record links below and record real meetings in `MEETINGS.md`.

```sh
git switch main
git pull
git switch -c feature/your-task
# Make and test your change, then stage the specific changed files.
git add path/to/changed-file
git commit -m "Describe the implemented behavior"
git push -u origin feature/your-task
```

## Actual contribution record — fill after doing the work

| Member | Phase 1 code/PR | Phase 2 code/PR | PR reviewed | Tests personally run | Presentation section |
| --- | --- | --- | --- | --- | --- |
| HOUD SAUD ALSHAMMRI | | | | Reported local Windows checks on 9 December 2026; see TESTING.md | |
| Mohammed Husain Alhumaid | | | | | |
| Saud Abdulaziz Al Subhan | | | | | |
| Faisal Al Subhan | | | | | |
