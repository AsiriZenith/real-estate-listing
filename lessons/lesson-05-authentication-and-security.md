# Lesson 05: Authentication සහ Security 🔐 ⏱️ ~40 min

> **මේ lesson එක ඉවර වුණාම ඔයා දන්නවා:**
> - **Authentication** vs **Authorization** වෙනස (viva එකේ අහන්න ගොඩක් ඉඩ තියෙන ප්‍රශ්නයක් 🎯)
> - Register / Login / Logout ඇතුළේ ඇත්තටම වෙන දේ
> - **Sessions** සහ cookies
> - **PropertyPolicy** එකෙන් "owner ට විතරයි" කියන rule එක ක්‍රියාත්මක කරන හැටි
> - Common attacks (CSRF, XSS, SQL Injection, Mass Assignment) සහ අපේ project එක ඒවා නවත්වන හැටි
> - Assignment එකේ ඉල්ලපු **security points 12ම**

---

## 1. Authentication vs Authorization 🎯 (විනාඩි 3)

| | **Authentication** | **Authorization** |
|---|---|---|
| ප්‍රශ්නය | **"ඔයා කවුද?"** | **"ඔයාට මේක කරන්න අවසර තියෙනවද?"** |
| උපමාව | Office එකේ gate එකේ **ID card** check කරන එක | ඇතුළට ආවට පස්සේ **manager ගේ කාමරයට** යන්න අවසර තියෙනවද කියලා බලන එක |
| අපේ project එකේ | Login (email + password), `auth` middleware | `PropertyPolicy`: "මේ listing එකේ owner ද?" |
| Fail වුණොත් | **302 → /login** | **403 Forbidden** |

Kamal **authenticated** (login වෙලා). හැබැයි Nimali ගේ listing එක edit කරන්න **authorized නැහැ** → 403.

---

## 2. Authentication: Laravel Breeze 🚪 (විනාඩි 10)

Login/Register system එක අපි මුල ඉඳන් ලිව්වේ නැහැ. **Laravel Breeze** package එකෙන් ලැබුණා:
- Routes: `routes/auth.php`
- Controllers: `app/Http/Controllers/Auth/`
- Views: `resources/views/auth/` (`login.blade.php`, `register.blade.php`)

**ඇයි?** Login systems වල security mistakes කරන්න ලේසියි. Breeze එක **Laravel team එකම** හදපු, test කරපු එකක්. Assignment එකත් "use Laravel's built-in authentication" කියලා encourage කරනවා.

### Register: 📂 `app/Http/Controllers/Auth/RegisteredUserController.php`, `store()` method එක
```php
$request->validate([
    'name' => ['required', 'string', 'max:255'],
    'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],  // ① unique
    'password' => ['required', 'confirmed', Rules\Password::defaults()],                     // ② confirmed
]);

$user = User::create([
    'name' => $request->name,
    'email' => $request->email,
    'password' => Hash::make($request->password),     // ③ hash
]);

Auth::login($user);                                    // ④ auto login
return redirect(route('dashboard', absolute: false));  // ⑤ → /properties
```
① **`unique:users`**: එකම email එකෙන් දෙපාරක් register වෙන්න බැහැ (TC02)
② **`confirmed`**: `password` සහ `password_confirmation` fields දෙක සමාන වෙන්න ඕනේ (TC03)
③ **`Hash::make()`**: Password එක **hash** කරලා save කරනවා (පහළ බලන්න ⬇️)
④ Register වුණු ගමන් login කරනවා
⑤ `/dashboard` → අපේ `web.php` එකේ `/properties` එකට redirect (Lesson 02)

### 🔑 Password Hashing: වැදගත්ම security point එක
Database එකේ password එක **plain text** විදියට (`Password@123`) save කළොත්, database එක hack වුණොත් හැමෝගෙම passwords එළියට යනවා 😱

