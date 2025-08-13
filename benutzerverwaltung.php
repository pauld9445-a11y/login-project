<?php
session_start();
require_once __DIR__ . '/inc/dbconnect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("❌ Keine Berechtigung.");
}

$currentUserId = $_SESSION['user_id'] ?? 0;
$pdo = dbConnect();

// AJAX
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); // ?????
    $stmt = $pdo->prepare("DELETE FROM info WHERE id = :id");
    $stmt->execute(['id' => $id]);
    echo "OK";
    exit;
}

// AJAX
if (isset($_GET['make_admin'])) {
    $id = intval($_GET['make_admin']);
    if ($id == $currentUserId) {
        echo " Du kannst deine eigene Rolle nicht ändern.";
        exit;
    }
    $stmt = $pdo->prepare("UPDATE info SET role = 'admin' WHERE id = :id");
    $stmt->execute(['id' => $id]);
    echo "OK";
    exit;
}

// AJAX
if (isset($_GET['make_user'])) {
    $id = intval($_GET['make_user']);
    if ($id == $currentUserId) {
        echo " Du kannst deine eigene Rolle nicht ändern.";
        exit;
    }
    $stmt = $pdo->prepare("UPDATE info SET role = 'user' WHERE id = :id");
    $stmt->execute(['id' => $id]);
    echo "OK";
    exit;
}


$stmt = $pdo->query("SELECT * FROM info ORDER BY id");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="de">
<head>
    <link rel="stylesheet" href="style.css?v=1">
    <meta charset="UTF-8">
    <title>Benutzerverwaltung</title>
    <script>
        function sendAction(action, id) {
            if (action === 'delete' && !confirm("Wirklich löschen?")) return;
            fetch(`benutzerverwaltung.php?${action}=${id}`)
                .then(response => response.text())
                .then(result => {
                    if (result.trim() === "OK") {
                        location.reload();
                    } else {
                        alert(result);
                    }
                });
        }
    </script>
</head>
<body>
    <div class="page-wrapper">
        <div class="logout-container">
            <a href="logout.php" class="logout-button">🚪 Logout</a>
        </div>

        <h2>Benutzerverwaltung</h2>

        <div class="card">
            <table class="user-table">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Rolle</th>
                    <th>Aktionen</th>
                </tr>
                <?php foreach ($users as $user): ?>
                 <tr>
                         <td><?= htmlspecialchars($user['id']) ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['role']) ?></td>
                     <td>
                         <?php if ($user['id'] === $_SESSION['user_id']): ?>
                                <span>🔒 Eigener Account</span>
                         <?php elseif ($user['id'] === 1): ?>
                             <span>🔒 Admin Account</span>
                         <?php else: ?>
                            <?php if ($user['role'] === 'user'): ?>
                            <a href="#" onclick="sendAction('make_admin', <?= $user['id'] ?>)">🛡 Admin machen</a>
                         <?php else: ?>
                             <a href="#" onclick="sendAction('make_user', <?= $user['id'] ?>)">👤 User machen</a>
                    <?php endif; ?>
                        <a href="#" onclick="sendAction('delete', <?= $user['id'] ?>)">❌ Löschen</a>
                    <?php endif; ?>
                    </td>
                </tr>
                 <?php endforeach; ?>
            </table>
        </div>
    </div>
</body>
</html>
