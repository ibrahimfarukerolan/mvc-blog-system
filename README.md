# 📝 Personal Blog System

## 👨‍💻 Author

**Name:** Ibrahim Faruk Erolan

**Student ID:**73761

**Course:** MVC Web Application Development

**Project Title:** Personal Blog System

---

## 📌 Project Description

The Personal Blog System is a web application developed using **Pure PHP**, **MySQL**, and the **MVC (Model-View-Controller)** architecture pattern.

The purpose of this project is to provide a simple blogging platform where users can register, create posts, interact through comments, and manage content through an administrator dashboard.

The application was developed as a course project for MVC Web Application Development.

---

## 🚀 Technologies Used

* PHP 8.2.12
* MySQL
* Apache (XAMPP)
* Bootstrap 5
* Bootstrap Icons
* PDO (PHP Data Objects)
* Visual Studio Code
* MVC Architecture

---

## ✨ Features

### 🔐 Authentication System

* User Registration
* User Login
* User Logout
* Password Hashing
* Change Password

### 👥 User Roles

* Administrator Role
* Standard User Role
* Role-Based Access Control

### 📰 Blog Posts

* Create Posts
* View Posts
* Edit Posts
* Delete Posts
* Draft / Published Status

### 📂 Categories

* Create Categories
* View Categories
* Edit Categories
* Delete Categories

### 💬 Comments

* Add Comments
* View Comments

### 📊 Admin Dashboard

* Total Users Counter
* Total Posts Counter
* Total Categories Counter
* Total Comments Counter

### 🛡️ Security Features

* SQL Injection Protection (PDO Prepared Statements)
* XSS Protection (htmlspecialchars)
* Session Authentication
* Middleware Protection
* Password Hashing

---

## 🏗️ Project Structure

```text
mvc-blog-system/

├── app/
│   ├── controllers/
│   ├── models/
│   └── views/
│
├── config/
│
├── core/
│
├── public/
│   └── assets/
│
├── routes.php
│
└── README.md
```

---

## ⚙️ Installation Guide

### 1. Install XAMPP

Download and install XAMPP.

### 2. Start Services

Start:

* Apache
* MySQL

### 3. Create Database

Create a database named:

```sql
mvc_blog_system
```

### 4. Import Database Structure

Import the provided SQL script into phpMyAdmin.

### 5. Configure Database Connection

Update:

```text
config/config.php
```

with your MySQL credentials.

### 6. Place Project

Copy the project folder into:

```text
C:\xampp\htdocs\mvc-blog-system
```

### 7. Run Application

Open:

```text
http://localhost/mvc-blog-system/public/index.php
```

---
## Default log'n credentials:
Admin--> Email: admin@gmail.com Password:admin123
User credentials i already created while developing and testing:
User 1 --> Email:davidcroft@testuser.com Password:davidcroft123
User 2 --> Email:thierryhenry@tesuser.com Password:thierryhenry123
User 3 --> Email:elliotalderson@testuser.com Password:elliotalderson123
User 4 --> Email:adamsmith@testuser.com Password:adamsmith123
User 5 --> Email:ilberortayli@testuser.com  Password:ilberortayli123
User 6 --> Email:testuser@testuser.com Password:testuser123
User 7 --> Email:testuser25@gmail.com Password: 15102002
## 📷 Main Modules

### Homepage

![alt text](image.png)

### Authentication

![alt text](image-1.png)
![alt text](image-2.png)
![alt text](image-3.png)
![alt text](image-7.png)
### Posts Module

![alt text](image-8.png)

### Categories Module

![alt text](image-4.png)

### Comments Module

![alt text](image-5.png)

### Admin Dashboard

![alt text](image-6.png)

---

## 🎯 Learning Outcomes

During this project I learned:

* MVC Architecture
* PHP OOP Programming
* Database Design
* CRUD Operations
* Authentication & Authorization
* Session Management
* Security Best Practices
* Bootstrap UI Development

---

## 📄 Conclusion

This project demonstrates the implementation of a complete Personal Blog System using the MVC architectural pattern with PHP and MySQL.

The application follows secure coding practices, responsive design principles, and role-based access control while providing a user-friendly blogging experience.

---

### Developed by Ibrahim Faruk Erolan 73761 © 2026
