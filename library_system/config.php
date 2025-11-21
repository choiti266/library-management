<?php
session_start();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'library_system';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function checkAdminLogin() {
    if (!isset($_SESSION['admin_logged_in'])) {
        header('Location: admin_login.php');
        exit();
    }
}

function checkStudentLogin() {
    if (!isset($_SESSION['student_logged_in'])) {
        header('Location: student_login.php');
        exit();
    }
}
?>