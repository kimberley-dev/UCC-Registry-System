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

// Check if admin is logged in
session_start();
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: index.php?error=Unauthorized access");
    exit();
}

// Handle Enroll Student
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $course_code = $_POST['course_code'];
    $semester = $_POST['semester'];
    $year = $_POST['year'];

    $stmt = $conn->prepare("INSERT INTO course_enrollments (student_id, course_code, semester, year) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $student_id, $course_code, $semester, $year);
    
    if ($stmt->execute()) {
        $success = "Student enrolled successfully";
    } else {
        $error = "Error enrolling student: " . $conn->error;
    }
}

// Fetch Enrollments
$query = "SELECT ce.enrollment_id, 
          CONCAT(s.first_name, ' ', s.last_name) AS student_name, 
          c.title AS course_title,
          ce.semester,
          ce.year
          FROM course_enrollments ce
          JOIN students s ON ce.student_id = s.student_id
          JOIN courses c ON ce.course_code = c.course_code
          ORDER BY ce.year DESC, ce.semester, student_name";

$result = $conn->query($query);
if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollments Management - UCC Registry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin-top: 30px;
            margin-bottom: 30px;
        }
        .nav-header {
            background-color: #343a40;
            padding: 15px 0;
            margin-bottom: 30px;
            border-radius: 5px;
        }
        .nav-header a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            font-weight: 500;
        }
        .nav-header a:hover {
            color: #adb5bd;
        }
        .form-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .table-responsive {
            border-radius: 8px;
            overflow: hidden;
        }
        .table th {
            background-color: #343a40;
            color: white;
        }
        .action-btns .btn {
            margin-right: 5px;
        }
        .btn-dashboard {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        .btn-logout {
            background-color: #dc3545;
            border-color: #dc3545;
        }
    </style>
</head>
<body>
    <!-- Navigation Header -->
    <div class="nav-header">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <img src="Logo.png" alt="UCC Logo" height="40" class="me-3">
                <span class="text-white">UCC Registry System</span>
            </div>
            <div>
                <a href="dashboard_admin.php" class="btn btn-dashboard btn-sm text-white">
                    <i class="bi bi-speedometer2 me-1"></i> Dashboard
                </a>
                <a href="logout.php" class="btn btn-logout btn-sm text-white">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2 class="mb-4 text-primary">
            <i class="bi bi-clipboard-check me-2"></i>Enrollments Management
        </h2>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?php echo htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="form-section">
            <h4 class="mb-4">
                <i class="bi bi-person-plus me-2"></i>Enroll New Student
            </h4>
            <form method="POST">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="student_id" class="form-label">Student:</label>
                            <select class="form-control" name="student_id" required>
                                <?php
                                $students = $conn->query("SELECT student_id, first_name, last_name FROM students ORDER BY first_name");
                                while ($student = $students->fetch_assoc()) {
                                    $name = htmlspecialchars($student['first_name'] . ' ' . $student['last_name']);
                                    $id = htmlspecialchars($student['student_id']);
                                    echo "<option value='$id'>$name ($id)</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="course_code" class="form-label">Course:</label>
                            <select class="form-control" name="course_code" required>
                                <?php
                                $courses = $conn->query("SELECT course_code, title FROM courses ORDER BY title");
                                while ($course = $courses->fetch_assoc()) {
                                    $title = htmlspecialchars($course['title']);
                                    $code = htmlspecialchars($course['course_code']);
                                    echo "<option value='$code'>$code - $title</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-3">
                            <label for="semester" class="form-label">Semester:</label>
                            <select class="form-control" name="semester" required>
                                <option value="Spring">Spring</option>
                                <option value="Summer">Summer</option>
                                <option value="Fall">Fall</option>
                                <option value="Winter">Winter</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-3">
                            <label for="year" class="form-label">Year:</label>
                            <input type="number" class="form-control" name="year" required min="2000" max="2100" value="<?php echo date('Y'); ?>">
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Enroll Student
                </button>
            </form>
        </div>

        <h4 class="mb-3">
            <i class="bi bi-list-ul me-2"></i>Enrollment List
        </h4>
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student Name</th>
                            <th>Course Title</th>
                            <th>Semester</th>
                            <th>Year</th>
                            <th class="action-btns">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['enrollment_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['course_title']); ?></td>
                                <td><?php echo htmlspecialchars($row['semester']); ?></td>
                                <td><?php echo htmlspecialchars($row['year']); ?></td>
                                <td class="action-btns">
    <button type="button" class="btn btn-danger btn-sm" onclick="alert('Delete functionality will be implemented in a future update.')">
        <i class="bi bi-trash"></i> Delete
    </button>
</td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                No enrollments found in the database.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>