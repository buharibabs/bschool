<?php
// student_login.php
require 'config.php';
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(['success'=>false,'message'=>'Missing credentials']);
    exit;
}

$stmt = $conn->prepare("SELECT id, fullname, password, portal_filename FROM students WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    echo json_encode(['success'=>false,'message'=>'Invalid username or password']);
    exit;
}
$row = $res->fetch_assoc();

if ($password !== $row['password']) {
    echo json_encode(['success'=>false,'message'=>'Invalid password']);
    exit;
}


// success: set session
$_SESSION['student_id'] = $row['id'];
$_SESSION['student_name'] = $row['fullname'];

// Decide redirect: if portal_filename exists, redirect to that file (static), else dynamic portal

    $redirect = "student_portal.php?sid=" . $row['id'];


echo json_encode(['success'=>true, 'redirect'=>$redirect]);
