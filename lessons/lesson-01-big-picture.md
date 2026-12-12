# Lesson 01: Big Picture, Web App එකක් වැඩ කරන්නේ කොහොමද? ⏱️ ~35 min

> **මේ lesson එක ඉවර වුණාම ඔයා දන්නවා:**
> - Website එකක් (web application එකක්) ඇත්තටම වැඩ කරන්නේ කොහොමද කියලා
> - PHP, Laravel, MySQL කියන්නේ මොනවද, ඇයි ඒවා use කරන්නේ කියලා
> - **MVC** කියන idea එක
> - Project folder එකේ මොන file එක කොහෙද තියෙන්නේ කියලා

---

## 1. මේ project එක මොකක්ද? (විනාඩි 2)

අපි හැදුවේ **Real Estate Listing Website** එකක්. ikman.lk එකේ property section එක වගේ පොඩි version එකක්:

- User කෙනෙක්ට **register / login / logout** වෙන්න පුළුවන්
- Login වුණාම **ඉඩමක්/ගෙයක් විකුණන්න ad එකක් (listing) දාන්න** පුළුවන්
- **හැමෝගෙම ads** බලන්න පුළුවන් (All Listings)
- **තමන්ගේ ads විතරක්** වෙනම බලන්න පුළුවන් (My Listings)
- **තමන්ගේ ads විතරක් edit / delete** කරන්න පුළුවන්. අනිත් අයගේ ඒවා බැහැ.

Technical භාෂාවෙන් කිව්වොත්, මේක **CRUD** app එකක්:
| අකුර | තේරුම | අපේ project එකේ |
|---|---|---|
| **C**reate | අලුතින් හදන එක | Add Listing |
| **R**ead | කියවන/බලන එක | All Listings, My Listings |
| **U**pdate | වෙනස් කරන එක | Edit |
| **D**elete | මකන එක | Delete |

ලෝකේ තියෙන web apps වලින් 80%ක් විතර මූලිකව CRUD apps. මේක තේරුණොත් ගොඩක් දේවල් තේරෙනවා 👍

---

## 2. Website එකක් වැඩ කරන්නේ කොහොමද? (විනාඩි 8)

### Client සහ Server
```
  ┌─────────────┐   1. Request (මට /properties page එක දෙන්න)   ┌─────────────┐
  │   Browser   │ ─────────────────────────────────────────────▶ │   Server    │
  │  (Client)   │                                                │  (Laravel)  │
  │  Chrome/Edge│ ◀───────────────────────────────────────────── │  + Database │
  └─────────────┘   2. Response (HTML page එක)                   └─────────────┘
```

- **Client** = ඔයාගේ browser එක. ඒකෙන් **request** එකක් යවනවා.
- **Server** = අපේ Laravel app එක run වෙන තැන. Request එක බලලා, database එකෙන් data අරගෙන, **HTML page එකක් හදලා response** එක යවනවා.
- Browser එක ඒ HTML එක ලස්සනට පෙන්නනවා.

ඒ කියන්නේ **ඔයා දකින page එක server එක ඒ මොහොතේම හදලා එවන එකක්.** අපේ project එකේ server එක ඔයාගේම PC එකේ run වෙන්නේ (`php artisan serve`).

### HTTP සහ URL
Browser එකයි server එකයි කතා කරන භාෂාව **HTTP**. Request එකක ප්‍රධාන කොටස් 2ක් තියෙනවා:

1. **URL / path එක:** මොන page එකද? උදා: `http://127.0.0.1:8000/properties`
   - `127.0.0.1` = "මගේම computer එක" (localhost)
   - `8000` = port එක (server එක අහගෙන ඉන්න "දොර" number එක)
   - `/properties` = path එක
2. **Method එක:** මොකක්ද කරන්න ඕනේ?

| Method | තේරුම | අපේ project එකේ උදාහරණය |
|---|---|---|
| `GET` | data ගන්න / page එකක් බලන්න | All Listings page එක open කරන එක |
| `POST` | අලුත් data යවන්න | Add Listing form එක submit කරන එක |
| `PUT` / `PATCH` | තියෙන data update කරන්න | Edit form එක save කරන එක |
| `DELETE` | data මකන්න | Delete button එක |

