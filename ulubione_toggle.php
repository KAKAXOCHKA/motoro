<?php
require_once 'inc/funkcje.php';
header('Content-Type: application/json');

if (!zalogowany() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    echo json_encode(['ok' => false]);
    exit;
}
sprawdz_token();
$id = (int)($_POST['id'] ?? 0);

$s = $pdo->prepare("SELECT id FROM ogloszenia WHERE id = ? AND status = 'aktywne'");
$s->execute([$id]);
if (!$s->fetch()) { echo json_encode(['ok' => false]); exit; }

$s = $pdo->prepare('SELECT 1 FROM ulubione WHERE uzytkownik_id = ? AND ogloszenie_id = ?');
$s->execute([$_SESSION['uid'], $id]);
if ($s->fetch()) {
    $pdo->prepare('DELETE FROM ulubione WHERE uzytkownik_id = ? AND ogloszenie_id = ?')->execute([$_SESSION['uid'], $id]);
    echo json_encode(['ok' => true, 'ulubione' => false]);
} else {
    $pdo->prepare('INSERT INTO ulubione (uzytkownik_id, ogloszenie_id) VALUES (?,?)')->execute([$_SESSION['uid'], $id]);
    echo json_encode(['ok' => true, 'ulubione' => true]);
}
