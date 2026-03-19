<?php
session_start();
include "db.php";

$email = $_SESSION['email'];

$otp = rand(100000, 999999);

// Save OTP in DB
$conn->query("UPDATE users SET otp='$otp' WHERE email='$email'");
?>

<h3>Your OTP is: <?php echo $otp; ?></h3>

<form action="verify_otp.php" method="POST">
    <input type="text" name="otp" placeholder="Enter OTP" required>
    <button type="submit">Verify OTP</button>
</form>