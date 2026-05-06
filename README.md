# Task Management System
### Pure PHP + Bootstrap 5 + MySQL

---

## What This Project Does

This is a simple **Task Management System** where users can:
- Register and login to their account
- Create, edit, and delete tasks
- Mark tasks as completed or pending
- Search tasks by title or due date
- See color-coded badges based on due dates

Admin users can see and manage **all tasks** from every user.
Regular users can only see and manage **their own tasks**.

---

## Files in This Project

```
task-app/
│
├── task_app.sql        <-- Import this into phpMyAdmin FIRST
│
├── db.php              <-- Database connection (edit your password here)
├── auth.php            <-- Login/session helper functions
├── header_layout.php   <-- Top of every page (navbar + HTML head)
|
│
├── login.php           <-- Login page
├── register.php        <-- Register new account page
├── logout.php          <-- Logs out and redirects to login
│
├── tasks.php           <-- Main task list page
├── task_create.php     <-- Create a new task
├── task_edit.php       <-- Edit an existing task
├── task_delete.php     <-- Deletes a task
├── task_toggle.php     <-- Switches task between pending and completed
│
└── reset_admin_password.php  <-- ONE-TIME SCRIPT: Reset admin password (delete after use)
```

---

## How to Install and Run

### Step 1 — Install XAMPP
- Download XAMPP from: https://www.apachefriends.org
- Install it and open the **XAMPP Control Panel**
- Click **Start** next to **Apache**
- Click **Start** next to **MySQL**
- Both should show green when running

---

### Step 2 — Copy Project Files
Copy the **task-app** folder into this location:
```
C:\xampp\htdocs\task-app\
```
Your files should be at paths like:
```
C:\xampp\htdocs\task-app\login.php
C:\xampp\htdocs\task-app\tasks.php
```

---

### Step 3 — Import the Database
1. Open your browser and go to:
```
http://localhost/phpmyadmin
```
2. Click **"New"** on the left sidebar
3. Type `task_app` as the database name and click **"Create"**
4. Click on **task_app** in the left sidebar to open it
5. Click the **"Import"** tab at the top
6. Click **"Choose File"** and select the `task_app.sql` file
7. Scroll down and click **"Go"**

You should see a success message. The tables and admin account are now ready.

---

### Step 4 — Check Your Database Password
Open `db.php` and check these lines:

```php
$host     = "localhost"; // Leave this as localhost
$dbname   = "task_app";  // Leave this as task_app
$username = "root";      // Leave this as root
$password = "";          // Add your password here if you set one
```

> XAMPP default MySQL password is empty — just leave it blank.

---

### Step 5 — Open the Project
Go to:
```
http://localhost/task-app/login.php
```

Login with the default admin account:

| Field    | Value             |
|----------|-------------------|
| Email    | admin@example.com |
| Password | password          |

---

## Reset Admin Password (One-Time Setup)

If you ever forget the admin password or need to reset it, follow these steps:

### Step 1 — Open Reset Script
Go to your browser and open:
```
http://localhost/task-app/reset_admin_password.php
```

### Step 2 — Click Reset Button
Click the **"Reset Admin Password"** button to reset the admin password to `password`.

### Step 3 — Login with Default Credentials
Use these credentials to login:
```
Email    : admin@example.com
Password : password
```

### Step 4 — Delete the Reset Script
**IMPORTANT:** After resetting the password, delete the `reset_admin_password.php` file from your project folder for security. This script should only be used once during setup.

> **Security Note:** This script should only be used during initial setup. For production environments, consider removing this file or protecting it with additional authentication.

---

## Badge Colors Explained

| Color  | Badge Label   | Meaning                                   |
|--------|---------------|-------------------------------------------|
| Green  | Completed     | Task has been marked as done              |
| Yellow | Pending       | Task is upcoming (due date is in future)  |
| Red    | Due Today     | Task is due today and not done yet        |
| Dark   | Not Completed | Task is overdue (past due, still pending) |

---

## User Roles

| Action           | Regular User   | Admin     |
|------------------|----------------|-----------|
| See tasks        | Own tasks only | All tasks |
| Create task      | Yes            | Yes       |
| Edit task        | Own tasks only | All tasks |
| Delete task      | Own tasks only | All tasks |
| Toggle status    | Own tasks only | All tasks |
| See Owner column | No             | Yes       |
| Admin badge      | No             | Yes       |

---

## Search Feature

On the task list page there is a search bar with two options:
- **Search by Title** — finds tasks where the title contains what you typed
- **Search by Due Date** — finds tasks with that exact due date

You can use both at the same time. Click **Clear** to reset all filters.

---

## Common Problems and Fixes

**Problem:** "Could not connect to database"
**Fix:** Open `db.php` and check username and password. Make sure MySQL is running in XAMPP.

**Problem:** "Table not found"
**Fix:** Make sure you imported `task_app.sql` into the `task_app` database in phpMyAdmin.

**Problem:** Login does not work
**Fix:** Make sure you imported `task_app.sql` — it creates the admin account automatically. If you still can't login, use the reset script (see section: "Reset Admin Password (One-Time Setup)").

**Problem:** Admin password is forgotten or incorrect
**Fix:** Use the `reset_admin_password.php` script to reset it back to the default `password`. See the "Reset Admin Password (One-Time Setup)" section above.

**Problem:** Page not found (404 error)
**Fix:** Make sure the project folder is inside `C:\xampp\htdocs\` and Apache is running.

---

## Default Login

```
URL      : http://localhost/task-app/login.php
Email    : admin@example.com
Password : password
```