### Status codes (viva එකේ අහන්න පුළුවන් 🎯)
Server එක response එකත් එක්ක number එකකුත් එවනවා:
| Code | තේරුම | අපේ project එකේ කොහෙද? |
|---|---|---|
| **200** | OK, හරි | Page එක හරියට load වුණා |
| **302** | Redirect, "වෙන තැනකට යන්න" | Login නැතුව `/properties` ගියොත් `/login` එකට යවනවා |
| **403** | Forbidden, "ඔයාට අවසර නැහැ" | අනිත් කෙනාගේ listing එක edit කරන්න ගියොත් |
| **404** | Not Found | නැති page එකක් |
| **419** | Page Expired (CSRF token නැහැ) | Security test එකක් (Lesson 05) |
| **500** | Server Error | Code එකේ bug එකක් |

---

## 3. අපි use කරපු technologies (විනාඩි 7)

```
  Browser  ──▶  Laravel (PHP)  ──▶  MySQL/MariaDB
   HTML/CSS      Business logic      Data store කරන තැන
   (Blade +      (Routes,            (users table,
   Tailwind)     Controllers,         properties table)
                 Models)
```

| Technology | මොකක්ද? | සරල උපමාව |
|---|---|---|
| **PHP** | Server එකේ run වෙන programming language එක | Restaurant එකේ **කුස්සියේ කෙනා** |
| **Laravel** | PHP වලට ලියපු **framework** එකක්. ලොකු වැඩ ගොඩක් (login, security, database) ලෑස්ති කරලා දෙනවා | කුස්සියට ලැබෙන **ready-made උපකරණ සහ recipes** |
| **MySQL / MariaDB** | **Database** එක. Data tables විදියට ගබඩා කරනවා | **Store room** එක |
| **Blade** | Laravel එකේ HTML template system එක | **Plate එකේ කෑම ලස්සනට දාන විදිය** |
| **Tailwind CSS** | Design/styling (පාට, spacing) | **Plate එකේ decoration** |
| **Composer** | PHP packages download කරන tool එක (`vendor/` folder එක) | සාමාන කඩෙන් ගේන එක |
| **npm / Vite** | CSS/JS build කරන tools (`node_modules/`) | |
| **Laravel Breeze** | Login/Register pages ලෑස්ති කරලා දෙන package එක | |

**Framework එකක් ඇයි?** Login system එකක්, password hashing, security, database connections වගේ දේවල් අපිම මුල ඉඳන් ලියනවා නම් සති ගණන් යනවා, bugs එන්නත් පුළුවන්. Laravel එකේ මේවා ලෑස්තියි. අපි ලියන්නේ **අපේ project එකට විශේෂ කොටස** විතරයි.

---

## 4. MVC: මේ project එකේ හදවත ❤️ (විනාඩි 8)

Laravel එක code එක කොටස් 3කට වෙන් කරනවා. ඒකට කියන්නේ **MVC (Model–View–Controller)** කියලා.

**Restaurant උපමාව 🍽️**
| MVC කොටස | Restaurant එකේ | Project එකේ කරන දේ | Folder එක |
|---|---|---|---|
| **Route** | Menu එක: "මේ order එක කාටද?" | URL එක controller එකට යවනවා | `routes/web.php` |
| **Controller** | **Waiter**: order එක අරන් කුස්සියට කියනවා, කෑම ගෙනත් දෙනවා | Request එක handle කරනවා, logic | `app/Http/Controllers/` |
| **Model** | **Store room keeper**: බඩු (data) ගෙනත් දෙනවා | Database එකත් එක්ක කතා කරනවා | `app/Models/` |
| **View** | **Plate එක**: customer දකින දේ | HTML page එක | `resources/views/` |

### "All Listings" click කළාම වෙන දේ (step by step)
```
1. Browser:     GET /properties
2. Route:       routes/web.php  → "properties" → PropertyController@index
3. Controller:  PropertyController::index()  → "Model, ඔක්කොම listings දෙන්න"
4. Model:       Property::with('user')->latest()->paginate(9)  → MySQL එකෙන් data ගන්නවා
5. View:        resources/views/properties/index.blade.php  → HTML හදනවා
6. Browser:     Page එක පෙන්නනවා ✅
```
**මේ flow එක කට පාඩම් කරගන්න.** Viva එකේ "Explain how your application handles a request" කියලා ඇහුවොත් මේක තමයි answer එක 🎯

---

