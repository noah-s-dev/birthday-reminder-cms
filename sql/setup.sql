-- Birthday Reminder CMS Database Setup
-- This file creates the necessary database and tables for the Birthday Reminder CMS

-- Create database
CREATE DATABASE IF NOT EXISTS birthday_reminder_cms;
USE birthday_reminder_cms;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create birthdays table
CREATE TABLE IF NOT EXISTS birthdays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    birth_date DATE NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    notes TEXT,
    relationship VARCHAR(50),
    reminder_days_before INT DEFAULT 7,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_birth_date (birth_date),
    INDEX idx_name (name)
);

-- Create reminders table for tracking sent notifications
CREATE TABLE IF NOT EXISTS reminders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    birthday_id INT NOT NULL,
    user_id INT NOT NULL,
    reminder_date DATE NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reminder_type ENUM('dashboard', 'email') DEFAULT 'dashboard',
    FOREIGN KEY (birthday_id) REFERENCES birthdays(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_reminder (birthday_id, reminder_date, reminder_type)
);

-- Insert sample data for testing
-- Demo user credentials:
-- demo_user / demo123
-- admin / admin123  
-- test_user / test123
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('demo_user', 'demo@example.com', '$2y$10$UnuxorTLrmlLxAPJlDnaC.2iv7yGsLg4dKIfv6RfJzF2y6RQOOZXK', 'Demo', 'User'),
('admin', 'admin@example.com', '$2y$10$o.Wb79AdZfFdnZr1u4VHUOCZZkMltg0ANQVl1dQnKflygobY6P9g.', 'Admin', 'User'),
('test_user', 'test@example.com', '$2y$10$DDMi4r9HXdZrFJ8zZcNONOJsaf9QmrnR0eLgJVqLwOV/Do6UVaike', 'Test', 'User');

-- Get the user IDs for sample data
SET @demo_user_id = (SELECT id FROM users WHERE username = 'demo_user');
SET @admin_user_id = (SELECT id FROM users WHERE username = 'admin');
SET @test_user_id = (SELECT id FROM users WHERE username = 'test_user');

-- Insert sample birthday data
INSERT INTO birthdays (user_id, name, birth_date, email, relationship, notes) VALUES
(@demo_user_id, 'John Smith', '1990-03-15', 'john@example.com', 'Friend', 'College buddy'),
(@demo_user_id, 'Sarah Johnson', '1985-07-22', 'sarah@example.com', 'Family', 'Sister'),
(@admin_user_id, 'Mike Wilson', '1992-12-08', 'mike@example.com', 'Colleague', 'Work teammate'),
(@admin_user_id, 'Emma Davis', '1988-05-30', 'emma@example.com', 'Friend', 'Neighbor'),
(@test_user_id, 'David Brown', '1995-09-12', 'david@example.com', 'Family', 'Cousin');

