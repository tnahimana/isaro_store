# Isaro Store — Multi-Store Inventory & POS Management System

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?style=flat-square&logo=bootstrap&logoColor=white)

Full-stack **Laravel** web application for managing multi-store retail operations, inventory stock levels, point-of-sale transactions, customer credit/loans, and staff roles.

## Key Features

- **Role-Based Access Control:** Separate workflows and permissions for administrators, store managers, and employees (`roles`, `managers`, `employees`, `admins`).
- **Multi-Store & Staff Assignment:** Create and manage stores and assign/unassign managers and employees per branch.
- **Inventory & Stock Control:** Track product stock, handle restock adjustments (`stock-update`, `increasestock`), and monitor inventory availability.
- **Point of Sale (POS) & Discounts:** Process sales, adjust item quantities, apply discounts, and confirm completed transactions.
- **Customer Credit & Loan Tracking:** Record customer credit sales, track balances, and confirm loan repayments (`customerloan`, `payloan`, `paymentconfirm`).
- **User Activity Auditing:** Integrated activity tracking via `laravel-user-activity` and interactive alerts via SweetAlert.

## Tech Stack

- **Backend:** PHP, Laravel 8, Laravel Sanctum, Eloquent ORM
- **Frontend:** Blade Templates, Bootstrap, JavaScript, Laravel Mix
- **Database:** MySQL (`stock_management.sql` schema included)

## Local Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure DB credentials in .env, then import stock_management.sql or run migrations:
php artisan migrate
npm install && npm run dev
php artisan serve
```
