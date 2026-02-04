<?php
/**
 * Swish webhook template (PHP)
 *
 * Notes:
 * - This is a template for receiving Swish payment callbacks.
 * - In production you MUST verify the webhook authenticity (client certificate,
 *   signature header or similar) before trusting the payload.
 * - The webhook is expected to POST JSON with at least: { "order_id": <int>, "swish_id": "...", "amount": 499.00 }
 * - Adjust the fields/keys to match the provider's webhook payload.
 */

include 'config.php';

header('Content-Type: application/json; charset=utf-8');

// Read raw body
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

// Basic validation
if (!$data || !isset($data['order_id']) || !isset($data['amount'])) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'invalid_payload']);
    exit;
}

$order_id = (int)$data['order_id'];
$swish_id = isset($data['swish_id']) ? trim($data['swish_id']) : (isset($data['transactionId']) ? $data['transactionId'] : null);
$amount = (float)$data['amount'];
// Verify webhook authenticity using TLS client certificate or signature header
$swishConf = getSwishConfig();
$allowedFingerprints = array_map('strtoupper', array_map('trim', $swishConf['allowed_client_fingerprints'] ?? []));
$publicKeyPath = $swishConf['public_key_path'] ?? null;
$allowedIps = $swishConf['allowed_ips'] ?? [];

$verified = false;

// Optional IP whitelist
if (!empty($allowedIps)) {
    $remote = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!in_array($remote, $allowedIps, true)) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'ip_not_allowed', 'ip' => $remote]);
        exit;
    }
}

// Check for client certificate presented by webserver (PEM)
$clientCert = null;
if (!empty($_SERVER['SSL_CLIENT_CERT'])) $clientCert = $_SERVER['SSL_CLIENT_CERT'];
if (!$clientCert && !empty($_SERVER['HTTP_X_SSL_CLIENT_CERT'])) $clientCert = $_SERVER['HTTP_X_SSL_CLIENT_CERT'];
if (!$clientCert && !empty($_SERVER['HTTP_SSL_CLIENT_CERT'])) $clientCert = $_SERVER['HTTP_SSL_CLIENT_CERT'];

if ($clientCert) {
    // Extract base64 part and compute SHA1 fingerprint of DER
    if (preg_match('/-----BEGIN CERTIFICATE-----(.*?)-----END CERTIFICATE-----/s', $clientCert, $m)) {
        $b64 = trim($m[1]);
        $der = base64_decode($b64);
        if ($der !== false) {
            $fp = strtoupper(sha1($der));
            if (in_array($fp, $allowedFingerprints, true)) {
                $verified = true;
            }
        }
    }
}

// If not verified by cert, try signature header verification
if (!$verified) {
    $sigHeader = $_SERVER['HTTP_X_SWISH_SIGNATURE'] ?? $_SERVER['HTTP_X_SIGNATURE'] ?? null;
    if ($sigHeader && $publicKeyPath && file_exists($publicKeyPath)) {
        $pub = file_get_contents($publicKeyPath);
        $sig = base64_decode($sigHeader);
        if ($sig !== false && $pub !== false) {
            $res = openssl_verify($raw, $sig, $pub, OPENSSL_ALGO_SHA256);
            if ($res === 1) {
                $verified = true;
            }
        }
    }
}

if (!$verified) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'not_verified']);
    exit;
}

try {
    // Idempotency: if we already recorded this swish_id -> ignore
    if ($swish_id) {
        $check = $pdo->prepare("SELECT id FROM payments WHERE swish_id = :swish_id LIMIT 1");
        $check->execute([':swish_id' => $swish_id]);
        if ($check->fetch()) {
            echo json_encode(['ok' => true, 'message' => 'already_recorded']);
            exit;
        }
    }

    // Optional: verify order exists
    $o = $pdo->prepare("SELECT id, total_amount FROM orders WHERE id = :id LIMIT 1");
    $o->execute([':id' => $order_id]);
    $order = $o->fetch(PDO::FETCH_ASSOC);
    if (!$order) {
        http_response_code(404);
        echo json_encode(['ok' => false, 'error' => 'order_not_found']);
        exit;
    }

    // Insert payment record (store recipient if provided)
    $recipient = null;
    if (!empty($data['recipient'])) $recipient = $data['recipient'];
    if (!empty($data['payee'])) $recipient = $recipient ?: $data['payee'];
    if (!empty($data['to'])) $recipient = $recipient ?: $data['to'];

    $ins = $pdo->prepare("INSERT INTO payments (order_id, swish_id, recipient, amount, status, created_at) VALUES (:order_id, :swish_id, :recipient, :amount, 'paid', NOW())");
    $ins->execute([
        ':order_id' => $order_id,
        ':swish_id' => $swish_id,
        ':recipient' => $recipient,
        ':amount' => $amount
    ]);

    // Update order status to paid if amount matches or is close
    $paidAmount = (float)$amount;
    $orderTotal = (float)$order['total_amount'];
    if ($paidAmount + 0.0 >= $orderTotal - 0.01) {
        $u = $pdo->prepare("UPDATE orders SET status = 'paid' WHERE id = :id");
        $u->execute([':id' => $order_id]);
    }

    // Respond 200 OK
    echo json_encode(['ok' => true, 'order_id' => $order_id]);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'exception', 'message' => $e->getMessage()]);
    exit;
}
