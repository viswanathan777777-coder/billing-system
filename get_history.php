<?php
// get_history.php
header('Content-Type: application/json');
require 'config.php';

$phone = trim($_GET['phone'] ?? '');

if ($phone === '') {
    echo json_encode([]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id, customer_name AS name, grand_total AS total
        FROM invoices 
        WHERE customer_phone LIKE ? 
        ORDER BY id DESC 
        LIMIT 10
    ");
    $stmt->execute(["%$phone%"]);
    $rows = $stmt->fetchAll();

    // Make totals float
    foreach ($rows as &$row) {
        $row['total'] = (float)$row['total'];
    }
    echo json_encode($rows);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Query failed']);
}