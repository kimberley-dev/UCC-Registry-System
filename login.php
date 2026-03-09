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

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_type = $_POST['user_type'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Basic validation
    if (empty($user_type) || empty($username) || empty($password)) {
        header("Location: index.php?error=Please fill in all fields");
        exit();
    }
    
    // Authenticate user based on type
    switch ($user_type) {
        case 'admin':
            $table = 'administrators';
            $id_field = 'admin_id';
            break;
        case 'lecturer':
            $table = 'lecturers';
            $id_field = 'lecturer_id';
            break;
        case 'student':
            $table = 'students';
            $id_field = 'student_id';
            break;
        default:
            header("Location: index.php?error=Invalid user type");
            exit();
    }
    
    // Prepare SQL statement to prevent SQL injection
    $stmt = $conn->prepare("SELECT * FROM $table WHERE $id_field = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        // Verify password (in a real app, use password_verify() with hashed passwords)
        if ($password === $user['password']) {
            // Set session variables
            $_SESSION['user_id'] = $user[$id_field];
            $_SESSION['user_type'] = $user_type;
            $_SESSION['name'] = $user_type === 'lecturer' 
                ? $user['title'] . ' ' . $user['first_name'] . ' ' . $user['last_name']
                : $user['first_name'] . ' ' . $user['last_name'];
            
            // Redirect to appropriate dashboard
            header("Location: dashboard_$user_type.php");
            exit();
        } else {
            header("Location: index.php?error=Invalid credentials");
            exit();
        }
    } else {
        header("Location: index.php?error=User not found");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>