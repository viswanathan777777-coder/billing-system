<?php
include "db.php";

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM products WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html>
<head>

<title>Update Stock</title>

<style>

body{
font-family:Arial;
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.box{
background:white;
padding:40px;
border-radius:10px;
width:300px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

input{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:10px;
background:#27ae60;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

</style>

</head>

<body>

<div class="box">

<h3>Update Stock</h3>

<form action="update_stock_process.php" method="POST">

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<label>Product</label>
<input type="text" value="<?php echo $row['product_name']; ?>" disabled>

<label>Stock</label>
<input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>

<button type="submit">Update</button>

</form>

</div>

</body>
</html>