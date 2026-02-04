<?php
// Language configuration
if (!isset($_SESSION)) {
    session_start();
}

// Set default language to Swedish
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'sv';
}

// Allow language switching
if (isset($_GET['lang'])) {
    if ($_GET['lang'] === 'en' || $_GET['lang'] === 'sv') {
        $_SESSION['language'] = $_GET['lang'];
    }
}

$lang = $_SESSION['language'];

// Language arrays
$translations = [
    'sv' => [
        'welcome' => 'Smickra UF - Välkommen till vår webshop',
        'earrings' => 'Örhängen',
        'bracelets' => 'Armband',
        'necklaces' => 'Halsband',
        'customer_service' => 'Kundtjänst',
        'about' => 'Om Smickra',
        'login' => 'Logga in',
        'logout' => 'Logga ut',
        'admin' => 'Admin',
        'shop' => 'Webshop',
        'follow_instagram' => 'Följ oss på Instagram',
        'copyright' => 'Alla rättigheter reserverade',
        'language' => 'Språk',
        'products' => 'Produkter',
        'price' => 'Pris',
        'description' => 'Beskrivning',
        'add_to_cart' => 'Lägg i varukorg',
        'user_account' => 'Mitt konto',
        'checkout' => 'Kassa',
        'delivery_address' => 'Leveransadress',
        'payment_method' => 'Betalningsmetod',
        'order_summary' => 'Orderöversikt',
        'total' => 'Totalt',
        'order_complete' => 'Beställning slutförd!',
    ],
    'en' => [
        'welcome' => 'Smickra UF - Welcome to our webshop',
        'earrings' => 'Earrings',
        'bracelets' => 'Bracelets',
        'necklaces' => 'Necklaces',
        'customer_service' => 'Customer Service',
        'about' => 'About Us',
        'login' => 'Log In',
        'logout' => 'Log Out',
        'admin' => 'Admin',
        'shop' => 'Webshop',
        'follow_instagram' => 'Follow us on Instagram',
        'copyright' => 'All rights reserved',
        'language' => 'Language',
        'products' => 'Products',
        'price' => 'Price',
        'description' => 'Description',
        'add_to_cart' => 'Add to Cart',
        'user_account' => 'My Account',
        'checkout' => 'Checkout',
        'delivery_address' => 'Delivery Address',
        'payment_method' => 'Payment Method',
        'order_summary' => 'Order Summary',
        'total' => 'Total',
        'order_complete' => 'Order Complete!',
    ]
];

if (!function_exists('t')) {
    function t($key) {
        global $translations, $lang;
        return isset($translations[$lang][$key]) ? $translations[$lang][$key] : $key;
    }
}

// Database connection
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'kundett_shop';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// User level constants
if (!defined('USER_NOT_LOGGED_IN')) {
    define('USER_NOT_LOGGED_IN', 1);
    define('USER_BANNED', 2);
    define('USER_REGULAR', 10);
    define('USER_ADMIN', 100);
}

// Get current user level
if (!function_exists('getCurrentUserLevel')) {
    function getCurrentUserLevel() {
        if (!isset($_SESSION['user_level'])) {
            return USER_NOT_LOGGED_IN;
        }
        return $_SESSION['user_level'];
    }
    
    function isAdmin() {
        return getCurrentUserLevel() === USER_ADMIN;
    }
    
    function isLoggedIn() {
        return isset($_SESSION['user_id']) && $_SESSION['user_level'] !== USER_NOT_LOGGED_IN;
    }
}

// Swish integration config (for webhook verification)
// Set these values according to your Swish setup before enabling in production.
if (!defined('SWISH_CONFIG')) {
    define('SWISH_CONFIG', serialize([
        // Allowed client certificate fingerprints (SHA1 of DER) presented by Swish/TLS
        'allowed_client_fingerprints' => [
            // Example format: 'A1B2C3D4E5F6...'
        ],
        // Optional path to Swish public key for signature verification (PEM)
        'public_key_path' => __DIR__ . DIRECTORY_SEPARATOR . 'swish_public_key.pem',
        // Optional: allowed source IPs for webhooks (array)
        'allowed_ips' => [
            // 'x.x.x.x'
        ],
    ]));
}

function getSwishConfig() {
    return unserialize(SWISH_CONFIG);
}

// Merchant Swish number (normalize to +467...)
if (!defined('MERCHANT_SWISH_NUMBER')) {
    define('MERCHANT_SWISH_NUMBER', '+46721865288');
}
// Human-friendly display of merchant Swish number
if (!defined('MERCHANT_SWISH_DISPLAY')) {
    define('MERCHANT_SWISH_DISPLAY', '(+46) 72 186 52 88');
}
?>