<?php
session_start();
require 'includes/db_connect.php';
require 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['product_id'] ?? 0);

    if ($action === 'remove') {
        unset($_SESSION['cart'][$id]);
        header("Location: cart.php");
        exit;
    }

    if ($action === 'clear_cart') {
        unset($_SESSION['cart']);
        $_SESSION['flash'] = "Košík byl vysypán";
        header("Location: cart.php");
        exit;
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {

        if ($action === 'plus') {

            $stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $stock = (int)$stmt->fetchColumn();

            if ($_SESSION['cart'][$id] < $stock) {
                $_SESSION['cart'][$id]++;
            } else {
                $_SESSION['flash'] = "Nelze přidat více kusů – skladový limit";
            }

        } elseif ($action === 'minus') {

            $_SESSION['cart'][$id]--;

            if ($_SESSION['cart'][$id] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }

    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<head>
    <meta charset="UTF-8">
    <title>Košík</title>
</head>
<a href="index.php">
    <button type="button">Zpět do katalogu</button>
</a>
<h1>Košík</h1>

<?php if (isset($_SESSION['flash'])): ?>
    <p style="color:red;">
        <?= e($_SESSION['flash']) ?>
    </p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<?php if (empty($cart)): ?>
    <p>Košík je prázdný.</p>

<?php else: ?>

<table border="1" cellpadding="10">
<tr>
    <th>Produkt</th>
    <th>Cena</th>
    <th>Množství</th>
    <th>Celkem</th>
    <th>Akce</th>
</tr>

<?php foreach ($cart as $id => $qty): ?>

<?php
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();

if (!$p) {
    // produkt byl mezitím smazán
    unset($_SESSION['cart'][$id]);
    continue;
}

$subtotal = $p['price'] * $qty;
$total += $subtotal;
?>
<tr>
    <td><?= e($p['name']) ?></td>
    <td><?= e($p['price']) ?> Kč</td>
    <td>
        <form method="POST" style="display:inline;">
            <input type="hidden" name="product_id" value="<?= $id ?>">
            <input type="hidden" name="action" value="minus">
            <button type="submit">−</button>
        </form>

        <?= $qty ?>

        <form method="POST" style="display:inline;">
            <input type="hidden" name="product_id" value="<?= $id ?>">
            <input type="hidden" name="action" value="plus">
            <button type="submit">+</button>
        </form>
    </td>

    <td><?= $subtotal ?> Kč</td>

    <td>
        <form method="POST" onsubmit="return confirm('Odebrat položku?');">
            <input type="hidden" name="product_id" value="<?= $id ?>">
            <input type="hidden" name="action" value="remove">
            <button type="submit" style="background:red;color:white;">
                X
            </button>
        </form>
    </td>
</tr>

<?php endforeach; ?>

</table>

<h3>Celkem: <?= $total ?> Kč</h3>

<form method="POST" onsubmit="return confirm('Opravdu vysypat košík?');">
    <input type="hidden" name="action" value="clear_cart">
    <button type="submit" style="background:red;color:white;">
        Vysypat košík
    </button>
</form>

<br>

<a href="checkout.php">
    <button>Pokračovat k objednávce</button>
</a>

<?php endif; ?>