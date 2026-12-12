-- Lecture 8: database preparation. No existing tables are dropped.
CREATE DATABASE IF NOT EXISTS webdev2_lecture08
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webdev2_lecture08;
CREATE TABLE IF NOT EXISTS students (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    department VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

USE webdev2_lecture08;
INSERT INTO students (name, email, phone, department) VALUES
('Ahmad', 'ahmad@example.com', '0700000001', 'Software Engineering'),
('Sara', 'sara@example.com', NULL, 'Computer Science'),
('Ali', 'ali@example.com', '0700000003', 'Information Technology');
