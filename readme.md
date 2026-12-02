# BloodBank — Blood Bank & Voluntary Donor Directory

A modern, mobile-first **Blood Bank Management System** and **Voluntary Blood Donor Directory** built with **Laravel 13**, **PHP 8.3+**, and **Bootstrap 5.3** (with bilingual Bengali & English public guidance).

---

## Tech Stack

- **PHP:** `^8.3` (verified on PHP `8.3.32`)
- **Framework:** Laravel `13.x` (`v13.45.0`)
- **Frontend & Dashboard UI:** Bootstrap `5.3.3`, Font Awesome `6.5.2`, `Plus Jakarta Sans` + `Hind Siliguri` fonts, Vanilla JS (`dashboard.js`), Quill `2.0.3` rich text editor
- **Image Processing:** Intervention Image `4.x` (`gd` / `imagick` driver with graceful fallback)
- **Database:** SQLite (zero-setup default), MySQL / MariaDB, or PostgreSQL
- **Testing:** PHPUnit `12.x` (`v12.5.45`)

---

## Key Features

### Public Portal
- **Live Blood Group Inventory:** Real-time counts of available donors across all 8 blood groups (`A+`, `A-`, `B+`, `B-`, `AB+`, `AB-`, `O+`, `O-`) with one-click filtering.
- **Smart Donor Directory (`/donors`):**
  - Search by area/location, donor name, phone number, or blood group (`A+`, `o-`, `AB negative`, `Aplus`, etc.).
  - Filter by blood group, availability status (`available` / `unavailable`), and **90+ day donation eligibility**.
  - Direct tap-to-call (`tel:`), email (`mailto:`), and validated Facebook profile links.
- **Educational Bengali Guide & User Manual (`/`, `/manual`):** Eligibility guidelines, donation benefits, and usage instructions.
- **Awareness Blog (`/blog`):** Paginated health articles with search and validated reader comments.
- **Emergency Blood Request / Contact Form (`/contact-us`):** Stores requests (including optional needed blood group) directly into the admin inbox.

### Authenticated Dashboard (`/admin/home`)
- **Unified Modern Workspace:** Responsive Bootstrap 5.3 dashboard with desktop sidebar and mobile offcanvas drawer (zero jQuery/AdminLTE legacy overhead).
- **Role & Ownership Isolation (`ProfilePolicy`):**
  - **Simple Users (Donors):** Can register directly (`/register`) and manage only their own donor profiles (create, update, soft-delete, restore, permanently delete).
  - **Administrators:** Manage all donor profiles, blog articles, contact inbox messages (with live unread counter), users, and roles.
- **Security & Validation:**
  - Typed PHP 8.3 backed enums (`BloodGroup`, `DonorStatus`, `UserRole`).
  - Strict calendar date parsing (`Profile::parseStrictDate`) rejecting invalid or future `last_donation` dates.
  - HTML/XSS sanitization (`HtmlSanitizer`) for Quill rich text and external Facebook URLs.
  - Built-in rate limiting on login, registration, password reset, contact submissions, and blog comments.
  - Image upload validation, automatic resizing (`scaleDown`), square thumbnails (`cover(160, 160)`), and automatic file cleanup on replacement or permanent deletion.
  - Guardrails against deleting your own active admin account or built-in system roles.

---

## Quick Start (Local Development)

### 1. Clone and install dependencies
```bash
git clone https://github.com/MinhazulKabir/BloodBank.git BloodBank
cd BloodBank
composer install
```

### 2. Configure environment
SQLite is pre-configured for zero-setup local development.
```bash
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
```
> **Using MySQL / MariaDB instead?** Update `DB_CONNECTION=mysql` and your `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` values in `.env`.

### 3. Run migrations & seed demo data
```bash
php artisan migrate --seed
```

### 4. Start the local server
```bash
php artisan serve
```
Open `http://127.0.0.1:8000` in your browser.

---

## Default Seeded Accounts

| Role | Email | Password | Capabilities |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@admin.com` | `password` | Full access (Donors, Blogs, Messages, Users, Roles) |
| **Administrator** | `kabir110409@acc.edu.bd` | `password` | Full access |
| **Demo Donor (Simple User)** | `donor@bloodbank.test` | `password` | Manage own donor profile(s) only |

New donors can also self-register at `http://127.0.0.1:8000/register`.

