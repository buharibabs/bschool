<?php
require 'config.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    header('Location: admin_login.html');
    exit;
}

$stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header('Location: admin_login.html');
    exit;
}

$row = $result->fetch_assoc();

// If password is plain text (NO hashing)
if ($password !== $row['password']) {
    header('Location: admin_login.html');
    exit;
}

// If you want hashed password instead, use:
// if (!password_verify($password, $row['password'])) ...

// SUCCESS
$_SESSION['admin_id'] = $row['id'];
header('Location: admin_panel.php');
exit;
?>
