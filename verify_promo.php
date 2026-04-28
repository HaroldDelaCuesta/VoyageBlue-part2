<?php
require 'db_config.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$code = strtoupper($input['code'] ?? '');

if (!$code) {
    echo json_encode(['success' => false, 'message' => 'No code provided']);
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM promo_codes WHERE code_name = ? AND status = 'active'");
$stmt->execute([$code]);
$promo = $stmt->fetch();

if ($promo) {
    // Check expiry
    if ($promo['expiry_date'] && strtotime($promo['expiry_date']) < time()) {
        echo json_encode(['success' => false, 'message' => 'Code expired']);
    } else {
        echo json_encode([
            'success' => true, 
            'type' => $promo['discount_type'], 
            'value' => (float)$promo['discount_value']
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid promo code']);
}