# Dessie City Administration - Quick Start Guide

## Project Status: PARTIALLY COMPLETE

The admin panel structure has been successfully reorganized. The public website files need manual copying due to PowerShell command failures.

## ✅ What's Complete

### Admin Panel (`admin/` folder)
- Complete reorganized structure with modules
- All PHP files migrated with updated paths
- Database configuration files separated
- Security fixes applied (SQL injection, XSS, session management)
- **Status:** Ready to test

### Database Schemas (`database/` folder)
- `admin_panel.sql` - Full schema for admin database
- `customer.sql` - Full schema for public/customer database
- **Status:** Ready to import

### Documentation
- `README-REORGANIZATION.md` - Complete project documentation
- `QUICK-START.md` - This file

## ⚠️ What Needs Manual Completion

### Public Website (`public/` folder)
You need to **manually copy** these files:

```
1. Copy all PHP files from "Dessie Mayor" to "public":
   - index.php
   - about.php
   - service.php
   - gallery.php
   - vaccancy.php
   - historical site.php
   - contact us.php

2. Copy the entire assets folder:
   FROM: c:\xampp\htdocs\Dessie city adminstration1\Dessie Mayor\assets\
   TO:   c:\xampp\htdocs\Dessie city adminstration1\public\assets\
```

**DO NOT copy db.php** - it has already been created in `public/db.php`

## 🚀 Setup Instructions

### Step 1: Import Database Schemas

```sql
1. Open phpMyAdmin: http://localhost/phpmyadmin/

2. Create databases:
   - Click "New" → Database name: "admin_panel" → Create
   - Click "New" → Database name: "customer" → Create

3. Import schemas:
   - Select "admin_panel" → Import → Choose file: database/admin_panel.sql → Go
   - Select "customer" → Import → Choose file: database/customer.sql → Go
```

### Step 2: Manually Copy Public Website Files

Using Windows File Explorer:

```
1. Navigate to: c:\xampp\htdocs\Dessie city adminstration1\

2. Copy these items from "Dessie Mayor" to "public":
   - All .php files (except db.php)
   - The entire "assets" folder

3. Verify the public folder structure:
   public/
   ├── assets/
   │   ├── css/
   │   ├── js/
   │   ├── images/
   │   └── fonts/
   ├── db.php (already exists)
   ├── index.php (copy from Dessie Mayor)
   ├── about.php (copy from Dessie Mayor)
   ├── service.php (copy from Dessie Mayor)
   ├── gallery.php (copy from Dessie Mayor)
   ├── vaccancy.php (copy from Dessie Mayor)
   ├── historical site.php (copy from Dessie Mayor)
   └── contact us.php (copy from Dessie Mayor)
```

### Step 3: Test Admin Panel

```
1. Start XAMPP:
   - Apache service must be running
   - MySQL service must be running

2. Open browser and go to:
   http://localhost/Dessie city adminstration1/admin/

3. Login credentials:
   - Email: superadmin@gmail.com
   - Password: admin123

4. Test all modules:
   ✓ Contact → Contact Details
   ✓ Contact → Contact Email
   ✓ Contact → Contact Us Messages
   ✓ Website Setting → Website Menu
   ✓ Website Admin → Admin Profile
   ✓ Setting → Color Setting
```

### Step 4: Test Public Website

After completing Step 2:

```
1. Open browser and go to:
   http://localhost/Dessie city adminstration1/public/

2. Test all pages:
   - Home
   - About Us
   - Service
   - Gallery
   - Historical Sites
   - Vacancy
   - Contact Us

3. Test vacancy display (should pull from customer DB)
4. Test contact form submission
```

## 🔧 Troubleshooting

### Admin Panel Issues

**Problem:** "Access denied" on login
- **Solution:** Check database connection in `admin/config/database.php`
- Ensure "admin_panel" database exists and schema is imported

**Problem:** Modules not loading
- **Solution:** Verify files exist in `admin/modules/` subdirectories
- Check file permissions (must be readable by Apache)

**Problem:** "Headers already sent" error
- **Solution:** This was fixed - ensure no extra whitespace before `<?php` tags

### Public Website Issues

**Problem:** Blank page or 404 errors
- **Solution:** Complete Step 2 (manual file copy) first

**Problem:** "Connection failed" on vacancy page
- **Solution:** Check database connection in `public/db.php`
- Ensure "customer" database exists and schema is imported

**Problem:** Images/CSS not loading
- **Solution:** Verify assets folder was copied correctly to `public/assets/`

## 📂 Folder Structure Overview

```
Dessie city adminstration1/
├── admin/                    ← Admin panel (COMPLETE)
│   ├── config/
│   ├── modules/
│   ├── scripts/
│   ├── partials/
│   ├── assets/
│   └── *.php
├── public/                   ← Public website (NEEDS MANUAL COPY)
│   ├── assets/              (copy from Dessie Mayor)
│   ├── db.php               (already exists)
│   └── *.php                (copy from Dessie Mayor)
├── database/                 ← SQL schemas (COMPLETE)
│   ├── admin_panel.sql
│   └── customer.sql
├── dessie admin/            ← OLD (delete after verification)
├── Dessie Mayor/            ← OLD (delete after verification)
└── README-REORGANIZATION.md ← Full documentation
```

## 🎯 Next Steps After Setup

1. **Test thoroughly** - Try all admin functions and public pages
2. **Backup old folders** - Create a zip of old folders before deleting
3. **Update URLs** - Bookmark the new URLs:
   - Admin: `http://localhost/Dessie city adminstration1/admin/`
   - Public: `http://localhost/Dessie city adminstration1/public/`
4. **Delete old folders** - After confirming everything works:
   - `dessie admin/`
   - `Dessie Mayor/`
   - `Dessie Pic/` (optional - contains only images)

## 🔒 Security Notes

Security improvements already applied:

✅ SQL injection prevention (prepared statements)
✅ XSS protection (htmlspecialchars on output)
✅ Session management fixes
✅ Path traversal protection
✅ Database separation (admin vs public data)

## 📞 Contact Information

If you encounter issues:

1. Check error logs: `c:\xampp\apache\logs\error.log`
2. Verify PHP version: PHP 7.4+ required
3. Verify MySQL is running in XAMPP Control Panel
4. Review `README-REORGANIZATION.md` for detailed troubleshooting

---

**Last Updated:** December 3, 2026  
**Status:** Admin Complete | Public Needs Manual Copy  
**Action Required:** Complete Step 2 (copy public files)
