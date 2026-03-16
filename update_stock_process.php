<?php

include "db.php";

$id = $_POST['id'];
$stock = $_POST['stock'];

mysqli_query($conn,"UPDATE products SET stock='$stock' WHERE id='$id'");

header("Location: product_management.php");

?>