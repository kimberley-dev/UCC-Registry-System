-- Database schema for UCC Registry Department

-- Create database
CREATE DATABASE IF NOT EXISTS College;
USE College;

-- Students table
CREATE TABLE students (
    student_id VARCHAR(20) PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    last_name VARCHAR(50) NOT NULL,
    personal_email VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL,
    mobile_phone VARCHAR(20),
    home_phone VARCHAR(20),
    work_phone VARCHAR(20),
    home_address TEXT,
    next_of_kin VARCHAR(100),
    next_of_kin_phone VARCHAR(20),
    program_of_study VARCHAR(100),
    gpa DECIMAL(3,2),
    password VARCHAR(100) NOT NULL DEFAULT 'student123'
);

-- Lecturers table
CREATE TABLE lecturers (
    lecturer_id VARCHAR(20) PRIMARY KEY,
    title VARCHAR(10),
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    department VARCHAR(50),
    position ENUM('adjunct', 'staff') NOT NULL,
    password VARCHAR(100) NOT NULL DEFAULT 'lecturer123'
);

-- Courses table
CREATE TABLE courses (
    course_code VARCHAR(20) PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    credits INT NOT NULL,
    degree_level VARCHAR(50),
    prerequisites TEXT
);

-- Course schedule table
CREATE TABLE course_schedule (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    semester VARCHAR(20) NOT NULL,
    year INT NOT NULL,
    section VARCHAR(10) NOT NULL,
    lecturer_id VARCHAR(20) NOT NULL,
    day VARCHAR(10) NOT NULL,
    time VARCHAR(20) NOT NULL,
    location VARCHAR(50) NOT NULL,
    FOREIGN KEY (course_code) REFERENCES courses(course_code),
    FOREIGN KEY (lecturer_id) REFERENCES lecturers(lecturer_id)
);

-- Course enrollments table
CREATE TABLE course_enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    semester VARCHAR(20) NOT NULL,
    year INT NOT NULL,
    coursework_grade DECIMAL(5,2),
    final_grade DECIMAL(5,2),
    overall_grade DECIMAL(5,2),
    FOREIGN KEY (course_code) REFERENCES courses(course_code),
    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

-- Administrators table
CREATE TABLE administrators (
    admin_id VARCHAR(20) PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL DEFAULT 'admin123'
);

-- Reports table
CREATE TABLE reports (
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    report_type VARCHAR(50) NOT NULL,
    generated_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    report_data TEXT,
    generated_by VARCHAR(20) NOT NULL,
    FOREIGN KEY (generated_by) REFERENCES administrators(admin_id)
);

-- Insert test data for administrators
INSERT INTO administrators (admin_id, first_name, last_name, email) VALUES
('A1001', 'John', 'Smith', 'john.smith@ucc.edu.jm'),
('A1002', 'Sarah', 'Johnson', 'sarah.johnson@ucc.edu.jm');

-- Insert test data for lecturers
INSERT INTO lecturers (lecturer_id, title, first_name, last_name, department, position) VALUES
('L2001', 'Dr.', 'Cecil', 'White', 'Information Technology', 'staff'),
('L2002', 'Prof.', 'Mary', 'Brown', 'Mathematics', 'staff'),
('L2003', 'Mr.', 'Robert', 'Davis', 'Computer Science', 'adjunct');

-- Insert test data for students
INSERT INTO students (student_id, first_name, middle_name, last_name, personal_email, student_email, mobile_phone, program_of_study, gpa) VALUES
('S1001', 'Michael', 'James', 'Johnson', 'michael.j@gmail.com', 's1001@student.ucc.edu.jm', '8765551234', 'BSc Information Technology', 3.45),
('S1002', 'Emily', 'Rose', 'Williams', 'emily.w@gmail.com', 's1002@student.ucc.edu.jm', '8765555678', 'BSc Computer Science', 3.78),
('S1003', 'David', 'Alexander', 'Brown', 'david.b@gmail.com', 's1003@student.ucc.edu.jm', '8765559012', 'BSc Information Technology', 2.89),
('S1004', 'Sarah', 'Elizabeth', 'Miller', 'sarah.m@gmail.com', 's1004@student.ucc.edu.jm', '8765553456', 'BSc Data Science', 3.92),
('S1005', 'Daniel', 'Thomas', 'Wilson', 'daniel.w@gmail.com', 's1005@student.ucc.edu.jm', '8765557890', 'BSc Computer Science', 3.15);

-- Insert test data for courses
INSERT INTO courses (course_code, title, credits, degree_level, prerequisites) VALUES
('ITT419', 'Enterprise Application Development', 3, 'Undergraduate', 'ITT315, ITT317'),
('MAT101', 'Mathematics Fundamentals', 4, 'Undergraduate', NULL),
('ENG101', 'English Composition', 3, 'Undergraduate', NULL),
('ITT315', 'Database Systems', 3, 'Undergraduate', 'ITT200'),
('ITT317', 'Web Development', 3, 'Undergraduate', 'ITT200');

