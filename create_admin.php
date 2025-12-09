<?php
// run once to create admin (save as create_admin.php and run at browser or CLI)
require 'config.php';
$username = 'admin';
$password = password_hash('adminpassword', PASSWORD_DEFAULT);
$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
echo "Admin created.";
?>
