# Q&A Part 3: Security, Testing සහ Design 🔴 (Harder) · Questions 51–75

> **කොහොමද use කරන්නේ:** Part 1, 2 වගේමයි. මේ part එකේ ප්‍රශ්න ටිකක් අමාරුයි. ඒ නිසා **"ඇයි?"** කියන එකට වැඩි අවධානයක් දෙන්න.
> **Answer** = viva එකේ කියන්න පුළුවන් English · **🇱🇰 සිංහලෙන්** = තේරුම + අමතර පැහැදිලි කිරීම · **📂** = file එක
> Related lessons: **Lesson 05, 06**

---

## 🚪 Section H: Authentication සහ Sessions (Q51–57)

### Q51. What is the difference between authentication and authorization?
**Answer:** **Authentication** checks who the user is, for example by logging in with email and password. **Authorization** checks whether the authenticated user is allowed to do a specific action. In my project, authentication is done by Breeze and the `auth` middleware, and authorization is done by `PropertyPolicy`. If authentication fails, the user is redirected to login (302). If authorization fails, they get 403.

**🇱🇰 සිංහලෙන්:** Viva එකේ අහන්න **ගොඩක්ම ඉඩ තියෙන** ප්‍රශ්නයක් 🎯
- **Authentication = "ඔයා කවුද?"** Office එකේ gate එකේ **ID card එක check** කරන එක වගේ. අපේ project එකේ ඒක login එක.
- **Authorization = "ඔයාට මේක කරන්න අවසර තියෙනවද?"** ඇතුළට ආවට පස්සේ **manager ගේ කාමරයට යන්න අවසර තියෙනවද** කියලා බලන එක වගේ. අපේ project එකේ ඒක "මේ listing එකේ owner ද?" කියන check එක.

උදා: Kamal login වෙලා ඉන්නවා (**authenticated ✅**), හැබැයි Nimali ගේ listing එක edit කරන්න **authorized නැහැ ❌** → 403.

### Q52. How does registration work, and how is the password stored?
**Answer:** The registration form sends name, email, password and password confirmation. Breeze validates them: the email must be unique and the password must be confirmed. The password is hashed with `Hash::make()` (bcrypt) and the user is saved. Then the user is logged in automatically and redirected to the listings page.

📂 `app/Http/Controllers/Auth/RegisteredUserController.php` → `store()`

**🇱🇰 සිංහලෙන්:** Register වෙනකොට වෙන දේවල්:
1. **Validation**: name තියෙනවද, email එක valid ද සහ **database එකේ දැනටමත් නැද්ද** (`unique`, TC02), password සහ confirm password **සමානද** (`confirmed`, TC03)
2. **`Hash::make($request->password)`**: password එක **hash** කරනවා (Q53)
3. `User::create(...)` → database එකට save
4. `Auth::login($user)` → register වුණු ගමන් auto login
5. `/dashboard` → අපේ route එකෙන් `/properties` එකට redirect

Database එකේ password column එක බැලුවොත් පේන්නේ `Password@123` නෙවෙයි, `$2y$12$Xk3n...` වගේ **අක්ෂර 60ක hash එකක්**.

### Q53. What is password hashing? Why not store the plain password or encrypt it?
**Answer:** Hashing converts the password into a fixed string using a one-way function, so it cannot be converted back. Laravel uses bcrypt, which also adds a random salt and is slow on purpose. If the database is stolen, attackers cannot read the passwords. Encryption is two-way, so if the key is stolen the passwords can be decrypted. That is why passwords should be hashed, not encrypted.

**🇱🇰 සිංහලෙන්:** **Hashing** කියන්නේ **එක පැත්තකට විතරක් යන** (one-way) පරිවර්තනයක්. කුරුඳු පොතු කුඩු කළාට පස්සේ ආයේ පොත්ත හදන්න බැරි වගේ 🙂
- `Password@123` → bcrypt → `$2y$12$Xk3n...`. **ආපහු password එකට හරවන්න බැහැ.**
- **Login වෙනකොට කොහොමද check කරන්නේ?** User type කරපු password එක **ආයේ hash කරලා** database එකේ hash එකත් එක්ක **සසඳනවා**.
- **Salt** 🧂: hash කරන්න කලින් random අගයක් එකතු කරනවා. ඒ නිසා Kamal ටයි Nimali ටයි **එකම password එක තිබුණත් hashes දෙක වෙනස්** (Lesson 05 hands-on එකේ ඇස් දෙකෙන්ම දැක්කා).
- **ඇයි encrypt නොකරන්නේ?** Encryption **දෙපැත්තටම** යනවා (key එකෙන් ආයේ decrypt කරන්න පුළුවන්). Key එක හොරකම් කළොත් passwords ඔක්කොම කියවන්න පුළුවන්. Hash එකක නම් එහෙම key එකක්ම නැහැ.
- bcrypt හිතාමතාම **slow** නිසා passwords ලක්ෂ ගණනක් guess කරලා බලන (brute-force) attacks අමාරුයි.

