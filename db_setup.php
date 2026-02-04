<?php
// Enable all error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

// Set headers
header('Content-Type: text/html; charset=utf-8');

$output = "";
$success = false;

// Konfiguration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'kundett_shop';

// Försök att ansluta
try {
    $output .= "Försöker ansluta till MySQL på $db_host...\n";
    
    $pdo = new PDO(
        "mysql:host=$db_host;charset=utf8mb4",
        $db_user,
        $db_pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5
        ]
    );
    
    $output .= "✓ Ansluten till MySQL\n\n";
    
    // Skapa databas
    $output .= "Skapar databas '$db_name'...\n";
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $output .= "✓ Databas skapad\n\n";
    
    // Använd databasen
    $pdo->exec("USE `$db_name`");
    
    // Skapa users-tabell
    $output .= "Skapar 'users'-tabell...\n";
    $pdo->exec("DROP TABLE IF EXISTS users");
    $pdo->exec("
        CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(100) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            user_level INT DEFAULT 10,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $output .= "✓ Users-tabell skapad\n\n";
    
    // Skapa products-tabell
    $output .= "Skapar 'products'-tabell...\n";
    $pdo->exec("DROP TABLE IF EXISTS products");
    $pdo->exec("
        CREATE TABLE products (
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
    ");
    $output .= "✓ Products-tabell skapad\n\n";
    
    // Skapa customer_service-tabell
    $output .= "Skapar 'customer_service'-tabell...\n";
    $pdo->exec("DROP TABLE IF EXISTS customer_service");
    $pdo->exec("
        CREATE TABLE customer_service (
            id INT PRIMARY KEY AUTO_INCREMENT,
            content_sv LONGTEXT,
            content_en LONGTEXT,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $output .= "✓ Customer_service-tabell skapad\n\n";
    
    $success = true;
    $output .= "🎉 DATABASKONFIGURATION FRAMGÅNGSRIK!";
    
} catch(PDOException $e) {
    $output .= "❌ DATABASFEL:\n";
    $output .= "Kod: " . $e->getCode() . "\n";
    $output .= "Meddelande: " . $e->getMessage() . "\n\n";
    $output .= "Felsökning:\n";
    $output .= "1. Starta MySQL i XAMPP Control Panel\n";
    $output .= "2. Se till att MySQL status är grön\n";
    $output .= "3. Försök igen\n";
    
} catch(Exception $e) {
    $output .= "❌ OKÄNT FEL:\n";
    $output .= $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #1e1e1e;
            color: #00ff00;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #0d0d0d;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #333;
            white-space: pre-wrap;
            word-wrap: break-word;
        }
        h1 {
            color: #00ff00;
            text-align: center;
        }
        .success {
            color: #00ff00;
        }
        .error {
            color: #ff4444;
        }
        a {
            color: #00aaff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Database Setup - SmickraUF</h1>
        <div class="<?php echo $success ? 'success' : 'error'; ?>">
<?php echo htmlspecialchars($output); ?>
        </div>
        
        <br><br>
        <?php if ($success): ?>
            <a href="setup.php">→ Fortsätt till Installation</a>
        <?php else: ?>
            <a href="javascript:location.reload()">↻ Försök igen</a>
        <?php endif; ?>
    </div>
</body>
</html>
