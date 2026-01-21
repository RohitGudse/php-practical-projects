<?php
$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$to = "admin@example.com";
$subject = "New Contact Message";
$headers = "From: $email";

mail($to, $subject, $message, $headers);

echo "Message sent successfully!";
?>
