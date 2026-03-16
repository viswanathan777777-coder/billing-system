<?php
header('Content-Type: application/json');

include "db.php";  // ← your mysqli or PDO connection

$name = trim($_GET['name'] ?? '');

if ($name === '') {
    http_response_code(400);
    echo json_encode(null);
    exit;
}

$stmt = $conn->prepare("SELECT price FROM products WHERE product_name = ? LIMIT 20");
$stmt->bind_param("s", $name);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(['price' => (float)$row['price']]);
} else {
    echo json_encode(null);
}

$stmt->close();
$conn->close();
?>