# Lesson 06: Testing සහ Viva Preparation 🎓 ⏱️ ~35 min

> **මේ lesson එක ඉවර වුණාම ඔයා දන්නවා:**
> - Manual testing vs automated testing
> - Automated test එකක් කියවන්නේ කොහොමද (`PropertyTest.php`)
> - **විනාඩි 5ක viva demo** එක කරන විදිය
> - Viva එකේ "මේක කොහෙද?" කියලා ඇහුවොත් ඉක්මනට file එක open කරන හැටි
> - Live change එකක් කරන්න කිව්වොත් කරන විදිය
> - අන්තිම revision Q&A

---

## 1. Testing වර්ග දෙක (විනාඩි 3)

| | **Manual Testing** | **Automated Testing** |
|---|---|---|
| කොහොමද | මනුස්සයෙක් browser එකේ click කරලා බලනවා | Code එකක් ඔක්කොම check කරනවා |
| අපේ project එකේ | Test cases 19 (TC01–TC17) + screenshots | Tests 35ක් (`php artisan test`) |
| වාසිය | ඇත්ත user experience එක (UI, confirm dialog) | **තත්පර 2න්** ඔක්කොම check කරනවා, ඕනෑම වෙලාවක ආයේ run කරන්න පුළුවන් |
| අවාසිය | Slow, හැම change එකකටම ආයේ කරන්න ඕනේ | UI එක "බලන්නේ" නැහැ |

**ඇයි automated tests?** Code එකේ එක තැනක් වෙනස් කළාම **වෙන තැනක් කැඩුණාද** (regression) කියලා ඉක්මනට දැනගන්න. Report එකේ Testing chapter එකට evidence එකක් විදියටත් වැදගත්.

---

## 2. Automated test එකක් කියවමු (විනාඩි 10)

### 📂 Open කරන්න: `tests/Feature/PropertyTest.php`

**Feature test** = Browser එකක් වගේ app එකට **requests යවලා** response එක check කරන test එකක් (සම්පූර්ණ flow එක: route → middleware → controller → DB). **Unit test** = එක function එකක් විතරක් test කරනවා.

### Setup කොටස (lines 19–33)
```php
use RefreshDatabase;     // හැම test එකකටම කලින් database එක හිස් කරනවා
```
- Tests run වෙන්නේ **in-memory SQLite** database එකක (`phpunit.xml` එකේ set කරලා තියෙන්නේ). ඒ නිසා **ඇත්ත MySQL data (Kamal, Nimali) වලට කිසි බලපෑමක් නැහැ** 👍
- `validData()` = හරි form data set එකක් හදන helper එකක්. `UploadedFile::fake()->image('house.png')` = **fake image** එකක්

### ✨ Test එකක structure එක: **Arrange → Act → Assert (AAA)**
`test_user_cannot_delete_another_users_listing()` (lines 131–141) බලමු:
```php
// ARRANGE (ලෑස්ති කරනවා): listing එකක් සහ වෙන user කෙනෙක්
$property = Property::factory()->create();        // fake owner කෙනෙක් එක්ක listing එකක්
$otherUser = User::factory()->create();           // වෙන user කෙනෙක්

// ACT (කරනවා): otherUser විදියට delete request එකක් යවනවා
$this->actingAs($otherUser)                       // "මේ user විදියට login වෙලා"
     ->delete("/properties/{$property->id}")

// ASSERT (check කරනවා): 403 ද? listing එක තාම තියෙනවද?
     ->assertForbidden();                         // status 403 ද?
$this->assertDatabaseHas('properties', ['id' => $property->id]);   // DB එකේ තාම තියෙනවද?
```
👉 මේ test එක **TC14 එකමයි** (DevTools එකෙන් ඔයා අතින් කළ එක), හැබැයි automated!

| Helper | තේරුම |
|---|---|
| `Factory::create()` | **Fake data** එක්ක DB row එකක් හදනවා (`database/factories/PropertyFactory.php`) |
| `actingAs($user)` | මේ user විදියට login වෙලා කියලා simulate කරනවා |
| `get()`, `post()`, `put()`, `delete()` | HTTP requests යවනවා |
| `assertRedirect('/login')` | Response එක මේ URL එකට redirect වෙනවද? |
| `assertForbidden()` | 403 ද? |
| `assertSee('text')` / `assertDontSee(...)` | Page එකේ මේ text එක තියෙනවද / නැද්ද? |
| `assertSessionHasErrors([...])` | Validation errors ආවද? |
| `assertDatabaseHas` / `Missing` / `Count` | DB එකේ data check කරනවා |
| `Storage::fake('public')` | Images ඇත්ත folder එකට save නොවී fake disk එකකට යනවා |

