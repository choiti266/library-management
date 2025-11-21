<?php
include 'config.php';
checkAdminLogin();

// Get all issues
$issues = $conn->query("
    SELECT i.*, b.title, b.isbn, s.name as student_name, s.student_id 
    FROM issues i 
    JOIN books b ON i.book_id = b.id 
    JOIN students s ON i.student_id = s.id 
    ORDER BY i.issue_date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Issues</title>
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
                <a href="manage_issues.php" class="active">Manage Issues</a>
                <a href="view_feedback.php">View Feedback</a>
                <a href="view_requests.php">Book Requests</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Manage Book Issues</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Issue ID</th>
                        <th>Student</th>
                        <th>Book</th>
                        <th>ISBN</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Fine</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($issues->num_rows > 0) {
                        while ($issue = $issues->fetch_assoc()): 
                            $today = new DateTime();
                            $due_date = new DateTime($issue['due_date']);
                            $days_remaining = $today->diff($due_date)->format('%r%a');
                            
                            if ($issue['status'] == 'issued') {
                                $status_color = $days_remaining < 0 ? '#e74c3c' : ($days_remaining <= 3 ? '#f39c12' : '#27ae60');
                                $status_text = $days_remaining < 0 ? 'Overdue' : $days_remaining . ' days remaining';
                            } else {
                                $status_color = '#27ae60';
                                $status_text = 'Returned';
                            }
                    ?>
                    <tr>
                        <td>#<?php echo $issue['id']; ?></td>
                        <td><?php echo $issue['student_name']; ?> (<?php echo $issue['student_id']; ?>)</td>
                        <td><strong><?php echo $issue['title']; ?></strong></td>
                        <td><?php echo $issue['isbn']; ?></td>
                        <td><?php echo $issue['issue_date']; ?></td>
                        <td><?php echo $issue['due_date']; ?></td>
                        <td><?php echo $issue['return_date'] ? $issue['return_date'] : 'Not returned'; ?></td>
                        <td>₹<?php echo $issue['fine']; ?></td>
                        <td style="color: <?php echo $status_color; ?>; font-weight: bold;">
                            <?php echo $status_text; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='9' style='text-align: center;'>No book issues found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>