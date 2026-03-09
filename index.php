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

// Check if user is already logged in
session_start();
if (isset($_SESSION['user_type'])) {
    header("Location: dashboard_" . $_SESSION['user_type'] . ".php");
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCC Registry Department</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo img {
            max-width: 200px;
            filter: drop-shadow(0 2px 5px rgba(0,0,0,0.2));
        }
        .login-option {
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            border-radius: 10px;
            color: white;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }
        .login-option:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
        }
        .login-option.student {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }
        .login-option.lecturer {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        .login-option.admin {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }
        .login-option i {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        .login-form-container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .btn-submit:hover {
            background: linear-gradient(135deg, #5a6fd1 0%, #6a4299 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-container">
            <div class="logo">
                <img src="logo.png" alt="UCC Logo" class="img-fluid">
                <h2 class="mt-3 text-primary">UCC Registry Department</h2>
            </div>
            
            <h4 class="text-center mb-4">Select Login Option</h4>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <button class="login-option student w-100" onclick="showLoginForm('student')">
                        <i class="fas fa-user-graduate"></i>
                        <h5 class="card-title">Student Login</h5>
                    </button>
                </div>
                <div class="col-md-4">
                    <button class="login-option lecturer w-100" onclick="showLoginForm('lecturer')">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <h5 class="card-title">Lecturer Login</h5>
                    </button>
                </div>
                <div class="col-md-4">
                    <button class="login-option admin w-100" onclick="showLoginForm('admin')">
                        <i class="fas fa-user-shield"></i>
                        <h5 class="card-title">Admin Login</h5>
                    </button>
                </div>
            </div>
            
            <div id="loginFormContainer" class="login-form-container mt-4" style="display: none;">
                <form id="loginForm" action="login.php" method="POST">
                    <input type="hidden" name="user_type" id="user_type">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username/ID</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-submit text-white w-100 py-2">Login</button>
                </form>
            </div>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger mt-3">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success mt-3">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showLoginForm(userType) {
            document.getElementById('user_type').value = userType;
            document.getElementById('loginFormContainer').style.display = 'block';
            document.getElementById('loginForm').scrollIntoView({ behavior: 'smooth' });
            
            // Set placeholder based on user type
            const usernameField = document.getElementById('username');
            if (userType === 'student') {
                usernameField.placeholder = 'e.g. S1001';
            } else if (userType === 'lecturer') {
                usernameField.placeholder = 'e.g. L2001';
            } else if (userType === 'admin') {
                usernameField.placeholder = 'e.g. A1001';
            }
        }
    </script>
</body>
</html>