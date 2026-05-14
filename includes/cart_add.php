<?php
session_start();
require 'db_connect.php';
$id = (int)$_POST['product_id'];
$stmt = $pdo->prepare("SELECT stock_quantity FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: ../index.php");
    exit;
}

$stock = (int)$product['stock_quantity'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$current = $_SESSION['cart'][$id] ?? 0;

if ($current >= $stock) {
    header("Location: ../index.php?error=stock_limit");
    exit;
}

$_SESSION['cart'][$id] = $current + 1;

header("Location: ../index.php?success=added");
exit;