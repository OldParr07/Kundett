<?php
include 'config.php';
include 'functions/func.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['language']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php echo t('user_account'); ?> - SmickraUF</title>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    
    <main>
        <h2><?php echo t('user_account'); ?></h2>
        <p>Välkommen, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
    </main>
    
    <?php include 'functions/footer.php'; ?>
</body>
</html>
