# 📝 PHP To-Do List App

A simple **CRUD To-Do List App** built with **native PHP**, **MySQL**, and **Bootstrap 5**.  
Lightweight, easy to understand, and perfect for learning basic PHP and SQL fundamentals.

---

## ⚙️ Requirements

- PHP 8.0+
- MySQL or MariaDB
- Apache or any PHP-supported web server (e.g., XAMPP, Laragon, WAMP)

---

## 🚀 Setup Instructions

1. **Clone this repository**

   ```bash
   git clone https://github.com/<your-username>/<your-repo-name>.git
   cd <your-repo-name>
   ```

2. **Import the database**

   - Open your MySQL client or phpMyAdmin.
   - Create a new database, for example: `todo_app`.
   - Import the provided `database.sql` file into it (if available).

3. **Configure the database connection**

   - Open the file located at:

     ```
     app/config.php
     ```

   - Update the credentials according to your local setup:

     ```php
     $host = "localhost";
     $user = "root";
     $pass = "";
     $db   = "todo_app";
     ```

4. **Run the app**

   - Place the project folder in your web server directory (for example, `htdocs` if you’re using XAMPP).
   - Start Apache and MySQL from your control panel.
   - Open your browser and navigate to:

     ```
     http://localhost/<your-folder-name>/public/
     ```

---

## 💡 Features

- Add, edit, and delete tasks using Bootstrap **modals**
- Tasks stored and managed in a **MySQL database**
- Responsive and clean interface built with **Bootstrap 5**
- Lightweight and **easy to modify or extend**

---

## 📁 Folder Structure

```
.
├── app
│   ├── actions.php          # Handle CRUD logic
│   ├── config.php           # Database connection settings
│   └── templates
│       ├── header.php       # Shared header layout
│       └── footer.php       # Shared footer layout
│
├── public
│   ├── index.php            # Main page
│   ├── assets/              # Bootstrap CSS files
│   └── js/                  # Bootstrap JS files
│
└── README.md
```

---

## 🧠 Notes

This project is made for **learning purposes** — ideal if you want to:

- Practice native PHP CRUD logic
- Understand the basics of working with MySQL
- Learn clean structure and Bootstrap integration

Feel free to **refactor**, **extend**, or use it as a base for more advanced PHP projects.

---

## 📜 License

This project is open-source and available under the **MIT License**.

```

```
