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

// Check if lecturer is logged in
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'lecturer') {
    header("Location: index.php?error=Unauthorized access");
    exit();
}
// Verify database connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
// Get lecturer details
$lecturer_id = $_SESSION['user_id'];
$lecturer = [];
$courses_result = null;


try {
    $stmt = $conn->prepare("SELECT * FROM lecturers WHERE lecturer_id = ?");
    
    $stmt->bind_param("s", $lecturer_id);
    if (!$stmt->execute()) {
        throw new Exception("Execute failed: " . $stmt->error);
    }
    $result = $stmt->get_result();
    
    if ($result) {
        $lecturer = $result->fetch_assoc();
    }
    
    if (!$lecturer) {
        throw new Exception("Lecturer not found");
    }

    // Get courses taught by this lecturer
    $courses_stmt = $conn->prepare("
        SELECT c.course_code, c.title, cs.semester, cs.year, COUNT(ce.student_id) as enrolled_students
        FROM course_schedule cs
        JOIN courses c ON cs.course_code = c.course_code
        LEFT JOIN course_enrollments ce ON cs.course_code = ce.course_code AND cs.semester = ce.semester AND cs.year = ce.year
        WHERE cs.lecturer_id = ?
        GROUP BY c.course_code, cs.semester, cs.year
    ");
    
    
    
    $courses_stmt->bind_param("s", $lecturer_id);
    if (!$courses_stmt->execute()) {
        throw new Exception("Execute failed: " . $courses_stmt->error);
    }
    $courses_result = $courses_stmt->get_result();
    
} catch (Exception $e) {
    $error_message = "Error: " . $e->getMessage();
}
// Get upcoming classes (this would normally come from database)
$upcoming_classes = [
    [
        'date' => 'Monday, April 1',
        'time' => '10:00 AM - 12:00 PM',
        'course' => 'ITT419 - Enterprise Application Development',
        'location' => 'Online (Zoom)'
    ],
    [
        'date' => 'Wednesday, April 3',
        'time' => '2:00 PM - 4:00 PM',
        'course' => 'ITT419 - Enterprise Application Development',
        'location' => 'Online (Zoom)'
    ],
    [
        'date' => 'Friday, April 5',
        'time' => '10:00 AM - 12:00 PM',
        'course' => 'ITT419 - Enterprise Application Development',
        'location' => 'Online (Zoom)'
    ]
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard - UCC Registry</title>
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
                            <a class="nav-link active" href="dashboard_lecturer.php">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="courses_lecturer.php">
                                <i class="bi bi-book me-2"></i>My Courses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="students_lecturer.php">
                                <i class="bi bi-people me-2"></i>My Students
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="grades_lecturer.php">
                                <i class="bi bi-journal-check me-2"></i>Gradebook
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="schedule_lecturer.php">
                                <i class="bi bi-calendar3 me-2"></i>Schedule
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="profile_lecturer.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <!-- Error Message Display -->
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Lecturer Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> 
                                <?php echo isset($lecturer['title']) ? htmlspecialchars($lecturer['title'] . ' ' . $lecturer['first_name'] . ' ' . $lecturer['last_name']) : 'Lecturer'; ?>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="profile_lecturer.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="alert alert-info mb-4">
                    <h4 class="alert-heading">
                        Welcome, <?php echo isset($lecturer['title']) ? htmlspecialchars($lecturer['title'] . ' ' . $lecturer['first_name']) : 'Lecturer'; ?>!
                    </h4>
                    <p>
                        You have <strong><?php echo ($courses_result && $courses_result->num_rows) ? $courses_result->num_rows : '0'; ?> courses</strong> assigned to you this semester.
                    </p>
                </div>

                <!-- My Courses -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">My Courses</h5>
                        <a href="courses_lecturer.php" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if ($courses_result && $courses_result->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Course Code</th>
                                            <th>Course Title</th>
                                            <th>Semester</th>
                                            <th>Year</th>
                                            <th>Enrolled Students</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($course = $courses_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($course['course_code']); ?></td>
                                                <td><?php echo htmlspecialchars($course['title']); ?></td>
                                                <td><?php echo htmlspecialchars($course['semester']); ?></td>
                                                <td><?php echo htmlspecialchars($course['year']); ?></td>
                                                <td><?php echo htmlspecialchars($course['enrolled_students']); ?></td>
                                                <td>
                                                    <a href="courses_lecturer.php?course=<?php echo urlencode($course['course_code']); ?>" 
                                                       class="btn btn-sm btn-outline-primary">View</a>
                                        
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                You are not currently assigned to any courses.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Upcoming Schedule -->
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Upcoming Classes</h5>
                        <a href="schedule_lecturer.php" class="btn btn-sm btn-primary">View Full Schedule</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Course</th>
                                        <th>Location</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($upcoming_classes as $class): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($class['date']); ?></td>
                                            <td><?php echo htmlspecialchars($class['time']); ?></td>
                                            <td><?php echo htmlspecialchars($class['course']); ?></td>
                                            <td><?php echo htmlspecialchars($class['location']); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>