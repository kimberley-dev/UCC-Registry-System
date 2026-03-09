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
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'lecturer') {
    header("Location: index.php?error=Unauthorized access");
    exit();
}

$lecturer_id = $_SESSION['user_id'];
$students = [];

// Get lecturer details
$lecturer_stmt = $conn->prepare("SELECT * FROM lecturers WHERE lecturer_id = ?");
$lecturer_stmt->bind_param("s", $lecturer_id);
$lecturer_stmt->execute();
$lecturer = $lecturer_stmt->get_result()->fetch_assoc();

// Get students enrolled in lecturer's courses
$students_stmt = $conn->prepare("
    SELECT s.student_id, s.first_name, s.last_name, s.email, 
           GROUP_CONCAT(DISTINCT c.course_code SEPARATOR ', ') as courses
    FROM students s
    JOIN course_enrollments ce ON s.student_id = ce.student_id
    JOIN course_schedule cs ON ce.course_code = cs.course_code 
                          AND ce.semester = cs.semester 
                          AND ce.year = cs.year
    JOIN courses c ON ce.course_code = c.course_code
    WHERE cs.lecturer_id = ?
    GROUP BY s.student_id
    ORDER BY s.last_name, s.first_name
");

if ($students_stmt) {
    $students_stmt->bind_param("s", $lecturer_id);
    $students_stmt->execute();
    $students = $students_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Students - UCC Registry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.8); }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background-color: rgba(255, 255, 255, 0.1); }
        .student-card { transition: all 0.3s; }
        .student-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar collapse bg-dark">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <img src="logo.png" alt="UCC Logo" width="100">
                        <h5 class="mt-2 text-white">UCC Registry System</h5>
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="dashboard_lecturer.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="courses_lecturer.php"><i class="bi bi-book me-2"></i>My Courses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="students_lecturer.php"><i class="bi bi-people me-2"></i>My Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="grades_lecturer.php"><i class="bi bi-journal-check me-2"></i>Gradebook</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="schedule_lecturer.php"><i class="bi bi-calendar3 me-2"></i>Schedule</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile_lecturer.php"><i class="bi bi-person me-2"></i>Profile</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">My Students</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="alert('Export functionality needs to be implemented')">
                                <i class="bi bi-download me-1"></i>Export
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <?php if (!empty($students)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Student ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Courses</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($students as $student): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($student['student_id']); ?></td>
                                                <td><?php echo htmlspecialchars($student['last_name'] . ", " . $student['first_name']); ?></td>
                                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                                <td><?php echo htmlspecialchars($student['courses']); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            onclick="alert('View student details functionality needs to be implemented')">
                                                        <i class="bi bi-eye"></i> View
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-secondary" 
                                                            onclick="alert('Message student functionality needs to be implemented')">
                                                        <i class="bi bi-envelope"></i> Message
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">No students found in your courses.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>