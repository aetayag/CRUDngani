<?php
session_start();
include 'db_connection.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Get form data
    $teacher_id = $_POST['id'];
    $fullname = $_POST['fullname'];
    $birthdate = $_POST['birthdate'];
    $gender = $_POST['sex'];
    $section = $_POST['section']; // using section text input
    $contact_no = $_POST['contactno'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT email FROM teachers WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        echo "<script>alert('❌ Email already registered. Please log in.'); window.location.href='login.php';</script>";
        exit;
    }

    // Insert into teachers table
    $stmt = $conn->prepare("INSERT INTO teachers (teacher_id, fullname, email, birthdate, gender, section, contact_no, password)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssss", $teacher_id, $fullname, $email, $birthdate, $gender, $section, $contact_no, $hashed_password);

    if ($stmt->execute()) {
        $_SESSION['teacher_id'] = $teacher_id;
        echo "<script>alert('✅ Registration successful! Please set up your schedule.'); window.location.href='calendar.php';</script>";
    } else {
        echo "<script>alert('❌ Registration failed: " . $stmt->error . "'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>