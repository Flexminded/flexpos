<?php
session_start();
if (file_exists('config.php')) {
    require 'db.php';
} else {
    header('Location: install.php');
    exit;
}

if (isset($_POST['naam'], $_POST['wachtwoord'])) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE naam=?');
    $stmt->execute([$_POST['naam']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($_POST['wachtwoord'], $user['wachtwoord'])) {
        $_SESSION['user'] = ['id'=>$user['id'],'naam'=>$user['naam'],'rol'=>$user['rol']];
        header('Location: dashboard.php');
        exit;
    }
    $fout = 'Ongeldige inloggegevens';
}
?>
<!DOCTYPE html>
<html lang="nl" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
    <link rel="manifest" href="manifest.json">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script>
    function toggleTheme(){
        const html=document.documentElement;
        const theme=html.getAttribute('data-bs-theme')==='light'?'dark':'light';
        html.setAttribute('data-bs-theme',theme);
        localStorage.setItem('theme',theme);
    }
    window.onload=function(){
        const t=localStorage.getItem('theme');
        if(t) document.documentElement.setAttribute('data-bs-theme',t);
    }
    </script>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">
<div class="card p-4 shadow" style="min-width:300px;">
    <h2 class="mb-3">FlexPOS</h2>
    <?php if(isset($fout)) echo '<div class="alert alert-danger">'.$fout.'</div>'; ?>
    <form method="post">
        <div class="mb-3"><input class="form-control" name="naam" placeholder="Naam"></div>
        <div class="mb-3"><input type="password" class="form-control" name="wachtwoord" placeholder="Wachtwoord"></div>
        <button class="btn btn-primary w-100" type="submit">Inloggen</button>
    </form>
    <button class="btn btn-link mt-2" onclick="toggleTheme()">Thema wisselen</button>
</div>
<script src="pwa.js"></script>
</body>
</html>
