<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

# Laravel Multi-Auth

**Short description**  
A Laravel-based task implementing two separate registration flows (Customer and Admin), role assignment, and email verification by code. Admins may login only after verifying their account. Customers are prevented from logging in on the admin login page.

---

## Features
- Two registration pages:
  - **Customer** registration (assigned `customer` role)
  - **Admin** registration (assigned `admin` role)
- Proper server-side and client-side form validation
- Email verification using a verification code and a frontend verification entry page
- Only **verified admins** can log in via the admin login page
- If a Customer attempts to use the admin login page, a clear error `"You are not allowed to login from here"` is shown
- Secure password hashing using Laravel default

---

## Tech stack
- PHP / Laravel (project created with latest Laravel)
- MySQL
- Composer
- Git & GitHub (version control)

---

## Prerequisites
- PHP >= 8.4
- Composer
- MySQL 5.7+
- Git

---

## Installation (local)
1. Clone the repository:
   ```bash
   git clone https://github.com/koshtiparth/laravel-multi-auth.git
   cd laravel-multi-auth

2. Install PHP dependencies:
    ```bash
    composer install

3. Copy env example and configure:
    ```bash
    cp .env.example .env
    # Edit .env and set DB_*, MAIL_* and APP_URL values

4. Generate app key:
    ```bash
    php artisan key:generate

5. Install JS dependencies and build assets:
    ```bash
    npm install
    npm run dev      # or npm run build for production

6. Create database and run migrations:
    ```bash
    php artisan migrate
    
7. Start the local server:
    ```bash
    php artisan serve

If you need any clarifications about the implementation or any queries, contact: koshtiparth611@gmail.com
