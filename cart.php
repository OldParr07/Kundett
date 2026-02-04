<?php
include 'config.php';
include 'functions/func.php';

// Handle remove from cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'remove' && isset($_POST['product_id'])) {
        removeFromCart((int)$_POST['product_id']);
        header('Location: cart.php');
        exit;
    } elseif ($_POST['action'] === 'update' && isset($_POST['product_id']) && isset($_POST['quantity'])) {
        updateCartQuantity((int)$_POST['product_id'], (int)$_POST['quantity']);
        header('Location: cart.php');
        exit;
    }
}

$cart_items = getFullCart();
$cart_total = getCartTotal();
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['language']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Kundvagn - SmickraUF</title>
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .cart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary-pink);
        }
        
        .cart-header h1 {
            font-size: 2.5rem;
            color: var(--primary-purple);
            margin: 0;
        }
        
        .cart-badge {
            background: var(--primary-pink);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 40px;
        }
        
        .cart-items-section {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 80px 1fr auto auto auto;
            gap: 20px;
            align-items: center;
            padding: 20px;
            border-bottom: 1px solid #f0f0f0;
            transition: all 0.3s ease;
        }
        
        .cart-item:hover {
            background: linear-gradient(135deg, rgba(243, 229, 245, 0.5), rgba(255, 240, 245, 0.5));
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 10px;
            background: linear-gradient(135deg, #F3E5F5, #FFF0F5);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-details {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .cart-item-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-text);
        }
        
        .cart-item-price {
            color: var(--primary-pink);
            font-weight: 600;
            font-size: 1.05rem;
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f5f5f5;
            border-radius: 8px;
            padding: 8px 12px;
        }
        
        .qty-btn {
            background: white;
            border: 1px solid #ddd;
            width: 28px;
            height: 28px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            color: var(--primary-purple);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .qty-btn:hover {
            background: var(--primary-purple);
            color: white;
            border-color: var(--primary-purple);
        }
        
        .qty-input {
            width: 45px;
            text-align: center;
            border: none;
            background: transparent;
            font-weight: 600;
            font-size: 1rem;
        }
        
        .cart-item-subtotal {
            font-weight: 700;
            color: var(--primary-purple);
            min-width: 80px;
            text-align: right;
            font-size: 1.1rem;
        }
        
        .cart-item-remove {
            background: #ff5252;
            color: white;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        
        .cart-item-remove:hover {
            background: #ff1744;
            transform: scale(1.1);
        }
        
        .cart-empty {
            text-align: center;
            padding: 100px 40px;
            background: white;
            border-radius: 15px;
            box-shadow: var(--box-shadow);
        }
        
        .cart-empty-icon {
            font-size: 5rem;
            margin-bottom: 20px;
        }
        
        .cart-empty p {
            font-size: 1.3rem;
            color: #999;
            margin: 20px 0;
        }
        
        .cart-empty a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 40px;
            background: linear-gradient(135deg, var(--primary-purple), var(--primary-pink));
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .cart-empty a:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .cart-summary {
            position: sticky;
            top: 100px;
            background: linear-gradient(135deg, #F3E5F5, #FFF0F5);
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--box-shadow);
        }
        
        .cart-summary h3 {
            color: var(--primary-purple);
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.2rem;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 0.95rem;
            color: var(--dark-text);
        }
        
        .summary-row.total {
            border-top: 2px solid var(--primary-pink);
            padding-top: 15px;
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--primary-purple);
        }
        
        .btn-checkout {
            width: 100%;
            padding: 14px;
            margin-top: 20px;
            background: linear-gradient(135deg, var(--primary-purple), var(--primary-pink));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        
        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
        
        .btn-continue {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: white;
            color: var(--primary-purple);
            border: 2px solid var(--primary-purple);
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        
        .btn-continue:hover {
            background: var(--primary-purple);
            color: white;
        }
        
        .empty-cart-button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            background: #ff5252;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .empty-cart-button:hover {
            background: #ff1744;
        }
        
        .summary-divider {
            border-top: 2px solid var(--primary-purple);
            margin: 15px 0;
            opacity: 0.3;
        }
        
        .cart-item-description {
            font-size: 0.9rem;
            color: #7f8c8d;
            margin: 8px 0 0 0;
        }
        
        .subtotal-label {
            font-size: 0.9rem;
            color: #7f8c8d;
            display: block;
            margin-bottom: 5px;
        }
        
        .subtotal-amount {
            font-size: 1.3rem;
            font-weight: bold;
            color: var(--primary-purple);
        }
        
        @media (max-width: 768px) {
            .cart-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .cart-content {
                grid-template-columns: 1fr;
            }
            
            .cart-summary {
                position: static;
                top: auto;
            }
            
            .cart-item {
                grid-template-columns: 70px 1fr;
                gap: 15px;
            }
            
            .cart-item-quantity {
                grid-column: 2;
                justify-self: start;
            }
            
            .cart-item-subtotal {
                grid-column: 2;
                text-align: left;
            }
            
            .cart-item-remove {
                grid-column: 2;
                justify-self: start;
            }
        }
        
        @media (max-width: 480px) {
            .cart-header h1 {
                font-size: 1.8rem;
            }
            
            .cart-item {
                grid-template-columns: 1fr;
                padding: 15px;
            }
            
            .cart-item-image {
                width: 100%;
                height: 150px;
            }
            
            .cart-summary {
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .cart-container {
                margin: 30px auto;
                padding: 0 15px;
            }
            
            .cart-table {
                font-size: 0.9rem;
                margin-bottom: 30px;
            }
            
            .cart-table th,
            .cart-table td {
                padding: 10px;
            }
            
            .product-image-small {
                width: 50px;
                height: 50px;
            }
            
            .quantity-input {
                width: 50px;
                font-size: 0.9rem;
            }
            
            .btn-remove {
                padding: 6px 10px;
                font-size: 0.85rem;
            }
            
            .cart-summary {
                max-width: 100%;
                margin-left: 0;
                margin-top: 20px;
                padding: 20px;
            }
            
            .summary-row {
                font-size: 1rem;
            }
            
            .btn-checkout {
                font-size: 0.95rem;
            }
            
            .product-cell {
                gap: 10px;
            }
        }
        
        @media (max-width: 480px) {
            .cart-container {
                margin: 20px auto;
                padding: 0 10px;
            }
            
            .cart-table {
                font-size: 0.8rem;
            }
            
            .cart-table th {
                padding: 8px;
            }
            
            .cart-table td {
                padding: 8px;
            }
            
            .product-image-small {
                width: 45px;
                height: 45px;
            }
            
            .product-cell {
                flex-direction: column;
                gap: 5px;
            }
            
            .quantity-input {
                width: 45px;
                padding: 4px;
                font-size: 0.8rem;
            }
            
            .btn-remove {
                padding: 5px 8px;
                font-size: 0.75rem;
            }
            
            .cart-summary {
                padding: 15px;
                margin-top: 15px;
            }
            
            .summary-row {
                font-size: 0.95rem;
            }
            
            .summary-row.total {
                font-size: 1.1rem;
            }
            
            .btn-checkout {
                padding: 12px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    
    <main>
        <div class="cart-container">
            <h1>Kundvagn</h1>
            
            <?php if (empty($cart_items)): ?>
                <div class="cart-empty">
                    <div style="font-size: 4rem;">🛒</div>
                    <p>Din kundvagn är tom</p>
                    <a href="index.php" class="btn btn-primary">Fortsätt handla</a>
                </div>
            <?php else: ?>
                <div class="cart-header">
                    <div>
                        <h2><?php echo count($cart_items); ?> <?php echo count($cart_items) === 1 ? 'artikel' : 'artiklar'; ?> i vagnen</h2>
                    </div>
                    <a href="index.php" class="btn btn-primary">Fortsätt handla</a>
                </div>
                
                <div class="cart-content">
                    <div class="cart-items-section">
                        <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="cart-item-image">
                                <?php if ($item['product']['image_path']): ?>
                                    <img src="<?php echo htmlspecialchars($item['product']['image_path']); ?>" alt="<?php echo htmlspecialchars(getProductName($item['product'])); ?>">
                                <?php else: ?>
                                    <span style="font-size: 3rem; display: flex; align-items: center; justify-content: center; height: 100%;">✨</span>
                                <?php endif; ?>
                            </div>
                            <div class="cart-item-details">
                                <h3 class="cart-item-name"><?php echo htmlspecialchars(getProductName($item['product'])); ?></h3>
                                <p class="cart-item-price"><?php echo formatPrice($item['product']['price']); ?></p>
                                <p class="cart-item-description"><?php echo htmlspecialchars(substr(getProductDescription($item['product']), 0, 100)); ?>...</p>
                            </div>
                            <div class="cart-item-quantity">
                                <label for="qty-<?php echo $item['product']['id']; ?>">Antal:</label>
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <form method="POST" style="display: contents;">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                        <input type="number" id="qty-<?php echo $item['product']['id']; ?>" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" class="qty-input" onchange="this.form.submit();">
                                    </form>
                                </div>
                            </div>
                            <div class="cart-item-subtotal">
                                <span class="subtotal-label">Totalt:</span>
                                <span class="subtotal-amount"><?php echo formatPrice($item['subtotal']); ?></span>
                            </div>
                            <div class="cart-item-remove">
                                <form method="POST" style="display: contents;">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                    <button type="submit" class="btn-remove" aria-label="Ta bort <?php echo htmlspecialchars(getProductName($item['product'])); ?>">
                                        <span style="font-size: 1.2rem;">×</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <h3>Ordersammanfattning</h3>
                        <div class="summary-row">
                            <span>Delsumma:</span>
                            <span><?php echo formatPrice($cart_total); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Frakt:</span>
                            <span style="color: var(--primary-green, #27ae60); font-weight: bold;">Gratis</span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-row total">
                            <span>Totalt att betala:</span>
                            <span><?php echo formatPrice($cart_total); ?></span>
                        </div>
                        <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 10px;">
                            <?php if (isLoggedIn()): ?>
                                <a href="checkout.php" class="btn-checkout">Gå till kassa</a>
                            <?php else: ?>
                                <a href="login.php?redirect=checkout.php" class="btn-checkout">Logga in för att köpa</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <?php include 'functions/footer.php'; ?>
</body>
</html>