**Hashing** = එක පැත්තකට විතරක් යන (**one-way**) mathematical function එකක්:
```
"Password@123"  ──bcrypt──▶  "$2y$12$Xk3nP...9vQ" (characters 60ක්)
"$2y$12$Xk3n..." ──✖──▶  ආපහු password එකට හරවන්න බැහැ!
```
- Login වෙනකොට: user type කරපු password එක **ආයේ hash කරලා** DB එකේ තියෙන hash එකත් එක්ක **සසඳනවා**
- **bcrypt** algorithm එක use කරන්නේ. `$2y$` = bcrypt, `12` = cost (hash කරන්න හිතාමතාම slow කරනවා, ඒ නිසා brute-force attacks අමාරුයි)
- **Salt** එකකුත් auto එකතු වෙනවා → users දෙන්නෙක්ට එකම password එක තිබුණත් hash දෙක වෙනස් 🧂
- Double protection: `User.php` එකේ `'password' => 'hashed'` cast එකත් තියෙනවා

### Login: 📂 `app/Http/Requests/Auth/LoginRequest.php`, `authenticate()` method එක
```php
$this->ensureIsNotRateLimited();                       // ① වැරදි attempts 5කට වඩා නම් block
if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
    RateLimiter::hit($this->throttleKey());
    throw ValidationException::withMessages([
        'email' => trans('auth.failed'),               // ② "These credentials do not match our records."
    ]);
}
```
① **Rate limiting**: password guess කරන (brute-force) attacks නවත්වනවා. වැරදි attempts 5කට පස්සේ ටික වෙලාවක් lock වෙනවා
② **Generic error message**: "Email එක වැරදියි" හෝ "Password එක වැරදියි" කියලා වෙන වෙනම කියන්නේ නැහැ. එහෙම කිව්වොත් hacker ට **තියෙන emails මොනවද** කියලා හොයාගන්න පුළුවන් 🕵️

### Sessions සහ Cookies 🍪
HTTP එකට **මතකයක් නැහැ** (stateless). හැම request එකක්ම අලුත්. එහෙනම් "මම login වෙලා" කියලා server එක මතක තියාගන්නේ කොහොමද?
```
1. Login සාර්ථකයි → Server එක session එකක් හදනවා (sessions table එකේ, ID: abc123)
2. Server → Browser:  Cookie: laravel_session=abc123
3. ඊළඟ හැම request එකකම browser එක ඒ cookie එක යවනවා
4. Server: "abc123? ආ, ඒ Kamal" ✅
```
- අපේ project එකේ sessions save වෙන්නේ **database එකේ** (`.env` → `SESSION_DRIVER=database`, `sessions` table එක)
- Cookie එක **HttpOnly**: JavaScript එකට ඒක කියවන්න බැහැ (XSS එකකින් session එක හොරකම් කරන්න බැහැ)

### Logout: 📂 `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
```php
// Login (store):
$request->session()->regenerate();        // session ID එක අලුත් කරනවා → Session Fixation attack නවත්වනවා

// Logout (destroy):
Auth::guard('web')->logout();
$request->session()->invalidate();        // session එක සම්පූර්ණයෙන් විනාශ කරනවා
$request->session()->regenerateToken();   // අලුත් CSRF token එකක්
```
ඒ නිසා logout වුණාට පස්සේ **Back** button එක ඔබලා refresh කළත් login page එකට යනවා (TC15) ✅

---

## 3. Authorization: PropertyPolicy 👮 (විනාඩි 7)

### 📂 Open කරන්න: `app/Policies/PropertyPolicy.php`
```php
public function update(User $user, Property $property): bool
{
    return $user->id === $property->user_id;   // login user ගේ ID == listing එකේ owner ID ද?
}

public function delete(User $user, Property $property): bool
{
    return $user->id === $property->user_id;
}
```
**ගොඩක් සරලයි!** `true` නම් අවසර තියෙනවා, `false` නම් නැහැ.
- **Auto-discovery:** `Property` model එකට `PropertyPolicy` කියන නම තියෙන නිසා Laravel එක auto සම්බන්ධ කරනවා. Register කරන්න ඕනේ නැහැ.
- `===` = strict comparison (value සහ type දෙකම සමාන වෙන්න ඕනේ)

