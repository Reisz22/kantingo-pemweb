<?php
// Ambil data user yang sedang login dan menu aktif
$user = currentUser();
$namaUser = $user['name'] ?? 'Admin';
$aktif = $menuAktif ?? '';

// Daftar menu utama navigasi desktop portal admin
$daftarMenuAdminUtama = [
  'ringkasan'  => ['label' => 'Ringkasan',  'url' => 'frontend/pages/admin/ringkasan.php'],
  'mitra'      => ['label' => 'Mitra',      'url' => 'frontend/pages/admin/mitra.php'],
  'keuangan'   => ['label' => 'Keuangan',   'url' => 'frontend/pages/admin/keuangan.php'],
  'pencairan'  => ['label' => 'Pencairan',  'url' => 'frontend/pages/admin/pencairan.php'],
];

// Daftar menu sekunder di dropdown "Lainnya"
$daftarMenuAdminLainnya = [
  // 'audit'      => ['label' => 'Audit',      'url' => 'frontend/pages/admin/audit.php'],
  'kantin'     => ['label' => 'Kantin',     'url' => 'frontend/pages/admin/kantin.php'],
  'kategori'   => ['label' => 'Kategori',   'url' => 'frontend/pages/admin/kategori.php'],
  'pengaturan' => ['label' => 'Pengaturan', 'url' => 'frontend/pages/admin/pengaturan.php'],
];
$lainnyaAktif = array_key_exists($aktif, $daftarMenuAdminLainnya);

include __DIR__ . '/head.php';
?>

<header class="sticky-top">
  <nav class="navbar navbar-expand-md navbar-dark bg-kg-primary shadow-sm py-2" aria-label="Navigasi Portal Admin">
    <div class="container">
      <!-- Brand KantinGO -->
      <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2 flex-shrink-0"
         href="<?= e(BASE_URL . 'frontend/pages/admin/ringkasan.php') ?>">
        <span>Kantin<span class="text-kg-lime">GO</span></span>
        <span class="badge bg-kg-lime rounded-pill fs-6 fw-semibold">Admin</span>
      </a>

      <!-- Menu navigasi desktop (>= md) -->
      <ul class="navbar-nav mx-auto gap-2 d-none d-md-flex align-items-center">
        <?php foreach ($daftarMenuAdminUtama as $kunci => $item): ?>
          <li class="nav-item">
            <a class="nav-link text-nowrap <?= $aktif === $kunci ? 'active text-kg-lime fw-semibold' : '' ?>"
               href="<?= e(BASE_URL . $item['url']) ?>">
              <?= e($item['label']) ?>
            </a>
          </li>
        <?php endforeach; ?>

        <!-- Dropdown menu tambahan -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle text-nowrap <?= $lainnyaAktif ? 'active text-kg-lime fw-semibold' : '' ?>"
             href="#"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">
            Lainnya
          </a>
          <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-4">
            <?php foreach ($daftarMenuAdminLainnya as $kunci => $item): ?>
              <li>
                <a class="dropdown-item <?= $aktif === $kunci ? 'active fw-semibold' : '' ?>"
                   href="<?= e(BASE_URL . $item['url']) ?>">
                  <?= e($item['label']) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </li>
      </ul>

      <!-- Info user dan tombol keluar -->
      <div class="d-flex align-items-center gap-2 ms-auto ms-md-0 flex-shrink-0 text-nowrap">
        <span class="text-white small d-none d-sm-inline">
          <i class="bi bi-person-circle me-1"></i><?= e($namaUser) ?>
        </span>
        <form method="POST" action="<?= e(BASE_URL . 'backend/proses/logout.php') ?>" class="m-0">
          <button type="submit" class="btn btn-sm bg-kg-lime rounded-pill fw-semibold px-3 text-nowrap">
            <i class="bi bi-box-arrow-right me-1"></i>Keluar
          </button>
        </form>
      </div>
    </div>
  </nav>
</header>

<?php include __DIR__ . '/flash_toast.php'; ?>

<main class="container py-3">
