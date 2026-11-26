<?php
require_once __DIR__ . '/funkcje.php';
$nowe_sprzedaze = 0;
if (zalogowany()) {
    $s = $pdo->prepare("SELECT COUNT(*) FROM ogloszenia WHERE sprzedawca_id = ? AND status = 'sprzedane' AND sprzedawca_widzial = 0");
    $s->execute([$_SESSION['uid']]);
    $nowe_sprzedaze = (int)$s->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf" content="<?= token() ?>">
  <title><?= e($tytul ?? 'Motoro') ?> | Motoro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-motoro sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php"><span class="logo-dot"></span>MOTORO</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu"><i class="bi bi-list text-white fs-2"></i></button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Oferty</a></li>
        <li class="nav-item"><a class="nav-link" href="dodaj.php">Sprzedaj auto</a></li>
        <?php if (zalogowany()): ?>
        <li class="nav-item"><a class="nav-link" href="ulubione.php">Ulubione</a></li>
        <?php endif; ?>
        <?php if (jest_adminem()): ?>
        <li class="nav-item"><a class="nav-link text-warning" href="admin.php"><i class="bi bi-shield-lock"></i> Admin</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2 pb-2 pb-lg-0">
        <?php if (zalogowany()): ?>
          <a class="btn btn-outline-light btn-sm position-relative" href="panel.php">
            <i class="bi bi-person-circle me-1"></i><?= e($_SESSION['imie']) ?>
            <?php if ($nowe_sprzedaze): ?><span class="badge-dot"><?= $nowe_sprzedaze ?></span><?php endif; ?>
          </a>
          <a class="btn btn-sm btn-link text-white-50" href="logout.php">Wyloguj</a>
        <?php else: ?>
          <a class="btn btn-outline-light btn-sm" href="login.php">Zaloguj</a>
          <a class="btn btn-accent btn-sm" href="register.php">Załóż konto</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main class="container py-4">
<?php pokaz_flash(); ?>
