<?php
include 'config.php';
include 'functions/func.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if (!$order_id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: index.php');
    exit;
}

// Fetch items
$stmt = $pdo->prepare("SELECT oi.*, p.name_sv, p.image_path FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = :id");
$stmt->execute([':id' => $order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html lang="sv">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Orderbekräftelse</title>
    <style>
        .success-box { max-width:900px; margin:40px auto; padding:30px; background:white; border-radius:10px; box-shadow:var(--box-shadow);} 
    </style>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    <main>
        <div class="success-box">
            <h1>✅ Beställning mottagen</h1>
            <p>Ordernummer: <strong>#<?php echo htmlspecialchars($order_id); ?></strong></p>
            <p>Status: <strong><?php echo htmlspecialchars($order['status']); ?></strong></p>
            <h3>Produkter</h3>
            <ul>
            <?php foreach ($items as $it): ?>
                <li><?php echo htmlspecialchars($it['name_sv']); ?> — Antal: <?php echo $it['quantity']; ?></li>
            <?php endforeach; ?>
            </ul>
            <p><a href="index.php" class="btn btn-primary">Tillbaka till butiken</a></p>
        </div>
    </main>
    <?php include 'functions/footer.php'; ?>
</body>
</html>
