<?php
// Variabel input: $statJudul, $statNilai, $statIkon, $statWarna ('primary'|'success'|'warning'|'danger')
$warnaValid = in_array($statWarna ?? '', ['primary', 'success', 'warning', 'danger'], true)
  ? $statWarna
  : 'primary';
?>
<article class="card card-kg p-3 h-100">
  <div class="d-flex align-items-center gap-3">
    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 bg-<?= e($warnaValid) ?> bg-opacity-10 text-<?= e($warnaValid) ?>"
         style="width: 48px; height: 48px;">
      <i class="bi <?= e($statIkon ?? 'bi-bar-chart') ?> fs-4"></i>
    </div>
    <div class="min-w-0">
      <p class="small text-muted mb-1 text-truncate"><?= e($statJudul ?? '') ?></p>
      <p class="h5 fw-bold mb-0"><?= e($statNilai ?? '0') ?></p>
    </div>
  </div>
</article>