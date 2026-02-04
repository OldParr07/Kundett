<?php
// This is a helper script to generate password hashes for admin accounts
// You can use this to create an admin user

// Example: Generate hash for password "admin123"
$password = "admin123";
$hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br><br>";

echo "To create an admin user, run this SQL in phpMyAdmin:<br>";
echo "<code>INSERT INTO users (username, email, password_hash, user_level) VALUES ('admin', 'admin@example.com', '" . addslashes($hash) . "', 100);</code><br><br>";

// Generate a few test hashes
echo "<h3>Test users:</h3>";
echo "Regular user (password: user123):<br>";
$user_hash = password_hash("user123", PASSWORD_BCRYPT, ['cost' => 12]);
echo "<code>INSERT INTO users (username, email, password_hash, user_level) VALUES ('testuser', 'user@example.com', '" . addslashes($user_hash) . "', 10);</code><br><br>";
?>
