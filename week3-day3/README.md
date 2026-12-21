# Laravel MVC Architecture & CRUD

## Project Overview
A simple Product Management application built using Laravel 12 to understand MVC Architecture and CRUD operations.

## Technologies Used
- PHP
- Laravel 12
- SQLite
- Blade Templates
- HTML

## MVC Architecture

- **Model:** Handles database operations.
- **View:** Displays the user interface using Blade.
- **Controller:** Handles requests and coordinates Model and View.

## Features
- Create products
- View all products
- View individual product details
- Edit products
- Delete products
- Product and Category relationship (One-to-Many)

## Project Structure
- `app/Models/` – Product and Category models
- `app/Http/Controllers/` – ProductController
- `resources/views/products/` – Blade views
- `routes/web.php` – Application routes
- `database/migrations/` – Database structure
- `docs/` – MVC architecture diagram

## How to Run

```bash
composer install
php artisan migrate
php artisan serve
```

Open `http://127.0.0.1:8000/products` in your browser.

## MVC Diagram
See `docs/mvc-diagram.png`.