### Q54. How does the login process work? What happens if the password is wrong?
**Answer:** `LoginRequest` validates the email and password and calls `Auth::attempt()`, which hashes the entered password and compares it with the stored hash. If it matches, the session ID is regenerated and the user is redirected. If not, the user sees "These credentials do not match our records." Login is also rate-limited: after 5 failed attempts the user must wait before trying again.

📂 `app/Http/Requests/Auth/LoginRequest.php` → `authenticate()`

**🇱🇰 සිංහලෙන්:** Login එකේ ආරක්ෂක දේවල් 3ක් තියෙනවා:
1. **`Auth::attempt()`**: email එකෙන් user හොයලා, password එක hash කරලා සසඳනවා
2. **Generic error message**: "Email එක වැරදියි" හෝ "Password එක වැරදියි" කියලා **වෙන වෙනම කියන්නේ නැහැ.** එහෙම කිව්වොත් hacker ට "මේ email එක system එකේ තියෙනවා" කියලා දැනගන්න පුළුවන් 🕵️
3. **Rate limiting**: වැරදි attempts **5කට** පස්සේ ටික වෙලාවක් lock කරනවා. Password guess කරන **brute-force attacks** නවත්වන්න

### Q55. What is a session? How does the server remember that a user is logged in?
**Answer:** HTTP is stateless, so the server does not remember previous requests by itself. After login, Laravel creates a session and stores it in the `sessions` database table. The browser receives a session cookie with the session ID and sends it with every request, so the server can identify the user. The cookie is HttpOnly, so JavaScript cannot read it.

**🇱🇰 සිංහලෙන්:** HTTP එකට **මතකයක් නැහැ** (stateless). හැම request එකක්ම server එකට අලුත් එකක්. එහෙනම් ඔයා login වෙලා කියලා මතක තියාගන්නේ කොහොමද?
1. Login වුණාම server එක **session** එකක් හදනවා. ඒක `sessions` table එකේ save වෙනවා (`.env` → `SESSION_DRIVER=database`), ID එකක් එක්ක
2. ඒ session ID එක **cookie** එකක් 🍪 විදියට browser එකට දෙනවා (`laravel_session`)
3. ඊළඟ හැම request එකකම browser එක ඒ cookie එක auto යවනවා
4. Server එක: "මේ ID එක, ආ Kamal ගේ session එක" ✅

Cookie එක **HttpOnly**. ඒ කියන්නේ JavaScript code එකකට ඒක කියවන්න බැහැ. ඒ නිසා XSS attack එකකින් session එක හොරකම් කරන්න අමාරුයි. (DevTools → Application → Cookies වලින් බලන්න පුළුවන්.)

### Q56. What happens when the user logs out? Why can't they go back to protected pages?
**Answer:** The logout method calls `Auth::logout()`, then `session()->invalidate()` to destroy the session data, and `session()->regenerateToken()` to create a new CSRF token. The old session is no longer valid, so if the user presses Back and reloads, or opens a protected page, the `auth` middleware redirects them to the login page.

📂 `app/Http/Controllers/Auth/AuthenticatedSessionController.php` → `destroy()`

**🇱🇰 සිංහලෙන්:** Logout එකේ steps 3:
1. `Auth::guard('web')->logout()`: user logout කරනවා
2. `session()->invalidate()`: session එක **සම්පූර්ණයෙන්ම විනාශ** කරනවා (පරණ cookie එක දැන් වැඩක් නැහැ)
3. `session()->regenerateToken()`: **අලුත් CSRF token** එකක් හදනවා

