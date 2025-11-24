-- SQL script for apply.php functionality

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS final_web;
USE final_web;

-- Create applications table
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    mobile VARCHAR(20) NOT NULL,
    cover_letter TEXT,
    resume_path VARCHAR(255),
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Example insert statement
INSERT INTO applications (name, email, mobile, cover_letter, resume_path)
VALUES ('John Doe', 'john@example.com', '1234567890', 'This is my cover letter.', 'uploads/sample_resume.pdf');
