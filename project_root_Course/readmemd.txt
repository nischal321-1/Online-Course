# Online Course Management System

This is a simple PHP + MySQL web app for managing online courses, instructors, and student enrollments.  
It was built as a backend assignment to practice CRUD, database handling, security basics, search, and a bit of Ajax.

---

## 1. What this project does

- Manage **courses** (add, edit, delete, list).
- Manage **instructors**.
- Enroll **students** into courses.
- Search courses by different criteria.
- Use Ajax for:
  - Live course search.
  - Auto-filling instructor details when assigning to a course.

The goal is to look like a small real-world admin tool, not just separate test scripts.

---

## 2. How to run it

### Requirements

- PHP 7.4+ or 8.x with PDO MySQL enabled  
- MySQL or MariaDB  
- A web server (Apache with something like XAMPP/LAMP/WAMP, or the school’s student server)

### Database setup

1. Create the database:

CREATE DATABASE online_course_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

2. Inside that database, create the tables:

CREATE TABLE instructors (
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(150) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
expertise VARCHAR(150) DEFAULT NULL
);

CREATE TABLE courses (
id INT AUTO_INCREMENT PRIMARY KEY,
title VARCHAR(255) NOT NULL,
category VARCHAR(100) NOT NULL,
level ENUM('Beginner','Intermediate','Advanced') NOT NULL,
description TEXT,
instructor_id INT DEFAULT NULL,
created_at DATETIME NOT NULL,
CONSTRAINT fk_courses_instructor
FOREIGN KEY (instructor_id) REFERENCES instructors(id)
ON DELETE SET NULL
);

CREATE TABLE enrollments (
id INT AUTO_INCREMENT PRIMARY KEY,
course_id INT NOT NULL,
student_name VARCHAR(150) NOT NULL,
student_email VARCHAR(150) NOT NULL,
enrolled_at DATETIME NOT NULL,
CONSTRAINT fk_enrollments_course
FOREIGN KEY (course_id) REFERENCES courses(id)
ON DELETE CASCADE
);

3. Optionally insert a few instructors and courses for testing.

4. Open `config/db.php` and set your database credentials:

$host = 'localhost';
$db   = 'online_course_db';
$user = 'root';
$pass = '';

3. Project structure

Files are organised like this:

project_root/
│── config/
│ └── db.php
│
│── includes/
│ ├── init.php
│ ├── functions.php
│ ├── header.php
│ └── footer.php
│
│── public/
│ ├── index.php
│ ├── add_course.php
│ ├── edit_course.php
│ ├── delete_course.php
│ ├── enroll_student.php
│ ├── enrollments.php
│ ├── instructors.php
│ ├── search.php
│ ├── ajax_course_search.php
│ └── ajax_instructor_autofill.php
│
└── assets/
├── css/
│ └── style.css
└── js/
└── app.js

On a real server, the web root should point to the `public/` folder, so the main entry is `public/index.php`.

4. How to use the app

1. Open `index.php` in your browser (for example:  
   `http://localhost/online-course-management/public/index.php`).

2. Go to **Instructors**:
   - Add a few instructors with name, email, and expertise.

3. Go to **Add Course**:
   - Create some courses (title, category, level, description).
   - Optionally assign an instructor to each course.

4. On the **Courses** page:
   - See all courses in a table.
   - Use the **Enroll** link to enroll a student in a course.
   - Use **Edit** / **Delete** actions to update or remove a course.

5. On **Enrollments**:
   - See which students are enrolled in which courses, with their email and date.

6. On **Search**:
   - Filter courses by keyword, category, level, or instructor.

7. Try the Ajax features:
   - On the Courses page, type in the “Live search” box to see instant results.
   - On the Add/Edit Course page, when you select an instructor, their email and expertise can be auto-filled.

5. Security and good practices used

The project is small, but it tries to follow some basic best practices:

- **Prepared statements** everywhere for database queries (protection against SQL injection).
- **`htmlspecialchars()`** wrapper function when outputting dynamic data (helps prevent XSS).
- **CSRF tokens** on forms that change data (basic CSRF protection).
- **Server-side validation** for required fields and emails.
- **Sessions** used for:
  - CSRF token storage.
  - Flash messages (success/error notices after actions).

You can extend this with real user login and more detailed validation if needed.

6. Known limitations

- There is no login or user roles; anyone who can access the pages can manage data.
- Enrollments are shown in one simple list; no pagination or filters yet.
- Client-side (JavaScript) validation is very basic; most checks are on the server side.
