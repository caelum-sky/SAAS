# VulcanizingPro SaaS — Complete Setup Guide
# Laravel + Blade + Tailwind CSS

---

## PREREQUISITES

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL 8.0+
- A Gmail account (for email verification)

---

## STEP 1 — Create Laravel Project

```bash
composer create-project laravel/laravel vulcanizing-saas
cd vulcanizing-saas
```

---

## STEP 2 — Install All Dependencies

```bash
# Core packages
composer require laravel/breeze barryvdh/laravel-dompdf spatie/laravel-permission

# Install Breeze with Blade (auth scaffolding)
php artisan breeze:install blade

# Frontend
npm install
npm run build

# Publish DomPDF config
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

---

## STEP 3 — Configure .env

```env
APP_NAME="VulcanizingPro"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vulcanizing_saas
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="VulcanizingPro"
```

---

## STEP 4 — Create the Database

```sql
CREATE DATABASE vulcanizing_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

## STEP 5 — Run Migrations

```bash
php artisan migrate
```

---

## STEP 6 — Seed Default Data

```bash
php artisan db:seed
```

---

## STEP 7 — Start the Server

```bash
php artisan serve
# Visit: http://localhost:8000
```

---

## FEATURES INCLUDED

- ✅ Email verification on registration
- ✅ Shop registration & management
- ✅ Service catalog (tire, mechanic, diagnostic)
- ✅ Equipment & tool inventory
- ✅ Customer management
- ✅ Booking system with status tracking
- ✅ Home service requests with radius
- ✅ Invoice/receipt generation (HTML + PDF download)
- ✅ Full breakdown: services, parts, labor, tax
- ✅ Dashboard with analytics
