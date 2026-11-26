<?php
require_once 'inc/funkcje.php';
wymagaj_logowania();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: panel.php'); exit; }
sprawdz_token();

$id = (int)($_POST['id'] ?? 0);
$s = $pdo->prepare("SELECT zdjecie FROM ogloszenia WHERE id = ? AND sprzedawca_id = ? AND status = 'aktywne'");
$s->execute([$id, $_SESSION['uid']]);
$o = $s->fetch();

if ($o) {
    $pdo->prepare('DELETE FROM ogloszenia WHERE id = ? AND sprzedawca_id = ?')->execute([$id, $_SESSION['uid']]);
    if ($o['zdjecie'] && is_file(__DIR__ . '/uploads/' . $o['zdjecie'])) unlink(__DIR__ . '/uploads/' . $o['zdjecie']);
    flash('success', 'Ogłoszenie zostało usunięte.');
} else {
    flash('danger', 'Nie można usunąć tego ogłoszenia.');
}
header('Location: panel.php');
exit;
