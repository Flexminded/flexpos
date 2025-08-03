<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user'])) {header('Location:index.php');exit;}
$klant_id = (int)($_GET['klant'] ?? 0);
$klant = $pdo->prepare('SELECT * FROM customers WHERE id=?');
$klant->execute([$klant_id]);
$klant = $klant->fetch(PDO::FETCH_ASSOC);
if(!$klant){echo 'Klant niet gevonden';exit;}

// bestaand open order ophalen of nieuw aanmaken
$stmt=$pdo->prepare('SELECT * FROM orders WHERE customer_id=? AND betaald=0');
$stmt->execute([$klant_id]);
$order=$stmt->fetch(PDO::FETCH_ASSOC);
if(!$order){
    $pdo->prepare('INSERT INTO orders (customer_id,user_id) VALUES (?,?)')->execute([$klant_id,$_SESSION['user']['id']]);
    $order=['id'=>$pdo->lastInsertId()];
}
$order_id=$order['id'];

// product toevoegen
if(isset($_POST['product_id'])){
    $pid=(int)$_POST['product_id'];
    $pdo->prepare('INSERT INTO order_items (order_id,product_id,hoeveelheid,prijs) SELECT ?,id,1,prijs FROM products WHERE id=?')->execute([$order_id,$pid]);
}

// totaal updaten
$pdo->prepare('UPDATE orders SET totaal=(SELECT SUM(hoeveelheid*prijs) FROM order_items WHERE order_id=?) WHERE id=?')->execute([$order_id,$order_id]);

$producten=$pdo->query('SELECT p.*,c.naam as categorie FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY c.naam,p.naam')->fetchAll(PDO::FETCH_ASSOC);
$itemstmt=$pdo->prepare('SELECT oi.*,p.naam FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE order_id=?');
$itemstmt->execute([$order_id]);
$items=$itemstmt->fetchAll(PDO::FETCH_ASSOC);
$totaal=$pdo->prepare('SELECT totaal FROM orders WHERE id=?');
$totaal->execute([$order_id]);
$totaal=$totaal->fetchColumn();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Bestelling - <?=$klant['naam']?></title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="manifest" href="manifest.json">
</head>
<body class="p-4">
<h1>Bestelling voor <?=$klant['naam']?></h1>
<div class="row">
<div class="col-md-8">
    <div class="row g-2">
    <?php foreach($producten as $p): ?>
        <div class="col-6 col-lg-3">
            <form method="post">
                <input type='hidden' name='product_id' value='<?=$p['id']?>'>
                <button class="btn btn-outline-secondary w-100" type="submit"><?=$p['naam']?><br>&euro;<?=number_format($p['prijs'],2,',','.')?></button>
            </form>
        </div>
    <?php endforeach; ?>
    </div>
</div>
<div class="col-md-4">
    <h3>Order</h3>
    <ul class="list-group mb-3">
    <?php foreach($items as $it): ?>
        <li class="list-group-item d-flex justify-content-between">
            <span><?=$it['naam']?> x<?=$it['hoeveelheid']?></span>
            <span>&euro;<?=number_format($it['prijs']*$it['hoeveelheid'],2,',','.')?></span>
        </li>
    <?php endforeach; ?>
    </ul>
    <h4>Totaal: &euro;<?=number_format($totaal,2,',','.')?></h4>
    <a class="btn btn-success mt-2" href="checkout.php?order=<?=$order_id?>">Afrekenen</a>
    <a class="btn btn-secondary mt-2" href="dashboard.php">Terug</a>
</div>
</div>
<script src="pwa.js"></script>
</body>
</html>
