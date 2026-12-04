# docs/ — how this folder works

```
docs/
├── README.md                     ← you are here (workflow + report template)
├── BRAIN.md                      ← project context for AI agents (read first)
├── requirements/
│   └── assignment-checklist.md   ← every requirement from the assignment PDF + where it is done
├── tasks/                        ← execution instructions, run in order
│   ├── 01-setup-and-verify.md
│   ├── 02-demo-data-and-manual-tests.md
│   ├── 03-report-material.md
│   └── 04-submission-package.md
└── reports/                      ← agent writes one report per task here
```

## Workflow
1. Open Claude Code in the project root (`D:\my-works\supun-projects\real-estate-listing`).
2. Say: **"Read docs/BRAIN.md, then execute docs/tasks/01-setup-and-verify.md"**.
3. When it finishes, it writes `docs/reports/01-setup-and-verify.report.md`.
4. Upload that report to the planning chat, get feedback, then run the next task.

## Report template (every task must produce this)
File name: `docs/reports/<task-file-name>.report.md`

```markdown
# Report — <task name>
Date/time:
Status: DONE | PARTIAL | BLOCKED

## Summary
(2–5 sentences)

## Steps & commands run
| Step | Command | Result (short) |
|---|---|---|

## Files created / changed
- path — what changed

## Test results
(paste the final `php artisan test` summary lines, if tests were run)

## Problems & fixes
- problem → fix

## Open items / questions for the user
-

## Notes for the project report (screenshots to take, things worth explaining)
-
```
After writing the report, append one line to the status log in `docs/BRAIN.md` (section 6).
