# 🎓 FUUAST Faculty Management System
### Core PHP + MySQL | Complete Dynamic Website

---

## 📋 Project Overview

A complete, professional **Faculty Management System** built with:
- **Backend:** Core PHP (no frameworks) + MySQLi (`mysqli_connect()`)
- **Frontend:** HTML5, CSS3 (custom), jQuery 3.7, AJAX
- **Database:** MySQL (phpMyAdmin)
- **Security:** `password_hash()`, prepared statements (SQL injection prevention), session-based auth

---

## 🚀 Quick Setup (5 Minutes)

### Step 1 — Import the Database
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Click **Import** tab
3. Upload `config/database.sql`
4. Click **Go**

### Step 2 — Configure Database Connection
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password (blank for XAMPP default)
define('DB_NAME', 'faculty_db');
```

### Step 3 — Place Project in Web Server Root
- **XAMPP:** Copy `faculty-website/` to `C:/xampp/htdocs/`
- **WAMP:**  Copy to `C:/wamp64/www/`

### Step 4 — Open in Browser
```
http://localhost/faculty-website/
```

---

## 🔐 Default Login Credentials

| Role  | Email                     | Password  |
|-------|---------------------------|-----------|
| Admin | admin@faculty.edu.pk      | password  |
| Teacher | ayesha@faculty.edu.pk   | password  |
| HoD   | raza@faculty.edu.pk       | password  |

> ⚠️ **Change these passwords** after first login via phpMyAdmin.

---

## 📁 Project Structure

```
faculty-website/
│
├── config/
│   ├── db.php              ← Database connection (mysqli_connect)
│   └── database.sql        ← Full DB schema + seed data
│
├── includes/
│   ├── header.php          ← Reusable navbar + <head>
│   └── footer.php          ← Reusable footer + JS includes
│
├── pages/
│   ├── index.php           ← Homepage (hero, stats, departments, teachers)
│   ├── teachers.php        ← All faculty with AJAX search
│   ├── portfolio.php       ← Individual teacher profile (GET id=)
│   ├── departments.php     ← All departments
│   ├── facilities.php      ← Labs, library etc.
│   ├── programs.php        ← Academic programs
│   ├── login.php           ← Auth login
│   ├── register.php        ← User registration
│   └── logout.php          ← Session destroy
│
├── admin/
│   ├── auth_guard.php      ← Session protection (include at top)
│   ├── dashboard.php       ← Stats + faculty table
│   ├── faculty.php         ← Faculty list (CRUD)
│   ├── add_faculty.php     ← Add new teacher
│   ├── edit_faculty.php    ← Edit existing teacher
│   ├── delete_faculty.php  ← Delete handler
│   ├── departments.php     ← Manage departments
│   ├── users.php           ← View/delete users
│   ├── facilities.php      ← Manage facilities
│   └── includes/
│       ├── admin_header.php
│       ├── admin_footer.php
│       └── sidebar.php
│
├── ajax/
│   ├── search_teachers.php ← AJAX: public teacher search
│   └── admin_search.php    ← AJAX: admin faculty search
│
└── assets/
    ├── css/
    │   └── style.css       ← Complete custom CSS (matches design)
    └── js/
        └── main.js         ← jQuery + AJAX logic
```

---

## ✅ Features Implemented

### Public Pages
- [x] **Homepage** — Hero, dynamic stats, departments, featured teachers
- [x] **Teachers Directory** — All faculty with live AJAX search + department filter
- [x] **Teacher Portfolio** — Dynamic profile (skills, education, courses, publications)
- [x] **Departments** — Dynamic list from DB
- [x] **Facilities** — Dynamic list from DB
- [x] **Programs** — Generated from departments table

### Auth System
- [x] **Login** — Session-based, role-aware redirect
- [x] **Register** — `password_hash()`, role selection, duplicate email check
- [x] **Logout** — Session destroy

### Admin Panel
- [x] **Dashboard** — Stat cards + faculty table
- [x] **Add Teacher** — Full form with validation
- [x] **Edit Teacher** — Pre-filled form, update on submit
- [x] **Delete Teacher** — Confirm → delete
- [x] **Departments CRUD** — Add/delete departments
- [x] **Facilities CRUD** — Add/delete facilities
- [x] **Users Management** — View all, delete (can't self-delete)

### Technical
- [x] **AJAX Search** — Teachers page + admin table (300ms debounce)
- [x] **SQL Injection Prevention** — 100% prepared statements
- [x] **XSS Prevention** — `htmlspecialchars()` on all output via `e()` helper
- [x] **Client + Server Validation** — Both sides validated
- [x] **Session Security** — `auth_guard.php` on all admin pages
- [x] **Password Hashing** — `password_hash()` / `password_verify()`
- [x] **Responsive Design** — Mobile-friendly (breakpoints at 900px, 680px)

---

## 🗄️ Database Tables

### `users`
| Column | Type | Notes |
|--------|------|-------|
| id | INT AUTO_INCREMENT PK | |
| name | VARCHAR(100) | |
| email | VARCHAR(150) UNIQUE | |
| password | VARCHAR(255) | Hashed with password_hash() |
| role | ENUM | teacher, student, hod, dean, admin |
| created_at | DATETIME | |

### `departments`
| Column | Type | Notes |
|--------|------|-------|
| id | INT AUTO_INCREMENT PK | |
| name | VARCHAR(150) | |
| icon | VARCHAR(10) | Emoji |
| programs | VARCHAR(255) | e.g. "BS · MS · PhD" |
| faculty_count | INT | |

### `faculty`
| Column | Type | Notes |
|--------|------|-------|
| id | INT AUTO_INCREMENT PK | |
| name | VARCHAR(100) | |
| department | VARCHAR(150) | |
| designation | VARCHAR(100) | |
| skills | TEXT | Comma-separated |
| education | TEXT | Comma-separated |
| courses | TEXT | Comma-separated |
| publications | TEXT | Comma-separated |
| avatar_initials | VARCHAR(3) | e.g. "AK" |
| avatar_color | VARCHAR(7) | Hex color |

### `facilities`
| Column | Type | Notes |
|--------|------|-------|
| id | INT AUTO_INCREMENT PK | |
| name | VARCHAR(150) | |
| icon | VARCHAR(10) | Emoji |
| description | TEXT | |

---

## 🎨 Design System

Colors from the provided HTML design:
- **Primary:** `#0f2545` (dark navy)
- **Accent:** `#e8a020` (amber/gold)
- **Surface:** `#f8f9fb`
- **Border:** `#e5e7eb`

---

## ⚠️ Troubleshooting

| Problem | Solution |
|---------|----------|
| Blank page | Enable PHP error display: `error_reporting(E_ALL)` in php.ini |
| DB Connection Failed | Check credentials in `config/db.php` |
| Login not working | Clear browser cookies; run the SQL file again |
| AJAX search not working | Ensure jQuery is loading (check browser console) |
| 404 on admin pages | Make sure folder is `faculty-website` not renamed |
