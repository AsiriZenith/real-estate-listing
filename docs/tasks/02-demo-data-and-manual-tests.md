# Task 02 — Demo data + manual test checklist (for screenshots and viva)

Read `docs/BRAIN.md` first. Task 01 must be DONE.

## Part A — Demo seeder
Create `database/seeders/DemoSeeder.php` (do NOT call it from DatabaseSeeder automatically):
- 2 users: **Kamal Perera** `kamal@example.com` and **Nimali Silva** `nimali@example.com`, password `Password@123` (use `Hash::make`). Use `firstOrCreate` so running twice does not duplicate.
- 3 listings per user with realistic Sri Lankan data (e.g. "3 Bedroom House in Nugegoda", "Land Plot in Kandy", "Luxury Apartment in Colombo 03"), prices in LKR, phone numbers like `0771234567`, listing dates in the last month.
- Images: generate simple placeholder JPGs with PHP **GD** (solid colour background + the title text) and save them to the `public` disk under `properties/` — no internet downloads.
- Make it idempotent (skip a listing if the same title already exists for that user).
Run: `php artisan db:seed --class=DemoSeeder`. Verify row counts with
`C:\xampp\mysql\bin\mysql -u root real_estate -e "SELECT u.name, COUNT(p.id) FROM users u LEFT JOIN properties p ON p.user_id=u.id GROUP BY u.id;"`

## Part B — Manual test checklist
Create `docs/testing/manual-test-cases.md` with a table the student will execute in the browser and screenshot:

| TC ID | Scenario | Steps | Input data | Expected result | Actual result | Pass/Fail | Screenshot file |
|---|---|---|---|---|---|---|---|

Must cover at least (success + failure cases):
TC01 register new user · TC02 register with existing email · TC03 register with mismatched passwords ·
TC04 login valid · TC05 login invalid password · TC06 access /properties while logged out ·
TC07 create listing valid · TC08 create listing with empty fields / non-image file / invalid phone ·
TC09 view all listings (owner names visible) · TC10 My Listings shows only own ·
TC11 edit own listing · TC12 open edit URL of another user's listing (expect 403) ·
TC13 delete own listing (confirm dialog) · TC14 delete another user's listing (expect 403, use curl/form explanation) ·
TC15 logout then press browser Back / open /my-listings (expect login page) ·
TC16 CSRF: POST without token (expect 419) · TC17 XSS: title `<script>alert(1)</script>` is shown as text.
Leave "Actual result" and "Pass/Fail" empty. Screenshot file names like `tc07-create-success.png`
(the student saves them in `docs/testing/screenshots/` — create that folder with a `.gitkeep`).

Also add a short "How to show it in the viva" section: which demo user to log in as, and the 5-minute demo order.

## Done when
- DemoSeeder works and is idempotent; `php artisan test` still green
- `docs/testing/manual-test-cases.md` created
- report: `docs/reports/02-demo-data-and-manual-tests.report.md`; status line in BRAIN.md
