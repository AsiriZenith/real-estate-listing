# Report — Task 02: Demo data + manual test checklist
Date/time: 2026-12-04, ~22:20 (local)
Status: DONE (one deviation: placeholder images are PNG, not JPG, see Problems)

## Summary
I created `DemoSeeder` and ran it on MySQL. It makes Kamal Perera and Nimali Silva (password `Password@123`, bcrypt-hashed) with 3 Sri Lankan listings each. Each listing gets a placeholder picture drawn with PHP GD: a coloured background with the title on it. Running the seeder a second time added nothing, so it is idempotent. `php artisan test` still passes (35). I wrote `docs/testing/manual-test-cases.md` with 19 rows (TC01–TC17, where TC08 is split into a/b/c) and a 5-minute viva demo plan. I also checked the expected results of 9 test cases with scripted curl requests against the running app.

## Steps & commands run
| Step | Command | Result (short) |
|---|---|---|
| A1 | Created `database/seeders/DemoSeeder.php` | `User::firstOrCreate` by email; skips a listing if the same title exists for that user; creates via `$user->properties()->create()` |
| A2 | `php artisan db:seed --class=DemoSeeder` (1st run) | `INFO Seeding database.` |
| A3 | `mysql ... "SELECT u.name, COUNT(p.id) ... GROUP BY u.id;"` | Kamal Perera 3, Nimali Silva 3 |
| A4 | `php artisan db:seed --class=DemoSeeder` (2nd run) + same query | Still Kamal 3, Nimali 3, so no duplicates |
| A5 | `SELECT name, LEFT(password,7) FROM users` | `$2y$12$` for both (bcrypt) |
| A6 | Opened a generated image | 800×500, coloured background with the title in white, correct |
| A7 | `php artisan test` | **35 passed (96 assertions)** |
| A8 | `php artisan serve` + curl script (cookie jar, real CSRF tokens) | See "Pre-check" below. Server stopped afterwards (by PID) |
| B1 | Created `docs/testing/manual-test-cases.md`, `docs/testing/screenshots/.gitkeep` | 19 test rows + viva section |

Final row counts (MySQL):
```
name            COUNT(p.id)
Kamal Perera    3
Nimali Silva    3
```
Listings created:
```
3 Bedroom House in Nugegoda          properties/demo-3-bedroom-house-in-nugegoda.png          32500000.00  0771234567  2026-12-01
Land Plot in Kandy                   properties/demo-land-plot-in-kandy.png                    8750000.00  0771234567  2026-11-24
Luxury Apartment in Colombo 03       properties/demo-luxury-apartment-in-colombo-03.png       68000000.00  0779876543  2026-11-16
Beach Villa in Galle                 properties/demo-beach-villa-in-galle.png                 95000000.00  0712345678  2026-11-29
Commercial Building in Kurunegala    properties/demo-commercial-building-in-kurunegala.png    54000000.00  0712345678  2026-11-20
Tea Estate Bungalow in Nuwara Eliya  properties/demo-tea-estate-bungalow-in-nuwara-eliya.png  41500000.00  0754567890  2026-11-09
```

Pre-check (curl against the running app, logged in as Kamal):
```
TC05 bad pw: 302 -> http://127.0.0.1:8000/login
TC04 login: 302 -> http://127.0.0.1:8000/dashboard      (dashboard then redirects to /properties)
TC09 owners visible: Kamal=5 Nimali=3  Edit buttons=3    (only Kamal's 3 cards have Edit)
TC10 mine: Nugegoda=4 Galle=1                            ("Galle" = Kamal's own "Galle Road" address, not Nimali's villa)
TC12 edit other (4): 403
TC14 delete other: 403                                   (with a valid CSRF token, so the policy blocked it)
TC16 no token: 419
image: 200 image/png                                     (/storage/properties/... is served, so storage:link works)
TC15 logout: 302; after: 302 -> http://127.0.0.1:8000/login
listings: 6                                              (nothing was deleted by TC14)
```

## Files created / changed
- `database/seeders/DemoSeeder.php`: new, commented demo seeder. It is **not** called from `DatabaseSeeder`.
- `storage/app/public/properties/demo-*.png`: 6 generated placeholder images.
- MySQL `real_estate`: 2 users and 6 properties inserted. Nothing was deleted or reset.
- `docs/testing/manual-test-cases.md`: new manual test table and viva demo plan.
- `docs/testing/screenshots/.gitkeep`: new, empty folder for the student's screenshots.
- `docs/reports/02-demo-data-and-manual-tests.report.md`: this report.
- `docs/BRAIN.md`: status line appended.

## Test results
```
  Tests:    35 passed (96 assertions)
  Duration: 1.96s
```

## Problems & fixes
- **The task asks for placeholder JPGs, but this PHP build's GD cannot write JPEG** (`imagejpeg` is missing, `JPEG Support` is empty in `gd_info()`, see Task 01). → The seeder uses `imagejpeg` when it exists and falls back to `imagepng` otherwise. On this machine it wrote PNGs. Both formats are allowed by the upload validation, and the images display fine. On a PHP build with JPEG support the same code writes `.jpg` files.
- GD has no FreeType support, so TTF fonts are not available. → The title is drawn with built-in GD font 5 (`imagestring`). It is plain but readable.

## Open items / questions for the user
- The student must run all test cases in the browser, fill in "Actual result" / "Pass/Fail", and save the screenshots in `docs/testing/screenshots/`.
- TC07/TC08b need real files on the student's PC: a JPG/PNG under 2 MB, and a PDF or TXT file.
- After TC17, delete the `<script>` listing so it doesn't show up in other screenshots.
- `APP_DEBUG=true` is still set. Leave it on while testing (it gives more helpful errors), but set it to `false` before the final demo/submission.
- Checklist section 4 (security) is still not ticked. Once TC12, TC14, TC16 and TC17 are done in the browser, the matching items can be ticked.

## Notes for the project report (screenshots to take, things worth explaining)
- The manual test table can go straight into report chapter 5 (Testing: input, expected, actual; success and failure cases).
- Security chapter evidence: TC12/TC14 (403, authorization), TC16 (419, CSRF), TC17 (escaped script, XSS), TC01 + `SELECT password FROM users` (bcrypt hash), TC15 (session invalidated).
- Viva point: `DemoSeeder` creates listings through `$user->properties()->create()`, the same as the controller, because `user_id` is not mass assignable.
- Challenges & Solutions: GD without JPEG/FreeType → PNG fallback and the built-in bitmap font.
