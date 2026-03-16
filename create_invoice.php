<?php

include "db.php";

$customer_name = $_POST['customer_name'];
$mobile = $_POST['mobile'];
$total = $_POST['total'];

$current_month = date('m');
$current_year = date('Y');


// Get customer monthly purchase
$query = mysqli_query($conn,"
SELECT SUM(grand_total) as monthly_total 
FROM invoices
WHERE mobile='$mobile'
AND MONTH(date)='$current_month'
AND YEAR(date)='$current_year'
");

$row = mysqli_fetch_assoc($query);

$monthly_total = $row['monthly_total'] ?? 0;


// Check discount eligibility
$discount = 0;

if(($monthly_total + $total) >= 10000){

$discount = ($total * 10) / 100;

}

$grand_total = $total - $discount;


// Save invoice
mysqli_query($conn,"
INSERT INTO invoices(customer_name,mobile,total,discount,grand_total,date)
VALUES('$customer_name','$mobile','$total','$discount','$grand_total',NOW())
");

echo "Invoice Created Successfully";

?>