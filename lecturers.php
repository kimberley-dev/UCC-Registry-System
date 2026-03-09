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

// Handle Add Lecturer
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lecturer_id = $_POST['lecturer_id'];
    $title = $_POST['title'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $department = $_POST['department'];
    $position = $_POST['position'];
    $password = password_hash('lecturer123', PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO lecturers (lecturer_id, title, first_name, last_name, department, position, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $lecturer_id, $title, $first_name, $last_name, $department, $position, $password);
    
    if ($stmt->execute()) {
        $success = "Lecturer added successfully";
    } else {
        $error = "Error adding lecturer: " . $conn->error;
    }
}

// Fetch Lecturers
$result = $conn->query("SELECT lecturer_id, title, first_name, last_name, department, position FROM lecturers");
if (!$result) {
    die("Database query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturers Management - UCC Registry</title>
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
            <i class="bi bi-person-badge me-2"></i>Lecturers Management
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
                <i class="bi bi-person-plus me-2"></i>Add New Lecturer
            </h4>
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="lecturer_id" class="form-label">Lecturer ID:</label>
                            <input type="text" class="form-control" name="lecturer_id" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="title" class="form-label">Title:</label>
                            <input type="text" class="form-control" name="title">
                        </div>
                        <div class="form-group mb-3">
                            <label for="first_name" class="form-label">First Name:</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="last_name" class="form-label">Last Name:</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                        <div class="form-group mb-3">
                            <label for="department" class="form-label">Department:</label>
                            <input type="text" class="form-control" name="department">
                        </div>
                        <div class="form-group mb-3">
                            <label for="position" class="form-label">Position:</label>
                            <select class="form-control" name="position" required>
                                <option value="staff">Staff</option>
                                <option value="adjunct">Adjunct</option>
                            </select>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Add Lecturer
                </button>
            </form>
        </div>

        <h4 class="mb-3">
            <i class="bi bi-list-ul me-2"></i>Lecturer List
        </h4>
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th class="action-btns">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['lecturer_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['title'] . ' ' . $row['first_name'] . ' ' . $row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['department']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($row['position'])); ?></td>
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
                No lecturers found in the database.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>