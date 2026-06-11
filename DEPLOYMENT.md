Blog App Frontend, Backend, and Deployment

## Frontend

The frontend is built with HTML, CSS, and PHP templates.

Frontend files:

- `header.php`: navigation bar and page header
- `footer.php`: closing layout
- `style.css`: page styling
- `index.php`: post list, search box, pagination, edit/delete buttons
- `register.php`: registration form
- `login.php`: login form
- `create.php`: add post form
- `edit.php`: edit post form

Frontend features:

- Responsive layout
- Register and login forms
- Add post form
- Edit post form
- Search posts
- Pagination
- Buttons for edit and delete

## Backend

The backend is built with PHP and MySQL.

Backend files:

- `config.php`: database connection and session start
- `functions.php`: authentication helpers, escaping, CSRF helpers
- `register.php`: stores users with hashed passwords
- `login.php`: verifies password and starts session
- `logout.php`: destroys session
- `create.php`: inserts posts into database
- `edit.php`: updates posts
- `delete.php`: deletes posts
- `setup.php`: creates database and tables automatically
- `database.sql`: database schema

Backend features:

- PHP sessions for login state
- Password hashing using `password_hash`
- Password checking using `password_verify`
- Prepared statements for database security
- CSRF token protection for forms
- CRUD operations for posts

## Database

Database name:

```sql
blog
```

Tables:

```sql
users (
    id,
    username,
    password
)
```

```sql
posts (
    id,
    title,
    content,
    created_at
)
```

## Local Deployment Using MAMP

1. Start MAMP.
2. Make sure Apache and MySQL are running.
3. Project folder:

```text
C:\MAMP\htdocs\blog-app
```

4. Run database setup:

```text
http://localhost:8888/blog-app/setup.php
```

5. Open the application:

```text
http://localhost:8888/blog-app
```

6. Register a user.
7. Login.
8. Add, edit, delete, search, and view posts.

## GitHub Deployment

Push the project to GitHub:

```bash
cd C:\MAMP\htdocs\blog-app
git init
git add .
git commit -m "Final project"
git branch -M main
git remote add origin https://github.com/rgunaprasanthr-cmd/blog-app.git
git push -u origin main
```

## Hosting Deployment Notes

For live hosting, use any PHP and MySQL hosting provider.

Required hosting settings:

- PHP 8 or newer
- MySQL database
- Apache or Nginx web server

Deployment steps:

1. Upload all project files to the hosting public folder, commonly `public_html`.
2. Create a MySQL database named `blog`.
3. Import `database.sql` using phpMyAdmin.
4. Update `config.php` with live hosting database credentials.
5. Open the live website URL and test register, login, CRUD, search, and pagination.

Example live `config.php` values:

```php
$host = 'localhost';
$dbname = 'blog';
$username = 'hosting_database_user';
$password = 'hosting_database_password';
$port = 3306;
```

## Final Testing Checklist

- Register works
- Login works
- Logout works
- Add post works
- View posts works
- Edit post works
- Delete post works
- Search works
- Pagination works
- Passwords are stored hashed
- Logged-out users cannot add, edit, or delete posts
