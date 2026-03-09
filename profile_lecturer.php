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

// Get lecturer details
$lecturer_id = $_SESSION['user_id'];
$lecturer = [];

try {
    $stmt = $conn->prepare("SELECT * FROM lecturers WHERE lecturer_id = ?");
    if (!$stmt) {
        throw new Exception("Database error: " . $stmt->error);
    }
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

    // Handle profile update
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $title = $_POST['title'];
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $email = $_POST['email'];
        $mobile_phone = $_POST['mobile_phone'];
        $office_phone = $_POST['office_phone'];
        $office_location = $_POST['office_location'];
        $department = $_POST['department'];

        $update_stmt = $conn->prepare("
            UPDATE lecturers SET 
            title = ?,
            first_name = ?,
            last_name = ?,
            email = ?,
            mobile_phone = ?,
            office_phone = ?,
            office_location = ?,
            department = ?
            WHERE lecturer_id = ?
        ");
        
        
        $update_stmt->bind_param("sssssssss", 
            $title,
            $first_name,
            $last_name,
            $email,
            $mobile_phone,
            $office_phone,
            $office_location,
            $department,
            $lecturer_id
        );

        if ($update_stmt->execute()) {
            $_SESSION['success'] = "Profile updated successfully!";
            header("Location: profile_lecturer.php");
            exit();
        } else {
            throw new Exception("Error updating profile: " . $update_stmt->error);
        }
    }
} catch (Exception $e) {
    $_SESSION['error'] = $e->getMessage();
    header("Location: profile_lecturer.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - UCC Registry</title>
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
        .profile-img {
            width: 150px;
            height: 150px;
            object-fit: cover;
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
                            <a class="nav-link" href="dashboard_lecturer.php">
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
                            <a class="nav-link active" href="profile_lecturer.php">
                                <i class="bi bi-person me-2"></i>Profile
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">My Profile</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> <?php echo htmlspecialchars($lecturer['title'] . ' ' . $lecturer['first_name'] . ' ' . $lecturer['last_name']); ?>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="profile_lecturer.php"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Display success/error messages -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <h4><?php echo htmlspecialchars($lecturer['title'] . ' ' . $lecturer['first_name'] . ' ' . $lecturer['last_name']); ?></h4>
                                <p class="text-muted"><?php echo htmlspecialchars($lecturer['lecturer_id']); ?></p>
                                <p class="text-muted"><?php echo htmlspecialchars($lecturer['department']); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST">
                                    <div class="row mb-3">
                                        <div class="col-md-2">
                                            <label class="form-label">Title</label>
                                            <select name="title" class="form-select">
                                                <option value="Prof." <?php echo $lecturer['title'] === 'Prof.' ? 'selected' : ''; ?>>Prof.</option>
                                                <option value="Dr." <?php echo $lecturer['title'] === 'Dr.' ? 'selected' : ''; ?>>Dr.</option>
                                                <option value="Mr." <?php echo $lecturer['title'] === 'Mr.' ? 'selected' : ''; ?>>Mr.</option>
                                                <option value="Mrs." <?php echo $lecturer['title'] === 'Mrs.' ? 'selected' : ''; ?>>Mrs.</option>
                                                <option value="Ms." <?php echo $lecturer['title'] === 'Ms.' ? 'selected' : ''; ?>>Ms.</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">First Name</label>
                                            <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($lecturer['first_name']); ?>" required>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($lecturer['last_name']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Lecturer ID</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($lecturer['lecturer_id']); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Department</label>
                                        <input type="text" name="department" class="form-control" value="<?php echo htmlspecialchars($lecturer['department']); ?>" required>
                                    </div>
                                    <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($lecturer['email'] ?? ''); ?>" required>
</div>
<div class="mb-3">
    <label class="form-label">Mobile Phone</label>
    <input type="tel" name="mobile_phone" class="form-control" value="<?php echo htmlspecialchars($lecturer['mobile_phone'] ?? ''); ?>">
</div>
<div class="mb-3">
    <label class="form-label">Office Phone</label>
    <input type="tel" name="office_phone" class="form-control" value="<?php echo htmlspecialchars($lecturer['office_phone'] ?? ''); ?>">
</div>
<div class="mb-3">
    <label class="form-label">Office Location</label>
    <input type="text" name="office_location" class="form-control" value="<?php echo htmlspecialchars($lecturer['office_location'] ?? ''); ?>">
</div>
                                    <button type="submit" class="btn btn-primary">Update Profile</button>
                                </form>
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