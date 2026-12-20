# SocialHub local application

## Setup (XAMPP)
1. Extract this folder into `C:\xampp\htdocs\socialhub_app`.
2. Start Apache and MySQL.
3. Import `database.sql` in `http://localhost/phpmyadmin`.
4. Check credentials in `api/db.php` (default XAMPP is root with blank password).
5. Open `http://localhost/socialhub_app/`.

## Features
- Dashboard counts and recent posts
- Create, edit, delete, search and filter posts
- Instagram, TikTok and Facebook platform selection
- Draft and scheduled post records
- Monthly content planner
- PHP JSON endpoints, MariaDB persistence, PDO prepared statements and CSRF validation

## API endpoints
GET `api/get_posts.php`
POST `api/save_post.php` (create/update)
POST `api/delete_post.php`

This is a functional content planner/post manager. It does not post to social networks or automatically publish scheduled content. Those features require official platform developer apps, OAuth, approved permissions and server-side publishing jobs. Do not put platform secrets in JavaScript. Add user authentication before deploying publicly.
