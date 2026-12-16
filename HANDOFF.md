# HANDOFF.md

## (a) Project Goal
Convert the existing static portfolio website into a dynamic PHP Laravel application while preserving the exact existing frontend HTML/CSS/JS design and visual appearance, moving all portfolio content into a MySQL database with a secure admin panel and contact handling.

## (b) Tech Stack & Versions
- **Backend:** PHP `8.5.7` (CLI), Composer `2.10.1`, Laravel Framework `13.47.0` (`laravel/laravel` `v13.11.0`)
- **Database:** MySQL (configured in `.env` and `.env.example`, `DB_DATABASE=myportfolio`)
- **Frontend:** Blade templates, Bootstrap `5.3.8` (CSS CDN), Bootstrap Icons `1.13.1` (CDN), AOS `2.3.1` (CDN), Google Fonts (`Bebas Neue`, `DM Mono`, `Inter`, `Manrope`), custom CSS (`public/css/style.css`, `public/css/responsive.css`), vanilla JS (`public/js/app.js`)

## (c) What Is DONE
- **Step 1 (Repository Analysis & Plan):**
  - Analyzed `index.html`, `css/style.css`, `css/responsive.css`, `js/app.js`, and `image/`.
  - Documented all sections, dynamic fields, proposed 8-table MySQL schema, routes, and folder structure.
- **Step 2 (Laravel Setup & Blade Split):**
  - Installed fresh Laravel `13.47.0` (`laravel/laravel v13.11.0`) into repo root with generated `APP_KEY`.
  - Configured `.env` and `.env.example` for MySQL and moved static assets into `public/` (`public/css/`, `public/js/`, `public/image/`).
  - Created Blade layout & section partials (`resources/views/layouts/app.blade.php`, `resources/views/pages/home.blade.php`, `resources/views/partials/*.blade.php`).
- **Step 3 (Migrations, Models & Seeders):**
  - Added `config/portfolio.php` and `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` in `.env` / `.env.example`.
  - Created migrations, Eloquent models (`SiteSetting`, `Skill`, `Project`, `Expertise`, `Testimonial`, `SocialLink`, `ContactMessage`, `User`), `MediaUrl`, `HasActiveOrdering`, and idempotent seeders (`AdminUserSeeder`, `PortfolioContentSeeder`, `DatabaseSeeder`).
- **Step 4 (Database-Driven Public Site):**
  - `HomeController@index` (`home`) loads `SiteSetting::current()` and ordered active `Skill`, `Project`, `Expertise`, `Testimonial`, and `SocialLink` collections.
  - All partials escape output with `{{ }}` (`about_headline_primary`/`muted` use `{!! nl2br(e(...)) !!}`). Empty-table fallbacks verified.
- **Step 5 (Contact Form Wired to Laravel):**
  - `POST /contact` (`contact.store`) with `StoreContactMessageRequest`, CSRF (`@csrf` + `X-CSRF-TOKEN`), honeypot `website`, `throttle:contact` (5/min per IP), `contact_messages` persistence, and `#formStatus` feedback in `public/js/app.js`.
- **Step 6a (Admin Authentication & Protected Shell):**
  - `admin` middleware group (`Authenticate::class`) in `bootstrap/app.php`, `throttle:login` (5/min per `email|IP`), `LoginController` (session regeneration on login, invalidation on logout, no register/reset routes), `auth/login.blade.php`, `admin/layout.blade.php`, and `admin/dashboard.blade.php`.
- **Step 6b (Admin Content Management CRUD):**
  - Created `HandlesOrderingAndToggle` trait, FormRequests, Controllers, and CRUD views for `admin.settings.*`, `admin.projects.*`, `admin.expertises.*`, `admin.skills.*`, `admin.testimonials.*`, and `admin.social-links.*`.
- **Step 6c (Messages Inbox, Mail Notification, Secure Uploads & Resume Download):**
  - Created `app/Services/FileUploadService.php` (strict MIME + extension + size checks: images `jpg,jpeg,png,webp` max 2 MB; resume `pdf` max 5 MB; random 32-char filenames on `public` disk; automatic old-file deletion on replace/delete while protecting seeded `image/...` defaults). Removed temporary `SimpleUpload`.
  - Updated `UpdateSiteSettingRequest`, `ProjectRequest`, `TestimonialRequest`, `SiteSettingController`, `ProjectController`, and `TestimonialController` to use `FileUploadService`.
  - Created `app/Http/Controllers/Admin/ContactMessageController.php` (`admin.messages.index` newest-first + Bootstrap 5 pagination + unread highlight, `admin.messages.show` auto-marks read, `admin.messages.toggle-read`, `admin.messages.destroy`) and views (`resources/views/admin/messages/index.blade.php`, `show.blade.php`).
  - Added live `$unreadMessagesCount` View Composer in `AppServiceProvider` + unread badge in `admin/layout.blade.php` sidebar + "Latest 5 Messages" box in `DashboardController` / `admin/dashboard.blade.php`.
  - Created `app/Mail/NewContactMessageMail.php` + `resources/views/emails/contact-message.blade.php`, wired in `ContactController@store` (uses `.env` `MAIL_MAILER=log` by default, SMTP-ready).
  - Created `app/Http/Controllers/ResumeController.php` (`GET /resume` -> `resume.download`), added PDF upload + remove option in `admin/settings/edit.blade.php`, updated `SiteSetting::defaults()` (`resume_path => null`) and `SiteSetting::hasResume()`, and updated `resources/views/partials/contact.blade.php` to use `route('resume.download')` (replacing the placeholder PNG link).
  - Fixed nullable `image_alt` undefined array key in `ProjectController`.
  - Verified mail sending, inbox list/auto-read/toggle/delete, SVG & fake-PDF rejection, real PNG random-name upload/replace/delete cleanup, and PDF resume upload & `200 application/pdf` download.

