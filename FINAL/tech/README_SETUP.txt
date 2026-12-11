LATEST TECH NEWS - SETUP

1. Extract this folder into C:\xampp\htdocs\tech_news
2. Start Apache and MySQL in XAMPP.
3. Open http://localhost/phpmyadmin
4. Select Import and import setup.sql from this folder.
   This creates the tech_news database, users and articles tables.
5. Open http://localhost/tech_news/home.php

ADMIN LOGIN
Username: admin
Password: Admin@123

PAGES
home.php - homepage
category.php - category list and filtering
article.php?id=1 - article details
search.php?q=word - search results
login.php - admin login
adminarticlepage.php - admin article list
addedit.php - add/edit article form

The seven PHP pages use the same simple Bootstrap layout and wording
as the submitted HTML wireframes. PHP backend logic uses PDO prepared
statements, password_verify and sessions.

Image uploads: JPG, PNG, GIF and WEBP, maximum 3 MB.
Database defaults: localhost, database tech_news, user root, blank password.
If your MySQL root password differs, update db.php.

Run through localhost, not by opening PHP files directly.
