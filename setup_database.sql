-- =============================================
-- DATABASE SETUP SCRIPT
-- Run this in phpMyAdmin's SQL tab
-- This creates the database and contacts table
-- =============================================

-- Step 1: Create the database
CREATE DATABASE IF NOT EXISTS portfolio_db;

-- Step 2: Select/Use the database
USE portfolio_db;

-- Step 3: Create the contacts table
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,    -- Unique ID for each record
    name VARCHAR(100) NOT NULL,           -- Contact person's name
    email VARCHAR(100) NOT NULL,          -- Contact email address
    subject VARCHAR(200) DEFAULT '',      -- Message subject
    inquiry_type VARCHAR(50) DEFAULT 'general',  -- Type: general/project/hiring
    message TEXT NOT NULL,                -- The message content
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP  -- Auto timestamp
);

-- Step 4: Insert sample data (optional)
INSERT INTO contacts (name, email, subject, inquiry_type, message) VALUES
('John Doe', 'john@example.com', 'Hello', 'general', 'This is a test message!'),
('Jane Smith', 'jane@example.com', 'Project Inquiry', 'project', 'I would like to discuss a web project.'),
('Bob Wilson', 'bob@example.com', 'Job Opportunity', 'hiring', 'We have an opening for a web developer.');

-- Verify: Show all records
SELECT * FROM contacts;
