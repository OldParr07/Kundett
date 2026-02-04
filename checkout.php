<?php
include 'config.php';
include 'functions/func.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    header('Location: login.php?redirect=checkout.php');
    exit;
}

$cart_items = getFullCart();
$cart_total = getCartTotal();

// Redirect if cart is empty
if (empty($cart_items)) {
    header('Location: cart.php');
    exit;
}

// Handle checkout submission
$checkout_error = '';
$checkout_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $email = $_POST['email'] ?? '';
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $postal_code = $_POST['postal_code'] ?? '';
    $country = $_POST['country'] ?? '';
    $delivery_method = $_POST['delivery_method'] ?? 'postnord';
    $payment_method = $_POST['payment_method'] ?? 'swish';
    
    // Validate inputs
    if (empty($email) || empty($first_name) || empty($last_name) || empty($phone) || empty($address) || empty($city) || empty($postal_code)) {
        $checkout_error = 'Vänligen fyll i alla obligatoriska fält';
    } else {
        try {
            try {
                // If payment is Swish we create order as pending_payment and show Swish QR
                $initial_status = ($payment_method === 'swish') ? 'pending_payment' : 'pending';

                // Create order
                $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, delivery_method, payment_method, status, first_name, last_name, phone, address, city, created_at)
                    VALUES (:user_id, :total, :delivery, :payment, :status, :first_name, :last_name, :phone, :address, :city, NOW())");

                $stmt->execute([
                    ':user_id' => $user_id,
                    ':total' => $cart_total,
                    ':delivery' => $delivery_method,
                    ':payment' => $payment_method,
                    ':status' => $initial_status,
                    ':first_name' => $first_name,
                    ':last_name' => $last_name,
                    ':phone' => $phone,
                    ':address' => $address,
                    ':city' => $city
                ]);

                $order_id = $pdo->lastInsertId();

                // Add order items
                foreach ($cart_items as $item) {
                    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price)
                        VALUES (:order_id, :product_id, :quantity, :price)");

                    $stmt->execute([
                        ':order_id' => $order_id,
                        ':product_id' => $item['product']['id'],
                        ':quantity' => $item['quantity'],
                        ':price' => $item['product']['price']
                    ]);
                }

                // If payment is not Swish (shouldn't happen now), clear cart and finish immediately
                if ($payment_method !== 'swish') {
                    clearCart();
                    $checkout_success = true;
                } else {
                    // For Swish: keep order pending until webhook/poll confirms payment
                    $pending_order_id = $order_id;
                    // Do not set $checkout_success yet; polling will redirect to order_success when paid
                }

            } catch (Exception $e) {
                $checkout_error = 'Ett fel uppstod vid beställningen. Vänligen försök igen.';
            }
            // Note: $checkout_success is set only for non-Swish flows above.
            
        } catch (Exception $e) {
            $checkout_error = 'Ett fel uppstod vid beställningen. Vänligen försök igen.';
        }
    }
}

