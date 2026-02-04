<?php
// Helt enkel databaskonfiguration - ingen dependencies

// Visa alla PHP-fel
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Database Setup</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        pre { background: #f0f0f0; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
<h1>SmickraUF - Database Setup</h1>

<?php

$result = "";

try {
    $result .= "Steg 1: Ansluter till MySQL...\n";
    
    $conn = mysqli_connect('localhost', 'root', '');
    
    if (!$conn) {
        throw new Exception("MySQL Anslutningsfel: " . mysqli_connect_error());
    }
    
    $result .= "✓ Ansluten\n\n";
    
    $result .= "Steg 2: Skapar databas 'kundett_shop'...\n";
    $sql = "CREATE DATABASE IF NOT EXISTS kundett_shop CHARACTER SET utf8mb4";
    
    if (!mysqli_query($conn, $sql)) {
        throw new Exception("Databasfel: " . mysqli_error($conn));
    }
    
    $result .= "✓ Databas skapad\n\n";
    
    $result .= "Steg 3: Använder databasen...\n";
    mysqli_select_db($conn, 'kundett_shop');
    $result .= "✓ Databas vald\n\n";
    
    // Skapa users-tabell
    $result .= "Steg 4: Skapar 'users'-tabell...\n";
    $sql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(100) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            user_level INT DEFAULT 10,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";
    
    if (!mysqli_query($conn, $sql)) {
        throw new Exception("Users-tabell fel: " . mysqli_error($conn));
    }
    $result .= "✓ Users-tabell skapad\n\n";
    
    // Skapa products-tabell
    $result .= "Steg 5: Skapar 'products'-tabell...\n";
    $sql = "
        CREATE TABLE IF NOT EXISTS products (
            id INT PRIMARY KEY AUTO_INCREMENT,
            name_sv VARCHAR(255) NOT NULL,
            name_en VARCHAR(255) NOT NULL,
            description_sv LONGTEXT,
            description_en LONGTEXT,
            price DECIMAL(10, 2) NOT NULL,
            category VARCHAR(50) NOT NULL,
            image_path VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";
    
    if (!mysqli_query($conn, $sql)) {
        throw new Exception("Products-tabell fel: " . mysqli_error($conn));
    }
    $result .= "✓ Products-tabell skapad\n\n";
    
    // Skapa customer_service-tabell
    $result .= "Steg 6: Skapar 'customer_service'-tabell...\n";
    $sql = "
        CREATE TABLE IF NOT EXISTS customer_service (
            id INT PRIMARY KEY AUTO_INCREMENT,
            content_sv LONGTEXT,
            content_en LONGTEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ";
    
    if (!mysqli_query($conn, $sql)) {
        throw new Exception("Customer_service-tabell fel: " . mysqli_error($conn));
    }
    $result .= "✓ Customer_service-tabell skapad\n\n";
    
    mysqli_close($conn);
    
    $result .= "🎉 DATABAS KONFIGURATION FRAMGÅNGSRIK!\n";
    $status = "success";
    
} catch (Exception $e) {
    $result .= "\n❌ FEL: " . $e->getMessage();
    $status = "error";
}

?>

<pre style="background: <?php echo $status === 'success' ? '#e8f5e9' : '#ffebee'; ?>; border: 2px solid <?php echo $status === 'success' ? '#4caf50' : '#f44336'; ?>;">
<?php echo htmlspecialchars($result); ?>
</pre>

<p>
<?php if ($status === 'success'): ?>
    <a href="index.php">→ Gå till Webshopen</a>
<?php else: ?>
    <strong>Felsökning:</strong>
    <ul>
        <li>Se till att MySQL körs i XAMPP</li>
        <li>Öppna XAMPP Control Panel</li>
        <li>Starta MySQL modulen</li>
        <li><a href="javascript:location.reload()">Försök igen</a></li>
    </ul>
<?php endif; ?>
</p>

</body>
</html>