### Tests 10 → Requirements map එක 🎯
| Test | Requirement / Security point |
|---|---|
| `guest_cannot_access_protected_pages` | Authentication (2.2), Access control |
| `user_can_create_a_listing` | 2.4 + listing එක login user ට link වෙනවද |
| `create_listing_validation_fails_with_invalid_data` | Input validation |
| `all_listings_page_shows_listings_from_all_users` | 2.5 (owner name එකත් එක්ක) |
| `my_listings_page_shows_only_my_listings` | 2.6 |
| `owner_can_update_listing` | 2.7 |
| `user_cannot_edit_or_update_another_users_listing` | 2.7 + Authorization |
| `owner_can_delete_listing` | 2.8 |
| `user_cannot_delete_another_users_listing` | 2.8 + Authorization |
| `user_id_cannot_be_mass_assigned` | Mass assignment protection |

> 💡 **Tests වල CSRF token නැතුව POST/DELETE යවන්නේ කොහොමද?** Laravel එක **tests run වෙනකොට විතරක්** CSRF check එක auto disable කරනවා. ඇත්ත app එකේ CSRF වැඩ කරන බව **TC16** (419) එකෙන් manual test කළා.

---

## 3. 🔍 Hands-on: Tests run කරලා "කඩලා" බලමු 🔨 (විනාඩි 8)

### ① Tests run කරන්න
```powershell
php artisan test
```
`Tests: 35 passed` එක බලන්න ✅ PropertyTest විතරක් run කරන්න:
```powershell
php artisan test --filter=PropertyTest
```

### ② Bug එකක් හිතාමතාම දාලා test එක fail වෙනවද බලමු 🐛
1. `app/Policies/PropertyPolicy.php` open කරලා `delete()` method එකේ line එක මෙහෙම **තාවකාලිකව** වෙනස් කරන්න:
   ```php
   return true;   // BUG: හැමෝටම delete කරන්න පුළුවන්!
   ```
2. `php artisan test --filter=PropertyTest` run කරන්න → `user_cannot_delete_another_users_listing` **FAIL** ❌ (Expected 403, received 302)
3. 👉 **Test එක bug එක අල්ලගත්තා!** Automated tests වල වටිනාකම මේකයි.
4. ⚠️ **අනිවාර්යයෙන් ආයේ හරි code එකට හරවන්න:**
   ```php
   return $user->id === $property->user_id;
   ```
   ආයේ test run කරලා **35 passed** ද කියලා confirm කරන්න.

---

## 4. 🎤 Viva Demo Script: විනාඩි 5 (විනාඩි 5ක් කියවන්න, පුහුණු වෙන්න පැයක්)

**කලින්ම open කරලා තියාගන්න:** Browser (`http://127.0.0.1:8000`, logout වෙලා), VS Code (project එක), terminal එකක්.

| ⏱️ | කරන දේ | කියන දේ (English) |
|---|---|---|
| 0:00 | Introduction | "This is a Real Estate Listing website built with Laravel 12, Breeze authentication and MySQL. Users can publish property ads and manage their own listings." |
| 0:30 | `/my-listings` type කරන්න → login page | "Protected pages require login. The `auth` middleware redirects guests to the login page." |
| 0:50 | **Register** (අලුත් user) | "Registration validates input; the email must be unique and the password is hashed with bcrypt." |
| 1:30 | **+ Add Listing** → image එකක් එක්ක publish | "The listing is validated on the server and linked to the logged-in user automatically." |
| 2:15 | **All Listings** | "All users' listings with the publisher's name. Edit and Delete appear only on my own listings." |
| 2:40 | **My Listings** | "Only my listings, using the `hasMany` relationship." |
| 3:00 | **Edit** → price වෙනස් කරලා save | "The form is pre-filled; only the owner can update." |
| 3:30 | **Delete** → Cancel → Delete → OK | "A confirmation message is shown before deleting." |
| 3:50 | Nimali ගේ listing එකේ `/properties/4/edit` type කරන්න → **403** | "Ownership is checked on the server by `PropertyPolicy`. Even if someone types the URL, they get 403." |
| 4:20 | Terminal: `php artisan test` | "I also wrote automated feature tests. All 35 tests pass." |
| 4:45 | **Logout** | "Logout invalidates the session." |

💡 **Tip:** Demo එකට කලින් **browser autofill/saved emails** අයින් කරන්න (personal emails screen එකේ පේන එක වළක්වන්න), නැත්නම් Incognito window එකක් use කරන්න.

---

## 5. "මේක කොහෙද?" Quick Navigation Map 🗺️

Viva එකේ "Show me where you…" කියලා ඇහුවොත් (VS Code එකේ **`Ctrl + P`** ඔබලා file name එක type කරන්න):

| ඇහුවොත් | Open කරන්න | බලන්න ඕනේ තැන |
|---|---|---|
| Routes | `routes/web.php` | `Route::middleware('auth')` group එක |
| Create / store logic | `PropertyController.php` | `store()` |
| Validation rules | `PropertyController.php` | `rules()` |
| Owner check | `PropertyPolicy.php` + `PropertyController.php` | `Gate::authorize` |
| Table structure | `database/migrations/2026_12_04_..._properties_table.php` | `up()` |
| Relationship | `Property.php` → `user()`, `User.php` → `properties()` | |
| Mass assignment | `Property.php` | `$fillable` |
| Password hashing | `Auth/RegisteredUserController.php` + `User.php` | `Hash::make`, `'hashed'` cast |
| Logout / session | `Auth/AuthenticatedSessionController.php` | `destroy()` |
| CSRF / delete confirm / `@can` | `resources/views/properties/partials/card.blade.php` | |
| Form + errors | `resources/views/properties/partials/form.blade.php` | `old()`, `x-input-error` |
| 403 page | `resources/views/errors/403.blade.php` | |
| Tests | `tests/Feature/PropertyTest.php` | |
| DB settings | `.env` | `DB_*` lines (password පෙන්නන එකේ අවුලක් නැහැ, හිස් නිසා) |

