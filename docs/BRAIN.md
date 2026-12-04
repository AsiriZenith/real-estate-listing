# BRAIN — Project context for AI agents

Read this file fully before doing any task in this project.

## 1. What this project is
University mini project: **EEI3347 Web Technology (Open University of Sri Lanka)** —
a **Real Estate Listing Management Website** built with **Laravel**.
Full requirement checklist: `docs/requirements/assignment-checklist.md`.

**Deadline: Saturday 5 Dec 2026.** Prefer simple, working, well-commented code over clever code.
The student must explain every line in a viva, so keep code readable and "textbook Laravel".

## 2. Environment (Windows 11)
| Item | Value |
|---|---|
| OS / shell | Windows 11, PowerShell 7 (pwsh) |
| PHP | 8.4 (php.new / herd-lite) at `C:\Users\Dell\.config\herd-lite\bin\php.exe` |
| Composer | 2.8 |
| Node / npm | 22 / 10 |
| Database | XAMPP **MariaDB 10.11**, host `127.0.0.1`, port `3306`, user `root`, **empty password**, database `real_estate` |
| MySQL CLI | `C:\xampp\mysql\bin\mysql.exe`, dump tool `C:\xampp\mysql\bin\mysqldump.exe` |
| Framework | Laravel **12** + **Laravel Breeze (Blade stack)** + Tailwind (Vite) |
| Project root | `D:\my-works\supun-projects\real-estate-listing` |
| Run app | `php artisan serve` → http://127.0.0.1:8000 |
| Tests | `php artisan test` (phpunit.xml forces in-memory SQLite, so tests never touch MySQL) |

Apache from XAMPP is NOT used (ports 80/443 are taken). phpMyAdmin is therefore not available — use the CLI tools above.

## 3. Architecture (MVC)
- **Auth (register / login / logout / sessions / password hashing):** Laravel Breeze (`routes/auth.php`, `app/Http/Controllers/Auth/*`). User model casts `password => hashed`.
- **Listings:** `app/Http/Controllers/PropertyController.php` (index, mine, create, store, edit, update, destroy). No `show` page.
- **Authorization:** `app/Policies/PropertyPolicy.php` (`update`, `delete` → owner only). Used with `Gate::authorize()` in the controller and `@can` in Blade. Policy is auto-discovered.
- **Models:** `User hasMany Property`, `Property belongsTo User`. `Property::$fillable` deliberately excludes `user_id` (mass assignment protection); listings are created via `$request->user()->properties()->create($data)`.
- **DB:** migration `database/migrations/2026_12_04_000000_create_properties_table.php` (+ Laravel default users/sessions/cache/jobs tables).
- **Images:** stored on the `public` disk under `properties/`; shown with `asset('storage/'.$path)`; requires `php artisan storage:link`. Old image deleted on update/delete.
- **Views:** `resources/views/properties/{index,mine,create,edit}.blade.php`, partials in `properties/partials/{form,card,flash}.blade.php`, custom `resources/views/errors/403.blade.php`. Navigation: `resources/views/layouts/navigation.blade.php` (All Listings / My Listings / + Add Listing).
- **Routes:** `routes/web.php` — `/` and `/dashboard` redirect to `/properties`; all listing routes inside `auth` middleware group. `/my-listings` → `properties.mine`.
- **Tests:** `tests/Feature/PropertyTest.php` (10 tests) + Breeze auth tests. Factory: `database/factories/PropertyFactory.php`.

## 4. Security requirements → where they are implemented
| # | Requirement | Implementation |
|---|---|---|
| 1 | Password hashing | `User` cast `'password' => 'hashed'` + Breeze `Hash::make` (bcrypt) |
| 2 | Input validation | `$request->validate()` in PropertyController + Breeze auth requests |
| 3 | Authentication | Breeze + `auth` middleware |
| 4 | Authorization | `PropertyPolicy` + `Gate::authorize()` + `@can` |
| 5 | Session management | Database session driver; logout invalidates session + regenerates token (Breeze) |
| 6 | CSRF | `@csrf` in every form; VerifyCsrfToken middleware |
| 7 | SQL injection | Eloquent / query builder (PDO prepared statements), no raw SQL |
| 8 | Mass assignment | `$fillable` without `user_id` |
| 9 | XSS | Blade `{{ }}` escaping everywhere (no `{!! !!}`) |
| 10 | Sensitive info | `.env` not committed/submitted, `$hidden` on User password, `APP_DEBUG=false` for production |
| 11 | Error handling | Validation error messages, custom 403 page, flash messages |
| 12 | Access control | Owner-only edit/delete buttons + server-side policy checks |

## 5. Rules for agents
1. Work only inside the project root. Keep all markdown docs inside `docs/` (do not create .md files elsewhere).
2. **Never** run destructive commands on the real `real_estate` database (`migrate:fresh`, `migrate:reset`, `db:wipe`, `DROP`) without asking the user first.
3. Do not add new Composer/npm packages unless a task says so.
4. Do not weaken any security item in section 4 to make something "work".
5. Keep code simple and commented (student viva). Match existing style.
6. After changing Blade/Tailwind classes run `npm run build`.
7. Every task ends with a **report file** in `docs/reports/` (format: `docs/README.md` → "Report template"). Be honest: include real command output, failures and what is still open.
8. If something needed is unknown (e.g. student registration number), ask the user — do not invent it.

## 6. Status log (agents: append one line per finished task)
- 2026-12-04 — Code for features 2.1–2.8 written (Breeze + PropertyController/Policy/views/tests). Not yet run on the machine.
- 2026-12-04 — Task 01 done: .env → MySQL (real_estate), migrated, storage:link, build OK, 35/35 tests green (test fixture jpg→png: GD lacks JPEG), 'Full Name' label, checklist 2–3 ticked. Report: docs/reports/01-setup-and-verify.report.md
- 2026-12-04 — Task 02 done: DemoSeeder (Kamal/Nimali, 3 listings each, idempotent, GD placeholders saved as PNG since GD lacks JPEG), tests 35/35, docs/testing/manual-test-cases.md (TC01–TC17 + viva plan). Report: docs/reports/02-demo-data-and-manual-tests.report.md
