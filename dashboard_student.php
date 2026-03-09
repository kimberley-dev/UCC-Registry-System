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
if ($stmt === false) {
    die("Error preparing student statement: " . $conn->error);
}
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

if ($enrolled_courses_stmt === false) {
    die("Error preparing enrolled courses statement: " . $conn->error);
}

$enrolled_courses_stmt->bind_param("s", $student_id);
$enrolled_courses_stmt->execute();
$enrolled_courses_result = $enrolled_courses_stmt->get_result();

// Calculate GPA
$gpa_stmt = $conn->prepare("
    SELECT 
        SUM(
            CASE 
                WHEN ce.overall_grade >= 90 THEN 4.0
                WHEN ce.overall_grade >= 80 THEN 3.67
                WHEN ce.overall_grade >= 75 THEN 3.5
                WHEN ce.overall_grade >= 65 THEN 3.0
                WHEN ce.overall_grade >= 60 THEN 2.67
                WHEN ce.overall_grade >= 55 THEN 2.33
                WHEN ce.overall_grade >= 50 THEN 2.0
                WHEN ce.overall_grade >= 40 THEN 1.67
                ELSE 0.0
            END * c.credits
        ) / SUM(c.credits) as gpa
    FROM course_enrollments ce
    JOIN courses c ON ce.course_code = c.course_code
    WHERE ce.student_id = ? AND ce.overall_grade IS NOT NULL
");

if ($gpa_stmt === false) {
    die("Error preparing GPA statement: " . $conn->error);
}

$gpa_stmt->bind_param("s", $student_id);
$gpa_stmt->execute();
$gpa_result = $gpa_stmt->get_result();
$gpa_row = $gpa_result->fetch_assoc();
$gpa = isset($gpa_row['gpa']) ? number_format($gpa_row['gpa'], 2) : 'N/A';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - UCC Registry</title>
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
        .dashboard-card {
            transition: transform 0.3s;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
        }
        .gpa-badge {
            font-size: 1.2rem;
            padding: 0.5rem 1rem;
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
                            <a class="nav-link active" href="dashboard_student.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="my_courses.php">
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
                    <h1 class="h2">Student Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="alert alert-info mb-4">
                    <div class="row">
                        <div class="col-md-8">
                            <h4 class="alert-heading">Welcome back, <?php echo htmlspecialchars($student['first_name']); ?>!</h4>
                            <p>You are enrolled in <strong><?php echo $enrolled_courses_result->num_rows; ?> courses</strong> this semester.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-inline-block">
                                <span class="badge bg-primary gpa-badge">
                                    Current GPA: <?php echo $gpa; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Courses -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">My Courses - Spring 2025</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($enrolled_courses_result && $enrolled_courses_result->num_rows > 0): ?>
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
                                            <th>Actions</th>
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
                                                    <td>
<button class="btn btn-sm btn-outline-primary" onclick="alert('This feature will be implemented in a future update.')">View</button>                                                </tr>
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

                <!-- Weekly Schedule -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Weekly Schedule</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Monday</th>
                                        <th>Tuesday</th>
                                        <th>Wednesday</th>
                                        <th>Thursday</th>
                                        <th>Friday</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Reset the result pointer to reuse the data
                                    $enrolled_courses_result->data_seek(0);
                                    $schedule_data = [];
                                    
                                    while ($course = $enrolled_courses_result->fetch_assoc()) {
                                        $schedule_data[] = $course;
                                    }
                                    
                                    $time_slots = [
                                        '8:00 AM - 10:00 AM',
                                        '10:00 AM - 12:00 PM',
                                        '12:00 PM - 2:00 PM',
                                        '2:00 PM - 4:00 PM',
                                        '4:00 PM - 6:00 PM'
                                    ];
                                    
                                    foreach ($time_slots as $time_slot): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($time_slot); ?></td>
                                            <?php foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day): ?>
                                                <td>
                                                    <?php 
                                                    $found = false;
                                                    foreach ($schedule_data as $course) {
                                                        if (strpos($time_slot, $course['time']) !== false && $course['day'] === $day) {
                                                            echo htmlspecialchars($course['course_code'] . '<br>' . 
                                                                 $course['title'] . '<br>' . 
                                                                 $course['location']);
                                                            $found = true;
                                                            break;
                                                        }
                                                    }
                                                    if (!$found) {
                                                        echo '&nbsp;';
                                                    }
                                                    ?>
                                                </td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Assignments -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Upcoming Assignments</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    <?php
                                    // Sample assignments data - replace with actual database query
                                    $assignments = [
                                        [
                                            'course' => 'ITT419',
                                            'title' => 'Assignment 3',
                                            'due_date' => 'April 7',
                                            'description' => 'Develop a complete enterprise application',
                                            'course_title' => 'Enterprise Application Development'
                                        ],
                                        [
                                            'course' => 'MAT101',
                                            'title' => 'Quiz 4',
                                            'due_date' => 'April 10',
                                            'description' => 'Linear Algebra concepts',
                                            'course_title' => 'Mathematics Fundamentals'
                                        ]
                                    ];
                                    
                                    foreach ($assignments as $assignment): ?>
                                        <a href="#" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($assignment['course'] . ' - ' . $assignment['title']); ?></h6>
                                                <small class="text-muted">Due <?php echo htmlspecialchars($assignment['due_date']); ?></small>
                                            </div>
                                            <p class="mb-1"><?php echo htmlspecialchars($assignment['description']); ?></p>
                                            <small class="text-muted"><?php echo htmlspecialchars($assignment['course_title']); ?></small>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Recent Grades</h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    <?php
                                    // Sample grades data - replace with actual database query
                                    $grades = [
                                        [
                                            'course' => 'ITT419',
                                            'title' => 'Assignment 2',
                                            'grade' => 85,
                                            'description' => 'Database Design and Implementation',
                                            'submitted' => 'March 25'
                                        ],
                                        [
                                            'course' => 'ENG101',
                                            'title' => 'Essay',
                                            'grade' => 78,
                                            'description' => 'Critical Analysis of Modern Literature',
                                            'submitted' => 'March 20'
                                        ]
                                    ];
                                    
                                    foreach ($grades as $grade): ?>
                                        <a href="#" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($grade['course'] . ' - ' . $grade['title']); ?></h6>
                                                <span class="badge bg-<?php echo ($grade['grade'] >= 90) ? 'success' : (($grade['grade'] >= 75) ? 'primary' : (($grade['grade'] >= 50) ? 'warning' : 'danger')); ?>">
                                                    <?php echo htmlspecialchars($grade['grade']); ?>%
                                                </span>
                                            </div>
                                            <p class="mb-1"><?php echo htmlspecialchars($grade['description']); ?></p>
                                            <small class="text-muted">Submitted: <?php echo htmlspecialchars($grade['submitted']); ?></small>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>