<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/order.php';
require_once __DIR__ . '/../../../backend/models/review.php';

$orderId = (int) ($_GET['id'] ?? 0);
$order   = $orderId > 0 ? getOrderDetail($orderId) : null;

// Cek kepemilikan pesanan
if (!$order || (int) $order['user_id'] !== (int) currentUser()['id']) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect('frontend/pages/customer/status.php');
}

$items       = getOrderItems($orderId);
$sudahDiulas = hasUserReviewedOrder($orderId);
$status      = $order['status'];

$infoStatus = [
    'menunggu_pembayaran' => ['Menunggu Pembayaran', 'text-bg-warning'],
    'diproses'            => ['Sedang Diproses', 'text-bg-primary'],
    'siap'                => ['Siap Diambil', 'text-bg-success'],
    'selesai'             => ['Selesai', 'text-bg-secondary'],
    'dibatalkan'          => ['Dibatalkan', 'text-bg-danger'],
    'kadaluarsa'          => ['Kedaluwarsa', 'text-bg-danger'],
];
[$labelStatus, $kelasBadge] = $infoStatus[$status] ?? [$status, 'text-bg-secondary'];

// Tentukan tahap progres 4 langkah (0 = belum bayar/batal, 1 = dibayar/diproses, 3 = siap, 4 = selesai)
$tahapAktif = match ($status) {
    'diproses' => 2,
    'siap'     => 3,
    'selesai'  => 4,
    default    => 0,
};

$langkahProgres = [
    1 => ['label' => 'Dibayar', 'ikon' => 'bi-wallet2'],
    2 => ['label' => 'Diproses', 'ikon' => 'bi-fire'],
    3 => ['label' => 'Siap', 'ikon' => 'bi-bag-check'],
    4 => ['label' => 'Selesai', 'ikon' => 'bi-check-circle-fill'],
];

$judul        = 'Detail Pesanan - KantinGO';
$judulHalaman = 'Detail Pesanan';
$menuAktif    = 'status';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/status.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Detail Pesanan">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-8 d-flex flex-column gap-3">
        <!-- Ringkasan & Status -->
        <div class="card card-kg p-3 p-md-4">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
            <div>
              <span class="small text-muted d-block"><?= e($order['order_code']) ?></span>
              <h2 class="h5 fw-bold mb-1">
                <i class="bi bi-shop text-primary me-1"></i><?= e($order['warung_name']) ?>
              </h2>
              <div class="small text-muted">
                Dibuat: <?= e(date('d M Y H:i', strtotime($order['created_at']))) ?> &bull;
                Jam Ambil: <strong><?= e($order['pickup_time']) ?></strong>
              </div>
            </div>
            <span class="badge rounded-pill <?= e($kelasBadge) ?>"><?= e($labelStatus) ?></span>
          </div>

          <?php if ($tahapAktif > 0) : ?>
            <!-- Alur progres 4 langkah -->
            <div class="row g-2 text-center pt-2 border-top">
              <?php foreach ($langkahProgres as $nomor => $langkah) : ?>
                <?php $tercapai = $tahapAktif >= $nomor; ?>
                <div class="col-3">
                  <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-1 <?= $tercapai ? 'bg-kg-primary text-white' : 'bg-light text-muted' ?>"
                       style="width: 2.5rem; height: 2.5rem;">
                    <i class="bi <?= e($langkah['ikon']) ?>"></i>
                  </div>
                  <div class="small <?= $tercapai ? 'fw-semibold text-primary' : 'text-muted' ?>">
                    <?= e($langkah['label']) ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php else : ?>
            <div class="alert alert-light border rounded-4 small mb-0">
              Status pesanan saat ini: <strong><?= e($labelStatus) ?></strong>.
            </div>
          <?php endif; ?>
        </div>

        <!-- Rincian Item Pesanan -->
        <div class="card card-kg p-3 p-md-4">
          <h3 class="h6 fw-bold mb-3">Rincian Item</h3>
          <ul class="list-group list-group-flush mb-3">
            <?php foreach ($items as $item) : ?>
              <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                <div>
                  <div class="fw-semibold"><?= e($item['menu_name']) ?></div>
                  <div class="small text-muted">
                    <?= e((string) $item['quantity']) ?> x <?= e(formatRupiah($item['unit_price'])) ?>
                  </div>
                  <?php if (!empty($item['notes'])) : ?>
                    <div class="small text-muted">Catatan: <?= e($item['notes']) ?></div>
                  <?php endif; ?>
                </div>
                <span class="fw-semibold text-nowrap"><?= e(formatRupiah($item['subtotal'])) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <?php if (!empty($order['notes'])) : ?>
            <div class="bg-light rounded-3 p-2 small text-muted mb-3">
              <strong>Catatan Pesanan:</strong> <?= e($order['notes']) ?>
            </div>
          <?php endif; ?>

          <div class="d-flex justify-content-between small mb-1">
            <span class="text-muted">Subtotal</span>
            <span><?= e(formatRupiah($order['subtotal'])) ?></span>
          </div>
          <div class="d-flex justify-content-between small mb-2">
            <span class="text-muted">Biaya Layanan</span>
            <span><?= e(formatRupiah($order['service_fee'])) ?></span>
          </div>
          <div class="d-flex justify-content-between border-top pt-2 fw-bold">
            <span>Total</span>
            <span class="text-primary"><?= e(formatRupiah($order['total'])) ?></span>
          </div>
        </div>

        <!-- Tombol Aksi Sesuai Status -->
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
          <?php if ($status === 'menunggu_pembayaran') : ?>
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/bayar-qris.php?order_id=' . $orderId) ?>"
               class="btn btn-kg rounded-pill px-4">
              <i class="bi bi-qr-code me-1"></i> Lanjut Bayar QRIS
            </a>
          <?php endif; ?>

          <?php if (in_array($status, ['diproses', 'siap', 'selesai'], true)) : ?>
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/struk.php?id=' . $orderId) ?>"
               class="btn btn-outline-primary rounded-pill px-4">
              <i class="bi bi-receipt me-1"></i> Lihat Struk
            </a>
          <?php endif; ?>

          <?php if ($status === 'siap') : ?>
            <form action="<?= e(BASE_URL . 'backend/proses/konfirmasi_ambil.php') ?>"
                  method="POST"
                  data-konfirmasi="Konfirmasi bahwa pesanan sudah Anda ambil di warung?">
              <input type="hidden" name="order_id" value="<?= e((string) $orderId) ?>">
              <button type="submit" class="btn btn-success rounded-pill px-4 w-100">
                <i class="bi bi-check2-circle me-1"></i> Konfirmasi Ambil Pesanan
              </button>
            </form>
          <?php endif; ?>

          <?php if ($status === 'selesai' && !$sudahDiulas) : ?>
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/review.php?id=' . $orderId) ?>"
               class="btn btn-kg rounded-pill px-4">
              <i class="bi bi-star me-1"></i> Beri Ulasan
            </a>
          <?php elseif ($status === 'selesai' && $sudahDiulas) : ?>
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/review.php?id=' . $orderId) ?>"
               class="btn btn-outline-secondary rounded-pill px-4">
              <i class="bi bi-star-fill text-warning me-1"></i> Lihat Ulasan Saya
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
</main>
<?php
require_once __DIR__ . '/../../components/footer.php';
require_once __DIR__ . '/../../components/bottom_nav.php';
require_once __DIR__ . '/../../components/scripts.php';
?>
