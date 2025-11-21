<?php
include 'config.php';
checkAdminLogin();

// Get statistics
$total_books = $conn->query("SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$total_students = $conn->query("SELECT COUNT(*) as total FROM students")->fetch_assoc()['total'];
$pending_approvals = $conn->query("SELECT COUNT(*) as total FROM students WHERE status='pending'")->fetch_assoc()['total'];
$issued_books = $conn->query("SELECT COUNT(*) as total FROM issues WHERE status='issued'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <span>Welcome, Admin</span>
                <a href="admin_dashboard.php" class="active">Dashboard</a>
                <a href="manage_students.php">Manage Students</a>
                <a href="manage_books.php">Manage Books</a>
                <a href="manage_issues.php">Manage Issues</a>
                <a href="view_feedback.php">View Feedback</a>
                <a href="view_requests.php">Book Requests</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Admin Dashboard</h2>
        
        <div class="dashboard-cards">
            <div class="dash-card">
                <h3>Total Books</h3>
                <div class="number"><?php echo $total_books; ?></div>
                <a href="manage_books.php" class="btn">Manage Books</a>
            </div>
            
            <div class="dash-card">
                <h3>Total Students</h3>
                <div class="number"><?php echo $total_students; ?></div>
                <a href="manage_students.php" class="btn">Manage Students</a>
            </div>
            
            <div class="dash-card">
                <h3>Pending Approvals</h3>
                <div class="number"><?php echo $pending_approvals; ?></div>
                <a href="manage_students.php" class="btn">Approve Students</a>
            </div>
            
            <div class="dash-card">
                <h3>Issued Books</h3>
                <div class="number"><?php echo $issued_books; ?></div>
                <a href="manage_issues.php" class="btn">View Issues</a>
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <h3>🚀 Quick Actions</h3>
                <div style="margin-top: 20px;">
                    <a href="manage_books.php?action=add" class="btn" style="display: block; margin: 10px 0;">Add New Book</a>
                    <a href="manage_students.php" class="btn" style="display: block; margin: 10px 0;">Approve Students</a>
                    <a href="manage_issues.php" class="btn" style="display: block; margin: 10px 0;">Manage Book Issues</a>
                </div>
            </div>
            
            <div class="feature-card">
                <h3>📊 Recent Activity</h3>
                <div style="text-align: left; margin-top: 20px;">
                    <?php
                    $recent_issues = $conn->query("
                        SELECT i.*, b.title, s.name 
                        FROM issues i 
                        JOIN books b ON i.book_id = b.id 
                        JOIN students s ON i.student_id = s.id 
                        ORDER BY i.issue_date DESC 
                        LIMIT 5
                    ");
                    
                    if ($recent_issues->num_rows > 0) {
                        while ($issue = $recent_issues->fetch_assoc()) {
                            echo "<p>📖 {$issue['title']} issued to {$issue['name']}</p>";
                        }
                    } else {
                        echo "<p>No recent activity</p>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>