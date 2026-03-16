<?php
include "db.php";

$name = $_POST['product_name'];
$price = $_POST['price'];
$stock = $_POST['stock'];

mysqli_query($conn,"INSERT INTO products(product_name,price,stock)
VALUES('$name','$price','$stock')");

header("Location: product_management.php");
?>