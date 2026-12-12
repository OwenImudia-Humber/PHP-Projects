# Recipe Box – PHP and MySQL Application

## Overview

Recipe Box is a database-driven web application developed
using PHP and MySQL.

The application allows an administrator to manage a
collection of recipes through a simple interface.

## Technologies Used

- PHP
- MySQL
- PDO
- HTML5
- CSS3
- XAMPP
- Object-Oriented Programming

## Features

- Administrator authentication
- Recipe management (CRUD)
- Cuisine categorization
- Cuisine filtering
- Server-side form validation
- Prepared SQL statements
- PHP sessions
- Cookie-based filter preferences
- Object-oriented PHP classes

## Database Structure

The application uses three tables:

- recipes
- cuisines
- administrators

The recipes table is connected to the cuisines
table through a foreign key.

## Installation

1. Install XAMPP.
2. Start Apache and MySQL.
3. Import recipe_box.sql through phpMyAdmin.
4. Copy database.example.php to database.php.
5. Update the database credentials.
6. Place RecipeBox inside htdocs.
7. Open the application through localhost.

## Administrator Login

The initial administrator account is created
through the SQL setup script.

## Purpose

Developed as an individual CPAN204 PHP and MySQL
mini project at Humber Polytechnic.