### Policy එක use කරන තැන් 2යි (**Defense in depth** 🛡️🛡️)
| තැන | Code | අරමුණ |
|---|---|---|
| **View** (`card.blade.php`) | `@can('update', $property)` | Owner නොවන කෙනාට buttons **පේන්නේ නැහැ** (UX) |
| **Controller** (`PropertyController`) | `Gate::authorize('update', $property)` | Request එක forge කළත් **403** (ඇත්ත security එක) |

**ඇයි දෙකම?** Buttons හැංගුවා කියලා hacker කෙනෙක්ට URL එක type කරන්න (TC12) හෝ DevTools එකෙන් form එකක් වෙනස් කරලා DELETE request එකක් යවන්න (TC14) බැරි වෙන්නේ නැහැ. **Server එක කවදාවත් browser එක විශ්වාස කරන්නේ නැහැ.** Golden rule එක: ***"Never trust the client."*** 🏆

`Gate::authorize()` fail වුණාම Laravel එක **403** response එකක් දෙනවා. අපි හදපු custom page එක: `resources/views/errors/403.blade.php`

---

## 4. Common Attacks සහ ඒවා නවත්වන හැටි ⚔️ (විනාඩි 10)

### 🎭 CSRF (Cross-Site Request Forgery)
**Attack එක:** ඔයා අපේ site එකේ login වෙලා ඉන්නකොට, `evil.com` කියන site එකකට ගියා කියමු. ඒ site එකේ **hidden form එකක්** තියෙනවා. ඒක ඔයා නොදැනීම අපේ site එකට `DELETE /properties/1` request එකක් යවනවා. ඔයාගේ browser එක **ඔයාගේ session cookie එකත් එක්කම** යවන නිසා server එක හිතන්නේ ඔයාමයි කියලා 😱

**Protection:** හැම form එකකම `@csrf` → `<input type="hidden" name="_token" value="random_secret">`
- මේ token එක **අපේ site එකේ pages වලට විතරයි** ලැබෙන්නේ. `evil.com` එකට ඒක දැනගන්න විදියක් නැහැ.
- Token එක නැති හෝ වැරදි POST/PUT/DELETE request → **419 Page Expired** (TC16 ✅)

### 💉 XSS (Cross-Site Scripting)
**Attack එක:** Hacker කෙනෙක් listing title එකට `<script>steal(document.cookie)</script>` දානවා. Escape නොකළොත්, **ඒ page එක බලන හැමෝගෙම browser එකේ** ඒ script එක run වෙනවා 😱

**Protection:** Blade `{{ }}` auto **escape** කරනවා (`htmlspecialchars`):
```
<script>  →  &lt;script&gt;     (browser එක ඒක text එකක් විදියට පෙන්නනවා, run කරන්නේ නැහැ)
```
- අපේ project එකේ **කොහෙවත් `{!! !!}` (escape නොකරන syntax එක) use කරලා නැහැ** (TC17 ✅)

### 🗃️ SQL Injection
**Attack එක:** Code එකේ user input එක කෙලින්ම SQL එකට දැම්මොත්:
```php
// ❌ භයානකයි (අපේ project එකේ නැහැ!)
DB::select("SELECT * FROM users WHERE email = '$email'");
// $email = "' OR '1'='1"  →  ඔක්කොම users ලා return වෙනවා 😱
```
**Protection:** Eloquent **prepared statements** use කරනවා. Query එකයි data එකයි **වෙන වෙනම** database එකට යවනවා. ඒ නිසා data එක කවදාවත් SQL code එකක් විදියට run වෙන්නේ නැහැ:
```
SELECT * FROM users WHERE email = ?     +    ["' OR '1'='1"]   → ඒක සාමාන්‍ය text එකක් විතරයි ✅
```
අපේ project එකේ raw SQL එකක්වත් නැහැ (Task 03 එකේදී grep කරලා verify කළා).

