<?php
include 'config.php';
checkStudentLogin();

// Get student's issued books
$student_id = $_SESSION['student_id'];
$issued_books = $conn->query("
    SELECT i.*, b.title, b.author, b.isbn
    FROM issues i 
    JOIN books b ON i.book_id = b.id 
    WHERE i.student_id = $student_id AND i.status = 'issued'
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <span>Welcome, <?php echo $_SESSION['student_name']; ?></span>
                <a href="student_dashboard.php" class="active">Dashboard</a>
                <a href="books.php">Browse Books</a>
                <a href="my_books.php">My Books</a>
                <a href="feedback.php">Feedback</a>
                <a href="book_request.php">Request Book</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Student Dashboard</h2>
        
        <div class="dashboard-cards">
            <div class="dash-card">
                <h3>📚 Available Books</h3>
                <p>Browse and search our book collection</p>
                <a href="books.php" class="btn">View Books</a>
            </div>
            
            <div class="dash-card">
                <h3>📖 My Books</h3>
                <p>View your issued books and due dates</p>
                <a href="my_books.php" class="btn">My Books</a>
            </div>
            
            <div class="dash-card">
                <h3>💬 Feedback</h3>
                <p>Share your suggestions with us</p>
                <a href="feedback.php" class="btn">Give Feedback</a>
            </div>
            
            <div class="dash-card">
                <h3>📋 Request Book</h3>
                <p>Request books we don't have</p>
                <a href="book_request.php" class="btn">Request Book</a>
            </div>
        </div>

        <h3>Currently Issued Books</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($issued_books->num_rows > 0) {
                        while ($book = $issued_books->fetch_assoc()): 
                            $due_date = new DateTime($book['due_date']);
                            $today = new DateTime();
                            $days_remaining = $today->diff($due_date)->format('%r%a');
                            $status_color = $days_remaining < 0 ? '#e74c3c' : ($days_remaining <= 3 ? '#f39c12' : '#27ae60');
                            $status_text = $days_remaining < 0 ? 'Overdue' : $days_remaining . ' days remaining';
                    ?>
                    <tr>
                        <td><?php echo $book['title']; ?></td>
                        <td><?php echo $book['author']; ?></td>
                        <td><?php echo $book['isbn']; ?></td>
                        <td><?php echo $book['issue_date']; ?></td>
                        <td><?php echo $book['due_date']; ?></td>
                        <td style="color: <?php echo $status_color; ?>; font-weight: bold;">
                            <?php echo $status_text; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center;'>No books currently issued.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>