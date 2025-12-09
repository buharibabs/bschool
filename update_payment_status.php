<?php
require 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.html');
    exit;
}

$student_id = intval($_POST['student_id'] ?? 0);
$status = $_POST['payment_status'] ?? '';

if (!$student_id) {
    echo "No student selected!";
    exit;
}

$stmt = $conn->prepare("UPDATE students SET payment_status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $student_id);

if ($stmt->execute()) {
    echo "Payment status updated successfully!";
} else {
    echo "Error updating status.";
}
?>
