# Lesson 03: Database සහ Models, Data ගබඩා වෙන්නේ කොහොමද? 🗄️ ⏱️ ~35 min

> **මේ lesson එක ඉවර වුණාම ඔයා දන්නවා:**
> - Database, table, row, column, **Primary Key**, **Foreign Key** කියන්නේ මොනවද
> - **Migration** එකකින් table එකක් හදන විදිය
> - **Model** + **Eloquent ORM**: SQL ලියන්නේ නැතුව database එකත් එක්ක කතා කරන හැටි
> - **One-to-many relationship** එක (`hasMany` / `belongsTo`): මේ project එකේ වැදගත්ම concept එකක් 🎯

Lesson 01 MVC flow එකේ **M (Model)** කොටස තමයි අද.

---

## 1. Database මූලික කරුණු (විනාඩි 7)

**Relational database** එකක් (MySQL / MariaDB) කියන්නේ **Excel sheets ගොඩක්** වගේ. හැම sheet එකක්ම **table** එකක්.

**`users` table එක:**
| id | name | email | password |
|---|---|---|---|
| 1 | Kamal Perera | kamal@example.com | $2y$12$Xk... |
| 2 | Nimali Silva | nimali@example.com | $2y$12$aB... |

**`properties` table එක:**
| id | **user_id** | title | price | ... |
|---|---|---|---|---|
| 1 | **1** | 3 Bedroom House in Nugegoda | 32500000.00 | |
| 2 | **1** | Land Plot in Kandy | 8750000.00 | |
| 4 | **2** | Beach Villa in Galle | 95000000.00 | |

| වචනය | තේරුම |
|---|---|
| **Table** | එක වර්ගයක data (users, properties) |
| **Row / Record** | එක item එකක් (එක user කෙනෙක්, එක listing එකක්) |
| **Column / Field** | එක විස්තරයක් (name, price) |
| **Primary Key (PK)** | හැම row එකකටම **unique** ID එක (`id`) |
| **Foreign Key (FK)** | **වෙන table එකක** row එකකට point කරන column එක. `properties.user_id` → `users.id` |

### One-to-Many Relationship 🔗
`properties.user_id` එක බලන්න. **Listing 1 සහ 2 දෙකේම `user_id = 1`** → දෙකම Kamal ගේ.
- **එක user කෙනෙක්ට listings ගොඩක්** තියෙන්න පුළුවන් (**one-to-many**, 1 : N)
- **එක listing එකකට owner කෙනෙක් එක්කෙනයි** (`belongsTo`)

```
   users (1) ───────────< (many) properties
   Kamal  ──┬── 3 Bedroom House
            ├── Land Plot in Kandy
            └── Luxury Apartment
   Nimali ──┬── Beach Villa in Galle
            └── ...
```

---

## 2. Migrations: Table එක code එකෙන් හදනවා (විනාඩි 8)

phpMyAdmin එකේ click කරලා tables හදන්නේ නැතුව, **PHP code එකකින්** table එකේ structure එක ලියනවා. ඒකට කියන්නේ **migration** එකක් කියලා.

**ඇයි?** Database structure එක **code එකක් විදියට** තියෙන නිසා:
- ඔයාගේ brother ගේ laptop එකේ `php artisan migrate` එක command එකකින් **එකම tables** හැදෙනවා
- Git එකේ track වෙනවා (database එකට **version control** 📜)

### 📂 Open කරන්න: `database/migrations/2026_12_04_000000_create_properties_table.php`

```php
public function up(): void              // migrate කළාම run වෙන්නේ මේක
{
    Schema::create('properties', function (Blueprint $table) {
        $table->id();                        // id: BIGINT, Primary Key, auto increment
        $table->foreignId('user_id')         // user_id column එක
              ->constrained()                //  → users.id එකට Foreign Key එකක්
              ->cascadeOnDelete();           //  → user delete වුණොත් එයාගේ listings ත් delete
        $table->string('title');             // VARCHAR(255)
        $table->string('property_image');    // image එකේ path එක (image එක නෙවෙයි!)
        $table->text('description');         // TEXT: දිග text
        $table->string('location');
        $table->decimal('price', 15, 2);     // DECIMAL(15,2): මුදල් වලට (දශම 2)
        $table->string('contact_number', 20);
        $table->date('listing_date');        // DATE
        $table->timestamps();                // created_at, updated_at (auto)
    });
}

public function down(): void            // rollback කළාම: table එක drop කරනවා
{
    Schema::dropIfExists('properties');
}
```

**💡 කරුණු 3ක්:**
1. **Image එක database එකේ save වෙන්නේ නැහැ.** File එක `storage/app/public/properties/` folder එකේ තියෙනවා. DB එකේ තියෙන්නේ **path එක** (`properties/abc123.jpg`) විතරයි. මේක හොඳ practice එකක්, DB එක සැහැල්ලුයි.
2. **Price එකට `decimal` ඇයි, `float` නැත්තේ?** Float වලට rounding errors එනවා (0.1 + 0.2 ≠ 0.3 😅). මුදල් වලට හැමවිටම `decimal`.
3. **Contact number එක `string` ඇයි, number නැත්තේ?** `0771234567` number එකක් කළොත් මුල `0` නැති වෙනවා. `+94` දාන්නත් බැහැ.

