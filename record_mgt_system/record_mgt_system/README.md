# Simple PHP OOP-MySQLi CRUD System

## Overview
This project is a simple CRUD (Create, Read, Update, Delete) application built with PHP (OOP style) using MySQLi.
It demonstrates:
- OOP-based database connection and record management.
- Use of prepared statements (used for insert and update operations).
- Basic error handling and proper connection closing.
- Simple HTML forms for user interaction.

## Setup
1. Place the project folder inside your web server's document root (e.g., `htdocs` for XAMPP or `www` for WAMP).
2. Create a MySQL database and import the SQL script found at `sql/db.sql`.
3. Update database credentials in `config/Database.php`.
4. Access the app via `http://localhost/crud_system/` (or appropriate URL).

## Files
- `index.php` - View all records and links to create/edit/delete.
- `create.php` - Form & handler to insert new record.
- `edit.php` - Form & handler to update a record.
- `delete.php` - Delete a record (via GET id).
- `config/Database.php` - OOP MySQLi database connection class.
- `classes/Record.php` - OOP record operations (CRUD).
- `sql/db.sql` - SQL script to create the database and table.

## Notes
- Prepared statements are used for insert and update operations to prevent SQL injection.
- Connections are closed after operations.
