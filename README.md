# Discuss Project

A simple PHP-based Q&A discussion forum.

## Features

- User signup and login
- Ask and answer questions
- Browse questions by category, user, or latest
- Search questions
- Bootstrap 5 styling

## Folder Structure

```
index.php
discuss.sql
client/
    answer.php
    ask.php
    category.php
    categorylist.php
    commonfile.php
    header.php
    login.php
    question.php
    questiondetails.php
    signup.php
common/
    db.php
public/
    logo.jpg
    style.css
server/
    request.php
```

## Setup

1. **Clone this repository.**
2. **Database Setup:**
    - Open phpMyAdmin or your MySQL client.
    - Create a database named `discuss`.
    - Import the provided [`discuss.sql`](discuss.sql) file to create tables and sample data.
3. **Configure Database Connection:**
    - Update database credentials in [`common/db.php`](common/db.php) if needed.
4. **Run the Project:**
    - Place the project in your web server root (e.g., `htdocs` for XAMPP).
    - Access the app at `http://localhost/discuss`.

## Database Structure

- **users**: Stores user info (`id`, `username`, `email`, `password`, `address`)
- **category**: Stores question categories
- **questions**: Stores questions (`id`, `title`, `description`, `categoryid`, `userid`)
- **answers**: Stores answers to questions

## Dependencies

- PHP 7+
- MySQL/MariaDB
- [Bootstrap 5](https://getbootstrap.com/)