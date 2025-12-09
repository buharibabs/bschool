<?php
require 'config.php';

$sid = intval($_GET['sid'] ?? 0);
if (!$sid) {
    echo "Invalid student ID";
    exit;
}

// Fetch student info
$stmt = $conn->prepare("SELECT id, fullname, username FROM students WHERE id = ?");
$stmt->bind_param("i", $sid);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows !== 1) {
    echo "Student not found";
    exit;
}
$student = $res->fetch_assoc();

// Fetch ALL results for this student
$stmt = $conn->prepare("SELECT result_img FROM student_results WHERE student_id = ?");
$stmt->bind_param("i", $sid);
$stmt->execute();
$result_res = $stmt->get_result();

$results = [];
while ($row = $result_res->fetch_assoc()) {
    $results[] = $row['result_img'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($student['fullname']); ?> - Portal</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --bg: #bbbcbdff;
            --card: #fffdfdff;
            --muted: #00050eff;
            --accent: #0f4c81;
            --accent-2: #0fb6a8;
            --radius: 14px;
            --shadow-lg: 0 6px 20px rgba(15,20,30,0.10);
            --shadow-sm: 0 4px 14px rgba(0,0,0,0.06);
        }

        html,body{height:100%}
        body{
            margin:0;
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background:var(--bg);
            color:#1f2937;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
            line-height:1.45;
            padding:20px;
            
        }

        .container{
            max-width:980px;
            margin:18px auto;
            padding:18px;
        }

        /* Header */
        .header{
            text-align:center;
            padding:22px;
            background:var(--card);
            border-radius:16px;
            box-shadow:var(--shadow-sm);
            margin-bottom:20px;
        }
        .header h1{
            margin:0;
            font-size:26px;
            color:var(--accent);
            letter-spacing:0.2px;
        }
        .header p{
            margin:6px 0 0;
            font-size:14px;
            color:var(--muted);
        }

        /* Cards */
        .card{
            background:var(--card);
            padding:18px;
            border-radius:14px;
            box-shadow:var(--shadow-sm);
            margin-bottom:18px;
        }
        .card h2{
            margin:0 0 8px 0;
            color:var(--accent);
            font-size:20px;
             text-align:center;
        }
        .info p{margin:6px 0;color:var(--muted)}

        /* Results gallery */
        .result-title{
            font-size:18px;
            margin-bottom:12px;
            font-weight:600;
            color:var(--accent);
        }
        .result-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(160px, 1fr));
            gap:14px;
        }
        .result-img{
            width:100%;
            border-radius:12px;
            border:1px solid #e6e9ee;
            box-shadow:0 8px 18px rgba(12,18,30,0.06);
            transition:transform .18s ease, box-shadow .18s ease;
            display:block;
        }
        .result-img:hover{
            transform:translateY(-6px) scale(1.02);
            box-shadow:var(--shadow-lg);
        }

        /* Download instruction box */
        .download-note{
            display:flex;
            gap:12px;
            align-items:flex-start;
            background: linear-gradient(180deg, rgba(15,76,129,0.03), rgba(11,182,168,0.01));
            border-radius:12px;
            padding:12px 14px;
            border: 1px solid rgba(15,76,129,0.06);
            color:var(--muted);
            font-size:14px;
            margin-top:14px;
        }
        .download-note .icon{
            min-width:44px;
            height:44px;
            border-radius:10px;
            background:linear-gradient(180deg,var(--accent),var(--accent-2));
            display:grid;
            place-items:center;
            color:white;
            font-weight:700;
            box-shadow:0 6px 18px rgba(15,76,129,0.12);
        }
        .download-note .text p{margin:0 0 6px 0}
        .download-note .text .muted{color:var(--muted); font-size:13px}

        /* Small helper style for emphasis */
        .kbd{
            display:inline-block;
            padding:4px 8px;
            border-radius:6px;
            background:rgba(0,0,0,0.05);
            font-weight:600;
            font-size:13px;
            color:#0f4c81;
        }

        /* Footer */
        footer{margin-top:18px;color:var(--muted);font-size:13px;text-align:center;padding-bottom:8px}

        /* Responsive tweaks */
        @media (max-width:640px){
            .header h1{font-size:22px}
            .card h2{font-size:18px}
            .download-note{font-size:13px}
        }
    </style>
</head>

<body>
<div class="container">

    <!-- SCHOOL HEADER SECTION -->
    <div class="header">
        <h1>BABS SCHOOL PORTAL</h1>
        <p>Kano, Nigeria</p>
    </div>

    <!-- STUDENT INFO CARD -->
    <div class="card">
       <h2 style="text-transform: uppercase;">
    Welcome  <?php echo htmlspecialchars($student['fullname']); ?></h2>

        <div class="info">
            <p><strong>Student Name:</strong><i style="text-transform: uppercase;"> <?php echo htmlspecialchars($student['fullname']); ?></p>
            <p></p>
        </div>
    </div>

    <!-- RESULTS SECTION -->
    <div class="card">
        <div class="result-title">Here Are Your Results</div>

        <?php if (!empty($results)): ?>
            <div class="result-grid">
                <?php foreach ($results as $img): ?>
                    <img src="<?php echo htmlspecialchars($img); ?>"
                         alt="Student Result"
                         class="result-img">
                <?php endforeach; ?>
            </div>

            <!-- DOWNLOAD INSTRUCTION BOX -->
            <div class="download-note" role="note" aria-label="Download instructions">
                <div class="icon" aria-hidden="true">⇩</div>
                <div class="text">
                    <p style="margin-bottom:6px"><strong>Download Instructions</strong></p>
                    <p class="muted">
                        If you're using a <span class="kbd">phone</span>, long-press any result image and select <em>Download</em>.  
                        If you're on a <span class="kbd">computer</span>, right-click the image and choose <em>Save image as…</em>
                    </p>
                </div>
            </div>

        <?php else: ?>
            <p>No results uploaded yet.</p>
        <?php endif; ?>
    </div>

</div>

<footer>© <?php echo date('Y'); ?> BABS SCHOOL — All rights reserved</footer>
</body>
</html>
