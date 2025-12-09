<?php
// pay.php
require 'config.php';


if (!isset($_SESSION['student_id'])) {
    header("Location: plogin.html");
    exit;
}

$student_id = intval($_POST['student_id'] ?? 0);
$amount   = intval($_POST['amount'] ?? 0);

if (!$student_id || !$amount) {
    echo "Invalid request.";
    exit;
}

// Convert to kobo (Paystack expects smallest currency unit: amount * 100)
$paystack_amount = $amount * 100;

$email = "student{$student_id}@yourschool.com";  // change to actual student email if you have
$callback_url = "https://yourdomain.com/payment_callback.php";

$fields = [
    'email'       => $email,
    'amount'      => $paystack_amount,
    'callback_url'=> $callback_url,
    'metadata'    => json_encode([
        'student_id' => $student_id
    ])
];

$paystack_secret_key = "sk_live_500040264bdf4b992bac56c12d0f01e944a5567a"; // example secret key

$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL            => "https://api.paystack.co/transaction/initialize",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($fields),
    CURLOPT_HTTPHEADER     => [
        "Authorization: Bearer ".$paystack_secret_key,
        "Cache-Control: no-cache",
    ],
]);


$response = curl_exec($curl);
$res = json_decode($response, true);

if (!$res['status']) {
    echo "Payment initialization failed: " . htmlspecialchars($res['message']);
    exit;
}

// Redirect to Paystack checkout
header("Location: " . $res['data']['authorization_url']);
exit;
