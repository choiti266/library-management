<?php
include 'config.php';
checkStudentLogin();

// Search functionality
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $books = $conn->query("
        SELECT * FROM books 
        WHERE title LIKE '%$search%' OR author LIKE '%$search%' OR isbn LIKE '%$search%'
        ORDER BY title
    ");
} else {
    $books = $conn->query("SELECT * FROM books ORDER BY title");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div class="navbar">
            <div class="logo">📚 LibraryMS</div>
            <div class="nav-links">
                <span>Welcome, <?php echo $_SESSION['student_name']; ?></span>
                <a href="student_dashboard.php">Dashboard</a>
                <a href="books.php" class="active">Browse Books</a>
                <a href="my_books.php">My Books</a>
                <a href="feedback.php">Feedback</a>
                <a href="book_request.php">Request Book</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Browse Books</h2>
        
        <!-- Search Bar -->
        <div class="search-container">
            <form method="GET">
                <div class="search-box">
                    <input type="text" name="search" value="<?php echo $search; ?>" 
                           placeholder="Search by title, author, or ISBN...">
                    <button type="submit" class="btn">Search</button>
                    <?php if ($search): ?>
                        <a href="books.php" class="btn btn-danger">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Available Copies</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($books->num_rows > 0) {
                        while ($book = $books->fetch_assoc()): 
                            $available = $book['available_copies'] > 0;
                            $status = $available ? 'Available' : 'Not Available';
                            $status_class = $available ? 'status-approved' : 'status-pending';
                            
                            // Check if student already has this book
                            $student_id = $_SESSION['student_id'];
                            $already_issued = $conn->query("SELECT id FROM issues WHERE book_id = {$book['id']} AND student_id = $student_id AND status = 'issued'");
                            $can_issue = $available && ($already_issued->num_rows == 0);
                    ?>
                    <tr>
                        <td><?php echo $book['isbn']; ?></td>
                        <td><strong><?php echo $book['title']; ?></strong></td>
                        <td><?php echo $book['author']; ?></td>
                        <td><?php echo $book['available_copies']; ?>/<?php echo $book['total_copies']; ?></td>
                        <td>
                            <span class="<?php echo $status_class; ?>">
                                <?php 
                                if ($already_issued->num_rows > 0) {
                                    echo 'Already Issued';
                                } else {
                                    echo $status;
                                }
                                ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($can_issue): ?>
                                <a href="issue_book.php?book_id=<?php echo $book['id']; ?>" class="btn btn-success">Issue Book</a>
                            <?php elseif ($already_issued->num_rows > 0): ?>
                                <button class="btn" disabled>Already Issued</button>
                            <?php else: ?>
                                <button class="btn" disabled>Not Available</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center;'>No books found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>