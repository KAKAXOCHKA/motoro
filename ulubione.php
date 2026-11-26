<?php
$tytul = 'Ulubione';
require_once 'inc/funkcje.php';
wymagaj_logowania();
require 'inc/navbar.php';
$s = $pdo->prepare("SELECT o.*, m.nazwa AS marka FROM ulubione f
    JOIN ogloszenia o ON o.id = f.ogloszenie_id JOIN marki m ON m.id = o.marka_id
    WHERE f.uzytkownik_id = ? AND o.status = 'aktywne' ORDER BY o.dodano DESC");
$s->execute([$_SESSION['uid']]);
$auta = $s->fetchAll();
$ids = array_column($auta, 'id');
?>
<h3 class="mb-4">Ulubione ogłoszenia</h3>
<?php if (!$auta): ?>
  <div class="empty-box"><i class="bi bi-heart"></i><p>Nie masz jeszcze ulubionych aut. Kliknij serduszko przy ofercie.</p><a href="index.php" class="btn btn-accent">Przeglądaj oferty</a></div>
<?php else: ?>
  <div class="row g-4"><?php foreach ($auta as $a) echo karta_auta($a, $ids); ?></div>
<?php endif; ?>
<?php require 'inc/footer.php'; ?>
