# Manual test cases — Real Estate Listing Management Website

Run these in the browser at http://127.0.0.1:8000 (start with `php artisan serve`).
Before starting, load the demo data: `php artisan db:seed --class=DemoSeeder`.

**Demo accounts** (password for both: `Password@123`)
| Name | Email | Listings |
|---|---|---|
| Kamal Perera | kamal@example.com | 3 Bedroom House in Nugegoda, Land Plot in Kandy, Luxury Apartment in Colombo 03 |
| Nimali Silva | nimali@example.com | Beach Villa in Galle, Commercial Building in Kurunegala, Tea Estate Bungalow in Nuwara Eliya |

Fill in **Actual result** and **Pass/Fail** while testing. Save each screenshot in `docs/testing/screenshots/` with the given file name.

| TC ID | Scenario | Steps | Input data | Expected result | Actual result | Pass/Fail | Screenshot file |
|---|---|---|---|---|---|---|---|
| TC01 | Register a new user (success) | 1. Log out if logged in. 2. Open `/register`. 3. Fill all fields. 4. Click **Register**. | Full Name: `Saman Kumara`, Email: `saman@example.com`, Password: `Password@123`, Confirm: `Password@123` | Account created, user is logged in automatically and redirected to **All Property Listings**. Name shown in the top navigation. In the DB the password is stored as a bcrypt hash (`$2y$12$...`). | | | `tc01-register-success.png` |
| TC02 | Register with an existing email (failure) | 1. Open `/register`. 2. Use an email that already exists. 3. Click **Register**. | Full Name: `Test`, Email: `kamal@example.com`, Password/Confirm: `Password@123` | Stays on register form, error under Email: "The email has already been taken." No new user created. | | | `tc02-register-duplicate-email.png` |
| TC03 | Register with mismatched passwords (failure) | 1. Open `/register`. 2. Type different passwords. 3. Click **Register**. | Full Name: `Test User`, Email: `test2@example.com`, Password: `Password@123`, Confirm: `Password@999` | Error under Password: "The password field confirmation does not match." No user created. | | | `tc03-register-password-mismatch.png` |
| TC04 | Login with valid credentials (success) | 1. Open `/login`. 2. Enter credentials. 3. Click **Log in**. | `kamal@example.com` / `Password@123` | Redirected to **All Property Listings**; "Kamal Perera" shown in navigation. | | | `tc04-login-success.png` |
| TC05 | Login with wrong password (failure) | 1. Open `/login`. 2. Enter wrong password. 3. Click **Log in**. | `kamal@example.com` / `wrongpass` | Stays on login page with error "These credentials do not match our records." Email field keeps its value. | | | `tc05-login-invalid.png` |
| TC06 | Access a protected page while logged out | 1. Log out. 2. Type `http://127.0.0.1:8000/properties` in the address bar. | URL `/properties` | Redirected to `/login` page (protected by `auth` middleware). | | | `tc06-protected-redirect-login.png` |
| TC07 | Create a listing with valid data (success) | 1. Log in as Kamal. 2. Click **+ Add Listing**. 3. Fill all fields, choose an image. 4. Click **Publish Listing**. | Title: `2 Bedroom Annex in Maharagama`, Image: any JPG/PNG < 2 MB, Description: `Fully tiled annex with separate entrance.`, Location: `High Level Road, Maharagama`, Price: `45000`, Contact: `0771234567`, Date: today | Redirected to **My Listings** with green message "Property listing created successfully." New card shows the image and all details. | | | `tc07-create-success.png` |
| TC08a | Create listing with empty fields (failure) | 1. **+ Add Listing**. 2. Leave fields empty (remove the HTML `required` check with browser DevTools, or submit after clearing). 3. Submit. | All fields empty | Form shown again with an error under each required field (e.g. "The title field is required."). Nothing saved. | | | `tc08a-create-empty-fields.png` |
| TC08b | Create listing with a non-image file (failure) | 1. **+ Add Listing**. 2. Fill valid data but choose a `.pdf` or `.txt` file as image (choose "All files" in the file dialog). 3. Submit. | Image: `document.pdf` | Error under image: "The property image field must be an image." Nothing saved. | | | `tc08b-create-non-image.png` |
| TC08c | Create listing with invalid phone number (failure) | 1. **+ Add Listing**. 2. Fill valid data, phone too short / with letters. 3. Submit. | Contact: `12ab` | Error under Contact Number: "The contact number field format is invalid." Other fields keep their values. | | | `tc08c-create-invalid-phone.png` |
| TC09 | View all listings (owner names visible) | 1. Log in as Kamal. 2. Click **All Listings**. | — | Cards for listings of **both** Kamal and Nimali are shown, each with image, price (LKR), location, phone, date and "Published by <name>". Edit/Delete buttons appear **only** on Kamal's cards. | | | `tc09-all-listings.png` |
| TC10 | My Listings shows only own listings | 1. Logged in as Kamal, click **My Listings**. | — | Only Kamal's listings shown (Nugegoda, Kandy, Colombo 03 + any created in TC07). None of Nimali's listings. | | | `tc10-my-listings.png` |
| TC11 | Edit own listing (success) | 1. In **My Listings** click **Edit** on "Land Plot in Kandy". 2. Check the form is pre-filled. 3. Change price. 4. Leave image empty. 5. **Save Changes**. | Price: `9250000` | Redirected to **My Listings** with "Property listing updated successfully." New price shown, old image kept. | | | `tc11-edit-own-success.png` |
| TC12 | Open edit URL of another user's listing (failure) | 1. Logged in as Kamal. 2. Find the ID of one of Nimali's listings (log in as Nimali → hover **Edit** to see the URL, e.g. `/properties/4/edit`). 3. As Kamal, type that URL. | URL `/properties/{nimali_listing_id}/edit` | Custom **403 – Access Denied** page: "You are not allowed to perform this action…". | | | `tc12-edit-other-403.png` |
| TC13 | Delete own listing with confirmation | 1. In **My Listings** click **Delete** on a listing. 2. Click **Cancel** in the dialog first (nothing happens). 3. Click **Delete** again and **OK**. | — | Browser shows "Are you sure you want to delete this listing?". Cancel → listing stays. OK → "Property listing deleted successfully." and the card is gone (image file also deleted). | | | `tc13-delete-confirm.png`, `tc13-delete-success.png` |
| TC14 | Delete another user's listing (failure) | No Delete button is shown on other users' cards, so the request must be forged: 1. Logged in as Kamal, open DevTools on **My Listings**. 2. On one of Kamal's delete forms, change the form `action` to `/properties/{nimali_listing_id}`. 3. Click **Delete** → OK. (Alternative: curl with Kamal's session cookie + CSRF token: `curl -X POST -b cookies.txt -d "_token=...&_method=DELETE" http://127.0.0.1:8000/properties/4`.) | Nimali's listing ID | **403 – Access Denied** page. Nimali's listing still exists (server-side check by `PropertyPolicy`, not only hidden buttons). | | | `tc14-delete-other-403.png` |
| TC15 | Logout then press Back / open My Listings | 1. Click name → **Log Out**. 2. Press the browser **Back** button and then reload (or open `/my-listings`). | URL `/my-listings` | Redirected to the **login** page. The session is invalidated, so protected pages can't be used. (Back may show a cached copy until reload; any click/reload goes to login.) | | | `tc15-logout-back.png` |
| TC16 | CSRF: POST without a token (failure) | 1. Logged in, open DevTools on **+ Add Listing**. 2. Delete the hidden input `<input name="_token">`. 3. Submit the form. (Alternative: `curl -X POST http://127.0.0.1:8000/properties -d "title=x"`.) | Form without `_token` | **419 Page Expired** error. Nothing saved. | | | `tc16-csrf-419.png` |
| TC17 | XSS: script in title is shown as text | 1. **+ Add Listing**. 2. Use the script below as Title, fill other fields validly. 3. Publish. 4. Open **All Listings**. | Title: `<script>alert(1)</script>` | No alert pop-up. The title is displayed literally as `<script>alert(1)</script>` (Blade `{{ }}` escapes it). View page source shows `&lt;script&gt;`. Delete this listing afterwards. | | | `tc17-xss-escaped.png` |

