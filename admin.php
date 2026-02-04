<?php
include 'config.php';
include 'functions/func.php';

// Check if user is admin
if (!isAdmin()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

// Handle product creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'create_product') {
        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
            $image_path = uploadProductImage($_FILES['image']);
        }
        
        $data = [
            'name_sv' => $_POST['name_sv'],
            'name_en' => $_POST['name_en'],
            'desc_sv' => $_POST['desc_sv'],
            'desc_en' => $_POST['desc_en'],
            'price' => $_POST['price'],
            'category' => $_POST['category'],
            'image_path' => $image_path
        ];
        
        if (createProduct($data)) {
            $success = 'Produkt skapad framgångsrikt!';
        } else {
            $error = 'Ett fel uppstod när produkten skulle skapas';
        }
    }
    
    elseif ($_POST['action'] === 'update_product') {
        $product_id = $_POST['product_id'];
        $product = getProductById($product_id);
        $image_path = $product['image_path'];
        
        if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
            $image_path = uploadProductImage($_FILES['image']);
        }
        
        $data = [
            'name_sv' => $_POST['name_sv'],
            'name_en' => $_POST['name_en'],
            'desc_sv' => $_POST['desc_sv'],
            'desc_en' => $_POST['desc_en'],
            'price' => $_POST['price'],
            'category' => $_POST['category'],
            'image_path' => $image_path
        ];
        
        if (updateProduct($product_id, $data)) {
            $success = 'Produkt uppdaterad framgångsrikt!';
        } else {
            $error = 'Ett fel uppstod när produkten skulle uppdateras';
        }
    }
    
    elseif ($_POST['action'] === 'delete_product') {
        if (deleteProduct($_POST['product_id'])) {
            $success = 'Produkt borttagen framgångsrikt!';
        } else {
            $error = 'Ett fel uppstod när produkten skulle tas bort';
        }
    }
    
    elseif ($_POST['action'] === 'update_customer_service') {
        if (updateCustomerServiceContent($_POST['content_sv'], $_POST['content_en'])) {
            $success = 'Kundtjänst uppdaterad framgångsrikt!';
        } else {
            $error = 'Ett fel uppstod när kundtjänsten skulle uppdateras';
        }
    }
}

// Determine which section to show
$section = isset($_GET['section']) ? $_GET['section'] : 'products';
$edit_product = null;
if ($section === 'edit' && isset($_GET['id'])) {
    $edit_product = getProductById($_GET['id']);
    if (!$edit_product) {
        header('Location: admin.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?php echo $_SESSION['language']; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Admin Panel - SmickraUF</title>
    <style>
        .admin-nav {
            background: linear-gradient(135deg, #9B59B6, #E75480);
            padding: 20px;
            margin: 0 -20px 20px -20px;
            border-radius: 15px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .admin-nav a {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .admin-nav a:hover,
        .admin-nav a.active {
            background: white;
            color: #9B59B6;
        }
    </style>
</head>
<body>
    <?php include 'functions/header.php'; ?>
    <?php include 'functions/navbar.php'; ?>
    
    <main class="admin-container">
        <h2>Admin Panel</h2>
        
        <div class="admin-nav">
            <a href="admin.php?section=products" class="<?php echo $section === 'products' ? 'active' : ''; ?>">Produkter</a>
            <a href="admin.php?section=add" class="<?php echo $section === 'add' ? 'active' : ''; ?>">Ny produkt</a>
            <a href="beställningar.php">Beställningar</a>
            <a href="admin.php?section=customer_service" class="<?php echo $section === 'customer_service' ? 'active' : ''; ?>">Kundtjänst</a>
            <a href="index.php">Tillbaka till webshop</a>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if ($section === 'products'): ?>
            <h3>Hantera produkter</h3>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Namn (SV)</th>
                        <th>Namn (EN)</th>
                        <th>Pris</th>
                        <th>Kategori</th>
                        <th>Åtgärder</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $products = getProducts();
                    foreach ($products as $product):
                    ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo htmlspecialchars($product['name_sv']); ?></td>
                        <td><?php echo htmlspecialchars($product['name_en']); ?></td>
                        <td><?php echo formatPrice($product['price']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="admin.php?section=edit&id=<?php echo $product['id']; ?>" class="btn btn-secondary">Redigera</a>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="delete_product">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Är du säker?');">Radera</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        
        <?php elseif ($section === 'add' || $section === 'edit'): ?>
            <h3><?php echo $section === 'add' ? 'Skapa ny produkt' : 'Redigera produkt'; ?></h3>
            <form method="POST" enctype="multipart/form-data" class="form-container">
                <input type="hidden" name="action" value="<?php echo $section === 'add' ? 'create_product' : 'update_product'; ?>">
                <?php if ($section === 'edit'): ?>
                    <input type="hidden" name="product_id" value="<?php echo $edit_product['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="name_sv">Namn (Svenska):</label>
                    <input type="text" id="name_sv" name="name_sv" value="<?php echo $edit_product ? htmlspecialchars($edit_product['name_sv']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="name_en">Namn (Engelska):</label>
                    <input type="text" id="name_en" name="name_en" value="<?php echo $edit_product ? htmlspecialchars($edit_product['name_en']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="desc_sv">Beskrivning (Svenska):</label>
                    <textarea id="desc_sv" name="desc_sv" required><?php echo $edit_product ? htmlspecialchars($edit_product['description_sv']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="desc_en">Beskrivning (Engelska):</label>
                    <textarea id="desc_en" name="desc_en" required><?php echo $edit_product ? htmlspecialchars($edit_product['description_en']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="price">Pris (SEK):</label>
                    <input type="number" id="price" name="price" step="0.01" value="<?php echo $edit_product ? htmlspecialchars($edit_product['price']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category">Kategori:</label>
                    <select id="category" name="category" required>
                        <option value="">Välj kategori</option>
                        <option value="earings" <?php echo ($edit_product && $edit_product['category'] === 'earings') ? 'selected' : ''; ?>>Örhängen</option>
                        <option value="bracelet" <?php echo ($edit_product && $edit_product['category'] === 'bracelet') ? 'selected' : ''; ?>>Armband</option>
                        <option value="necklace" <?php echo ($edit_product && $edit_product['category'] === 'necklace') ? 'selected' : ''; ?>>Halsband</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="image">Produktbild:</label>
                    <input type="file" id="image" name="image" accept="image/*">
                    <?php if ($edit_product && $edit_product['image_path']): ?>
                        <p style="font-size: 0.9rem; color: #7F8C8D;">Nuvarande bild: <?php echo htmlspecialchars($edit_product['image_path']); ?></p>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <?php echo $section === 'add' ? 'Skapa produkt' : 'Uppdatera produkt'; ?>
                </button>
            </form>
        
        <?php elseif ($section === 'customer_service'): ?>
            <h3>Redigera Kundtjänst</h3>
            <form method="POST" class="form-container">
                <input type="hidden" name="action" value="update_customer_service">
                
                <div class="form-group">
                    <label for="content_sv">Innehåll (Svenska):</label>
                    <textarea id="content_sv" name="content_sv"><?php echo htmlspecialchars(getCustomerServiceContent('sv')); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="content_en">Innehåll (Engelska):</label>
                    <textarea id="content_en" name="content_en"><?php echo htmlspecialchars(getCustomerServiceContent('en')); ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Uppdatera kundtjänst</button>
            </form>
        
        <?php endif; ?>
    </main>
    
    <?php include 'functions/footer.php'; ?>
</body>
</html>
