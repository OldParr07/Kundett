<?php
// Helper functions for the webshop

// Get all products or filtered by category
if (!function_exists('getProducts')) {
    function getProducts($category = null, $limit = null) {
        global $pdo;
        $lang = isset($_SESSION['language']) ? $_SESSION['language'] : 'sv';
        
        $query = "SELECT * FROM products WHERE 1=1";
        $params = [];
        
        if ($category) {
            $query .= " AND category = :category";
            $params[':category'] = $category;
        }
        
        if ($limit) {
            $query .= " LIMIT :limit";
            $params[':limit'] = (int)$limit;
        }
        
        $stmt = $pdo->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Get single product by ID
if (!function_exists('getProductById')) {
    function getProductById($id) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

// Create new product (admin only)
if (!function_exists('createProduct')) {
    function createProduct($data) {
        global $pdo;
        
        try {
            $stmt = $pdo->prepare("
                INSERT INTO products (name_sv, name_en, description_sv, description_en, price, category, image_path)
                VALUES (:name_sv, :name_en, :desc_sv, :desc_en, :price, :category, :image)
            ");
            
            $stmt->execute([
                ':name_sv' => $data['name_sv'],
                ':name_en' => $data['name_en'],
                ':desc_sv' => $data['desc_sv'],
                ':desc_en' => $data['desc_en'],
                ':price' => $data['price'],
                ':category' => $data['category'],
                ':image' => $data['image_path'] ?? null
            ]);
            
            return $pdo->lastInsertId();
        } catch (Exception $e) {
            return false;
        }
    }
}

// Update product (admin only)
if (!function_exists('updateProduct')) {
    function updateProduct($id, $data) {
        global $pdo;
        
        try {
            $stmt = $pdo->prepare("
                UPDATE products 
                SET name_sv = :name_sv, name_en = :name_en, 
                    description_sv = :desc_sv, description_en = :desc_en,
                    price = :price, category = :category, image_path = :image
                WHERE id = :id
            ");
            
            $stmt->execute([
                ':id' => $id,
                ':name_sv' => $data['name_sv'],
                ':name_en' => $data['name_en'],
                ':desc_sv' => $data['desc_sv'],
                ':desc_en' => $data['desc_en'],
                ':price' => $data['price'],
                ':category' => $data['category'],
                ':image' => $data['image_path'] ?? null
            ]);
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

// Delete product (admin only)
if (!function_exists('deleteProduct')) {
    function deleteProduct($id) {
        global $pdo;
        
        try {
            $product = getProductById($id);
            if ($product && $product['image_path'] && file_exists($product['image_path'])) {
                unlink($product['image_path']);
            }
            
            $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
            $stmt->execute([':id' => $id]);
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

// Handle file uploads
if (!function_exists('uploadProductImage')) {
    function uploadProductImage($file) {
        $upload_dir = __DIR__ . '/uploads/products/';
        
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        $file_name = time() . '_' . basename($file['name']);
        $target_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($file['tmp_name'], $target_path)) {
            return 'uploads/products/' . $file_name;
        }
        
        return false;
    }
}

// Hash password securely
if (!function_exists('hashPassword')) {
    function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }
}

// Verify password
if (!function_exists('verifyPassword')) {
    function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}

// Validate user login
if (!function_exists('validateLogin')) {
    function validateLogin($username, $password) {
        global $pdo;
        
        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
            $stmt->execute([
                ':username' => $username,
                ':email' => $username
            ]);
            
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && verifyPassword($password, $user['password_hash'])) {
                // Check if user is banned
                if ($user['user_level'] == USER_BANNED) {
                    return ['success' => false, 'message' => 'Användare är bannlyst'];
                }
                
                return ['success' => true, 'user' => $user];
            }
            
            return ['success' => false, 'message' => 'Ogiltiga inloggningsuppgifter'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Databasfel'];
        }
    }
}

// Create new user account
if (!function_exists('createUserAccount')) {
    function createUserAccount($username, $email, $password) {
        global $pdo;
        
        try {
            // Check if user already exists
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
            $stmt->execute([':username' => $username, ':email' => $email]);
            
            if ($stmt->fetch()) {
                return ['success' => false, 'message' => 'Användarnamn eller e-post redan registrerad'];
            }
            
            // Create new user
            $stmt = $pdo->prepare("
                INSERT INTO users (username, email, password_hash, user_level)
                VALUES (:username, :email, :password_hash, :user_level)
            ");
            
            $stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password_hash' => hashPassword($password),
                ':user_level' => USER_REGULAR
            ]);
            
            return ['success' => true, 'message' => 'Konto skapat framgångsrikt'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Ett fel uppstod'];
        }
    }
}

// Get or create customer service content
if (!function_exists('getCustomerServiceContent')) {
    function getCustomerServiceContent($lang = 'sv') {
        global $pdo;
        
        $key = "content_" . $lang;
        
        try {
            $stmt = $pdo->prepare("SELECT $key as content FROM customer_service LIMIT 1");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result ? $result['content'] : '';
        } catch (Exception $e) {
            return '';
        }
    }
}

// Update customer service content (admin only)
if (!function_exists('updateCustomerServiceContent')) {
    function updateCustomerServiceContent($content_sv, $content_en) {
        global $pdo;
        
        try {
            // Check if record exists
            $stmt = $pdo->prepare("SELECT id FROM customer_service LIMIT 1");
            $stmt->execute();
            $exists = $stmt->fetch();
            
            if ($exists) {
                $stmt = $pdo->prepare("UPDATE customer_service SET content_sv = :cs, content_en = :ce");
            } else {
                $stmt = $pdo->prepare("INSERT INTO customer_service (content_sv, content_en) VALUES (:cs, :ce)");
            }
            
            $stmt->execute([':cs' => $content_sv, ':ce' => $content_en]);
            
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}

// Format price in SEK
if (!function_exists('formatPrice')) {
    function formatPrice($price) {
        return number_format($price, 2, ',', ' ') . ' kr';
    }
}

// Get localized product name
if (!function_exists('getProductName')) {
    function getProductName($product, $lang = null) {
        if (!$lang) {
            $lang = isset($_SESSION['language']) ? $_SESSION['language'] : 'sv';
        }
        
        $key = "name_" . $lang;
        return isset($product[$key]) ? $product[$key] : $product['name_sv'];
    }
}

// Get localized product description
if (!function_exists('getProductDescription')) {
    function getProductDescription($product, $lang = null) {
        if (!$lang) {
            $lang = isset($_SESSION['language']) ? $_SESSION['language'] : 'sv';
        }
        
        $key = "description_" . $lang;
        return isset($product[$key]) ? $product[$key] : $product['description_sv'];
    }
}

// Initialize shopping cart in session
if (!function_exists('initializeCart')) {
    function initializeCart() {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }
}

// Add product to cart
if (!function_exists('addToCart')) {
    function addToCart($product_id, $quantity = 1) {
        initializeCart();
        
        $product_id = (int)$product_id;
        $quantity = (int)$quantity;
        
        if ($quantity <= 0) {
            return false;
        }
        
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        
        return true;
    }
}

// Remove product from cart
if (!function_exists('removeFromCart')) {
    function removeFromCart($product_id) {
        initializeCart();
        $product_id = (int)$product_id;
        unset($_SESSION['cart'][$product_id]);
    }
}

// Update cart item quantity
if (!function_exists('updateCartQuantity')) {
    function updateCartQuantity($product_id, $quantity) {
        initializeCart();
        $product_id = (int)$product_id;
        $quantity = (int)$quantity;
        
        if ($quantity <= 0) {
            removeFromCart($product_id);
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
}

// Get cart total price
if (!function_exists('getCartTotal')) {
    function getCartTotal() {
        initializeCart();
        $total = 0;
        
        global $pdo;
        
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($product_id);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
        
        return $total;
    }
}

// Get cart item count
if (!function_exists('getCartCount')) {
    function getCartCount() {
        initializeCart();
        $count = 0;
        
        foreach ($_SESSION['cart'] as $quantity) {
            $count += $quantity;
        }
        
        return $count;
    }
}

// Clear cart
if (!function_exists('clearCart')) {
    function clearCart() {
        $_SESSION['cart'] = [];
    }
}

// Get full cart with product details
if (!function_exists('getFullCart')) {
    function getFullCart() {
        initializeCart();
        $items = [];
        
        global $pdo;
        
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($product_id);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product['price'] * $quantity
                ];
            }
        }
        
        return $items;
    }
}
?>