**`users` table එක?** ඒක Laravel එකම දෙනවා: `0001_01_01_000000_create_users_table.php` (`email` එකට `->unique()` තියෙන තැන බලන්න 👀)

---

## 3. Models සහ Eloquent: SQL නැතුව DB එකත් එක්ක කතා කරන හැටි (විනාඩි 10)

**Model** එකක් = **එක table එකක් represent කරන PHP class එකක්.**
| Model | Table |
|---|---|
| `App\Models\User` | `users` |
| `App\Models\Property` | `properties` (Laravel auto plural කරනවා) |

**Eloquent** = Laravel එකේ **ORM** (Object-Relational Mapper). Table rows **PHP objects** විදියට use කරන්න පුළුවන් කරනවා.

| Eloquent (අපි ලියන්නේ) | SQL (Laravel පිටිපස්සේ run කරන්නේ) |
|---|---|
| `Property::all()` | `SELECT * FROM properties` |
| `Property::find(4)` | `SELECT * FROM properties WHERE id = 4` |
| `Property::latest()->paginate(9)` | `SELECT * ... ORDER BY created_at DESC LIMIT 9` |
| `$property->update([...])` | `UPDATE properties SET ... WHERE id = ?` |
| `$property->delete()` | `DELETE FROM properties WHERE id = ?` |

🔒 **Bonus:** Eloquent **prepared statements** use කරනවා. ඒ නිසා **SQL Injection** attacks auto block වෙනවා (Lesson 05).

### 📂 Open කරන්න: `app/Models/Property.php`

#### (a) `$fillable`: lines 19–27 🔒
```php
protected $fillable = ['title', 'property_image', 'description', 'location',
                       'price', 'contact_number', 'listing_date'];
```
**Mass assignment protection.** `create($data)` / `update($data)` කරනකොට **මේ list එකේ තියෙන fields විතරයි** save වෙන්නේ.
**`user_id` මේ list එකේ නැහැ, හිතාමතාම!** Hacker කෙනෙක් form එකට `user_id=2` කියලා field එකක් රහසින් දැම්මත් ඒක ignore වෙනවා. එහෙම නැත්නම් වෙන කෙනෙක්ගේ නමින් listing දාන්න පුළුවන් 😱

#### (b) `casts()`: lines 29–35
```php
'price' => 'decimal:2',
'listing_date' => 'date',
```
DB එකෙන් එන values PHP type එකකට convert කරනවා. `listing_date` එක **date object** එකක් වෙන නිසා view එකේ `->format('d M Y')` කරලා "05 Dec 2026" වගේ පෙන්නන්න පුළුවන්.

#### (c) Relationship: lines 40–43
```php
public function user(): BelongsTo
{
    return $this->belongsTo(User::class);   // "මේ listing එක එක user කෙනෙක්ට අයිතියි"
}
```

### 📂 Open කරන්න: `app/Models/User.php` (පහළම තියෙන method එක)
```php
public function properties(): HasMany
{
    return $this->hasMany(Property::class);  // "මේ user ට listings ගොඩක් තියෙනවා"
}
```

**දැන් මේවා කරන්න පුළුවන්:**
```php
$property->user->name        // listing එකේ owner ගේ නම    → "Kamal Perera"
$user->properties            // user ගේ listings ඔක්කොම
$user->properties()->create($data)   // user ගේ listing එකක් හදන්න (user_id auto!)
```

### 🧩 දැන් Lesson 02 එකේ code එක සම්පූර්ණයෙන්ම තේරෙනවා!
| Controller එකේ code | දැන් තේරුම |
|---|---|
| `Property::with('user')` | Listings + owners **එකපාරටම** load කරනවා (පහළ බලන්න ⬇️) |
| `$request->user()->properties()` | `hasMany` relationship එකෙන් **මගේ** listings විතරයි |
| `$request->user()->properties()->create($data)` | `user_id` එක **automatically** login user ගේ ID එකට set වෙනවා. ඒ නිසා `$fillable` එකේ ඒක ඕනේ නැහැ 🔒 |

### ⚡ `with('user')` ඇයි? **N+1 Problem** එක (viva bonus 🎯)
Cards 9ක එක එකක "Published by Kamal Perera" පෙන්නනවා.
- **`with` නැතුව:** listings ගන්න query 1ක් + **හැම card එකකටම** user ගන්න query 1 බැගින් = **queries 10ක්** 🐢
- **`with('user')` එක්ක:** listings query 1 + users ඔක්කොම query 1 = **queries 2යි** 🚀

මේකට කියන්නේ **eager loading** කියලා.

---

