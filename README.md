# BookNest – Library Management System

BookNest is a beginner-friendly PHP and MySQL mini project for managing a small library collection. It is built with vanilla PHP, PDO, HTML, CSS, and MySQL and runs locally with XAMPP.

## Features
- Admin login and logout using PHP sessions
- Password hashing and verification
- Add, view, search, edit, and delete book records
- Prepared SQL statements through PDO
- Form validation and CSRF token checks
- CSV export of the book collection
- Responsive dashboard layout

## Requirements
- XAMPP (Apache, PHP 8+, MySQL)
- A web browser

## Setup on Windows
1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Copy the `BookNest_Library_Management_System` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`.
4. Select **Import**, choose `database/schema.sql`, and run the import. The SQL file creates the `booknest_db` database and its tables.
5. Open `config/database.php`. For a default XAMPP installation, the database username is `root` and the password is blank. Change these values if your local MySQL setup is different.
6. Visit `http://localhost/BookNest_Library_Management_System/setup_admin.php` once to create the starter admin account.
7. Delete `setup_admin.php` after the account is created.
8. Open `http://localhost/BookNest_Library_Management_System/login.php`.

## Starter login
- Username: `admin`
- Password: `BookNest@123`

Change the starter password before using this project beyond local practice. This starter project is intended for learning and local demonstration, not direct production deployment.

## Project structure
```text
BookNest_Library_Management_System/
├── assets/
│   └── style.css
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── book_add.php
├── book_delete.php
├── book_edit.php
├── dashboard.php
├── export.php
├── login.php
├── logout.php
├── setup_admin.php
└── README.md
```

## PHP concepts demonstrated
| Topic | Where it is used |
|---|---|
| Variables, conditions, functions | Throughout the PHP pages and `includes/functions.php` |
| Forms and `$_POST` | Login and book add/edit forms |
| `$_GET` | Search and selecting a book to edit |
| `$_SESSION` | Login state, CSRF token, and flash messages |
| Arrays | Form values, query results, and validation errors |
| PDO and prepared statements | `config/database.php` and database queries |
| Password hashing | `password_hash()` and `password_verify()` |
| File handling / CSV output | `export.php` |
| Date and time | CSV filename and database timestamps |
| Reusable includes | `includes/header.php` and `includes/footer.php` |

## Suggested manual tests
1. Sign in with the starter account.
2. Add a book and confirm it appears on the dashboard.
3. Search by title or author.
4. Edit the book and confirm the changes.
5. Export the collection to CSV.
6. Delete the test book.
7. Log out and confirm the dashboard redirects to the login page.

## Security notes
- Database queries use PDO prepared statements.
- User-entered text is escaped before HTML output.
- Passwords are stored as hashes, not plain text.
- State-changing forms validate a session CSRF token.
- Delete actions use POST rather than a URL query.
- The setup script should be deleted after initial setup.

---
Created as an independent PHP learning mini project.
