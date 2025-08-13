<?php
session_start();

$role = $_SESSION['role'];
$name = $_SESSION['name'];
$id = $_SESSION['user_id'];
$willkommen = "Willkommen im Dashboard, $name!";
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css?v=1">
</head>
<body>
<div class="container">
    <h1><?= $willkommen ?>!</h1>
    <div id="role-info">
        <?php if ($role === 'admin'): ?>
            <p>Du bist <strong>Admin</strong> und dein ID ist <?= ($id) ?>.</p>
            <p>Du kannst andere Benutzer verwalten.</p>
            <h3>Benutzer-Verwaltung:</h3>
        <?php elseif ($role === 'user'): ?>
            <p>Du bist <strong>normaler Benutzer</strong> und dein ID ist <?= ($id) ?>.</p>
            <p>Du hast keine Admin Rechte.</p>
        <?php else: ?>
            <p> gefunden.</p>
        <?php endif; ?>
    </div>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                 <a href="benutzerverwaltung.php">👥 Alle Benutzer anzeigen</a>
             <?php endif; ?>
    <form method="post" action="logout.php">
        <button type="submit" class="logout-btn">Abmelden</button>
    </form> 
</div>
</body>
</html>
