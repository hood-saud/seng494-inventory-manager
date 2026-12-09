# Submission checklist

- [ ] Confirm this application choice is available in your section.
- [x] Record the four team members and identify the leader.
- [ ] Enter the actual course deadlines.
- [ ] Create the single shared repository; add the instructor and all teammates.
- [ ] Include both phases, each README, SQL script, migrations and seeders.
- [ ] Every member writes code in both phases; record actual feature branches, reviewed PRs and meeting notes.
- [ ] Keep AI assistance and sources declared.
- [ ] Run the app on the team's machine and record personal testing.
- [ ] Provide a deployed Laravel URL or a screen recording; every member presents.
- [ ] Each member submits their own peer evaluation (1–5 per teammate).
- [ ] Build the final ZIP after the team's last changes, excluding dependencies, local credentials, logs and real data.

The supplied code archive is an initial tested implementation. Team-specific evidence, repository access, evaluations and the team presentation are still pending. The optional AJAX bonus does not increase the project mark above 10.

## Restore the supplied local history

From the extracted package directory, clone the bundle into a new directory:

```sh
git clone -b feature/initial-implementation seng494-inventory.bundle stockroom-team
cd stockroom-team
git branch main origin/main
git remote remove origin
```

Then create an empty private GitHub repository and use its real URL:

```sh
git remote add origin YOUR_TEAM_REPOSITORY_URL
git push -u origin main
git push -u origin feature/initial-implementation
```

Create and review the initial implementation PR in GitHub, then merge it. Members start their actual feature branches from the resulting `main`. Do not replace the original AI author information or create simulated reviews. Configure your own Git identity only for work you personally do.

To build a source ZIP of the final committed version:

```sh
git archive --format=zip --prefix=seng494-inventory/ --output=../SENG494_Inventory_Submission.zip HEAD
```

Keep the generated ZIP outside the repository. Do not commit your local `.env` or `phase1-mvc/config/database.php`.
