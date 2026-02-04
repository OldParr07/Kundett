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
    include_once BASE_PATH . '/functions/func.php';
}
?>
<nav>
    <div class="lang-switcher">
        <a href="?lang=sv" class="<?php echo $_SESSION['language'] === 'sv' ? 'active' : ''; ?>">SV</a>
        <a href="?lang=en" class="<?php echo $_SESSION['language'] === 'en' ? 'active' : ''; ?>">EN</a>
    </div>
    <ul>
        <li><a href="<?php echo $_SERVER['PHP_SELF']; ?>?page=earings"><?php echo t('earrings'); ?></a></li>
        <li><a href="<?php echo $_SERVER['PHP_SELF']; ?>?page=bracelet"><?php echo t('bracelets'); ?></a></li>
        <li><a href="<?php echo $_SERVER['PHP_SELF']; ?>?page=necklace"><?php echo t('necklaces'); ?></a></li>
        <li><a href="<?php echo $_SERVER['PHP_SELF']; ?>?page=contact"><?php echo t('customer_service'); ?></a></li>
        <li><a href="<?php echo $_SERVER['PHP_SELF']; ?>?page=about"><?php echo t('about'); ?></a></li>
        <li><a href="cart.php" style="position: relative;">🛒 Kundvagn <span class="cart-counter" style="background: #E75480; color: white; border-radius: 50%; width: 20px; height: 20px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem; position: absolute; right: -10px; top: -5px;"><?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?></span></a></li>
    </ul>
</nav>