### 📦 Mass Assignment (Lesson 03 මතකද?)
**Attack එක:** Form එකට `<input name="user_id" value="2">` කියලා field එකක් රහසින් එකතු කරලා, වෙන කෙනෙක්ගේ නමින් listing එකක් දානවා.
**Protection:** `Property::$fillable` එකේ `user_id` නැහැ + `$request->user()->properties()->create()` (automated test එකකින් ඔප්පු කළා: `test_user_id_cannot_be_mass_assigned`)

---

## 5. Assignment එකේ Security Points 12 📋 (Cheat sheet)

| # | Point | අපේ project එකේ | File එක |
|---|---|---|---|
| 1 | Password Hashing | bcrypt, `Hash::make()` + `hashed` cast | `RegisteredUserController`, `User.php` |
| 2 | Input Validation | Server-side `validate()` rules | `PropertyController::rules()` |
| 3 | Authentication | Breeze + `auth` middleware + rate limiting | `routes/web.php`, `LoginRequest.php` |
| 4 | Authorization | `PropertyPolicy` + `Gate::authorize()` | `PropertyPolicy.php` |
| 5 | Session Management | DB sessions, regenerate on login, invalidate on logout | `AuthenticatedSessionController` |
| 6 | CSRF Protection | `@csrf` in every form → 419 | Views |
| 7 | SQL Injection Prevention | Eloquent prepared statements, no raw SQL | Models / Controller |
| 8 | Mass Assignment Protection | `$fillable` without `user_id` | `Property.php` |
| 9 | XSS Prevention | `{{ }}` escaping, no `{!! !!}` | Views |
| 10 | Sensitive Info Protection | `.env` Git/ZIP එකට නැහැ, `APP_DEBUG=false`, `$hidden` password | `.env`, `.gitignore`, `User.php` |
| 11 | Error Handling | Validation messages, custom 403 page, flash messages | `errors/403.blade.php` |
| 12 | Access Control | `@can` (UI) + server-side policy | `card.blade.php`, Controller |

> 💡 **#10 `APP_DEBUG=false` ඇයි?** `true` නම් error එකක් ආවොත් **code එක, file paths, සමහර විට DB details** පවා screen එකේ පේනවා. Development එකට හොඳයි, production එකට භයානකයි.

---

## 6. 🔍 Hands-on (විනාඩි 7)

### ① Hash එක ඇස් දෙකෙන් බලන්න
```powershell
C:\xampp\mysql\bin\mysql -u root real_estate -e "SELECT name, password FROM users;"
```
Kamal සහ Nimali දෙන්නාගෙම password එක `Password@123`. **Hashes දෙක සමානද?** (Salt එක නිසා නැහැ 🧂)

### ② Session cookie එක බලන්න
Login වෙලා **F12 → Application → Cookies → http://127.0.0.1:8000**. `laravel_session` cookie එක හොයන්න. **HttpOnly** column එකේ ✓ එකක් තියෙනවද? Logout වෙලා ආයේ login වුණාම cookie value එක වෙනස් වෙනවද බලන්න (session regenerate).

### ③ CSRF token එක
Add Listing page එකේ **View Page Source** → `_token` හොයන්න. Page එක refresh කළත් එකම token එකද? Logout/login කළාම?

### ④ Authorization test එක (TC12 ආයේ)
Kamal විදියට login වෙලා Nimali ගේ listing එකක edit URL එක (`/properties/4/edit`) type කරන්න → **403** page එක.

### ⑤ Rate limiting (optional)
Logout වෙලා `kamal@example.com` එකට **වැරදි password එක 6 පාරක්** දාන්න. මොන message එකද එන්නේ? (විනාඩියක් ඉඳලා ආයේ හරි password එකෙන් login වෙන්න පුළුවන්.)

