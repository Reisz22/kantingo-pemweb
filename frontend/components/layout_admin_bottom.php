<?php
// Menu aktif untuk highlight navigasi mobile
$aktif = $menuAktif ?? '';

// 4 menu utama di bottom nav mobile portal admin
$daftarMenuAdmin = [
  'ringkasan' => ['label' => 'Ringkasan', 'ikon' => 'bi-bar-chart-line-fill', 'url' => 'frontend/pages/admin/ringkasan.php'],
  'mitra'     => ['label' => 'Mitra',     'ikon' => 'bi-people-fill',         'url' => 'frontend/pages/admin/mitra.php'],
  'keuangan'  => ['label' => 'Keuangan',  'ikon' => 'bi-wallet2',             'url' => 'frontend/pages/admin/keuangan.php'],
  'pencairan' => ['label' => 'Pencairan', 'ikon' => 'bi-cash-stack',          'url' => 'frontend/pages/admin/pencairan.php'],
];

// Menu tambahan di offcanvas "Lainnya"
$daftarMenuLainnya = [
  'audit'      => ['label' => 'Audit',      'ikon' => 'bi-shield-check', 'url' => 'frontend/pages/admin/audit.php'],
  'kantin'     => ['label' => 'Kantin',     'ikon' => 'bi-building',     'url' => 'frontend/pages/admin/kantin.php'],
  'kategori'   => ['label' => 'Kategori',   'ikon' => 'bi-tags-fill',    'url' => 'frontend/pages/admin/kategori.php'],
  'pengaturan' => ['label' => 'Pengaturan', 'ikon' => 'bi-gear-fill',    'url' => 'frontend/pages/admin/pengaturan.php'],
];
$lainnyaAktif = array_key_exists($aktif, $daftarMenuLainnya);
?>
  <!-- Jarak bawah di mobile agar konten tidak tertutup bottom nav -->
  <div class="d-md-none py-4" aria-hidden="true"></div>
</main>

<?php include __DIR__ . '/footer.php'; ?>

<!-- Bottom Navigation Mobile (< md): 4 menu utama + Lainnya -->
<nav class="d-md-none fixed-bottom bottom-nav-kg px-2 py-2" aria-label="Navigasi Mobile Admin">
  <div class="d-flex justify-content-around align-items-center">
    <?php foreach ($daftarMenuAdmin as $kunci => $item): ?>
      <a href="<?= e(BASE_URL . $item['url']) ?>"
         class="nav-link-kg d-flex flex-column align-items-center <?= $aktif === $kunci ? 'active text-kg-lime fw-semibold' : '' ?>">
        <i class="bi <?= e($item['ikon']) ?> fs-5"></i>
        <span><?= e($item['label']) ?></span>
      </a>
    <?php endforeach; ?>

    <button type="button"
            class="btn btn-link nav-link-kg d-flex flex-column align-items-center p-0 border-0 text-decoration-none <?= $lainnyaAktif ? 'active text-kg-lime fw-semibold' : '' ?>"
            data-bs-toggle="offcanvas"
            data-bs-target="#offcanvasMenuAdminLainnya"
            aria-controls="offcanvasMenuAdminLainnya">
      <i class="bi bi-three-dots fs-5"></i>
      <span>Lainnya</span>
    </button>
  </div>
</nav>

<!-- Offcanvas Menu Tambahan Admin (Mobile) -->
<div class="offcanvas offcanvas-bottom h-auto rounded-top-4 d-md-none"
     tabindex="-1"
     id="offcanvasMenuAdminLainnya"
     aria-labelledby="judulMenuLainnya">
  <div class="offcanvas-header border-bottom">
    <h2 class="offcanvas-title h6 fw-bold mb-0" id="judulMenuLainnya">Menu Lainnya</h2>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
  </div>
  <div class="offcanvas-body py-2">
    <div class="list-group list-group-flush">
      <?php foreach ($daftarMenuLainnya as $kunci => $item): ?>
        <a href="<?= e(BASE_URL . $item['url']) ?>"
           class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 <?= $aktif === $kunci ? 'fw-semibold text-primary' : '' ?>">
          <i class="bi <?= e($item['ikon']) ?> fs-5" aria-hidden="true"></i>
          <span><?= e($item['label']) ?></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<?php include __DIR__ . '/scripts.php'; ?>
