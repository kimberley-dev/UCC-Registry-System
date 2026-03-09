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

// Get enrolled courses
$enrolled_courses_stmt = $conn->prepare("
    SELECT c.course_code, c.title, c.credits, cs.section, cs.day, cs.time, cs.location, 
           l.title as lecturer_title, l.first_name as lecturer_first_name, l.last_name as lecturer_last_name,
           ce.coursework_grade, ce.final_grade, ce.overall_grade
    FROM course_enrollments ce
    JOIN courses c ON ce.course_code = c.course_code
    JOIN course_schedule cs ON ce.course_code = cs.course_code AND ce.semester = cs.semester AND ce.year = cs.year
    JOIN lecturers l ON cs.lecturer_id = l.lecturer_id
    WHERE ce.student_id = ? AND ce.semester = 'Spring' AND ce.year = 2025
");
$enrolled_courses_stmt->bind_param("s", $student_id);
$enrolled_courses_stmt->execute();
$enrolled_courses_result = $enrolled_courses_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - UCC Registry</title>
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
                            <a class="nav-link active" href="my_courses.php">
                                <i class="bi bi-book me-2"></i>My Courses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="grades.php">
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
                    <h1 class="h2">My Courses</h1>
                </div>

                <div class="alert alert-info">
                    <strong>Spring 2025 Semester</strong> - View all your enrolled courses below.
                </div>

                <div class="card">
                    <div class="card-body">
                        <?php if ($enrolled_courses_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Credits</th>
                                            <th>Lecturer</th>
                                            <th>Schedule</th>
                                            <th>Location</th>
                                            <th>Current Grade</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($course = $enrolled_courses_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                                <td><?php echo htmlspecialchars($course['title']); ?></td>
                                                <td><?php echo htmlspecialchars($course['credits']); ?></td>
                                                <td><?php echo htmlspecialchars($course['lecturer_title'] . ' ' . $course['lecturer_first_name'] . ' ' . $course['lecturer_last_name']); ?></td>
                                                <td><?php echo htmlspecialchars($course['day'] . ' ' . $course['time']); ?></td>
                                                <td><?php echo htmlspecialchars($course['location']); ?></td>
                                                <td>
                                                    <?php if ($course['overall_grade'] !== null): ?>
                                                        <span class="badge bg-<?php 
                                                            echo ($course['overall_grade'] >= 90) ? 'success' : 
                                                                (($course['overall_grade'] >= 75) ? 'primary' : 
                                                                (($course['overall_grade'] >= 50) ? 'warning' : 'danger')); 
                                                        ?>">
                                                            <?php echo htmlspecialchars($course['overall_grade']); ?>%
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
                                You are not currently enrolled in any courses for this semester.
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