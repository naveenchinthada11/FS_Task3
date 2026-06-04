# FS_Task3
Backend Development &amp; Database Integration
# PHP User Management System

## Overview
A simple PHP + MySQL user management system with:
- User registration and login
- Password hashing with `password_hash`
- Role-based access (Admin/User)
- CRUD operations for users
- Profile management and picture upload
- Server-side validation and prepared statements

## Database Design
### ER Diagram
- `roles` table
  - `id` (PK)
  - `name`

- `users` table
  - `id` (PK)
  - `role_id` (FK -> roles.id)
  - `full_name`
  - `email`
  - `password`
  - `profile_picture`
  - `created_at`
  - `updated_at`

### Normalization
- 1NF: All fields are atomic and there are no repeated groups.
- 2NF: `users` depends on the whole primary key `id` and non-key fields are stored in the same table.
- 3NF: `role` details are moved to a separate `roles` table, preventing redundant role text in `users`.

## Installation
1. Copy this folder to `C:\xampp\htdocs\myproject\task`.
2. Create the database:
   - Open phpMyAdmin or run the SQL in `database.sql`.
   - The default database is `user_management`.
3. Update `db.php` if your MySQL username or password is different.
4. Create the uploads directory if needed: `uploads/`.
5. Open the app in your browser:
   - `http://localhost/myproject/task/login.php`

## Default Admin
- Email: `admin@example.com`
- Password: `Admin@123`

## Pages
- `register.php` - public user registration
- `login.php` - login page with password show/hide
- `dashboard.php` - admin user management table
- `profile.php` - edit own profile and picture upload

## Notes
- Profile pictures are saved in `uploads/`.
- Images are limited to 2MB and accepted types are `jpg`, `jpeg`, `png`, `gif`.
- All SQL uses prepared statements to prevent injection.
