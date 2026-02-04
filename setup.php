<?php
/**
 * SmickraUF Webbshop - Installation Guide
 * 
 * STEP 1: Database Setup
 * STEP 2: Create Admin User
 * STEP 3: Start Using
 */
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmickraUF Installation Guide</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, sans-serif;
            background: linear-gradient(135deg, #9B59B6, #E75480);
            color: #2C3E50;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        h1 {
            color: #9B59B6;
            margin-bottom: 30px;
            text-align: center;
        }
        h2 {
            color: #E75480;
            margin: 30px 0 15px 0;
            border-bottom: 2px solid #E75480;
            padding-bottom: 10px;
        }
        .step {
            margin: 20px 0;
            padding: 20px;
            background: #F3E5F5;
            border-left: 4px solid #9B59B6;
            border-radius: 8px;
        }
        .step-number {
            display: inline-block;
            background: #9B59B6;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            text-align: center;
            line-height: 30px;
            font-weight: bold;
            margin-right: 10px;
        }
        code {
            background: #E0E0E0;
            padding: 2px 6px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
        }
        .code-block {
            background: #2C3E50;
            color: #ECF0F1;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            margin: 10px 0;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #9B59B6, #E75480);
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s ease;
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        .success {
            background: #D4EDDA;
            border: 2px solid #28A745;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .warning {
            background: #FFF3CD;
            border: 2px solid #FFC107;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        ul {
            margin-left: 20px;
            line-height: 1.8;
        }
        li {
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎀 SmickraUF Webbshop Installation</h1>
        
        <div class="step">
            <h2><span class="step-number">1</span>Skapa Database</h2>
            <p>Klicka på länken nedan för att automatiskt skapa databasen och tabellerna:</p>
            <a href="db_setup.php" class="btn">Kör DB Setup</a>
            <p style="margin-top: 15px; font-size: 0.9rem; color: #666;">
                ℹ️ Om du får ett felmeddelande, kontrollera att MySQL körs i XAMPP
            </p>
        </div>
        
        <div class="step">
            <h2><span class="step-number">2</span>Skapa Admin-konto</h2>
            <p>Du behöver ett admin-konto för att hantera produkter. Gör något av följande:</p>
            
            <h3 style="margin-top: 15px; color: #9B59B6;">Alternativ A: Automatiskt (rekommenderas)</h3>
            <ol>
                <li>Öppna <code>password_generator.php</code></li>
                <li>Kopiera SQL-koden för admin-användaren</li>
                <li>Öppna phpMyAdmin → Välj databas <code>kundett_shop</code></li>
                <li>Gå till fliken "SQL"</li>
                <li>Klistra in koden och kör den</li>
            </ol>
            
            <h3 style="margin-top: 15px; color: #9B59B6;">Alternativ B: Manuellt via phpMyAdmin</h3>
            <ol>
                <li>Öppna phpMyAdmin</li>
                <li>Välj databas: <code>kundett_shop</code></li>
                <li>Öppna tabellen <code>users</code></li>
                <li>Klicka "Lägg till"</li>
                <li>Fyll i:
                    <ul style="margin-top: 10px;">
                        <li><code>username</code>: admin</li>
                        <li><code>email</code>: admin@example.com</li>
                        <li><code>password_hash</code>: 
                            <div class="code-block" style="margin-top: 5px;">$2y$12$eImiTXuWVxfaHNYY0NyUCeHSUGZ0OLu0nSCYW.Ey8DjV8jBiC0pBi</div>
                            (detta är hash för lösenord "admin123")
                        </li>
                        <li><code>user_level</code>: 100</li>
                    </ul>
                </li>
                <li>Klicka "Spara"</li>
            </ol>
            
            <div class="warning">
                ⚠️ <strong>VIKTIGT:</strong> Ändra lösenordet från "admin123" till något säkert!<br>
                Du kan ändra det efter att du loggat in genom att uppdatera databasen.
            </div>
        </div>
        
        <div class="step">
            <h2><span class="step-number">3</span>Börja Använda Webshopen</h2>
            <p>Du är nu redo att använda webshopen!</p>
            <ol>
                <li>Gå till webbshopens hemsida</li>
                <li>Klicka "Logga in" i navbaren</li>
                <li>Logga in med username: <code>admin</code> och password: <code>admin123</code></li>
                <li>Du kommer nu se en "Admin"-länk i navbaren</li>
                <li>Gå till Admin-panelen och skapa dina första produkter!</li>
            </ol>
            <a href="index.php" class="btn">Gå till Webbshopen</a>
        </div>
        
        <h2>🎯 Nästa Steg</h2>
        <div class="step">
            <ul>
                <li>✅ Skapa produkter via Admin-panelen</li>
                <li>✅ Lägg till produktbilder</li>
                <li>✅ Redigera kundtjänstinnehål</li>
                <li>✅ Uppdatera "Om" och "Kundtjänst" sidorna</li>
                <li>🔜 Implementera betalningsmetoder (Swish)</li>
                <li>🔜 Implementera shoppingvagn</li>
            </ul>
        </div>
        
        <h2>📁 Användbara Länkar</h2>
        <div class="step">
            <ul>
                <li><a href="index.php" style="color: #9B59B6; text-decoration: none; font-weight: 600;">Webbshop Hemsida</a></li>
                <li><a href="login.php" style="color: #9B59B6; text-decoration: none; font-weight: 600;">Logga In</a></li>
                <li><a href="admin.php" style="color: #9B59B6; text-decoration: none; font-weight: 600;">Admin Panel</a></li>
                <li><a href="http://localhost/phpmyadmin/" style="color: #9B59B6; text-decoration: none; font-weight: 600;">phpMyAdmin</a></li>
            </ul>
        </div>
        
        <div class="success">
            ✅ <strong>Lycka till!</strong> Din SmickraUF webbshop är nu redo att användas.
        </div>
    </div>
</body>
</html>
