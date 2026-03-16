<?php

$conn = new mysqli("localhost","root","","billsystem");

$code=$_GET['code'];

$res=$conn->query("SELECT product_name,price FROM products WHERE product_code='$code'");

$row=$res->fetch_assoc();

echo json_encode($row);

?>
