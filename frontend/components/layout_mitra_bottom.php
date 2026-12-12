<?php
// Menu aktif untuk highlight navigasi mobile
$aktif = $menuAktif ?? '';

// Daftar menu bottom nav mobile portal mitra
$daftarMenuMitra = [
  'dashboard' => ['label' => 'Dashboard', 'ikon' => 'bi-speedometer2', 'url' => 'frontend/pages/mitra/dashboard.php'],
  'pesanan'   => ['label' => 'Pesanan',   'ikon' => 'bi-receipt',      'url' => 'frontend/pages/mitra/pesanan.php'],
  'menu'      => ['label' => 'Menu',      'ikon' => 'bi-grid-fill',    'url' => 'frontend/pages/mitra/menu.php'],
  'keuangan'  => ['label' => 'Keuangan',  'ikon' => 'bi-wallet2',      'url' => 'frontend/pages/mitra/keuangan.php'],
  'warung'    => ['label' => 'Warung',    'ikon' => 'bi-shop',         'url' => 'frontend/pages/mitra/warung.php'],
];
?>
  <!-- Jarak bawah di mobile agar konten tidak tertutup bottom nav -->
  <div class="d-md-none py-4" aria-hidden="true"></div>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<!-- Bottom Navigation Mobile (< md) -->
<nav class="d-md-none fixed-bottom bottom-nav-kg px-2 py-2" aria-label="Navigasi Mobile Mitra">
  <div class="d-flex justify-content-around align-items-center">
    <?php foreach ($daftarMenuMitra as $kunci => $item): ?>
      <a href="<?= e(BASE_URL . $item['url']) ?>"
         class="nav-link-kg d-flex flex-column align-items-center <?= $aktif === $kunci ? 'active text-kg-lime fw-semibold' : '' ?>">
        <i class="bi <?= e($item['ikon']) ?> fs-5"></i>
        <span><?= e($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</nav>

<?php include __DIR__ . '/scripts.php'; ?>