ඊට පස්සේ browser **Back** button එක ඔබුවොත් browser එකේ cache එකේ තියෙන **පරණ page එකක පින්තූරයක්** පේන්න පුළුවන්. හැබැයි **refresh** කළත්, මොනවා හරි click කළත් server එකට request එකක් යනවා. Session එක නැති නිසා `auth` middleware එක **login page** එකට යවනවා (TC15 එකේ video එකේ දැක්කේ මේක).

### Q57. Why is the session ID regenerated after login?
**Answer:** To prevent session fixation attacks. If an attacker could give a victim a known session ID before login, they could use the same ID after the victim logs in. Regenerating the session ID on login makes the old ID useless.

**🇱🇰 සිංහලෙන්:** **Session fixation** කියන attack එක නවත්වන්න. Attack එක මෙහෙමයි: hacker කෙනෙක් **තමන් දන්න session ID එකක්** victim ගේ browser එකට කොහොම හරි දානවා. Victim ඒ session එකෙන් login වුණොත්, hacker ටත් ඒ ID එකෙන් victim ගේ account එකට යන්න පුළුවන් 😱 Laravel එක login වුණු ගමන් **`$request->session()->regenerate()`** කරලා **අලුත් session ID එකක්** දෙනවා. එතකොට hacker දන්න පරණ ID එක වැඩක් නැහැ. Lesson 05 hands-on එකේ logout/login කළාම cookie value එක වෙනස් වුණේ මේ නිසා.

---

## 🛡️ Section I: Authorization සහ Security Attacks (Q58–66)

### Q58. How do you make sure only the owner can edit or delete a listing?
**Answer:** I created `PropertyPolicy` with `update()` and `delete()` methods that return `$user->id === $property->user_id`. In the controller, `edit()`, `update()` and `destroy()` call `Gate::authorize()`, which returns 403 if the policy returns false. In the view, `@can('update', $property)` shows the Edit and Delete buttons only to the owner.

📂 `app/Policies/PropertyPolicy.php` · `PropertyController.php` · `partials/card.blade.php`

**🇱🇰 සිංහලෙන්:** Policy එකේ rule එක ගොඩක් සරලයි: **"login user ගේ ID == listing එකේ `user_id` ද?"** `true` නම් අවසරයි, `false` නම් නැහැ. Laravel එක `Property` model එකට `PropertyPolicy` කියන නමින්ම auto සම්බන්ධ කරනවා (auto-discovery). ඒ rule එක **තැන් දෙකක** use කරනවා:
| තැන | Code | කරන දේ |
|---|---|---|
| View | `@can('update', $property)` | Owner නොවන කෙනාට buttons **පේන්නේ නැහැ** |
| Controller | `Gate::authorize('update', $property)` | Request එක ආවත් **403** දෙනවා |

### Q59. The Edit and Delete buttons are already hidden. Why do you also need the check in the controller?
**Answer:** Hiding buttons only changes the user interface. An attacker can still type the URL or send a forged request using browser DevTools or tools like curl. The server must always check permissions itself. This is called defense in depth. I tested this in TC12 and TC14: both returned 403 and the listing was not changed.

**🇱🇰 සිංහලෙන්:** හොඳම ප්‍රශ්නයක් 🎯 Buttons හංගන එක **"දොර පේන්නේ නැති වෙන්න තිරයක් දානවා"** වගේ, **දොරට lock එකක් නෙවෙයි.** Hacker කෙනෙක්ට:
- URL එක අතින් type කරන්න පුළුවන් (`/properties/4/edit`, TC12)
- DevTools එකෙන් තමන්ගේ delete form එකේ URL එක වෙනස් කරලා වෙන කෙනෙක්ගේ listing එකට DELETE request එකක් යවන්න පුළුවන් (TC14, ඔයාම කළා!)

ඒ නිසා ඇත්ත ආරක්ෂාව **server එකේ** තියෙන්න ඕනේ. Golden rule එක 🏆 ***"Never trust the client"***: browser එකෙන් එන කිසිම දෙයක් විශ්වාස කරන්න එපා. UI එකේ hide කරන එක **user experience** එකට, server check එක **security** එකට. මේ layers දෙකට කියන්නේ **defense in depth** කියලා.

### Q60. What is CSRF? How did you prevent it?
**Answer:** CSRF (Cross-Site Request Forgery) is an attack where a malicious website makes the user's browser send a request to my site while the user is logged in, for example to delete a listing. Laravel prevents it with a CSRF token. Every form includes `@csrf`, which adds a hidden secret token. Requests without a valid token are rejected with 419 Page Expired, as tested in TC16.

