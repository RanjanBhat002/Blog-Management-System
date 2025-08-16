PHP Blog Website — Recreated
============================

This is a faithful rebuild of a PHP Blog (frontend + admin) using PHP, MySQL, Bootstrap 5, and Summernote (CDN).

Features:
- Public blog with categories, single post pages, pagination
- Admin panel: CRUD for posts & categories
- Users with roles (author/admin), registration & login (bcrypt)
- Image upload for posts (stored in /public/uploads)

Quick Setup (XAMPP / WAMP):
1) Copy this folder to your web root (e.g., htdocs/php-blog).
2) Create DB:
   - Open phpMyAdmin and import: sql/schema.sql
3) Create admin user:
   - Visit: http://localhost/php-blog/admin/seed_admin.php
   - Credentials: admin@example.com / admin123
4) Visit the site:
   - Public:  http://localhost/php-blog/public/index.php
   - Admin:   http://localhost/php-blog/admin/index.php  (login required)

Notes:
- Update DB credentials in config/db.php if needed.
- Ensure /public/uploads is writable by PHP for image uploads.
- Summernote editor is loaded via CDN, so internet is required on first load.
- For production, configure a virtual host and proper document root.

Generated on: 2025-08-16T08:06:02.730654
