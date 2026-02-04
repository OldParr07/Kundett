<?php
// Simple dev helper to simulate a Swish callback (DEV ONLY)
// Usage (POST): simulate_swish_callback.php?order_id=123
// Provide `amount` and optional `swish_id` in POST body.

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo "POST required";
    exit;
}

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
$amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 0.0;
// default swish_id and recipient
$swish_id = isset($_POST['swish_id']) ? $_POST['swish_id'] : ('SIM-' . time());
$recipient = isset($_POST['recipient']) ? $_POST['recipient'] : (defined('MERCHANT_SWISH_NUMBER') ? MERCHANT_SWISH_NUMBER : null);

if (!$order_id || $amount <= 0) {
    echo "Missing order_id or amount";
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO payments (order_id, swish_id, recipient, amount, status) VALUES (:order_id, :swish_id, :recipient, :amount, 'paid')");
    $stmt->execute([':order_id'=>$order_id, ':swish_id'=>$swish_id, ':recipient'=>$recipient, ':amount'=>$amount]);
    echo "Inserted payment for order $order_id amount $amount";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
