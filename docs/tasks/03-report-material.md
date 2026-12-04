# Task 03 — Collect material for the project report

Read `docs/BRAIN.md` first. Tasks 01–02 must be DONE. The final report is written in the planning chat,
so this task only **collects accurate facts** into one file. Do not write the report itself.

Create `docs/reports/03-report-material.report.md` (use the template in `docs/README.md`, and add the sections below to it):

1. **Versions** — output of: `php -v` (first line), `composer -V`, `php artisan --version`, `node -v`, `npm -v`,
   `C:\xampp\mysql\bin\mysql --version`, Breeze version from `composer.lock`, Windows version (`ver` / `[System.Environment]::OSVersion`).
2. **Project structure** — short tree of the important folders/files (app/, routes/, resources/views/properties, database/migrations, tests/).
3. **Database** — final `SHOW CREATE TABLE users;` and `SHOW CREATE TABLE properties;` output, plus a Mermaid `erDiagram` of users ↔ properties (1-to-many).
4. **Routes** — `php artisan route:list --except-vendor` (trimmed to app routes).
5. **Key code snippets** (copy exact code, with file path + line numbers) for: registration validation + hashing (Breeze), login + logout (session invalidate/regenerate), PropertyController store/update/destroy, PropertyPolicy, `$fillable` in Property, the one-to-many relationship methods, `@csrf` + `@method` usage, `@can` in the card, the delete confirm.
6. **Security mapping** — for each of the 12 security items: 1–2 sentences + file/line reference.
7. **Automated tests** — full output of `php artisan test` (test names + pass/fail + totals).
8. **Challenges & solutions** — read `docs/reports/*.report.md` and list real problems met so far, plus these known ones from setup:
   XAMPP Java/Tomcat prompt (Tomcat not needed) · PHP not on PATH after php.new install (added herd-lite\bin to user PATH) ·
   terminal frozen in "Select" (QuickEdit) mode · XAMPP Apache ports 80/443 busy (used `php artisan serve` instead) ·
   MySQL already running from XAMPP on 3306 (used it, root with empty password).

## Done when
- the report file exists with all 8 sections filled with **real** outputs
- status line appended in BRAIN.md
