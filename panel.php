<?php
$tytul = 'Moje konto';
require_once 'inc/funkcje.php';
wymagaj_logowania();
$uid = $_SESSION['uid'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['akcja'] ?? '') === 'telefon') {
    sprawdz_token();
    $tel = trim($_POST['telefon'] ?? '');
    if (!preg_match('/^[0-9 +]{9,15}$/', $tel)) {
        flash('danger', 'Podaj poprawny numer telefonu (9-15 cyfr).');
    } else {
        $pdo->prepare('UPDATE uzytkownicy SET telefon = ? WHERE id = ?')->execute([$tel, $uid]);
        flash('success', 'Numer telefonu zapisany.');
    }
    header('Location: panel.php');
    exit;
}
require 'inc/navbar.php';
$moj_tel = $pdo->prepare('SELECT telefon FROM uzytkownicy WHERE id = ?');
$moj_tel->execute([$uid]);
$moj_tel = $moj_tel->fetchColumn();

$sql = "SELECT o.*, m.nazwa AS marka FROM ogloszenia o JOIN marki m ON m.id = o.marka_id WHERE o.sprzedawca_id = ? AND o.status = ? ORDER BY o.dodano DESC";
$s = $pdo->prepare($sql);
$s->execute([$uid, 'aktywne']);
$aktywne = $s->fetchAll();

