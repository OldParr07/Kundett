<?php
include 'config.php';
include 'functions/func.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if ($product_id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Ogiltig produkt-ID']);
        exit;
    }
    
    // Check if product exists
    $product = getProductById($product_id);
    if (!$product) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Produkten hittades inte']);
        exit;
    }
    
    // Add to cart
    if (addToCart($product_id, $quantity)) {
        echo json_encode([
            'success' => true,
            'message' => getProductName($product) . ' lagts till i kundvagnen',
            'cart_count' => getCartCount(),
            'cart_total' => getCartTotal()
        ]);
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Kunde inte lägga till produkten']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Metoden är inte tillåten']);
}
?>

