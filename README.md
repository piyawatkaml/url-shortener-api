# URL Shortener API (Backend)

API handles:
- Authentication
- URL creation
- URL redirection
- Role-based access control

---

## Tech Stack
- PHP 8+
- Laravel
- MySQL
- Laravel Sanctum

---

## Requirements
- PHP >= 8.1
- Composer
- MySQL

---

## Installation Steps
Install Dependencies (command)
- composer install

Database Setup (Create Database) (command)
- CREATE DATABASE url_shortener

Configure .env

- DB_CONNECTION=mysql
- DB_HOST=127.0.0.1
- DB_PORT=3306
- DB_DATABASE=url_shortener
- DB_USERNAME=root
- DB_PASSWORD=

Run Migration (command)
- php artisan migrate

Seed Admin User (command)
- php artisan db:seed --class=AdminUserSeeder

Admin account
Email: admin@gmail.com
Password: P@ssw0rd

Run Development Server (command)
- php artisan serve

Backend URL: http://127.0.0.1:8000