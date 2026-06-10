# Online Course Management System

## Overview

Online Course Management System is a web-based application designed to support the management of online learning activities. The system allows users to browse courses, manage enrollments, and interact with educational content through a centralized platform.

This project was developed as part of an academic software development project, with a focus on applying web development principles, database design, and MVC architecture.

---

## Features

### Student Features

* Browse available courses
* View course details
* Register for courses
* Manage enrolled courses
* Access course information

### Instructor Features

* Create and manage courses
* Update course information
* Monitor student enrollments

### Administration Features

* Manage users and permissions
* Manage course data
* Maintain system information

## Project Structure

```text
online_course/
├── app/
├── config/
├── core/
├── public/
├── resources/
│   └── views/
├── online_course_db.sql
├── report_Online_couse.pdf
└── README.md
```

### Directory Description

| Directory              | Description                     |
| ---------------------- | ------------------------------- |
| `app`                  | Application business logic      |
| `config`               | Configuration files             |
| `core`                 | Core framework components       |
| `public`               | Public assets and entry point   |
| `resources/views`      | User interface templates        |
| `online_course_db.sql` | Database schema and sample data |

---

## Database Setup

### Create Database

```sql
CREATE DATABASE online_course_db;
```

### Import Database

```bash
mysql -u root -p online_course_db < online_course_db.sql
```

### Configure Database Connection

Update database credentials in the configuration file according to your local environment.

---

## Installation

### Clone Repository

```bash
git clone https://github.com/thanhLe-tlee/online_course.git
cd online_course
```

### Configure Environment

Update the database configuration.

### Run Application

Use a local web server such as:

* XAMPP
* Laragon
* Apache

Set the `public` directory as the web root if required by your environment.

---

## Learning Outcomes

Through this project, the following concepts were applied:

* MVC architecture
* Web application development
* Database design and normalization
* CRUD operations
* User management
* Software engineering practices
* Version control with Git

---

## Future Improvements

* Authentication and authorization enhancements
* Online payment integration
* Course progress tracking
* Discussion forums
* Certificate generation
* Responsive mobile interface

---

## Author

**Le Quang Thanh**

GitHub: https://github.com/thanhLe-tlee
