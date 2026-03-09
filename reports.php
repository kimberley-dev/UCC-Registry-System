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

// Get all students for dropdown
$students = [];
$students_query = $conn->query("SELECT student_id, CONCAT(first_name, ' ', last_name) AS student_name FROM students ORDER BY last_name, first_name");
if ($students_query) {
    while ($row = $students_query->fetch_assoc()) {
        $students[] = $row;
    }
}

// Handle Report Generation
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $report_type = $_POST['report_type'];
    $admin_id = $_SESSION['user_id'];
    $student_id = isset($_POST['student_id']) ? $_POST['student_id'] : null;
    
    // Generate report data based on type
    $report_data = '';
    $report_title = '';
    
    if ($report_type === 'student_performance') {
        $report_title = "Student Academic Performance Report";
        $report_data = "<h3>$report_title</h3>";
        $report_data .= "<p>Generated on: " . date('Y-m-d H:i:s') . "</p>";
        
        // Get student performance data
        $query = "SELECT s.student_id, 
                 CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                 s.program_of_study,
                 s.gpa,
                 COUNT(ce.enrollment_id) AS courses_taken,
                 AVG(ce.overall_grade) AS average_grade
                 FROM students s
                 LEFT JOIN course_enrollments ce ON s.student_id = ce.student_id";
        
        // Add filter if a specific student was selected
        if ($student_id) {
            $query .= " WHERE s.student_id = '$student_id'";
        }
        
        $query .= " GROUP BY s.student_id ORDER BY s.gpa DESC";
        
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            $report_data .= '<table class="table table-bordered">';
            $report_data .= '<thead><tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Program</th>
                            <th>GPA</th>
                            <th>Courses Taken</th>
                            <th>Average Grade</th>
                            </tr></thead><tbody>';
            
            while ($row = $result->fetch_assoc()) {
                $report_data .= sprintf('<tr>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%.2f</td>
                    <td>%d</td>
                    <td>%.2f</td>
                    </tr>', 
                    htmlspecialchars($row['student_id']),
                    htmlspecialchars($row['student_name']),
                    htmlspecialchars($row['program_of_study']),
                    $row['gpa'],
                    $row['courses_taken'],
                    $row['average_grade'] ?? 0
                );
            }
            $report_data .= '</tbody></table>';
        } else {
            $report_data .= '<p>No student performance data available.</p>';
        }
        
    } elseif ($report_type === 'course_enrollment') {
        $report_title = "Course Enrollment Statistics Report";
        $report_data = "<h3>$report_title</h3>";
        $report_data .= "<p>Generated on: " . date('Y-m-d H:i:s') . "</p>";
        
        // Get course enrollment data
        $query = "SELECT c.course_code, 
                 c.title, 
                 c.credits,
                 COUNT(ce.student_id) AS enrollment_count,
                 AVG(ce.overall_grade) AS average_grade
                 FROM courses c
                 LEFT JOIN course_enrollments ce ON c.course_code = ce.course_code";
        
        // Add filter if a specific student was selected
        if ($student_id) {
            $query .= " WHERE ce.student_id = '$student_id'";
        }
        
        $query .= " GROUP BY c.course_code ORDER BY enrollment_count DESC";
        
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            $report_data .= '<table class="table table-bordered">';
            $report_data .= '<thead><tr>
                            <th>Course Code</th>
                            <th>Title</th>
                            <th>Credits</th>
                            <th>Enrollments</th>
                            <th>Average Grade</th>
                            </tr></thead><tbody>';
            
            while ($row = $result->fetch_assoc()) {
                $report_data .= sprintf('<tr>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%d</td>
                    <td>%d</td>
                    <td>%.2f</td>
                    </tr>', 
                    htmlspecialchars($row['course_code']),
                    htmlspecialchars($row['title']),
                    $row['credits'],
                    $row['enrollment_count'],
                    $row['average_grade'] ?? 0
                );
            }
            $report_data .= '</tbody></table>';
        } else {
            $report_data .= '<p>No course enrollment data available.</p>';
        }
    } elseif ($report_type === 'student_enrollments') {
        $report_title = "Detailed Student Enrollments Report";
        $report_data = "<h3>$report_title</h3>";
        $report_data .= "<p>Generated on: " . date('Y-m-d H:i:s') . "</p>";
        
        // Check if a specific student was selected
        if ($student_id) {
            // Get detailed information for the selected student
            $student_query = $conn->prepare("SELECT * FROM students WHERE student_id = ?");
            $student_query->bind_param("s", $student_id);
            $student_query->execute();
            $student_result = $student_query->get_result();
            
            if ($student_result && $student_result->num_rows > 0) {
                $student = $student_result->fetch_assoc();
                $report_data .= '<div class="student-info mb-4">';
                $report_data .= '<h4>Student Information</h4>';
                $report_data .= '<table class="table table-bordered">';
                $report_data .= '<tr><th>Student ID</th><td>' . htmlspecialchars($student['student_id']) . '</td></tr>';
                $report_data .= '<tr><th>Name</th><td>' . htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) . '</td></tr>';
                $report_data .= '<tr><th>Program</th><td>' . htmlspecialchars($student['program_of_study']) . '</td></tr>';
                $report_data .= '<tr><th>GPA</th><td>' . htmlspecialchars($student['gpa']) . '</td></tr>';
                $report_data .= '<tr><th>Email</th><td>' . htmlspecialchars($student['student_email']) . '</td></tr>';
                $report_data .= '<tr><th>Phone</th><td>' . htmlspecialchars($student['mobile_phone']) . '</td></tr>';
                $report_data .= '</table></div>';
            }
        }
        
        // Get detailed student enrollments
        $query = "SELECT s.student_id, 
                 CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                 c.course_code,
                 c.title AS course_title,
                 ce.semester,
                 ce.year,
                 ce.overall_grade
                 FROM students s
                 JOIN course_enrollments ce ON s.student_id = ce.student_id
                 JOIN courses c ON ce.course_code = c.course_code";
        
        // Add filter if a specific student was selected
        if ($student_id) {
            $query .= " WHERE s.student_id = '$student_id'";
        }
        
        $query .= " ORDER BY s.last_name, s.first_name, ce.year DESC, ce.semester";
        
        $result = $conn->query($query);
        if ($result && $result->num_rows > 0) {
            $report_data .= '<h4>Course Enrollments</h4>';
            $report_data .= '<table class="table table-bordered">';
            $report_data .= '<thead><tr>
                            <th>Student ID</th>
                            <th>Name</th>
                            <th>Course Code</th>
                            <th>Course Title</th>
                            <th>Semester</th>
                            <th>Year</th>
                            <th>Grade</th>
                            </tr></thead><tbody>';
            
            while ($row = $result->fetch_assoc()) {
                $report_data .= sprintf('<tr>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%s</td>
                    <td>%d</td>
                    <td>%.2f</td>
                    </tr>', 
                    htmlspecialchars($row['student_id']),
                    htmlspecialchars($row['student_name']),
                    htmlspecialchars($row['course_code']),
                    htmlspecialchars($row['course_title']),
                    htmlspecialchars($row['semester']),
                    $row['year'],
                    $row['overall_grade'] ?? 'N/A'
                );
            }
            $report_data .= '</tbody></table>';
        } else {
            $report_data .= '<p>No student enrollment data available.</p>';
        }
    }
    
    // Save report to database
    $stmt = $conn->prepare("INSERT INTO reports (report_type, report_data, generated_by) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $report_title, $report_data, $admin_id);
    $stmt->execute();
}

