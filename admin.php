<?php
session_start();
require 'includes/db_connect.php';
require 'includes/functions.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM order_items WHERE product_id = ?");
    $stmt->execute([$id]);

    if ($stmt->fetchColumn() > 0) {
        $_SESSION['admin_flash'] = "Produkt nelze smazat – je součástí objednávky";
    } else {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: admin.php");
    exit;
}

if (isset($_GET['delete_cat'])) {
    $id = (int)$_GET['delete_cat'];

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
    $stmt->execute([$id]);

    if ($stmt->fetchColumn() > 0) {
        $_SESSION['admin_flash'] = "Kategorii nelze smazat – obsahuje produkty";
    } else {
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: admin.php");
    exit;
}

if (isset($_GET['delete_order'])) {
    $id = (int)$_GET['delete_order'];

    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {

    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$_POST['status'], (int)$_POST['order_id']]);

    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cat_name'])) {

    $stmt = $pdo->prepare("
        INSERT INTO categories (name, description)
        VALUES (?, ?)
    ");
    $stmt->execute([$_POST['cat_name'], $_POST['cat_description']]);

    header("Location: admin.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'])) {

    $id = $_POST['id'] ?? null;
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $stock = $_POST['stock_quantity'];
    $category_id = $_POST['category_id'];

    $image_path = null;

    if (!empty($_FILES['image']['name'])) {

        // typ se zjišťuje z obsahu souboru, přípona se odvozuje z typu
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $mime = null;

        if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($_FILES['image']['tmp_name']);
        }

        if ($mime && isset($allowed[$mime]) &&
            $_FILES['image']['size'] < 2 * 1024 * 1024) {

            $targetPath = "uploads/" . uniqid() . "." . $allowed[$mime];

            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $image_path = $targetPath;
            }
        }

        if (!$image_path) {
            $_SESSION['admin_flash'] = "Obrázek nebyl nahrán – povolené jsou JPG, PNG a WebP do 2 MB";
        }
    }

    if ($id) {
        if ($image_path) {
            $stmt = $pdo->prepare("
                UPDATE products 
                SET name=?, price=?, description=?, stock_quantity=?, category_id=?, image_path=?
                WHERE id=?
            ");
            $stmt->execute([$name, $price, $description, $stock, $category_id, $image_path, $id]);
        } else {
            $stmt = $pdo->prepare("
                UPDATE products 
                SET name=?, price=?, description=?, stock_quantity=?, category_id=?
                WHERE id=?
            ");
            $stmt->execute([$name, $price, $description, $stock, $category_id, $id]);
        }

    } else {
        $stmt = $pdo->prepare("
            INSERT INTO products (name, price, description, stock_quantity, category_id, image_path)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$name, $price, $description, $stock, $category_id, $image_path]);
    }
    header("Location: admin.php");
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
$orders = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC")->fetchAll();

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
?>
<head>
    <meta charset="UTF-8">
    <title>ADMIN</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<a href="index.php">
    <button type="button">Zpět do katalogu</button>
</a>
<h1>ADMIN PANEL</h1>
<?php if (isset($_SESSION['admin_flash'])): ?>
    <p style="color:red;"><?= e($_SESSION['admin_flash']) ?></p>
    <?php unset($_SESSION['admin_flash']); ?>
<?php endif; ?>
<hr>
<h2>Kategorie</h2>

<form method="POST">
    <input type="text" name="cat_name" placeholder="Název" required>
    <input type="text" name="cat_description" placeholder="Popis">
    <button>Přidat</button>
</form>

<table border="1" cellpadding="8">
<?php foreach ($categories as $c): ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= e($c['name']) ?></td>
    <td>
        <a href="admin.php?delete_cat=<?= $c['id'] ?>" onclick="return confirm('Smazat?')">X</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
<hr>

<h2><?= $edit ? 'Upravit' : 'Přidat' ?> produkt</h2>

<form method="POST" enctype="multipart/form-data">

    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">
    <input type="text" name="name" placeholder="Název" value="<?= e($edit['name'] ?? '') ?>" required>
    <input type="number" step="0.01" name="price" placeholder="Cena" value="<?= $edit['price'] ?? '' ?>" required>
    <input type="number" name="stock_quantity" placeholder="Sklad" value="<?= $edit['stock_quantity'] ?? '' ?>" required>
    <select name="category_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c['id'] ?>" <?= ($edit['category_id'] ?? null) == $c['id'] ? 'selected' : '' ?>>
                <?= e($c['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <textarea name="description"><?= e($edit['description'] ?? '') ?></textarea>
    <input type="file" name="image">
    <button>
        <?= $edit ? 'Uložit' : 'Přidat' ?>
    </button>
</form>
<hr>


<h2>Produkty</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Název</th>
    <th>Cena</th>
    <th>Sklad</th>
    <th>Akce</th>
</tr>

<?php foreach ($products as $p): ?>
<tr>
    <td><?= $p['id'] ?></td>
    <td><?= e($p['name']) ?></td>
    <td><?= $p['price'] ?> Kč</td>
    <td><?= $p['stock_quantity'] ?></td>
    <td>
        <a href="admin.php?edit=<?= $p['id'] ?>">E</a>
        <a href="admin.php?delete=<?= $p['id'] ?>" onclick="return confirm('Smazat?')">X</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
<hr>

<h2>Objednávky</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Jméno</th>
    <th>Email</th>
    <th>Adresa</th>
    <th>Cena</th>
    <th>Datum</th>
    <th>Status</th>
    <th>Akce</th>
</tr>

<?php foreach ($orders as $o): ?>
<tr>
    <td><?= $o['id'] ?></td>
    <td><?= e($o['customer_name']) ?></td>
    <td><?= e($o['customer_email']) ?></td>
    <td><?= nl2br(e($o['customer_address'])) ?></td>
    <td><?= $o['total_price'] ?> Kč</td>
    <td><?= $o['order_date'] ?></td>

    <td>
        <form method="POST">
            <input type="hidden" name="order_id" value="<?= $o['id'] ?>">

            <select name="status" onchange="this.form.submit()">
                <option value="prijato" <?= $o['status']=='prijato'?'selected':'' ?>>Přijato</option>
                <option value="vyřizuje se" <?= $o['status']=='vyřizuje se'?'selected':'' ?>>Vyřizuje se</option>
                <option value="dokončeno" <?= $o['status']=='dokončeno'?'selected':'' ?>>Dokončeno</option>
            </select>
        </form>
    </td>

    <td>
        <a href="admin.php?delete_order=<?= $o['id'] ?>" onclick="return confirm('Smazat objednávku?')" style="color:red;">X</a>
    </td>
</tr>
<?php endforeach; ?>
</table>