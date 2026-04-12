-- SQL schema for Placement Management System
-- Import this file into MySQL (phpMyAdmin) to create database and tables.

CREATE DATABASE IF NOT EXISTS placement_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE placement_system;

-- Admin table for authentication
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Default admin user: username=admin, password=admin123
INSERT INTO admin (username, password)
VALUES (
    'admin',
    '$2y$10$wF8bWQf7C2WzPP.7SAV9rO3Wv8OYe/g4D5y8S9Rv1i6VYw9v6XkMC'
) ON DUPLICATE KEY UPDATE username=username;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    branch VARCHAR(50),
    cgpa DECIMAL(4,2),
    skills TEXT,
    resume_path VARCHAR(255),
    graduation_year VARCHAR(10),
    placement_status VARCHAR(20) DEFAULT 'Not Placed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Companies table
CREATE TABLE IF NOT EXISTS companies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_id VARCHAR(50) NOT NULL UNIQUE,
    company_name VARCHAR(150) NOT NULL,
    industry VARCHAR(100),
    location VARCHAR(100),
    package DECIMAL(10,2),
    eligibility_cgpa DECIMAL(4,2),
    job_role VARCHAR(100),
    deadline DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Applications table
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    company_id INT NOT NULL,
    application_date DATE NOT NULL,
    status ENUM('Applied','Shortlisted','Selected','Rejected') DEFAULT 'Applied',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_app_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_app_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

-- Placements table
CREATE TABLE IF NOT EXISTS placements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    company_id INT NOT NULL,
    placement_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_place_student FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    CONSTRAINT fk_place_company FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE
);

