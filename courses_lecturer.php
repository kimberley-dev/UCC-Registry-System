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
$course_code = isset($_GET['course']) ? $_GET['course'] : null;

try {
    // Get lecturer details
    $lecturer_stmt = $conn->prepare("SELECT * FROM lecturers WHERE lecturer_id = ?");
    
    $lecturer_stmt->bind_param("s", $lecturer_id);
    $lecturer_stmt->execute();
    $lecturer = $lecturer_stmt->get_result()->fetch_assoc();

    // Get all courses taught by this lecturer
    $courses_stmt = $conn->prepare("
        SELECT c.course_code, c.title, cs.semester, cs.year 
        FROM course_schedule cs
        JOIN courses c ON cs.course_code = c.course_code
        WHERE cs.lecturer_id = ?
        ORDER BY cs.year DESC, cs.semester
    ");
    
    $courses_stmt->bind_param("s", $lecturer_id);
    $courses_stmt->execute();
    $courses_result = $courses_stmt->get_result();

    // Get specific course details if course_code is provided
    $course_details = null;
    $course_materials = [];
    $course_assignments = [];
    
    if ($course_code) {
        // Get course details with error handling
        $course_stmt = $conn->prepare("
            SELECT c.*, cs.semester, cs.year, cs.class_time, cs.class_location
            FROM courses c
            JOIN course_schedule cs ON c.course_code = cs.course_code
            WHERE c.course_code = ? AND cs.lecturer_id = ?
        ");
        
        $course_stmt->bind_param("ss", $course_code, $lecturer_id);
        $course_stmt->execute();
        $course_details = $course_stmt->get_result()->fetch_assoc();

        // Get course materials
        $materials_stmt = $conn->prepare("
            SELECT * FROM course_materials 
            WHERE course_code = ?
            ORDER BY upload_date DESC
        ");
        if ($materials_stmt) {
            $materials_stmt->bind_param("s", $course_code);
            $materials_stmt->execute();
            $course_materials = $materials_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        // Get course assignments
        $assignments_stmt = $conn->prepare("
            SELECT * FROM assignments 
            WHERE course_code = ?
            ORDER BY due_date
        ");
        if ($assignments_stmt) {
            $assignments_stmt->bind_param("s", $course_code);
            $assignments_stmt->execute();
            $course_assignments = $assignments_stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
    }

} catch (Exception $e) {
    $error_message = "Error: " . $e->getMessage();
}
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
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.8); }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background-color: rgba(255, 255, 255, 0.1); }
        .material-card { transition: transform 0.2s; }
        .material-card:hover { transform: translateY(-3px); }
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
                            <a class="nav-link active" href="courses_lecturer.php"><i class="bi bi-book me-2"></i>My Courses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="students_lecturer.php"><i class="bi bi-people me-2"></i>My Students</a>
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
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($error_message); ?></div>
                <?php endif; ?>

                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">My Courses</h1>
                </div>

                <?php if ($course_code && $course_details): ?>
                    <!-- Course Details View -->
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h3><?php echo htmlspecialchars($course_details['course_code'] . " - " . $course_details['title']); ?></h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Semester:</strong> <?php echo htmlspecialchars($course_details['semester']); ?></p>
                                    <p><strong>Year:</strong> <?php echo htmlspecialchars($course_details['year']); ?></p>
                                    <p><strong>Class Time:</strong> <?php echo htmlspecialchars($course_details['class_time']); ?></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Location:</strong> <?php echo htmlspecialchars($course_details['class_location']); ?></p>
                                    <p><strong>Credits:</strong> <?php echo htmlspecialchars($course_details['credits']); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Materials Section -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Course Materials</h5>
                            <button class="btn btn-sm btn-primary" onclick="alert('Upload material functionality needs to be implemented')">
                                <i class="bi bi-upload me-1"></i>Upload Material
                            </button>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($course_materials)): ?>
                                <div class="row">
                                    <?php foreach ($course_materials as $material): ?>
                                        <div class="col-md-4 mb-3">
                                            <div class="card material-card h-100">
                                                <div class="card-body">
                                                    <h5 class="card-title"><?php echo htmlspecialchars($material['title']); ?></h5>
                                                    <p class="card-text text-muted small">
                                                        Uploaded: <?php echo date('M j, Y', strtotime($material['upload_date'])); ?>
                                                    </p>
                                                    <button class="btn btn-sm btn-outline-primary" onclick="alert('Download functionality needs to be implemented')">
                                                        <i class="bi bi-download me-1"></i>Download
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">No materials uploaded yet.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Assignments Section -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Assignments</h5>
                            <button class="btn btn-sm btn-primary" onclick="alert('Create assignment functionality needs to be implemented')">
                                <i class="bi bi-plus-circle me-1"></i>Create Assignment
                            </button>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($course_assignments)): ?>
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Due Date</th>
                                            <th>Total Points</th>
                                            <th>Submissions</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($course_assignments as $assignment): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($assignment['title']); ?></td>
                                                <td><?php echo date('M j, Y', strtotime($assignment['due_date'])); ?></td>
                                                <td><?php echo htmlspecialchars($assignment['total_points']); ?></td>
                                                <td>
                                                    <?php 
                                                        try {
                                                            $submission_stmt = $conn->prepare("SELECT COUNT(*) FROM assignment_submissions WHERE assignment_id = ?");
                                                            if ($submission_stmt) {
                                                                $submission_stmt->bind_param("i", $assignment['assignment_id']);
                                                                $submission_stmt->execute();
                                                                $submission_count = $submission_stmt->get_result()->fetch_row()[0];
                                                                echo $submission_count;
                                                            } else {
                                                                echo "0";
                                                            }
                                                        } catch (Exception $e) {
                                                            echo "0";
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                <button class="btn btn-sm btn-outline-primary" onclick="showImplementationMessage()">View</button>
                                                    <button class="btn btn-sm btn-outline-success ms-1" onclick="alert('Enter grades functionality needs to be implemented')">
                                                        Enter Grades
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <div class="alert alert-info">No assignments created yet.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- All Courses List -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">My Teaching Assignments</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($courses_result->num_rows > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Course Code</th>
                                                <th>Course Title</th>
                                                <th>Semester</th>
                                                <th>Year</th>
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
                                                    <td>
                                                        <a href="courses_lecturer.php?course=<?php echo urlencode($course['course_code']); ?>" 
                                                           class="btn btn-sm btn-outline-primary">
                                                            View Details
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">You are not currently assigned to any courses.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function showImplementationMessage() {
        alert("This feature will be implemented in a future update.");
    }
</script>
</body>
</html>