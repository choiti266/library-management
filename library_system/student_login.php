<?php
include 'config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, name, password, status FROM students WHERE student_id = ?");
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $db_password, $status);
        $stmt->fetch();
        
        if ($status == 'pending') {
            $error = "Your account is pending approval from admin! Please wait for approval.";
        } elseif ($password === $db_password) {
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_id'] = $id;
            $_SESSION['student_name'] = $name;
            $_SESSION['student_student_id'] = $student_id;
            header('Location: student_dashboard.php');
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Student ID not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="student_register.php">Register</a>
                <a href="admin_login.php">Admin Login</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="form-container">
            <h2>Student Login</h2>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Student ID *</label>
                    <input type="text" name="student_id" required placeholder="Enter your student ID">
                </div>
                
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">Login</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                Don't have account? <a href="student_register.php">Register here</a>
            </p>
        </div>
    </div>
</body>
</html>
</html>