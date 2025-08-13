<?php
function dbConnect() {
    $host = 'localhost';
    $db   = 'mylogin';
    $user = 'root';
    $pass = 'root'; 
    $charset = 'utf8';
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        die("Verbindung fehlgeschlagen: " . $e->getMessage());
    }
}
