# Q&A Part 1: Basics 🟢 (Easy) · Questions 1–25

> **කොහොමද use කරන්නේ:** ප්‍රශ්නය කියවලා, **answer එක බලන්න කලින් ඔයාම කටින් answer කරන්න** try කරන්න. ඊට පස්සේ answer එකත් එක්ක සසඳන්න.
> **Answer** එක = viva එකේ කෙලින්ම කියන්න පුළුවන් සරල English.
> **🇱🇰 සිංහලෙන්** = ඒ answer එකේ තේරුම සහ අමතර පැහැදිලි කිරීම. **📂** = බලන්න ඕනේ file එක.
> Related lesson: **Lesson 01** (සමහර ඒවා Lesson 02–03)

---

## 🏠 Section A: Project එක ගැන (Q1–6)

### Q1. What is your project about?
**Answer:** It is a Real Estate Listing Management Website built with Laravel. Users can register and log in, publish property listings (houses, land, apartments), view all listings, view their own listings, and edit or delete only their own listings.

**🇱🇰 සිංහලෙන්:** මේක ඉඩම්, ගෙවල්, apartments විකුණන්න **ads (listings) දාන website එකක්**. ikman.lk එකේ property section එකේ පොඩි version එකක් වගේ. Account එකක් හදලා login වුණාම ad එකක් දාන්න පුළුවන්. හැමෝගෙම ads බලන්න පුළුවන්, හැබැයි වෙනස් කරන්න (edit) හෝ මකන්න (delete) පුළුවන් **තමන්ගේ ads විතරයි**. මේක හදලා තියෙන්නේ **Laravel** කියන PHP framework එකෙන්.

### Q2. What are the main features of your system?
**Answer:**
1. User registration
2. Login
3. Logout
4. Create a property listing
5. View all listings
6. View my listings
7. Edit my listing
8. Delete my listing (with a confirmation message)

**🇱🇰 සිංහලෙන්:** Features 8ක් තියෙනවා. මුල් 3 (**register, login, logout**) user account එකට අදාළයි. ඉතුරු 5 (**create, view all, view mine, edit, delete**) listings වලට අදාළයි. Assignment PDF එකේ section 2.1–2.8 වල ඉල්ලපු features 8 මේවාමයි. Delete කරන්න කලින් **"Are you sure?"** කියලා confirm message එකක් එනවා. ඒකත් requirement එකක්.

### Q3. Who are the users of the system?
**Answer:** There are two types of users. A **guest** (not logged in) can only register or log in. A **registered user** can create, view, edit and delete their own listings, and view everyone's listings.

**🇱🇰 සිංහලෙන්:** System එක use කරන අය වර්ග දෙකයි. **Guest** කියන්නේ තාම login වෙලා නැති කෙනා. එයාට පුළුවන් register වෙන්න හෝ login වෙන්න විතරයි. Listings බලන්න හැදුවොත් login page එකට යවනවා. **Registered user** කියන්නේ login වෙලා ඉන්න කෙනා. එයාට අනිත් හැම feature එකක්ම use කරන්න පුළුවන්. Report එකේ **Use Case Diagram** (section 3.2) එකේ තියෙන actors දෙක මේ දෙන්නයි.

### Q4. What information does a property listing contain?
**Answer:** Title, image, description, location/address, price, contact number and listing date. Each listing is also linked to the user who published it.

**🇱🇰 සිංහලෙන්:** හැම listing එකකම fields 7ක් තියෙනවා: **title** (නම), **image** (පින්තූරය), **description** (විස්තරය), **location** (ලිපිනය), **price** (මිල), **contact number** (දුරකථන අංකය), **listing date** (දාපු දිනය). ඊට අමතරව database එකේ **`user_id`** කියලා column එකක් තියෙනවා. ඒකෙන් "මේ listing එක දැම්මේ කවුද" කියලා මතක තියාගන්නවා. All Listings page එකේ **"Published by Kamal Perera"** කියලා පේන්නේ ඒ නිසා.

### Q5. What does CRUD mean? How does your project use it?
**Answer:** CRUD means **Create, Read, Update, Delete**, the four basic data operations. In my project: Create = Add Listing, Read = All Listings / My Listings, Update = Edit, Delete = Delete.

