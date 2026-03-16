<?php
require 'config.php';
$msg = "";

// Handle Product Addition
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO products (product_name, price, quantity) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['product_name'], $_POST['price'], $_POST['quantity']]);
    $msg = "Product Added Successfully!";
}

// Handle Search
$search_result = null;
if (isset($_POST['search'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE product_name = ?");
    $stmt->execute([$_POST['product_name']]);
    $search_result = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Inventory</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 30px; background: #f4f7f6; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        input { display: block; width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #667eea; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Add Product</h2>
        <form method="POST">
            <input type="text" name="product_name" placeholder="Product Name" required>
            <input type="number" step="0.01" name="price" placeholder="Price" required>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <button type="submit" name="add">Save Product</button>
        </form>
        <p style="color: green;"><?= $msg ?></p>
    </div>

    <div class="card">
        <h2>Search Inventory</h2>
        <form method="POST">
            <input type="text" name="product_name" placeholder="Search by name...">
            <button type="submit" name="search">Search</button>
        </form>
        <?php if ($search_result): ?>
            <div style="margin-top: 15px;">
                <strong>Price:</strong> ₹<?= number_format($search_result['price'], 2) ?><br>
                <strong>Stock:</strong> <?= $search_result['quantity'] ?> units
            </div>
        <?php elseif (isset($_POST['search'])): ?>
            <p>No product found.</p>
        <?php endif; ?>
    </div>
</body>
</html>