**🇱🇰 සිංහලෙන්:** Attack එක මෙහෙමයි 🎭: ඔයා අපේ site එකේ login වෙලා ඉන්නවා. ඒ අතරේ `evil.com` කියන site එකකට යනවා. ඒ site එකේ **hidden form එකක්** තියෙනවා. ඒක ඔයා නොදැනීම අපේ site එකට "delete listing 1" කියලා request එකක් යවනවා. ඔයාගේ browser එක **ඔයාගේ session cookie එකත් එක්කම** ඒක යවන නිසා server එක හිතන්නේ ඔයාමයි ඉල්ලුවේ කියලා 😱

**විසඳුම:** හැම form එකකම `@csrf` → **random රහස් token එකක්** hidden field එකක් විදියට. ඒ token එක **අපේ site එකේ pages වලට විතරයි** ලැබෙන්නේ. `evil.com` එකට ඒක දැනගන්න විදියක් නැහැ. Token එක නැති, නැත්නම් වැරදි POST/PUT/DELETE request එකක් ආවොත් Laravel එක **419** දීලා reject කරනවා. TC16 එකේ curl එකෙන් token එක නැතුව request එකක් යවලා 419 ආපු එක මේකට evidence එක.

### Q61. What is XSS? How did you prevent it?
**Answer:** XSS (Cross-Site Scripting) is an attack where someone saves malicious JavaScript, for example in a listing title, and it runs in other users' browsers. Blade's `{{ }}` automatically escapes HTML, so `<script>` is shown as text and not executed. I never used `{!! !!}`, which prints without escaping. TC17 proved this: the title `<script>alert(1)</script>` was displayed as text.

**🇱🇰 සිංහලෙන්:** Attack එක 💉: Hacker කෙනෙක් listing title එකට `<script>document.cookie සොරකම් කරන code</script>` දානවා. Escape නොකළොත්, **All Listings page එක බලන හැම කෙනෙක්ගෙම browser එකේ** ඒ script එක run වෙනවා.

**විසඳුම:** Blade **`{{ }}`** data පෙන්නන්න කලින් **escape** කරනවා. ඒ කියන්නේ `<` → `&lt;`, `>` → `&gt;` වගේ විශේෂ characters වලට හරවනවා. එතකොට browser එක ඒක **text** එකක් විදියට **පෙන්නනවා විතරයි, run කරන්නේ නැහැ**. `{!! !!}` (escape නොකරන syntax එක) project එකේ **එක තැනකවත් use කරලා නැහැ** (grep කරලා check කළා). TC17 එකේ page source එකේ `&lt;script&gt;` පේනවා. ඒක තමයි evidence එක.

### Q62. What is SQL injection? How is your project protected?
**Answer:** SQL injection is an attack where user input is inserted into an SQL query and changes its meaning, for example `' OR '1'='1`. My project uses Eloquent and the query builder for all database access. They use PDO prepared statements, which send the query and the data separately, so input is always treated as data, never as SQL code. There is no raw SQL in my code.

**🇱🇰 සිංහලෙන්:** Attack එක 🗃️: Code එකේ user input එක **කෙලින්ම SQL query එකට එකතු කළොත්**:
```php
// ❌ භයානකයි (අපේ project එකේ නැහැ!)
"SELECT * FROM users WHERE email = '" . $email . "'"
```
Hacker `$email` එකට `' OR '1'='1` දැම්මොත් query එක `... WHERE email = '' OR '1'='1'` වෙනවා. `'1'='1'` හැමවිටම true නිසා **users ඔක්කොම** return වෙනවා 😱

**විසඳුම:** Eloquent **prepared statements** use කරනවා: query එක (`WHERE email = ?`) සහ data එක (`' OR '1'='1`) **වෙන වෙනම** database එකට යවනවා. Database එක data එක **සාමාන්‍ය text එකක් විතරයි** කියලා සලකනවා, SQL code එකක් විදියට run කරන්නේ නැහැ ✅ අපේ project එකේ **raw SQL** (`DB::raw`, `DB::select`) එකක්වත් නැහැ.

