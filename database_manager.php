<?php
/**
 * Database Management Script
 * Use this to test database connection and view data
 */

include 'config.php';

// Only allow if admin
if (!isAdmin()) {
    die('Åtkomst nekad');
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Databashantering - SmickraUF</title>
    <style>
        body {
            font-family: monospace;
            background: #2C3E50;
            color: #ECF0F1;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            color: #E75480;
        }
        h2 {
            color: #9B59B6;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #34495E;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #555;
            padding: 10px;
            text-align: left;
        }
        th {
            background: #9B59B6;
        }
        .stats {
            background: #34495E;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔧 Databashantering</h1>
        
        <div class="stats">
            <h2>Databasöversikt</h2>
            <?php
            try {
                // Count users
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
                $user_count = $stmt->fetch()['count'];
                
                // Count products
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
                $product_count = $stmt->fetch()['count'];
                
                echo "<p>👥 Användare: <strong>$user_count</strong></p>";
                echo "<p>📦 Produkter: <strong>$product_count</strong></p>";
                
            } catch (Exception $e) {
                echo "<p style='color: #E74C3C;'>Error: " . $e->getMessage() . "</p>";
            }
            ?>
        </div>
        
        <h2>👥 Användare</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Användarnamn</th>
                    <th>E-post</th>
                    <th>Nivå</th>
                    <th>Skapad</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
                    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($users as $user) {
                        $level = match($user['user_level']) {
                            1 => '🔓 Inte inloggad',
                            2 => '🚫 Bannlyst',
                            10 => '👤 Vanlig',
                            100 => '👑 Admin',
                            default => 'Okänd'
                        };
                        
                        echo "<tr>";
                        echo "<td>{$user['id']}</td>";
                        echo "<td>{$user['username']}</td>";
                        echo "<td>{$user['email']}</td>";
                        echo "<td>{$level}</td>";
                        echo "<td>{$user['created_at']}</td>";
                        echo "</tr>";
                    }
                    
                    if (empty($users)) {
                        echo "<tr><td colspan='5' style='text-align: center; color: #95A5A6;'>Inga användare än</td></tr>";
                    }
                } catch (Exception $e) {
                    echo "<tr><td colspan='5' style='color: #E74C3C;'>Error: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <h2>📦 Produkter</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Namn (SV)</th>
                    <th>Pris</th>
                    <th>Kategori</th>
                    <th>Bild</th>
                    <th>Skapad</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    foreach ($products as $product) {
                        $image = $product['image_path'] ? '✓' : '✗';
                        echo "<tr>";
                        echo "<td>{$product['id']}</td>";
                        echo "<td>{$product['name_sv']}</td>";
                        echo "<td>{$product['price']} kr</td>";
                        echo "<td>{$product['category']}</td>";
                        echo "<td>{$image}</td>";
                        echo "<td>{$product['created_at']}</td>";
                        echo "</tr>";
                    }
                    
                    if (empty($products)) {
                        echo "<tr><td colspan='6' style='text-align: center; color: #95A5A6;'>Inga produkter än</td></tr>";
                    }
                } catch (Exception $e) {
                    echo "<tr><td colspan='6' style='color: #E74C3C;'>Error: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <p style="margin-top: 40px; text-align: center; color: #95A5A6;">
            <a href="admin.php" style="color: #3498DB; text-decoration: none;">← Tillbaka till Admin Panel</a>
        </p>
    </div>
</body>
</html>
