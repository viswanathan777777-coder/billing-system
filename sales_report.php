<?php
session_start();
include "db.php";

/* Security */
if(!isset($_SESSION['admin'])){
header("Location: admin_login.html");
exit();
}

$type = $_GET['type'] ?? 'all';

switch($type){

case "day":
$query = "
SELECT customer_name, mobile, SUM(total) as total_sales
FROM invoices
WHERE DATE(date)=CURDATE()
GROUP BY mobile
ORDER BY total_sales DESC
";
$title = "Today's Sales Report";
break;

case "week":
$query = "
SELECT customer_name, mobile, SUM(total) as total_sales
FROM invoices
WHERE YEARWEEK(date,1)=YEARWEEK(CURDATE(),1)
GROUP BY mobile
ORDER BY total_sales DESC
";
$title = " Weekly Sales Report";
break;

case "month":
$query = "
SELECT customer_name, mobile, SUM(total) as total_sales
FROM invoices
WHERE MONTH(date)=MONTH(CURDATE())
AND YEAR(date)=YEAR(CURDATE())
GROUP BY mobile
ORDER BY total_sales DESC
";
$title = " Monthly Sales Report";
break;

default:
$query = "
SELECT customer_name, mobile, SUM(total) as total_sales
FROM invoices
GROUP BY mobile
ORDER BY total_sales DESC
";
$title = " All Sales Report";
}

$result = mysqli_query($conn,$query);

$total_sales = 0;
$total_customers = 0;
?>

<!DOCTYPE html>
<html>

<head>

<title>Sales Report</title>

<style>

body{
font-family:Arial;
background:linear-gradient(135deg,#667eea,#764ba2);
padding:40px;
color:white;
}

.container{
max-width:950px;
margin:auto;
background:rgba(255,255,255,0.15);
padding:30px;
border-radius:15px;
backdrop-filter:blur(10px);
}

h2{
text-align:center;
margin-bottom:25px;
}

.buttons{
text-align:center;
margin-bottom:25px;
}

.buttons a{
text-decoration:none;
background:white;
color:#2c3e50;
padding:10px 15px;
margin:5px;
border-radius:6px;
}

.buttons a:hover{
background:#3498db;
color:white;
}

table{
width:100%;
border-collapse:collapse;
background:white;
color:black;
border-radius:10px;
overflow:hidden;
}

th{
background:#2c3e50;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

tr:nth-child(even){
background:#f5f7fa;
}

.total-box{
margin-top:20px;
padding:15px;
background:white;
color:black;
font-size:20px;
text-align:center;
border-radius:10px;
}

.actions{
text-align:center;
margin-top:25px;
}

button{
padding:10px 20px;
margin:5px;
border:none;
border-radius:6px;
cursor:pointer;
background:#27ae60;
color:white;
}

button:hover{
background:#1e874b;
}

</style>

</head>

<body>

<div class="container">

<h2><?php echo $title; ?></h2>

<div class="buttons">

<a href="sales_report.php?type=all">All Sales</a>
<a href="sales_report.php?type=day">Today</a>
<a href="sales_report.php?type=week">Weekly</a>
<a href="sales_report.php?type=month">Monthly</a>

</div>

<table>

<tr>
<th>Customer</th>
<th>Mobile</th>
<th>Total Purchase</th>
</tr>

<?php

if(mysqli_num_rows($result) > 0){

while($row = mysqli_fetch_assoc($result)){

$total_sales += $row['total_sales'];
$total_customers++;

?>

<tr>

<td><?php echo htmlspecialchars($row['customer_name']); ?></td>
<td><?php echo htmlspecialchars($row['mobile']); ?></td>
<td>₹ <?php echo number_format($row['total_sales'],2); ?></td>

</tr>

<?php
}

}else{
?>

<tr>
<td colspan="3">No Sales Data Found</td>
</tr>

<?php } ?>

</table>

<div class="total-box">

 Total Revenue: ₹ <?php echo number_format($total_sales,2); ?><br>
 Total Customers: <?php echo $total_customers; ?>

</div>

<div class="actions">

<button onclick="window.print()"> Print Report</button>

<a href="admin_dashboard.php">
<button><-- Back to Dashboard</button>
</a>

</div>

</div>

</body>
</html>