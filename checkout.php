<?php
session_start();
require 'includes/functions.php';
?>
<head>
    <meta charset="UTF-8">
    <title>checkout</title>
</head>
<h1>Objednávka</h1>

<form method="POST" action="includes/order_process.php">

    <label>Jméno:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Adresa:</label><br>
    <textarea name="address" required></textarea><br><br>

    <button type="submit">Odeslat objednávku</button>

</form>