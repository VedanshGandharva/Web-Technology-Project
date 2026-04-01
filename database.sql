-- ============================================================
-- database.sql
-- EduPulse Feedback System – Database Schema
-- ============================================================
-- HOW TO USE:
--   1. Open phpMyAdmin (http://localhost/phpmyadmin)
--   2. Click "SQL" tab at the top
--   3. Paste this entire file and click "Go"
--   OR run: mysql -u root -p < database.sql
-- ============================================================


-- Step 1: Create the database (if it doesn't already exist)
CREATE DATABASE IF NOT EXISTS edupulse_db
  CHARACTER SET utf8mb4        -- supports all Unicode characters
  COLLATE utf8mb4_unicode_ci;  -- case-insensitive comparison


-- Step 2: Select (use) our database
USE edupulse_db;


-- Step 3: Create the feedback table
-- DROP TABLE IF EXISTS feedback; -- uncomment to reset the table
CREATE TABLE IF NOT EXISTS feedback (

    -- Auto-incrementing primary key: unique ID for each row
    id               INT           NOT NULL AUTO_INCREMENT,

    -- Student & teacher info
    student_name     VARCHAR(100)  NOT NULL,
    teacher_name     VARCHAR(100)  NOT NULL,
    subject          VARCHAR(100)  NOT NULL,

    -- Rating columns: store integers between 1 and 5
    teaching_quality TINYINT       NOT NULL CHECK (teaching_quality BETWEEN 1 AND 5),
    communication    TINYINT       NOT NULL CHECK (communication    BETWEEN 1 AND 5),
    punctuality      TINYINT       NOT NULL CHECK (punctuality      BETWEEN 1 AND 5),
    knowledge        TINYINT       NOT NULL CHECK (knowledge        BETWEEN 1 AND 5),
    engagement       TINYINT       NOT NULL CHECK (engagement       BETWEEN 1 AND 5),

    -- Free-text comments from the student
    comments         TEXT          NOT NULL,

    -- Timestamp: automatically set to the current date/time on INSERT
    submitted_at     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Set 'id' as the primary key
    PRIMARY KEY (id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ──────────────────────────────────────────────────────────
-- OPTIONAL: Insert sample data for testing
-- Run this after creating the table to see data in the view page
-- ──────────────────────────────────────────────────────────

INSERT INTO feedback 
    (student_name, teacher_name, subject, teaching_quality, communication, punctuality, knowledge, engagement, comments)
VALUES
    ('Riya Sharma',    'Mr. Ramesh Gupta',  'Mathematics',    5, 4, 5, 5, 4, 'Excellent teaching style! Concepts explained very clearly.'),
    ('Amit Verma',     'Ms. Priya Nair',    'Physics',        4, 5, 3, 4, 5, 'Very engaging classes. Sometimes classes start late though.'),
    ('Sneha Patel',    'Mr. Arun Kumar',    'Computer Science', 5, 5, 5, 5, 5, 'Best teacher I have had. Makes coding fun and easy.'),
    ('Rohan Mehta',    'Ms. Kavita Singh',  'English',        3, 4, 4, 3, 3, 'Good teacher but could use more interactive activities.'),
    ('Pooja Joshi',    'Mr. Ramesh Gupta',  'Mathematics',    4, 3, 5, 5, 4, 'Very knowledgeable. Wish there were more practice problems.');


-- ──────────────────────────────────────────────────────────
-- USEFUL QUERIES (for reference / learning)
-- ──────────────────────────────────────────────────────────

-- View all feedback
-- SELECT * FROM feedback ORDER BY submitted_at DESC;

-- Count feedback per teacher
-- SELECT teacher_name, COUNT(*) AS total_feedback FROM feedback GROUP BY teacher_name;

-- Average ratings per teacher
-- SELECT 
--     teacher_name,
--     ROUND(AVG(teaching_quality), 1) AS avg_teaching,
--     ROUND(AVG(communication),    1) AS avg_comms,
--     ROUND(AVG(punctuality),      1) AS avg_punctuality,
--     ROUND(AVG(knowledge),        1) AS avg_knowledge,
--     ROUND(AVG(engagement),       1) AS avg_engagement,
--     ROUND(AVG((teaching_quality + communication + punctuality + knowledge + engagement) / 5), 1) AS overall_avg
-- FROM feedback
-- GROUP BY teacher_name
-- ORDER BY overall_avg DESC;
