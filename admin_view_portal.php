<?php
require 'config.php';
if (!isset($_SESSION['admin_id'])) { 
    header('Location: admin_login.html'); 
    exit; 
}

$sid = intval($_GET['sid'] ?? 0);
if (!$sid) { 
    echo "Invalid id"; 
    exit; 
}

// Just check if student exists — nothing else
$stmt = $conn->prepare("SELECT id FROM students WHERE id = ?");
$stmt->bind_param("i", $sid);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) { 
    echo "Not found"; 
    exit; 
}

// ALWAYS send to dynamic portal
header('Location: student_portal.php?sid=' . $sid);
exit;
