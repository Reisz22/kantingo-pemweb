<?php
/**
 * Komponen Tab Pil Navigasi.
 * Variabel yang dibutuhkan:
 * - $tabs        : array asosiatif [kunci => label]
 * - $tabAktif    : string kunci tab yang sedang aktif
 * - $tabUrlDasar : string URL dasar halaman (tanpa ?tab=...)
 */
$daftarTab = $tabs ?? [];
$aktifTab  = $tabAktif ?? '';
$urlDasar  = $tabUrlDasar ?? '';
?>
<nav aria-label="Filter Status" class="overflow-auto pb-1">
  <ul class="nav nav-pills flex-nowrap gap-2">
    <?php foreach ($daftarTab as $kunci => $label) : ?>
      <?php
      $sedangAktif = ((string) $kunci === (string) $aktifTab);
      $separator   = str_contains($urlDasar, '?') ? '&' : '?';
      $tautan      = $urlDasar . $separator . 'tab=' . urlencode((string) $kunci);
      ?>
      <li class="nav-item">
        <a href="<?= e($tautan) ?>"
           class="nav-link rounded-pill text-nowrap px-3 py-2 small fw-semibold <?= $sedangAktif ? 'active bg-kg-primary text-white' : 'bg-white text-dark shadow-sm' ?>">
          <?= e($label) ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
