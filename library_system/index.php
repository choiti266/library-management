<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <a href="index.php" class="active">Home</a>
                <a href="student_register.php">Student Register</a>
                <a href="student_login.php">Student Login</a>
                <a href="admin_login.php">Admin Login</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="hero">
            <h1>Welcome to Digital Library</h1>
            <p>Discover, Learn, and Grow with Our Vast Collection of Books</p>
            <div style="margin-top: 30px;">
                <a href="student_register.php" class="btn">Get Started as Student</a>
                <a href="admin_login.php" class="btn btn-success" style="margin-left: 15px;">Admin Login</a>
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <h3>📚 Browse Books</h3>
                <p>Explore thousands of books across various genres and subjects</p>
            </div>
            <div class="feature-card">
                <h3>🔐 Secure Access</h3>
                <p>Safe and secure login system for students and administrators</p>
            </div>
            <div class="feature-card">
                <h3>⏰ Easy Management</h3>
                <p>Simple book issuing, returning with automatic fine calculation</p>
            </div>
            <div class="feature-card">
                <h3>💬 Feedback System</h3>
                <p>Share your suggestions and request new books</p>
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <h3>👨‍🎓 Student Features</h3>
                <ul style="text-align: left; margin-top: 15px; line-height: 1.8;">
                    <li>✅ Book Search & Browse</li>
                    <li>✅ Issue & Return Books</li>
                    <li>✅ View Issued Books</li>
                    <li>✅ Give Feedback</li>
                    <li>✅ Request New Books</li>
                </ul>
            </div>
            <div class="feature-card">
                <h3>👨‍💼 Admin Features</h3>
                <ul style="text-align: left; margin-top: 15px; line-height: 1.8;">
                    <li>✅ Approve Student Accounts</li>
                    <li>✅ Manage Books Collection</li>
                    <li>✅ Track Book Issues</li>
                    <li>✅ View Feedback</li>
                    <li>✅ Process Book Requests</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>