### ✏️ අභ්‍යාස
1. `PropertyController` එකේ `edit()` method එකෙන් `Gate::authorize(...)` line එක අයින් කළොත් මොකද වෙන්නේ? Buttons පේන්නේ නැති නිසා ප්‍රශ්නයක් නැද්ද? (හිතලා answer කරන්න, code එක වෙනස් කරන්න එපා!)
2. Authentication fail වුණාම එන status code එකයි, authorization fail වුණාම එන status code එකයි මොනවද?
3. `{{ $property->title }}` එක `{!! $property->title !!}` කළොත් TC17 එකේ result එක මොකක් වෙයිද?

---

## ✅ Lesson 05 Summary
- **Authentication** = ඔයා කවුද (login) → fail = 302 /login. **Authorization** = අවසර තියෙනවද (policy) → fail = 403
- **Breeze** = Register/Login/Logout ලෑස්ති පැකේජය
- **Password hashing** = bcrypt, one-way, salt එක්ක
- **Sessions** = DB එකේ, HttpOnly cookie එකෙන් identify කරනවා. Login → regenerate, Logout → invalidate
- **PropertyPolicy** = `$user->id === $property->user_id`. **View (`@can`) + Controller (`Gate::authorize`)**: defense in depth
- **CSRF** → `@csrf` (419) · **XSS** → `{{ }}` · **SQL Injection** → Eloquent prepared statements · **Mass assignment** → `$fillable`
- 🏆 **"Never trust the client"**

## 🎯 Viva Practice Questions
1. **What is the difference between authentication and authorization?**
   → Authentication = user කවුද කියලා verify කරන එක (login). Authorization = authenticated user ට යම් action එකක් කරන්න අවසර තියෙනවද කියලා check කරන එක. අපේ project එකේ authentication = Breeze + `auth` middleware, authorization = `PropertyPolicy`.
2. **How are passwords stored?**
   → bcrypt algorithm එකෙන් hash කරලා. Hash එක one-way නිසා ආපහු password එකට හරවන්න බැහැ. Login එකේදී entered password එක hash කරලා compare කරනවා.
3. **How do you make sure only the owner can edit or delete a listing?**
   → `PropertyPolicy` එකේ `update`/`delete` methods `$user->id === $property->user_id` check කරනවා. Controller එකේ `Gate::authorize()` එකෙන් server-side enforce කරනවා (fail = 403), view එකේ `@can` එකෙන් buttons හංගනවා.
4. **What is CSRF and how did you prevent it?**
   → Logged-in user ගේ browser එක හරහා වෙන site එකකින් unwanted request එකක් යවන attack එකක්. Forms වල `@csrf` token එක තියෙනවා, Laravel එක token එක නැති requests 419 එකෙන් reject කරනවා.
5. **What is XSS and how did you prevent it?**
   → Malicious JavaScript එකක් page එකට inject කරලා අනිත් users ලාගේ browsers වල run කරන attack එකක්. Blade `{{ }}` output එක HTML-escape කරනවා. අපි `{!! !!}` use කරලා නැහැ.
6. **How did you prevent SQL injection?**
   → Database access ඔක්කොම Eloquent ORM හරහා. ඒක PDO prepared statements use කරන නිසා user input එක SQL code එකක් විදියට execute වෙන්නේ නැහැ. Raw SQL query එකක්වත් නැහැ.
7. **What happens to the session on logout?**
   → `logout()`, `session()->invalidate()` (session data විනාශ කරනවා), `regenerateToken()` (අලුත් CSRF token). ඒ නිසා පරණ session එකෙන් protected pages වලට යන්න බැහැ.
8. **Why is `APP_DEBUG=false` important?**
   → Debug mode එකේදී errors වල code, file paths වගේ sensitive details පේනවා. Production එකේ ඒවා attackers ලාට ප්‍රයෝජනවත් වෙන්න පුළුවන්.

---
➡️ **ඊළඟ (අන්තිම) lesson එක:** Lesson 06, Testing සහ Viva Preparation (automated tests, demo script එක, final Q&A)
