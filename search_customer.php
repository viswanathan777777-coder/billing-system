<?php
include "db.php";

/* INSERT NEW CUSTOMER IF SENT FROM FORM */
if(isset($_POST['customer_name']) && isset($_POST['mobile'])){

$customer_name = mysqli_real_escape_string($conn,$_POST['customer_name']);
$mobile = mysqli_real_escape_string($conn,$_POST['mobile']);

/* CHECK IF CUSTOMER EXISTS */
$check = mysqli_query($conn,
"SELECT id FROM customers WHERE mobile='$mobile'");

if(mysqli_num_rows($check) == 0){

mysqli_query($conn,
"INSERT INTO customers(name,mobile)
VALUES('$customer_name','$mobile')");

}

}

/* SEARCH CUSTOMER FOR AUTOCOMPLETE */
if(isset($_GET['key'])){

$key = mysqli_real_escape_string($conn,$_GET['key']);

$query = "
SELECT name,mobile
FROM customers
WHERE name LIKE '%$key%'
ORDER BY mobile ASC
LIMIT 5
";

$result = mysqli_query($conn,$query);

while($row = mysqli_fetch_assoc($result)){

$name = htmlspecialchars($row['name']);
$mobile = htmlspecialchars($row['mobile']);

echo "<div class='suggestion-item'
onclick=\"selectCustomer(this,'$name','$mobile')\">
$name - $mobile
</div>";

}

}
?>
