<?php
$conn = new mysqli("localhost","root","","billsystem");

if($conn->connect_error){
die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Invoice History</title>

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
}

/* Background */

body{
min-height:100vh;
background:linear-gradient(-45deg,#667eea,#764ba2,#6dd5ed,#2193b0);
background-size:400% 400%;
animation:bgMove 10s ease infinite;
padding:40px;
}

@keyframes bgMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* Container */

.container{
max-width:1000px;
margin:auto;
padding:35px;
border-radius:18px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(15px);
box-shadow:0 15px 40px rgba(0,0,0,0.3);
color:white;
}

/* Title */

h2{
text-align:center;
margin-bottom:25px;
font-weight:600;
}

/* Form */

form{
display:flex;
justify-content:center;
gap:10px;
flex-wrap:wrap;
margin-bottom:20px;
}

input{
padding:12px;
width:260px;
border:none;
border-radius:8px;
font-size:15px;
}

input:focus{
outline:none;
box-shadow:0 0 6px rgba(255,255,255,0.6);
}

/* Buttons */

button{
padding:12px 20px;
border:none;
border-radius:8px;
cursor:pointer;
background:#2ecc71;
color:white;
font-weight:500;
transition:0.3s;
}

button:hover{
background:#27ae60;
transform:scale(1.05);
}

/* Table */

table{
width:100%;
border-collapse:collapse;
margin-top:25px;
background:rgba(255,255,255,0.1);
border-radius:10px;
overflow:hidden;
}

th{
background:rgba(255,255,255,0.25);
padding:14px;
font-weight:600;
}

td{
padding:12px;
text-align:center;
border-top:1px solid rgba(255,255,255,0.2);
}

tr:hover{
background:rgba(255,255,255,0.15);
}

/* Message */

.message{
text-align:center;
margin-top:20px;
font-weight:500;
}

/* Back Button */

.back-btn{
margin-top:25px;
display:block;
text-align:center;
}

.back-btn button{
background:#3498db;
}

.back-btn button:hover{
background:#217dbb;
}

/* Responsive */

@media(max-width:768px){

body{
padding:20px;
}

.container{
padding:25px;
}

input{
width:100%;
}

table{
font-size:13px;
}

}

</style>

</head>

<body>

<div class="container">

<h2>Search Invoice by Mobile Number</h2>

<form method="GET">

<input type="text" name="mobile" placeholder="Enter Mobile Number" required>

<button type="submit">Search</button>

</form>

<?php

if(isset($_GET['mobile']) && $_GET['mobile'] != ""){

$mobile = $conn->real_escape_string($_GET['mobile']);

$sql = "SELECT * FROM invoices WHERE mobile='$mobile' ORDER BY date DESC";

$result = $conn->query($sql);

if($result->num_rows > 0){

echo "<table>";

echo "<tr>
<th>Customer Name</th>
<th>Mobile</th>
<th>Product</th>
<th>Price</th>
<th>Qty</th>
<th>Total</th>
<th>Date</th>
</tr>";

while($row = $result->fetch_assoc()){

echo "<tr>
<td>".$row['customer_name']."</td>
<td>".$row['mobile']."</td>
<td>".$row['product_name']."</td>
<td>₹".$row['price']."</td>
<td>".$row['qty']."</td>
<td>₹".$row['total']."</td>
<td>".$row['date']."</td>
</tr>";

}

echo "</table>";

}
else{

echo "<p class='message'>No invoices found for this number.</p>";

}

}

?>

<div class="back-btn">

<a href="index.php">
<button>Back to Billing</button>
</a>

</div>

</div>

</body>
</html>