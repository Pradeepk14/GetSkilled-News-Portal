# GetSkilled News Portal 

# GetSkilled News Portal 📰

A dynamic news portal developed using PHP and MySQL.

## 🌐 Live Website

**[Visit GetSkilled News Portal](https://getskillednews.ct.ws/getskilled_news_portal/)**

https://getskillednews.ct.ws/getskilled_news_portal/


## Developer
Pradeep K

## Hosting
InfinityFree

A student project upgrade of the original front-end prototype. This version adds a PHP backend, MySQL database, admin authentication, and news CRUD (Create, Read, Update, Delete).

## Technology
- HTML5, CSS3, JavaScript
- PHP 8+ (PDO)
- MySQL / MariaDB
- Apache (XAMPP)

## Features
- Responsive public news homepage
- Six categories: Technology, Sports, Business, Entertainment, Education, World News
- Search across title, summary and content
- Article detail page
- Admin login with password hashing
- Admin dashboard
- Add, edit, delete news
- Draft / Published status
- Prepared SQL statements, HTML output escaping, CSRF form tokens, session ID regeneration
- Optional source URL and image URL

## Setup in XAMPP (Mac / Windows)
1. Install and start **Apache** and **MySQL** in XAMPP.
2. Copy the `getskilled_news_portal` folder into XAMPP's `htdocs` directory.
   - macOS common path: `/Applications/XAMPP/htdocs/`
   - Windows common path: `C:\\xampp\\htdocs\\`
3. Open phpMyAdmin: `http://localhost/phpmyadmin`
4. Choose **Import**, select `database.sql`, and run it. This creates `getskilled_news_portal` and its tables.
5. Check `config.php`:
   - `DB_USER` is usually `root` on a local XAMPP installation.
   - `DB_PASS` is often blank locally; change it if you set a MySQL password.
   - `BASE_URL` must match the folder name. Default: `/getskilled_news_portal`.
6. Visit `http://localhost/getskilled_news_portal/setup_admin.php`.
7. Create your first admin username and a strong password (at least 10 characters).
8. **Delete `setup_admin.php` immediately after creating the admin account.**
9. Open `http://localhost/getskilled_news_portal/admin/login.php` and sign in.
10. Add a news article, set status to **Published**, and view it on the homepage.

## Folder structure
```text
getskilled_news_portal/
├── admin/
│   ├── dashboard.php
│   ├── edit.php
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── app.js
│   └── styles.css
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── uploads/                 # reserved for future local image uploads
├── article.php
├── config.php
├── database.sql
├── index.php
├── setup_admin.php          # delete after first admin is created
└── README.md
```

## Important configuration
If your folder has a different name, update `BASE_URL` in `config.php`. Do not upload database passwords to GitHub. Use HTTPS and secure server configuration before public deployment.

## Content and academic honesty
The two optional database seed articles are fictional demonstration content. They are not live or verified news. Replace them with original or properly licensed content, accurate dates, author details, and source attribution. This project does not include an external live-news API or AI-generated news integration.

## Troubleshooting
- **Database connection error:** confirm MySQL is running and DB credentials in `config.php` are correct.
- **Unknown database:** import `database.sql` in phpMyAdmin.
- **404 page:** check folder name and `BASE_URL`.
- **Admin login fails:** create the admin through `setup_admin.php`; ensure you deleted it only after successful creation.
- **Blank page:** check PHP/Apache error logs and confirm PHP 8+ is enabled.

## Suggested testing
1. Homepage loads with published sample articles.
2. Search finds matching titles/content.
3. Category navigation filters correctly.
4. Article link opens the full article.
5. Wrong admin password is rejected.
6. Admin can create a draft and it stays hidden publicly.
7. Publishing the draft makes it visible.
8. Admin can edit and delete an article.
9. Logged-out visitors cannot open admin dashboard or edit pages.
10. Layout works on mobile and desktop.
