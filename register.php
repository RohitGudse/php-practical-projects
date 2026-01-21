<?php
$conn = mysqli_connect("localhost", "root", "", "testdb");

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = "INSERT INTO users(name,email,password) 
          VALUES('$name','$email','$password')";

mysqli_query($conn, $query);

echo "Registration successful!";
?>




