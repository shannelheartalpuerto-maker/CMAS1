-- Create Database
DROP DATABASE IF EXISTS clmas_db;
CREATE DATABASE clmas_db;
USE clmas_db;

-- Users Table
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id VARCHAR(50) PRIMARY KEY,
    email VARCHAR(100) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'student', 'faculty') NOT NULL DEFAULT 'student',
    password VARCHAR(255) NOT NULL,
    verification_token VARCHAR(255) DEFAULT NULL,
    is_verified TINYINT(1) DEFAULT 1,
    first_login TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Attendance Logs Table
DROP TABLE IF EXISTS attendance_logs;
CREATE TABLE attendance_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    time_in DATETIME NOT NULL,
    time_out DATETIME NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Activity Logs Table
CREATE TABLE IF NOT EXISTS activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    action VARCHAR(50) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Feedback Table
CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id VARCHAR(50) NOT NULL,
    rating INT NOT NULL,
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Password Resets Table
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed Data (Default Accounts)
-- Password for admin is 'admin'
-- Password for students is '123'
INSERT IGNORE INTO users (id, email, name, role, password) VALUES 
('admin', 'admin@clmas.com', 'Administrator', 'admin', '$2y$10$Epf4wyjfwo7ZIqlJ2q.PDeQpEeTgSP/OP42e6wRbZmICMPC1KiEHq'),
('student1', 'student1@clmas.com', 'James Lowell Jugarap', 'student', '$2y$10$UMs8FkBlhL2YTs6qb6HTrehP51qM9AWWK2S.1WAvDdqbz13kdWcWS'),
('student2', 'student2@clmas.com', 'Mark Lee Lucero', 'student', '$2y$10$UMs8FkBlhL2YTs6qb6HTrehP51qM9AWWK2S.1WAvDdqbz13kdWcWS'),
('student3', 'student3@clmas.com', 'Carl Pino', 'student', '$2y$10$UMs8FkBlhL2YTs6qb6HTrehP51qM9AWWK2S.1WAvDdqbz13kdWcWS'),
('student4', 'student4@clmas.com', 'Jake Tolin', 'student', '$2y$10$UMs8FkBlhL2YTs6qb6HTrehP51qM9AWWK2S.1WAvDdqbz13kdWcWS');
