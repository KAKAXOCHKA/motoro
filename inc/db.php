<?php
$host = 'localhost';
$baza = 'motoro';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$baza;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Nie można połączyć się z bazą danych. Sprawdź inc/db.php i czy zaimportowałeś motoro.sql.');
}
