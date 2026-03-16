<?php

include "db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

$customer_name=$_POST['customer_name'];
$mobile=$_POST['mobile'];

/* ========================= */
/* ADD NEW CUSTOMER IF NOT EXIST */
/* ========================= */

$customer_name=mysqli_real_escape_string($conn,$customer_name);
$mobile=mysqli_real_escape_string($conn,$mobile);

$check=mysqli_query($conn,"
SELECT id FROM customers
WHERE mobile='$mobile'
");

if(mysqli_num_rows($check)==0){

mysqli_query($conn,"
INSERT INTO customers(name,mobile)
VALUES('$customer_name','$mobile')
");

}

/* ========================= */
/* PRODUCTS DATA */
/* ========================= */

$product_names=$_POST['product_name'];
$prices=$_POST['price'];
$qtys=$_POST['qty'];

$date=date("Y-m-d H:i:s");

$invoice_no="INV".time();

$grand_total=0;
$items=[];

/* Save invoice items */

for($i=0;$i<count($product_names);$i++){

$product=$product_names[$i];
$price=$prices[$i];
$qty=$qtys[$i];

if($product!="" && $qty>0){

$total=$price*$qty;

$grand_total+=$total;

$items[]=[
"name"=>$product,
"price"=>$price,
"qty"=>$qty,
"total"=>$total
];

/* Save item */

mysqli_query($conn,"INSERT INTO invoices
(invoice_no,customer_name,mobile,product_name,price,qty,total,date)
VALUES
('$invoice_no','$customer_name','$mobile','$product','$price','$qty','$total','$date')");

/* Update stock */

mysqli_query($conn,"UPDATE products
SET stock=stock-$qty
WHERE product_name='$product'");

}

}

/* ========================== */
/* Monthly purchase checking */
/* ========================== */

$month=date("m");
$year=date("Y");

$query="
SELECT SUM(total) as monthly_total
FROM invoices
WHERE mobile='$mobile'
AND MONTH(date)='$month'
AND YEAR(date)='$year'
";

$result=mysqli_query($conn,$query);
$row=mysqli_fetch_assoc($result);

$monthly_total=$row['monthly_total'] ?? 0;

/* ========================== */
/* Discount System */
/* ========================== */

$discount_percent=0;

if($monthly_total>=50000){
$discount_percent=20;
}
elseif($monthly_total>=30000){
$discount_percent=15;
}
elseif($monthly_total>=20000){
$discount_percent=10;
}

$discount_amount=($grand_total*$discount_percent)/100;

$final_total=$grand_total-$discount_amount;

/* ========================== */
/* Loyalty Level */
/* ========================== */

$level="Normal";

if($monthly_total>=50000){
$level="Platinum";
}
elseif($monthly_total>=30000){
$level="Gold";
}
elseif($monthly_total>=20000){
$level="Silver";
}

?>

<!DOCTYPE html>

<html>
<head>

<title>Print Bill</title>

<style>

body{
font-family:monospace;
width:320px;
margin:auto;
}

h2{
text-align:center;
margin-bottom:5px;
}

.shop{
text-align:center;
font-size:13px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
}

td,th{
padding:5px;
font-size:14px;
}

th{
border-bottom:1px dashed black;
}

.line{
border-top:1px dashed black;
}

.center{
text-align:center;
}

</style>

</head>

<body onload="window.print();setTimeout(()=>{window.location='index.php'},2000);">

<h2>VISWA SUPER MARKET</h2>

<div class="shop">

No.21 Main Road<br>
Tamil Nadu, India<br>
Phone : 9876543210<br>
GSTIN : 33ABCDE1234F1Z5

</div>

<hr>

<div class="center">

Invoice : <?php echo $invoice_no ?><br>
Date : <?php echo $date ?><br>
Customer : <?php echo $customer_name ?><br>
Mobile : <?php echo $mobile ?>

</div>

<table>

<tr>
<th>Item</th>
<th>Qty</th>
<th>Total</th>
</tr>

<?php

foreach($items as $item){

echo "<tr>
<td>".$item['name']."</td>
<td>".$item['qty']."</td>
<td>".$item['total']."</td>
</tr>";

}

?>

<tr class="line">
<td colspan="2">Subtotal</td>
<td>₹ <?php echo number_format($grand_total,2) ?></td>
</tr>

<tr>
<td colspan="2">Discount (<?php echo $discount_percent ?>%)</td>
<td>- ₹ <?php echo number_format($discount_amount,2) ?></td>
</tr>

<tr class="line">
<td colspan="2"><b>Final Total</b></td>
<td><b>₹ <?php echo number_format($final_total,2) ?></b></td>
</tr>

</table>

<br>

<div class="center">

Monthly Purchase : ₹ <?php echo number_format($monthly_total,2) ?><br>

Customer Level : <?php echo $level ?><br><br>

⭐ Thank You! Visit Again ⭐

<center>(★‿★)</center>

</div>

</body>
</html>

<?php
}
?>
