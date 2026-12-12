<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/order.php';

$tabs = [
    'bayar'    => 'Menunggu Bayar',
    'diproses' => 'Diproses',
    'siap'     => 'Siap Diambil',
    'selesai'  => 'Selesai',
    'batal'    => 'Batal / Kedaluwarsa',
];

$tabAktif = (string) ($_GET['tab'] ?? 'bayar');
if (!array_key_exists($tabAktif, $tabs)) {
    $tabAktif = 'bayar';
}

$petaStatus = [
    'bayar'    => 'menunggu_pembayaran',
    'diproses' => 'diproses',
    'siap'     => 'siap',
    'selesai'  => 'selesai',
    'batal'    => ['dibatalkan', 'kadaluarsa'],
];

$userId     = (int) currentUser()['id'];
$orders     = getOrdersByUser($userId, $petaStatus[$tabAktif]);
$tabUrlDasar = BASE_URL . 'frontend/pages/customer/status.php';

// Pemetaan label dan warna badge status pesanan
$infoStatus = [
    'menunggu_pembayaran' => ['Menunggu Bayar', 'text-bg-warning'],
    'diproses'            => ['Diproses', 'text-bg-primary'],
    'siap'                => ['Siap Diambil', 'text-bg-success'],
    'selesai'             => ['Selesai', 'text-bg-secondary'],
    'dibatalkan'          => ['Dibatalkan', 'text-bg-danger'],
    'kadaluarsa'          => ['Kedaluwarsa', 'text-bg-danger'],
];

$judul        = 'Pesanan Saya - KantinGO';
$judulHalaman = 'Status Pesanan';
$menuAktif    = 'status';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/home.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Daftar Pesanan">
    <!-- Tab filter status -->
    <div class="mb-3">
      <?php require __DIR__ . '/../../components/pill_tabs.php'; ?>
    </div>

    <?php if (empty($orders)) : ?>
      <!-- Tampilan kosong ramah -->
      <div class="card card-kg p-5 text-center">
        <i class="bi bi-receipt fs-1 text-muted mb-2"></i>
        <h2 class="h6 fw-bold mb-1">Belum Ada Pesanan</h2>
        <p class="text-muted small mb-3">Tidak ada pesanan pada kategori "<?= e($tabs[$tabAktif]) ?>".</p>
        <div>
          <a href="<?= e(BASE_URL . 'frontend/pages/customer/warung.php') ?>" class="btn btn-kg rounded-pill px-4">
            <i class="bi bi-shop me-1"></i> Jelajahi Warung
          </a>
        </div>
      </div>
    <?php else : ?>
      <div class="row g-3">
        <?php foreach ($orders as $order) : ?>
          <?php
          $statusKey = $order['status'];
          [$labelStatus, $kelasBadge] = $infoStatus[$statusKey] ?? [$statusKey, 'text-bg-secondary'];
          $tujuanLink = $statusKey === 'menunggu_pembayaran'
              ? BASE_URL . 'frontend/pages/customer/bayar-qris.php?order_id=' . (int) $order['id']
              : BASE_URL . 'frontend/pages/customer/status-detail.php?id=' . (int) $order['id'];
          ?>
          <div class="col-12 col-md-6">
            <article class="card card-kg p-3 h-100">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div>
                  <span class="small text-muted d-block"><?= e($order['order_code']) ?></span>
                  <h2 class="h6 fw-bold mb-0">
                    <i class="bi bi-shop text-primary me-1"></i><?= e($order['warung_name']) ?>
                  </h2>
                </div>
                <span class="badge rounded-pill <?= e($kelasBadge) ?>"><?= e($labelStatus) ?></span>
              </div>

              <div class="small text-muted mb-3">
                <div><i class="bi bi-clock me-1"></i>Jam Ambil: <strong><?= e($order['pickup_time']) ?></strong></div>
                <div><i class="bi bi-calendar3 me-1"></i><?= e(date('d M Y H:i', strtotime($order['created_at']))) ?></div>
              </div>

              <div class="d-flex justify-content-between align-items-center border-top pt-2 mt-auto">
                <div>
                  <span class="small text-muted d-block">Total Bayar</span>
                  <span class="fw-bold text-primary"><?= e(formatRupiah($order['total'])) ?></span>
                </div>
                <a href="<?= e($tujuanLink) ?>" class="btn btn-sm btn-kg rounded-pill px-3">
                  <?= $statusKey === 'menunggu_pembayaran' ? 'Bayar Sekarang' : 'Lihat Detail' ?>
                </a>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php
require_once __DIR__ . '/../../components/footer.php';
require_once __DIR__ . '/../../components/bottom_nav.php';
require_once __DIR__ . '/../../components/scripts.php';
?>
