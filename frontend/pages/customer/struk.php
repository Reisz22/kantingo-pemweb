<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/order.php';
require_once __DIR__ . '/../../../backend/models/payment.php';

$orderId = (int) ($_GET['id'] ?? 0);
$order   = $orderId > 0 ? getOrderDetail($orderId) : null;

// Cek kepemilikan pesanan
if (!$order || (int) $order['user_id'] !== (int) currentUser()['id']) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect('frontend/pages/customer/status.php');
}

// Struk hanya tersedia untuk pesanan yang sudah dibayar
if (!in_array($order['status'], ['diproses', 'siap', 'selesai'], true)) {
    flash('error', 'Struk hanya tersedia untuk pesanan yang sudah dibayar.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

$items   = getOrderItems($orderId);
$payment = getPaymentByOrderId($orderId);
$lunas   = $payment && $payment['status'] === 'paid';
$waktuStruk = ($payment && !empty($payment['paid_at'])) ? $payment['paid_at'] : $order['created_at'];

$judul        = 'Struk Digital - KantinGO';
$judulHalaman = 'Struk Pesanan';
$menuAktif    = 'status';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/status-detail.php?id=' . $orderId;

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Struk Digital">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        <article class="card card-kg p-4">
          <!-- Kepala struk -->
          <div class="text-center border-bottom pb-3 mb-3">
            <h2 class="h5 fw-bold mb-1">KantinGO</h2>
            <p class="text-muted small mb-2">Struk Digital Pengambilan Pesanan</p>
            <?php if ($lunas) : ?>
              <span class="badge text-bg-success rounded-pill px-3 py-2">
                <i class="bi bi-check-circle me-1"></i> LUNAS
              </span>
            <?php endif; ?>
          </div>

          <!-- Info order -->
          <div class="small mb-3">
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Kode Order</span>
              <span class="fw-bold font-monospace"><?= e($order['order_code']) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Warung</span>
              <span class="fw-semibold"><?= e($order['warung_name']) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Jam Ambil</span>
              <span class="fw-semibold"><?= e($order['pickup_time']) ?></span>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-muted">Waktu Bayar</span>
              <span><?= e(date('d M Y H:i', strtotime($waktuStruk))) ?></span>
            </div>
          </div>

          <!-- Garis putus-putus ala struk -->
          <hr class="border-secondary border-dashed opacity-25 my-2">

          <!-- Daftar item -->
          <ul class="list-unstyled small mb-3">
            <?php foreach ($items as $item) : ?>
              <li class="d-flex justify-content-between align-items-start gap-2 py-1">
                <div>
                  <div class="fw-semibold"><?= e($item['menu_name']) ?></div>
                  <div class="text-muted">
                    <?= e((string) $item['quantity']) ?> x <?= e(formatRupiah($item['unit_price'])) ?>
                  </div>
                </div>
                <span class="fw-semibold text-nowrap"><?= e(formatRupiah($item['subtotal'])) ?></span>
              </li>
            <?php endforeach; ?>
          </ul>

          <hr class="border-secondary border-dashed opacity-25 my-2">

          <!-- Rincian total -->
          <div class="small mb-1 d-flex justify-content-between">
            <span class="text-muted">Subtotal</span>
            <span><?= e(formatRupiah($order['subtotal'])) ?></span>
          </div>
          <div class="small mb-2 d-flex justify-content-between">
            <span class="text-muted">Biaya Layanan</span>
            <span><?= e(formatRupiah($order['service_fee'])) ?></span>
          </div>
          <div class="d-flex justify-content-between fw-bold fs-6 border-top pt-2 mb-3">
            <span>Total</span>
            <span class="text-primary"><?= e(formatRupiah($order['total'])) ?></span>
          </div>

          <div class="d-grid">
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/status-detail.php?id=' . $orderId) ?>"
               class="btn btn-outline-secondary rounded-pill">
              Kembali ke Detail Pesanan
            </a>
          </div>
        </article>
      </div>
    </div>
  </section>
</main>
<?php
require_once __DIR__ . '/../../components/footer.php';
require_once __DIR__ . '/../../components/bottom_nav.php';
require_once __DIR__ . '/../../components/scripts.php';
?>
