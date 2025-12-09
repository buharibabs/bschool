<?php
// admin_panel.php
require 'config.php';
if (!isset($_SESSION['admin_id'])) { header('Location: admin_login.html'); exit; }

// fetch students for management
$students = $conn->query("SELECT id, fullname, username FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Panel</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: #d6d7daff;
    }

    header {
        background: #000000ff;
        color: white;
        padding: 20px;
        text-align: center;
        font-size: 26px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .container {
        width: 95%;
        max-width: 1200px;
        margin: auto;
        padding: 25px 0;
    }

    .logout {
        float: right;
        margin-top: -45px;
        margin-right: 20px;
    }

    .logout a {
        color: yellow;
        font-weight: 600;
        text-decoration: none;
        font-size: 16px;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 18px rgba(0,0,0,0.15);
        text-align: center;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .card:hover {
        transform: scale(1.03);
        background: #7d7f81ff;
    }

    .card h3 {
        margin: 0;
        font-weight: 600;
        
        color: #333;
    }

    /* FORM BOXES */
    .form-box {
        background: white;
        padding: 25px;
        margin-top: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        display: none;
        animation: fadeSlide 0.4s ease;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    form label {
        font-weight: 500;
        display: block;
        margin-top: 10px;
    }

    form input, form select {
        width: 100%;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-top: 5px;
        margin-bottom: 15px;
        font-size: 15px;
    }

    button {
        padding: 12px 18px;
        background: #0056b3;
        color: white;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s ease;
        font-size: 15px;
        font-weight: 600;
    }

    button:hover {
        background: #003d7a;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    th, td {
        border-bottom: 1px solid #ddd;
        padding: 10px;
        font-size: 14px;
    }

    th {
        background: #151516ff;
        color: white;
    }

</style>

</head>
<body>

<header>Admin Control Panel</header>
<p class="logout"><a href="logout.php">Logout</a></p>

<div class="container">

    <!-- FEATURE BUTTON CARDS -->
    <div class="cards">
        <div class="card" onclick="showBox('createStudent')"><h3>Create Student</h3></div>
        <div class="card" onclick="showBox('existingStudents')"><h3>View Students</h3></div>
        <div class="card" onclick="showBox('addResult')"><h3>Add Result</h3></div>
        <div class="card" onclick="showBox('setFees')"><h3>Set School Fees</h3></div>
        <div class="card" onclick="showBox('updatePayment')"><h3>Update Payment</h3></div>
    </div>

    <!-- CREATE STUDENT -->
    <div id="createStudent" class="form-box">
        <h2>Create Student</h2>
        <form action="create_student.php" method="POST">
            <label>Full name:</label>
            <input name="fullname" required>

            <label>Username:</label>
            <input name="username" required>

            <label>Password:</label>
            <input name="password" required>

            <button type="submit">Create Student</button>
        </form>
    </div>

    <!-- EXISTING STUDENTS -->
    <div id="existingStudents" class="form-box">
        <h2>Existing Students</h2>

        <table>
            <tr><th>ID</th><th>Fullname</th><th>Actions</th></tr>

            <?php while($s = $students->fetch_assoc()): ?>
            <tr>
                <td><?php echo $s['id']; ?></td>
                <td><?php echo htmlspecialchars($s['fullname']); ?></td>
                
                <td>
                    <a href="admin_edit_student.php?sid=<?php echo $s['id']; ?>">Edit</a> |
                    <a href="student_portal.php?sid=<?php echo $s['id']; ?>" target="_blank">View</a> |
                    <a href="delete_student.php?sid=<?php echo $s['id']; ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

    <!-- ADD RESULT -->
    <div id="addResult" class="form-box">
        <h2>Add Result</h2>
        <form action="add_result.php" method="POST">
            <label>Student ID:</label>
            <input type="number" name="student_id" required>

            <label>Result Image Link:</label>
            <input type="text" name="result_img" required>

            <button type="submit">Add Result</button>
        </form>
    </div>

    <!-- SET FEES -->
    <div id="setFees" class="form-box">
        <h2>Set School Fees</h2>
        <form action="admin_update_fees.php" method="POST">
            <label>Student ID:</label>
            <input type="number" name="student_id" required>

            <label>New Amount:</label>
            <input type="number" name="new_amount" required>

            <button type="submit">Update Amount</button>
        </form>
    </div>

    <!-- UPDATE PAYMENT -->
    <div id="updatePayment" class="form-box">
        <h2>Update Student Payment Status</h2>

        <input type="text" id="search" placeholder="Search student..." onkeyup="searchStudent()">
        <div id="resultBox" style="border:1px solid #ccc; padding:10px; margin-top:10px; display:none;"></div>

        <form action="update_payment_status.php" method="POST">
            <label>Selected Student:</label>
            <input type="text" id="student_name" disabled>
            <input type="hidden" name="student_id" id="student_id">

            <label>Payment Status:</label>
            <select name="payment_status" required>
                <option value="Paid">Paid</option>
                
                <option value="Not Paid">Not Paid</option>
            </select>

            <button type="submit">Update Status</button>
        </form>
    </div>

</div>

<!-- JS TO SHOW ONLY ONE FORM -->
<script>
function showBox(id) {
    document.querySelectorAll('.form-box').forEach(box => box.style.display = 'none');
    document.getElementById(id).style.display = 'block';
}

/* Search Student Logic */
function searchStudent() {
    let query = document.getElementById("search").value;

    if (query.length < 2) {
        document.getElementById("resultBox").style.display = "none";
        return;
    }

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "search_student.php", true);
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.onload = function() {
        document.getElementById("resultBox").style.display = "block";
        document.getElementById("resultBox").innerHTML = this.responseText;
    };
    xhr.send("query=" + query);
}

function selectStudent(id, name) {
    document.getElementById("student_id").value = id;
    document.getElementById("student_name").value = name;
    document.getElementById("resultBox").style.display = "none";
}
</script>

</body>
</html>
