# Expense System

A web-based expense tracking system built with Laravel & Blade.
Manage your expenses, categories, users and reports in one simple application.

## ✅ Features

* User authentication (register/login/logout)
* CRUD for expense categories
* CRUD for expenses, including date, amount, category, description
* Dashboard with summary of expenses (e.g., by category, by date)
* Responsive UI using Blade templates
* Environment configuration via `.env` (database, mail, etc)
* Unit/feature tests included (via PHPUnit)
* Modern asset pipeline: `package.json`, `vite.config.js`, PostCSS etc
* Clean folder structure following Laravel conventions

## 🧰 Tech Stack

* PHP + Laravel (backend)
* Blade (server-side templates)
* MySQL (or other supported DB)
* JavaScript + CSS (front-end)
* PHPUnit (testing)
* Vite, PostCSS for build tooling
* Git for version control

## 🚀 Getting Started / Setup

Follow these steps to get the project up and running locally:

1. **Clone the repository**

   ```bash
   git clone https://github.com/mimranlahoori/expense_system.git
   cd expense_system
   ```

2. **Install dependencies**

   ```bash
   composer install
   npm install
   ```

3. **Environment setup**

   * Copy the example environment file

     ```bash
     cp .env.example .env
     ```
   * Open `.env` and set your database credentials, app URL, mail settings, etc.
   * Generate the application key:

     ```bash
     php artisan key:generate
     ```

4. **Database migration & seeding**

   ```bash
   php artisan migrate
   # optionally seed default data if you have seeds
   php artisan db:seed
   ```

5. **Build assets**

   ```bash
   npm run dev   # for local development
   # or
   npm run build # for production build
   ```

6. **Serve the application**

   ```bash
   php artisan serve
   ```

   Then open your browser at `http://127.0.0.1:8000` (or whatever URL you set in `.env`).

7. **Running tests**

   ```bash
   ./vendor/bin/phpunit
   ```

   Make sure your test database is configured in `.env.testing` if required.

## 🔧 Configuration

* `.env` – configure **DB_CONNECTION**, **DB_HOST**, **DB_PORT**, **DB_DATABASE**, **DB_USERNAME**, **DB_PASSWORD**
* Mail settings (MAIL_HOST, MAIL_PORT, etc) if you implement email notifications
* Assets and front-end build settings via `vite.config.js`, `package.json`
* You can change the default locale/timezone in `config/app.php` if required

## 📁 Folder Structure

* `app/` – application logic (Models, Controllers, etc)
* `bootstrap/` – bootstrapping files
* `config/` – configuration files
* `database/` – migrations, seeders, factories
* `public/` – publicly accessible assets
* `resources/` – views (Blade templates), front-end assets
* `routes/` – web routes and API routes
* `storage/` – logs, compiled views, file uploads
* `tests/` – automated tests
* `vendor/` – composer dependencies

## 🎯 Future Improvements

* Add role-based access control (e.g., admin vs regular user)
* Add advanced reporting (charts, exports to CSV/PDF)
* Support recurring expenses / automatic reminders
* Add API endpoints (REST or GraphQL) for mobile app integration
* Add file attachments (receipts) for each expense
* Internationalization (multi-language) support

## 📄 License

This project is licensed under the MIT License — see the [LICENSE](LICENSE) file for details.

---

Thanks for checking out this project! If you find any bugs or have feature requests, feel free to open an issue or contribute via a pull request.

— Mimran Lahoori
2025

---
