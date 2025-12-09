<?php
require 'config.php';

$query = $_POST['query'] ?? '';

$sql = "SELECT id, fullname, username FROM students 
        WHERE fullname LIKE ? OR username LIKE ? 
        LIMIT 10";

$stmt = $conn->prepare($sql);
$searchTerm = "%" . $query . "%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div style='padding:6px; cursor:pointer; border-bottom:1px solid #ddd;' 
              onclick=\"selectStudent('".$row['id']."', '".$row['fullname']."')\">";
        echo "<b>".$row['fullname']."</b> (".$row['username'].")";
        echo "</div>";
    }
} else {
    echo "No student found";
}

$stmt->close();
?>