$s = $pdo->prepare("SELECT o.*, m.nazwa AS marka, z.kwota, z.data_zakupu, u.imie AS kupujacy
    FROM ogloszenia o JOIN marki m ON m.id = o.marka_id
    JOIN zamowienia z ON z.ogloszenie_id = o.id JOIN uzytkownicy u ON u.id = z.kupujacy_id
    WHERE o.sprzedawca_id = ? AND o.status = 'sprzedane' ORDER BY z.data_zakupu DESC");
$s->execute([$uid]);
$sprzedane = $s->fetchAll();
$nowe = array_filter($sprzedane, fn($x) => !$x['sprzedawca_widzial']);

$s = $pdo->prepare("SELECT o.id, o.model, m.nazwa AS marka, z.kwota, z.data_zakupu, u.imie AS sprzedawca, u.telefon
    FROM zamowienia z JOIN ogloszenia o ON o.id = z.ogloszenie_id JOIN marki m ON m.id = o.marka_id
    JOIN uzytkownicy u ON u.id = o.sprzedawca_id WHERE z.kupujacy_id = ? ORDER BY z.data_zakupu DESC");
$s->execute([$uid]);
$zakupy = $s->fetchAll();

$przychod = array_sum(array_column($sprzedane, 'kwota'));
?>
<?php foreach ($nowe as $n): ?>
  <div class="alert alert-success sold-alert d-flex align-items-center gap-3">
    <i class="bi bi-trophy-fill fs-3"></i>
    <div><strong>Twój samochód został kupiony!</strong><br>
      <?= e($n['marka'] . ' ' . $n['model']) ?> kupił(a) <strong><?= e($n['kupujacy']) ?></strong> za <?= cena($n['kwota']) ?>.</div>
  </div>
<?php endforeach; ?>

<?php if (!$moj_tel): ?>
  <div class="alert alert-warning">Nie masz podanego numeru telefonu, kupujący nie będą mogli się z Tobą skontaktować. Uzupełnij go poniżej.</div>
<?php endif; ?>
<form method="post" class="box mb-4 d-flex flex-wrap align-items-end gap-3">
  <?= pole_token() ?><input type="hidden" name="akcja" value="telefon">
  <div class="flex-grow-1" style="min-width:220px"><label class="form-label">Mój numer telefonu (widoczny w moich ogłoszeniach)</label>
    <input type="tel" name="telefon" class="form-control" value="<?= e($moj_tel) ?>" placeholder="np. 600 123 456" required></div>
  <button class="btn btn-dark">Zapisz numer</button>
</form>

<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="stat"><small>Aktywne ogłoszenia</small><strong><?= count($aktywne) ?></strong></div></div>
  <div class="col-md-4"><div class="stat"><small>Sprzedane auta</small><strong><?= count($sprzedane) ?></strong></div></div>
  <div class="col-md-4"><div class="stat"><small>Przychód ze sprzedaży</small><strong><?= cena($przychod) ?></strong></div></div>
</div>

<ul class="nav nav-pills panel-tabs mb-4" role="tablist">
  <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#t-aktywne">Moje ogłoszenia</button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t-sprzedane">Sprzedane <?php if ($nowe): ?><span class="badge bg-danger"><?= count($nowe) ?></span><?php endif; ?></button></li>
  <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#t-zakupy" id="zakupy-tab">Moje zakupy</button></li>
</ul>

<div class="tab-content">
  <div class="tab-pane fade show active" id="t-aktywne">
    <div class="d-flex justify-content-between mb-3"><h5>Aktywne ogłoszenia</h5><a href="dodaj.php" class="btn btn-accent btn-sm"><i class="bi bi-plus-lg"></i> Dodaj ogłoszenie</a></div>
    <?php if (!$aktywne): ?>
      <div class="empty-box"><i class="bi bi-car-front"></i><p>Nie masz jeszcze żadnych ogłoszeń.</p></div>
    <?php else: ?>
    <div class="table-responsive box p-0">
      <table class="table table-motoro align-middle mb-0">
        <thead><tr><th>Auto</th><th>Rok</th><th>Cena</th><th>Dodano</th><th class="text-end">Akcje</th></tr></thead>
        <tbody>
        <?php foreach ($aktywne as $o): ?>
          <tr>
            <td><a href="auto.php?id=<?= $o['id'] ?>" class="fw-semibold text-decoration-none text-dark"><?= e($o['marka'] . ' ' . $o['model']) ?></a></td>
            <td><?= (int)$o['rok'] ?></td>
            <td><?= cena($o['cena']) ?></td>
            <td><?= date('d.m.Y', strtotime($o['dodano'])) ?></td>
            <td class="text-end text-nowrap">
              <a href="edytuj.php?id=<?= $o['id'] ?>" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i></a>
              <button class="btn btn-sm btn-outline-danger btn-usun" data-id="<?= $o['id'] ?>" data-nazwa="<?= e($o['marka'] . ' ' . $o['model']) ?>"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <div class="tab-pane fade" id="t-sprzedane">
    <h5 class="mb-3">Sprzedane auta</h5>
    <?php if (!$sprzedane): ?>
      <div class="empty-box"><i class="bi bi-cash-coin"></i><p>Jeszcze nic nie sprzedałeś.</p></div>
    <?php else: ?>
    <div class="table-responsive box p-0">
      <table class="table table-motoro align-middle mb-0">
        <thead><tr><th>Auto</th><th>Kupujący</th><th>Kwota</th><th>Data</th><th>Status</th></tr></thead>
        <tbody>
        <?php foreach ($sprzedane as $o): ?>
          <tr>
            <td class="fw-semibold"><?= e($o['marka'] . ' ' . $o['model']) ?></td>
            <td><?= e($o['kupujacy']) ?></td>
            <td><?= cena($o['kwota']) ?></td>
            <td><?= date('d.m.Y H:i', strtotime($o['data_zakupu'])) ?></td>
            <td><span class="badge bg-success">Kupione</span></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <div class="tab-pane fade" id="t-zakupy">
    <h5 class="mb-3">Moje zakupy</h5>
    <?php if (!$zakupy): ?>
      <div class="empty-box"><i class="bi bi-bag"></i><p>Nie kupiłeś jeszcze żadnego auta.</p><a href="index.php" class="btn btn-accent">Przeglądaj oferty</a></div>
    <?php else: ?>
    <div class="table-responsive box p-0">
      <table class="table table-motoro align-middle mb-0">
        <thead><tr><th>Auto</th><th>Sprzedawca</th><th>Kontakt</th><th>Kwota</th><th>Data</th></tr></thead>
        <tbody>
        <?php foreach ($zakupy as $z): ?>
          <tr>
            <td class="fw-semibold"><?= e($z['marka'] . ' ' . $z['model']) ?></td>
            <td><?= e($z['sprzedawca']) ?></td>
            <td><?= e($z['telefon'] ?: '-') ?></td>
            <td><?= cena($z['kwota']) ?></td>
            <td><?= date('d.m.Y H:i', strtotime($z['data_zakupu'])) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</div>

<div class="modal fade" id="modalUsun" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="post" action="usun.php">
      <?= pole_token() ?>
      <input type="hidden" name="id" id="usun-id">
      <div class="modal-header"><h5 class="modal-title">Usunąć ogłoszenie?</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">Ogłoszenie <strong id="usun-nazwa"></strong> zostanie trwale usunięte.</div>
      <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Anuluj</button><button class="btn btn-danger">Usuń</button></div>
    </form>
  </div></div>
</div>
<?php
if ($nowe) {
    $pdo->prepare("UPDATE ogloszenia SET sprzedawca_widzial = 1 WHERE sprzedawca_id = ? AND status = 'sprzedane'")->execute([$uid]);
}
$skrypty = ['js/panel.js'];
require 'inc/footer.php';
