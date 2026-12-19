# RP Tumba College — Student Management System

**Module:** Advanced Web Technologies (ITLDB601)  
**Academic year:** 2026–2027 · Semester 1  
**Project:** Student Management System Using Laravel

A Laravel MVC application for registering students, storing their information in MySQL, and displaying all registered students.

## Requirements

- PHP 8.3 or later with the Laravel-required extensions
- Composer
- MySQL and Apache (XAMPP is suitable)
- Laravel 13 (installed through Composer)

## Installation

1. Clone the repository and enter the project directory.
2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Create your local environment file:

   ```bash
   copy .env.example .env
   ```

   On macOS/Linux use `cp .env.example .env`.

4. Generate the application key:

   ```bash
   php artisan key:generate
   ```

5. Start MySQL in XAMPP and create a MySQL database named **student_db** (collation `utf8_unicode_ci` is suitable).
6. Confirm the database settings in `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=student_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Adjust the username/password if your local MySQL credentials differ.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

9. Open **http://127.0.0.1:8000** in your browser.

## Application routes

| Method | URL | Purpose |
|---|---|---|
| GET | `/students/create` | Display the student registration form |
| POST | `/students/store` | Validate and save a student |
| GET | `/students` | Display all registered students |

The home page redirects to `/students`.

## Database structure

The `students` table contains:

- `id`: BIGINT primary key, auto-increment
- `student_name`: VARCHAR(100)
- `registration_number`: VARCHAR(50)
- `email`: VARCHAR(100)
- `gender`: VARCHAR(10)
- `created_at` and `updated_at`: timestamps

## MVC implementation

- **Model:** `app/Models/Student.php` — defines mass-assignable student fields.
- **Controller:** `app/Http/Controllers/StudentController.php` — displays the form, validates and stores submissions with Eloquent, and retrieves all students.
- **Views:** `resources/views/students/create.blade.php` and `resources/views/students.blade.php`.
- **Routes:** `routes/web.php`.

The registration form includes CSRF protection, server-side validation, duplicate registration-number/email checks, and validation feedback. Student data is rendered with escaped Blade output.

## Security

Do not commit the real `.env` file or database credentials. Use `.env.example` as the safe configuration template.
