<?php
$tytul = 'Edytuj ogłoszenie';
require_once 'inc/funkcje.php';
require_once 'inc/auto_walidacja.php';
wymagaj_logowania();

$id = (int)($_GET['id'] ?? 0);
$s = $pdo->prepare("SELECT * FROM ogloszenia WHERE id = ? AND sprzedawca_id = ? AND status = 'aktywne'");
$s->execute([$id, $_SESSION['uid']]);
$stare = $s->fetch();
if (!$stare) {
    flash('danger', 'Nie znaleziono ogłoszenia lub nie masz do niego dostępu.');
    header('Location: panel.php');
    exit;
}

$marki = $pdo->query('SELECT * FROM marki ORDER BY nazwa')->fetchAll();
$bledy = [];
$a = $stare;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sprawdz_token();
    $a = waliduj_auto($_POST, $pdo, $bledy);
    $a['zdjecie'] = $stare['zdjecie'];
    $plik = zapisz_zdjecie('zdjecie', $blad_zdj);
    if (!empty($blad_zdj)) $bledy[] = $blad_zdj;

    if (!$bledy) {
        $nowe = $plik ?: $stare['zdjecie'];
        $pdo->prepare('UPDATE ogloszenia SET marka_id=?, model=?, rok=?, przebieg=?, cena=?, paliwo=?, skrzynia=?, moc_km=?, opis=?, zdjecie=?
                       WHERE id = ? AND sprzedawca_id = ?')
            ->execute([$a['marka_id'], $a['model'], $a['rok'], $a['przebieg'], $a['cena'], $a['paliwo'],
                       $a['skrzynia'], $a['moc_km'], $a['opis'], $nowe, $id, $_SESSION['uid']]);
        if ($plik && $stare['zdjecie'] && is_file(__DIR__ . '/uploads/' . $stare['zdjecie'])) {
            unlink(__DIR__ . '/uploads/' . $stare['zdjecie']);
        }
        flash('success', 'Zmiany zostały zapisane.');
        header('Location: panel.php');
        exit;
    }
}

$tytul_formularza = 'Edytuj ogłoszenie';
$przycisk = 'Zapisz zmiany';
require 'inc/navbar.php';
require 'inc/auto_form.php';
$skrypty = ['js/walidacja.js'];
require 'inc/footer.php';
