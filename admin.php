<?php
$tytul = 'Panel administratora';
require_once 'inc/funkcje.php';
wymagaj_admina();

function slug($t) {
    $t = strtolower(trim($t));
    $t = preg_replace('/[^a-z0-9]+/', '-', $t);
    return trim($t, '-');
}

$tab = $_GET['tab'] ?? 'statystyki';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sprawdz_token();
    $akcja = $_POST['akcja'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($akcja === 'usun_ogloszenie') {
        $s = $pdo->prepare('SELECT zdjecie FROM ogloszenia WHERE id = ?');
        $s->execute([$id]);
        if ($o = $s->fetch()) {
            $pdo->prepare('DELETE FROM ogloszenia WHERE id = ?')->execute([$id]);
            if ($o['zdjecie'] && is_file(__DIR__ . '/uploads/' . $o['zdjecie'])) unlink(__DIR__ . '/uploads/' . $o['zdjecie']);
            flash('success', 'Ogłoszenie usunięte.');
        }
        $tab = 'ogloszenia';
    } elseif ($akcja === 'usun_uzytkownika') {
        if ($id === (int)$_SESSION['uid']) flash('danger', 'Nie możesz usunąć własnego konta.');
        else { $pdo->prepare('DELETE FROM uzytkownicy WHERE id = ?')->execute([$id]); flash('success', 'Użytkownik usunięty razem z jego ogłoszeniami.'); }
        $tab = 'uzytkownicy';
    } elseif ($akcja === 'zmien_role') {
        if ($id === (int)$_SESSION['uid']) flash('danger', 'Nie możesz zmienić własnej roli.');
        else { $pdo->prepare("UPDATE uzytkownicy SET rola = IF(rola = 'admin','uzytkownik','admin') WHERE id = ?")->execute([$id]); flash('success', 'Rola zmieniona.'); }
        $tab = 'uzytkownicy';
    } elseif ($akcja === 'dodaj_marke' || $akcja === 'edytuj_marke') {
        $nazwa = trim($_POST['nazwa'] ?? '');
        $sl = slug($nazwa);
        if (mb_strlen($nazwa) < 2 || $sl === '') flash('danger', 'Podaj poprawną nazwę marki.');
        else {
            try {
                if ($akcja === 'dodaj_marke') $pdo->prepare('INSERT INTO marki (nazwa, slug) VALUES (?,?)')->execute([$nazwa, $sl]);
                else $pdo->prepare('UPDATE marki SET nazwa = ?, slug = ? WHERE id = ?')->execute([$nazwa, $sl, $id]);
                flash('success', 'Marka zapisana.');
            } catch (PDOException $e) { flash('danger', 'Taka marka już istnieje.'); }
        }
        $tab = 'marki';
    } elseif ($akcja === 'usun_marke') {
        $s = $pdo->prepare('SELECT COUNT(*) FROM ogloszenia WHERE marka_id = ?');
        $s->execute([$id]);
        if ($s->fetchColumn() > 0) flash('danger', 'Nie można usunąć marki, która ma ogłoszenia.');
        else { $pdo->prepare('DELETE FROM marki WHERE id = ?')->execute([$id]); flash('success', 'Marka usunięta.'); }
        $tab = 'marki';
    }
    header('Location: admin.php?tab=' . urlencode($tab));
    exit;
}

$st = [
    'uzytkownicy' => $pdo->query('SELECT COUNT(*) FROM uzytkownicy')->fetchColumn(),
    'aktywne'     => $pdo->query("SELECT COUNT(*) FROM ogloszenia WHERE status='aktywne'")->fetchColumn(),
    'sprzedane'   => $pdo->query("SELECT COUNT(*) FROM ogloszenia WHERE status='sprzedane'")->fetchColumn(),
    'obrot'       => $pdo->query('SELECT COALESCE(SUM(kwota),0) FROM zamowienia')->fetchColumn(),
];
$ogloszenia = $pdo->query("SELECT o.*, m.nazwa AS marka, u.imie AS sprzedawca FROM ogloszenia o
    JOIN marki m ON m.id = o.marka_id JOIN uzytkownicy u ON u.id = o.sprzedawca_id ORDER BY o.dodano DESC")->fetchAll();
$uzytkownicy = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM ogloszenia o WHERE o.sprzedawca_id = u.id) AS ile
    FROM uzytkownicy u ORDER BY u.id")->fetchAll();
