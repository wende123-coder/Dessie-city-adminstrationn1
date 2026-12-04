# Dessie City Mayor — Admin Panel

A PHP/MySQL administration panel for Dessie City Mayor's office. Manages job vacancy announcements, citizen contact messages, client scheduling, email notifications, and admin panel settings.

---

## Requirements

- PHP 7.3+
- MySQL / MariaDB
- XAMPP (or equivalent local server)
- Composer (for PHPMailer in the `contact/` folder)

---

## Setup

### 1. Database

This project uses **two separate databases**.

#### `admin_panel` database (admin panel settings, users, menus)
Import the full dump:
```
config/admin_panel.sql
```

#### `customer` database (vacancies, contact messages, scheduling)
Import the customer schema:
```
config/tables/customer_database.sql
```

### 2. Database credentials

Edit `config/database.php` and `contact/db.php` (and root `db.php` if used) with your MySQL host, username, and password. By default they target `localhost` with user `root` and no password.

### 3. Composer dependencies (email sending)

```bash
cd contact
composer install
```

### 4. Email configuration

Open `contact/contact-email.php` and update the PHPMailer credentials:
```php
$mail->Username = 'your-email@gmail.com';
$mail->Password = 'your-app-password';
```
Use a [Google App Password](https://myaccount.google.com/apppasswords), not your main Gmail password. **Never commit credentials to version control.**

---

## Default Login

| Field    | Value                    |
|----------|--------------------------|
| Email    | superadmin@gmail.com     |
| Password | admin123                 |

Change this immediately after first login via **Website Admin → Admin Profile**.

---

## Features

| Section            | Function |
|--------------------|---------|
| Dashboard          | Overview with dynamic sidebar navigation |
| Vacancy → New      | Post a new job vacancy announcement |
| Vacancy → List     | View and delete existing vacancies |
| Contact → Messages | View citizen contact-us messages |
| Contact → Scheduled Clients | Add / view / delete client appointments |
| Contact → Notify   | Send an email notification to a client via Gmail SMTP |
| Website Setting    | Manage website menu, SEO settings, theme colors |
| Website Admin      | Manage admin profiles |

---

## Known Limitations

- Passwords are hashed with MD5. For production use, migrate to `password_hash()` / `password_verify()` with bcrypt.
- No CSRF token protection on forms.
- Email credentials must be stored outside source control in a production environment (use environment variables or a `.env` file).
