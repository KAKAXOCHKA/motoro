<?php
$tytul = 'Logowanie';
require_once 'inc/funkcje.php';
if (zalogowany()) { header('Location: index.php'); exit; }

$blad = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    sprawdz_token();
    $email = trim($_POST['email'] ?? '');
    $haslo = $_POST['haslo'] ?? '';

    $s = $pdo->prepare('SELECT * FROM uzytkownicy WHERE email = ?');
    $s->execute([$email]);
    $u = $s->fetch();

    if ($u && password_verify($haslo, $u['haslo'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        $_SESSION['imie'] = $u['imie'];
        $_SESSION['rola'] = $u['rola'];
        flash('success', 'Witaj, ' . $u['imie'] . '!');
        header('Location: ' . ($u['rola'] === 'admin' ? 'admin.php' : 'panel.php'));
        exit;
    }
    $blad = 'Nieprawidłowy e-mail lub hasło.';
}
require 'inc/navbar.php';
?>
<div class="auth-wrap">
  <div class="auth-card">
    <h2>Zaloguj się</h2>
    <p class="text-muted">Dobrze Cię widzieć ponownie.</p>
    <?php if ($blad): ?><div class="alert alert-danger py-2"><?= e($blad) ?></div><?php endif; ?>
    <form method="post" id="form-logowanie" novalidate>
      <?= pole_token() ?>
      <div class="mb-3"><label class="form-label">E-mail</label>
        <input type="email" name="email" class="form-control" value="<?= e($email) ?>" required></div>
      <div class="mb-3"><label class="form-label">Hasło</label>
        <input type="password" name="haslo" class="form-control" required></div>
      <button class="btn btn-accent w-100 btn-lg">Zaloguj</button>
    </form>
    <p class="text-center mt-3 mb-0">Nie masz konta? <a href="register.php">Zarejestruj się</a></p>
  </div>
</div>
<?php $skrypty = ['js/walidacja.js']; require 'inc/footer.php'; ?>
