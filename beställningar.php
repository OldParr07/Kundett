<?php
include 'config.php';
include 'functions/func.php';

// Check if user is admin
if (!isAdmin()) {
    header('Location: index.php');
    exit;
}

$page_title = 'Beställningar';

// Get all orders with items
$orders = [];
try {
    $stmt = $pdo->query("
        SELECT o.id, o.user_id, o.total_amount, o.delivery_method, o.payment_method, 
               o.status, o.created_at, u.email, u.username
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC
    ");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = 'Kunde inte hämta beställningar: ' . $e->getMessage();
}

// Get order details for a specific order if requested
$order_detail = null;
$order_items = [];
if (isset($_GET['order_id'])) {
    $order_id = intval($_GET['order_id']);
    try {
        $stmt = $pdo->prepare("
            SELECT o.id, o.user_id, o.total_amount, o.delivery_method, o.payment_method, 
                   o.status, o.created_at, o.first_name, o.last_name, o.phone, o.address, o.city, u.email, u.username
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
        ");
        $stmt->execute([':id' => $order_id]);
        $order_detail = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($order_detail) {
            $stmt = $pdo->prepare("
                SELECT oi.id, oi.product_id, oi.quantity, oi.price, p.name_sv, p.image_path
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :order_id
            ");
            $stmt->execute([':order_id' => $order_id]);
            $order_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Get payment info if exists
            $stmt = $pdo->prepare("
                SELECT swish_id, recipient, amount, status, created_at
                FROM payments
                WHERE order_id = :order_id
                LIMIT 1
            ");
            $stmt->execute([':order_id' => $order_id]);
            $payment_info = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } catch (Exception $e) {
        $error = 'Kunde inte hämta beställning: ' . $e->getMessage();
    }
}

// Update order status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $order_id = intval($_POST['order_id']);
    $new_status = $_POST['status'];
    try {
        $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE id = :id");
        $stmt->execute([':status' => $new_status, ':id' => $order_id]);
        $success = 'Beställning uppdaterad!';
        header('Location: beställningar.php?order_id=' . $order_id);
        exit;
    } catch (Exception $e) {
        $error = 'Kunde inte uppdatera beställning: ' . $e->getMessage();
    }
}

?><!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .orders-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: var(--box-shadow);
            border-radius: 8px;
            overflow: hidden;
        }
        .orders-table thead {
            background: linear-gradient(135deg, #9B59B6, #E75480);
            color: white;
        }
        .orders-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        .orders-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .order-row {
            cursor: pointer;
        }
        .order-row:hover {
            background: #f5f5f5;
        }
        .order-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        .status-pending {
            background: #FFF3CD;
            color: #664D03;
        }
        .status-pending_payment {
            background: #FFE5B4;
            color: #8B6914;
        }
        .status-paid {
            background: #D4EDDA;
            color: #155724;
        }
        .status-shipped {
            background: #D1ECF1;
            color: #0C5460;
        }
        .status-delivered {
            background: #C3E6CB;
            color: #155724;
        }
        .status-cancelled {
            background: #F8D7DA;
            color: #721C24;
        }
        .order-link {
            color: #9B59B6;
            text-decoration: none;
            cursor: pointer;
            font-weight: 600;
        }
        .order-link:hover {
            text-decoration: underline;
        }
        .order-detail {
            background: white;
            box-shadow: var(--box-shadow);
            border-radius: 8px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .order-detail h3 {
            color: #9B59B6;
            margin-bottom: 20px;
        }
        .detail-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        .detail-field {
            display: flex;
            flex-direction: column;
        }
        .detail-field label {
            font-weight: 600;
            color: #666;
            margin-bottom: 5px;
            font-size: 0.9em;
        }
        .detail-field p {
            margin: 0;
            color: #333;
        }
        .order-items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .order-items-table th {
            background: #f5f5f5;
            padding: 10px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #ddd;
        }
        .order-items-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .item-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #f5f5f5;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .back-link:hover {
            background: #ddd;
        }
        .status-form {
            margin-top: 20px;
            padding: 20px;
            background: #f9f9f9;
            border-radius: 8px;
        }
        .status-form select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }
        .status-form button {
            padding: 8px 20px;
            background: linear-gradient(135deg, #9B59B6, #E75480);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
        }
        .status-form button:hover {
            opacity: 0.9;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-weight: 600;
        }
        .alert-error {
            background: #F8D7DA;
            color: #721C24;
            border: 1px solid #F5C6CB;
        }
        .alert-success {
            background: #D4EDDA;
            color: #155724;
            border: 1px solid #C3E6CB;
        }
    </style>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    
    <main class="orders-container">
        <h1>Beställningar</h1>
        
        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($order_detail): ?>
            <!-- Order Detail View -->
            <a href="beställningar.php" class="back-link">← Tillbaka till beställningar</a>
            
            <div class="order-detail">
                <h3>Beställning #<?php echo htmlspecialchars($order_detail['id']); ?></h3>
                
                <div class="detail-row">
                    <div class="detail-field">
                        <label>Datum</label>
                        <p><?php echo date('d M Y H:i', strtotime($order_detail['created_at'])); ?></p>
                    </div>
                    <div class="detail-field">
                        <label>Status</label>
                        <p>
                            <span class="order-status status-<?php echo htmlspecialchars($order_detail['status']); ?>">
                                <?php 
                                $status_labels = [
                                    'pending' => 'Väntar',
                                    'pending_payment' => 'Väntar på betalning',
                                    'paid' => 'Betald',
                                    'shipped' => 'Skickad',
                                    'delivered' => 'Levererad',
                                    'cancelled' => 'Annullerad'
                                ];
                                echo $status_labels[$order_detail['status']] ?? $order_detail['status'];
                                ?>
                            </span>
                        </p>
                    </div>
                    <div class="detail-field">
                        <label>Totalbelopp</label>
                        <p><?php echo formatPrice($order_detail['total_amount']); ?></p>
                    </div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-field">
                        <label>Kund</label>
                        <p><?php echo htmlspecialchars($order_detail['first_name'] . ' ' . $order_detail['last_name']); ?></p>
                    </div>
                    <div class="detail-field">
                        <label>E-post</label>
                        <p><?php echo htmlspecialchars($order_detail['email']); ?></p>
                    </div>
                    <div class="detail-field">
                        <label>Telefon</label>
                        <p><?php echo htmlspecialchars($order_detail['phone'] ?? 'N/A'); ?></p>
                    </div>
                </div>
                
                <div class="detail-row">
                    <div class="detail-field">
                        <label>Adress</label>
                        <p><?php echo htmlspecialchars(($order_detail['address'] ?? '') . ', ' . ($order_detail['city'] ?? '')); ?></p>
                    </div>
                    <div class="detail-field">
                        <label>Leveransmetod</label>
                        <p><?php echo htmlspecialchars(ucfirst($order_detail['delivery_method'])); ?></p>
                    </div>
                    <div class="detail-field">
                        <label>Betalningsmetod</label>
                        <p><?php echo htmlspecialchars(ucfirst($order_detail['payment_method'])); ?></p>
                    </div>
                </div>
                
                <?php if (isset($payment_info) && is_array($payment_info)): ?>
                    <div class="detail-row">
                        <div class="detail-field">
                            <label>Betalningsstatus</label>
                            <p>
                                <span class="order-status status-<?php echo htmlspecialchars($payment_info['status']); ?>">
                                    <?php echo ucfirst($payment_info['status']); ?>
                                </span>
                            </p>
                        </div>
                        <div class="detail-field">
                            <label>Swish-ID</label>
                            <p><?php echo htmlspecialchars($payment_info['swish_id'] ?? 'N/A'); ?></p>
                        </div>
                        <div class="detail-field">
                            <label>Belopp</label>
                            <p><?php echo formatPrice($payment_info['amount']); ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <h4>Orderrader</h4>
                <table class="order-items-table">
                    <thead>
                        <tr>
                            <th>Produkt</th>
                            <th>Antal</th>
                            <th>Pris/st</th>
                            <th>Totalt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order_items as $item): ?>
                            <tr>
                                <td>
                                    <?php if ($item['image_path']): ?>
                                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['name_sv']); ?>" class="item-image">
                                    <?php endif; ?>
                                    <?php echo htmlspecialchars($item['name_sv']); ?>
                                </td>
                                <td><?php echo intval($item['quantity']); ?></td>
                                <td><?php echo formatPrice($item['price']); ?></td>
                                <td><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                
                <!-- Update status form -->
                <div class="status-form">
                    <form method="POST">
                        <label for="status">Uppdatera status:</label>
                        <select name="status" id="status">
                            <option value="pending" <?php echo $order_detail['status'] === 'pending' ? 'selected' : ''; ?>>Väntar</option>
                            <option value="pending_payment" <?php echo $order_detail['status'] === 'pending_payment' ? 'selected' : ''; ?>>Väntar på betalning</option>
                            <option value="paid" <?php echo $order_detail['status'] === 'paid' ? 'selected' : ''; ?>>Betald</option>
                            <option value="shipped" <?php echo $order_detail['status'] === 'shipped' ? 'selected' : ''; ?>>Skickad</option>
                            <option value="delivered" <?php echo $order_detail['status'] === 'delivered' ? 'selected' : ''; ?>>Levererad</option>
                            <option value="cancelled" <?php echo $order_detail['status'] === 'cancelled' ? 'selected' : ''; ?>>Annullerad</option>
                        </select>
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="order_id" value="<?php echo intval($order_id); ?>">
                        <button type="submit">Uppdatera</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <!-- Orders List View -->
            <p style="color: #666; margin-bottom: 20px;">Totalt: <strong><?php echo count($orders); ?></strong> beställningar</p>
            
            <?php if (empty($orders)): ?>
                <p style="text-align: center; color: #999; padding: 40px;">Inga beställningar ännu</p>
            <?php else: ?>
                <table class="orders-table">
                    <thead>
                        <tr>
                            <th>Beställnings-ID</th>
                            <th>Kund</th>
                            <th>Datum</th>
                            <th>Belopp</th>
                            <th>Status</th>
                            <th>Betalning</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr class="order-row" data-order-id="<?php echo intval($order['id']); ?>">
                                <td><span class="order-link">#<?php echo intval($order['id']); ?></span></td>
                                <td><?php echo htmlspecialchars($order['username']); ?></td>
                                <td><?php echo date('d M Y H:i', strtotime($order['created_at'])); ?></td>
                                <td><?php echo formatPrice($order['total_amount']); ?></td>
                                <td>
                                    <span class="order-status status-<?php echo htmlspecialchars($order['status']); ?>">
                                        <?php 
                                        $status_labels = [
                                            'pending' => 'Väntar',
                                            'pending_payment' => 'Väntar på betalning',
                                            'paid' => 'Betald',
                                            'shipped' => 'Skickad',
                                            'delivered' => 'Levererad',
                                            'cancelled' => 'Annullerad'
                                        ];
                                        echo $status_labels[$order['status']] ?? $order['status'];
                                        ?>
                                    </span>
                                </td>
                                <td><?php echo ucfirst($order['payment_method']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        <?php endif; ?>
    </main>
    
    <?php include 'functions/footer.php'; ?>
    
    <script>
        // Make order rows clickable
        document.querySelectorAll('.order-row').forEach(row => {
            row.addEventListener('click', function() {
                const orderId = this.getAttribute('data-order-id');
                window.location.href = 'beställningar.php?order_id=' + encodeURIComponent(orderId);
            });
        });
    </script>
</body>
</html>