**🇱🇰 සිංහලෙන්:** Data එක්ක කරන මූලික වැඩ 4 තමයි CRUD: **හදන එක (Create), කියවන එක (Read), වෙනස් කරන එක (Update), මකන එක (Delete)**. ලෝකේ තියෙන web apps වලින් ගොඩක් ඒවා මූලිකව CRUD apps (Facebook post එකක් දාන එක, edit කරන එක, delete කරන එක වගේ). අපේ project එකේ **"+ Add Listing"** = Create, **All/My Listings** = Read, **Edit** button එක = Update, **Delete** button එක = Delete.

### Q6. Can a user edit someone else's listing?
**Answer:** No. Users can only edit and delete their own listings. If they try, the system shows a **403 Access Denied** page.

**🇱🇰 සිංහලෙන්:** බැහැ. වෙන කෙනෙක්ගේ listing එකක Edit/Delete buttons **පේන්නෙවත් නැහැ**. කවුරුහරි browser එකේ URL එක (උදා: `/properties/4/edit`) අතින් type කළත්, server එක **"ඔයා මේකේ අයිතිකාරයා නෙවෙයි"** කියලා check කරලා **403** error page එකක් පෙන්නනවා. මේ check එක කරන්නේ **`PropertyPolicy`** කියන file එකෙන්. ඒ ගැන විස්තර Part 3 එකේ තියෙනවා. 📂 `app/Policies/PropertyPolicy.php`

---

## 🌐 Section B: Web Basics (Q7–13)

### Q7. What is a web application?
**Answer:** A web application is software that runs on a server and is used through a web browser. The browser sends a request, the server processes it and sends back a response, usually an HTML page.

**🇱🇰 සිංහලෙන්:** Web application එකක් කියන්නේ **install කරන්නේ නැතුව browser එකෙන්ම use කරන software එකක්**. Program එක ඇත්තටම run වෙන්නේ **server** එකේ. ඔයා link එකක් click කළාම browser එක server එකට **request** එකක් ("මට මේ page එක දෙන්න") යවනවා. Server එක ඒක process කරලා **response** එකක් විදියට HTML page එකක් ආපහු එවනවා. ඔයා screen එකේ දකින්නේ ඒ page එක.

### Q8. What is the difference between a client and a server?
**Answer:** The **client** is the browser that sends requests and displays pages. The **server** runs the application (Laravel), processes requests, talks to the database and sends responses.

**🇱🇰 සිංහලෙන්:** **Client** = ඔයාගේ browser එක (Chrome, Edge). ඒක ඉල්ලීම් යවලා ලැබෙන page එක පෙන්නනවා විතරයි. **Server** = අපේ Laravel app එක run වෙන තැන. වැඩ ඔක්කොම කරන්නේ ඒකයි: login check කරන එක, database එකෙන් data ගන්න එක, page එක හදන එක. Restaurant එකක් වගේ හිතන්න: **customer (client)** order කරනවා, **කුස්සිය (server)** කෑම හදලා දෙනවා. අපේ project එකේ server එක ඔයාගේම PC එකේ run වෙනවා (`php artisan serve`).

### Q9. What is HTTP?
**Answer:** HTTP (HyperText Transfer Protocol) is the protocol that browsers and servers use to communicate. Each request has a URL and a method, such as GET or POST.

**🇱🇰 සිංහලෙන්:** HTTP කියන්නේ browser එකයි server එකයි **කතා කරන භාෂාව (නීති පද්ධතිය)**. හැම request එකකම ප්‍රධාන දේවල් දෙකක් තියෙනවා: **URL** එක (මොන page එකද, උදා: `/properties`) සහ **method** එක (මොකක්ද කරන්න ඕනේ, උදා: GET = බලන්න, POST = යවන්න). Server එක response එකත් එක්ක **status code** එකකුත් (200, 404 වගේ) එවනවා.

### Q10. What are GET and POST?
**Answer:** **GET** is used to read or view data, for example opening the All Listings page. **POST** is used to send new data to the server, for example submitting the Add Listing form.

**🇱🇰 සිංහලෙන්:** **GET** = "මට data **දෙන්න**". Page එකක් open කරනකොට, link එකක් click කරනකොට යන්නේ GET request එකක්. **POST** = "මේ data **ගන්න** / save කරන්න". Form එකක් submit කරනකොට (register, login, add listing) යන්නේ POST request එකක්. ඒ වගේම තවත් methods දෙකක් අපේ project එකේ තියෙනවා: listing එකක් **update** කරන්න **PUT**, **delete** කරන්න **DELETE**. HTML forms වලට GET/POST විතරක් support කරන නිසා Laravel එක `@method('PUT')` වගේ trick එකක් use කරනවා (Part 2).

