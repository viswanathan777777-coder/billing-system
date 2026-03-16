<?php

$conn = new mysqli("localhost","root","","billsystem");

$key = $_GET['key'];

$sql = "SELECT product_name,price FROM products
WHERE product_name LIKE '%$key%' LIMIT 5";

$result = $conn->query($sql);

while($row=$result->fetch_assoc()){

echo "<div class='suggestion-item'
onclick=\"selectProduct(this,'".$row['product_name']."','".$row['price']."')\">

<span>".$row['product_name']."</span>
<span class='suggestion-price'>₹".$row['price']."</span>

</div>";

}

?>	