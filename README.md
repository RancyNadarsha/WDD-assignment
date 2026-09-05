# Velvet Vogue — PHP/MySQL E-Commerce Website

## Requirements
- XAMPP or WAMP
- PHP 8+
- MySQL / MariaDB
- Visual Studio Code or Visual Studio

## Setup
1. Copy the `velvet-vogue` folder into:
   - XAMPP: `C:/xampp/htdocs/`
   - WAMP: `C:/wamp64/www/`
2. Start Apache and MySQL.
3. Open phpMyAdmin.
4. Import `database/velvet_vogue.sql`.
5. Check `config/db.php`:
   - host: localhost
   - database: velvet_vogue
   - username: root
   - password: your MySQL password
6. Visit:
   `http://localhost/velvet-vogue/`

## Create an Admin
1. Register a normal account through the website.
2. In phpMyAdmin run:
   `UPDATE users SET role='admin' WHERE email='your-email@example.com';`
3. Log in again. You will be redirected to:
   `/admin/dashboard.php`

## Main Features
- User registration with `password_hash()`
- Secure login with `password_verify()`
- User/admin role-based authentication
- Session shopping cart
- Product filtering and sorting
- Dynamic products from MySQL
- Product CRUD for admin
- User list for admin
- Feedback form and management
- Responsive Bootstrap-based design
- Prepared PDO statements

## Important
The image URLs are external Unsplash image URLs. For a production website, download licensed product images or use images for which you have permission.
