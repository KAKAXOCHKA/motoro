<?php
$tytul = 'Dodaj ogłoszenie';
require_once 'inc/funkcje.php';
require_once 'inc/auto_walidacja.php';
wymagaj_logowania();

$marki = $pdo->query('SELECT * FROM marki ORDER BY nazwa')->fetchAll();
$bledy = [];
$a = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sprawdz_token();
    $a = waliduj_auto($_POST, $pdo, $bledy);
    $plik = zapisz_zdjecie('zdjecie', $blad_zdj);
    if (!empty($blad_zdj)) $bledy[] = $blad_zdj;

    if (!$bledy) {
        $pdo->prepare('INSERT INTO ogloszenia (sprzedawca_id, marka_id, model, rok, przebieg, cena, paliwo, skrzynia, moc_km, opis, zdjecie)
                       VALUES (?,?,?,?,?,?,?,?,?,?,?)')
            ->execute([$_SESSION['uid'], $a['marka_id'], $a['model'], $a['rok'], $a['przebieg'], $a['cena'],
                       $a['paliwo'], $a['skrzynia'], $a['moc_km'], $a['opis'], $plik]);
        flash('success', 'Ogłoszenie zostało dodane.');
        header('Location: panel.php');
        exit;
    }
}

$tytul_formularza = 'Dodaj nowe ogłoszenie';
$przycisk = 'Opublikuj';
require 'inc/navbar.php';
require 'inc/auto_form.php';
$skrypty = ['js/walidacja.js'];
require 'inc/footer.php';
