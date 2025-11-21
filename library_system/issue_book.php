<?php
include 'config.php';
checkStudentLogin();

$message = '';
$error = '';

if (isset($_GET['book_id'])) {
    $book_id = $_GET['book_id'];
    $student_id = $_SESSION['student_id'];
    
    // Check if book is available
    $book_check = $conn->query("SELECT * FROM books WHERE id = $book_id");
    if ($book_check->num_rows > 0) {
        $book = $book_check->fetch_assoc();
        
        if ($book['available_copies'] > 0) {
            // Check if student already has this book
            $existing_issue = $conn->query("SELECT id FROM issues WHERE book_id = $book_id AND student_id = $student_id AND status = 'issued'");
            
            if ($existing_issue->num_rows > 0) {
                $error = "You have already issued this book!";
            } else {
                // Issue the book
                $issue_date = date('Y-m-d');
                $due_date = date('Y-m-d', strtotime('+14 days')); // 14 days from today
                
                $insert_sql = "INSERT INTO issues (book_id, student_id, issue_date, due_date, status) 
                              VALUES ($book_id, $student_id, '$issue_date', '$due_date', 'issued')";
                
                if ($conn->query($insert_sql)) {
                    // Update available copies
                    $conn->query("UPDATE books SET available_copies = available_copies - 1 WHERE id = $book_id");
                    $message = "Book '{$book['title']}' issued successfully! Due date: $due_date";
                } else {
                    $error = "Error issuing book: " . $conn->error;
                }
            }
        } else {
            $error = "This book is not available for issuing!";
        }
    } else {
        $error = "Book not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue Book</title>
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
                <a href="my_books.php">My Books</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Issue Book</h2>
        
        <?php if ($message): ?>
            <div class="alert success"><?php echo $message; ?></div>
            <a href="books.php" class="btn">Browse More Books</a>
            <a href="my_books.php" class="btn btn-success">View My Books</a>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
            <a href="books.php" class="btn">Back to Books</a>
        <?php endif; ?>
        
        <?php if (!$message && !$error && isset($_GET['book_id'])): ?>
            <div class="alert">
                <p>Are you sure you want to issue this book?</p>
                <div style="margin-top: 20px;">
                    <a href="issue_book.php?book_id=<?php echo $_GET['book_id']; ?>" class="btn btn-success">Yes, Issue Book</a>
                    <a href="books.php" class="btn btn-danger">Cancel</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>