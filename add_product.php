<?php
$conn = mysqli_connect("localhost", "root", "", "shop");

$name = $_POST['product_name'];
$price = $_POST['price'];

$sql = "INSERT INTO products(name, price) VALUES('$name', '$price')";
mysqli_query($conn, $sql);

echo "Product added successfully!";
?>
