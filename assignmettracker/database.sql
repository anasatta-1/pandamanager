-- University Assignment, Task & Exam Tracker Database
-- Run this SQL file in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS assignment_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE assignment_tracker;

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    code VARCHAR(100),
    color VARCHAR(7) DEFAULT '#dc2626',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tasks table (updated to use course_id)
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    type ENUM('assignment', 'exam', 'task') NOT NULL DEFAULT 'task',
    course_id INT NOT NULL,
    priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    due_date DATETIME NOT NULL,
    status ENUM('pending', 'completed') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_due_date (due_date),
    INDEX idx_priority (priority),
    INDEX idx_course_id (course_id),
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample courses
INSERT INTO courses (name, code, color) VALUES
('Mathematics 101', 'MATH101', '#dc2626'),
('World History', 'HIST101', '#fbbf24'),
('Chemistry 201', 'CHEM201', '#10b981'),
('English Literature', 'ENGL201', '#3b82f6'),
('Physics 101', 'PHYS101', '#8b5cf6')
ON DUPLICATE KEY UPDATE name=name;

-- Sample data (optional - for testing)
-- Note: These will only work if the courses above exist
INSERT INTO tasks (title, description, type, course_id, priority, due_date, status) 
SELECT 
    'Math Assignment 1', 
    'Complete exercises 1-10 from chapter 5', 
    'assignment', 
    (SELECT id FROM courses WHERE name = 'Mathematics 101' LIMIT 1),
    'high', 
    DATE_ADD(NOW(), INTERVAL 3 DAY), 
    'pending'
WHERE EXISTS (SELECT 1 FROM courses WHERE name = 'Mathematics 101');

INSERT INTO tasks (title, description, type, course_id, priority, due_date, status) 
SELECT 
    'History Midterm', 
    'Study chapters 1-5 for midterm exam', 
    'exam', 
    (SELECT id FROM courses WHERE name = 'World History' LIMIT 1),
    'high', 
    DATE_ADD(NOW(), INTERVAL 7 DAY), 
    'pending'
WHERE EXISTS (SELECT 1 FROM courses WHERE name = 'World History');

INSERT INTO tasks (title, description, type, course_id, priority, due_date, status) 
SELECT 
    'Lab Report', 
    'Write lab report for chemistry experiment', 
    'assignment', 
    (SELECT id FROM courses WHERE name = 'Chemistry 201' LIMIT 1),
    'medium', 
    DATE_ADD(NOW(), INTERVAL 5 DAY), 
    'pending'
WHERE EXISTS (SELECT 1 FROM courses WHERE name = 'Chemistry 201');
