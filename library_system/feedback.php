<?php
include 'config.php';
checkStudentLogin();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_SESSION['student_id'];
    $message_text = $_POST['message'];
    
    if (empty(trim($message_text))) {
        $error = "Please enter your feedback message!";
    } else {
        $stmt = $conn->prepare("INSERT INTO feedback (student_id, message) VALUES (?, ?)");
        $stmt->bind_param("is", $student_id, $message_text);
        
        if ($stmt->execute()) {
            $message = "Thank you for your feedback! We appreciate your suggestions.";
        } else {
            $error = "Error submitting feedback. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Give Feedback</title>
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
                <a href="feedback.php" class="active">Feedback</a>
                <a href="book_request.php">Request Book</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Give Feedback</h2>
        
        <?php if ($message): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST">
                <div class="form-group">
                    <label>Your Feedback Message *</label>
                    <textarea name="message" rows="6" required placeholder="Share your suggestions, comments, or issues with our library system..."></textarea>
                </div>
                
                <button type="submit" class="btn" style="width: 100%;">Submit Feedback</button>
            </form>
        </div>

        <div class="feature-card" style="margin-top: 30px;">
            <h3>💡 What kind of feedback can you give?</h3>
            <ul style="text-align: left; margin-top: 15px; line-height: 1.8;">
                <li>📚 Suggestions for new books</li>
                <li>⚡ Improvements to the library system</li>
                <li>🐛 Report any issues or bugs</li>
                <li>💡 Ideas for new features</li>
                <li>🌟 General comments about library services</li>
            </ul>
        </div>
    </div>
</body>
</html>