## 5. 🔍 Hands-on: Project එක run කරලා explore කරන්න (විනාඩි 10)

### Step 1: Project එක run කරන්න
XAMPP Control Panel එකෙන් **MySQL → Start** කරලා (කොළ පාට වෙන්න ඕනේ), terminal එකේ:
```powershell
cd D:\my-works\supun-projects\real-estate-listing
php artisan serve
```
Browser එකේ **http://127.0.0.1:8000** open කරන්න. Login: `kamal@example.com` / `Password@123`

### Step 2: Folder tour (VS Code එකෙන් project folder එක open කරන්න)
**අපි ලියපු / වෙනස් කරපු files විතරයි මේ තියෙන්නේ.** අනිත් ඒවා Laravel එකේ default files:

```
real-estate-listing/
├── routes/
│   └── web.php                    ⭐ URL → Controller map එක (Lesson 02)
├── app/
│   ├── Http/Controllers/
│   │   ├── PropertyController.php ⭐ Listings වල ප්‍රධාන logic (Lesson 02)
│   │   └── Auth/                     Login/Register (Breeze හැදුවේ, Lesson 05)
│   ├── Models/
│   │   ├── User.php               ⭐ users table එක (Lesson 03)
│   │   └── Property.php           ⭐ properties table එක (Lesson 03)
│   └── Policies/
│       └── PropertyPolicy.php     ⭐ "Owner ද?" check එක (Lesson 05)
├── database/
│   ├── migrations/                ⭐ Tables හදන files (Lesson 03)
│   └── seeders/DemoSeeder.php        Demo data (Kamal, Nimali)
├── resources/views/
│   ├── properties/                ⭐ Listing pages (Lesson 04)
│   ├── auth/                         Login/Register pages
│   └── errors/403.blade.php          "Access Denied" page එක
├── tests/Feature/PropertyTest.php ⭐ Automated tests (Lesson 06)
├── public/                           Browser එකට පේන files (CSS, images)
├── storage/app/public/properties/    Upload කරපු images
├── .env                           ⚠️ Settings + secrets (DB password, APP_KEY)
├── vendor/                           Composer packages (අපි touch කරන්නේ නැහැ)
└── node_modules/                     npm packages (අපි touch කරන්නේ නැහැ)
```

### Step 3: පොඩි අභ්‍යාසයක් ✏️
1. `routes/web.php` open කරන්න. `PropertyController` කියන වචනය කී පාරක් තියෙනවද?
2. `.env` file එක open කරලා `DB_DATABASE` line එක හොයන්න. Database එකේ නම මොකක්ද?
3. Browser එකේ logout වෙලා `http://127.0.0.1:8000/my-listings` type කරන්න. මොකද වුණේ? (Hint: status code 302 🙂)
4. Login වෙලා **All Listings** click කරලා, address bar එකේ URL එක බලන්න. ඒක Step 4 flow එකේ කොහෙටද ගැලපෙන්නේ?

---

## ✅ Lesson 01 Summary
- Web app = **Browser (client)** request යවනවා → **Server (Laravel)** HTML response එක එවනවා
- **HTTP methods:** GET (බලන්න), POST (හදන්න), PUT (update), DELETE (මකන්න)
- **Status codes:** 200 OK, 302 Redirect, 403 Forbidden, 419 CSRF, 404, 500
- **MVC:** Route → Controller → Model (DB) → View (HTML)
- අපේ ප්‍රධාන files: `routes/web.php`, `PropertyController.php`, `Property.php`, `PropertyPolicy.php`, `resources/views/properties/`

## 🎯 Viva Practice Questions
1. **What is Laravel and why did you use it?**
   → PHP framework එකක්. MVC structure එක, built-in authentication, security features (CSRF, hashing), Eloquent ORM තියෙන නිසා ඉක්මනට, ආරක්ෂිතව develop කරන්න පුළුවන්.
2. **What is MVC?**
   → Model (data/database), View (UI/HTML), Controller (logic, Model සහ View connect කරනවා). Code එක organize කරලා maintain කරන්න ලේසි කරනවා.
3. **What happens when a user opens the All Listings page?**
   → Section 4 එකේ තියෙන 6-step flow එක.

---
➡️ **ඊළඟ lesson එක:** Lesson 02, Routes සහ Controllers (request එකක් code එක ඇතුළේ යන ගමන)
