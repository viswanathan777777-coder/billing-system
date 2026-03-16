<?php
header('Content-Type: application/json');

include "db.php";   // your connection file

$name = trim($_GET['name'] ?? '');

if ($name === '') {
    echo json_encode(['error' => 'No name provided']);
    exit;
}

$stmt = $conn->prepare("SELECT price FROM products WHERE product_name = ? LIMIT 1");
$stmt->bind_param("s", $name);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode([
        'price' => $row['price']
    ]);
} else {
    echo json_encode(null);
}

$stmt->close();
$conn->close();
?>