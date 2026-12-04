# Report — Task 01: Configure, run and verify the application
Date/time: 2026-12-04, ~22:15 (local)
Status: DONE

## Summary
The app is now configured for XAMPP MariaDB 10.11 (`real_estate` database). All migrations ran on MySQL, the storage link was created, and the Vite build succeeded. The first test run had 5 failures. They came from the test environment, not the app: this PHP build's GD extension has no JPEG support, so the test could not generate its fake `.jpg` upload. The test now uses a fake `.png` and all **35 tests pass**. In the code review, all of checklist sections 2–3 were met. The only gap was the registration label, which now says "Full Name" (req. 2.1). Smoke test: `/properties` returns 302 → `/login` for guests.

## Steps & commands run
| Step | Command | Result (short) |
|---|---|---|
| 1 | edit `.env` (APP_NAME, APP_URL, DB_*, FILESYSTEM_DISK) + `php artisan config:clear` | Values set (DB lines were commented out / sqlite before). Config cache cleared |
| 2 | `mysql -u root -e "CREATE DATABASE IF NOT EXISTS real_estate ..."` | OK, server `10.11.19-MariaDB` |
| 3 | `php -m` | `pdo_sqlite`, `sqlite3`, `pdo_mysql`, `gd`, `fileinfo` present |
| 4 | `php artisan migrate` | Migration table created; users, cache, jobs, properties migrated (DONE) |
| 5 | `php artisan storage:link` | `public/storage` → `storage/app/public` linked |
| 6 | `npm run build` | vite v6.4.6, 63 modules, built in ~1.4s (run again after view change, OK) |
| 7 | `php artisan test` | 1st run: 5 failed / 30 passed (`imagejpeg function is not defined`). After fix: **35 passed (96 assertions)** |
| 8 | `php artisan route:list --except-vendor` | 27 routes (output below) |
| 9 | Code review (controller, policy, models, migration, routes, views) | Requirements met; 1 small UI fix (Full Name label) |
| 10 | `php artisan serve` + `curl -I http://127.0.0.1:8000/properties` | `HTTP/1.1 302 Found`, `Location: http://127.0.0.1:8000/login`; `/login` 200, `/register` 200. Server stopped afterwards |

Extra checks:
- `DESCRIBE properties` on MySQL: all columns are present with the right types (`user_id bigint unsigned` FK, `price decimal(15,2)`, `contact_number varchar(20)`, `listing_date date`, timestamps).
- `DB::select("select 1 as x")` returns `int(1)`. PDO on MySQL returns native integers, so the policy's strict `$user->id === $property->user_id` works on MySQL too, not only on SQLite.

### Route list
```
  GET|HEAD        / ................................................................................. routes/web.php:8
  GET|HEAD        confirm-password ........................ password.confirm › Auth\ConfirmablePasswordController@show
  POST            confirm-password .......................................... Auth\ConfirmablePasswordController@store
  GET|HEAD        dashboard ............................................................ dashboard › routes/web.php:13
  POST            email/verification-notification verification.send › Auth\EmailVerificationNotificationController@st…
  GET|HEAD        forgot-password ......................... password.request › Auth\PasswordResetLinkController@create
  POST            forgot-password ............................ password.email › Auth\PasswordResetLinkController@store
  GET|HEAD        login ........................................... login › Auth\AuthenticatedSessionController@create
  POST            login .................................................... Auth\AuthenticatedSessionController@store
  POST            logout ........................................ logout › Auth\AuthenticatedSessionController@destroy
  GET|HEAD        my-listings .............................................. properties.mine › PropertyController@mine
  PUT             password .......................................... password.update › Auth\PasswordController@update
  GET|HEAD        profile ...................................................... profile.edit › ProfileController@edit
  PATCH           profile .................................................. profile.update › ProfileController@update
  DELETE          profile ................................................ profile.destroy › ProfileController@destroy
  GET|HEAD        properties ............................................. properties.index › PropertyController@index
  POST            properties ............................................. properties.store › PropertyController@store
  GET|HEAD        properties/create .................................... properties.create › PropertyController@create
  PUT|PATCH       properties/{property} ................................ properties.update › PropertyController@update
  DELETE          properties/{property} .............................. properties.destroy › PropertyController@destroy
  GET|HEAD        properties/{property}/edit ............................... properties.edit › PropertyController@edit
  GET|HEAD        register ........................................... register › Auth\RegisteredUserController@create
  POST            register ....................................................... Auth\RegisteredUserController@store
  POST            reset-password ................................... password.store › Auth\NewPasswordController@store
  GET|HEAD        reset-password/{token} .......................... password.reset › Auth\NewPasswordController@create
  GET|HEAD        verify-email .......................... verification.notice › Auth\EmailVerificationPromptController
  GET|HEAD        verify-email/{id}/{hash} .......................... verification.verify › Auth\VerifyEmailController
                                                                                                   Showing [27] routes
```

