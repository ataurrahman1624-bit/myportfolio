# Ataur Rahman — Dynamic Portfolio (Laravel 13)

Dynamic PHP Laravel portfolio application converted from a static HTML/CSS/JS site while preserving the original frontend design and visual appearance.

## Features
- **Database-Driven Public Site (`/`):** Hero, Skills Marquee, Featured Projects, Areas of Expertise, About Me, Testimonials, Social Links, SEO metadata, and Footer managed from MySQL.
- **Contact Form (`POST /contact`):** CSRF protection, FormRequest validation, anti-spam honeypot (`website`), rate limiting (`5/min` per IP), database persistence (`contact_messages`), AJAX/redirect feedback, and email notifications (`MAIL_MAILER=log` by default, SMTP-ready).
- **Resume PDF Download (`GET /resume`):** Safe download route serving the uploaded PDF from `storage/app/public`.
- **Admin Panel (`/login`, `/admin`):**
  - Session authentication (`Auth::attempt`, session regeneration, logout invalidation) with login rate limiting (`5/min` per email + IP). No public registration or password reset routes.
  - Dashboard with counts and Latest 5 Messages box + sidebar unread badge.
  - Tabbed **Site Settings** editor (SEO & Brand, Hero, Section Headings, About, Contact & Footer + Resume PDF upload).
  - Full CRUD with up/down reordering, active/hidden toggles, and delete confirmations for **Projects**, **Areas of Expertise**, **Skills**, **Testimonials**, and **Social Links**.
  - **Messages Inbox** (newest first, paginated, auto-mark read on open, read/unread toggle, delete).
  - **Secure File Uploads (`FileUploadService`):** Strictly validates `jpg/jpeg/png/webp` (max 2 MB) and `pdf` (max 5 MB) by MIME type and extension, stores with random filenames on the `public` disk, and removes replaced/deleted files.

---

## Local Setup (Windows / macOS / Linux)

### Prerequisites
- PHP `8.3+` (tested on `8.5.7`) with `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`
- Composer `2.x`
- MySQL `8.0+` or MariaDB

### Installation Steps
1. **Clone & install dependencies:**
   ```bash
   git clone https://github.com/ataurrahman1624-bit/myportfolio.git
   cd myportfolio
   composer install
   ```
2. **Create environment file & app key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. **Create the MySQL database:**
   ```sql
   CREATE DATABASE myportfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
4. **Configure `.env`:**
   - Set `DB_DATABASE=myportfolio`, `DB_USERNAME=root`, `DB_PASSWORD=...`
   - Set `ADMIN_NAME`, `ADMIN_EMAIL`, and a strong `ADMIN_PASSWORD`
5. **Run migrations and seed initial portfolio content + admin user:**
   ```bash
   php artisan migrate --seed
   ```
6. **Link public storage (for uploaded images & resume PDF):**
   ```bash
   php artisan storage:link
   ```
   *(On Windows without Developer Mode, if `storage:link` prints `Access is denied`, create a directory junction instead: `cmd /c mklink /J public\storage storage\app\public`)*
7. **Run the local dev server:**
   ```bash
   php artisan serve
   ```
   - Public site: `http://127.0.0.1:8000`
   - Admin login: `http://127.0.0.1:8000/login`

---

## Running Automated Tests
```bash
php artisan test
```
*(Windows note: if the project lives under a folder path containing two consecutive spaces, e.g. `ATAUR  RAHMAN`, PHPUnit 12 fails to resolve `vendor/autoload.php`. Map a temporary drive letter first:)*
```powershell
subst P: "C:\Users\ATAUR  RAHMAN\Desktop\all\myportfolio"
Push-Location P:\
php artisan test
Pop-Location
subst P: /D
```

---

## Production Deployment Guide

> **Critical Security Settings in Production `.env`:**
> - `APP_ENV=production`
> - `APP_DEBUG=false`
> - `APP_URL=https://yourdomain.com`
> - Strong `ADMIN_PASSWORD` and real `MAIL_MAILER=smtp` credentials
> - Never commit `.env` to Git

### Option A: Shared Hosting (cPanel)
1. Upload the project files to a folder **outside** `public_html` (e.g., `/home/username/myportfolio`) and run `composer install --no-dev --optimize-autoloader` (or upload `vendor/` from a clean build if SSH is unavailable).
2. Point your domain's **Document Root** to `/home/username/myportfolio/public`.
   - *(If your host forces `public_html` as the root: move the contents of `myportfolio/public/` into `public_html/`, and update `public_html/index.php` paths from `../vendor/autoload.php` and `../bootstrap/app.php` to `../myportfolio/vendor/autoload.php` and `../myportfolio/bootstrap/app.php`.)*
3. Copy `.env.example` to `.env`, set production MySQL + SMTP + `APP_ENV=production` + `APP_DEBUG=false`, and generate `APP_KEY` (`php artisan key:generate`).
4. Run migrations & seeders:
   ```bash
   php artisan migrate --seed --force
   ```
5. Create the storage symlink (`php artisan storage:link` via cPanel Terminal, or symlink `public_html/storage` -> `/home/username/myportfolio/storage/app/public`).
6. Warm Laravel caches:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

### Option B: VPS (Ubuntu + Nginx + PHP-FPM + MySQL)
1. Clone into `/var/www/myportfolio`, install PHP dependencies (`composer install --no-dev --optimize-autoloader`), and set ownership (`sudo chown -R www-data:www-data storage bootstrap/cache`).
2. Configure `.env` (`APP_ENV=production`, `APP_DEBUG=false`, MySQL, SMTP), generate key (`php artisan key:generate`), run `php artisan migrate --seed --force`, and `php artisan storage:link`.
3. Configure Nginx `root /var/www/myportfolio/public;` with `try_files $uri $uri/ /index.php?$query_string;`, enable HTTPS with Certbot (`sudo certbot --nginx`), and run:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
