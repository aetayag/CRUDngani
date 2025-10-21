<?php
session_start();
include 'db_connection.php';

// Database connection
$host = "sql309.infinityfree.com";
$user = "if0_40217227"; // change if needed
$pass = "hYyeB07tY9R"; // your MySQL password if any
$dbname = "if0_40217227_grading_system";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get input values
$email = $_POST['email'];
$password = $_POST['password'];

// Check if teacher exists
$sql = "SELECT * FROM teachers WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $teacher = $result->fetch_assoc();

    // Verify password
// For testing only (plain text comparison)
if ($password === $teacher['password']) {

        // Login success
        $_SESSION['teacher_id'] = $teacher['teacher_id'];
        $_SESSION['fullname'] = $teacher['fullname'];

        header("Location: homepage.php"); // redirect to dashboard or home page
        exit();
    } else {
        echo "<script>alert('Invalid password'); window.location.href='homepage.php';</script>";
    }
} else {
    echo "<script>alert('Email not found'); window.location.href='index.php';</script>";
}

$conn->close();
?>