---

## Project Architecture

```text
app/
├── Enums/
│   ├── BloodGroup.php              # Backed enum (Aplus..Ominus) + search normalization
│   ├── DonorStatus.php             # Backed enum (available / unavailable)
│   └── UserRole.php                # Backed int enum (Admin = 1, User = 2)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── BlogController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── MessageController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── RoleController.php
│   │   │   └── UserController.php
│   │   ├── Auth/
│   │   │   ├── ChangePasswordController.php
│   │   │   ├── ForgotPasswordController.php
│   │   │   ├── LoginController.php
│   │   │   ├── RegisterController.php
│   │   │   └── ResetPasswordController.php
│   │   ├── BlogController.php
│   │   ├── DonorController.php
│   │   ├── HomeController.php
│   │   └── PageController.php
│   └── Requests/                   # FormRequest validation + SoftDelete uniqueness rules
├── Models/                         # Laravel 13 Eloquent models (#[Fillable], #[Scope], casts())
├── Policies/
│   └── ProfilePolicy.php           # Ownership & admin authorization for donor profiles
├── Providers/
│   └── AppServiceProvider.php      # Gates, rate limiters, Bootstrap 5 pagination, unread badge composer
├── Services/
│   └── ImageUploadService.php      # Intervention Image v4 upload, resize, thumbnail, cleanup
└── Support/
    └── HtmlSanitizer.php           # DOM-based HTML & URL sanitizer
```

---

## Main Routes Reference

| Area | Route | Controller | Notes |
| :--- | :--- | :--- | :--- |
| Public Home | `GET /` | `HomeController@index` | Live blood inventory, featured donors, recent posts |
| Donors Directory | `GET /donors` (`GET /donar` alias) | `DonorController@index` | Search, blood group, status, and 90-day eligibility filters |
| Donor Profile | `GET /donors/{id}` (`GET /donar/{id}` alias) | `DonorController@show` | Public contact card & 90-day recovery indicator |
| Awareness Blog | `GET /blog`, `GET /blog/{id}` | `BlogController@index`, `show` | Article listing, search, and comments |
| Blog Comment | `POST /blog/{id}/comments` | `BlogController@storeComment` | Rate-limited (`public-forms`) |
| Static Pages | `GET /manual` (`/manuel`), `/about-us`, `/contact-us` | `PageController` | `POST /contact-us` rate-limited |
| Auth | `/login`, `/register`, `/logout`, `/change_password`, `/password/reset` | `Auth\*` | Native Laravel 13 session & password broker auth |
| Dashboard | `GET /admin/home` | `Admin\DashboardController@index` | Role-aware KPIs & quick actions |
| Donor Profiles | `/admin/profiles`, `profiles_mass_destroy`, `profiles_restore/{id}`, `profiles_perma_del/{id}` | `Admin\ProfileController` | Authorized via `ProfilePolicy` |
| Admin Modules | `/admin/blogs`, `/admin/messages`, `/admin/users`, `/admin/roles` | `Admin\*` | Protected by `can:admin` middleware |
| Health Check | `GET /up` | Laravel built-in | Application uptime endpoint |

---

## Running Tests

The project uses an isolated SQLite `:memory:` database configured in `phpunit.xml`:

```bash
php artisan test
```

Current test coverage includes:
- `tests/Unit/BloodBankHelpersTest.php`: Enum formatting/search normalization, HTML XSS sanitization (including Bengali UTF-8 preservation) & URL normalization, and strict calendar date parsing.
- `tests/Feature/BloodBankEndToEndTest.php`: Public & error pages, donor search/eligibility filters, auth flows, profile ownership isolation, admin CRUD/trash/restore/force-delete with Intervention Image v4 file cleanup, system role & self-delete guards, blog comments, and contact messages.

---

## Author & Maintainer

- **Minhazul Kabir** — CSE, Shahjalal University of Science and Technology (SUST)
- Email: `kabir110409@acc.edu.bd`
- GitHub: [https://github.com/MinhazulKabir](https://github.com/MinhazulKabir)
- License: MIT
