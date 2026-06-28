# Sales Inventory System

Sales Inventory System for managing products, customers, purchases, sales transactions, and profit reports.

## Features

* Login and user management.
* Dashboard summary.
* Product CRUD with unique product code and stock validation.
* Customer CRUD with unique customer code and complete address data.
* Purchase module to increase product stock.
* Sales transaction with automatic invoice number.
* Product stock is reduced after sales transaction.
* Tiered discount calculation.
* Invoice detail and print page.
* Profit report.

## Tech Stack
* PHP 8.3+
* Laravel 12
* MySQL
* Bootstrap 5
* Bootstrap Icons
* SweetAlert2
* jQuery DataTables
* Blade

## Installation
Clone the repository:
```bash
git clone <repository-url>
```

Install dependencies:
```bash
composer install
```

Copy environment file and generate app key:
```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` database configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sales_inventory_system
DB_USERNAME=root
DB_PASSWORD=
```

Run migration and seeder:

```bash
php artisan migrate --seed
```

## Default Login
Email: admin@example.com
Password: password


## Business Rules
* Product code and customer code must be unique.
* Product code and customer code only allow alphanumeric characters.
* Product cannot be deleted if already used in a transaction or purchase.
* Customer cannot be deleted if already used in a transaction.
* Purchase increases product stock.
* Sales transaction decreases product stock.
* Quantity cannot be greater than available stock.
* Invoice number is generated automatically using `INV/YYMM/0001` format.
* Invoice number resets every month.
* Transaction saves customer and product snapshot data.
* Product price is taken from master data, but can be changed in transaction form.
* Discounts are calculated in tiers: `disc_1`, then `disc_2`, then `disc_3`.
* Backend validation and calculation are used as the main source of truth.

## Author

Eustacia Sharleen Audi