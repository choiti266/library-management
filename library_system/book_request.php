<?php
include 'config.php';
checkStudentLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_SESSION['student_id'];
    $book_title = $_POST['book_title'];
    $author = $_POST['author'];
    
    if (empty(trim($book_title))) {
        $error = "Please enter the book title!";
    } else {
        $stmt = $conn->prepare("INSERT INTO book_requests (student_id, book_title, author) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $student_id, $book_title, $author);
        
        if ($stmt->execute()) {
            $message = "Book request submitted successfully! We'll review your request.";
        } else {
            $error = "Error submitting book request. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Book</title>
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
                <a href="feedback.php">Feedback</a>
                <a href="book_request.php" class="active">Request Book</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Request a Book</h2>
        
        <?php if ($message): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label>Book Title *</label>
                    <input type="text" name="book_title" required placeholder="Enter the book title you want to request">
                </div>
                
                <div class="form-group">
                    <label>Author (Optional)</label>
                    <input type="text" name="author" placeholder="Enter the author's name if known">
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">Submit Request</button>
            </form>
        </div>

        <div class="feature-card" style="margin-top: 30px;">
            <h3>📖 Why request books?</h3>
            <ul style="text-align: left; margin-top: 15px; line-height: 1.8;">
                <li>🔍 Can't find a book you need?</li>
                <li>📚 Want us to add specific subjects?</li>
                <li>🎯 Need books for your projects/research?</li>
                <li>💡 Suggest popular books for all students</li>
                <li>🚀 Help us improve our collection</li>
            </ul>
        </div>
    </div>
</body>
</html>