### Q63. What is mass assignment? How is it prevented?
**Answer:** Mass assignment means filling many model fields at once with `create($data)` or `update($data)`. The risk is that an attacker adds extra fields to the form, such as `user_id`, to change data they shouldn't. I prevent it with `$fillable` in the Property model, which lists only the allowed form fields and does not include `user_id`. This is tested by `test_user_id_cannot_be_mass_assigned`.

**🇱🇰 සිංහලෙන්:** Part 2 Q39 එකේ විස්තරේ මතකද? සාරාංශය: `create($data)` එකට form එකේ data **ඔක්කොම එකපාර** දෙනවා. Hacker කෙනෙක් DevTools එකෙන් form එකට `<input name="user_id" value="2">` එකතු කළොත්, `$fillable` නැත්නම් **Nimali ගේ නමින් listing එකක්** දාන්න පුළුවන් 📦 `$fillable` whitelist එකේ `user_id` නැති නිසා ඒ field එක **ignore** වෙනවා. ඒ වගේම listing එක හදන්නේ `$request->user()->properties()->create()` එකෙන් නිසා `user_id` එක හැමවිටම **login user ගේම** එක. මේක automated test එකකින් ඔප්පු කළා.

### Q64. How did you protect sensitive information?
**Answer:** Sensitive settings such as the database password and `APP_KEY` are in the `.env` file, which is excluded from Git with `.gitignore` and not included in the submission ZIP. `APP_DEBUG` is set to false for submission, so error pages do not show code or file paths. The User model's `$hidden` property hides the password hash and remember token when the user is converted to JSON or an array.

**🇱🇰 සිංහලෙන්:** රහස් ආරක්ෂා කරන ක්‍රම 3ක්:
1. **`.env` file එක** → `.gitignore` එකේ තියෙන නිසා GitHub එකට යන්නේ නැහැ, ZIP එකටත් දාලා නැහැ. ඒ වෙනුවට `.env.example` sample එක විතරයි
2. **`APP_DEBUG=false`** → Debug mode **on** නම් error එකක් ආවොත් **code එක, file paths, සමහර විට DB details** පවා screen එකේ පේනවා. ඒ තොරතුරු hacker කෙනෙක්ට ගොඩක් වටිනවා. Development එකේදී on කරන්නේ debug කරන්න ලේසි නිසා, submission එකට off
3. **`$hidden`** (`User.php`) → user object එක JSON එකක් වගේ convert කළත් `password` hash එකයි `remember_token` එකයි ඇතුළත් වෙන්නේ නැහැ

### Q65. How does your project handle errors?
**Answer:** Validation errors are shown under each form field with clear messages, and the old input is kept. Successful actions show green flash messages. If a user is not allowed to do something, a custom, friendly 403 page is shown instead of a technical error. Missing records return 404.

📂 `resources/views/errors/403.blade.php` · `partials/flash.blade.php`

**🇱🇰 සිංහලෙන්:** Error handling එකේ අරමුණ: **user ට තේරෙන, ආරක්ෂිත messages** පෙන්නන එක. Technical errors (stack traces) පෙන්නන්නේ නැහැ:
- **Validation errors** → field එකට යටින් රතු පාටින් ("The title field is required."), type කරපු values නැති වෙන්නේ නැහැ
- **Success** → green flash message ("Property listing created successfully.")
- **403** → අපිම හදපු friendly page එක: "You are not allowed to perform this action. You can only manage your own listings." + "Go to My Listings" link එක. Laravel එක `resources/views/errors/403.blade.php` කියන නමින් file එකක් තිබුණොත් ඒක auto use කරනවා
- **404** → නැති listing ID එකකට route model binding එකෙන් auto

### Q66. Can you list the 12 security measures in your project?
**Answer:**
1. **Password hashing:** bcrypt via `Hash::make()`
2. **Input validation:** server-side `$request->validate()`
3. **Authentication:** Breeze, `auth` middleware, rate limiting
4. **Authorization:** `PropertyPolicy` with `Gate::authorize()`
5. **Session management:** database sessions, regenerated on login, invalidated on logout
6. **CSRF protection:** `@csrf` in every form (419)
7. **SQL injection prevention:** Eloquent prepared statements
8. **Mass assignment protection:** `$fillable` without `user_id`
9. **XSS prevention:** Blade `{{ }}` escaping
10. **Sensitive information protection:** `.env` excluded, `APP_DEBUG=false`, `$hidden`
11. **Error handling:** validation messages, flash messages, custom 403 page
12. **Access control:** `@can` in views plus server-side policy checks

