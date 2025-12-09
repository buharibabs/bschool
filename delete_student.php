<?php
// delete_student.php
require 'config.php';

// Only admin can access
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.html');
    exit;
}

// Get student ID from GET
$sid = intval($_GET['sid'] ?? 0);
if (!$sid) {
    echo "Invalid student ID";
    exit;
}

// Optionally, delete student results first
$stmt = $conn->prepare("DELETE FROM student_results WHERE student_id = ?");
$stmt->bind_param("i", $sid);
$stmt->execute();

// Delete the student
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $sid);
if ($stmt->execute()) {
    header('Location: admin_panel.php');
    exit;
} else {
    echo "Error deleting student: " . $conn->error;
    exit;
}
