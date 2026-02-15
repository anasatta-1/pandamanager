-- Migration script to update existing database
-- Run this if you already have the old database structure

USE assignment_tracker;

-- Create courses table if it doesn't exist
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL UNIQUE,
    code VARCHAR(100),
    color VARCHAR(7) DEFAULT '#dc2626',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Migrate existing course names to courses table
INSERT INTO courses (name, code)
SELECT DISTINCT course as name, NULL as code
FROM tasks
WHERE course IS NOT NULL AND course != ''
ON DUPLICATE KEY UPDATE name=name;

-- Add course_id column to tasks table
ALTER TABLE tasks ADD COLUMN course_id INT AFTER course;

-- Update course_id based on course name
UPDATE tasks t
INNER JOIN courses c ON t.course = c.name
SET t.course_id = c.id
WHERE t.course_id IS NULL;

-- Make course_id NOT NULL after migration
ALTER TABLE tasks MODIFY COLUMN course_id INT NOT NULL;

-- Add foreign key constraint
ALTER TABLE tasks 
ADD CONSTRAINT fk_task_course 
FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE RESTRICT;

-- Add index
ALTER TABLE tasks ADD INDEX idx_course_id (course_id);

-- Note: Keep the old 'course' column for now, you can drop it later after verifying everything works
-- ALTER TABLE tasks DROP COLUMN course;

