<?php
$tytul = 'Rejestracja';
require_once 'inc/funkcje.php';
if (zalogowany()) { header('Location: index.php'); exit; }

$bledy = [];
$imie = $email = $telefon = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sprawdz_token();
    $imie = trim($_POST['imie'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefon = trim($_POST['telefon'] ?? '');
    $haslo = $_POST['haslo'] ?? '';
    $haslo2 = $_POST['haslo2'] ?? '';

    if (mb_strlen($imie) < 2) $bledy[] = 'Imię musi mieć co najmniej 2 znaki.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $bledy[] = 'Podaj poprawny adres e-mail.';
    if (!preg_match('/^[0-9 +]{9,15}$/', $telefon)) $bledy[] = 'Podaj poprawny numer telefonu (9-15 cyfr).';
    if (strlen($haslo) < 6) $bledy[] = 'Hasło musi mieć minimum 6 znaków.';
    if ($haslo !== $haslo2) $bledy[] = 'Hasła nie są takie same.';

    if (!$bledy) {
        $s = $pdo->prepare('SELECT id FROM uzytkownicy WHERE email = ?');
        $s->execute([$email]);
        if ($s->fetch()) {
            $bledy[] = 'Konto z tym adresem e-mail już istnieje.';
        } else {
            $hash = password_hash($haslo, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO uzytkownicy (imie, email, haslo, telefon) VALUES (?,?,?,?)')
                ->execute([$imie, $email, $hash, $telefon]);
            flash('success', 'Konto utworzone! Możesz się zalogować.');
            header('Location: login.php');
            exit;
        }
    }
}
require 'inc/navbar.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h2>Załóż konto</h2>
    <p class="text-muted">Kupuj i sprzedawaj auta w kilka minut.</p>
    <?php foreach ($bledy as $b): ?><div class="alert alert-danger py-2"><?= e($b) ?></div><?php endforeach; ?>
    <form method="post" id="form-rejestracja" novalidate>
      <?= pole_token() ?>
      <div class="mb-3"><label class="form-label">Imię i nazwisko</label>
        <input type="text" name="imie" class="form-control" value="<?= e($imie) ?>" required></div>
      <div class="mb-3"><label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required></div>
      <div class="mb-3"><label class="form-label">Numer telefonu</label>
        <input type="tel" name="telefon" class="form-control" placeholder="np. 600 123 456" value="<?= e($telefon) ?>" required></div>
      <div class="mb-3"><label class="form-label">Hasło</label>
        <input type="password" name="haslo" class="form-control" required minlength="6"></div>
      <div class="mb-3"><label class="form-label">Powtórz hasło</label>
        <input type="password" name="haslo2" class="form-control" required></div>
      <button class="btn btn-accent w-100 btn-lg">Zarejestruj się</button>
    </form>
    <p class="text-center mt-3 mb-0">Masz konto? <a href="login.php">Zaloguj się</a></p>
  </div>
</div>
<?php $skrypty = ['js/walidacja.js']; require 'inc/footer.php'; ?>
