<?php
require 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.html");
    exit;
}

$student_id = intval($_POST['student_id'] ?? 0);
$new_amount = intval($_POST['new_amount'] ?? 0);

// Validate inputs
if ($student_id <= 0 || $new_amount <= 0) {
    echo "Invalid student ID or amount!";
    exit;
}

// Use prepared statement (safe)
$stmt = $conn->prepare("UPDATE students SET amount_to_pay = ? WHERE id = ?");
$stmt->bind_param("ii", $new_amount, $student_id);

if ($stmt->execute()) {
    header("Location: admin_panel.php?msg=updated");
    exit;
} else {
    echo "Error updating amount!";
}

$stmt->close();
$conn->close();
?>
