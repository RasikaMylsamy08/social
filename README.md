# Social Content Engagement App

A Reddit-like social platform built with **Core PHP 8+**, **MySQL**, and **Bootstrap 5**. Runs out-of-the-box on **XAMPP** (Apache + MySQL + phpMyAdmin).

## Features

- Authentication: register, login, logout, forgot password, profile + avatar upload
- Communities: create, join/leave, moderators, community feed
- Posts: text / image / link, edit, delete, save/bookmark, upvote/downvote, trending feed
- Comments: nested threads, replies, voting hooks
- Notifications: comments, replies, votes
- Search: users, communities, posts
- Admin panel: dashboard, manage users, ban users, delete posts, moderate reports
- Security: PDO prepared statements, CSRF tokens, XSS-escaped output, secure session cookies, password hashing (bcrypt)
- Bootstrap 5 responsive UI with dark mode toggle (saved in cookie)

## Folder Structure

```
social_app/
├── admin/            # Admin panel pages
├── assets/           # CSS, JS, images
├── config/           # database.php, config.php
├── controllers/      # AJAX endpoints (vote.php, etc.)
├── database/         # schema.sql, sample_data.sql
├── includes/         # header, footer, sidebar, helpers
├── models/           # Simple data wrappers
├── uploads/          # profiles/, posts/
├── views/            # Sub-pages (create_post.php, etc.)
├── index.php         # Home feed
├── login.php / register.php / logout.php
├── profile.php / community.php / post.php / search.php
└── README.md
```

## Installation (XAMPP)

1. Install **XAMPP** (PHP 8+).
2. Copy the `social_app` folder into `C:\xampp\htdocs\` (or `/Applications/XAMPP/htdocs/` on macOS).
3. Start **Apache** and **MySQL** from the XAMPP control panel.
4. Open **phpMyAdmin** (http://localhost/phpmyadmin).
5. Click **Import** and select `database/schema.sql`. Click **Go**.
6. Then import `database/sample_data.sql` the same way (optional but recommended).
7. Make sure `uploads/profiles/` and `uploads/posts/` are writable (chmod 755 on Linux/macOS).
8. Open **http://localhost/social_app/** in your browser.

## Default Logins

All demo accounts use the password **`password123`**.

| Username | Role        |
|----------|-------------|
| admin    | Super admin |
| alice    | User        |
| bob      | User        |
| carol    | User        |

Admin panel: http://localhost/social_app/admin/

## Configuration

Edit `config/database.php` if your MySQL credentials differ:

```php
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'social_app';
```

## Troubleshooting

- **"Database connection failed"** → MySQL not running, or wrong credentials in `config/database.php`.
- **"Table doesn't exist"** → Re-import `database/schema.sql` via phpMyAdmin.
- **Cannot upload images** → Make `uploads/profiles/` and `uploads/posts/` writable.
- **404 on /social_app/** → Folder must be inside `htdocs` and Apache must be running.
- **Login fails for demo accounts** → Make sure you imported `sample_data.sql` AFTER `schema.sql`.
- **CSRF errors after long idle** → Refresh the page (the session token expired).

## Tech

- PHP 8+, PDO MySQL
- MySQL 5.7+ / MariaDB
- Bootstrap 5.3, Bootstrap Icons
- No frameworks, no build step

Enjoy! 🚀
