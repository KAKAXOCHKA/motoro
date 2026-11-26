<?php
$tytul = 'Oferty samochodów';
require 'inc/navbar.php';

$marki = $pdo->query("SELECT m.*, (SELECT COUNT(*) FROM ogloszenia o WHERE o.marka_id = m.id AND o.status='aktywne') AS ile FROM marki m ORDER BY m.nazwa")->fetchAll();

$marka  = $_GET['marka'] ?? '';
$q      = trim($_GET['q'] ?? '');
$od     = $_GET['cena_od'] ?? '';
$do     = $_GET['cena_do'] ?? '';
$rok    = $_GET['rok_od'] ?? '';
$paliwo = $_GET['paliwo'] ?? '';
$sort   = $_GET['sort'] ?? 'nowe';

$where = ["o.status = 'aktywne'"];
$par = [];
if ($marka !== '')  { $where[] = 'm.slug = ?'; $par[] = $marka; }
if ($q !== '')      { $where[] = '(o.model LIKE ? OR m.nazwa LIKE ?)'; $par[] = "%$q%"; $par[] = "%$q%"; }
if (is_numeric($od)){ $where[] = 'o.cena >= ?'; $par[] = $od; }
if (is_numeric($do)){ $where[] = 'o.cena <= ?'; $par[] = $do; }
if (is_numeric($rok)){ $where[] = 'o.rok >= ?'; $par[] = $rok; }
if (in_array($paliwo, ['Benzyna','Diesel','Hybryda','Elektryczny'])) { $where[] = 'o.paliwo = ?'; $par[] = $paliwo; }

$sortowanie = [
    'nowe' => 'o.dodano DESC', 'cena_asc' => 'o.cena ASC', 'cena_desc' => 'o.cena DESC',
    'rok' => 'o.rok DESC', 'przebieg' => 'o.przebieg ASC',
];
$order = $sortowanie[$sort] ?? $sortowanie['nowe'];

$sql = "SELECT o.*, m.nazwa AS marka FROM ogloszenia o JOIN marki m ON m.id = o.marka_id
        WHERE " . implode(' AND ', $where) . " ORDER BY $order";
$st = $pdo->prepare($sql);
$st->execute($par);
$auta = $st->fetchAll();

$ulubione = [];
if (zalogowany()) {
    $f = $pdo->prepare('SELECT ogloszenie_id FROM ulubione WHERE uzytkownik_id = ?');
    $f->execute([$_SESSION['uid']]);
    $ulubione = $f->fetchAll(PDO::FETCH_COLUMN);
}
?>
<section class="hero">
  <div class="hero-inner">
    <span class="hero-pill">Nowa generacja kupowania aut</span>
    <h1>Znajdź auto,<br>które <span class="grad">pasuje do Ciebie</span></h1>
    <p>Sprawdzone oferty od prywatnych sprzedawców. Wybierz, zapłać online i odbierz kluczyki.</p>
    <form class="hero-search" method="get" action="index.php">
      <i class="bi bi-search"></i>
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="Szukaj marki lub modelu, np. Golf, BMW...">
      <button class="btn btn-accent">Szukaj</button>
    </form>
  </div>
</section>

<div class="brand-strip">
  <a href="index.php" class="brand-chip <?= $marka === '' ? 'active' : '' ?>">Wszystkie</a>
  <?php foreach ($marki as $m): ?>
    <a href="index.php?marka=<?= e($m['slug']) ?>" class="brand-chip <?= $marka === $m['slug'] ? 'active' : '' ?>">
      <?= e($m['nazwa']) ?> <small><?= (int)$m['ile'] ?></small>
    </a>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <aside class="col-lg-3">
    <form method="get" class="filter-box" id="filtry">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0">Filtry</h5>
        <a href="index.php" class="small text-decoration-none">Wyczyść</a>
      </div>
      <input type="hidden" name="marka" value="<?= e($marka) ?>">
      <label class="form-label">Cena od / do (zł)</label>
      <div class="input-group mb-3">
        <input type="number" min="0" name="cena_od" class="form-control" placeholder="od" value="<?= e($od) ?>">
        <input type="number" min="0" name="cena_do" class="form-control" placeholder="do" value="<?= e($do) ?>">
      </div>
      <label class="form-label">Rok produkcji od</label>
      <input type="number" min="1990" max="<?= date('Y') ?>" name="rok_od" class="form-control mb-3" value="<?= e($rok) ?>">
      <label class="form-label">Paliwo</label>
      <select name="paliwo" class="form-select mb-3">
        <option value="">Dowolne</option>
        <?php foreach (['Benzyna','Diesel','Hybryda','Elektryczny'] as $p): ?>
          <option <?= $paliwo === $p ? 'selected' : '' ?>><?= $p ?></option>
        <?php endforeach; ?>
      </select>
      <label class="form-label">Sortuj</label>
      <select name="sort" class="form-select mb-3">
        <option value="nowe" <?= $sort==='nowe'?'selected':'' ?>>Najnowsze</option>
        <option value="cena_asc" <?= $sort==='cena_asc'?'selected':'' ?>>Cena rosnąco</option>
        <option value="cena_desc" <?= $sort==='cena_desc'?'selected':'' ?>>Cena malejąco</option>
        <option value="rok" <?= $sort==='rok'?'selected':'' ?>>Rok produkcji</option>
        <option value="przebieg" <?= $sort==='przebieg'?'selected':'' ?>>Najmniejszy przebieg</option>
      </select>
      <button class="btn btn-dark w-100">Pokaż wyniki</button>
    </form>
  </aside>

  <section class="col-lg-9">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="m-0">Znaleziono <?= count($auta) ?> <?= count($auta) === 1 ? 'ofertę' : 'ofert' ?></h4>
    </div>
    <?php if (!$auta): ?>
      <div class="empty-box"><i class="bi bi-emoji-frown"></i><p>Brak ofert dla wybranych filtrów.</p><a href="index.php" class="btn btn-accent">Zobacz wszystkie</a></div>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($auta as $a) echo karta_auta($a, $ulubione); ?>
      </div>
    <?php endif; ?>
  </section>
</div>
<?php require 'inc/footer.php'; ?>
