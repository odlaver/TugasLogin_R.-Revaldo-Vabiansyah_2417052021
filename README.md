# PHP Login and User Management

Web programming assignment: registration, login and simple user management in native PHP.

## Features

- Register and log in, with passwords hashed using bcrypt
- Session-based dashboard and logout
- The `admin` account can list, edit and delete users

## Run

1. Create the database and table in MySQL:

```sql
CREATE DATABASE praktikum_login;
USE praktikum_login;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100), password VARCHAR(255));
```

2. Set your MySQL credentials in `koneksi.php`.
3. Run `php -S localhost:8000` in this folder and open http://localhost:8000.

Built for local practice. It is not hardened for public hosting.

## Built with

PHP (mysqli), MySQL, HTML.
