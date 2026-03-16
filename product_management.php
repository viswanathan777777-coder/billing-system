<?php
include "db.php";

$result = mysqli_query($conn,"SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
<title>Product Management</title>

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
background:rgba(255,255,255,0.15);
backdrop-filter:blur(12px);
padding:30px;
border-radius:15px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
color:white;
}

/* Title */

h2{
margin-bottom:20px;
text-align:center;
}

/* Add Button */

.add-btn{
background:#2ecc71;
padding:10px 20px;
border:none;
border-radius:8px;
color:white;
cursor:pointer;
font-size:14px;
transition:0.3s;
}

.add-btn:hover{
background:#27ae60;
}
.back-btn{
background:#3498db;
padding:10px 20px;
border:none;
border-radius:8px;
color:white;
cursor:pointer;
font-size:14px;
transition:0.3s;
margin-left:10px;
}

.back-btn:hover{
background:#2980b9;
}

/* Table */

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
background:white;
color:black;
border-radius:10px;
overflow:hidden;
}

th{
background:#34495e;
color:white;
padding:12px;
}

td{
padding:12px;
text-align:center;
border-bottom:1px solid #eee;
}

tr:hover{
background:#f2f6ff;
}

/* Buttons */

button{
padding:7px 14px;
border:none;
border-radius:6px;
cursor:pointer;
color:white;
font-size:13px;
transition:0.3s;
}

.update{
background:#27ae60;
}

.update:hover{
background:#219150;
}

.delete{
background:#e74c3c;
}

.delete:hover{
background:#c0392b;
}

/* Responsive */

@media(max-width:700px){

table{
font-size:12px;
}

}

</style>
</head>

<body>

<div class="container">

<h2>📦 Product Management</h2>

<a href="admin_dashboard.php">
<button class="back-btn">⬅ Back Dashboard</button>
</a>
<a href="add_product.html">
<button class="add-btn">➕ Add Product</button>
</a>

<table>

<tr>
<th>ID</th>
<th>Product</th>
<th>Price</th>
<th>Stock</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['product_name']; ?></td>
<td>₹ <?php echo $row['price']; ?></td>
<td><?php echo $row['stock']; ?></td>

<td>

<a href="edit_product.php?id=<?php echo $row['id']; ?>">
<button class="update">Update</button>
</a>

<a href="delete_product.php?id=<?php echo $row['id']; ?>">
<button class="delete">Delete</button>
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>