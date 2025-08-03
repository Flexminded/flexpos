<?php
session_start();
require 'db.php';
if(!isset($_SESSION['user'])){header('Location:index.php');exit;}
if($_SESSION['user']['rol']!='admin'){echo 'Geen toegang';exit;}

// categorie toevoegen
if(isset($_POST['categorie_toevoegen'])){
    $naam=trim($_POST['cat_naam']);
    if($naam){$pdo->prepare('INSERT INTO categories (naam) VALUES (?)')->execute([$naam]);}
}
// product toevoegen
if(isset($_POST['product_toevoegen'])){
    $pdo->prepare('INSERT INTO products (category_id,naam,prijs,voorraad) VALUES (?,?,?,?)')
        ->execute([$_POST['category_id'],$_POST['naam'],$_POST['prijs'],$_POST['voorraad']]);
}
$cats=$pdo->query('SELECT * FROM categories ORDER BY naam')->fetchAll(PDO::FETCH_ASSOC);
$producten=$pdo->query('SELECT p.*,c.naam as categorie FROM products p LEFT JOIN categories c ON c.id=p.category_id ORDER BY c.naam,p.naam')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Productbeheer</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="manifest" href="manifest.json">
</head>
<body class="p-4">
<h1>Producten</h1>
<a class="btn btn-secondary" href="dashboard.php">Terug</a>
<hr>
<h3>Categorie toevoegen</h3>
<form class="row g-2" method="post">
    <div class="col-auto"><input class="form-control" name="cat_naam" placeholder="Categorie"></div>
    <div class="col-auto"><button class="btn btn-primary" name="categorie_toevoegen">Opslaan</button></div>
</form>
<h3 class="mt-4">Product toevoegen</h3>
<form class="row g-2" method="post">
    <div class="col-md-3"><input class="form-control" name="naam" placeholder="Naam" required></div>
    <div class="col-md-2"><input class="form-control" name="prijs" placeholder="Prijs" required></div>
    <div class="col-md-2"><input class="form-control" name="voorraad" placeholder="Voorraad" required></div>
    <div class="col-md-3">
        <select class="form-select" name="category_id">
            <?php foreach($cats as $c): ?>
            <option value="<?=$c['id']?>"><?=$c['naam']?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary w-100" name="product_toevoegen">Opslaan</button></div>
</form>
<table class="table mt-4">
<thead><tr><th>Naam</th><th>Categorie</th><th>Prijs</th><th>Voorraad</th></tr></thead>
<tbody>
<?php foreach($producten as $p): ?>
<tr><td><?=$p['naam']?></td><td><?=$p['categorie']?></td><td>&euro;<?=number_format($p['prijs'],2,',','.')?></td><td><?=$p['voorraad']?></td></tr>
<?php endforeach; ?>
</tbody>
</table>
<script src="pwa.js"></script>
</body>
</html>
