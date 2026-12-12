# Q&A Part 2: Implementation 🟡 (Medium) · Questions 26–50

> **කොහොමද use කරන්නේ:** Part 1 වගේමයි. **කලින්ම කටින් answer කරන්න try කරලා** ඊට පස්සේ බලන්න.
> **Answer** = viva එකේ කියන්න පුළුවන් English · **🇱🇰 සිංහලෙන්** = තේරුම + අමතර පැහැදිලි කිරීම · **📂** = file එක
> Related lessons: **Lesson 02, 03, 04**
> 💡 මේ part එකේ ප්‍රශ්න වලට answer කරනකොට **file එක open කරලා code එක පෙන්නන්න** පුහුණු වෙන්න. Viva එකේ "show me" කියලා අහන්න ඉඩ වැඩියි.

---

## 🚦 Section E: Routes සහ Controllers (Q26–32)

### Q26. What is a route? Where did you define your routes?
**Answer:** A route connects a URL and an HTTP method to a piece of code, usually a controller method. I defined my routes in `routes/web.php`. The login and register routes are in `routes/auth.php`, which Breeze created.

📂 `routes/web.php`

**🇱🇰 සිංහලෙන්:** Route එකක් කියන්නේ **"මේ URL එකට, මේ method එකෙන් request එකක් ආවොත්, මේ code එක run කරන්න"** කියන rule එකක්. උදා: `GET /my-listings` → `PropertyController` එකේ `mine()` method එක. ඒ rules ඔක්කොම `routes/web.php` file එකේ තියෙනවා. Login/register වලට අදාළ routes Breeze එකෙන් `routes/auth.php` කියන file එකේ වෙනම හදලා තියෙනවා. `web.php` එකේ අගට `require __DIR__.'/auth.php';` කියලා ඒක එකතු කරනවා.

### Q27. What does `Route::resource('properties', PropertyController::class)` do?
**Answer:** It creates all the standard CRUD routes for properties in one line: index, create, store, show, edit, update and destroy. I used `->except(['show'])` because my project does not need a separate details page.

**🇱🇰 සිංහලෙන්:** මේ **එක line එකෙන්** listings වලට ඕනේ routes ඔක්කොම හැදෙනවා. Routes 7ක් හැදෙනවා, ඒත් `show` (එක listing එකක විස්තර page එක) අපිට ඕනේ නැති නිසා `except` කරලා ඉතුරු 6 ගත්තා:
| Method | URL | Controller method |
|---|---|---|
| GET | `/properties` | `index` (all listings) |
| GET | `/properties/create` | `create` (form එක) |
| POST | `/properties` | `store` (save) |
| GET | `/properties/{id}/edit` | `edit` (edit form) |
| PUT | `/properties/{id}` | `update` (save changes) |
| DELETE | `/properties/{id}` | `destroy` (delete) |

Terminal එකේ `php artisan route:list` run කළාම මේ ඔක්කොම පේනවා.

### Q28. What is middleware? Which middleware did you use?
**Answer:** Middleware is code that runs before the request reaches the controller. I used the `auth` middleware on all listing routes, so only logged-in users can access them. Guests are redirected to the login page.

📂 `routes/web.php` → `Route::middleware('auth')->group(...)`

**🇱🇰 සිංහලෙන්:** Middleware එක **controller එකට යන්න කලින් request එක check කරන security guard කෙනෙක්** 💂 වගේ. අපි `auth` middleware එක listings routes ඔක්කොටම **group** එකක් විදියට දැම්මා. ඒ නිසා login නැතුව `/properties`, `/my-listings`, `/properties/create` වගේ page එකකට ගියොත් guard එක **302 redirect** එකෙන් login page එකට යවනවා. Routes එකින් එක check කරන්න ඕනේ නැහැ, group එකට එක පාරක් දැම්මම ඇති. ඊට අමතරව Laravel එකේ `web` middleware group එක හැම page එකකටම auto දානවා. Sessions සහ **CSRF check** එක කරන්නේ ඒකෙන්.

### Q29. What is a controller? What does your `PropertyController` do?
**Answer:** A controller handles requests and contains the application logic. My `PropertyController` has methods for all listing features: `index` (all listings), `mine` (my listings), `create` and `store` (add a listing), `edit` and `update` (edit a listing), and `destroy` (delete a listing). It also has a private `rules()` method for validation.