## (d) What Is PENDING (In Order)
1. **Step 7 (Final Testing & Hardening):** End-to-end verification, security review, and cleanup (if requested by user).

## (e) Exact File / Task Currently In Progress
- **Status:** Step 6c complete. Waiting for **Step 7** (or final review) prompt from the user.
- **Last edited files:** `HANDOFF.md`, `app/Services/FileUploadService.php`, `app/Mail/NewContactMessageMail.php`, `app/Http/Controllers/ResumeController.php`, `app/Http/Controllers/Admin/ContactMessageController.php`, `app/Http/Controllers/Admin/{DashboardController,SiteSettingController,ProjectController,TestimonialController}.php`, `app/Http/Controllers/ContactController.php`, `app/Http/Requests/Admin/{UpdateSiteSettingRequest,ProjectRequest,TestimonialRequest}.php`, `app/Models/SiteSetting.php`, `app/Providers/AppServiceProvider.php`, `routes/web.php`, `resources/views/emails/contact-message.blade.php`, `resources/views/partials/contact.blade.php`, `resources/views/admin/{layout,dashboard}.blade.php`, `resources/views/admin/messages/{index,show}.blade.php`, `resources/views/admin/settings/edit.blade.php`, `resources/views/admin/{projects,testimonials}/_form.blade.php`.

## (f) Key Decisions
- **Design Rule (Rule 4):** Keep existing public HTML/CSS/JS design unchanged (`public/css/style.css` and `public/css/responsive.css` untouched).
- **Security Baseline (Rule 5):** CSRF protection, FormRequest validation, honeypot (`website`), rate limiting on contact (`5/min` per IP) and login (`5/min` per `email|IP`), session regeneration on login, session invalidation on logout, `Hash::make` password hashing, XSS escaping (`{{ ... }}`), strict MIME + extension + size upload validation with random filenames and cleanup.
- **Resume Link Rule:** `partials/contact.blade.php` displays the `resume` link (`route('resume.download')`) only when a real `.pdf` exists on `public` storage (`$setting->hasResume()`).
- **Mail Notification:** Sent via `NewContactMessageMail` using `MAIL_MAILER=log` by default (configurable to SMTP in `.env`), wrapped in `try/catch` so mail transport issues never drop saved DB messages.

## (g) How To Run The Project
1. Start MySQL locally (XAMPP / Laragon / MySQL Server) and create the database:
   ```sql
   CREATE DATABASE myportfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
2. Update `.env` with your MySQL credentials (`DB_DATABASE=myportfolio`, `DB_USERNAME=root`, `DB_PASSWORD=`), `ADMIN_EMAIL` / `ADMIN_PASSWORD`, and optional SMTP settings (`MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`).
3. Run migrations and seeders:
   ```powershell
   php artisan migrate --seed
   ```
   *(If you already seeded in Step 3, run `php artisan db:seed --class=PortfolioContentSeeder` to clear the old placeholder `resume_path` in `site_settings`.)*
4. Create the storage symlink (run in your normal Windows terminal; if `Access is denied`, enable Windows Developer Mode or run `cmd /c mklink /J public\storage storage\app\public`):
   ```powershell
   php artisan storage:link
   ```
5. Start the development server:
   ```powershell
   php artisan serve
   ```
6. Public site: `http://127.0.0.1:8000` | Admin login: `http://127.0.0.1:8000/login`

## (h) Known Bugs
- **Storage symlink in sandbox:** `php artisan storage:link` printed `Access is denied` inside the sandbox (`public/storage` does not exist yet), so the user must run `php artisan storage:link` (or `cmd /c mklink /J public\storage storage\app\public`) locally before viewing uploaded images in the browser.
- **Minor Drawer Social Order Difference:** Mobile drawer social links render in `sort_order` (`LinkedIn`, `Instagram`, `Behance`) instead of the original hardcoded `Instagram`, `Behance`, `LinkedIn` order.
- **PHPUnit on Windows double-space path:** Running `php artisan test` / `php vendor/bin/phpunit` directly inside `C:\Users\ATAUR  RAHMAN\...` fails with `Cannot open bootstrap script ".../vendor/autoload.php"` due to the double space in the Windows user folder name (`ATAUR  RAHMAN`). Workaround: `subst P: "C:\Users\ATAUR  RAHMAN\Desktop\all\myportfolio"` and run tests from `P:\`.
