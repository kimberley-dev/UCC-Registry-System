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

    // Get gradebook data if course is selected
    $course_details = null;
    $assignments = [];
    $students = [];
    $grades = [];
    
    if ($course_code) {
        // Verify lecturer teaches this course
        $verify_stmt = $conn->prepare("
            SELECT cs.semester, cs.year 
            FROM course_schedule cs
            WHERE cs.course_code = ? AND cs.lecturer_id = ?
        ");
        $verify_stmt->bind_param("ss", $course_code, $lecturer_id);
        $verify_stmt->execute();
        $verify_result = $verify_stmt->get_result();
        
        if (!$verify_result->num_rows) {
            throw new Exception("You are not assigned to this course");
        }
        
        $course_schedule = $verify_result->fetch_assoc();

        // Get course details
        $course_stmt = $conn->prepare("SELECT * FROM courses WHERE course_code = ?");
        $course_stmt->bind_param("s", $course_code);
        $course_stmt->execute();
        $course_details = $course_stmt->get_result()->fetch_assoc();

        // Get assignments for this course
        $assignments_stmt = $conn->prepare("
            SELECT * FROM assignments 
            WHERE course_code = ?
            ORDER BY due_date
        ");
        $assignments_stmt->bind_param("s", $course_code);
        $assignments_stmt->execute();
        $assignments = $assignments_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Get enrolled students
        $students_stmt = $conn->prepare("
            SELECT s.student_id, s.first_name, s.last_name
            FROM students s
            JOIN course_enrollments ce ON s.student_id = ce.student_id
            WHERE ce.course_code = ? AND ce.semester = ? AND ce.year = ?
            ORDER BY s.last_name, s.first_name
        ");
        $students_stmt->bind_param("sss", 
            $course_code, 
            $course_schedule['semester'], 
            $course_schedule['year']
        );
        $students_stmt->execute();
        $students = $students_stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        // Get grades for these students and assignments
        if (!empty($students)) {
            $student_ids = array_column($students, 'student_id');
            $placeholders = implode(',', array_fill(0, count($student_ids), '?'));
            
            if (!empty($assignments)) {
                $assignment_ids = array_column($assignments, 'assignment_id');
                $assignment_placeholders = implode(',', array_fill(0, count($assignment_ids), '?'));
                
                $grades_stmt = $conn->prepare("
                    SELECT * FROM grades 
                    WHERE student_id IN ($placeholders) 
                    AND assignment_id IN ($assignment_placeholders)
                ");
                
                $types = str_repeat('s', count($student_ids)) . str_repeat('i', count($assignment_ids));
                $params = array_merge($student_ids, $assignment_ids);
                
                $grades_stmt->bind_param($types, ...$params);
                $grades_stmt->execute();
                $grades_result = $grades_stmt->get_result();
                
                while ($grade = $grades_result->fetch_assoc()) {
                    $grades[$grade['student_id']][$grade['assignment_id']] = $grade;
                }
            }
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
    <title>Gradebook - UCC Registry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar { min-height: 100vh; background-color: #343a40; color: white; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.8); }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background-color: rgba(255, 255, 255, 0.1); }
        .grade-input { width: 70px; text-align: center; }
        .table-fixed { table-layout: fixed; }
        .sticky-col { position: sticky; left: 0; background-color: white; z-index: 1; }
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
                            <a class="nav-link active" href="grades_lecturer.php"><i class="bi bi-journal-check me-2"></i>Gradebook</a>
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
                    <h1 class="h2">Gradebook</h1>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <form method="GET" class="row g-2">
                            <div class="col-md-8">
                                <select name="course" class="form-select" onchange="this.form.submit()">
                                    <option value="">Select a course...</option>
                                    <?php while ($course = $courses_result->fetch_assoc()): ?>
                                        <option value="<?php echo htmlspecialchars($course['course_code']); ?>" 
                                            <?php echo ($course_code == $course['course_code']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_code'] . " - " . $course['title']); ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">View Gradebook</button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if ($course_code && $course_details): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h3><?php echo htmlspecialchars($course_details['course_code'] . " - " . $course_details['title']); ?></h3>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($students) && !empty($assignments)): ?>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-fixed">
                                        <thead>
                                            <tr>
                                                <th class="sticky-col">Student</th>
                                                <?php foreach ($assignments as $assignment): ?>
                                                    <th>
                                                        <?php echo htmlspecialchars($assignment['title']); ?>
                                                        <br>
                                                        <small class="text-muted">(Max: <?php echo $assignment['total_points']; ?>)</small>
                                                    </th>
                                                <?php endforeach; ?>
                                                <th>Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($students as $student): ?>
                                                <tr>
                                                    <td class="sticky-col">
                                                        <?php echo htmlspecialchars($student['last_name'] . ", " . $student['first_name']); ?>
                                                    </td>
                                                    <?php 
                                                        $student_total = 0;
                                                        foreach ($assignments as $assignment): 
                                                            $grade = $grades[$student['student_id']][$assignment['assignment_id']] ?? null;
                                                            $score = $grade ? $grade['score'] : '';
                                                            $student_total += is_numeric($score) ? $score : 0;
                                                    ?>
                                                        <td>
                                                            <input type="number" 
                                                                   class="form-control grade-input" 
                                                                   value="<?php echo $score; ?>"
                                                                   data-student="<?php echo $student['student_id']; ?>"
                                                                   data-assignment="<?php echo $assignment['assignment_id']; ?>"
                                                                   min="0" 
                                                                   max="<?php echo $assignment['total_points']; ?>">
                                                        </td>
                                                    <?php endforeach; ?>
                                                    <td><strong><?php echo $student_total; ?></strong></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3">
                                    <button id="saveGradesBtn" class="btn btn-primary" onclick="alert('Save grades functionality needs to be implemented')">
                                        <i class="bi bi-save me-1"></i>Save All Grades
                                    </button>
                                </div>
                            <?php elseif (empty($assignments)): ?>
                                <div class="alert alert-info">
                                    No assignments created for this course yet. 
                                    <a href="#" class="alert-link" onclick="alert('Create assignments functionality needs to be implemented'); return false;">
                                        Create assignments
                                    </a> to start recording grades.
                                </div>
                            <?php else: ?>
                                <div class="alert alert-info">No students enrolled in this course.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        Please select a course to view the gradebook.
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>