### Q11. What do the status codes 200, 302, 403, 404 and 419 mean?
**Answer:**
| Code | Meaning | Example in my project |
|---|---|---|
| 200 | OK | Page loaded successfully |
| 302 | Redirect | Guest opening `/properties` is sent to `/login` |
| 403 | Forbidden | Editing another user's listing |
| 404 | Not Found | `/properties/99999/edit` |
| 419 | Page Expired | Form submitted without a CSRF token |

**🇱🇰 සිංහලෙන්:** Status code එක කියන්නේ server එක request එකට දෙන **ප්‍රතිඵලයේ අංකය**:
- **200** = "හරි, මෙන්න page එක" ✅
- **302** = "මෙතන නෙවෙයි, අර තැනට යන්න". Login නැතුව listings බලන්න ගියොත් login page එකට යවන්නේ මේකෙන්
- **403** = "ඔයා කවුද කියලා දන්නවා, හැබැයි **ඔයාට අවසර නැහැ**". වෙන කෙනෙක්ගේ listing එකක් edit කරන්න ගියොත්
- **404** = "එහෙම page එකක් / record එකක් **නැහැ**"
- **419** = "Security token එක (CSRF) **නැහැ / කල් ඉකුත් වෙලා**". Form එකක් ආරක්ෂිතව submit වුණේ නැත්නම්

මේ codes 5 අපේ testing වලදී (TC06, TC12, TC16) ඇත්තටම දැක්කා. ඒ නිසා viva එකේ උදාහරණ එක්කම කියන්න පුළුවන් 🎯

### Q12. What is `127.0.0.1:8000`?
**Answer:** `127.0.0.1` (localhost) means my own computer, and `8000` is the port where the Laravel development server is running.

**🇱🇰 සිංහලෙන්:** `127.0.0.1` කියන්නේ විශේෂ IP address එකක්. ඒකේ තේරුම **"මගේම computer එක"** (නමින් `localhost`). `8000` කියන්නේ **port** එක. Computer එකක වෙන වෙන programs අහගෙන ඉන්න **"දොරවල් අංක"** වගේ. `php artisan serve` command එක දුන්නම Laravel server එක port 8000 එකේ අහගෙන ඉන්නවා. MySQL එක වෙනම port 3306 එකේ ඉන්නවා. ඒ කියන්නේ project එක දැනට තියෙන්නේ internet එකේ නෙවෙයි, ඔයාගේ PC එකේ විතරයි.

### Q13. What is a database? Which one did you use?
**Answer:** A database stores data in an organised way. I used **MySQL (MariaDB 10.11 from XAMPP)**, which is a relational database. It stores data in tables with rows and columns.

**🇱🇰 සිංහලෙන්:** Database එකක් කියන්නේ data **ස්ථිරව, පිළිවෙලකට ගබඩා කරන තැන**. Server එක off කළත් data නැති වෙන්නේ නැහැ. අපි use කළේ **MariaDB** (MySQL එකටම සමාන, XAMPP එකත් එක්ක එන එක). ඒක **relational database** එකක්. Data තියෙන්නේ **Excel sheets වගේ tables** වල: හැම row එකක්ම එක record එකක් (එක user කෙනෙක්, එක listing එකක්), හැම column එකක්ම එක විස්තරයක් (name, price). අපේ ප්‍රධාන tables දෙක **`users`** සහ **`properties`**. Database එකේ නම **`real_estate`**.

---

## 🧰 Section C: Laravel සහ Tools (Q14–20)

### Q14. What is PHP?
**Answer:** PHP is a server-side programming language used to build dynamic websites. The code runs on the server, and the browser only receives the result, which is HTML.

**🇱🇰 සිංහලෙන්:** PHP කියන්නේ **server එකේ run වෙන programming language එකක්**. "Server-side" කියන්නේ code එක run වෙන්නේ ඔයාගේ browser එකේ නෙවෙයි, server එකේ කියන එක. Browser එකට ලැබෙන්නේ PHP code එක නෙවෙයි, **ඒකෙන් හදපු HTML result එක** විතරයි (browser එකේ View Page Source කළොත් PHP code එකක් පේන්නේ නැහැ). "Dynamic" කියන්නේ හැම user කෙනෙක්ටම වෙනස් content පෙන්නන්න පුළුවන් කියන එක. උදා: My Listings page එක Kamal ට එකක්, Nimali ට තව එකක්. WordPress, Facebook (මුල් කාලේ) වගේ ගොඩක් sites PHP වලින් හදලා තියෙනවා.

