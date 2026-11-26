<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';

function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
function zalogowany() { return isset($_SESSION['uid']); }

function wymagaj_logowania() {
    if (!zalogowany()) {
        flash('warning', 'Zaloguj się, aby kontynuować.');
        header('Location: login.php');
        exit;
    }
}

function jest_adminem() { return ($_SESSION['rola'] ?? '') === 'admin'; }
function wymagaj_admina() {
    wymagaj_logowania();
    if (!jest_adminem()) {
        http_response_code(403);
        flash('danger', 'Brak dostępu do panelu administratora.');
        header('Location: index.php');
        exit;
    }
}

function token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function pole_token() { return '<input type="hidden" name="csrf" value="' . token() . '">'; }
function sprawdz_token() {
    if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'])) {
        http_response_code(403);
        die('Nieprawidłowy token formularza.');
    }
}

function flash($typ, $tekst) { $_SESSION['flash'] = [$typ, $tekst]; }
function pokaz_flash() {
    if (!empty($_SESSION['flash'])) {
        [$typ, $tekst] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($typ) . ' alert-dismissible fade show" role="alert">' . e($tekst) .
             '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
    }
}

function cena($n) { return number_format((float)$n, 0, ',', ' ') . ' zł'; }

function zapisz_zdjecie($pole, &$blad) {
    if (empty($_FILES[$pole]['name'])) return null;
    $f = $_FILES[$pole];
    if ($f['error'] !== UPLOAD_ERR_OK) { $blad = 'Błąd wgrywania zdjęcia.'; return null; }
    if ($f['size'] > 3 * 1024 * 1024) { $blad = 'Zdjęcie może mieć maksymalnie 3 MB.'; return null; }
    $info = @getimagesize($f['tmp_name']);
    $typy = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($typy[$info[2]])) { $blad = 'Dozwolone formaty: JPG, PNG, WEBP.'; return null; }
    $nazwa = bin2hex(random_bytes(8)) . '.' . $typy[$info[2]];
    move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/' . $nazwa);
    return $nazwa;
}

function karta_auta($a, $ulubione = []) {
    $fav = in_array($a['id'], $ulubione);
    ob_start(); ?>
    <div class="col-sm-6 col-xl-4">
      <div class="car-card h-100">
        <a href="auto.php?id=<?= (int)$a['id'] ?>" class="car-img">
          <?php if ($a['zdjecie']): ?>
            <img src="uploads/<?= e($a['zdjecie']) ?>" alt="<?= e($a['marka'] . ' ' . $a['model']) ?>" loading="lazy">
          <?php else: ?>
            <div class="car-placeholder"><i class="bi bi-car-front-fill"></i><span><?= e($a['marka']) ?></span></div>
          <?php endif; ?>
          <span class="car-tag"><?= e($a['paliwo']) ?></span>
        </a>
        <?php if (zalogowany()): ?>
        <button class="fav-btn <?= $fav ? 'active' : '' ?>" data-id="<?= (int)$a['id'] ?>" aria-label="Ulubione"><i class="bi <?= $fav ? 'bi-heart-fill' : 'bi-heart' ?>"></i></button>
        <?php endif; ?>
        <div class="car-body">
          <h3><?= e($a['marka'] . ' ' . $a['model']) ?></h3>
          <div class="car-specs">
            <span><i class="bi bi-calendar3"></i> <?= (int)$a['rok'] ?></span>
            <span><i class="bi bi-speedometer2"></i> <?= number_format($a['przebieg'], 0, ',', ' ') ?> km</span>
            <span><i class="bi bi-gear"></i> <?= e($a['skrzynia']) ?></span>
          </div>
          <div class="car-price"><?= cena($a['cena']) ?></div>
        </div>
      </div>
    </div>
    <?php return ob_get_clean();
}
