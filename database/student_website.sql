CREATE DATABASE IF NOT EXISTS student_website
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_website;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    fullname VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    gender ENUM('Female', 'Male', 'Other', 'Prefer not to say') NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_role (role)
) ENGINE=InnoDB;

-- Create the first admin securely:
-- 1. Register a normal account through the website.
-- 2. In phpMyAdmin, select this database and run:
--    UPDATE users SET role = 'admin' WHERE email = 'your-admin-email@example.com';
-- Never store a plain-text password or allow public registration to choose the admin role.
