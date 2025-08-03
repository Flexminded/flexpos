<?php
// Eenvoudige installatiescript
if (file_exists('config.php')) {
    echo "<p>Systeem is al geïnstalleerd.</p>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = $_POST['host'];
    $db   = $_POST['db'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    $config = "<?php\nreturn ['host'=>'$host','db'=>'$db','user'=>'$user','pass'=>'$pass','charset'=>'utf8mb4'];\n" . "?>";
    file_put_contents('config.php', $config);

    try {
        $dsn = "mysql:host=$host";
        $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$db`");
        $schema = file_get_contents('schema.sql');
        $pdo->exec($schema);
        echo "<p>Installatie voltooid. Verwijder install.php voor veiligheid.</p>";
    } catch (Exception $e) {
        echo "<p>Fout: " . $e->getMessage() . "</p>";
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Installatie</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-5">
<h1>FlexPOS Installatie</h1>
<form method="post">
    <div class="mb-3"><label class="form-label">Host<input class="form-control" name="host" value="localhost"></label></div>
    <div class="mb-3"><label class="form-label">Database<input class="form-control" name="db" value="flexpos"></label></div>
    <div class="mb-3"><label class="form-label">Gebruiker<input class="form-control" name="user" value="root"></label></div>
    <div class="mb-3"><label class="form-label">Wachtwoord<input type="password" class="form-control" name="pass"></label></div>
    <button class="btn btn-primary" type="submit">Installeer</button>
</form>
</body>
</html>