### Q15. What is Laravel? Why did you choose it?
**Answer:** Laravel is a PHP web framework. I chose it because it follows MVC, has built-in authentication, routing, validation and security features (CSRF, password hashing), and the Eloquent ORM for the database. This makes development faster and more secure.

**🇱🇰 සිංහලෙන්:** Laravel කියන්නේ PHP වලට තියෙන **ජනප්‍රියම framework එක**. ඒක තෝරගත්තේ:
- **MVC structure** එක නිසා code එක පිළිවෙලට තියෙනවා
- **Login system, password hashing, CSRF protection** වගේ දේවල් දැනටමත් ලෑස්තියි. මුල ඉඳන් ලියන්න ඕනේ නැහැ, ඒ වගේම ආරක්ෂිතයි
- **Validation** (form data check කරන එක) ලේසියි
- **Eloquent** නිසා SQL ලියන්නේ නැතුව database එකත් එක්ක වැඩ කරන්න පුළුවන්

ඒ වගේම assignment එකත් Laravel use කරන්නම කියලා ඉල්ලලා තියෙනවා.

### Q16. What is a framework?
**Answer:** A framework is a ready-made structure and set of tools for building applications. It handles common tasks like routing, database access and security, so the developer can focus on the project's own features.

**🇱🇰 සිංහලෙන්:** Framework එකක් කියන්නේ application හදන්න **ලෑස්ති කරපු "ඇටසැකිල්ලක්" (structure) සහ tools එකතුවක්**. ගෙයක් හදනකොට **ready-made frame එකක්** තිබුණොත් අපිට කරන්න තියෙන්නේ බිත්ති, පාට, ගෘහ භාණ්ඩ දාන එක විතරයි වගේ. හැම web app එකකටම ඕනේ පොදු දේවල් (URLs handle කරන එක, database connection, login, security) framework එකේ දැනටමත් තියෙනවා. Developer ට **තමන්ගේ project එකට විශේෂ කොටස** (අපේ නම් listings) ගැන විතරක් හිතන්න පුළුවන්. ඒ නිසා ඉක්මනින්, අඩු bugs එක්ක develop කරන්න පුළුවන්.

### Q17. What is MVC?
**Answer:** MVC stands for **Model–View–Controller**.
- **Model:** handles data and the database (`app/Models/`)
- **View:** the user interface, the HTML pages (`resources/views/`)
- **Controller:** receives the request, uses the model, and returns a view (`app/Http/Controllers/`)

It separates the code into clear parts, which makes it easier to understand and maintain.

**🇱🇰 සිංහලෙන්:** MVC කියන්නේ code එක **කොටස් 3කට වෙන් කරන ක්‍රමයක්**. Restaurant උපමාව 🍽️:
- **Model** = **store room එක බලාගන්න කෙනා**. Database එකෙන් data ගන්නවා, save කරනවා (`User.php`, `Property.php`)
- **View** = **customer ට දෙන plate එක**. User screen එකේ දකින page එක (`.blade.php` files)
- **Controller** = **waiter**. Request එක අරගෙන, Model එකෙන් data අරගෙන, View එකට දීලා response එක යවනවා (`PropertyController.php`)

මෙහෙම වෙන් කරන නිසා design එක වෙනස් කරන්න ඕනේ නම් View එක විතරක් වෙනස් කරන්න පුළුවන්. Database logic එක වෙනස් කරන්න ඕනේ නම් Model එක විතරක්. Code එක **තේරුම් ගන්නත් maintain කරන්නත් ලේසියි**.

### Q18. What is Laravel Breeze?
**Answer:** Laravel Breeze is an official starter kit that provides ready-made authentication: registration, login, logout, password reset and profile pages, using Blade and Tailwind CSS.

