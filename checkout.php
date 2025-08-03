<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user'])) {header('Location:index.php');exit;}
$order_id=(int)($_GET['order']??0);
$stmt=$pdo->prepare('SELECT o.*,c.naam as klant FROM orders o JOIN customers c ON c.id=o.customer_id WHERE o.id=?');
$stmt->execute([$order_id]);
$order=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$order){echo 'Order niet gevonden';exit;}
$items=$pdo->prepare('SELECT oi.*,p.naam,p.prijs,p.voorraad FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE order_id=?');
$items->execute([$order_id]);
$items=$items->fetchAll(PDO::FETCH_ASSOC);
if(isset($_POST['betaal'])){
    $pdo->beginTransaction();
    $pdo->prepare('UPDATE orders SET betaald=1 WHERE id=?')->execute([$order_id]);
    foreach($items as $it){
        $pdo->prepare('UPDATE products SET voorraad=voorraad-? WHERE id=?')->execute([$it['hoeveelheid'],$it['product_id']]);
    }
    $pdo->commit();
    echo '<script>window.print();</script>';
    echo '<p>Betaling voltooid. <a href="dashboard.php">Terug</a></p>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Afrekenen</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="manifest" href="manifest.json">
</head>
<body class="p-4">
<h1>Afrekenen voor <?=$order['klant']?></h1>
<form method="post">
    <h3>Totaal: &euro;<?=number_format($order['totaal'],2,',','.')?></h3>
    <button class="btn btn-success" name="betaal">Betaal</button>
    <a class="btn btn-secondary" href="order.php?klant=<?=$order['customer_id']?>">Terug</a>
</form>
<script src="pwa.js"></script>
</body>
</html>
