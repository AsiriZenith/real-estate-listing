# Task 01 — Configure, run and verify the application

Read `docs/BRAIN.md` first. Goal: the app runs on MySQL, all tests pass, and every requirement in
`docs/requirements/assignment-checklist.md` section 2–3 is verified.

## Steps
1. **.env** — make sure these values are set (edit `.env`, keep all other lines unchanged):
   ```
   APP_NAME="Real Estate Listings"
   APP_URL=http://127.0.0.1:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=real_estate
   DB_USERNAME=root
   DB_PASSWORD=
   FILESYSTEM_DISK=public
   ```
   Then `php artisan config:clear`.
2. **Database exists?** Run
   `C:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE IF NOT EXISTS real_estate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"`
3. Check PHP has SQLite for tests: `php -m` must list `pdo_sqlite`. If missing, report it (don't change phpunit.xml to MySQL).
4. `php artisan migrate` (NOT migrate:fresh).
5. `php artisan storage:link`
6. `npm run build`
7. `php artisan test` — all tests must pass. If something fails, fix the **application code** (or a wrong test assumption), never weaken security. Re-run until green.
8. `php artisan route:list --except-vendor` — save output into the report.
9. Code review pass: read `PropertyController`, `PropertyPolicy`, `Property`, the migration, `routes/web.php` and the `properties/*` views. Compare with `docs/requirements/assignment-checklist.md` sections 2–3. Fix real gaps only (keep code simple). Tick verified items `[x]`.
10. Smoke test with the server: start `php artisan serve` in the background, `curl -I http://127.0.0.1:8000/properties` should redirect to `/login` (302). Stop the server afterwards.

## Done when
- migrations ran on MySQL, storage link exists, build OK, **all tests green**
- checklist sections 2–3 ticked
- report written: `docs/reports/01-setup-and-verify.report.md` (template in `docs/README.md`)
- status line appended in `docs/BRAIN.md`
