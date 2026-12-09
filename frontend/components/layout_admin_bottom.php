<?php
// Menu aktif untuk highlight navigasi mobile
$aktif = $menuAktif ?? '';

// Daftar menu bottom nav mobile portal admin
$daftarMenuAdmin = [
  'ringkasan' => ['label' => 'Ringkasan', 'ikon' => 'bi-bar-chart-line-fill', 'url' => 'frontend/pages/admin/ringkasan.php'],
  'mitra'     => ['label' => 'Mitra',     'ikon' => 'bi-people-fill',         'url' => 'frontend/pages/admin/mitra.php'],
  'kantin'    => ['label' => 'Kantin',    'ikon' => 'bi-building',            'url' => 'frontend/pages/admin/kantin.php'],
  'kategori'  => ['label' => 'Kategori',  'ikon' => 'bi-tags-fill',           'url' => 'frontend/pages/admin/kategori.php'],
];
?>
  <!-- Jarak bawah di mobile agar konten tidak tertutup bottom nav -->
  <div class="d-md-none py-4" aria-hidden="true"></div>
</main>

<!-- Bottom Navigation Mobile (< md) -->
<nav class="d-md-none fixed-bottom bottom-nav-kg px-2 py-2" aria-label="Navigasi Mobile Admin">
  <div class="d-flex justify-content-around align-items-center">
    <?php foreach ($daftarMenuAdmin as $kunci => $item): ?>
      <a href="<?= e(BASE_URL . $item['url']) ?>"
         class="nav-link-kg d-flex flex-column align-items-center <?= $aktif === $kunci ? 'active text-kg-lime fw-semibold' : '' ?>">
        <i class="bi <?= e($item['ikon']) ?> fs-5"></i>
        <span><?= e($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </div>
</nav>

<?php include __DIR__ . '/scripts.php'; ?>
