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

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $personal_email = $_POST['personal_email'];
    $mobile_phone = $_POST['mobile_phone'];
    $home_phone = $_POST['home_phone'];
    $home_address = $_POST['home_address'];
    $next_of_kin = $_POST['next_of_kin'];
    $next_of_kin_phone = $_POST['next_of_kin_phone'];

    $update_stmt = $conn->prepare("
        UPDATE students SET 
        personal_email = ?,
        mobile_phone = ?,
        home_phone = ?,
        home_address = ?,
        next_of_kin = ?,
        next_of_kin_phone = ?
        WHERE student_id = ?
    ");
    $update_stmt->bind_param("sssssss", 
        $personal_email,
        $mobile_phone,
        $home_phone,
        $home_address,
        $next_of_kin,
        $next_of_kin_phone,
        $student_id
    );

    if ($update_stmt->execute()) {
        $_SESSION['success'] = "Profile updated successfully!";
        header("Location: profile.php");
        exit();
    } else {
        $_SESSION['error'] = "Error updating profile: " . $conn->error;
    }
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
                            <a class="nav-link active" href="profile.php">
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
                </div>

                <!-- Display success/error messages -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <h4><?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name']); ?></h4>
                                <p class="text-muted"><?php echo htmlspecialchars($student['student_id']); ?></p>
                            
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <label class="form-label">First Name</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['first_name']); ?>" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['last_name']); ?>" readonly>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Student ID</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['student_id']); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Program of Study</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($student['program_of_study']); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Student Email</label>
                                        <input type="email" class="form-control" value="<?php echo htmlspecialchars($student['student_email']); ?>" readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Personal Email</label>
                                        <input type="email" name="personal_email" class="form-control" value="<?php echo htmlspecialchars($student['personal_email']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Mobile Phone</label>
                                        <input type="tel" name="mobile_phone" class="form-control" value="<?php echo htmlspecialchars($student['mobile_phone']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Home Phone</label>
                                        <input type="tel" name="home_phone" class="form-control" value="<?php echo htmlspecialchars($student['home_phone']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Home Address</label>
                                        <textarea name="home_address" class="form-control"><?php echo htmlspecialchars($student['home_address']); ?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Next of Kin</label>
                                        <input type="text" name="next_of_kin" class="form-control" value="<?php echo htmlspecialchars($student['next_of_kin']); ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Next of Kin Phone</label>
                                        <input type="tel" name="next_of_kin_phone" class="form-control" value="<?php echo htmlspecialchars($student['next_of_kin_phone']); ?>">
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