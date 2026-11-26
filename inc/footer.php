</main>
<footer class="footer-motoro">
  <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
    <span><strong>MOTORO</strong> &copy; <?= date('Y') ?> Projekt szkolny</span>
    <span class="text-white-50">Płatności w serwisie są symulowane.</span>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
<?php foreach (($skrypty ?? []) as $s): ?><script src="<?= e($s) ?>"></script><?php endforeach; ?>
</body>
</html>
