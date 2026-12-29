<?php
session_start();
require 'db_connect.php';
require 'functions.php';

try {
    processOrder(
        $pdo,
        $_SESSION['cart'] ?? [],
        $_POST['name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['address'] ?? ''
    );

    unset($_SESSION['cart']);

    echo "<h2>Objednávka byla úspěšně dokončena</h2>";
    echo "<p>Děkujeme za nákup.</p>";

    echo '<a href="../index.php">
        <button type="button">Zpět do katalogu</button>
      </a>';

} catch (PDOException $e) {
    echo "<p style='color:red'>Došlo k chybě</p>";
    echo '<a href="../cart.php">Zpět do košíku</a>';
} catch (Exception $e) {
    echo "<p style='color:red'>Objednávku nelze dokončit: " . e($e->getMessage()) . "</p>";
    echo '<a href="../cart.php">Zpět do košíku</a>';
}
?>
<head>
    <meta charset="UTF-8">
    <title>Stav objednávky</title>
</head>