-- Insert test data for course schedule
INSERT INTO course_schedule (course_code, semester, year, section, lecturer_id, day, time, location) VALUES
('ITT419', 'Spring', 2025, '01', 'L2001', 'Monday', '10:00 AM - 12:00 PM', 'Online'),
('ITT419', 'Spring', 2025, '01', 'L2001', 'Wednesday', '2:00 PM - 4:00 PM', 'Online'),
('ITT419', 'Spring', 2025, '01', 'L2001', 'Friday', '10:00 AM - 12:00 PM', 'Online'),
('MAT101', 'Spring', 2025, '01', 'L2002', 'Tuesday', '8:00 AM - 10:00 AM', 'Building A, Room 101'),
('ENG101', 'Spring', 2025, '02', 'L2003', 'Thursday', '1:00 PM - 3:00 PM', 'Building B, Room 205');

-- Insert test data for course enrollments
INSERT INTO course_enrollments (course_code, student_id, semester, year, coursework_grade, final_grade, overall_grade) VALUES
('ITT419', 'S1001', 'Spring', 2025, 75, 80, 78),
('ITT419', 'S1002', 'Spring', 2025, 85, 90, 88),
('ITT419', 'S1003', 'Spring', 2025, 65, 70, 68),
('ITT419', 'S1004', 'Spring', 2025, 90, 95, 93),
('ITT419', 'S1005', 'Spring', 2025, 70, 75, 73),
('MAT101', 'S1001', 'Spring', 2025, 80, 85, 83),
('ENG101', 'S1002', 'Spring', 2025, 75, 80, 78),
('MAT101', 'S1003', 'Spring', 2025, 60, 65, 63),
('ENG101', 'S1004', 'Spring', 2025, 85, 90, 88),
('MAT101', 'S1005', 'Spring', 2025, 70, 75, 73);
-- Update the lecturers table structure
-- First, properly alter the lecturers table with all new columns
ALTER TABLE lecturers 
ADD COLUMN email VARCHAR(100) NOT NULL AFTER last_name,
ADD COLUMN work_email VARCHAR(100) AFTER email,
ADD COLUMN mobile_phone VARCHAR(20) AFTER work_email,
ADD COLUMN office_phone VARCHAR(20) AFTER mobile_phone,
ADD COLUMN office_location VARCHAR(100) AFTER office_phone,
MODIFY COLUMN position ENUM('adjunct', 'staff', 'professor', 'assistant_professor', 'associate_professor') NOT NULL DEFAULT 'staff';

-- Then update existing lecturer records with proper syntax
UPDATE lecturers SET 
    email = CONCAT(LOWER(first_name), '.', LOWER(last_name), '@ucc.edu.jm'),
    work_email = CONCAT(LOWER(first_name), '.', LOWER(last_name), '@ucc.edu.jm'),
    office_location = CASE 
        WHEN department = 'Information Technology' THEN 'IT Building, Room 201' 
        WHEN department = 'Mathematics' THEN 'Science Building, Room 105'
        WHEN department = 'Computer Science' THEN 'IT Building, Room 305'
        ELSE 'Main Building, Room 100'
    END,
    mobile_phone = CASE 
        WHEN lecturer_id = 'L2001' THEN '8765551111'
        WHEN lecturer_id = 'L2002' THEN '8765552222'
        WHEN lecturer_id = 'L2003' THEN '8765553333'
        ELSE '8765550000'
    END,
    office_phone = CASE 
        WHEN lecturer_id = 'L2001' THEN '8765554111'
        WHEN lecturer_id = 'L2002' THEN '8765554222'
        WHEN lecturer_id = 'L2003' THEN '8765554333'
        ELSE '8765554000'
    END;

-- Now you can insert the additional lecturers
INSERT INTO lecturers (
    lecturer_id, title, first_name, last_name, email , department, 
    work_email, mobile_phone, office_phone, office_location, position
) VALUES
('L2004', 'Dr.', 'Jennifer', 'Wilson', 'jennifer.wilson@ucc.edu.jm', 'Data Science',
 'jennifer.wilson@ucc.edu.jm', '8765554444', '8765554444', 'Data Science Building, Room 101', 'assistant_professor'),
('L2005', 'Prof.', 'James', 'Taylor', 'james.taylor@ucc.edu.jm', 'Information Systems',
 'james.taylor@ucc.edu.jm', '8765555555', '8765555555', 'IT Building, Room 202', 'professor'),
('L2006', 'Mrs.', 'Lisa', 'Anderson', 'lisa.anderson@ucc.edu.jm', 'Computer Science',
 'lisa.anderson@ucc.edu.jm', '8765556666', '8765556666', 'IT Building, Room 306', 'associate_professor');
 
 -- Create office_hours table
CREATE TABLE office_hours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lecturer_id VARCHAR(20) NOT NULL,
    day VARCHAR(10) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    location VARCHAR(100) NOT NULL,
    FOREIGN KEY (lecturer_id) REFERENCES lecturers(lecturer_id)
);

