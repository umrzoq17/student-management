# Student Management System

A student management web application and REST API built with Laravel.

## Technologies Used

- PHP 8.5
- Laravel 13
- SQLite
- Bootstrap
- Laravel Sanctum
- Postman

## Features

### Web Application
- Add new students
- View all students
- Edit student information
- Delete students
- Search students
- Pagination
- Dashboard statistics

### REST API
- Get all students
- Get student by ID
- Create student
- Update student
- Delete student
- Search and filter students
- JSON API Resources
- Pagination

### Authentication
- User registration
- User login
- User logout
- Laravel Sanctum token authentication
- Protected API routes

## API Endpoints

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/register` | Register user |
| POST | `/api/login` | Login |
| POST | `/api/logout` | Logout |
| GET | `/api/students` | Get all students |
| GET | `/api/students/{id}` | Get one student |
| POST | `/api/students` | Create student |
| PUT | `/api/students/{id}` | Update student |
| DELETE | `/api/students/{id}` | Delete student |

**Note:** Student API routes require Bearer Token authentication.

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Configure your database settings in the `.env` file before running migrations.

## Project

Student Management System — Backend Development Project.