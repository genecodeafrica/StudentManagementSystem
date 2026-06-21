# Federal Polytechnic Bauchi - Student Management System

A complete Student Management System built with Laravel 10 for The Federal Polytechnic, Bauchi.

## Features

- **Student Management** - Add, edit, view, and manage student records with photo upload
- **Teacher Management** - Manage teacher profiles, qualifications, and specializations
- **Course Management** - Create and manage courses with credits, duration, and fees
- **Enrollment System** - Enroll students in courses with status tracking and grading
- **Payment System** - Record and track fee payments with multiple payment methods
- **Dashboard** - Overview with statistics and recent activity
- **Responsive Design** - Works on desktop, tablet, and mobile devices
- **Green Theme** - Official Federal Polytechnic Bauchi green color scheme with logo

## System Requirements

1. **PHP >= 8.1**
2. **Composer** (PHP dependency manager)
3. **MySQL / MariaDB**
4. **Web Server** (Apache or Nginx)

### Recommended Setup (XAMPP)

Download XAMPP from: https://www.apachefriends.org/

## Installation Steps

### Step 1: Extract Project

Extract the zip file to your web server directory:
- **For XAMPP**: `C:\xampp\htdocs\student-management-system`

### Step 2: Install Dependencies

Open Command Prompt and navigate to the project folder:
```bash
cd C:\xampp\htdocs\student-management-system
composer install
```

### Step 3: Configure Environment

1. The `.env` file is already included
2. Open `.env` in a text editor
3. Update database settings if needed:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management
DB_USERNAME=root
DB_PASSWORD=
```

### Step 4: Create Database

1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click "New" to create a database
3. Enter name: `student_management`
4. Click "Create"

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

### Step 6: Run Migrations

```bash
php artisan migrate
```

### Step 7: Create Upload Directory

```bash
mkdir public\uploads\students
```

### Step 8: Start the Application

```bash
php artisan serve
```

Open browser: **http://127.0.0.1:8000**

## How to Use

### Dashboard
- View statistics: Total Students, Teachers, Courses, Enrollments, Revenue
- See recent enrollments and payments

### Students Module
- Add Student: Click "Add New Student", fill the form, upload photo
- View Student: Click eye icon to see full details, enrollments, and payments
- Edit/Delete: Click pencil or trash icons

### Teachers Module
- Add Teacher: Create profiles with qualifications and specializations
- View Teacher: See assigned courses and details

### Courses Module
- Add Course: Create courses with code, name, credits, duration, fee, and assign teacher

### Enrollments Module
- New Enrollment: Enroll a student in a course
- Track Status: Enrolled, Pending, Completed, or Dropped
- Add Grades: Record student performance (0-100%)

### Payments Module
- Record Payment: Log fee payments with amount, method, and type
- Payment Methods: Cash, Card, Bank Transfer, Online

## Useful Commands

```bash
php artisan serve              # Start development server
php artisan migrate            # Run migrations
php artisan migrate:fresh      # Reset and recreate tables
php artisan cache:clear        # Clear cache
php artisan config:clear       # Clear config cache
php artisan route:list         # Show all routes
composer install               # Install dependencies
composer update                # Update dependencies
```

## Troubleshooting

| Problem | Solution |
|---------|----------|
| "Permission denied" | Give write permissions to storage and bootstrap/cache folders |
| "Access denied for user" | Check `.env` database credentials |
| "Class not found" | Run `composer dump-autoload` |
| "419 Page Expired" | Access via web server, not file:// |

## Technology Stack

- **Backend**: PHP 8.1+, Laravel 10
- **Frontend**: HTML5, CSS3, Bootstrap 5, Bootstrap Icons
- **Database**: MySQL / MariaDB
- **Template Engine**: Laravel Blade

## License

This project is for educational purposes at The Federal Polytechnic, Bauchi.

---

**Built with Laravel 10** | Federal Polytechnic Bauchi - Student Management System v1.0
**Technology for Self Reliance**
