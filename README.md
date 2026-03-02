# CEEL MACAAN - Water Management System

Production-ready, secure water management web application.

## Technology Stack

- PHP 7.4+
- MySQL 5.7+
- HTML5, CSS3, JavaScript
- Bootstrap 5
- Chart.js

## Folder Structure

```
ceel_macaan/
├── .htaccess              # Security, URL rewrite
├── index.php              # Entry point
├── init.php               # Bootstrap
├── install.php            # One-time setup (delete after!)
├── config/
│   ├── .htaccess          # Deny direct access
│   ├── app.php
│   └── database.php
├── includes/
│   ├── .htaccess          # Deny direct access
│   ├── auth.php
│   ├── csrf.php
│   ├── functions.php
│   └── layout.php
├── database/
│   ├── .htaccess          # Deny direct access
│   └── database.sql
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── auth/
│   ├── login.php
│   └── logout.php
├── api/
│   └── prev_reading.php
├── dashboard/
│   └── index.php
├── customers/
│   ├── index.php
│   ├── add.php
│   ├── edit.php
│   ├── view.php
│   └── delete.php
├── readings/
│   ├── index.php
│   └── add.php
├── bills/
│   ├── index.php
│   ├── pay.php
│   └── invoice.php
├── reports/
│   └── index.php
└── settings/
    └── index.php
```

## Installation - Step by Step

### 1. Prerequisites

- XAMPP (Apache + MySQL + PHP)
- Web browser

### 2. Copy Files

Copy the entire `ceel_macaan` folder to your XAMPP htdocs:
```
C:\xampp\htdocs\ceel_macaan\
```

### 3. Start Services

1. Open XAMPP Control Panel
2. Start **Apache**
3. Start **MySQL**

### 4. Database Configuration

Edit `config/database.php` if needed:
- DB_HOST: localhost
- DB_NAME: ceel_macaan_db
- DB_USER: root
- DB_PASS: (empty for default XAMPP)

### 5. Run Installation

1. Open browser: `http://localhost/ceel_macaan/install`
2. Wait for "Installation Complete"
3. **Delete install.php** for security

### 6. Login

- **Admin:** admin / admin123
- **User:** user / user123

Change passwords after first login.

## Security Features

- Direct file access blocked via .htaccess
- Config, includes, database folders protected
- Prepared statements (no SQL injection)
- CSRF token on all forms
- XSS prevention (output escaping)
- Password hashing (password_hash)
- Secure session (httponly, strict)
- Session timeout (30 min)

## Clean URLs

With mod_rewrite enabled:
- `/ceel_macaan/dashboard` (no .php)
- `/ceel_macaan/customers`
- `/ceel_macaan/auth/login`

## Default Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| User | user | user123 |

**Change these immediately in production!**
