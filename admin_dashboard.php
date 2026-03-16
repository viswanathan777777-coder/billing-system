<?php
session_start();
include "db.php";

/* Security */
if(!isset($_SESSION['admin'])){
header("Location: admin_login.html");
exit();
}

/* Total Products */
$product_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM products");
$product_row = mysqli_fetch_assoc($product_query);
$total_products = $product_row['total'] ?? 0;

/* Total Sales */
$sales_query = mysqli_query($conn,"SELECT SUM(total) as sales FROM invoices");
$sales_row = mysqli_fetch_assoc($sales_query);
$total_sales = $sales_row['sales'] ?? 0;

/* Total Invoices */
$invoice_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM invoices");
$invoice_row = mysqli_fetch_assoc($invoice_query);
$total_invoices = $invoice_row['total'] ?? 0;

/* Monthly Sales */
$monthly_sales_query = mysqli_query($conn,"
SELECT SUM(total) as monthly_sales
FROM invoices
WHERE MONTH(date)=MONTH(CURRENT_DATE())
AND YEAR(date)=YEAR(CURRENT_DATE())
");

$monthly_row = mysqli_fetch_assoc($monthly_sales_query);
$monthly_sales = $monthly_row['monthly_sales'] ?? 0;

/* Low Stock */
$low_stock = mysqli_query($conn,"SELECT * FROM products WHERE stock < 5");

/* Recent Invoices */
$recent = mysqli_query($conn,"SELECT * FROM invoices ORDER BY id DESC");

/* Chart Data */
$chart_query = mysqli_query($conn,"
SELECT MONTH(date) as month, SUM(total) as total
FROM invoices
GROUP BY MONTH(date)
");

$months = [];
$sales = [];

while($data = mysqli_fetch_assoc($chart_query)){
$months[] = $data['month'];
$sales[] = $data['total'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

body{
min-height:100vh;
background:linear-gradient(-45deg,#667eea,#764ba2,#6dd5ed,#2193b0);
background-size:400% 400%;
animation:gradientMove 12s ease infinite;
padding:30px;
}

@keyframes gradientMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.container{
max-width:1200px;
margin:auto;
padding:35px;
border-radius:18px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(18px);
box-shadow:0 20px 50px rgba(0,0,0,0.25);
color:#fff;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.logout-btn{
background:#ff5252;
color:white;
border:none;
padding:10px 18px;
border-radius:8px;
cursor:pointer;
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:30px;
}

.card{
background:rgba(255,255,255,0.15);
padding:25px;
border-radius:12px;
text-align:center;
backdrop-filter:blur(10px);
}

.card h1{
margin-top:10px;
font-size:28px;
}

.modules{
margin-bottom:25px;
display:flex;
gap:15px;
flex-wrap:wrap;
}

.module-btn{
background:#00c853;
color:white;
border:none;
padding:12px 18px;
border-radius:8px;
cursor:pointer;
}

.section-title{
margin-top:30px;
margin-bottom:10px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:10px;
background:rgba(255,255,255,0.1);
}

th,td{
padding:12px;
border-top:1px solid rgba(255,255,255,0.2);
text-align:center;
}

th{
background:rgba(255,255,255,0.25);
}

.lowstock{
color:#ff5252;
font-weight:bold;
}

.chart-box{
background:rgba(255,255,255,0.1);
padding:20px;
border-radius:12px;
margin-top:15px;
}

</style>

</head>

<body>

<div class="container">

<div class="header">
<h2>Admin Dashboard</h2>

<div>
Welcome <?php echo $_SESSION['admin']; ?>

<a href="logout.php">
<button class="logout-btn">Logout</button>
</a>

</div>
</div>

<!-- DASHBOARD CARDS -->

<div class="cards">

<div class="card">
<h3>Total Products</h3>
<h1><?php echo $total_products; ?></h1>
</div>

<div class="card">
<h3>Total Sales</h3>
<h1>₹ <?php echo number_format($total_sales,2); ?></h1>
</div>

<div class="card">
<h3>Total Invoices</h3>
<h1><?php echo $total_invoices; ?></h1>
</div>

<div class="card">
<h3>Monthly Sales</h3>
<h1>₹ <?php echo number_format($monthly_sales,2); ?></h1>
</div>

</div>

<!-- MODULE BUTTONS -->

<div class="modules">

<a href="product_management.php">
<button class="module-btn">Product Management</button>
</a>

<a href="invoice_history.php">
<button class="module-btn">Invoice History</button>
</a>

<a href="sales_report.php">
<button class="module-btn">Sales Report</button>
</a>

</div>

<!-- LOW STOCK -->

<h2 class="section-title">⚠ Low Stock Alert</h2>

<table>
<tr>
<th>Product</th>
<th>Stock</th>
</tr>

<?php while($row = mysqli_fetch_assoc($low_stock)){ ?>

<tr>
<td><?php echo $row['product_name']; ?></td>
<td class="lowstock"><?php echo $row['stock']; ?></td>
</tr>

<?php } ?>

</table>

<!-- RECENT INVOICES -->

<h2 class="section-title">Recent Invoices</h2>

<table>

<tr>
<th>ID</th>
<th>Customer</th>
<th>Mobile</th>
<th>Total</th>
<th>Date</th>
</tr>

<?php while($row = mysqli_fetch_assoc($recent)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['customer_name']; ?></td>
<td><?php echo $row['mobile']; ?></td>
<td>₹ <?php echo number_format($row['total'],2); ?></td>
<td><?php echo $row['date']; ?></td>
</tr>

<?php } ?>

</table>



</div>

<script>

const ctx = document.getElementById('salesChart');

new Chart(ctx,{
type:'bar',
data:{
labels: <?php echo json_encode($months); ?>,
datasets:[{
label:'Sales',
data: <?php echo json_encode($sales); ?>,
backgroundColor:'#00c853'
}]
}
});

</script>

</body>
</html>