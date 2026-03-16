<?php
$conn = mysqli_connect("localhost","root","","billing_system");

if(!$conn){
die("Connection Failed");
}

if(isset($_POST['add'])){

$product_name = $_POST['product_name'];
$price = $_POST['price'];
$quantity = $_POST['quantity'];

$sql = "INSERT INTO products(product_name,price,quantity)
VALUES('$product_name','$price','$quantity')";

mysqli_query($conn,$sql);

echo "Product Added";
}

if(isset($_POST['search'])){

$product_name = $_POST['product_name'];

$sql = "SELECT * FROM products WHERE product_name='$product_name'";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);

echo "<h3>Product Details</h3>";
echo "Product Name: ".$row['product_name']."<br>";
echo "Price: ".$row['price']."<br>";
echo "Quantity: ".$row['quantity']."<br>";

}else{

echo "Product Not Found";

}
}
?>

<html>
<head>
<title>Billing System</title>
</head>

<body>

<h2>Add Product</h2>

<form method="post">

Product Name:<br>
<input type="text" name="product_name"><br><br>

Price:<br>
<input type="text" name="price"><br><br>

Quantity:<br>
<input type="text" name="quantity"><br><br>

<input type="submit" name="add" value="Add Product">

</form>

<hr>

<h2>Search Product</h2>

<form method="post">

Product Name:<br>
<input type="text" name="product_name"><br><br>

<input type="submit" name="search" value="Search">

</form>

</body>
</html>