**🇱🇰 සිංහලෙන්:** Assignment PDF එකේ section 4 එකේ ඉල්ලපු points 12 මේවාමයි. Report එකේ section 6 table එකේත් තියෙනවා. කට පාඩම් කරගන්න පොඩි trick එකක්: **"User → Data → Attacks → Secrets"** කියන order එකට හිතන්න:
- **User ගැන (1, 3, 4, 5, 12):** hashing, authentication, authorization, sessions, access control
- **Data ගැන (2, 8):** validation, mass assignment
- **Attacks (6, 7, 9):** CSRF, SQL injection, XSS
- **Secrets සහ errors (10, 11):** sensitive info, error handling

---

## 🧪 Section J: Testing (Q67–71)

### Q67. How did you test your system?
**Answer:** I used two types of testing. Manual testing: I wrote 19 test cases (TC01–TC17) covering success and failure scenarios, ran them in the browser and saved screenshots as evidence. Automated testing: I wrote PHPUnit feature tests. In total 35 tests pass, including 10 tests for the listing features.

**🇱🇰 සිංහලෙන්:** Testing වර්ග දෙකක් කළා:
| | Manual | Automated |
|---|---|---|
| කොහොමද | Browser එකේ අතින් click කරලා | Code එකකින් (`php artisan test`) |
| ගණන | Test cases 19 | Tests 35 (assertions 96) |
| Evidence | Screenshots / videos | Terminal output |
| වාසිය | ඇත්ත UI එක (confirm dialog වගේ) බලන්න පුළුවන් | තත්පර 2න් ඔක්කොම ආයේ check කරන්න පුළුවන් |

**Success cases** (හරි data එකෙන් වැඩ කරනවද) සහ **failure cases** (වැරදි data / අවසර නැති actions block වෙනවද) දෙකම test කළා. Report එකේ section 5 එකේ table එක තියෙනවා.

### Q68. What is a feature test? Explain one of your tests.
**Answer:** A feature test sends HTTP requests to the application and checks the response, testing the full flow from route to database. For example, `test_user_cannot_delete_another_users_listing` creates a listing and a different user (Arrange), sends a DELETE request as that user (Act), and checks that the response is 403 and the listing still exists in the database (Assert).

📂 `tests/Feature/PropertyTest.php`

**🇱🇰 සිංහලෙන්:** **Feature test** එකක් කියන්නේ **browser එකක් වගේ app එකට requests යවලා** ප්‍රතිඵලය check කරන test එකක්. Route → middleware → controller → database ඔක්කොම test වෙනවා. (**Unit test** එකක් කියන්නේ **එක function එකක් විතරක්** test කරන එක.) හැම test එකකම **AAA** pattern එක තියෙනවා:
1. **Arrange (ලෑස්ති කරනවා):** `Property::factory()->create()` → listing එකක්, `User::factory()->create()` → වෙන user කෙනෙක්
2. **Act (කරනවා):** `$this->actingAs($otherUser)->delete("/properties/{id}")` → "මේ user විදියට delete request එකක් යවන්න"
3. **Assert (check කරනවා):** `->assertForbidden()` (403 ද?) + `assertDatabaseHas(...)` (listing එක තාම තියෙනවද?)

මේක TC14 manual test එකේ **automated version එක**.

### Q69. Your tests create and delete data. Do they affect your real database?
**Answer:** No. `phpunit.xml` configures the tests to use an in-memory SQLite database, and the `RefreshDatabase` trait resets it for each test. `Storage::fake()` is used so uploaded test images are not saved in the real storage folder. The real MySQL data is never touched.

**🇱🇰 සිංහලෙන්:** නැහැ 👍 Tests run වෙන්නේ **වෙනම, තාවකාලික database එකක**:
- **`phpunit.xml`** → tests වලට **in-memory SQLite** database එකක් use කරන්න කියලා set කරලා තියෙනවා (RAM එකේ විතරක් තියෙන database එකක්, tests ඉවර වුණාම නැති වෙනවා)
- **`RefreshDatabase`** → **හැම test එකකටම කලින්** database එක හිස් කරලා tables අලුතින් හදනවා. ඒ නිසා එක test එකක data අනිත් test එකට බලපාන්නේ නැහැ
- **`Storage::fake('public')`** → test images ඇත්ත folder එකට save වෙන්නේ නැහැ
- **Factories** (`PropertyFactory`, `UserFactory`) → tests වලට **fake data** auto හදනවා