**🇱🇰 සිංහලෙන්:** Breeze කියන්නේ Laravel team එකම හදපු **"starter kit" එකක්**. ඒක install කළාම **Register, Login, Logout, Forgot Password, Profile pages** ඔක්කොම (routes, controllers, views සමඟ) ලෑස්ති වෙලා එනවා. Assignment එකේ "Laravel's built-in authentication use කරන්න" කියලා තිබුණේ මේකයි. අපි ඒකට කළේ පොඩි වෙනස්කම් 2යි: register page එකේ "Name" label එක **"Full Name"** කළා, login page එකට **"Register" link** එකක් එකතු කළා. 📂 `app/Http/Controllers/Auth/`, `resources/views/auth/`

### Q19. What are Composer and npm used for?
**Answer:** **Composer** installs PHP packages (like Laravel) into the `vendor` folder. **npm** installs JavaScript/CSS tools into `node_modules`, and `npm run build` builds the CSS with Vite and Tailwind.

**🇱🇰 සිංහලෙන්:** මේ දෙකම **"package managers"**: වෙන අය හදපු ready-made code (packages) download කරලා project එකට දාන tools.
- **Composer** = PHP packages වලට. `composer.json` file එකේ ලියලා තියෙන packages (Laravel, Breeze) `vendor/` folder එකට download කරනවා
- **npm** = JavaScript/CSS tools වලට. `package.json` එකේ තියෙන ඒවා `node_modules/` folder එකට. `npm run build` එකෙන් CSS file එක හදනවා

මේ folders දෙක ගොඩක් ලොකුයි (MB සිය ගණන්). ඒ නිසා **submission ZIP එකට දාන්නේ නැහැ**. ඕනෑම කෙනෙක්ට `composer install` සහ `npm install` commands වලින් ආයේ download කරගන්න පුළුවන්.

### Q20. What is Tailwind CSS?
**Answer:** Tailwind CSS is a CSS framework that styles pages using small utility classes, such as `bg-white`, `p-6` and `rounded-lg`, directly in the HTML.

**🇱🇰 සිංහලෙන්:** Tailwind කියන්නේ page එකට **පාට, spacing, borders, layout** දාන CSS framework එකක්. වෙනම CSS file එකක style ලියනවා වෙනුවට, HTML එකේම **පොඩි class names** දානවා. උදා: `bg-white` = සුදු පසුබිම, `p-6` = padding, `rounded-lg` = රවුම් කොන්, `text-red-600` = රතු අකුරු. Listings cards, buttons, forms ලස්සනට පේන්නේ මේ නිසා. Breeze එකත් එක්කම Tailwind එනවා.

---

## ▶️ Section D: Project එක Run කරන හැටි සහ Structure (Q21–25)

### Q21. How do you run your project?
**Answer:**
1. Start MySQL in the XAMPP Control Panel.
2. Run `php artisan serve` in the project folder.
3. Open `http://127.0.0.1:8000` in the browser.

**🇱🇰 සිංහලෙන්:** Steps 3යි:
1. **XAMPP Control Panel** එක open කරලා MySQL එක **Start** කරන්න (කොළ පාට වෙන්න ඕනේ). Database එක නැතුව app එක වැඩ කරන්නේ නැහැ
2. Terminal එකේ project folder එකට ගිහින් `php artisan serve` run කරන්න. මේකෙන් Laravel server එක start වෙනවා
3. Browser එකේ `http://127.0.0.1:8000` open කරලා login වෙන්න (demo: `kamal@example.com` / `Password@123`)

⚠️ Server එක run වෙන terminal එක close කළොත් site එකත් නවතිනවා. අලුත් computer එකක මුල් පාරට setup කරන හැටි `SETUP.md` file එකේ තියෙනවා.

### Q22. What is `php artisan`?
**Answer:** Artisan is Laravel's command-line tool. I used it for commands like `serve` (run the server), `migrate` (create tables), `db:seed` (add demo data), `storage:link` (make images public) and `test` (run tests).

**🇱🇰 සිංහලෙන්:** Artisan කියන්නේ Laravel එකේ **terminal assistant** කෙනෙක් වගේ. Commands වලින් වැඩ ගොඩක් කරගන්න පුළුවන්:
| Command | කරන දේ |
|---|---|
| `php artisan serve` | Server එක start කරනවා |
| `php artisan migrate` | Database tables හදනවා |
| `php artisan db:seed --class=DemoSeeder` | Demo users (Kamal, Nimali) සහ listings දානවා |
| `php artisan storage:link` | Upload කරපු images browser එකට පේන්න link එකක් හදනවා |
| `php artisan test` | Automated tests 35 run කරනවා |
| `php artisan route:list` | Routes ඔක්කොම පෙන්නනවා |

