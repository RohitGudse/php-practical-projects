<?php
session_start();

$username = "admin";
$password = "12345";

if ($_POST['user'] == $username && $_POST['pass'] == $password) {
    $_SESSION['user'] = $username;
    echo "Login successful!";
} else {
    echo "Invalid login!";
}
?>
