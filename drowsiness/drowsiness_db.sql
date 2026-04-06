-- ============================================
-- Drowsiness Detection System - Database Setup
-- Import this file via phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS drowsiness_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE drowsiness_db;

-- -----------------------------------------------
-- Users table
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    emergency_email VARCHAR(150),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- Drowsiness Alerts table
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    alert_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- -----------------------------------------------
-- Sample demo user (password: admin123)
-- -----------------------------------------------
INSERT INTO users (name, email, password, phone, emergency_email)
VALUES (
    'Demo Driver',
    'demo@drowsy.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    '9876543210',
    'emergency@drowsy.com'
);
