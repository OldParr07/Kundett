<?php
// This file displays necklaces products
include_once 'config.php';
include_once 'functions/func.php';

$products = getProducts('necklace');
?>

<h2><?php echo t('necklaces'); ?></h2>

<div class="products-grid">
    <?php if (empty($products)): ?>
        <p><?php echo t('necklaces'); ?> - Inga produkter än</p>
    <?php else: ?>
        <?php foreach ($products as $product): ?>
        <div class="product-card" onclick="window.location.href='?page=product&id=<?php echo $product['id']; ?>'">
            <div class="product-image">
                <?php if ($product['image_path']): ?>
                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars(getProductName($product)); ?>">
                <?php else: ?>
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 3rem;">💎</div>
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
    <?php endif; ?>
</div>
