<?php
include 'config.php';
include 'functions/func.php';

// Handle page routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['language']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php echo t('shop'); ?> - SmickraUF</title>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    
    <main>
        <?php
        switch ($page) {
            case 'earings':
                include 'earings.php';
                break;
            case 'bracelet':
                include 'bracelet.php';
                break;
            case 'necklace':
                include 'necklace.php';
                break;
            case 'about':
                include 'about.php';
                break;
            case 'contact':
                include 'contact.php';
                break;
            case 'product':
                // Show product details inline
                if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
                    header('Location: index.php');
                    exit;
                }
                
                $product = getProductById($_GET['id']);
                if (!$product) {
                    header('Location: index.php');
                    exit;
                }
                ?>
                <style>
                    .product-detail {
                        display: grid;
                        grid-template-columns: 1fr 1fr;
                        gap: 40px;
                        max-width: 1000px;
                        margin: 40px auto;
                        padding: 0 20px;
                    }
                    .product-detail-image {
                        width: 100%;
                        height: 400px;
                        background: linear-gradient(135deg, #F3E5F5, #FFF0F5);
                        border-radius: 15px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        overflow: hidden;
                    }
                    .product-detail-image img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                    }
                    .product-detail-info h2 {
                        margin-bottom: 20px;
                        color: var(--primary-purple);
                    }
                    .product-detail-info .price {
                        font-size: 2rem;
                        color: var(--primary-pink);
                        font-weight: 700;
                        margin: 20px 0;
                    }
                    .product-detail-info p {
                        line-height: 1.8;
                        color: #555;
                        margin-bottom: 20px;
                    }
                    .btn-detail-cart {
                        width: 100%;
                        padding: 15px;
                        background: linear-gradient(135deg, var(--primary-purple), var(--primary-pink));
                        color: white;
                        border: none;
                        border-radius: 8px;
                        font-size: 1rem;
                        font-weight: 600;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        margin-top: 30px;
                    }
                    .btn-detail-cart:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
                    }
                    .btn-back {
                        display: inline-block;
                        margin-bottom: 20px;
                        padding: 10px 20px;
                        background: #f0f0f0;
                        color: var(--dark-text);
                        text-decoration: none;
                        border-radius: 8px;
                        transition: all 0.3s ease;
                    }
                    .btn-back:hover {
                        background: #ddd;
                    }
                    @media (max-width: 768px) {
                        .product-detail {
                            grid-template-columns: 1fr;
                            gap: 20px;
                        }
                        .product-detail-image {
                            height: 300px;
                        }
                    }
                </style>
                
                <a href="index.php" class="btn-back">← Tillbaka</a>
                
                <div class="product-detail">
                    <div class="product-detail-image">
                        <?php if ($product['image_path']): ?>
                            <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars(getProductName($product)); ?>">
                        <?php else: ?>
                            <div style="font-size: 4rem;">✨</div>
                        <?php endif; ?>
                    </div>
                    <div class="product-detail-info">
                        <h2><?php echo htmlspecialchars(getProductName($product)); ?></h2>
                        <div class="price"><?php echo formatPrice($product['price']); ?></div>
                        <p><?php echo nl2br(htmlspecialchars(getProductDescription($product))); ?></p>
                        <button class="btn-detail-cart" onclick="addToCart(<?php echo $product['id']; ?>)"><?php echo t('add_to_cart'); ?></button>
                    </div>
                </div>
                <?php
                break;
            default:
                ?>
                <h2><?php echo t('welcome'); ?></h2>
                <p><?php echo t('shop'); ?></p>
                <div class="products-grid">
                    <?php
                    $featured = getProducts(null, 6);
                    foreach ($featured as $product):
                    ?>
                    <div class="product-card" onclick="window.location.href='?page=product&id=<?php echo $product['id']; ?>'">
                        <div class="product-image">
                            <?php if ($product['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars(getProductName($product)); ?>">
                            <?php else: ?>
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 3rem;">✨</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <div class="product-name"><?php echo htmlspecialchars(getProductName($product)); ?></div>
                            <div class="product-description"><?php echo htmlspecialchars(substr(getProductDescription($product), 0, 60)) . '...'; ?></div>
                            <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                            <button class="btn-add-cart" onclick="event.stopPropagation(); addToCart(<?php echo $product['id']; ?>);"><?php echo t('add_to_cart'); ?></button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php
                break;
        }
        ?>
    </main>
    
    <style>
        @keyframes cartPulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }
        
        @keyframes floatingProduct {
            0% {
                opacity: 1;
                transform: translateY(0) translateX(0);
            }
            100% {
                opacity: 0;
                transform: translateY(-100px) translateX(50px);
            }
        }
        
        .cart-notification {
            position: fixed;
            top: 80px;
            right: 20px;
            background: linear-gradient(135deg, #9B59B6, #E75480);
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .floating-product {
            position: fixed;
            pointer-events: none;
            z-index: 999;
            font-size: 2rem;
            animation: floatingProduct 0.8s ease-in forwards;
        }
    </style>
    
    <?php include 'functions/footer.php'; ?>
    
    <script>
    function addToCart(productId) {
        const formData = new FormData();
        formData.append('product_id', productId);
        formData.append('quantity', 1);
        
        // Create floating animation
        const button = event.target;
        const rect = button.getBoundingClientRect();
        const floatingElement = document.createElement('div');
        floatingElement.className = 'floating-product';
        floatingElement.textContent = '✨';
        floatingElement.style.left = rect.left + 'px';
        floatingElement.style.top = rect.top + 'px';
        document.body.appendChild(floatingElement);
        
        setTimeout(() => floatingElement.remove(), 800);
        
        // Animate cart counter
        const cartCounter = document.querySelector('.cart-counter');
        if (cartCounter) {
            cartCounter.style.animation = 'none';
            setTimeout(() => {
                cartCounter.style.animation = 'cartPulse 0.3s ease-out';
            }, 10);
        }
        
        fetch('add_to_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show notification
                const notification = document.createElement('div');
                notification.className = 'cart-notification';
                notification.innerHTML = '✅ ' + data.message;
                document.body.appendChild(notification);
                
                // Update cart counter
                if (cartCounter) {
                    cartCounter.textContent = data.cart_count;
                }
                
                // Remove notification after 3 seconds
                setTimeout(() => notification.remove(), 3000);
            } else {
                alert('Fel: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Ett fel uppstod');
        });
    }
    </script>
</body>
</html>