## 4. Seeder: Demo data (විනාඩි 2)
📂 `database/seeders/DemoSeeder.php`: Kamal සහ Nimali users ලා, ඒ වගේම listings 6ක් හදනවා.
- `User::firstOrCreate(...)`: "මේ email එකෙන් user කෙනෙක් **නැත්නම් විතරක්** හදන්න". ඒ නිසා දෙපාරක් run කළත් duplicate වෙන්නේ නැහැ
- `$user->properties()->create([...])`: Controller එකේ විදියටම relationship එක හරහා හදනවා

Run කරන්නේ: `php artisan db:seed --class=DemoSeeder`

---

## 5. 🔍 Hands-on (විනාඩි 8)

### ① Database එක ඇතුළට බලන්න
```powershell
C:\xampp\mysql\bin\mysql -u root real_estate -e "SHOW TABLES; DESCRIBE properties;"
```
Migration එකේ ලියපු columns සහ types එක්ක සසඳන්න.

### ② Migrations run වුණාද බලන්න
```powershell
php artisan migrate:status
```
⚠️ **`migrate:fresh` / `migrate:reset` run කරන්න එපා!** ඒවයින් **data ඔක්කොම මැකෙනවා.**

### ③ Tinker: Eloquent එක එක්ක සෙල්ලම් කරමු 🎮
`php artisan tinker` කියන්නේ Laravel app එක ඇතුළේ PHP code run කරන්න පුළුවන් console එකක්:
```powershell
php artisan tinker
```
එකින් එක type කරලා Enter ඔබන්න:
```php
Property::count()
Property::find(1)->title
Property::find(1)->user->name
User::where('email', 'kamal@example.com')->first()->properties->pluck('title')
User::find(2)->properties()->count()
```
Exit වෙන්න `exit` type කරන්න.
👉 **මේ commands වලින් data read කරනවා විතරයි.** `->delete()` / `->update()` try කරන්න එපා, demo data වෙනස් වෙනවා.

### ✏️ අභ්‍යාස
1. Tinker එකේ **Nimali ගේ** listings වල titles ටික ගන්න (Hint: ③ එකේ 4වෙනි command එක).
2. Migration එකේ `cascadeOnDelete()` නැතුව user කෙනෙක් delete කළොත් මොකද වෙන්නේ? (Hint: listings වලට owner කෙනෙක් නැති වෙනවා, නැත්නම් DB එක delete එකම නවත්තනවා)
3. `Property.php` එකේ `$fillable` එකට `'user_id'` එකතු කළොත් මොන security ප්‍රශ්නයද එන්නේ?

---

## ✅ Lesson 03 Summary
- **Table / Row / Column, PK (`id`), FK (`user_id` → `users.id`)**
- **Migration** = Table structure එක code එකක් විදියට (`php artisan migrate`)
- **Model** = Table එකකට PHP class එකක්. **Eloquent** = SQL නැතුව DB operations
- **One-to-many:** `User hasMany Property`, `Property belongsTo User`
- **`$fillable`** = Mass assignment protection (`user_id` හිතාමතාම නැහැ 🔒)
- **`with('user')`** = Eager loading → N+1 problem එක නැහැ

## 🎯 Viva Practice Questions
1. **Explain your database design.**
   → Tables 2යි: `users` සහ `properties`. `properties.user_id` කියන foreign key එක `users.id` එකට reference කරනවා. ඒ නිසා one-to-many relationship එකක් හැදෙනවා: එක user කෙනෙක්ට listings ගොඩක්, එක listing එකකට owner එක්කෙනයි. `cascadeOnDelete` නිසා user delete වුණොත් listings ත් delete වෙනවා.
2. **What is a migration? Why use it?**
   → Database schema එක PHP code එකක් විදියට define කරන file එකක්. Version control කරන්න පුළුවන්, ඕනෑම machine එකක `php artisan migrate` එකෙන් එකම structure එක හදන්න පුළුවන්.
3. **What is Eloquent ORM?**
   → Laravel එකේ ORM එක. Tables models විදියට, rows objects විදියට use කරන්න පුළුවන්. Relationships define කරන්න පුළුවන්. Prepared statements use කරන නිසා SQL injection වලින් ආරක්ෂිතයි.
4. **How did you define the relationship in code?**
   → `User` model එකේ `hasMany(Property::class)`, `Property` model එකේ `belongsTo(User::class)`.
5. **What is `$fillable` and why is `user_id` not in it?**
   → Mass assignment වලින් fill කරන්න පුළුවන් fields list එක. `user_id` එක user ට form එකෙන් වෙනස් කරන්න බැරි වෙන්න හිතාමතාම දාලා නැහැ. Listings හදන්නේ `$request->user()->properties()->create()` එකෙන්, ඒ නිසා `user_id` auto set වෙනවා.
6. **Where are the images stored?**
   → File එක `storage/app/public/properties/` එකේ. DB එකේ save වෙන්නේ path එක විතරයි. `php artisan storage:link` එකෙන් `public/storage` link එක හදන නිසා browser එකට image එක පේනවා.

---
➡️ **ඊළඟ lesson එක:** Lesson 04, Views, Forms සහ CRUD (Blade templates, validation errors, image upload, delete confirm)
