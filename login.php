<?php
session_start();
include "db.php";

$email = $_POST['email'];
$password = $_POST['password'];

$result = $conn->query("SELECT * FROM users WHERE email='$email' AND password='$password'");

if ($result->num_rows > 0) {
    $_SESSION['email'] = $email;
    header("Location: send_otp.php");
} else {
    echo "Invalid Login!";
}
?>