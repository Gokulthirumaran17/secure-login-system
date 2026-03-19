<?php
session_start();
include "db.php";

$entered_otp = $_POST['otp'];
$email = $_SESSION['email'];

$result = $conn->query("SELECT otp FROM users WHERE email='$email'");
$row = $result->fetch_assoc();

if ($row['otp'] == $entered_otp) {
    header("Location: ../dashboard.html");
} else {
    echo "Wrong OTP!";
}
?>