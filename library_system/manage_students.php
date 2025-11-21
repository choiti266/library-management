<?php
include 'config.php';
checkAdminLogin();

// Approve student
if (isset($_GET['approve_id'])) {
    $student_id = $_GET['approve_id'];
    $conn->query("UPDATE students SET status='approved' WHERE id=$student_id");
    $message = "Student approved successfully!";
}

// Delete student
if (isset($_GET['delete_id'])) {
    $student_id = $_GET['delete_id'];
    $conn->query("DELETE FROM students WHERE id=$student_id");
    $message = "Student deleted successfully!";
}

$students = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <span>Welcome, Admin</span>
                <a href="admin_dashboard.php">Dashboard</a>
                <a href="manage_students.php" class="active">Manage Students</a>
                <a href="manage_books.php">Manage Books</a>
                <a href="manage_issues.php">Manage Issues</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Manage Students</h2>
        
        <?php if (isset($message)): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Joined Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($students->num_rows > 0) {
                        while ($student = $students->fetch_assoc()): 
                            $status_class = $student['status'] == 'approved' ? 'status-approved' : 'status-pending';
                    ?>
                    <tr>
                        <td><?php echo $student['id']; ?></td>
                        <td><strong><?php echo $student['student_id']; ?></strong></td>
                        <td><?php echo $student['name']; ?></td>
                        <td><?php echo $student['email']; ?></td>
                        <td><span class="<?php echo $status_class; ?>"><?php echo ucfirst($student['status']); ?></span></td>
                        <td><?php echo date('M j, Y', strtotime($student['created_at'])); ?></td>
                        <td>
                            <?php if ($student['status'] == 'pending'): ?>
                                <a href="manage_students.php?approve_id=<?php echo $student['id']; ?>" class="btn btn-success">Approve</a>
                            <?php endif; ?>
                            <a href="manage_students.php?delete_id=<?php echo $student['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center;'>No students found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>