### Pre-check by the agent (curl, 2026-12-04)
The expected results of TC04, TC05, TC06, TC09, TC10, TC12, TC14, TC15 and TC16 were confirmed with scripted HTTP requests against the demo data. The responses were 302 to the dashboard, 302 back to login, 302 to login, both owners visible, only own listings shown, 403, 403, 302 to login, and 419. The student must still run every case in the browser and take the screenshots.

## How to show it in the viva

**Before the viva**
1. Start XAMPP **MySQL** only (Apache is not needed).
2. `php artisan serve` → open http://127.0.0.1:8000.
3. Make sure demo data exists: `php artisan db:seed --class=DemoSeeder` (safe to run again).
4. Have two browsers ready (e.g. Chrome normal + Chrome Incognito): **Kamal** in one, **Nimali** in the other.

**5-minute demo order**
| Time | What to show | Talking point |
|---|---|---|
| 0:00–0:45 | Open `/properties` logged out → redirected to login. Register a new user (TC01), then show the hashed password in MySQL (`SELECT email, password FROM users;`). | Authentication, `auth` middleware, bcrypt password hashing |
| 0:45–1:15 | Log out, log in as **Kamal** with a wrong password (TC05), then the right one (TC04). | Validation messages, session regeneration on login |
| 1:15–2:15 | **All Listings** (owner names, Edit/Delete only on Kamal's cards) → **My Listings** → **+ Add Listing** with a phone `12ab` (TC08c error), then fix it and publish (TC07). | `@can` + `PropertyPolicy`, `$request->validate()`, image upload to `storage/app/public` |
| 2:15–3:00 | Edit own listing (pre-filled form, TC11). Delete own listing with the confirm dialog (TC13). | Old image deleted from storage, flash messages |
| 3:00–4:00 | As Kamal, type Nimali's edit URL → **403 page** (TC12). Explain that the delete is also checked on the server (TC14). | Authorization on the server, not only hidden buttons. `user_id` not in `$fillable` (mass assignment) |
| 4:00–4:40 | Create a listing with `<script>alert(1)</script>` as the title → shown as text (TC17). Remove `_token` in DevTools → 419 (TC16). | XSS escaping with `{{ }}`, CSRF tokens. Eloquent prepared statements prevent SQL injection |
| 4:40–5:00 | Log out → Back/reload → login page (TC15). Optionally show `php artisan test` (35 passed). | Session invalidation, automated feature tests |
