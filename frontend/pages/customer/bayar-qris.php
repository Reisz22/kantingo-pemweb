<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/order.php';
require_once __DIR__ . '/../../../backend/models/payment.php';

$rawIds = trim((string) ($_GET['order_ids'] ?? ($_GET['order_id'] ?? '')));
$orderIds = array_values(array_unique(array_filter(array_map('intval', explode(',', $rawIds)), function ($id) {
    return $id > 0;
})));

$orders = [];
$userId = (int) currentUser()['id'];

foreach ($orderIds as $id) {
    $ord = getOrderDetail($id);
    if (!$ord || (int) $ord['user_id'] !== $userId) {
        flash('error', 'Pesanan tidak ditemukan.');
        redirect('frontend/pages/customer/status.php');
    }
    $orders[] = $ord;
}

if (empty($orders)) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect('frontend/pages/customer/status.php');
}

// Jika hanya 1 order dan sudah bukan menunggu_pembayaran/kadaluarsa, arahkan ke detail
if (count($orders) === 1 && !in_array($orders[0]['status'], ['menunggu_pembayaran', 'kadaluarsa'], true)) {
    redirect('frontend/pages/customer/status-detail.php?id=' . (int) $orders[0]['id']);
}

$ordersMenunggu = array_values(array_filter($orders, function ($ord) {
    return $ord['status'] === 'menunggu_pembayaran';
}));

// Jika seluruh pesanan sudah dibayar/diproses, arahkan ke status
if (empty($ordersMenunggu) && count($orders) > 1) {
    redirect('frontend/pages/customer/status.php?tab=aktif');
}

$semuaKadaluarsa = empty($ordersMenunggu);
$nominalBayar = 0;
$daftarKodeOrder = [];
$daftarWarung = [];
$daftarIdMenunggu = [];
$sisaDetik = 0;
$kodePayment = '';

foreach (($semuaKadaluarsa ? $orders : $ordersMenunggu) as $ord) {
    $oid = (int) $ord['id'];
    $payment = getPaymentByOrderId($oid);
    $nominalBayar += $payment ? (int) $payment['amount'] : (int) $ord['total'];
    $daftarKodeOrder[] = $ord['order_code'];
    $daftarWarung[] = $ord['warung_name'];
    $daftarIdMenunggu[] = $oid;

    if ($kodePayment === '') {
        $kodePayment = $payment['code'] ?? ('QR-' . $ord['order_code']);
    }

    if (!$semuaKadaluarsa && $payment && !empty($payment['expires_at'])) {
        $detik = max(0, strtotime($payment['expires_at']) - time());
        $sisaDetik = $sisaDetik === 0 ? $detik : min($sisaDetik, $detik);
    }
}

$pickupTime = $orders[0]['pickup_time'] ?? '-';

$judul        = 'Bayar QRIS - KantinGO';
$judulHalaman = 'Pembayaran QRIS';
$menuAktif    = 'status';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/status.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Pembayaran QRIS">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card card-kg p-4 text-center">
          <div class="mb-3">
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">
              <?= e(implode(' · ', $daftarKodeOrder)) ?>
            </span>
            <h2 class="h6 fw-bold mb-1"><?= e(implode(', ', $daftarWarung)) ?></h2>
            <p class="text-muted small mb-0">
              Jam Ambil: <strong><?= e($pickupTime) ?></strong>
            </p>
          </div>

          <?php if ($semuaKadaluarsa) : ?>
            <!-- Tampilan jika pesanan sudah kedaluwarsa -->
            <div class="bg-danger-subtle text-danger rounded-4 p-4 my-3">
              <i class="bi bi-clock-history fs-1 d-block mb-2"></i>
              <h3 class="h6 fw-bold mb-1">Waktu Pembayaran Habis</h3>
              <p class="small mb-0">Pesanan ini telah kedaluwarsa karena melewati batas waktu 15 menit.</p>
            </div>
            <div class="d-grid gap-2 mt-2">
              <a href="<?= e(BASE_URL . 'frontend/pages/customer/status.php?tab=batal') ?>" class="btn btn-kg rounded-pill py-2">
                Kembali ke Daftar Pesanan
              </a>
            </div>
          <?php else : ?>
            <!-- Hitung mundur batas waktu pembayaran -->
            <div class="bg-light rounded-4 p-3 mb-3">
              <span class="text-muted small d-block">Selesaikan pembayaran dalam</span>
              <div class="fs-2 fw-bold text-danger" data-sisa-detik="<?= e((string) $sisaDetik) ?>">
                <?= e(sprintf('%02d:%02d', intdiv($sisaDetik, 60), $sisaDetik % 60)) ?>
              </div>
            </div>

            <!-- Kotak simulasi QRIS (ur) -->
            <div class="border border-2 border-primary-subtle rounded-4 p-4 mb-3 bg-white">
              <p class="small fw-semibold text-muted mb-2">Scan QRIS Simulasi</p>
              <div class="d-inline-flex align-items-center justify-content-center bg-light rounded-4 p-4 mb-3">
                <i class="bi bi-qr-code text-dark" style="font-size: 7rem; line-height: 1;" aria-hidden="true"></i>
              </div>
              <div class="small text-muted">Kode Pembayaran</div>
              <div class="fw-bold font-monospace mb-2"><?= e($kodePayment) ?></div>
              <div class="small text-muted">Total Pembayaran</div>
              <div class="fs-4 fw-bold text-primary"><?= e(formatRupiah($nominalBayar)) ?></div>
            </div>

            <!-- Pesan saat timer mencapai 00:00 -->
            <div class="alert alert-danger rounded-4 small <?= $sisaDetik > 0 ? 'd-none' : '' ?>"
                 data-pesan-kadaluarsa
                 role="alert">
              <i class="bi bi-exclamation-triangle me-1"></i>
              Waktu pembayaran telah habis. Silakan buat pesanan baru.
            </div>

            <!-- Form simulasi pembayaran -->
            <form action="<?= e(BASE_URL . 'backend/proses/bayar_simulasi.php') ?>" method="POST" class="d-grid gap-2">
              <input type="hidden" name="order_ids" value="<?= e(implode(',', $daftarIdMenunggu)) ?>">
              <button type="submit"
                      class="btn btn-kg rounded-pill py-2"
                      data-tombol-bayar
                      <?= $sisaDetik <= 0 ? 'disabled' : '' ?>>
                <i class="bi bi-check-circle me-1"></i> Simulasi Bayar Sekarang
              </button>
              <a href="<?= e(BASE_URL . 'frontend/pages/customer/status.php') ?>"
                 class="btn btn-outline-secondary rounded-pill py-2">
                Kembali ke Daftar Pesanan
              </a>
            </form>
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
