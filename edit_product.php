<?php
include "db.php";

$id = intval($_GET['id']);

if(isset($_POST['update']))
{
$name  = $_POST['product_name'];
$price = $_POST['price'];
$stock = $_POST['stock'];

mysqli_query($conn,"UPDATE products 
SET product_name='$name', price='$price', stock='$stock' 
WHERE id='$id'");

header("Location: product_management.php");
exit;
}

$result = mysqli_query($conn,"SELECT * FROM products WHERE id='$id'");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>

<style>

*{
box-sizing:border-box;
font-family:Segoe UI;
}

body{
margin:0;
height:100vh;
display:flex;
align-items:center;
justify-content:center;
background:linear-gradient(135deg,#667eea,#764ba2,#6dd5ed);
background-size:300% 300%;
animation:gradientMove 10s ease infinite;
}

@keyframes gradientMove{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

.box{
width:400px;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 15px 35px rgba(0,0,0,0.25);
}

h2{
text-align:center;
margin-bottom:20px;
}

label{
font-weight:500;
}

input{
width:100%;
padding:10px;
margin:8px 0 15px 0;
border:1px solid #ccc;
border-radius:6px;
transition:0.3s;
}

input:focus{
border-color:#667eea;
outline:none;
box-shadow:0 0 5px rgba(102,126,234,0.5);
}

button{
width:100%;
padding:12px;
border:none;
background:#27ae60;
color:white;
font-size:16px;
border-radius:6px;
cursor:pointer;
transition:0.3s;
}

button:hover{
background:#1e874b;
}

.back{
text-align:center;
margin-top:15px;
}

.back a{
text-decoration:none;
color:#667eea;
font-weight:500;
}

</style>

</head>

<body>

<div class="box">

<h2>✏ Edit Product</h2>

<form method="POST">

<label>Product Name</label>
<input type="text" name="product_name" value="<?php echo $row['product_name']; ?>" required>

<label>Price</label>
<input type="number" name="price" value="<?php echo $row['price']; ?>" required>

<label>Stock</label>
<input type="number" name="stock" value="<?php echo $row['stock']; ?>" required>

<button name="update">Update Product</button>

</form>

<div class="back">
<a href="product_management.php">⬅ Back to Products</a>
</div>

</div>

</body>
</html>