$marki = $pdo->query("SELECT m.*, (SELECT COUNT(*) FROM ogloszenia o WHERE o.marka_id = m.id) AS ile FROM marki m ORDER BY m.nazwa")->fetchAll();
$zamowienia = $pdo->query("SELECT z.*, o.model, m.nazwa AS marka, k.imie AS kupujacy, s.imie AS sprzedawca
    FROM zamowienia z JOIN ogloszenia o ON o.id = z.ogloszenie_id JOIN marki m ON m.id = o.marka_id
    JOIN uzytkownicy k ON k.id = z.kupujacy_id JOIN uzytkownicy s ON s.id = o.sprzedawca_id ORDER BY z.data_zakupu DESC")->fetchAll();

require 'inc/navbar.php';
function zakladka($klucz, $nazwa, $aktualna) {
    return '<li class="nav-item"><a class="nav-link ' . ($klucz === $aktualna ? 'active' : '') . '" href="admin.php?tab=' . $klucz . '">' . $nazwa . '</a></li>';
}
?>
<div class="d-flex align-items-center gap-2 mb-3"><i class="bi bi-shield-lock-fill fs-3 text-warning"></i><h3 class="m-0">Panel administratora</h3></div>
<ul class="nav nav-pills panel-tabs mb-4 flex-wrap">
  <?= zakladka('statystyki', 'Statystyki', $tab) ?>
  <?= zakladka('ogloszenia', 'Ogłoszenia (' . count($ogloszenia) . ')', $tab) ?>
  <?= zakladka('uzytkownicy', 'Użytkownicy (' . count($uzytkownicy) . ')', $tab) ?>
  <?= zakladka('marki', 'Marki', $tab) ?>
  <?= zakladka('zamowienia', 'Zamówienia (' . count($zamowienia) . ')', $tab) ?>
</ul>

<?php if ($tab === 'ogloszenia'): ?>
<div class="table-responsive box p-0"><table class="table table-motoro align-middle mb-0">
  <thead><tr><th>#</th><th>Auto</th><th>Sprzedawca</th><th>Cena</th><th>Status</th><th class="text-end">Akcje</th></tr></thead><tbody>
  <?php foreach ($ogloszenia as $o): ?>
  <tr>
    <td><?= $o['id'] ?></td>
    <td><a class="text-decoration-none fw-semibold text-dark" href="auto.php?id=<?= $o['id'] ?>"><?= e($o['marka'] . ' ' . $o['model']) ?></a></td>
    <td><?= e($o['sprzedawca']) ?></td><td><?= cena($o['cena']) ?></td>
    <td><span class="badge bg-<?= $o['status'] === 'aktywne' ? 'primary' : 'success' ?>"><?= e($o['status']) ?></span></td>
    <td class="text-end"><button class="btn btn-sm btn-outline-danger btn-akcja" data-akcja="usun_ogloszenie" data-id="<?= $o['id'] ?>" data-tekst="Usunąć ogłoszenie: <?= e($o['marka'] . ' ' . $o['model']) ?>?"><i class="bi bi-trash"></i></button></td>
  </tr>
  <?php endforeach; ?></tbody></table></div>

<?php elseif ($tab === 'uzytkownicy'): ?>
<div class="table-responsive box p-0"><table class="table table-motoro align-middle mb-0">
  <thead><tr><th>#</th><th>Imię</th><th>E-mail</th><th>Ogłoszeń</th><th>Rola</th><th class="text-end">Akcje</th></tr></thead><tbody>
  <?php foreach ($uzytkownicy as $u): $ja = $u['id'] == $_SESSION['uid']; ?>
  <tr>
    <td><?= $u['id'] ?></td><td class="fw-semibold"><?= e($u['imie']) ?></td><td><?= e($u['email']) ?></td><td><?= (int)$u['ile'] ?></td>
    <td><span class="badge bg-<?= $u['rola'] === 'admin' ? 'warning text-dark' : 'secondary' ?>"><?= e($u['rola']) ?></span></td>
    <td class="text-end text-nowrap">
      <?php if (!$ja): ?>
      <button class="btn btn-sm btn-outline-dark btn-akcja" data-akcja="zmien_role" data-id="<?= $u['id'] ?>" data-tekst="Zmienić rolę użytkownika <?= e($u['imie']) ?>?"><i class="bi bi-person-gear"></i></button>
      <button class="btn btn-sm btn-outline-danger btn-akcja" data-akcja="usun_uzytkownika" data-id="<?= $u['id'] ?>" data-tekst="Usunąć użytkownika <?= e($u['imie']) ?> i wszystkie jego ogłoszenia?"><i class="bi bi-trash"></i></button>
      <?php else: ?><small class="text-muted">to Ty</small><?php endif; ?>
    </td>
  </tr>
  <?php endforeach; ?></tbody></table></div>

<?php elseif ($tab === 'marki'): ?>
<div class="row g-4">
  <div class="col-lg-4"><div class="box">
    <h5>Dodaj markę</h5>
    <form method="post"><?= pole_token() ?><input type="hidden" name="akcja" value="dodaj_marke">
      <input type="text" name="nazwa" class="form-control mb-3" placeholder="np. Volvo" required minlength="2">
      <button class="btn btn-accent w-100">Dodaj</button></form>
  </div></div>
  <div class="col-lg-8"><div class="table-responsive box p-0"><table class="table table-motoro align-middle mb-0">
    <thead><tr><th>Marka</th><th>Ogłoszeń</th><th class="text-end">Akcje</th></tr></thead><tbody>
    <?php foreach ($marki as $m): ?>
    <tr>
      <td>
        <form method="post" class="d-flex gap-2"><?= pole_token() ?><input type="hidden" name="akcja" value="edytuj_marke"><input type="hidden" name="id" value="<?= $m['id'] ?>">
          <input type="text" name="nazwa" class="form-control form-control-sm" value="<?= e($m['nazwa']) ?>" required>
          <button class="btn btn-sm btn-outline-dark" title="Zapisz"><i class="bi bi-check-lg"></i></button></form>
      </td>
      <td><?= (int)$m['ile'] ?></td>
      <td class="text-end"><button class="btn btn-sm btn-outline-danger btn-akcja" data-akcja="usun_marke" data-id="<?= $m['id'] ?>" data-tekst="Usunąć markę <?= e($m['nazwa']) ?>?"><i class="bi bi-trash"></i></button></td>
    </tr>
    <?php endforeach; ?></tbody></table></div></div>
</div>

<?php elseif ($tab === 'zamowienia'): ?>
<?php if (!$zamowienia): ?><div class="empty-box"><i class="bi bi-receipt"></i><p>Brak zamówień.</p></div><?php else: ?>
<div class="table-responsive box p-0"><table class="table table-motoro align-middle mb-0">
  <thead><tr><th>#</th><th>Auto</th><th>Kupujący</th><th>Sprzedawca</th><th>Kwota</th><th>Data</th></tr></thead><tbody>
  <?php foreach ($zamowienia as $z): ?>
  <tr><td><?= $z['id'] ?></td><td class="fw-semibold"><?= e($z['marka'] . ' ' . $z['model']) ?></td><td><?= e($z['kupujacy']) ?></td><td><?= e($z['sprzedawca']) ?></td>
    <td><?= cena($z['kwota']) ?></td><td><?= date('d.m.Y H:i', strtotime($z['data_zakupu'])) ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
<?php endif; ?>

<?php else: ?>
<div class="row g-3">
  <div class="col-6 col-lg-3"><div class="stat"><small>Użytkownicy</small><strong><?= (int)$st['uzytkownicy'] ?></strong></div></div>
  <div class="col-6 col-lg-3"><div class="stat"><small>Aktywne oferty</small><strong><?= (int)$st['aktywne'] ?></strong></div></div>
  <div class="col-6 col-lg-3"><div class="stat"><small>Sprzedane auta</small><strong><?= (int)$st['sprzedane'] ?></strong></div></div>
  <div class="col-6 col-lg-3"><div class="stat"><small>Obrót</small><strong><?= cena($st['obrot']) ?></strong></div></div>
</div>
<?php endif; ?>

<div class="modal fade" id="modalAkcja" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <form method="post"><?= pole_token() ?>
      <input type="hidden" name="akcja" id="akcja-nazwa"><input type="hidden" name="id" id="akcja-id">
      <div class="modal-header"><h5 class="modal-title">Potwierdź</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body" id="akcja-tekst"></div>
      <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Anuluj</button><button class="btn btn-danger">Tak, wykonaj</button></div>
    </form>
  </div></div>
</div>
<?php $skrypty = ['js/admin.js']; require 'inc/footer.php'; ?>
