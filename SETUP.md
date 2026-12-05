# SETUP — Run the Real Estate Listing project on a new computer

This guide is for a **fresh Windows 10/11 laptop**. Follow the steps in order.
Estimated time: 20–40 minutes (mostly downloads).

**Project:** Laravel 12 + Laravel Breeze (Blade) + Tailwind/Vite + MySQL/MariaDB
**Repository:** https://github.com/AsiriZenith/real-estate-listing

---

## 1. Requirements checklist

| # | Tool | Minimum version | Needed for |
|---|---|---|---|
| 1 | **Git** | any recent | downloading (cloning) the project |
| 2 | **PHP** | **8.2 or newer** (8.4 recommended) | running Laravel |
| 3 | **Composer** | 2.x | installing PHP packages (`vendor/`) |
| 4 | **Node.js + npm** | Node **18+** (22 LTS recommended) | building CSS/JS (Vite + Tailwind) |
| 5 | **MySQL or MariaDB** | MySQL 8 / MariaDB 10.4+ | the database (XAMPP is the easiest way) |
| 6 | A browser | Chrome / Edge / Firefox | using the website |

### Required PHP extensions
`pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`, `curl`, `xml`, `ctype`, `tokenizer`, `dom`
(+ `pdo_sqlite` only if you want to run the automated tests).

---

## 2. Check what is already installed

Open **PowerShell** (or Command Prompt) and run each line:

```powershell
git --version
php -v
composer -V
node -v
npm -v
```

- If a command prints a version → that tool is installed ✅ (check it meets the minimum version above).
- If it prints **"is not recognized..."** → install it using section 3.

Check the PHP extensions (after PHP is installed):

```powershell
php -m
```
Every extension in the list above must appear in the output.

> ⚠️ Windows console tip: if you click inside a terminal window while a command is running, the title shows **"Select"** and the command **pauses**. Press `Esc` or `Enter` to continue.

---

## 3. Install the missing tools

### 3.1 Git
Download from **https://git-scm.com/download/win** → install with default options.

### 3.2 PHP + Composer (one command — recommended)
Open **PowerShell as Administrator** and run (official Laravel installer, php.new):

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.4'))
```

- Do **not** click inside the window while it runs (see the tip above).
- When it finishes, **close ALL terminal windows** and open a new one, then check `php -v` and `composer -V`.
- If `php` is still "not recognized", add PHP to your PATH manually:
  ```powershell
  [Environment]::SetEnvironmentVariable("Path", [Environment]::GetEnvironmentVariable("Path","User") + ";$env:USERPROFILE\.config\herd-lite\bin", "User")
  ```
  Close all terminals again and re-check.

### 3.3 Node.js
Download the **LTS** version from **https://nodejs.org** → install with default options → reopen the terminal → `node -v`.

### 3.4 MySQL / MariaDB (via XAMPP)
1. Download XAMPP for Windows from **https://www.apachefriends.org**.
2. During installation, select only **MySQL** and **phpMyAdmin**. **Untick Tomcat** (it needs Java — not required here). Apache is optional.
3. Install to `C:\xampp`.
4. Open **XAMPP Control Panel** → **MySQL → Start** (it must turn green).
5. Default login: user **`root`**, password **empty**.

Check MySQL works:
```powershell
C:\xampp\mysql\bin\mysql -u root -e "SELECT VERSION();"
```

> If MySQL says **"Port 3306 in use"**, another MySQL is already running on the laptop. Either use that one (you need its root password) or stop it from Windows **Services**.

---

## 4. Download and set up the project

### 4.1 Clone the repository
```powershell
cd D:\              # or any folder you like
git clone https://github.com/AsiriZenith/real-estate-listing.git
cd real-estate-listing
```
> If the repository is **private**, the owner must add you as a collaborator on GitHub first. Git will open a browser window to sign in.

### 4.2 Install dependencies
```powershell
composer install
npm install
npm run build
```

### 4.3 Create the `.env` file
```powershell
copy .env.example .env
php artisan key:generate
```

Open `.env` in a text editor (VS Code / Notepad) and set these lines.
Remove the `#` at the start of the `DB_` lines:

```env
APP_NAME="Real Estate Listings"
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=real_estate
DB_USERNAME=root
DB_PASSWORD=

FILESYSTEM_DISK=public
```
(If your MySQL root user has a password, put it after `DB_PASSWORD=`.)

### 4.4 Create the database and tables
```powershell
C:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE IF NOT EXISTS real_estate CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
php artisan migrate
php artisan storage:link
```

### 4.5 (Optional) Add demo users and listings
```powershell
php artisan db:seed --class=DemoSeeder
```

| Demo user | Email | Password |
|---|---|---|
| Kamal Perera | `kamal@example.com` | `Password@123` |
| Nimali Silva | `nimali@example.com` | `Password@123` |

---

## 5. Run the project

```powershell
php artisan serve
```

Open **http://127.0.0.1:8000** in the browser.
- Not logged in → you are sent to the **Login** page. Use a demo user, or click **Register**.
- Keep this terminal open while using the site. Stop the server with `Ctrl + C`.
- MySQL (XAMPP) must be running. After restarting the laptop, start MySQL again in the XAMPP Control Panel.

| Service | Port |
|---|---|
| Laravel app | **8000** (change with `php artisan serve --port=8080`) |
| MySQL / MariaDB | **3306** |

---

## 6. (Optional) Run the automated tests
```powershell
php artisan test
```
Expected: all tests pass. Tests use an in-memory SQLite database, so they **do not** change the MySQL data (`pdo_sqlite` extension required).

---

## 7. Troubleshooting

| Problem | Fix |
|---|---|
| `'php' / 'composer' is not recognized` | Close **all** terminal windows and reopen. Otherwise add PHP to PATH (section 3.2). |
| `could not find driver` | The `pdo_mysql` PHP extension is missing — check `php -m`. |
| `SQLSTATE[HY000] [2002] No connection could be made` | MySQL is not running → start it in XAMPP. Check `DB_HOST`/`DB_PORT` in `.env`. |
| `SQLSTATE[HY000] [1045] Access denied for user 'root'` | Wrong `DB_PASSWORD` in `.env`. |
| `Unknown database 'real_estate'` | Run the `CREATE DATABASE` command in section 4.4. |
| `No application encryption key has been specified` | Run `php artisan key:generate`. |
| `Vite manifest not found` / page has no styling | Run `npm run build`, then refresh with `Ctrl + F5`. |
| Property images not showing | Run `php artisan storage:link`. Open the site with the same address as `APP_URL`. |
| `419 Page Expired` after submitting a form | The page was open too long — refresh it and submit again. |
| Port 8000 already in use | `php artisan serve --port=8080` and open http://127.0.0.1:8080 |
| Config changes in `.env` not applied | `php artisan config:clear` |
| Terminal seems frozen during install | Window title shows "Select" → press `Esc`. |

---

## 8. Quick command summary (after the first setup)
```powershell
cd D:\real-estate-listing
php artisan serve
# open http://127.0.0.1:8000
```
