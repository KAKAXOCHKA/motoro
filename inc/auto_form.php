<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="box">
      <h3 class="mb-4"><?= e($tytul_formularza) ?></h3>
      <?php foreach ($bledy as $b): ?><div class="alert alert-danger py-2"><?= e($b) ?></div><?php endforeach; ?>
      <form method="post" enctype="multipart/form-data" id="form-auto" novalidate>
        <?= pole_token() ?>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label">Marka</label>
            <select name="marka_id" class="form-select" required>
              <option value="">Wybierz...</option>
              <?php foreach ($marki as $m): ?>
                <option value="<?= $m['id'] ?>" <?= ($a['marka_id'] ?? '') == $m['id'] ? 'selected' : '' ?>><?= e($m['nazwa']) ?></option>
              <?php endforeach; ?>
            </select></div>
          <div class="col-md-6"><label class="form-label">Model</label>
            <input type="text" name="model" class="form-control" maxlength="80" value="<?= e($a['model'] ?? '') ?>" required></div>
          <div class="col-md-4"><label class="form-label">Rok produkcji</label>
            <input type="number" name="rok" class="form-control" min="1980" max="<?= date('Y') + 1 ?>" value="<?= e($a['rok'] ?? '') ?>" required></div>
          <div class="col-md-4"><label class="form-label">Przebieg (km)</label>
            <input type="number" name="przebieg" class="form-control" min="0" value="<?= e($a['przebieg'] ?? '') ?>" required></div>
          <div class="col-md-4"><label class="form-label">Moc (KM)</label>
            <input type="number" name="moc_km" class="form-control" min="0" value="<?= e($a['moc_km'] ?? '') ?>"></div>
          <div class="col-md-4"><label class="form-label">Paliwo</label>
            <select name="paliwo" class="form-select" required>
              <?php foreach (['Benzyna','Diesel','Hybryda','Elektryczny'] as $p): ?>
                <option <?= ($a['paliwo'] ?? '') === $p ? 'selected' : '' ?>><?= $p ?></option>
              <?php endforeach; ?>
            </select></div>
          <div class="col-md-4"><label class="form-label">Skrzynia biegów</label>
            <select name="skrzynia" class="form-select" required>
              <?php foreach (['Manualna','Automatyczna'] as $p): ?>
                <option <?= ($a['skrzynia'] ?? '') === $p ? 'selected' : '' ?>><?= $p ?></option>
              <?php endforeach; ?>
            </select></div>
          <div class="col-md-4"><label class="form-label">Cena (zł)</label>
            <input type="number" name="cena" class="form-control" min="1" step="100" value="<?= e($a['cena'] ?? '') ?>" required></div>
          <div class="col-12"><label class="form-label">Opis</label>
            <textarea name="opis" rows="5" class="form-control" maxlength="2000"><?= e($a['opis'] ?? '') ?></textarea></div>
          <div class="col-12"><label class="form-label">Zdjęcie (JPG, PNG, WEBP, max 3 MB)</label>
            <input type="file" name="zdjecie" id="zdjecie" accept="image/jpeg,image/png,image/webp" class="form-control">
            <?php if (!empty($a['zdjecie'])): ?><div class="form-text">Obecne zdjęcie zostanie zastąpione, jeśli wybierzesz nowe.</div><?php endif; ?>
            <img id="podglad" class="mt-2 rounded d-none" style="max-height:160px" alt="">
          </div>
        </div>
        <div class="d-flex gap-2 mt-4">
          <button class="btn btn-accent btn-lg"><?= e($przycisk) ?></button>
          <a href="panel.php" class="btn btn-outline-secondary btn-lg">Anuluj</a>
        </div>
      </form>
    </div>
  </div>
</div>
