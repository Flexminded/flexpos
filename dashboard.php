<?php
session_start();
require 'db.php';
if (!isset($_SESSION['user'])) {header('Location: index.php');exit;}

// nieuwe klant
if(isset($_POST['nieuwe_klant'])){
    $naam=trim($_POST['naam']);
    if($naam){$pdo->prepare('INSERT INTO customers (naam) VALUES (?)')->execute([$naam]);}
}
$klanten=$pdo->query('SELECT * FROM customers ORDER BY naam')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="manifest" href="manifest.json">
</head>
<body class="p-4">
<div class="d-flex justify-content-between mb-3">
    <h1>Klanten</h1>
    <a class="btn btn-secondary" href="logout.php">Uitloggen</a>
</div>
<form class="mb-4" method="post">
    <div class="input-group">
        <input class="form-control" name="naam" placeholder="Nieuwe klantnaam" required>
        <button class="btn btn-primary" name="nieuwe_klant">Toevoegen</button>
    </div>
</form>
<div class="row g-3">
<?php foreach($klanten as $k): ?>
    <div class="col-6 col-md-3">
        <a class="btn btn-outline-primary w-100" href="order.php?klant=<?=$k['id']?>"><?=$k['naam']?></a>
    </div>
<?php endforeach; ?>
</div>
<script src="pwa.js"></script>
</body>
</html>
