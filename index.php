<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require 'includes/db_connect.php';
require 'includes/functions.php';

$search = $_GET['q'] ?? '';
$order = $_GET['order'] ?? 'name_asc';
$order_sql = "name ASC";

switch ($order) {
    case 'price_asc':
        $order_sql = "price ASC";
        break;
    case 'price_desc':
        $order_sql = "price DESC";
        break;
    case 'name_desc':
        $order_sql = "name DESC";
        break;
}

$sql = "SELECT * FROM products WHERE name LIKE ? ORDER BY $order_sql";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$search%"]);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <title>Katalog</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a href="cart.php">
    <button>Košík (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)</button>
</a>
<h1>Katalog produktů</h1>

<form method="GET">
    <input type="text" name="q" placeholder="Hledat..."
           value="<?= e($_GET['q'] ?? '') ?>">
    <button type="submit">Hledat</button>
    <br><br>
    <select name="order" onchange="this.form.submit()">

        <option value="name_asc" <?= ($_GET['order'] ?? '') === 'name_asc' ? 'selected' : '' ?>>
            Název A-Z
        </option>

        <option value="name_desc" <?= ($_GET['order'] ?? '') === 'name_desc' ? 'selected' : '' ?>>
            Název Z-A
        </option>

        <option value="price_asc" <?= ($_GET['order'] ?? '') === 'price_asc' ? 'selected' : '' ?>>
            Cena ↑
        </option>

        <option value="price_desc" <?= ($_GET['order'] ?? '') === 'price_desc' ? 'selected' : '' ?>>
            Cena ↓
        </option>
    </select>
</form>
<hr>
<div class="products">

<?php if (empty($products)): ?>
    <p>Žádné produkty pro výraz "<strong><?= e($search) ?></strong>"</p>

<?php else: ?>
    <?php foreach ($products as $p): ?>
        <div class="product">

            <h3><?= e($p['name']) ?></h3>

            <?php if ($p['image_path']): ?>
                <img src="<?= e($p['image_path']) ?>" width="150">
            <?php endif; ?>

            <p><?= e($p['description']) ?></p>
            <strong><?= e($p['price']) ?> Kč</strong>

            <br><br>

            <?php if ($p['stock_quantity'] > 0): ?>
                <form method="POST" action="includes/cart_add.php">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <button type="submit">Koupit</button>
                </form>
            <?php else: ?>
                <button disabled>Není skladem</button>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>

<?php endif; ?>

</div>

</body>
</html>