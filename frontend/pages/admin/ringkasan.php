<?php
// Halaman admin: ringkasan statistik keseluruhan KantinGO
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/user.php';
require_once '../../../backend/models/order.php';

// Guard: hanya admin yang boleh mengakses
wajib_role('admin');

// Ambil data statistik utama dari model
$totalPembeli   = countUsersByRole('customer');
$warungAktif    = countWarungsByStatus('approved');
$mitraPending   = countWarungsByStatus('pending');
$totalPesanan   = countAllOrders();

$judul = 'Ringkasan Admin — KantinGO';
$menuAktif = 'ringkasan';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-ringkasan">
  <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h1 id="judul-ringkasan" class="h4 fw-bold mb-1">Ringkasan Sistem</h1>
      <p class="text-muted small mb-0">Pantau statistik utama pengguna, mitra warung, dan pesanan KantinGO.</p>
    </div>
  </header>

  <!-- Kartu Statistik Utama -->
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-4 bg-primary bg-opacity-10 text-primary p-3">
            <i class="bi bi-people-fill fs-4" aria-hidden="true"></i>
          </div>
          <div>
            <div class="text-muted small">Pembeli</div>
            <div class="fs-4 fw-bold"><?= (int) $totalPembeli ?></div>
          </div>
        </div>
      </article>
    </div>

    <div class="col-6 col-lg-3">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-4 bg-success bg-opacity-10 text-success p-3">
            <i class="bi bi-shop fs-4" aria-hidden="true"></i>
          </div>
          <div>
            <div class="text-muted small">Warung Aktif</div>
            <div class="fs-4 fw-bold"><?= (int) $warungAktif ?></div>
          </div>
        </div>
      </article>
    </div>

    <div class="col-6 col-lg-3">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-4 bg-warning bg-opacity-10 text-warning p-3">
            <i class="bi bi-hourglass-split fs-4" aria-hidden="true"></i>
          </div>
          <div>
            <div class="text-muted small">Mitra Pending</div>
            <div class="fs-4 fw-bold"><?= (int) $mitraPending ?></div>
          </div>
        </div>
      </article>
    </div>

    <div class="col-6 col-lg-3">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex align-items-center gap-3">
          <div class="rounded-4 bg-info bg-opacity-10 text-info p-3">
            <i class="bi bi-receipt-cutoff fs-4" aria-hidden="true"></i>
          </div>
          <div>
            <div class="text-muted small">Total Pesanan</div>
            <div class="fs-4 fw-bold"><?= (int) $totalPesanan ?></div>
          </div>
        </div>
      </article>
    </div>
  </div>

  <!-- Akses Cepat Pengelolaan -->
  <section aria-labelledby="judul-aksi-cepat">
    <h2 id="judul-aksi-cepat" class="h6 fw-semibold mb-3">Akses Cepat</h2>
    <div class="row g-3">
      <div class="col-md-4">
        <a href="<?= e(BASE_URL . 'frontend/pages/admin/mitra.php') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none text-body h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="fw-semibold">Verifikasi Mitra</div>
              <div class="small text-muted">Setujui atau tolak pengajuan warung baru</div>
            </div>
            <span class="badge bg-warning text-dark rounded-pill"><?= (int) $mitraPending ?></span>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="<?= e(BASE_URL . 'frontend/pages/admin/kantin.php') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none text-body h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="fw-semibold">Kelola Gedung Kantin</div>
              <div class="small text-muted">Tambah, ubah, atau nonaktifkan lokasi kantin</div>
            </div>
            <i class="bi bi-chevron-right text-muted" aria-hidden="true"></i>
          </div>
        </a>
      </div>

      <div class="col-md-4">
        <a href="<?= e(BASE_URL . 'frontend/pages/admin/kategori.php') ?>" class="card border-0 shadow-sm rounded-4 text-decoration-none text-body h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="fw-semibold">Kelola Kategori Menu</div>
              <div class="small text-muted">Atur kategori, ikon, dan urutan tampil</div>
            </div>
            <i class="bi bi-chevron-right text-muted" aria-hidden="true"></i>
          </div>
        </a>
      </div>
    </div>
  </section>
</section>

<?php include '../../components/layout_admin_bottom.php'; ?>
