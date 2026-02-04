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
<header>
    <h1><?php echo t('welcome'); ?></h1>
</header>
