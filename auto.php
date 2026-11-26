<?php
require 'inc/navbar.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare("SELECT o.*, m.nazwa AS marka, u.imie AS sprzedawca, u.telefon FROM ogloszenia o
    JOIN marki m ON m.id = o.marka_id JOIN uzytkownicy u ON u.id = o.sprzedawca_id WHERE o.id = ?");
$st->execute([$id]);
$a = $st->fetch();
$tytul = $a ? $a['marka'] . ' ' . $a['model'] : 'Nie znaleziono';

if (!$a || ($a['status'] === 'sprzedane' && (!zalogowany() || $a['sprzedawca_id'] != $_SESSION['uid']))):
?>
  <div class="empty-box"><i class="bi bi-tag"></i><h4>To ogłoszenie nie jest już dostępne</h4><p>Auto zostało sprzedane lub ogłoszenie nie istnieje.</p><a href="index.php" class="btn btn-accent">Wróć do ofert</a></div>
<?php
  require 'inc/footer.php'; exit;
endif;

$moje = zalogowany() && $a['sprzedawca_id'] == $_SESSION['uid'];
?>
<a href="index.php" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Wszystkie oferty</a>
<div class="row g-4 mt-1">
  <div class="col-lg-7">
    <div class="detail-img">
      <?php if ($a['zdjecie']): ?>
        <img src="uploads/<?= e($a['zdjecie']) ?>" alt="<?= e($a['marka'] . ' ' . $a['model']) ?>">
      <?php else: ?>
        <div class="car-placeholder big"><i class="bi bi-car-front-fill"></i><span><?= e($a['marka']) ?></span></div>
      <?php endif; ?>
      <?php if ($a['status'] === 'sprzedane'): ?><div class="sold-ribbon">SPRZEDANE</div><?php endif; ?>
    </div>
    <div class="box mt-4">
      <h5>Opis</h5>
      <p class="mb-0"><?= nl2br(e($a['opis'] ?: 'Sprzedawca nie dodał opisu.')) ?></p>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="box sticky-box">
      <h2 class="mb-1"><?= e($a['marka'] . ' ' . $a['model']) ?></h2>
      <div class="detail-price"><?= cena($a['cena']) ?></div>
      <div class="spec-grid">
        <div><small>Rok</small><strong><?= (int)$a['rok'] ?></strong></div>
        <div><small>Przebieg</small><strong><?= number_format($a['przebieg'], 0, ',', ' ') ?> km</strong></div>
        <div><small>Paliwo</small><strong><?= e($a['paliwo']) ?></strong></div>
        <div><small>Skrzynia</small><strong><?= e($a['skrzynia']) ?></strong></div>
        <div><small>Moc</small><strong><?= $a['moc_km'] ? (int)$a['moc_km'] . ' KM' : '-' ?></strong></div>
        <div><small>Sprzedawca</small><strong><?= e($a['sprzedawca']) ?></strong></div>
      </div>
      <div class="contact-box mt-3">
        <div class="d-flex align-items-center gap-3">
          <div class="contact-ico"><i class="bi bi-telephone-fill"></i></div>
          <div class="flex-grow-1">
            <small class="text-muted d-block">Kontakt do sprzedawcy: <?= e($a['sprzedawca']) ?></small>
            <?php if (!$a['telefon']): ?>
              <strong class="text-muted">Sprzedawca nie podał numeru</strong>
            <?php elseif (zalogowany()): ?>
              <?php $maska = substr(preg_replace('/\s+/', '', $a['telefon']), 0, 3) . ' *** ***'; ?>
              <strong class="numer-tel" data-numer="<?= e($a['telefon']) ?>"><?= e($maska) ?></strong>
            <?php else: ?>
              <strong><a href="login.php">Zaloguj się, aby zobaczyć numer</a></strong>
            <?php endif; ?>
          </div>
          <?php if ($a['telefon'] && zalogowany()): ?>
            <button type="button" class="btn btn-sm btn-outline-dark pokaz-numer">Pokaż numer</button>
          <?php endif; ?>
        </div>
      </div>
      <?php if ($moje): ?>
        <div class="alert alert-info mt-3 mb-2">To jest Twoje ogłoszenie.</div>
        <?php if ($a['status'] === 'aktywne'): ?>
        <a href="edytuj.php?id=<?= $a['id'] ?>" class="btn btn-dark w-100"><i class="bi bi-pencil"></i> Edytuj ogłoszenie</a>
        <?php endif; ?>
      <?php else: ?>
        <a href="kup.php?id=<?= $a['id'] ?>" class="btn btn-accent btn-lg w-100 mt-3"><i class="bi bi-lock-fill"></i> Kup teraz</a>
        <p class="small text-muted text-center mt-2 mb-0">Bezpieczna płatność online (symulacja)</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php require 'inc/footer.php'; ?>
