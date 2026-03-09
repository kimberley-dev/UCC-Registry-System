<?php
/*
 * Name of Enterprise App: EDUSYNC
 * Developers: Melissa Johnson 20214714 ,Annekia Brown 20211244 ,Kimberley Miller 20216314, Phyllipa Copeland Chambers 20225660, Kayla Brown 20206173
 * Version: 1.0.0
 * Version Date: 2025-03-30
 * Purpose:  UCC seeks to develop an enterprise application (EduSync) to streamline activities within its registry department. EduSync aims to improve administrative efficiency by handling student records, instructors, classes, timetables, enrollments, and GPA computations.
 */
require_once 'config.php';
require_once 'functions.php';

// Check if student is logged in
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'student') {
    header("Location: index.php?error=Unauthorized access");
    exit();
}

$student_id = $_SESSION['user_id'];

// Check if courses were selected
if (!isset($_POST['courses']) || empty($_POST['courses'])) {
    $_SESSION['error'] = "Please select at least one course to register.";
    header("Location: registration.php");
    exit();
}

$selected_courses = $_POST['courses'];
$success_count = 0;
$errors = [];

// Process each selected course
foreach ($selected_courses as $course_code) {
    try {
        // Check if student is already registered for this course
        $check_stmt = $conn->prepare("
            SELECT * FROM course_enrollments 
            WHERE student_id = ? AND course_code = ? 
            AND semester = 'Spring' AND year = 2025
        ");
        $check_stmt->bind_param("ss", $student_id, $course_code);
        $check_stmt->execute();
        
        if ($check_stmt->get_result()->num_rows > 0) {
            $errors[] = "You are already registered for course: $course_code";
            continue;
        }

        // Register the student for the course
        $register_stmt = $conn->prepare("
            INSERT INTO course_enrollments 
            (course_code, student_id, semester, year) 
            VALUES (?, ?, 'Spring', 2025)
        ");
        $register_stmt->bind_param("ss", $course_code, $student_id);
        
        if ($register_stmt->execute()) {
            $success_count++;
        } else {
            $errors[] = "Failed to register for course: $course_code";
        }
    } catch (Exception $e) {
        $errors[] = "Error processing course: $course_code - " . $e->getMessage();
    }
}

// Prepare result message
if ($success_count > 0) {
    $_SESSION['success'] = "Successfully registered for $success_count course(s).";
}
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
}

header("Location: registration.php");
exit();
?>