📂 `app/Http/Controllers/PropertyController.php`

**🇱🇰 සිංහලෙන්:** Controller එක තමයි **"waiter"** 🤵. Request එක අරගෙන, අවශ්‍ය data Model එකෙන් ගෙනත්, View එකක් (page එකක්) හෝ redirect එකක් ආපහු දෙනවා. අපේ `PropertyController` එකේ methods 7ක් තියෙනවා, හැම එකක්ම route එකකට ගැලපෙනවා. `rules()` එක `private` helper එකක්. Create එකටයි update එකටයි **එකම validation rules** නිසා දෙපාරක් ලියන්නේ නැතුව එක තැනක තියලා තියෙනවා (**DRY: Don't Repeat Yourself**).

### Q30. What is the difference between `index()` and `mine()`?
**Answer:** `index()` gets listings from all users with `Property::with('user')->latest()->paginate(9)`. `mine()` gets only the logged-in user's listings with `$request->user()->properties()->latest()->paginate(9)`.

**🇱🇰 සිංහලෙන්:** දෙකම listings පෙන්නනවා, හැබැයි **data ගන්න තැන වෙනස්**:
- `index()` → **`Property::`** කියලා මුළු properties table එකෙන්ම ගන්නවා = **හැමෝගෙම** listings
- `mine()` → **`$request->user()->properties()`** කියලා login වෙලා ඉන්න user ගේ relationship එකෙන් ගන්නවා = **මගේ** listings විතරයි (SQL එකේ `WHERE user_id = මගේ ID`)

දෙකේම `latest()` = අලුත්ම ඒවා මුලට, `paginate(9)` = page එකකට 9 බැගින් (page numbers auto හැදෙනවා).

### Q31. What is route model binding?
**Answer:** When a controller method has a type-hinted parameter like `Property $property`, Laravel automatically finds the record that matches the ID in the URL. For example, `/properties/4/edit` loads the property with ID 4. If it does not exist, Laravel returns 404.

**🇱🇰 සිංහලෙන්:** `edit(Property $property)` වගේ method එකක `Property $property` කියලා ලිව්වාම Laravel එක **automatically** URL එකේ තියෙන ID එක (උදා: `4`) අරගෙන database එකෙන් ඒ listing එක හොයලා `$property` variable එකට දානවා. අපිට `Property::find($id)` වගේ query එකක් ලියන්න ඕනේ නැහැ ✨ ID එක database එකේ නැත්නම් (`/properties/99999/edit`) Laravel එකම **404 Not Found** දෙනවා. `edit()`, `update()`, `destroy()` methods තුනේම මේක use කරනවා.

### Q32. Why do you redirect after saving a form?
**Answer:** This is the Post/Redirect/Get (PRG) pattern. After a POST request, I redirect to another page. If the user refreshes the page, the form is not submitted again, so no duplicate listings are created. The redirect also carries a success message with `->with('success', ...)`.

**🇱🇰 සිංහලෙන්:** Form එක save කළාට පස්සේ **කෙලින්ම page එකක් පෙන්නන්නේ නැතුව My Listings එකට redirect** කරනවා. ඇයි? Redirect නොකළොත්, user page එක **refresh** කළාම browser එක form එක **ආයේ submit** කරනවා. එතකොට එකම listing එක දෙපාරක් හැදෙනවා 😅 Redirect කළාම refresh එකෙන් වෙන්නේ My Listings page එක (GET) ආයේ load වෙන එක විතරයි. `->with('success', 'Property listing created successfully.')` එකෙන් **flash message** එකක් යවනවා. ඒක **එක පාරයි** පේන්නේ, refresh කළාම නැති වෙනවා. ඒක තමයි green පාට message box එක.

---

## 🗄️ Section F: Database සහ Models (Q33–40)

### Q33. Explain your database tables.
**Answer:** I have two main tables. The `users` table stores id, name, email (unique), password (hashed) and timestamps. The `properties` table stores id, user_id (foreign key), title, property_image, description, location, price, contact_number, listing_date and timestamps.

**🇱🇰 සිංහලෙන්:** ප්‍රධාන tables දෙකයි:
- **`users`**: user accounts. `email` එක **unique** (එකම email එකෙන් accounts දෙකක් හදන්න බැහැ). `password` එක **hash** කරලා save වෙන්නේ.
- **`properties`**: listings. **`user_id`** column එකෙන් listing එක දැම්මේ කවුද කියලා කියනවා.

Laravel එකෙන් තවත් support tables කීපයක් auto හදනවා (`sessions`, `cache`, `jobs`, `migrations`...), හැබැයි project එකේ ප්‍රධාන data තියෙන්නේ මේ දෙකේ. Report එකේ ER diagram එකේ (section 3.3) මේක තියෙනවා.

### Q34. What are a primary key and a foreign key? Show them in your project.
**Answer:** A **primary key** uniquely identifies each row. In both tables it is `id`. A **foreign key** links a row to a row in another table. In my project, `properties.user_id` is a foreign key that references `users.id`.

**🇱🇰 සිංහලෙන්:**
- **Primary Key (PK)** = හැම row එකකටම තියෙන **unique ID අංකය**. NIC අංකය වගේ, දෙන්නෙක්ට එකම එක තියෙන්න බැහැ. අපේ tables දෙකේම `id` column එක.
- **Foreign Key (FK)** = **වෙන table එකක row එකකට point කරන** column එක. `properties` table එකේ `user_id = 1` නම් ඒ listing එක `users` table එකේ `id = 1` (Kamal) ට අයිතියි.

Migration එකේ `foreignId('user_id')->constrained()` කියන line එකෙන් තමයි මේ FK එක හැදෙන්නේ. ඒ නිසා නැති user කෙනෙක්ගේ ID එකක් `user_id` එකට දාන්න database එක ඉඩ දෙන්නේ නැහැ.

### Q35. What is the relationship between users and properties? How did you implement it?
**Answer:** It is a **one-to-many** relationship: one user can have many properties, and each property belongs to one user. In the `User` model I wrote `hasMany(Property::class)`, and in the `Property` model I wrote `belongsTo(User::class)`.

📂 `app/Models/User.php` → `properties()` · `app/Models/Property.php` → `user()`

**🇱🇰 සිංහලෙන්:** **එක user කෙනෙක්ට listings ගොඩක්** (Kamal ට 3ක්), හැබැයි **එක listing එකකට owner එක්කෙනයි**. ඒ නිසා **one-to-many (1:N)**. Code එකේ දෙපැත්තෙන්ම define කරනවා:
- `User` → `hasMany` → `$user->properties` = ඒ user ගේ listings ඔක්කොම
- `Property` → `belongsTo` → `$property->user` = listing එකේ owner

All Listings page එකේ **"Published by Kamal Perera"** කියලා පේන්නේ `$property->user->name` එකෙන්. My Listings එක ගන්නෙත් `$user->properties()` එකෙන්.

### Q36. What is a migration? What does `cascadeOnDelete()` mean?
**Answer:** A migration is a PHP file that creates or changes database tables. I run it with `php artisan migrate`. `cascadeOnDelete()` means that if a user is deleted, all of their properties are deleted automatically.

📂 `database/migrations/2026_12_04_000000_create_properties_table.php`

**🇱🇰 සිංහලෙන්:** Migration එකක් කියන්නේ **table එකේ structure එක PHP code එකකින් ලියන එක**. phpMyAdmin එකේ click කරලා හදනවා වෙනුවට. වාසි:
1. ඕනෑම computer එකක `php artisan migrate` එකෙන් **එකම tables** හැදෙනවා (ඔයාගේ brother ගේ laptop එකේ වගේ)
2. Database එකේ වෙනස්කම් Git එකේ track වෙනවා (version control)

`up()` method එක table එක හදනවා, `down()` එක ඒක අයින් කරනවා (rollback). **`cascadeOnDelete()`**: user කෙනෙක් account එක delete කළොත්, **owner නැති listings** database එකේ ඉතුරු නොවී, ඒවත් automatically delete වෙනවා.

### Q37. Why did you use `decimal` for price and `string` for the contact number?
**Answer:** I used `decimal(15, 2)` for the price because money needs exact values; float numbers can have rounding errors. I used `string` for the contact number because phone numbers can start with 0 or +, which would be lost if stored as a number.

**🇱🇰 සිංහලෙන්:** හොඳ design decision ප්‍රශ්නයක් 🎯
- **Price → `decimal(15,2)`**: Float numbers computer එකේ හරියටම save වෙන්නේ නැහැ (0.1 + 0.2 = 0.30000000000000004 😅). මුදල් වලට ශත එකක වැරැද්දක්වත් හොඳ නැහැ. ඒ නිසා **ඉලක්කම් 15, දශම ස්ථාන 2** තියෙන decimal type එක use කළා.
- **Contact number → `string`**: `0771234567` integer එකක් විදියට save කළොත් **මුල `0` නැති වෙනවා** (`771234567`). `+94` දාන්නත් බැහැ. ඒ වගේම phone number එකකින් ගණන් හදන්නේ නැහැ, ඒ නිසා ඒක number එකක් නෙවෙයි, **text** එකක්.

### Q38. What is Eloquent ORM? Give examples from your project.
**Answer:** Eloquent is Laravel's ORM (Object-Relational Mapper). Each table has a model, and each row is used as a PHP object, so I don't need to write SQL. Examples: `Property::with('user')->latest()->paginate(9)`, `$request->user()->properties()->create($data)`, `$property->update($data)` and `$property->delete()`.

**🇱🇰 සිංහලෙන්:** ORM එකක් කියන්නේ **database tables ↔ PHP objects අතර පරිවර්තකයෙක්** වගේ. SQL query ලියනවා වෙනුවට PHP code ලියනවා, Laravel එක පිටිපස්සේ SQL එකට හරවනවා:
| Eloquent | පිටිපස්සේ SQL |
|---|---|
| `Property::find(4)` | `SELECT * FROM properties WHERE id = 4` |
| `$property->update($data)` | `UPDATE properties SET ... WHERE id = ?` |
| `$property->delete()` | `DELETE FROM properties WHERE id = ?` |

වාසි: code එක කියවන්න ලේසියි, relationships ලේසියි, ඒ වගේම **prepared statements** නිසා **SQL injection** වලින් ආරක්ෂිතයි (Part 3).

### Q39. What is `$fillable` in the Property model? Why is `user_id` not in it?
**Answer:** `$fillable` is a list of fields that can be mass-assigned with `create()` or `update()`. I did not include `user_id` so that a user cannot change the owner by adding a `user_id` field to the form. The `user_id` is set automatically by creating the listing through `$request->user()->properties()->create($data)`.

📂 `app/Models/Property.php` → `$fillable`

**🇱🇰 සිංහලෙන්:** `create($data)` කළාම `$data` එකේ තියෙන fields ඔක්කොම එකපාර save වෙනවා. ඒකට කියන්නේ **mass assignment** කියලා. `$fillable` = **"මේ fields විතරක් save කරන්න අවසරයි"** කියන whitelist එක. Hacker කෙනෙක් DevTools එකෙන් form එකට `user_id = 2` කියලා hidden field එකක් දැම්මොත්? `user_id` එක `$fillable` එකේ **නැති නිසා ඒක ignore වෙනවා** 🔒 එහෙනම් `user_id` set වෙන්නේ කොහොමද? Listing එක හදන්නේ **login user ගේ relationship එක හරහා** (`$request->user()->properties()->create()`), ඒ නිසා Laravel එකම නිවැරදි ID එක දානවා. මේක automated test එකකින් ඔප්පු කළා (`test_user_id_cannot_be_mass_assigned`).

### Q40. What is a seeder? What does your `DemoSeeder` do?
**Answer:** A seeder inserts sample data into the database. My `DemoSeeder` creates two demo users, Kamal Perera and Nimali Silva, and three property listings for each, with generated placeholder images. It uses `firstOrCreate`, so running it again does not create duplicates.

📂 `database/seeders/DemoSeeder.php` · Run: `php artisan db:seed --class=DemoSeeder`

**🇱🇰 සිංහලෙන්:** Seeder එකක් කියන්නේ **database එකට sample/demo data දාන script එකක්**. Testing වලටයි demo වලටයි හිස් database එකක් හොඳ නැති නිසා. අපේ `DemoSeeder` එකෙන් **Kamal සහ Nimali** users ලා (password: `Password@123`) සහ **listings 6ක්** හදනවා. Images download කරන්නේ නැතුව PHP **GD** library එකෙන් පාට පසුබිමක title එක ලියපු placeholder images හදනවා. `firstOrCreate` = "මේ email එකෙන් user කෙනෙක් **නැත්නම් විතරක්** හදන්න". ඒ නිසා seeder එක කීප පාරක් run කළත් duplicates හැදෙන්නේ නැහැ.

---

## 🎨 Section G: Views, Forms සහ CRUD (Q41–50)

### Q41. What is Blade? Give some Blade syntax you used.
**Answer:** Blade is Laravel's templating engine for building HTML pages with dynamic data. I used `{{ }}` to print data, `@if` and `@foreach` for conditions and loops, `@include` for partials, `@can` to show buttons only to the owner, `@csrf` for the security token, and `@method` for PUT/DELETE forms.

📂 `resources/views/properties/`

**🇱🇰 සිංහලෙන්:** Blade කියන්නේ **HTML එකක් ඇතුළේ data පෙන්නන්න පුළුවන් template system එකක්**. Files `.blade.php` වලින් ඉවර වෙනවා. Server එක ඒවා සාමාන්‍ය HTML එකකට convert කරලා browser එකට යවනවා:
| Syntax | කරන දේ |
|---|---|
| `{{ $property->title }}` | Data පෙන්නනවා (ආරක්ෂිතව, escape කරලා) |
| `@if ... @endif` | Condition (listings නැත්නම් "No listings yet.") |
| `@foreach ... @endforeach` | Loop (හැම listing එකකටම card එකක්) |
| `@include('...')` | වෙන view file එකක් ඇතුළට දානවා |
| `@can ... @endcan` | අවසර තියෙනවා නම් විතරක් පෙන්නනවා |

### Q42. What are partials? Why did you use them?
**Answer:** Partials are small reusable view files. I created `card.blade.php` (used in All Listings and My Listings), `form.blade.php` (used in Create and Edit) and `flash.blade.php` (the success message). This avoids repeating the same code and makes changes easier.

📂 `resources/views/properties/partials/`

**🇱🇰 සිංහලෙන්:** Partial එකක් කියන්නේ **නැවත නැවත use කරන පොඩි view කෑල්ලක්**. උදා: listing **card** එකේ design එක All Listings එකටයි My Listings එකටයි දෙකටම ඕනේ. ඒක pages දෙකේම copy කරනවා වෙනුවට `card.blade.php` කියලා එක file එකක ලියලා `@include` කරනවා. Card design එක වෙනස් කරන්න ඕනේ වුණොත් **එක තැනක් විතරක්** වෙනස් කළාම ඇති, pages දෙකම update වෙනවා. Create සහ Edit forms දෙකේම fields එකම නිසා `form.blade.php` එකත් එහෙමයි. මේක **DRY** principle එක.

### Q43. How does data get from the controller to the view?
**Answer:** The controller passes data with `view('properties.index', compact('properties'))`. `compact('properties')` creates `['properties' => $properties]`, so the view can use the `$properties` variable, for example in `@foreach ($properties as $property)`.

**🇱🇰 සිංහලෙන්:** Controller එකේ `return view('properties.index', compact('properties'));` කියන line එකෙන් **දෙකක්** කරනවා:
1. **මොන view එකද**: `properties.index` = `resources/views/properties/index.blade.php` (තිත = folder)
2. **මොන data ද**: `compact('properties')` = `$properties` variable එක **ඒ නමින්ම** view එකට යවනවා

ඊට පස්සේ view එක ඇතුළේ `$properties` use කරලා `@foreach` එකෙන් cards හදනවා. Edit page එකට යවන්නේ එක listing එකක් නිසා `compact('property')`.

### Q44. How does your create form work?
**Answer:** The form uses `method="POST"`, its action is `route('properties.store')`, and it has `enctype="multipart/form-data"` for the image upload. It includes `@csrf` and the shared form fields. When submitted, the `store()` method validates the data, saves the image, creates the listing for the logged-in user and redirects to My Listings with a success message.

📂 `resources/views/properties/create.blade.php` → `PropertyController@store`

**🇱🇰 සිංහලෙන්:** Form එකේ වැදගත් කොටස් 3යි:
1. **`method="POST"` + `action="{{ route('properties.store') }}"`**: submit කළාම `store()` method එකට යනවා
2. **`enctype="multipart/form-data"`**: **file (image) upload කරන්න අනිවාර්යයි.** මේක නැත්නම් image එක server එකට යන්නේ නැහැ
3. **`@csrf`**: security token එක

Submit කළාම `store()` එකේ steps 4: **① validate → ② image එක save → ③ login user ගේ listing එකක් විදියට DB එකට save → ④ My Listings එකට redirect + "created successfully" message**.

### Q45. How does validation work in your project? Give some rules.
**Answer:** In the controller I call `$request->validate()` with rules. If validation fails, Laravel automatically redirects back to the form with error messages and the old input. Some rules: `title` is required and max 255 characters; `price` must be numeric and at least 0; `property_image` must be an image (jpg, jpeg, png or webp) and at most 2 MB; `contact_number` must match a regex of 9–15 digits.

📂 `PropertyController.php` → `rules()`

**🇱🇰 සිංහලෙන්:** Validation = **form එකෙන් ආපු data හරිද කියලා check කරන එක**, database එකට save කරන්න කලින්. `$request->validate()` fail වුණොත් **controller එකේ ඉතුරු code එක run වෙන්නේම නැහැ**. Laravel එක automatically:
- form එකට ආපහු යවනවා
- හැම field එකකටම **error message** එක දෙනවා (රතු පාටින් පේන්නේ ඒක)
- user type කරපු values **මතක තියාගන්නවා** (ආයේ type කරන්න ඕනේ නැහැ)

Rules කීපයක්: `required` (හිස් වෙන්න බැහැ), `numeric` (ඉලක්කම් විතරයි), `image` + `mimes:jpg,jpeg,png,webp` (මේ image types විතරයි), `max:2048` (2MB ට අඩු), `regex:/^\+?[0-9]{9,15}$/` (phone: `+` එකක් තියෙන්න පුළුවන්, ඉලක්කම් 9–15). TC08a/b/c test cases වලින් මේවා test කළා.

### Q46. What do `old()` and `$errors` do in the form?
**Answer:** `old('title')` puts back the value the user typed after a validation error, so they don't need to type it again. `$errors->get('title')` gets the error messages for that field, which are shown with the `<x-input-error>` component.

📂 `resources/views/properties/partials/form.blade.php`

**🇱🇰 සිංහලෙන්:** Validation fail වෙලා form එකට ආපහු ආවම:
- **`old('title', $property?->title)`**: user කලින් type කරපු value එක field එකට **ආයේ දානවා**. Value එකක් නැත්නම් (edit page එකේ) database එකේ දැනට තියෙන value එක දානවා. ඒ නිසා **edit form එක pre-filled** වෙලා පේනවා. Create page එකේ `$property` = `null` නිසා `?->` එකෙන් error එකක් එන්නේ නැහැ.
- **`$errors`**: Laravel validation errors තියාගන්න variable එක. `<x-input-error :messages="$errors->get('title')">` එකෙන් ඒ field එකට යටින් රතු පාටින් error එක පෙන්නනවා.

### Q47. How does the image upload work? Where are images stored?
**Answer:** The uploaded file is saved with `$request->file('property_image')->store('properties', 'public')`, which stores it in `storage/app/public/properties` and returns its path. Only the path is saved in the database. `php artisan storage:link` creates a link from `public/storage`, so the browser can show the image with `asset('storage/'.$property->property_image)`.

**🇱🇰 සිංහලෙන්:** Image upload එකේ ගමන:
1. User image එක select කරලා form එක submit කරනවා (`enctype` නිසා file එක යනවා)
2. Validation: image එකක්ද, type එක හරිද, 2MB ට අඩුද
3. `->store('properties', 'public')`: file එක **random නමක් දීලා** `storage/app/public/properties/` folder එකට save කරලා **path එක** (`properties/abc123.jpg`) return කරනවා
4. Database එකේ save වෙන්නේ **path එක විතරයි**, image එක නෙවෙයි. ඒ නිසා database එක සැහැල්ලුයි
5. `storage` folder එක browser එකට කෙලින්ම පේන්නේ නැහැ. ඒ නිසා `php artisan storage:link` එකෙන් `public/storage` කියලා **shortcut (link)** එකක් හදනවා
6. View එකේ `asset('storage/...')` එකෙන් image URL එක හදලා පෙන්නනවා

Edit එකේදී අලුත් image එකක් දැම්මොත් **පරණ file එක delete** කරලා අලුත් එක save කරනවා. Image එක දැම්මේ නැත්නම් පරණ එකම තියෙනවා.

### Q48. How does the edit feature work?
**Answer:** The Edit button opens `/properties/{id}/edit`. The `edit()` method checks that the user is the owner and shows the form filled with the current values. When saved, the form sends a PUT request to `update()`. That method checks ownership again, validates the data, replaces the image only if a new one was uploaded, updates the record and redirects with a success message.

**🇱🇰 සිංහලෙන්:** Edit එකට **requests දෙකක්** තියෙනවා:
1. **Edit button එක click කරනවා** (GET) → `edit()` → 🔒 owner check → දැනට තියෙන values එක්ක **pre-filled form** එක
2. **Save Changes click කරනවා** (PUT) → `update()` → 🔒 **ආයේ owner check** → validate → image එක (අලුත් එකක් නම් විතරක්) replace → `$property->update($data)` → My Listings + "updated successfully" message

Owner check එක **දෙපාරක්ම** කරන්නේ ඇයි? Hacker කෙනෙක්ට form එක පෙන්නන step එක skip කරලා කෙලින්ම PUT request එකක් යවන්න පුළුවන් නිසා. ඒ නිසා save කරන තැනත් check කරන්න ඕනේ.

### Q49. How does the delete feature work, including the confirmation?
**Answer:** The Delete button is inside a form with `@csrf` and `@method('DELETE')`. The form has `onsubmit="return confirm('Are you sure you want to delete this listing?')"`, so the browser shows a confirmation dialog. If the user clicks OK, the `destroy()` method checks ownership, deletes the image file and the database record, and redirects with a success message.

📂 `resources/views/properties/partials/card.blade.php` → `PropertyController@destroy`

**🇱🇰 සිංහලෙන්:** Delete එකේ ගමන:
1. **Delete** ඔබනවා → JavaScript **`confirm()`** dialog එක එනවා: "Are you sure…?"
2. **Cancel** → `confirm()` එක `false` return කරනවා → form එක **submit වෙන්නේ නැහැ** ✅
3. **OK** → form එක submit වෙනවා (DELETE request) → `destroy()` → 🔒 owner check → **image file එක delete** → **database row එක delete** → My Listings + "deleted successfully" message

Image file එකත් delete කරන්නේ, නැත්නම් server එකේ **කාටවත් ඕනේ නැති images** එකතු වෙලා space නාස්ති වෙන නිසා.

### Q50. HTML forms only support GET and POST. How do your update and delete forms send PUT and DELETE?
**Answer:** Laravel uses method spoofing. The form is sent as POST, and `@method('PUT')` or `@method('DELETE')` adds a hidden `_method` field. Laravel reads this field and treats the request as PUT or DELETE, so it goes to the correct route.

**🇱🇰 සිංහලෙන්:** HTML `<form>` එකකට පුළුවන් **GET සහ POST විතරයි**. හැබැයි `Route::resource` එකේ update එකට **PUT** සහ delete එකට **DELETE** methods ඕනේ. Laravel එකේ විසඳුම **"method spoofing"**:
1. Form එක **POST** එකක් විදියටම යවනවා
2. `@method('DELETE')` එකෙන් form එකට **hidden field එකක්** එකතු කරනවා: `<input type="hidden" name="_method" value="DELETE">`
3. Laravel එක ඒ `_method` field එක කියවලා request එක **DELETE** එකක් විදියට සලකලා `destroy()` route එකට යවනවා

Browser එකේ **View Page Source** කළොත් card එකක delete form එකේ මේ hidden field එකයි `_token` (CSRF) field එකයි දෙකම පේනවා 👀

---
✅ **Part 2 ඉවරයි!** Q26–50 කටින් answer කරන්නත් **file එක open කරලා පෙන්නන්නත්** පුළුවන් නම් → ➡️ **Part 3 (Harder): Security, testing සහ design questions**
