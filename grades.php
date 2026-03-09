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

// Get student details
$student_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->bind_param("s", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();

// Get all grades
$grades_stmt = $conn->prepare("
    SELECT c.course_code, c.title, 
           ce.coursework_grade, ce.final_grade, ce.overall_grade,
           ce.semester, ce.year
    FROM course_enrollments ce
    JOIN courses c ON ce.course_code = c.course_code
    WHERE ce.student_id = ?
    ORDER BY ce.year DESC, ce.semester DESC
");
$grades_stmt->bind_param("s", $student_id);
$grades_stmt->execute();
$grades_result = $grades_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades - UCC Registry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
        }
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
                            <a class="nav-link" href="dashboard_student.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_courses.php">
                                <i class="bi bi-book me-2"></i>My Courses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="grades.php">
                                <i class="bi bi-journal-check me-2"></i>Grades
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="schedule.php">
                                <i class="bi bi-calendar3 me-2"></i>Schedule
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="registration.php">
                                <i class="bi bi-clipboard-plus me-2"></i>Registration
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">My Grades</h1>
                </div>

                <div class="alert alert-info">
                    <strong>Academic Records</strong> - View all your grades across semesters.
                </div>

                <div class="card">
                    <div class="card-body">
                        <?php if ($grades_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Semester</th>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Coursework</th>
                                            <th>Final Exam</th>
                                            <th>Overall Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($grade = $grades_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($grade['semester'] . ' ' . $grade['year']); ?></td>
                                                <td><?php echo htmlspecialchars($grade['course_code']); ?></td>
                                                <td><?php echo htmlspecialchars($grade['title']); ?></td>
                                                <td><?php echo htmlspecialchars($grade['coursework_grade'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($grade['final_grade'] ?? 'N/A'); ?></td>
                                                <td>
                                                    <?php if ($grade['overall_grade'] !== null): ?>
                                                        <span class="badge bg-<?php 
                                                            echo ($grade['overall_grade'] >= 90) ? 'success' : 
                                                                (($grade['overall_grade'] >= 75) ? 'primary' : 
                                                                (($grade['overall_grade'] >= 50) ? 'warning' : 'danger')); 
                                                        ?>">
                                                            <?php echo htmlspecialchars($grade['overall_grade']); ?>%
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-secondary">N/A</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                No grade records found.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>