<?php
include 'config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Check if student ID already exists
    $check = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $check->bind_param("s", $student_id);
    $check->execute();
    $check->store_result();
    
    if ($check->num_rows > 0) {
        $error = "Student ID already exists! Please use a different ID.";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (student_id, name, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $student_id, $name, $email, $password);
        
        if ($stmt->execute()) {
            $message = "Registration successful! Please wait for admin approval. You can login once approved.";
        } else {
            $error = "Registration failed! Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="student_login.php">Student Login</a>
                <a href="admin_login.php">Admin Login</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="form-container">
            <h2>Student Registration</h2>
            
            <?php if ($message): ?>
                <div class="alert success"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert error"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Student ID *</label>
                    <input type="text" name="student_id" required placeholder="Enter your student ID">
                </div>
                
                <div class="form-group">
                    <label>Full Name *</label>
                    <input type="text" name="name" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label>Password *</label>
                    <input type="password" name="password" required placeholder="Create password">
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">Register</button>
            </form>
            
            <p style="text-align: center; margin-top: 20px;">
                Already registered? <a href="student_login.php">Login here</a>
            </p>
        </div>
    </div>
</body>
</html>