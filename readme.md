## Laravel Blood Bank Management System

* **PHP:** `^8.2` (verified on PHP 8.3.32)
* **Framework:** Laravel 12
* **Frontend:** Bootstrap 5.3 + Responsive Mobile-First UI (`Hind Siliguri` + `Plus Jakarta Sans`)
* **Dashboard:** AdminLTE + Responsive DataTables + Quill Rich Text Editor

### Quick Start (Local Development)

1. Clone the repository and enter the project directory:
   ```bash
   git clone https://github.com/MinhazulKabir/BloodBank.git BloodBank
   cd BloodBank
   ```
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Copy environment configuration and generate app key (SQLite is pre-configured for zero-setup local run; switch `DB_CONNECTION=mysql` in `.env` for MySQL/MariaDB):
   ```bash
   cp .env.example .env
   php artisan key:generate
   touch database/database.sqlite
   ```
4. Run database migrations and seed demo roles, users, donor profiles, and blog articles:
   ```bash
   php artisan migrate --seed
   ```
5. Start the application server:
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

### Default Login Credentials

* **Admin:** `http://127.0.0.1:8000/login` — Email: `admin@admin.com`, Password: `password`
* **Demo Donor (Simple User):** Email: `donor@bloodbank.test`, Password: `password`
* **Self-Registration:** New donors can sign up directly at `http://127.0.0.1:8000/register`

### Key Features

* **Mobile-First Responsive Design:** Optimized for phones (`320px+`), tablets, and desktops across public pages, auth forms, and the AdminLTE/DataTables dashboard.
* **Live Available Blood Inventory:** Real-time counts per blood group (`A+` through `O-`) on the Home & Donor Directory pages with one-tap filtering.
* **Smart Donor Search & Filtering:** Search by location, donor name, phone, or blood group (supports both `A+`/`O-` and `Aplus`/`Ominus`), filter by availability, and tap to call/email directly on mobile.
* **Donor Ownership Isolation:** Simple users can only view, edit, and manage their own donor profiles; administrators manage all users, roles, profiles, blog articles, and contact messages.
* **Awareness Blog with Reader Comments & Contact Requests:** Built-in validated blog comments and an emergency blood request / contact inbox in the admin dashboard.
* **Security & Image Handling:** HTML/URL sanitization (`HtmlSanitizer`), validated file uploads (`ImageUploadService`) with automatic resizing and thumbnails, and PHPUnit feature/unit test coverage.
