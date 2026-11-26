<?php
$tytul = 'Płatność';
require_once 'inc/funkcje.php';
wymagaj_logowania();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$s = $pdo->prepare("SELECT o.*, m.nazwa AS marka, u.imie AS sprzedawca FROM ogloszenia o
    JOIN marki m ON m.id = o.marka_id JOIN uzytkownicy u ON u.id = o.sprzedawca_id WHERE o.id = ?");
$s->execute([$id]);
$a = $s->fetch();

if (!$a || $a['status'] !== 'aktywne') {
    flash('warning', 'To auto zostało już sprzedane albo ogłoszenie nie istnieje.');
    header('Location: index.php');
    exit;
}
if ($a['sprzedawca_id'] == $_SESSION['uid']) {
    flash('warning', 'Nie możesz kupić własnego auta.');
    header('Location: auto.php?id=' . $id);
    exit;
}

$bledy = [];
$oplacono = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sprawdz_token();
    $wlasciciel = trim($_POST['wlasciciel'] ?? '');
    $numer = preg_replace('/\s+/', '', $_POST['numer'] ?? '');
    $waznosc = trim($_POST['waznosc'] ?? '');
    $cvv = trim($_POST['cvv'] ?? '');

    if (mb_strlen($wlasciciel) < 3) $bledy[] = 'Podaj imię i nazwisko z karty.';
    if (!preg_match('/^\d{16}$/', $numer)) $bledy[] = 'Numer karty musi mieć 16 cyfr.';
    if (!preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $waznosc)) $bledy[] = 'Data ważności w formacie MM/RR.';
    if (!preg_match('/^\d{3}$/', $cvv)) $bledy[] = 'CVV musi mieć 3 cyfry.';

    if (!$bledy) {
        try {
            $pdo->beginTransaction();
            $u = $pdo->prepare("UPDATE ogloszenia SET status='sprzedane', sprzedawca_widzial=0 WHERE id = ? AND status='aktywne'");
            $u->execute([$id]);
            if ($u->rowCount() !== 1) throw new Exception('sprzedane');
            $pdo->prepare('INSERT INTO zamowienia (ogloszenie_id, kupujacy_id, kwota) VALUES (?,?,?)')
                ->execute([$id, $_SESSION['uid'], $a['cena']]);
            $pdo->prepare('DELETE FROM ulubione WHERE ogloszenie_id = ?')->execute([$id]);
            $pdo->commit();
            $oplacono = true;
        } catch (Exception $ex) {
            $pdo->rollBack();
            flash('danger', 'Ktoś był szybszy, to auto zostało właśnie sprzedane.');
            header('Location: index.php');
            exit;
        }
    }
}
require 'inc/navbar.php';
?>
<?php if ($oplacono): ?>
  <div class="success-box">
    <div class="check-anim"><i class="bi bi-check-lg"></i></div>
    <h2>Opłacono!</h2>
    <p class="lead mb-1">Gratulacje, kupiłeś <strong><?= e($a['marka'] . ' ' . $a['model']) ?></strong>.</p>
    <p class="text-muted">Kwota: <strong><?= cena($a['cena']) ?></strong>. Sprzedawca (<?= e($a['sprzedawca']) ?>) został o tym poinformowany, a ogłoszenie zniknęło z listy ofert.</p>
    <div class="d-flex gap-2 justify-content-center">
      <a href="panel.php#zakupy" class="btn btn-accent">Moje zakupy</a>
      <a href="index.php" class="btn btn-outline-dark">Wróć do ofert</a>
    </div>
  </div>
<?php else: ?>
<div class="row g-4 justify-content-center">
  <div class="col-lg-5 order-lg-2">
    <div class="box">
      <h5 class="mb-3">Podsumowanie</h5>
      <h4><?= e($a['marka'] . ' ' . $a['model']) ?></h4>
      <p class="text-muted"><?= (int)$a['rok'] ?> &middot; <?= number_format($a['przebieg'], 0, ',', ' ') ?> km &middot; <?= e($a['paliwo']) ?></p>
      <hr>
      <div class="d-flex justify-content-between fs-5"><span>Do zapłaty</span><strong><?= cena($a['cena']) ?></strong></div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="box">
      <h4 class="mb-1">Płatność kartą</h4>
      <p class="text-muted small">To tylko symulacja. Wpisz dowolne dane, np. 4242 4242 4242 4242.</p>
      <?php foreach ($bledy as $b): ?><div class="alert alert-danger py-2"><?= e($b) ?></div><?php endforeach; ?>
      <form method="post" id="form-platnosc" novalidate>
        <?= pole_token() ?>
        <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
        <div class="mb-3"><label class="form-label">Właściciel karty</label>
          <input type="text" name="wlasciciel" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Numer karty</label>
          <input type="text" name="numer" id="numer" class="form-control" inputmode="numeric" placeholder="0000 0000 0000 0000" maxlength="19" required></div>
        <div class="row g-3 mb-4">
          <div class="col-6"><label class="form-label">Ważna do</label>
            <input type="text" name="waznosc" id="waznosc" class="form-control" placeholder="MM/RR" maxlength="5" required></div>
          <div class="col-6"><label class="form-label">CVV</label>
            <input type="password" name="cvv" class="form-control" inputmode="numeric" maxlength="3" required></div>
        </div>
        <button class="btn btn-accent btn-lg w-100"><i class="bi bi-lock-fill"></i> Zapłać <?= cena($a['cena']) ?></button>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>
<?php $skrypty = ['js/walidacja.js']; require 'inc/footer.php'; ?>
