# Lesson 02: Routes සහ Controllers, Request එකක ගමන 🚦 ⏱️ ~35 min

> **මේ lesson එක ඉවර වුණාම ඔයා දන්නවා:**
> - PHP code කියවන්න අවශ්‍ය මූලික syntax එක
> - **Route** එකක් කියන්නේ මොකක්ද, `routes/web.php` එක කියවන්නේ කොහොමද
> - **`Route::resource`** එකෙන් routes 7ක් එකපාර හැදෙන විදිය
> - **Controller** එකක් මොකද කරන්නේ, `PropertyController` එකේ method එකින් එක

Lesson 01 එකේ MVC flow එක මතකද? `Route → Controller → Model → View`. මේ lesson එකේ අපි **මුල් කොටස් දෙක** ගැඹුරින් බලනවා.

---

## 1. PHP Syntax, විනාඩි 5ක crash course එකක් ⚡

Code කියවන්න මේ ටික දැනගත්තම ඇති:

| Syntax | තේරුම | උදාහරණය |
|---|---|---|
| `$name` | Variable එකක් (හැම variable එකකටම ඉස්සරහින් `$` තියෙනවා) | `$properties = ...;` |
| `;` | Statement එක ඉවරයි | |
| `->` | Object එකක method/property එකක් call කරන එක (Java/C# එකේ `.` වගේ) | `$request->user()` |
| `::` | Class එකේම (static) method එකක් call කරන එක | `Property::with('user')` |
| `[ ... ]` | Array එකක් | `['title', 'price']` |
| `'key' => value` | Key-value array (dictionary වගේ) | `'title' => 'required'` |
| `function name()` | Function/method එකක් | `public function index()` |
| `: View` | Function එක return කරන type එක | `public function index(): View` |
| `class X extends Y` | Y ගේ features X ට උරුම වෙනවා (inheritance) | `class PropertyController extends Controller` |
| `use Some\Class;` | වෙන file එකක තියෙන class එකක් import කරන එක | `use App\Models\Property;` |
| `//` හෝ `/** */` | Comments (code එකට බලපාන්නේ නැහැ) | |

**Method chaining:** `A->b()->c()->d()` කියන්නේ b කරලා, ඒ result එකට c කරලා, ඒකට d කරන එක. Laravel එකේ මේක ගොඩක් පේනවා.

---

## 2. Routes: URL එක කාටද යන්නේ? (විනාඩි 10)

**Route** එකක් කියන්නේ: *"මේ URL එකට, මේ method එකෙන් request එකක් ආවොත්, මේ code එක run කරන්න"* කියන rule එකක්.

### 📂 Open කරන්න: `routes/web.php`

#### (a) සරලම route එක: lines 8–10
```php
Route::get('/', function () {
    return redirect()->route('properties.index');
});
```
**කියවන විදිය:** "කවුරුහරි `/` (home page) එකට **GET** request එකක් එව්වොත්, `properties.index` route එකට **redirect** කරන්න."
👉 ඒ නිසා තමයි `http://127.0.0.1:8000` type කළාම listings page එකට යන්නේ.

#### (b) Route group + middleware: line 18
```php
Route::middleware('auth')->group(function () {
    // ... ඇතුළේ තියෙන routes ඔක්කොම
});
```
**කියවන විදිය:** "මේ group එක ඇතුළේ තියෙන routes ඔක්කොටම **`auth` middleware** එක දාන්න."
- **Middleware** = Controller එකට යන්න කලින් request එක check කරන **security guard** කෙනෙක් 💂
- `auth` guard කරන්නේ: "Login වෙලාද? නැත්නම් `/login` එකට යවනවා (302)."
- ඒ නිසා logout වෙලා `/my-listings` ගියොත් login page එකට යනවා. Lesson 01 exercise 3 එකේ දැක්කේ ඒක 🙂

#### (c) සාමාන්‍ය route එකක්: line 20
```php
Route::get('/my-listings', [PropertyController::class, 'mine'])->name('properties.mine');
```
| කොටස | තේරුම |
|---|---|
| `Route::get` | GET request |
| `'/my-listings'` | URL path එක |
| `[PropertyController::class, 'mine']` | `PropertyController` එකේ **`mine()`** method එක run කරන්න |
| `->name('properties.mine')` | මේ route එකට **නමක්** දෙනවා |

**Route names ඇයි?** Views වල URL එක hard-code කරන්නේ නැතුව `route('properties.mine')` කියලා ලියනවා. URL එක පස්සේ වෙනස් කළත් links කැඩෙන්නේ නැහැ 👍

#### (d) Magic line එක ✨: line 21
```php
Route::resource('properties', PropertyController::class)->except(['show']);
```
මේ **එක line එකෙන්** CRUD routes 7ක් හැදෙනවා (`show` එක අපිට ඕනේ නැති නිසා `except` කරලා 6යි):

| Method | URL | Controller method | Route name | කරන දේ |
|---|---|---|---|---|
| GET | `/properties` | `index()` | properties.index | All listings |
| GET | `/properties/create` | `create()` | properties.create | Create form එක පෙන්නනවා |
| POST | `/properties` | `store()` | properties.store | අලුත් listing එක save කරනවා |
| GET | `/properties/{property}/edit` | `edit()` | properties.edit | Edit form එක |
| PUT/PATCH | `/properties/{property}` | `update()` | properties.update | Changes save කරනවා |
| DELETE | `/properties/{property}` | `destroy()` | properties.destroy | Delete කරනවා |
| ~~GET~~ | ~~`/properties/{property}`~~ | ~~`show()`~~ | | ~~අපි use කරන්නේ නැහැ~~ |

`{property}` = **parameter** එක. උදා: `/properties/4/edit` එකේ `4` කියන්නේ listing ID එක.

> 💡 **Create/Edit වලට routes 2 බැගින් ඇයි?** එකක් **form එක පෙන්නන්න** (GET), අනිත් එක **form එක submit කළාම save කරන්න** (POST/PUT).

#### (e) `require __DIR__.'/auth.php';`: line 29
Login, register, logout routes `routes/auth.php` file එකේ වෙනම තියෙනවා (Breeze හැදුවේ). Lesson 05 එකේ බලමු.

---

## 3. Controllers: Waiter 🤵 (විනාඩි 12)

### 📂 Open කරන්න: `app/Http/Controllers/PropertyController.php`

Controller එකක් කියන්නේ **methods (functions) එකතුවක් තියෙන class එකක්.** හැම method එකක්ම route එකකට ගැලපෙනවා. හැම method එකක්ම කරන්නේ මේ 3න් එකක් හෝ කීපයක්:
1. **Data ගන්නවා** (Model එකෙන්)
2. **Data check කරනවා / save කරනවා**
3. **Response එකක් දෙනවා:** `view(...)` (page එකක්) **හෝ** `redirect(...)` (වෙන page එකකට යවනවා)

### Method එකින් එක

#### `index()`: lines 17–24, All Listings
```php
$properties = Property::with('user')->latest()->paginate(9);
return view('properties.index', compact('properties'));
```
- `Property::with('user')`: හැම listing එකක්ම, ඒකේ **owner (user)** එකත් එක්කම ගන්න (Lesson 03)
- `->latest()`: අලුත්ම ඒවා මුලට
- `->paginate(9)`: page එකකට 9 බැගින් (page numbers automatically හැදෙනවා)
- `view('properties.index', ...)`: `resources/views/properties/index.blade.php` පෙන්නන්න
- `compact('properties')` = `['properties' => $properties]`. `$properties` variable එක view එකට යවනවා

#### `mine()`: lines 29–37, My Listings
```php
$properties = $request->user()->properties()->latest()->paginate(9);
```
- `$request->user()`: **දැනට login වෙලා ඉන්න user**
- `->properties()`: **එයාගේ** listings විතරයි (relationship එක, Lesson 03)
- 👉 `index()` එකයි `mine()` එකයි අතර **එකම වෙනස මේකයි**: හැමෝගෙම vs මගේ විතරයි.

#### `create()`: lines 42–45
Form එක පෙන්නනවා විතරයි. Data කිසිවක් නැහැ.

#### `store()`: lines 50–63, අලුත් listing එක save කිරීම
```php
$data = $request->validate($this->rules(imageRequired: true));          // ① Check
$data['property_image'] = $request->file('property_image')->store('properties', 'public'); // ② Image save
$request->user()->properties()->create($data);                          // ③ DB එකට save
return redirect()->route('properties.mine')->with('success', '...');    // ④ Redirect + message
```
① **Validate:** Form data හරිද කියලා check කරනවා. වැරදි නම් **මෙතනින්ම** form එකට ආපහු යවනවා, errors එක්ක (Lesson 04)
② **Image එක** `storage/app/public/properties/` එකට save කරලා path එක ගන්නවා
③ **Login වෙලා ඉන්න user ගේ** listing එකක් විදියට DB එකට save කරනවා. `user_id` එක automatically set වෙනවා 🔒
④ My Listings එකට redirect කරනවා. `->with('success', ...)` එකෙන් **එක පාරක් විතරක් පේන message** එකක් (flash message) යවනවා. "Property listing created successfully." කියන green box එක ඒක!

> 🎯 **POST එකකට පස්සේ redirect කරන්නේ ඇයි?** Redirect නොකළොත්, user page එක refresh කළාම form එක **ආයේ submit වෙලා** duplicate listing එකක් හැදෙනවා. මේ pattern එකට කියන්නේ **Post/Redirect/Get (PRG)** කියලා.

#### `edit()`: lines 68–73
```php
public function edit(Property $property): View
{
    Gate::authorize('update', $property);   // 403 if not the owner
    return view('properties.edit', compact('property'));
}
```
**`Property $property` එකේ magic එක ✨ (Route Model Binding):**
URL එක `/properties/4/edit` නම්, Laravel එක **automatically** ID 4 තියෙන listing එක database එකෙන් අරගෙන `$property` එකට දානවා. අපිට query එකක් ලියන්න ඕනේ නැහැ! ID එක නැත්නම් auto **404**.

`Gate::authorize(...)`: "මේ user ට මේ listing එක update කරන්න අවසර තියෙනවද?" නැත්නම් **403**. (Lesson 05)

#### `update()`: lines 78–96
`store()` එකට ගොඩක් සමානයි. වෙනස්කම් 3යි:
1. මුලින්ම **owner check** එක (`Gate::authorize`)
2. **අලුත් image එකක් දැම්මොත් විතරක්** පරණ image එක delete කරලා අලුත් එක save කරනවා. නැත්නම් (`unset`) පරණ image එක තියෙනවා
3. `create()` වෙනුවට `$property->update($data)`

#### `destroy()`: lines 101–110
Owner check → **image file එක delete** → **DB row එක delete** → redirect + message.

#### `rules()`: lines 115–126, `private` helper එක
Create එකටයි update එකටයි **එකම validation rules** නිසා, code එක දෙපාරක් ලියන්නේ නැතුව එක තැනක තියලා තියෙනවා (**DRY: Don't Repeat Yourself**). `private` නිසා මේක route එකකින් call කරන්න බැහැ, controller එක ඇතුළෙන් විතරයි.

---

## 4. 🔍 Hands-on (විනාඩි 8)

### ① Routes ඔක්කොම බලන්න
Terminal එකේ (server එක run වෙන terminal එක නෙවෙයි, අලුත් එකක):
```powershell
php artisan route:list --except-vendor
```
Section 2(d) table එකේ තියෙන routes 6 හොයාගන්න. ඒ වගේම `my-listings` route එකත් හොයන්න.

### ② Request flow එක ඔයාගේ ඇස් දෙකෙන්ම බලන්න 👀
1. `PropertyController.php` එකේ `index()` method එකේ `return view(...)` line එකට **කලින්** මේ line එක add කරන්න:
   ```php
   dd($properties);
   ```
   (`dd` = **dump and die**: variable එක screen එකට print කරලා program එක නවත්වනවා. Debug කරන්න පට්ට tool එකක් 🔧)
2. Browser එකේ **All Listings** refresh කරන්න. Database එකෙන් ආපු data structure එක පේනවා. `items` ඇතුළට click කරලා බලන්න.
3. ⚠️ **බලලා ඉවර වුණාම ඒ `dd(...)` line එක අනිවාර්යයෙන් delete කරන්න!**

### ③ Route Model Binding test එක
Login වෙලා browser එකේ මේවා type කරලා බලන්න:
- `http://127.0.0.1:8000/properties/1/edit`: Kamal ගේ listing එකක් නම් form එක පේනවා ✅
- `http://127.0.0.1:8000/properties/99999/edit`: එහෙම ID එකක් නැහැ → **404** (Laravel එක auto කරපු දෙයක්)

### ④ Flash message එක
Kamal ගේ listing එකක් edit කරලා save කරන්න. Green message එක පේනවා. දැන් **page එක refresh කරන්න**. Message එක නැති වෙනවා. ඒ කියන්නේ flash message එක **එක පාරයි** පේන්නේ.

### ✏️ අභ්‍යාස
1. Browser එකේ **"+ Add Listing"** click කළාම run වෙන්නේ controller එකේ මොන method එකද? **Publish Listing** click කළාමද?
2. `index()` එකේ `paginate(9)` එක `paginate(3)` කරලා All Listings බලන්න. මොකද වෙනස් වුණේ? (බලලා ආයේ `9` කරන්න)
3. **Delete** button එක ඔබනකොට browser එක යවන්නේ මොන HTTP method එකද, මොන URL එකටද?

---

## ✅ Lesson 02 Summary
- **Route** = URL + HTTP method → Controller method. `routes/web.php` එකේ තියෙන්නේ.
- **Middleware (`auth`)** = Controller එකට කලින් check කරන guard. Login නැත්නම් `/login` එකට.
- **`Route::resource`** = එක line එකෙන් CRUD routes ඔක්කොම.
- **Controller** = Data අරගෙන (Model) → `view()` හෝ `redirect()` කරනවා.
- **Route Model Binding** = URL එකේ ID එකෙන් object එක auto load වෙනවා.
- **POST → Redirect (PRG)** + **flash message** (`->with('success', ...)`)

## 🎯 Viva Practice Questions
1. **What is a route? Show me where you defined your routes.**
   → URL එකක් සහ HTTP method එකක් controller method එකකට map කරන rule එකක්. `routes/web.php` එකේ, listing routes ඔක්කොම `auth` middleware group එක ඇතුළේ තියෙනවා.
2. **What does `Route::resource` do?**
   → Resource එකකට standard CRUD routes 7 (index, create, store, show, edit, update, destroy) එකපාර හදනවා. අපි `show` එක except කළා.
3. **What is route model binding?**
   → Controller method එකේ `Property $property` කියලා type-hint කළාම, URL එකේ ID එකට ගැලපෙන record එක Laravel automatically load කරනවා. නැත්නම් 404.
4. **Why do you redirect after saving a form?**
   → Post/Redirect/Get pattern එක. Refresh කළාම form එක ආයේ submit වෙලා duplicate records හැදෙන එක වළක්වනවා. ඒ වගේම success message එක flash කරන්නත් පුළුවන්.
5. **Difference between `index()` and `mine()`?**
   → `index()` හැමෝගෙම listings (`Property::with('user')`) ගන්නවා. `mine()` login user ගේ listings විතරක් (`$request->user()->properties()`) ගන්නවා.

---
➡️ **ඊළඟ lesson එක:** Lesson 03, Database සහ Models (`Property::with('user')` ඇතුළේ ඇත්තටම වෙන්නේ මොකක්ද?)