---

## 6. "Live change එකක් කරන්න" කිව්වොත් 🛠️

Examiners සමහර විට පොඩි වෙනසක් කරන්න කියනවා. සාමාන්‍ය උදාහරණ:

### (a) "Page එකකට listings 6ක් පෙන්නන්න"
`PropertyController.php` → `index()` සහ `mine()` වල `paginate(9)` → `paginate(6)`

### (b) "Image size limit එක 5MB කරන්න"
`PropertyController.php` → `rules()` → `'max:2048'` → `'max:5120'` (KB වලින්)

### (c) "අලුත් field එකක් එකතු කරන්න (උදා: bedrooms)" ← **steps 5ක pattern එක, මතක තියාගන්න!**
1. **Migration:** `php artisan make:migration add_bedrooms_to_properties_table` → `$table->integer('bedrooms')->nullable();` → `php artisan migrate`
2. **Model:** `Property.php` → `$fillable` එකට `'bedrooms'`
3. **Validation:** `rules()` → `'bedrooms' => ['nullable', 'integer', 'min:0']`
4. **Form:** `partials/form.blade.php` → input field එකක් (`name="bedrooms"`, `old('bedrooms', $property?->bedrooms)`)
5. **Display:** `partials/card.blade.php` → `{{ $property->bedrooms }}`

**Migration → Model → Validation → Form → View.** මේ order එක කිව්වත් ලකුණු ලැබෙනවා 🎯

---

## 7. ✅ Viva දවසට කලින් Checklist
- [ ] XAMPP → **MySQL Start** (කොළ පාට)
- [ ] `php artisan serve` run වෙනවා, `http://127.0.0.1:8000` open වෙනවා
- [ ] Demo data තියෙනවා (Kamal / Nimali, `Password@123`)
- [ ] Code එකේ **`dd(...)` lines නැහැ**, `paginate(9)` හරියට තියෙනවා (Lesson 02 exercises)
- [ ] `PropertyPolicy.php` හරි code එකට තියෙනවා (Section 3 ②)
- [ ] `php artisan test` → **35 passed**
- [ ] Demo script එක දෙපාරක් වත් පුහුණු වුණා

---

## 🏁 Final Revision: Top 15 Viva Questions (එක පේළියේ answers)

| # | Question | Short answer |
|---|---|---|
| 1 | What is MVC? | Model = data/DB, View = UI (Blade), Controller = logic connecting them |
| 2 | Request flow? | Route → Middleware → Controller → Model (DB) → View → HTML response |
| 3 | What is a migration? | Database schema as PHP code; version-controlled; `php artisan migrate` |
| 4 | Relationship? | `User hasMany Property`, `Property belongsTo User`, FK `user_id`, cascade delete |
| 5 | Eloquent? | Laravel ORM; tables as models; prepared statements (SQL injection safe) |
| 6 | `$fillable`? | Mass assignment whitelist; `user_id` excluded so owner can't be forged |
| 7 | Route::resource? | Creates standard CRUD routes in one line (we excluded `show`) |
| 8 | Route model binding? | `Property $property` auto-loads the record from the URL ID (404 if missing) |
| 9 | Validation? | Server-side `$request->validate()`; auto redirect with `$errors` + `old()` |
| 10 | AuthN vs AuthZ? | Who are you (login, 302) vs are you allowed (policy, 403) |
| 11 | Password storage? | bcrypt hash (one-way, salted) via `Hash::make` |
| 12 | Owner-only edit/delete? | `PropertyPolicy` + `Gate::authorize()` in controller + `@can` in view |
| 13 | CSRF? | `@csrf` token in forms; missing token → 419 |
| 14 | XSS? | Blade `{{ }}` escapes HTML; never used `{!! !!}` |
| 15 | How did you test? | 19 manual test cases with screenshots + 35 automated PHPUnit feature tests (in-memory SQLite) |

---

## 🎉 Lessons ඔක්කොම ඉවරයි!
| Lesson | ඉගෙන ගත්ත දේ |
|---|---|
| 01 | Web apps, HTTP, MVC, folder structure |
| 02 | Routes, Controllers, request flow |
| 03 | Database, migrations, models, relationships |
| 04 | Blade views, forms, validation, CRUD flow |
| 05 | Authentication, authorization, security |
| 06 | Testing, demo, viva preparation |

**ඔයාට දැන් මේ project එක මුල ඉඳන් අගට explain කරන්න පුළුවන්** 💪 Viva එකට සුබ පැතුම්! 🍀