// Fetch Reports
$reports_result = $conn->query("SELECT r.report_id, r.report_type, r.generated_date, 
                       CONCAT(a.first_name, ' ', a.last_name) AS generated_by
                       FROM reports r
                       JOIN administrators a ON r.generated_by = a.admin_id
                       ORDER BY r.generated_date DESC");
if (!$reports_result) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports Management - UCC Registry</title>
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
        .report-view {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        .student-info {
            background-color: #e9ecef;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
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
            <i class="bi bi-graph-up me-2"></i>Reports Management
        </h2>

        <div class="form-section">
            <h4 class="mb-4">
                <i class="bi bi-file-earmark-plus me-2"></i>Generate New Report
            </h4>
            <form method="POST" class="mb-4">
                <div class="form-group mb-3">
                    <label for="report_type" class="form-label">Report Type:</label>
                    <select class="form-control" name="report_type" id="report_type" required>
                        <option value="student_performance">Student Academic Performance</option>
                        <option value="course_enrollment">Course Enrollment Statistics</option>
                        <option value="student_enrollments">Detailed Student Enrollments</option>
                    </select>
                </div>
                
                <div class="form-group mb-3">
                    <label for="student_id" class="form-label">Select Student (optional):</label>
                    <select class="form-control" name="student_id" id="student_id">
                        <option value="">-- All Students --</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo htmlspecialchars($student['student_id']); ?>">
                                <?php echo htmlspecialchars($student['student_name'] . ' (' . $student['student_id'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-file-earmark-arrow-down me-1"></i> Generate Report
                </button>
            </form>
        </div>

        <h4 class="mb-3">
            <i class="bi bi-list-ul me-2"></i>Generated Reports
        </h4>
        <?php if ($reports_result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Report Type</th>
                            <th>Generated Date</th>
                            <th>Generated By</th>
                            <th class="action-btns">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $reports_result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['report_id']); ?></td>
        <td><?php echo htmlspecialchars($row['report_type']); ?></td>
        <td><?php echo htmlspecialchars($row['generated_date']); ?></td>
        <td><?php echo htmlspecialchars($row['generated_by']); ?></td>
        <td class="action-btns">
    <button class="btn btn-info btn-sm" onclick="alert('View Report functionality to be implemented')">
        <i class="bi bi-eye"></i> View
    </button>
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
                No reports have been generated yet.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
