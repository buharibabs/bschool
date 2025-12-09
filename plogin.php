<?php
// plogin.php
require 'config.php'; // your database connection


// Get POST data
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validate input
if ($username == '' || $password == '') {
    echo "Username and password are required.";
    exit;
}

// Check student credentials
$stmt = $conn->prepare("SELECT id, password FROM students WHERE username = ? LIMIT 1");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "Invalid username or password.";
    exit;
}

$row = $result->fetch_assoc();

// If password is stored as plaintext (not recommended)
if ($password === $row['password']) {
    $_SESSION['student_id'] = $row['id'];
    $_SESSION['username'] = $username;
    header("Location: payment.php");
    exit;
}

// If password is hashed in database (recommended)
// if (password_verify($password, $row['password'])) {
//     $_SESSION['student_id'] = $row['id'];
//     $_SESSION['username'] = $username;
//     header("Location: payment.php");
//     exit;
// }

else {
    echo "Invalid username or password.";
    exit;
}