-- Update course_schedule table to match PHP expectations
ALTER TABLE course_schedule 
CHANGE COLUMN `time` `class_time` DATETIME NOT NULL,
CHANGE COLUMN `location` `class_location` VARCHAR(50) NOT NULL;
-- Create assignments table (if it doesn't exist)
CREATE TABLE IF NOT EXISTS assignments (
    assignment_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    due_date DATETIME NOT NULL,
    total_points INT NOT NULL,
    FOREIGN KEY (course_code) REFERENCES courses(course_code)
);

-- Create grades table
CREATE TABLE grades (
    grade_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(20) NOT NULL,
    assignment_id INT NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    feedback TEXT,
    date_recorded TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (assignment_id) REFERENCES assignments(assignment_id)
);

-- Create course_materials table
CREATE TABLE IF NOT EXISTS course_materials (
    material_id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_code) REFERENCES courses(course_code)
);

-- Create assignment_submissions table (needed for submission counts)
CREATE TABLE IF NOT EXISTS assignment_submissions (
    submission_id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    student_id VARCHAR(20) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    submission_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    grade DECIMAL(5,2),
    feedback TEXT,
    FOREIGN KEY (assignment_id) REFERENCES assignments(assignment_id),
    FOREIGN KEY (student_id) REFERENCES students(student_id)
);

ALTER TABLE course_schedule
ADD COLUMN time TIME NOT NULL;

UPDATE course_schedule
SET time = '08:00:00' 
WHERE course_code = 'COURSE_CODE_1' AND semester = 'Spring' AND year = 2025;

UPDATE course_schedule
SET time = '10:00:00' 
WHERE course_code = 'COURSE_CODE_2' AND semester = 'Spring' AND year = 2025;

UPDATE course_schedule
SET time = '12:00:00' 
WHERE course_code = 'COURSE_CODE_3' AND semester = 'Spring' AND year = 2025;

SELECT * FROM course_schedule;


ALTER TABLE course_schedule
ADD COLUMN location VARCHAR(255) NOT NULL;

UPDATE course_schedule
SET location = 'Room 101' 
WHERE course_code = 'COURSE_CODE_1' AND semester = 'Spring' AND year = 2025;

UPDATE course_schedule
SET location = 'Room 202' 
WHERE course_code = 'COURSE_CODE_2' AND semester = 'Spring' AND year = 2025;

UPDATE course_schedule
SET location = 'Online' 
WHERE course_code = 'COURSE_CODE_3' AND semester = 'Spring' AND year = 2025;


ALTER TABLE lecturers 
ADD COLUMN email VARCHAR(100) NOT NULL AFTER last_name,
ADD COLUMN work_email VARCHAR(100) AFTER email,
ADD COLUMN mobile_phone VARCHAR(20) AFTER work_email,
ADD COLUMN office_phone VARCHAR(20) AFTER mobile_phone,
ADD COLUMN office_location VARCHAR(100) AFTER office_phone,
MODIFY COLUMN position ENUM('adjunct', 'staff', 'professor', 'assistant_professor', 'associate_professor') NOT NULL DEFAULT 'staff';

DESCRIBE lecturers;

UPDATE lecturers SET 
    email = CONCAT(LOWER(first_name), '.', LOWER(last_name), '@ucc.edu.jm'),
    work_email = CONCAT(LOWER(first_name), '.', LOWER(last_name), '@ucc.edu.jm'),
    office_location = CASE 
        WHEN department = 'Information Technology' THEN 'IT Building, Room 201' 
        WHEN department = 'Mathematics' THEN 'Science Building, Room 105'
        WHEN department = 'Computer Science' THEN 'IT Building, Room 305'
        ELSE 'Main Building, Room 100'
    END,
    mobile_phone = CASE 
        WHEN lecturer_id = 'L2001' THEN '8765551111'
        WHEN lecturer_id = 'L2002' THEN '8765552222'
        WHEN lecturer_id = 'L2003' THEN '8765553333'
        ELSE '8765550000'
    END,
    office_phone = CASE 
        WHEN lecturer_id = 'L2001' THEN '8765554111'
        WHEN lecturer_id = 'L2002' THEN '8765554222'
        WHEN lecturer_id = 'L2003' THEN '8765554333'
        ELSE '8765554000'
    END;
    
    INSERT INTO lecturers (
    lecturer_id, title, first_name, last_name, email , department, 
    work_email, mobile_phone, office_phone, office_location, position
) VALUES
('L2004', 'Dr.', 'Jennifer', 'Wilson', 'jennifer.wilson@ucc.edu.jm', 'Data Science',
 'jennifer.wilson@ucc.edu.jm', '8765554444', '8765554444', 'Data Science Building, Room 101', 'assistant_professor'),
('L2005', 'Prof.', 'James', 'Taylor', 'james.taylor@ucc.edu.jm', 'Information Systems',
 'james.taylor@ucc.edu.jm', '8765555555', '8765555555', 'IT Building, Room 202', 'professor'),
('L2006', 'Mrs.', 'Lisa', 'Anderson', 'lisa.anderson@ucc.edu.jm', 'Computer Science',
 'lisa.anderson@ucc.edu.jm', '8765556666', '8765556666', 'IT Building, Room 306', 'associate_professor');

SHOW TABLES;
DESCRIBE lecturers;
DESCRIBE courses;
DESCRIBE course_enrollments;
DESCRIBE reports;
