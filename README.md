# Visitor Management System

A Laravel web application for managing visitors, departments, and subordinate user accounts within an organization. The application includes user registration and login, a dashboard, profile management, department administration, and visitor records.

## Core modules

- **Authentication:** custom registration, login, logout, and dashboard routes.
- **User management:** profile updates and sub-user creation, listing, editing, and deletion.
- **Department management:** create, list, edit, and delete departments.
- **Visitor management:** visitor records and related administrative workflows.
- **Database layer:** Laravel Eloquent models and migrations.

## Technology

- PHP
- Laravel 8
- MySQL or another Laravel-supported database
- Composer
- Laravel Blade views and routing

## Requirements

- PHP version compatible with Laravel 8 and the constraints in `composer.json`
- Composer
- A configured database
- A web server, or PHP's built-in development server

## Local setup

1. Clone the repository and install PHP dependencies:

   ```bash
   composer install
   ```

2. Create a local environment file:

   ```bash
   cp .env.example .env
   ```

   On Windows, copy `.env.example` to `.env` using File Explorer or PowerShell.

3. Configure the database settings in `.env`.

4. Generate the Laravel application key:

   ```bash
   php artisan key:generate
   ```

5. Run database migrations:

   ```bash
   php artisan migrate
   ```

6. Start the development server:

   ```bash
   php artisan serve
   ```

Open the local URL printed by Artisan.

## Main application routes

The route definitions include pages and actions for registration, login, dashboard, profile, sub-users, departments, and visitors. Review `routes/web.php` for the current route names and request methods.

## Security notes

Use HTTPS in deployment, protect administrative routes with authorization checks, validate all user input, and keep `.env` credentials out of version control. Review destructive actions and access controls before exposing the application publicly.
