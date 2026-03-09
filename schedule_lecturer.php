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

try {
    // Get lecturer details
    $lecturer_stmt = $conn->prepare("SELECT * FROM lecturers WHERE lecturer_id = ?");
    $lecturer_stmt->bind_param("s", $lecturer_id);
    $lecturer_stmt->execute();
    $lecturer = $lecturer_stmt->get_result()->fetch_assoc();

    // Get current schedule
    $current_date = date('Y-m-d');
    $schedule_stmt = $conn->prepare("
        SELECT cs.*, c.title, 
               DATE_FORMAT(cs.class_time, '%W, %M %e') as class_day,
               DATE_FORMAT(cs.class_time, '%h:%i %p') as class_time_formatted
        FROM course_schedule cs
        JOIN courses c ON cs.course_code = c.course_code
        WHERE cs.lecturer_id = ? AND cs.class_time >= ?
        ORDER BY cs.class_time
        LIMIT 10
    ");
    $schedule_stmt->bind_param("ss", $lecturer_id, $current_date);
    $schedule_stmt->execute();
    $schedule = $schedule_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // Get office hours
    $office_hours_stmt = $conn->prepare("
        SELECT * FROM office_hours
        WHERE lecturer_id = ? AND end_time >= ?
        ORDER BY start_time
    ");
    $office_hours_stmt->bind_param("ss", $lecturer_id, $current_date);
    $office_hours_stmt->execute();
    $office_hours = $office_hours_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

} catch (Exception $e) {
    $error_message = "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule - UCC Registry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.8); }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background-color: rgba(255, 255, 255, 0.1); }
        .schedule-card { transition: all 0.3s; }
        .schedule-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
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
                            <a class="nav-link" href="courses_lecturer.php"><i class="bi bi-book me-2"></i>My Courses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="students_lecturer.php"><i class="bi bi-people me-2"></i>My Students</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="grades_lecturer.php"><i class="bi bi-journal-check me-2"></i>Gradebook</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="schedule_lecturer.php"><i class="bi bi-calendar3 me-2"></i>Schedule</a>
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
                    <h1 class="h2">My Schedule</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addOfficeHoursModal">
                        <i class="bi bi-plus-circle me-1"></i>Add Office Hours
                    </button>
                </div>

                <!-- Upcoming Classes -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Upcoming Classes</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($schedule)): ?>
                            <div class="row">
                                <?php foreach ($schedule as $class): ?>
                                    <div class="col-md-6 mb-3">
                                        <div class="card schedule-card h-100">
                                            <div class="card-body">
                                                <h5 class="card-title"><?php echo htmlspecialchars($class['course_code'] . " - " . $class['title']); ?></h5>
                                                <h6 class="card-subtitle mb-2 text-muted">
                                                    <?php echo htmlspecialchars($class['class_day'] . " at " . $class['class_time_formatted']); ?>
                                                </h6>
                                                <p class="card-text">
                                                    <strong>Location:</strong> <?php echo htmlspecialchars($class['class_location']); ?><br>
                                                    <strong>Semester:</strong> <?php echo htmlspecialchars($class['semester'] . " " . $class['year']); ?>
                                                </p>
                                                <a href="courses_lecturer.php?course=<?php echo urlencode($class['course_code']); ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    View Course
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">No upcoming classes scheduled.</div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Office Hours -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Office Hours</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($office_hours)): ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>Day</th>
                                            <th>Start Time</th>
                                            <th>End Time</th>
                                            <th>Location</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($office_hours as $oh): ?>
                                            <tr>
                                                <td><?php echo date('l', strtotime($oh['start_time'])); ?></td>
                                                <td><?php echo date('h:i A', strtotime($oh['start_time'])); ?></td>
                                                <td><?php echo date('h:i A', strtotime($oh['end_time'])); ?></td>
                                                <td><?php echo htmlspecialchars($oh['location']); ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteOfficeHour(<?php echo $oh['id']; ?>)">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info">No office hours scheduled.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </main>
        </div>
    </div>

<!-- Add Office Hours Modal -->
<div class="modal fade" id="addOfficeHoursModal" tabindex="-1" aria-labelledby="addOfficeHoursModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="officeHoursForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="addOfficeHoursModalLabel">Add Office Hours</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="lecturer_id" value="<?php echo $lecturer_id; ?>">
                    <div class="mb-3">
                        <label for="ohDay" class="form-label">Day of Week</label>
                        <select class="form-select" id="ohDay" name="day" required>
                            <option value="">Select day...</option>
                            <option value="Monday">Monday</option>
                            <option value="Tuesday">Tuesday</option>
                            <option value="Wednesday">Wednesday</option>
                            <option value="Thursday">Thursday</option>
                            <option value="Friday">Friday</option>
                        </select>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="ohStartTime" class="form-label">Start Time</label>
                            <input type="time" class="form-control" id="ohStartTime" name="start_time" required>
                        </div>
                        <div class="col-md-6">
                            <label for="ohEndTime" class="form-label">End Time</label>
                            <input type="time" class="form-control" id="ohEndTime" name="end_time" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="ohLocation" class="form-label">Location</label>
                        <input type="text" class="form-control" id="ohLocation" name="location" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="showImplementationMessage()">Save Office Hours</button>
                </div>
            </form>
        </div>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function deleteOfficeHour(id) {
            if (confirm('Are you sure you want to delete these office hours?')) {
                fetch('delete_office_hours.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: id }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error deleting office hours: ' + (data.message || 'Unknown error'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting office hours');
                });
            }
        }
    </script>
</body>
</html>