<?php
include 'config.php';
checkStudentLogin();

$student_id = $_SESSION['student_id'];

// Get student's issued books
$issued_books = $conn->query("
    SELECT i.*, b.title, b.author, b.isbn
    FROM issues i 
    JOIN books b ON i.book_id = b.id 
    WHERE i.student_id = $student_id 
    ORDER BY i.issue_date DESC
");

// Return book functionality
if (isset($_GET['return_id'])) {
    $issue_id = $_GET['return_id'];
    
    // Get issue details
    $issue = $conn->query("SELECT * FROM issues WHERE id = $issue_id")->fetch_assoc();
    $book_id = $issue['book_id'];
    $return_date = date('Y-m-d');
    
    // Calculate fine if overdue
    $fine = 0;
    if ($return_date > $issue['due_date']) {
        $days_overdue = (strtotime($return_date) - strtotime($issue['due_date'])) / (60 * 60 * 24);
        $fine = $days_overdue * 10; // ₹10 per day fine
    }
    
    // Update issue record
    $conn->query("UPDATE issues SET return_date = '$return_date', fine = $fine, status = 'returned' WHERE id = $issue_id");
    
    // Update available copies
    $conn->query("UPDATE books SET available_copies = available_copies + 1 WHERE id = $book_id");
    
    $message = "Book returned successfully!" . ($fine > 0 ? " Fine: ₹$fine" : "");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <span>Welcome, <?php echo $_SESSION['student_name']; ?></span>
                <a href="student_dashboard.php">Dashboard</a>
                <a href="books.php">Browse Books</a>
                <a href="my_books.php" class="active">My Books</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>My Books</h2>
        
        <?php if (isset($message)): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>ISBN</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Fine</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($issued_books->num_rows > 0) {
                        while ($book = $issued_books->fetch_assoc()): 
                            $today = new DateTime();
                            $due_date = new DateTime($book['due_date']);
                            $days_remaining = $today->diff($due_date)->format('%r%a');
                            
                            if ($book['status'] == 'issued') {
                                $status_color = $days_remaining < 0 ? '#e74c3c' : ($days_remaining <= 3 ? '#f39c12' : '#27ae60');
                                $status_text = $days_remaining < 0 ? 'Overdue' : $days_remaining . ' days remaining';
                            } else {
                                $status_color = '#27ae60';
                                $status_text = 'Returned';
                            }
                    ?>
                    <tr>
                        <td><strong><?php echo $book['title']; ?></strong></td>
                        <td><?php echo $book['author']; ?></td>
                        <td><?php echo $book['isbn']; ?></td>
                        <td><?php echo $book['issue_date']; ?></td>
                        <td><?php echo $book['due_date']; ?></td>
                        <td><?php echo $book['return_date'] ? $book['return_date'] : 'Not returned'; ?></td>
                        <td>₹<?php echo $book['fine']; ?></td>
                        <td style="color: <?php echo $status_color; ?>; font-weight: bold;">
                            <?php echo $status_text; ?>
                        </td>
                        <td>
                            <?php if ($book['status'] == 'issued'): ?>
                                <a href="my_books.php?return_id=<?php echo $book['id']; ?>" class="btn btn-danger" 
                                   onclick="return confirm('Are you sure you want to return this book?')">Return Book</a>
                            <?php else: ?>
                                <button class="btn" disabled>Returned</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='9' style='text-align: center;'>No books issued yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>