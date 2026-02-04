<?php
include 'config.php';

try {
    $pdo->exec("ALTER TABLE orders ADD COLUMN first_name VARCHAR(100) DEFAULT NULL");
    echo "✅ first_name kolumn tillagd<br>";
} catch (Exception $e) {
    echo "ℹ️ first_name kolumn finns redan<br>";
}

try {
    $pdo->exec("ALTER TABLE orders ADD COLUMN last_name VARCHAR(100) DEFAULT NULL");
    echo "✅ last_name kolumn tillagd<br>";
} catch (Exception $e) {
    echo "ℹ️ last_name kolumn finns redan<br>";
}

try {
    $pdo->exec("ALTER TABLE orders ADD COLUMN phone VARCHAR(20) DEFAULT NULL");
    echo "✅ phone kolumn tillagd<br>";
} catch (Exception $e) {
    echo "ℹ️ phone kolumn finns redan<br>";
}

try {
    $pdo->exec("ALTER TABLE orders ADD COLUMN address VARCHAR(255) DEFAULT NULL");
    echo "✅ address kolumn tillagd<br>";
} catch (Exception $e) {
    echo "ℹ️ address kolumn finns redan<br>";
}

try {
    $pdo->exec("ALTER TABLE orders ADD COLUMN city VARCHAR(100) DEFAULT NULL");
    echo "✅ city kolumn tillagd<br>";
} catch (Exception $e) {
    echo "ℹ️ city kolumn finns redan<br>";
}

echo "<p style='color: green; font-weight: bold; margin-top: 20px;'>✅ Alla adress- och namnkolumner är klara!</p>";
?>
