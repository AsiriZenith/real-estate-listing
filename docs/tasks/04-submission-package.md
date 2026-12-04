# Task 04 — Build the Dropbox 1 submission ZIP

Read `docs/BRAIN.md` first. Run this LAST (after all code changes are final).

**Ask the user for their Student Registration Number before starting.** Do not guess it. Below it is `<REG>`.

## Steps
1. Final check: `php artisan test` green, `npm run build` done.
2. Export database (structure + data):
   `C:\xampp\mysql\bin\mysqldump -u root --routines --add-drop-table real_estate > D:\my-works\supun-projects\submission\<REG>\real_estate.sql`
   (create the folders first). Check the file starts with a MariaDB dump header and contains `CREATE TABLE \`properties\``.
3. Copy the project into `D:\my-works\supun-projects\submission\<REG>\real-estate-listing` **excluding**:
   `vendor`, `node_modules`, `.git`, `public\storage` (it is a symlink — re-created by `storage:link`), `storage\logs\*.log`, `.env`.
   Use `robocopy` with `/XD` and `/XF`. Keep `.env.example`. Keep `storage\app\public\properties` (demo images).
4. Update `.env.example` **in the copy only** with the MySQL values from BRAIN.md (empty password, database `real_estate`) so the marker can copy it to `.env`.
5. Add a `docs/SETUP.md` inside the copy explaining how to run it: `composer install`, `npm install && npm run build`, copy `.env.example` → `.env`, `php artisan key:generate`, import `real_estate.sql` (or `php artisan migrate`), `php artisan storage:link`, `php artisan serve`; demo logins from DemoSeeder.
6. Zip: `Compress-Archive -Path D:\my-works\supun-projects\submission\<REG>\* -DestinationPath D:\my-works\supun-projects\submission\<REG>.zip -Force`
7. Verify the zip: list its top-level entries, confirm no `vendor`/`node_modules`, report the size in MB.
8. (Optional sanity check) unzip to a temp folder, run `composer install` + `php artisan test` there to prove it works from scratch. Report the result, then delete the temp folder.

## Done when
- `<REG>.zip` exists with project (no vendor/node_modules) + `real_estate.sql`
- report: `docs/reports/04-submission-package.report.md` (include zip size + top-level listing); status line in BRAIN.md
