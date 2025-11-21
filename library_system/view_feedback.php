<?php
include 'config.php';
checkAdminLogin();

// Get all feedback
$feedback = $conn->query("
    SELECT f.*, s.name as student_name, s.student_id 
    FROM feedback f 
    JOIN students s ON f.student_id = s.id 
    ORDER BY f.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Feedback</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <span>Welcome, Admin</span>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="manage_students.php">Manage Students</a>
                <a href="manage_books.php">Manage Books</a>
                <a href="manage_issues.php">Manage Issues</a>
                <a href="view_feedback.php" class="active">View Feedback</a>
                <a href="view_requests.php">Book Requests</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Student Feedback</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Feedback Message</th>
                        <th>Submitted Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($feedback->num_rows > 0) {
                        while ($item = $feedback->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><strong><?php echo $item['student_id']; ?></strong></td>
                        <td><?php echo $item['student_name']; ?></td>
                        <td style="max-width: 400px; word-wrap: break-word;"><?php echo nl2br(htmlspecialchars($item['message'])); ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($item['created_at'])); ?></td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center;'>No feedback received yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>