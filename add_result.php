<?php
// add_result.php
require 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) { 
    header('Location: admin_login.html'); 
    exit; 
}

// Retrieve inputs
$student_id = intval($_POST['student_id'] ?? 0);
$result_img = trim($_POST['result_img'] ?? "");

// VALIDATION
if (!$student_id) {
    echo "Error: Student ID is missing.";
    exit;
}

if ($result_img === "") {
    echo "Error: Result image link is missing.";
    exit;
}

// INSERT INTO DATABASE
$stmt = $conn->prepare("INSERT INTO student_results (student_id, result_img) VALUES (?, ?)");
$stmt->bind_param("is", $student_id, $result_img);
$stmt->execute();

// Redirect after success
header("Location: admin_panel.php");
exit;
