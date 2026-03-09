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

// Handle Add Student
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $middle_name = $_POST['middle_name'] ?? '';
    $personal_email = $_POST['personal_email'];
    $student_email = $_POST['student_email'];
    $mobile_phone = $_POST['mobile_phone'];
    $home_phone = $_POST['home_phone'] ?? '';
    $work_phone = $_POST['work_phone'] ?? '';
    $home_address = $_POST['home_address'] ?? '';
    $next_of_kin = $_POST['next_of_kin'] ?? '';
    $next_of_kin_phone = $_POST['next_of_kin_phone'] ?? '';
    $program_of_study = $_POST['program_of_study'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO students (
        student_id, first_name, middle_name, last_name, personal_email, student_email,
        mobile_phone, home_phone, work_phone, home_address, next_of_kin, next_of_kin_phone,
        program_of_study, password
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param("ssssssssssssss", 
        $student_id, $first_name, $middle_name, $last_name, $personal_email, $student_email,
        $mobile_phone, $home_phone, $work_phone, $home_address, $next_of_kin, $next_of_kin_phone,
        $program_of_study, $password
    );
    
    if ($stmt->execute()) {
        $success = "Student added successfully";
    } else {
        $error = "Error adding student: " . $conn->error;
    }
}

// Fetch Students
$result = $conn->query("SELECT 
    student_id, first_name, middle_name, last_name, 
    personal_email, student_email, mobile_phone,
    program_of_study, gpa 
    FROM students");
if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management - UCC Registry</title>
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
            <i class="bi bi-people me-2"></i>Students Management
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
                <i class="bi bi-person-plus me-2"></i>Add New Student
            </h4>
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="student_id" class="form-label">Student ID:</label>
                            <input type="text" class="form-control" name="student_id" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="first_name" class="form-label">First Name:</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="middle_name" class="form-label">Middle Name:</label>
                            <input type="text" class="form-control" name="middle_name">
                        </div>
                        <div class="form-group mb-3">
                            <label for="last_name" class="form-label">Last Name:</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="personal_email" class="form-label">Personal Email:</label>
                            <input type="email" class="form-control" name="personal_email" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="student_email" class="form-label">Student Email:</label>
                            <input type="email" class="form-control" name="student_email" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="mobile_phone" class="form-label">Mobile Phone:</label>
                            <input type="text" class="form-control" name="mobile_phone" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="home_phone" class="form-label">Home Phone:</label>
                            <input type="text" class="form-control" name="home_phone">
                        </div>
                        <div class="form-group mb-3">
                            <label for="work_phone" class="form-label">Work Phone:</label>
                            <input type="text" class="form-control" name="work_phone">
                        </div>
                        <div class="form-group mb-3">
                            <label for="home_address" class="form-label">Home Address:</label>
                            <textarea class="form-control" name="home_address" rows="2"></textarea>
                        </div>
                        <div class="form-group mb-3">
                            <label for="next_of_kin" class="form-label">Next of Kin:</label>
                            <input type="text" class="form-control" name="next_of_kin">
                        </div>
                        <div class="form-group mb-3">
                            <label for="next_of_kin_phone" class="form-label">Next of Kin Phone:</label>
                            <input type="text" class="form-control" name="next_of_kin_phone">
                        </div>
                        <div class="form-group mb-3">
                            <label for="program_of_study" class="form-label">Program of Study:</label>
                            <input type="text" class="form-control" name="program_of_study" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Password:</label>
                            <input type="password" class="form-control" name="password" required>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Add Student
                </button>
            </form>
        </div>

        <h4 class="mb-3">
            <i class="bi bi-list-ul me-2"></i>Student List
        </h4>
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First Name</th>
                            <th>Middle Name</th>
                            <th>Last Name</th>
                            <th>Student Email</th>
                            <th>Mobile</th>
                            <th>Program</th>
                            <th>GPA</th>
                            <th class="action-btns">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['student_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['first_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['middle_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['student_email']); ?></td>
                                <td><?php echo htmlspecialchars($row['mobile_phone']); ?></td>
                                <td><?php echo htmlspecialchars($row['program_of_study']); ?></td>
                                <td><?php echo htmlspecialchars($row['gpa'] ?? 'N/A'); ?></td>
                                <td class="action-btns">
                                    <button type="button" class="btn btn-warning btn-sm" onclick="alert('Edit functionality will be implemented in a future update.')">
                                        <i class="bi bi-pencil"></i> Edit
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
                No students found in the database.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>