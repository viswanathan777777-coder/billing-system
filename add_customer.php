<?php
// add_customer.php
require 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$name    = trim($_POST['name']    ?? '');
$phone   = trim($_POST['phone']   ?? '');
$address = trim($_POST['address'] ?? '');

if (empty($phone)) {
    http_response_code(400);
    echo json_encode(['error' => 'Phone is required']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
    $stmt->execute([$name, $phone, $address]);

    echo json_encode(['success' => true, 'message' => 'Customer added']);
} catch (PDOException $e) {
    if ($e->getCode() == 23000) { // duplicate entry
        echo json_encode(['error' => 'Phone number already exists']);
    } else {
        echo json_encode(['error' => 'Database error']);
    }
}