### Q23. What is the `.env` file?
**Answer:** The `.env` file stores environment settings such as the database name, username, password and the application key. It contains sensitive information, so it is not uploaded to GitHub or included in the submission.

📂 `.env` → `DB_DATABASE=real_estate`

**🇱🇰 සිංහලෙන්:** `.env` (environment) file එක කියන්නේ project එකේ **settings සහ රහස් තියෙන file එක**. Database එකේ නම, username, password, `APP_KEY` (encryption key එක), `APP_DEBUG` වගේ දේවල් තියෙන්නේ මෙතන. හැම computer එකකටම වෙනම settings තියෙන්න පුළුවන් (ඔයාගේ PC එකේ DB password එක හිස්, server එකක නම් වෙනස්). **Passwords වගේ රහස් තියෙන නිසා** මේක GitHub එකට (`.gitignore` එකෙන්) සහ submission ZIP එකට දාන්නේ නැහැ. ඒ වෙනුවට **`.env.example`** කියලා sample එකක් දෙනවා. අලුත් කෙනෙක් ඒක copy කරලා `.env` හදාගන්නවා.

### Q24. Where are the main files of your project?
**Answer:**
| Part | Location |
|---|---|
| Routes | `routes/web.php` |
| Controller | `app/Http/Controllers/PropertyController.php` |
| Models | `app/Models/User.php`, `app/Models/Property.php` |
| Policy | `app/Policies/PropertyPolicy.php` |
| Migrations | `database/migrations/` |
| Views | `resources/views/properties/` |
| Tests | `tests/Feature/PropertyTest.php` |

**🇱🇰 සිංහලෙන්:** Viva එකේ "Show me where…" කියලා ඇහුවොත් ඉක්මනට open කරන්න මේ list එක කට පාඩම් කරන්න. කෙටියෙන්:
- **`routes/web.php`** = URL එක කාටද යන්නේ කියන map එක
- **`PropertyController.php`** = listings වල ප්‍රධාන logic (create, edit, delete...)
- **`Models/`** = database tables represent කරන classes
- **`PropertyPolicy.php`** = "owner ද?" check එක
- **`migrations/`** = tables හදන code
- **`views/properties/`** = user දකින pages
- **`PropertyTest.php`** = automated tests

💡 VS Code එකේ **`Ctrl + P`** ඔබලා file name එක type කළාම ඉක්මනට open කරන්න පුළුවන්.

### Q25. What happens when a user opens the All Listings page? (step by step)
**Answer:**
1. The browser sends `GET /properties`.
2. The route in `routes/web.php` sends it to `PropertyController@index`, after the `auth` middleware checks the user is logged in.
3. The controller asks the `Property` model for all listings with their owners.
4. The model gets the data from MySQL.
5. The controller passes the data to the `properties/index` Blade view.
6. The view creates the HTML page and the browser shows it.

**🇱🇰 සිංහලෙන්:** "All Listings" click කළාම පිටිපස්සේ වෙන ගමන:
1. Browser එක server එකට **"`/properties` page එක දෙන්න"** කියලා GET request එකක් යවනවා
2. **Route** එක (`web.php`) බලනවා මේ URL එක කාටද කියලා. ඊට කලින් **`auth` middleware** (security guard 💂) "login වෙලාද?" කියලා check කරනවා. නැත්නම් login page එකට යවනවා
3. **Controller** එකේ `index()` method එක **Model** එකෙන් "listings ඔක්කොම, owners ලාගේ නම් එක්කම දෙන්න" කියලා ඉල්ලනවා
4. **Model** එක **MySQL** database එකෙන් data අරගෙන එනවා
5. Controller එක ඒ data **View** එකට (`index.blade.php`) දෙනවා
6. View එක **HTML page** එකක් හදනවා, browser එක ඒක පෙන්නනවා ✅

Viva එකේ අහන්න ගොඩක් ඉඩ තියෙන ප්‍රශ්නයක් මේක 🎯 **Route → Middleware → Controller → Model → View** කියන order එක කට පාඩම් කරන්න. මේක MVC එක ඇත්තටම වැඩ කරන හැටි පෙන්නන හොඳම උදාහරණය.

---
✅ **Part 1 ඉවරයි!** Q1–25 කටින් answer කරන්න පුළුවන් නම් → ➡️ **Part 2 (Medium): Implementation questions**
