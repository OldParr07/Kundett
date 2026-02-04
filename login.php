<?php
include 'config.php';
include 'functions/func.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        
        $result = validateLogin($username, $password);
        
        if ($result['success']) {
            $_SESSION['user_id'] = $result['user']['id'];
            $_SESSION['user_level'] = $result['user']['user_level'];
            $_SESSION['username'] = $result['user']['username'];
            header('Location: index.php');
            exit;
        } else {
            $error = $result['message'];
        }
    } elseif (isset($_POST['register'])) {
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $confirm_password = trim($_POST['confirm_password']);
        
        if (strlen($username) < 3) {
            $error = 'Användarnamn måste vara minst 3 tecken';
        } elseif (strlen($password) < 6) {
            $error = 'Lösenord måste vara minst 6 tecken';
        } elseif ($password !== $confirm_password) {
            $error = 'Lösenorden matchar inte';
        } else {
            $result = createUserAccount($username, $email, $password);
            if ($result['success']) {
                $success = $result['message'];
            } else {
                $error = $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['language']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title><?php echo t('login'); ?> - SmickraUF</title>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    
    <main>
        <div class="form-container" style="max-width: 900px; display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
            
            <!-- Login Form -->
            <div>
                <h3><?php echo t('login'); ?></h3>
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form method="POST" style="padding: 0; box-shadow: none;">
                    <div class="form-group">
                        <label for="username"><?php echo t('login'); ?> / E-post:</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Lösenord:</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary" style="width: 100%;">Logga in</button>
                </form>
            </div>
            
            <!-- Register Form -->
            <div>
                <h3>Registrera konto</h3>
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                <form method="POST" style="padding: 0; box-shadow: none;">
                    <div class="form-group">
                        <label for="reg-username">Användarnamn:</label>
                        <input type="text" id="reg-username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-email">E-post:</label>
                        <input type="email" id="reg-email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-password">Lösenord:</label>
                        <input type="password" id="reg-password" name="password" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-confirm">Bekräfta lösenord:</label>
                        <input type="password" id="reg-confirm" name="confirm_password" required>
                    </div>
                    <button type="submit" name="register" class="btn btn-primary" style="width: 100%;">Registrera</button>
                </form>
            </div>
            
        </div>
    </main>
    
    <?php include 'functions/footer.php'; ?>
</body>
</html>
