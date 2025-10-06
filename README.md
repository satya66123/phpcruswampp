# 🧠 Simple PHP + MySQL CRUD Application (Using WAMP)

A lightweight CRUD (Create, Read, Update, Delete) app built using **Core PHP (no frameworks)** and **MySQLi**.  
Designed to run easily on **WAMP Server** or **XAMPP**.

---

## 🚀 Features

- ✅ Create, Read, Update, and Delete users  
- ✅ Email field is **unique** (no duplicates allowed)  
- ✅ Built using simple `mysqli` (no PDO, no frameworks)  
- ✅ Fully functional web interface  
- ✅ Works with **WAMP** / **XAMPP** / **LAMP**

---

## 🧱 Technologies Used

| Layer | Technology |
|--------|-------------|
| **Frontend** | HTML, CSS (inline) |
| **Backend** | Core PHP (MySQLi procedural) |
| **Database** | MySQL |
| **Server** | WAMP / XAMPP (Apache + MySQL) |

---

## 📁 Folder Structure

php-crud/
├── db.php # Database connection
├── index.php # Home page (list + form)
├── create.php # Insert record
├── update.php # Update record
└── delete.php # Delete record

yaml
Copy code

---

## ⚙️ Setup Instructions

### 1️⃣ Install & Run WAMP Server
- Download and install [WAMP](https://www.wampserver.com/en/)
- Start Apache and MySQL services

---

### 2️⃣ Create Database & Table

Open **phpMyAdmin** → SQL tab → Paste and execute:

```sql
CREATE DATABASE IF NOT EXISTS mern_crud_php;
USE mern_crud_php;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(191) NOT NULL,
  UNIQUE KEY (email)
);
3️⃣ Place Files in WAMP Directory
Copy your project folder (php-crud) into:

makefile
Copy code
C:\wamp64\www\
Then visit in your browser:

arduino
Copy code
http://localhost/php-crud/index.php
4️⃣ Configure Database (if needed)
Edit db.php file:

php
Copy code
$host = '127.0.0.1';
$user = 'root';
$pass = ''; // default for WAMP
$db   = 'mern_crud_php';
🧠 How It Works
index.php shows all users in a table and has a form for adding or editing.

create.php inserts new users after checking if the email already exists.

update.php edits an existing record (also checks for duplicate email).

delete.php removes a user from the database.

Data is displayed live when the page reloads.

📸 Sample Output
sql
Copy code
| No | Name        | Email               | Actions         |
|----|--------------|---------------------|-----------------|
| 1  | John Doe     | john@example.com    | [Edit] [Delete] |
| 2  | Jane Smith   | jane@example.com    | [Edit] [Delete] |
⚠️ Common Issues
Problem	Fix
Access denied for user 'root'@'localhost'	Check WAMP MySQL password in db.php
Email already exists!	The email is unique — use another email
Blank page	Turn on PHP errors in WAMP or check Apache error log

🧱 Future Improvements
Add AJAX for live updates (no page reloads)

Use prepared statements (secure SQL queries)

Add Bootstrap styling

Add search & pagination

👨‍💻 Author
Your Name
📧 satya srinath
🌐 GitHub: @satya66123

🪪 License
This project is open-source under the MIT License — free to use, modify, and distribute.