ඒ නිසා Kamal, Nimali ගේ ඇත්ත MySQL data වලට කිසිම බලපෑමක් නැහැ.

### Q70. In the tests you send POST and DELETE requests without a CSRF token. Why don't they fail with 419?
**Answer:** Laravel automatically disables CSRF verification when running automated tests, so tests can focus on the application logic. CSRF protection in the real application was tested manually in TC16, where a request without a token returned 419.

**🇱🇰 සිංහලෙන්:** හොඳ "tricky" ප්‍රශ්නයක් 🙂 Laravel එක **tests run වෙනකොට විතරක්** CSRF check එක auto off කරනවා. Tests වල අරමුණ business logic එක (validation, authorization) test කරන එක, ඒ නිසා හැම test එකකටම token ගන්න කරදරය නැති කරනවා. **ඇත්ත app එකේ CSRF වැඩ කරනවා** කියලා අපි වෙනම **manual test එකකින් (TC16)** ඔප්පු කළා: token එක නැතුව යවපු request එකට **419** ආවා. Testing වර්ග දෙකම එකට use කරන්නේ ඇයි කියන එකට මේක හොඳ උදාහරණයක්.

### Q71. Why are automated tests useful if you already did manual testing?
**Answer:** Automated tests can be run again in a few seconds after every code change, so they quickly show if a change broke something (regression). Manual tests are slow to repeat. For example, if I accidentally changed the policy to always return true, the test `user_cannot_delete_another_users_listing` would immediately fail.

**🇱🇰 සිංහලෙන්:** Manual testing **එක පාරක්** කරන්න හොඳයි, හැබැයි code එකේ පොඩි වෙනසක් කළාම test cases 19ම **ආයේ අතින් කරන්න** පැයක් යනවා. Automated tests **තත්පර 2න්** ඔක්කොම check කරනවා. මේකට කියන්නේ **regression testing** කියලා: "අලුත් වෙනසක් නිසා පරණ, හරියට වැඩ කරපු දෙයක් කැඩුණාද?" Lesson 06 hands-on එකේ කළේ ඒක: Policy එකේ `return true;` කියලා bug එකක් දැම්මාම test එක **වහාම fail වුණා** ❌ ඒ කියන්නේ tests වලින් **security bugs පවා** ඉක්මනට අල්ලගන්න පුළුවන්.

---

## 🧠 Section K: Design Decisions සහ "What if…?" (Q72–75)

### Q72. Why did you use Laravel Breeze instead of writing your own login system?
**Answer:** Authentication is security-critical and easy to get wrong. Breeze is the official Laravel starter kit, tested and maintained by the Laravel team. It already includes password hashing, session regeneration, rate limiting, CSRF protection and password reset. The assignment also recommends using Laravel's built-in authentication. This let me focus on the listing features.

**🇱🇰 සිංහලෙන්:** Login system එකක් මුල ඉඳන් ලියනකොට **security mistakes** කරන්න ගොඩක් ලේසියි. උදා: password එක plain text විදියට save කරන එක, session regenerate නොකරන එක, rate limiting අමතක වෙන එක. Breeze එක **Laravel team එකම** හදලා, ලක්ෂ ගණනක් projects වල use කරලා test වෙලා තියෙන එකක්. ඒ ආරක්ෂක features ඔක්කොම **දැනටමත් ඇතුළත්**. "Reinvent the wheel" කරන්නේ නැතුව (රෝදය ආයේ හොයාගන්නේ නැතුව), project එකේ ප්‍රධාන කොටසට, ඒ කියන්නේ listings වලට, කාලය යෙදෙව්වා.

### Q73. Why did you use `with('user')` in the All Listings query? (N+1 problem)
**Answer:** Each card shows the owner's name. Without eager loading, Laravel would run one query for the listings and then one extra query for each listing's user, which is the N+1 problem (10 queries for 9 listings). `with('user')` loads all the owners in one extra query, so only 2 queries are needed. This makes the page faster.

