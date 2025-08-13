<?php
session_start();
require_once 'dbconnect.php';
include("functions.php");

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $name = $_GET['username'] ?? '';
    $password = $_GET['password'] ?? '';

    $pdo = dbConnect();
    $stmt = $pdo->prepare("SELECT * FROM info WHERE LOWER(name) = LOWER(:name)"); 
    $stmt->execute(['name' => $name]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user !== false && $user['password'] === $password) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        echo $user['role'];
        exit; 
    } else {
        echo "Falscher Benutzername oder Passwort.";
        exit;
    }
}
?>
