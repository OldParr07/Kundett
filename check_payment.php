<?php
include 'config.php';
include 'functions/func.php';

header('Content-Type: application/json; charset=utf-8');

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if (!$order_id) {
    echo json_encode(['paid' => false, 'error' => 'invalid_order']);
    exit;
}

try {
    // Check payments table for a paid payment matching this order
    $stmt = $pdo->prepare("SELECT p.* , o.total_amount, o.user_id FROM payments p
        JOIN orders o ON o.id = p.order_id
        WHERE p.order_id = :order_id AND p.status = 'paid' LIMIT 1");
    $stmt->execute([':order_id' => $order_id]);
    $pay = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($pay) {
        // Verify recipient matches merchant and amount matches (simple check)
        $merchant = defined('MERCHANT_SWISH_NUMBER') ? MERCHANT_SWISH_NUMBER : null;

        // normalize function
        $normalize = function($num) {
            if (!$num) return '';
            $n = preg_replace('/\D+/', '', $num);
            // If starts with 0 and length 10 (eg 072...), convert to 46...
            if (strlen($n) === 10 && strpos($n, '0') === 0) {
                $n = '46' . substr($n, 1);
            }
            // If length 9 (72...), prepend 46
            if (strlen($n) === 9) {
                $n = '46' . $n;
            }
            return $n;
        };

        $recipient = isset($pay['recipient']) ? $pay['recipient'] : null;
        $recipient_norm = $normalize($recipient);
        $merchant_norm = $merchant ? $normalize($merchant) : '';

        if ($merchant_norm && $recipient_norm !== $merchant_norm) {
            // Payment not to merchant; ignore
            echo json_encode(['paid' => false, 'order_id' => $order_id, 'reason' => 'recipient_mismatch']);
            exit;
        }

        // Verify amount matches
        $paidAmount = (float)$pay['amount'];
        $orderTotal = (float)$pay['total_amount'];

        if ($paidAmount + 0.0 >= $orderTotal - 0.01) {
            // Mark order as paid if not already
            $u = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = :id AND status != 'paid'");
            $u->execute([':id' => $order_id]);

            // Clear session cart for this user if it's the same session
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $pay['user_id']) {
                clearCart();
            }

            echo json_encode(['paid' => true, 'order_id' => $order_id]);
            exit;
        }
    }

    echo json_encode(['paid' => false, 'order_id' => $order_id]);
    exit;

} catch (Exception $e) {
    echo json_encode(['paid' => false, 'error' => 'exception', 'message' => $e->getMessage()]);
    exit;
}

?>
