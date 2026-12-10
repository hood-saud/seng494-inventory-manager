# Submission checklist

- [ ] Confirm this application choice is available in your section.
- [x] Record the four team members and identify the leader.
- [ ] Enter the actual course deadlines.
- [x] Create the shared repository and upload both branches: https://github.com/hood-saud/seng494-inventory-manager.
- [ ] Add the instructor and all teammates; complete a real review of the initial implementation PR.
- [x] Include both phases, each README, SQL script, migrations and seeders on the implementation branch.
- [ ] Every member writes code in both phases; record actual feature branches, reviewed PRs and meeting notes.
- [x] Keep AI assistance and sources declared.
- [x] Run both phases on HOUD's Windows machine and record his reported checks in TESTING.md; remaining checks are listed there.
- [ ] Provide a deployed Laravel URL or a screen recording; every member presents.
- [ ] Each member submits their own peer evaluation (1–5 per teammate).
- [ ] Build the final ZIP after the team's last changes, excluding dependencies, local credentials, logs and real data.

The shared repository is public at the instructor's request, as reported by the leader. Real member code contributions, reviews, instructor/teammate access, evaluations and the team presentation are still pending. The optional AJAX bonus does not increase the project mark above 10.

## Restore the supplied local history

From the extracted package directory, clone the bundle into a new directory:

```sh
git clone -b feature/initial-implementation seng494-inventory.bundle stockroom-team
cd stockroom-team
git branch main origin/main
git remote remove origin
```

The shared repository already exists. When restoring a separate local checkout from the supplied bundle, reconnect to it:

```sh
git remote add origin https://github.com/hood-saud/seng494-inventory-manager.git
git fetch origin
git branch --set-upstream-to=origin/feature/initial-implementation
git pull --ff-only
```

Create and review the initial implementation PR in GitHub, then merge it. Members start their actual feature branches from the resulting `main`. Do not replace the original AI author information or create simulated reviews. Configure your own Git identity only for work you personally do.

To build a source ZIP of the final committed version:

```sh
git archive --format=zip --prefix=seng494-inventory/ --output=../SENG494_Inventory_Submission.zip HEAD
```

Keep the generated ZIP outside the repository. Do not commit your local `.env` or `phase1-mvc/config/database.php`.