**🇱🇰 සිංහලෙන්:** All Listings page එකේ cards 9ක් තියෙනවා, හැම එකකම "Published by …" කියලා owner ගේ නම තියෙනවා.
- **`with` නැතුව:** listings 9 ගන්න query **1**ක් + **හැම card එකකටම** owner ගන්න query 1 බැගින් **9**ක් = **10** 🐢 (N listings නම් N+1 queries, ඒ නිසා නම "**N+1 problem**")
- **`with('user')` එක්ක (eager loading):** listings query 1 + owners **ඔක්කොම එකපාර** query 1 = **2යි** 🚀

Listings 100ක් තිබුණොත් 101 vs 2. වෙනස ලොකුයි! Performance එකට වැදගත් design decision එකක්.

### Q74. If you had to add a new field, for example "number of bedrooms", what would you change?
**Answer:** Five steps:
1. Create a migration to add a `bedrooms` column and run `php artisan migrate`.
2. Add `bedrooms` to `$fillable` in the Property model.
3. Add a validation rule in the controller's `rules()`, for example `nullable|integer|min:0`.
4. Add an input field to `partials/form.blade.php` using `old('bedrooms', $property?->bedrooms)`.
5. Display it in `partials/card.blade.php`.

**🇱🇰 සිංහලෙන්:** Viva එකේ **live change** එකක් විදියට අහන්න ඉඩ තියෙන ප්‍රශ්නයක් 🛠️ Order එක මතක තියාගන්න: **Migration → Model → Validation → Form → View** (Database එකේ ඉඳන් screen එක දක්වා):
1. **Database:** `php artisan make:migration add_bedrooms_to_properties_table` → `$table->integer('bedrooms')->nullable();` → migrate. (**පරණ migration එක edit කරන්නේ නැහැ.** අලුත් එකක් හදනවා, එතකොට තියෙන data වලට හානියක් නැහැ)
2. **Model:** `$fillable` එකට එකතු නොකළොත් save වෙන්නේ නැහැ (mass assignment protection මතකද?)
3. **Validation:** වැරදි data (අකුරු, negative numbers) block කරන්න
4. **Form:** user ට type කරන්න field එකක්. `old()` එක්ක, edit එකේ pre-fill වෙන්න
5. **Card:** listings වල පෙන්නන්න

`nullable` දාන්නේ දැනට තියෙන listings වලට bedrooms value එකක් නැති නිසා.

### Q75. What are the limitations of your system, and how could you improve it?
**Answer:** Current limitations: there is no search or filtering, each listing has only one image, there is no separate details page, email verification is not enforced, and there is no admin panel. Possible improvements: search and filters by location and price, multiple images per listing, a property details page, email verification, an admin role to moderate listings, and deploying the system to a real server with HTTPS.

**🇱🇰 සිංහලෙන්:** "ඔයාගේ project එකේ අඩුපාඩු මොනවද?" කියලා ඇහුවොත් **බය නැතුව අවංකව** කියන්න. ඒක හොඳ ලකුණක් (critical thinking) 👍 Report එකේ Conclusion එකේත් මේවා තියෙනවා:
| දැනට නැති දේ | Improvement එක |
|---|---|
| Search / filter නැහැ | Location, price range එකෙන් search කරන්න |
| එක image එකයි | Images කීපයක් (gallery) |
| Details page එකක් නැහැ (`show` route එක except කළා) | Listing එකක සම්පූර්ණ විස්තර page එකක් |
| Email verify කරන්නේ නැහැ | Register වුණාම email verification |
| Admin කෙනෙක් නැහැ | වැරදි/spam ads ඉවත් කරන්න admin role එකක් |
| Local PC එකේ විතරයි | Real server එකකට **HTTPS** එක්ක deploy කරන්න |

මේවා **assignment scope එකෙන් පිට** නිසා කළේ නැහැ කියලත් කියන්න පුළුවන්. Report එකේ Scope section එකේ (1.3) ඒක සඳහන් කරලා තියෙනවා.

---

## 🎉 Q&A Series එක සම්පූර්ණයි!
| Part | Level | ප්‍රශ්න |
|---|---|---|
| Part 1: Basics | 🟢 Easy | Q1–25 |
| Part 2: Implementation | 🟡 Medium | Q26–50 |
| Part 3: Security, Testing & Design | 🔴 Harder | Q51–75 |

**Viva එකට කලින් අන්තිම revision එකට:** හැම part එකකම 🎯 mark කරපු ප්‍රශ්න ආයේ කියවන්න, ඒ වගේම Lesson 06 එකේ **demo script** එක පුහුණු වෙන්න. සුබ පැතුම්! 🍀
