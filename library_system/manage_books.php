<?php
include 'config.php';
checkAdminLogin();

$message = '';
$error = '';

// Add Book
if (isset($_POST['add_book'])) {
    $isbn = $_POST['isbn'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $copies = $_POST['copies'];
    
    $stmt = $conn->prepare("INSERT INTO books (isbn, title, author, total_copies, available_copies) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssii", $isbn, $title, $author, $copies, $copies);
    
    if ($stmt->execute()) {
        $message = "Book '$title' added successfully!";
    } else {
        $error = "Error adding book! ISBN might already exist.";
    }
}

// Delete Book
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $conn->query("DELETE FROM books WHERE id = $delete_id");
    $message = "Book deleted successfully!";
}

$books = $conn->query("SELECT * FROM books ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books</title>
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
                <a href="manage_books.php" class="active">Manage Books</a>
                <a href="manage_issues.php">Manage Issues</a>
                <a href="view_feedback.php">View Feedback</a>
                <a href="view_requests.php">Book Requests</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2>Manage Books</h2>
        
        <?php if ($message): ?>
            <div class="alert success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Add Book Form -->
        <div class="table-container" style="margin-bottom: 30px; padding: 20px;">
            <h3>Add New Book</h3>
            <form method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>ISBN *</label>
                        <input type="text" name="isbn" required placeholder="Enter ISBN">
                    </div>
                    <div class="form-group">
                        <label>Title *</label>
                        <input type="text" name="title" required placeholder="Enter book title">
                    </div>
                    <div class="form-group">
                        <label>Author *</label>
                        <input type="text" name="author" required placeholder="Enter author name">
                    </div>
                    <div class="form-group">
                        <label>Number of Copies *</label>
                        <input type="number" name="copies" value="1" min="1" required>
                    </div>
                </div>
                <button type="submit" name="add_book" class="btn">Add Book</button>
            </form>
        </div>

        <!-- Books List -->
        <h3>All Books (<?php echo $books->num_rows; ?>)</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Total Copies</th>
                        <th>Available</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if ($books->num_rows > 0) {
                        while ($book = $books->fetch_assoc()): 
                    ?>
                    <tr>
                        <td><?php echo $book['id']; ?></td>
                        <td><?php echo $book['isbn']; ?></td>
                        <td><strong><?php echo $book['title']; ?></strong></td>
                        <td><?php echo $book['author']; ?></td>
                        <td><?php echo $book['total_copies']; ?></td>
                        <td>
                            <span class="<?php echo $book['available_copies'] > 0 ? 'status-approved' : 'status-pending'; ?>">
                                <?php echo $book['available_copies']; ?>
                            </span>
                        </td>
                        <td>
                            <a href="manage_books.php?delete_id=<?php echo $book['id']; ?>" 
                               class="btn btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this book?')">Delete</a>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center;'>No books found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>