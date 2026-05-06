-- ============================================================
-- task_app.sql — Database Setup File
-- ============================================================
-- HOW TO USE THIS FILE:
-- 1. Open your browser and go to: http://localhost/phpmyadmin
-- 2. Click "New" on the left side to create a new database
-- 3. Type "task_app" as the name and click "Create"
-- 4. Click on "task_app" in the left sidebar to open it
-- 5. Click the "Import" tab at the top of the page
-- 6. Click "Choose File" and select this file (task_app.sql)
-- 7. Click "Go" at the bottom — done!
-- ============================================================


-- Create the database (if it does not exist yet)
CREATE DATABASE IF NOT EXISTS task_app;

-- Tell MySQL to use this database for everything below
USE task_app;


-- ============================================================
-- TABLE 1: users
-- Stores every registered account
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    -- id: unique number for each user, increases automatically (1, 2, 3...)

    name       VARCHAR(100) NOT NULL,
    -- name: the user's full name, cannot be empty

    email      VARCHAR(100) NOT NULL UNIQUE,
    -- email: must be unique — no two users can have the same email

    password   VARCHAR(255) NOT NULL,
    -- password: stored as a hash (never plain text)

    role       ENUM('admin', 'user') DEFAULT 'user',
    -- role: can only be 'admin' or 'user', new accounts default to 'user'

    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    -- created_at: automatically saves the date and time the account was created
);


-- ============================================================
-- TABLE 2: tasks
-- Stores every task created by users
-- ============================================================
CREATE TABLE IF NOT EXISTS tasks (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    -- id: unique number for each task

    user_id     INT NOT NULL,
    -- user_id: links this task to the user who created it

    title       VARCHAR(255) NOT NULL,
    -- title: the task name, cannot be empty

    description TEXT,
    -- description: longer details about the task, optional (can be empty)

    due_date    DATE NOT NULL,
    -- due_date: the date the task must be done by (format: YYYY-MM-DD)

    status      ENUM('pending', 'completed') DEFAULT 'pending',
    -- status: either 'pending' or 'completed', new tasks default to 'pending'

    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
    -- created_at: automatically saves when the task was created

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    -- FOREIGN KEY: user_id must match a real user in the users table
    -- ON DELETE CASCADE: if a user is deleted, all their tasks are deleted too
);


-- ============================================================
-- DEFAULT ADMIN ACCOUNT
-- Email:    admin@example.com
-- Password: password
-- ============================================================
-- The long string below is "password" hashed with PHP's password_hash()
-- You cannot use the plain word — it must be this hashed version
INSERT INTO users (name, email, password, role) VALUES (
    'Admin User',
    'admin@example.com',
    '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin'
);


-- ============================================================
-- SAMPLE TASKS (so you can see how the system looks)
-- Feel free to delete these later
-- ============================================================
INSERT INTO tasks (user_id, title, description, due_date, status) VALUES

(1, 'Set up the project',
    'Install XAMPP, import the database, and run the project.',
    '2025-01-01',
    'completed'),
-- This task is completed — it will show a green badge

(1, 'Write project documentation',
    'Create a README file explaining how to use the system.',
    '2025-12-31',
    'pending'),
-- This task is in the future — it will show a yellow Pending badge

(1, 'Review task list',
    'Go through all tasks and update their statuses.',
    CURDATE(),
    'pending'),
-- CURDATE() = today's date — this will show a red Due Today badge

(1, 'Fix login page bug',
    'Investigate the issue with login form validation.',
    '2024-06-15',
    'pending');
-- This date is in the past — it will show a dark Not Completed badge


-- ============================================================
-- All done! Go to: http://localhost/task-app/login.php
-- Login: admin@example.com / password
-- ============================================================
