<?php
if (!isset($_SESSION)) {
    session_start();
}
if (!defined('BASE_PATH')) {
    define('BASE_PATH', dirname(__DIR__));
}
if (!file_exists(BASE_PATH . '/config.php')) {
    // config.php doesn't exist yet
} else {
    include_once BASE_PATH . '/config.php';
}
?>
<footer>
    <div class="footer-content">
        <div class="footer-section">
            <h3><?php echo t('shop'); ?></h3>
            <ul>
                <li><a href="index.php?page=earings"><?php echo t('earrings'); ?></a></li>
                <li><a href="index.php?page=bracelet"><?php echo t('bracelets'); ?></a></li>
                <li><a href="index.php?page=necklace"><?php echo t('necklaces'); ?></a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3><?php echo t('customer_service'); ?></h3>
            <ul>
                <li><a href="?page=contact"><?php echo t('customer_service'); ?></a></li>
                <li><a href="?page=about"><?php echo t('about'); ?></a></li>
                <li><a href="?page=account"><?php echo t('user_account'); ?></a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3><?php echo t('follow_instagram'); ?></h3>
            <div class="social-links">
                <a href="https://instagram.com" target="_blank" title="Instagram">📷 - Instagram</a>
            </div>
        </div>
        
        <div class="footer-section">
            <h3>Information</h3>
            <ul>
                <?php if (!isLoggedIn()): ?>
                    <li><a href="login.php"><?php echo t('login'); ?></a></li>
                <?php else: ?>
                    <li><a href="logout.php"><?php echo t('logout'); ?></a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin.php"><?php echo t('admin'); ?></a></li>
                    <?php endif; ?>
                <?php endif; ?>
                <li><a href="?page=cart">🛒 Kundvagn</a></li>
            </ul>
        </div>
    </div>
    
    <div class="footer-copyright">
        <p>&copy; <?php echo date("Y"); ?> SmickraUF. <?php echo t('copyright'); ?></p>
    </div>
</footer>