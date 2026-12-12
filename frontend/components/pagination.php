<?php
// Variabel input: $halaman (int), $totalHalaman (int)
$halaman      = max(1, (int) ($halaman ?? 1));
$totalHalaman = (int) ($totalHalaman ?? 1);

if ($totalHalaman <= 1) {
  return;
}

// Helper untuk membuat query string dengan tetap mempertahankan parameter $_GET lain
$buatUrlHalaman = function (int $target) {
  $params = array_merge($_GET, ['halaman' => $target]);
  return '?' . http_build_query($params);
};
?>
<nav aria-label="Navigasi Halaman" class="mt-3">
  <ul class="pagination pagination-sm justify-content-center mb-0">
    <li class="page-item <?= $halaman <= 1 ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= e($buatUrlHalaman(max(1, $halaman - 1))) ?>" aria-label="Sebelumnya">&laquo;</a>
    </li>

    <?php for ($i = 1; $i <= $totalHalaman; $i++) : ?>
      <li class="page-item <?= $i === $halaman ? 'active' : '' ?>">
        <a class="page-link" href="<?= e($buatUrlHalaman($i)) ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>

    <li class="page-item <?= $halaman >= $totalHalaman ? 'disabled' : '' ?>">
      <a class="page-link" href="<?= e($buatUrlHalaman(min($totalHalaman, $halaman + 1))) ?>" aria-label="Berikutnya">&raquo;</a>
    </li>
  </ul>
</nav>