<?php
include 'config.php';
checkAdminLogin();

// Process book request
if (isset($_GET['process_id'])) {
    $request_id = $_GET['process_id'];
    $conn->query("UPDATE book_requests SET status = 'processed' WHERE id = $request_id");
    $message = "Book request marked as processed!";
}

// Get all book requests
$requests = $conn->query("
    SELECT r.*, s.name as student_name, s.student_id 
    FROM book_requests r 
    JOIN students s ON r.student_id = s.id 
    ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Requests</title>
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
                <a href="view_feedback.php">View Feedback</a>
                <a href="view_requests.php" class="active">Book Requests</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Book Requests from Students</h2>
        
        <?php if (isset($message)): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($requests->num_rows > 0) {
                        while ($request = $requests->fetch_assoc()): 
                            $status_class = $request['status'] == 'pending' ? 'status-pending' : 'status-approved';
                    ?>
                    <tr>
                        <td><strong><?php echo $request['student_id']; ?></strong></td>
                        <td><?php echo $request['student_name']; ?></td>
                        <td><strong><?php echo $request['book_title']; ?></strong></td>
                        <td><?php echo $request['author'] ? $request['author'] : 'Not specified'; ?></td>
                        <td><?php echo date('M j, Y', strtotime($request['created_at'])); ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo ucfirst($request['status']); ?></span></td>
                        <td>
                            <?php if ($request['status'] == 'pending'): ?>
                                <a href="view_requests.php?process_id=<?php echo $request['id']; ?>" class="btn btn-success">Mark as Processed</a>
                            <?php else: ?>
                                <button class="btn" disabled>Processed</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center;'>No book requests found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>