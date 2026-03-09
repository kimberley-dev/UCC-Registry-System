<?php
/*
 * Name of Enterprise App: EDUSYNC
 * Developers: Melissa Johnson 20214714 ,Annekia Brown 20211244 ,Kimberley Miller 20216314, Phyllipa Copeland Chambers 20225660, Kayla Brown 20206173
 * Version: 1.0.0
 * Version Date: 2025-03-30
 * Purpose:  UCC seeks to develop an enterprise application (EduSync) to streamline activities within its registry department. EduSync aims to improve administrative efficiency by handling student records, instructors, classes, timetables, enrollments, and GPA computations.
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_type']);
}

function redirect_if_not_logged_in() {
    if (!is_logged_in()) {
        header("Location: index.php?error=Please login first");
        exit();
    }
}

function get_user_type() {
    return $_SESSION['user_type'] ?? null;
}

function check_user_type($allowed_types) {
    if (!in_array(get_user_type(), $allowed_types)) {
        header("Location: index.php?error=Unauthorized access");
        exit();
    }
}
?>