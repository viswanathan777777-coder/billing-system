<?php

$conn = new mysqli("localhost","root","","billsystem");

if($conn->connect_error){
die("Connection failed: " . $conn->connect_error);
}

$phone = $_POST['phone'];

$result = $conn->query("SELECT * FROM invoices WHERE phone='$phone' ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice History</title>

<style>

body{
font-family:Arial;
background:#eef2f7;
padding:20px;
}

.container{
max-width:900px;
margin:auto;
background:white;
padding:20px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
border:1px solid #ddd;
padding:10px;
text-align:center;
}

th{
background:#1976d2;
color:white;
}

</style>

</head>

<body>

<div class="container">

<h2>Invoice History</h2>

<table>

<tr>
<th>Invoice ID</th>
<th>Name</th>
<th>Phone</th>
<th>Total</th>
<th>View</th>
</tr>

<?php

if($result->num_rows > 0){

while($row = $result->fetch_assoc()){

echo "<tr>";

echo "<td>".$row['id']."</td>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['phone']."</td>";
echo "<td>₹ ".$row['total']."</td>";

echo "<td>
<a href='view_invoice.php?id=".$row['id']."'>View</a>
</td>";

echo "</tr>";

}

}else{

echo "<tr><td colspan='5'>No invoices found</td></tr>";

}

?>

</table>

<br><br>

<a href="index.html">Back to Billing</a>

</div>

</body>
</html>