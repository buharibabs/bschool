<?php
// config.php
$host = "sql209.infinityfree.com";  // Change to your actual DB hostname
$user = "if0_40627885";           // Your InfinityFree database username
$pass = "d3T1i2tk5F1hO";        // Your database password
$dbname = "if0_40627885_school_portal";   // Your database name

$conn = mysqli_connect($host, $user, $pass, $dbname);

if(!$conn){
    die("Database connection failed: " . mysqli_connect_error());
}
session_start();
?>
