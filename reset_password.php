<?php
include "db.php";

$email = $_POST['email'];
$new_password = $_POST['password'];

$conn->query("UPDATE users SET password='$new_password' WHERE email='$email'");

echo "Password Updated!";
?>