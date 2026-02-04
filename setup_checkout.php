<?php
include 'config.php';

// Create orders table
try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS orders (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            total_amount DECIMAL(10,2) NOT NULL,
            delivery_method VARCHAR(50) DEFAULT 'standard',
            payment_method VARCHAR(50) DEFAULT 'swish',
            status VARCHAR(50) DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )"
    );
    echo "✅ orders tabell skapad/kontrollerad<br>";
} catch (Exception $e) {
    echo "❌ Fel vid skapande av orders tabell: " . $e->getMessage() . "<br>";
}

// Create order_items table
try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS order_items (
            id INT PRIMARY KEY AUTO_INCREMENT,
            order_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id),
            FOREIGN KEY (product_id) REFERENCES products(id)
        )"
    );
    echo "✅ order_items tabell skapad/kontrollerad<br>";
} catch (Exception $e) {
    echo "❌ Fel vid skapande av order_items tabell: " . $e->getMessage() . "<br>";
}

// Create payments table (for Swish callbacks / manual verification)
try {
    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS payments (
            id INT PRIMARY KEY AUTO_INCREMENT,
            order_id INT NOT NULL,
            swish_id VARCHAR(100) DEFAULT NULL,
            recipient VARCHAR(80) DEFAULT NULL,
            amount DECIMAL(10,2) NOT NULL,
            status VARCHAR(50) DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (order_id) REFERENCES orders(id)
        )"
    );
    echo "✅ payments tabell skapad/kontrollerad<br>";
} catch (Exception $e) {
    echo "❌ Fel vid skapande av payments tabell: " . $e->getMessage() . "<br>";
}

// Ensure recipient column exists (in case older migration created table without it)
try {
    $col = $pdo->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'payments' AND COLUMN_NAME = 'recipient'")->fetchColumn();
    if (!$col) {
        $pdo->exec("ALTER TABLE payments ADD COLUMN recipient VARCHAR(80) DEFAULT NULL");
        echo "✅ payments.recipient kolumn tillagd<br>";
    }
} catch (Exception $e) {
    // ignore
}

// Verify tables exist
try {
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    echo "<br><h3>Databastabeller:</h3>";
    echo "<ul>";
    foreach ($tables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    
    // Check if orders and order_items exist
    if (in_array('orders', $tables) && in_array('order_items', $tables) && in_array('payments', $tables)) {
        echo "<p style='color: green; font-weight: bold;'>✅ Alla nödvändiga tabeller existerar!</p>";
        echo "<p>Du kan nu gå till <a href='index.php'>startsidan</a> och testa checkout!</p>";
    } else {
        echo "<p style='color: red;'>❌ Några tabeller saknas fortfarande</p>";
    }
} catch (Exception $e) {
    echo "Fel vid kontroll: " . $e->getMessage();
}
?>
