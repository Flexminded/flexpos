<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user'])){header('Location:index.php');exit;}
if($_SESSION['user']['rol']!='admin'){echo 'Geen toegang';exit;}
$datum=$_GET['datum']??date('Y-m-d');
$stmt=$pdo->prepare('SELECT * FROM orders WHERE DATE(aangemaakt_at)=?');
$stmt->execute([$datum]);
$orders=$stmt->fetchAll(PDO::FETCH_ASSOC);
$totaal=array_sum(array_column($orders,'totaal'));
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Rapport</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="manifest" href="manifest.json">
</head>
<body class="p-4">
<h1>Rapport <?=$datum?></h1>
<form class="mb-3" method="get">
    <input type="date" name="datum" value="<?=$datum?>">
    <button class="btn btn-primary">Toon</button>
</form>
<table class="table">
<thead><tr><th>ID</th><th>Klant</th><th>Totaal</th></tr></thead>
<tbody>
<?php foreach($orders as $o): ?>
<tr><td><?=$o['id']?></td><td><?=$o['customer_id']?></td><td>&euro;<?=number_format($o['totaal'],2,',','.')?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
<h3>Dag totaal: &euro;<?=number_format($totaal,2,',','.')?></h3>
<script src="pwa.js"></script>
</body>
</html>
