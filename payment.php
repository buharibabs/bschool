<?php
// payment.php
require 'config.php';


if (!isset($_SESSION['student_id'])) {
    header("Location: plogin.html");
    exit;
}

$student_id = intval($_SESSION['student_id']);

// Fetch student data
$stmt = $conn->prepare("SELECT fullname, payment_status, amount_to_pay FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "Student not found.";
    exit;
}

$student = $res->fetch_assoc();

$fullname = htmlspecialchars($student['fullname']);
$status = $student['payment_status'];
$amount = intval($student['amount_to_pay']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment Status</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #bdbebeff;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      background: #ffffff;
      width: 90%;
      max-width: 450px;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0px 5px 20px rgba(0,0,0,0.1);
      text-align: center;
      animation: fadeIn 0.8s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
h2 {
  color: black;
  font-weight: 600;
  text-transform: uppercase;
}

    .info-box {
      background: #f8f9fc;
      padding: 14px;
      border-radius: 10px;
      margin: 15px 0;
      border-left: 4px solid #0c69ccff;
      text-align: left;
    }

    .status-paid {
      color: #0ead69;
      font-weight: 600;
    }

    .status-unpaid {
      color: #d90429;
      font-weight: 600;
    }

    button {
      width: 100%;
      padding: 14px;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-top: 12px;
      transition: 0.3s;
    }

    .btn-pay {
      background: #007bff;
      color: white;
    }

    .btn-pay:hover {
      background: #07284dff;
    }

    .btn-whatsapp {
      background: #25D366;
      color: white;
    }

    .btn-whatsapp:hover {
      background: #1fa84fff;
    }

    .thank-you {
      background: #e8fff0;
      padding: 15px;
      border-radius: 10px;
      border-left: 4px solid #0ead69;
      font-weight: 500;
      color: #0ead69;
    }
    .review-card {
  position: fixed;
  bottom: 20px;
  left: 20px;
  max-width: 260px;
  background: #f4f8fcff;
  padding: 15px;
  border-left: 4px solid #024185ff;
  border-radius: 10px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.15);
  font-size: 14px;
  color: #1a1919ff;
  animation: slideUp 0.6s ease;
}

/* Mobile responsiveness */
@media (max-width: 600px) {
  .review-card {
    max-width: 90%;
    left: 5%;
    bottom: 15px;
  }
}

@keyframes slideUp {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}


  </style>
</head>
<body>

<div class="container">

  <h2>Welcome, <?php echo $fullname; ?></h2>

  <div class="info-box">
    <p><strong>Amount to Pay:</strong> ₦<?php echo number_format($amount); ?></p>
    <p><strong>Payment Status:</strong>
      <?php if (strtolower(trim($status)) === 'paid')
: ?>
        <span class="status-paid">PAID</span>
      <?php else: ?>
        <span class="status-unpaid">NOT PAID</span>
      <?php endif; ?>
    </p>
  </div>

  <?php if ($status !== 'paid'): ?>

    <form action="pay.php" method="POST">
      <input type="hidden" name="student_id" value="<?php echo $student_id; ?>">
      <input type="hidden" name="amount" value="<?php echo $amount; ?>">
      <button type="submit" class="btn-pay">Pay Now</button>
    </form>

    <?php
      $accountant_number = "2348064653996";
      $default_message = urlencode("Hello, I need help with my school fees payment.");
      $whatsapp_link = "https://wa.me/$accountant_number?text=$default_message";
    ?>

    <a href="<?php echo $whatsapp_link; ?>" target="_blank" style="text-decoration:none;">
      <button class="btn-whatsapp">Contact Accountant</button>
    </a>
<div class="review-card">
  <p>
    After completing your payment, our accounting department will review and verify your transaction within <strong>72 working hours</strong>. Once confirmed, your payment status will automatically update on your portal.
  </p>
</div>

  <?php else: ?>

    <p class="thank-you">Thank you — your payment is complete.</p>

  <?php endif; ?>

</div>

</body>
</html>