?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['language']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Kassa - SmickraUF</title>
    <style>
        .checkout-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .checkout-success {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin: 20px 0;
        }
        
        .checkout-success h2 {
            color: white;
            margin-bottom: 20px;
            font-size: 2rem;
        }
        
        .checkout-success p {
            font-size: 1.1rem;
            margin: 10px 0;
        }
        
        .checkout-form {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            margin: 30px 0;
        }
        
        .checkout-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: var(--box-shadow);
        }
        
        .checkout-section h3 {
            color: var(--primary-purple);
            margin-bottom: 20px;
            font-size: 1.3rem;
            border-bottom: 2px solid var(--primary-pink);
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-text);
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-purple);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        .checkout-summary {
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .order-review {
            background: linear-gradient(135deg, #F3E5F5, #FFF0F5);
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .review-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #ddd;
        }
        
        .review-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }
        
        .review-item-name {
            font-weight: 500;
            color: var(--dark-text);
        }
        
        .review-item-price {
            font-weight: 600;
            color: var(--primary-pink);
        }
        
        .order-total {
            text-align: right;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-purple);
            padding-top: 15px;
            border-top: 2px solid var(--primary-pink);
        }
        
        .btn-checkout {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary-purple), var(--primary-pink));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }
        
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
        
        .error-message {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }
        
        @media (max-width: 768px) {
            .checkout-form {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .checkout-summary {
                position: static;
            }
        }
    </style>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    
    <main>
        <div class="checkout-container">
            <h1>Kassa</h1>
            
            <?php if ($checkout_success): ?>
                <div class="checkout-success">
                    <h2>✅ Beställning slutförd!</h2>
                    <p>Tack för ditt köp! Din beställning har registrerats.</p>
                    <p>Ordernummer: <strong>#<?php echo htmlspecialchars($order_id); ?></strong></p>
                    <p>Du kommer att motta en bekräftelse via e-post på: <strong><?php echo htmlspecialchars($_POST['email']); ?></strong></p>
                    <a href="index.php" class="btn btn-primary" style="display: inline-block; margin-top: 20px; padding: 10px 30px; background: linear-gradient(135deg, var(--primary-purple), var(--primary-pink)); color: white; text-decoration: none; border-radius: 5px;">Tillbaka till butiken</a>
                </div>
            <?php else: ?>
                <?php if (!empty($pending_order_id) && ($payment_method ?? '') === 'swish'): ?>
                    <div class="checkout-section">
                        <h3>Swish-betalning</h3>
                        <p>Skanna QR-koden nedan med din bank-app för att betala. Belopp: <strong><?php echo formatPrice($cart_total); ?></strong></p>
                        <div style="display:flex; gap:20px; align-items:center; flex-wrap:wrap;">
                            <div style="max-width:320px;">
                                <img src="assets/swish_qr.png" alt="Swish QR" style="width:100%; border-radius:12px; box-shadow: var(--box-shadow);" />
                            </div>
                            <div style="flex:1; min-width:220px;">
                                <p>Swish-nummer: <strong><?php echo MERCHANT_SWISH_DISPLAY; ?></strong></p>
                                <p>När betalningen är genomförd kommer vi automatiskt bekräfta din beställning. Den här sidan kontrollerar betalningsstatusen i bakgrunden.</p>
                                
                                <div id="payment-status" style="margin-top:10px; font-weight:600;">Väntar på betalning…</div>
                                <a id="cancel-order" href="cart.php" style="display:inline-block; margin-top:10px;">Avbryt beställning</a>
                            </div>
                        </div>
                        <script>
                            (function(){
                                const orderId = <?php echo json_encode($pending_order_id); ?>;
                                const checkUrl = 'check_payment.php?order_id=' + encodeURIComponent(orderId);
                                const statusEl = document.getElementById('payment-status');

                                let attempts = 0;
                                const poll = function(){
                                    attempts++;
                                    fetch(checkUrl).then(r=>r.json()).then(data=>{
                                        if(data.paid){
                                            statusEl.textContent = 'Betalning mottagen. Beställningen är bekräftad!';
                                            setTimeout(function(){ window.location.href = 'order_success.php?order_id=' + orderId; }, 1500);
                                        } else {
                                            // still pending
                                            statusEl.textContent = 'Väntar på betalning… (kontrollerat '+attempts+' gånger)';
                                            setTimeout(poll, 5000);
                                        }
                                    }).catch(()=>{
                                        statusEl.textContent = 'Kunde inte kontrollera betalning, försöker igen…';
                                        setTimeout(poll, 8000);
                                    });
                                };
                                // Start polling
                                poll();
                            })();
                        </script>
                    </div>
                <?php endif; ?>
                <?php if ($checkout_error): ?>
                    <div class="error-message">
                        <strong>Fel:</strong> <?php echo htmlspecialchars($checkout_error); ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="checkout-form">
                    <div>
                        <div class="checkout-section">
                            <h3>Leveransadress</h3>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">Förnamn *</label>
                                    <input type="text" id="first_name" name="first_name" required value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="last_name">Efternamn *</label>
                                    <input type="text" id="last_name" name="last_name" required value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">E-postadress *</label>
                                <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? $_SESSION['email'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Telefonnummer *</label>
                                <input type="tel" id="phone" name="phone" required value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Adress *</label>
                                <input type="text" id="address" name="address" required value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">Stad *</label>
                                    <input type="text" id="city" name="city" required value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="postal_code">Postnummer *</label>
                                    <input type="text" id="postal_code" name="postal_code" required value="<?php echo htmlspecialchars($_POST['postal_code'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="country">Land</label>
                                <input type="text" id="country" name="country" value="<?php echo htmlspecialchars($_POST['country'] ?? 'Sverige'); ?>">
                            </div>
                        </div>
                        
                                <div class="checkout-section">
                                    <h3>Leveranssätt</h3>
                                    <div class="form-group">
                                        <label>
                                            <input type="radio" name="delivery_method" value="postnord" checked>
                                            PostNord - Fraktkostnad och leverans hanteras av PostNord
                                        </label>
                                    </div>
                                </div>
                        
                        <div class="checkout-section">
                            <h3>Betalningsmetod</h3>
                            <div class="form-group">
                                <label>
                                    <input type="radio" name="payment_method" value="swish" checked>
                                    Swish
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="checkout-summary">
                        <div class="checkout-section order-review">
                            <h3>Orderöversikt</h3>
                            
                            <?php foreach ($cart_items as $item): ?>
                                <div class="review-item">
                                    <div>
                                        <div class="review-item-name">
                                            <?php echo htmlspecialchars(getProductName($item['product'])); ?>
                                        </div>
                                        <div style="font-size: 0.9rem; color: #999;">
                                            Antal: <?php echo $item['quantity']; ?>
                                        </div>
                                    </div>
                                    <div class="review-item-price">
                                        <?php echo formatPrice($item['subtotal']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            
                            <div class="order-total">
                                Totalt: <?php echo formatPrice($cart_total); ?>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn-checkout">
                            Slutför köp
                        </button>
                        
                        <a href="cart.php" style="display: block; text-align: center; margin-top: 15px; color: var(--primary-purple); text-decoration: none; font-weight: 500;">Tillbaka till kundvagn</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'functions/footer.php'; ?>
</body>
</html>