## Files created / changed
- `.env`: APP_NAME="Real Estate Listings", APP_URL=http://127.0.0.1:8000, DB_CONNECTION=mysql + DB_HOST/PORT/DATABASE=real_estate/USERNAME=root/PASSWORD= (uncommented), FILESYSTEM_DISK=public. All other lines unchanged.
- `tests/Feature/PropertyTest.php`: the fake upload is now `UploadedFile::fake()->image('house.png')` instead of `house.jpg`, with a comment explaining why.
- `resources/views/auth/register.blade.php`: the label "Name" is now "Full Name" (assignment 2.1 wording).
- `docs/requirements/assignment-checklist.md`: sections 2 and 3 are ticked `[x]`.
- `public/storage`: symlink created by `storage:link`.
- `public/build/*`: rebuilt by Vite.
- `docs/reports/01-setup-and-verify.report.md`: this report.
- `docs/BRAIN.md`: status line appended.

## Test results
```
   PASS  Tests\Feature\PropertyTest
  ✓ guest cannot access protected pages
  ✓ user can create a listing
  ✓ create listing validation fails with invalid data
  ✓ all listings page shows listings from all users
  ✓ my listings page shows only my listings
  ✓ owner can update listing
  ✓ user cannot edit or update another users listing
  ✓ owner can delete listing
  ✓ user cannot delete another users listing
  ✓ user id cannot be mass assigned

  Tests:    35 passed (96 assertions)
  Duration: 2.07s
```

## Problems & fixes
- **5 PropertyTest tests failed with `LogicException: imagejpeg function is not defined and image cannot be generated.`** `gd_info()` shows `JPEG Support => (empty)` and `PNG Support => 1` in the herd-lite PHP 8.4 build. `UploadedFile::fake()->image('x.jpg')` needs `imagejpeg()`. → The test now fakes a PNG, which the validation rule `mimes:jpg,jpeg,png,webp` allows. No app code or security rule was changed. Real JPEG uploads from a browser still work: Laravel's `image`/`mimes` validation checks the MIME type and does not need GD to create JPEGs.
- The `.env` DB settings were the Laravel defaults (sqlite, with the MySQL lines commented out) → they are now set as the task asks.
- The first attempt to stop the dev server (stop every php "serve" process by matching the command line) was blocked by the permission classifier. → I stopped the two PIDs started in this session instead (9508 `artisan serve`, 28296 `php -S` worker), then checked that port 8000 no longer answers.

## Open items / questions for the user
- `APP_DEBUG=true` is still set in `.env` (fine for development). Set it to `false` before the demo or submission (security item 10). Note that `.env` must not go in the ZIP.
- Section 4 (security) of the checklist was not ticked, because this task only covered sections 2–3. All 12 items are visible in the code reviewed (policy, `@csrf`, `$fillable`, `{{ }}` only, Eloquent only, session invalidate/regenerate). They can be ticked in Task 02 after the manual tests.
- Browser-level manual checks (upload a real JPEG, the delete confirm dialog, the 403 page as another user) were not done here. They belong to Task 02.

## Notes for the project report (screenshots to take, things worth explaining)
- Screenshot of `php artisan test` (35 passed). It is good evidence for the Testing chapter, and each PropertyTest name maps to a test case (success + failure).
- Screenshot of `php artisan migrate` output and of `DESCRIBE properties` / `SHOW TABLES` for the Database section.
- Route list (above) can be used in the System Design / Implementation chapter.
- Challenges & Solutions: "fake JPEG could not be generated in tests because the PHP GD build lacked JPEG support → switched test fixture to PNG".
- Viva point: PDO on MySQL returns native integers, which is why the strict `===` in `PropertyPolicy` is safe.
