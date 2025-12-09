<?php
// admin_edit_student.php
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

// Fetch student info
$stmt = $conn->prepare("SELECT id, fullname, username, password FROM students WHERE id = ?");
$stmt->bind_param("i", $sid);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    echo "Student not found";
    exit;
}
$student = $res->fetch_assoc();

// Fetch all existing result images
$stmt = $conn->prepare("SELECT id, result_img FROM student_results WHERE student_id = ?");
$stmt->bind_param("i", $sid);
$stmt->execute();
$result_res = $stmt->get_result();

$results = [];
while ($row = $result_res->fetch_assoc()) {
    $results[] = $row;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!$fullname || !$username || !$password) {
        echo "Fullname, username, and password are required.";
        exit;
    }

    // Update student info
    $stmt = $conn->prepare("UPDATE students SET fullname = ?, username = ?, password = ? WHERE id = ?");
    $stmt->bind_param("sssi", $fullname, $username, $password, $sid);
    $stmt->execute();

    // Handle new result images
    if (!empty($_POST['new_result_imgs'])) {
        $new_imgs = $_POST['new_result_imgs']; // array of URLs
        foreach ($new_imgs as $img) {
            $img = trim($img);
            if ($img) {
                $stmt2 = $conn->prepare("INSERT INTO student_results (student_id, result_img) VALUES (?, ?)");
                $stmt2->bind_param("is", $sid, $img);
                $stmt2->execute();
            }
        }
    }

    // Handle deletion of existing result images
    if (!empty($_POST['delete_result_ids'])) {
        $delete_ids = $_POST['delete_result_ids']; // array of result IDs
        foreach ($delete_ids as $rid) {
            $rid = intval($rid);
            $stmt2 = $conn->prepare("DELETE FROM student_results WHERE id = ?");
            $stmt2->bind_param("i", $rid);
            $stmt2->execute();
        }
    }

    header('Location: admin_panel.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Student - <?php echo htmlspecialchars($student['fullname']); ?></title>
</head>
<body>
    <h1>Edit Student</h1>
    <form action="" method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($student['fullname']); ?>" required><br><br>

        <label>Username:</label><br>
        <input type="text" name="username" value="<?php echo htmlspecialchars($student['username']); ?>" required><br><br>

        <label>Password:</label><br>
        <input type="text" name="password" value="<?php echo htmlspecialchars($student['password']); ?>" required><br><br>

        <h3>Existing Results</h3>
        <?php if (!empty($results)): ?>
            <?php foreach ($results as $r): ?>
                <div style="margin-bottom:8px;">
                    <img src="<?php echo htmlspecialchars($r['result_img']); ?>" 
                         style="width:200px; border:1px solid #ccc; padding:5px;">
                    <label>
                        <input type="checkbox" name="delete_result_ids[]" value="<?php echo $r['id']; ?>">
                        Delete
                    </label>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No results yet.</p>
        <?php endif; ?>

        <h3>Add New Result Images</h3>
        <p>You can add multiple result images by adding multiple fields.</p>
        <div id="new-results-container">
            <input type="text" name="new_result_imgs[]" placeholder="Result image URL"><br>
        </div>
        <button type="button" onclick="addResultField()">Add Another Image</button><br><br>

        <button type="submit">Update Student</button>
    </form>

    <p><a href="admin_panel.php">Back to Admin Panel</a></p>

    <script>
        function addResultField() {
            const container = document.getElementById('new-results-container');
            const input = document.createElement('input');
            input.type = 'text';
            input.name = 'new_result_imgs[]';
            input.placeholder = 'Result image URL';
            container.appendChild(input);
            container.appendChild(document.createElement('br'));
        }
    </script>
</body>
</html>
