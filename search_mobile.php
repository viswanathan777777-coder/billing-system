<?php
include "db.php";

/* Check if mobile is sent */
if(isset($_GET['mobile'])){

$mobile = $_GET['mobile'];

/* Secure input */
$mobile = mysqli_real_escape_string($conn,$mobile);

/* Search customer by mobile */
$query = "
SELECT name, mobile
FROM customers
WHERE mobile LIKE '$mobile%'
LIMIT 1
";

$result = mysqli_query($conn,$query);

/* If customer found */
if(mysqli_num_rows($result) > 0){

$row = mysqli_fetch_assoc($result);

echo json_encode([
"status" => "found",
"name"   => $row['name'],
"mobile" => $row['mobile']
]);

}else{

/* If customer not found */
echo json_encode([
"status" => "not_found"
]);

}

}
?>
