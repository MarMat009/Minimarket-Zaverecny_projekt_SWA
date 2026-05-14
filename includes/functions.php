<?php
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
function processOrder($pdo, $cart, $name, $email, $address) {

    if (empty($cart)) {
        throw new Exception("Košík je prázdný");
    }

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$address) {
        throw new Exception("Neplatná data");
    }

    // výpočet ceny + kontrola skladu
    $total = 0;
    foreach ($cart as $id => $qty) {
        $stmt = $pdo->prepare("SELECT price, stock_quantity FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $p = $stmt->fetch();

        if (!$p) {
            throw new Exception("Produkt neexistuje");
        }

        if ($qty > $p['stock_quantity']) {
            throw new Exception("Nedostatek na skladě");
        }

        $total += $p['price'] * $qty;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("
            INSERT INTO orders (customer_name, customer_email, total_price, status)
            VALUES (?, ?, ?, 'prijato')
        ");
        $stmt->execute([$name, $email, $total]);
        $order_id = $pdo->lastInsertId();

        foreach ($cart as $id => $qty) {
            $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $p = $stmt->fetch();
            $stmt = $pdo->prepare("
                INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$order_id, $id, $qty, $p['price']]);
            $stmt = $pdo->prepare("
                UPDATE products 
                SET stock_quantity = stock_quantity - ? 
                WHERE id = ?
            ");
            $stmt->execute([$qty, $id]);
        }

        $pdo->commit();
        return true;

    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}
?>