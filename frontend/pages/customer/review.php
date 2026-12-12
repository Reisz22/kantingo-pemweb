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

// Ulasan hanya untuk pesanan yang sudah selesai
if ($order['status'] !== 'selesai') {
    flash('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

$review = getReviewByOrderId($orderId);

$judul        = 'Ulasan Pesanan - KantinGO';
$judulHalaman = 'Ulasan Warung';
$menuAktif    = 'status';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/status-detail.php?id=' . $orderId;

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Ulasan Pesanan">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card card-kg p-4">
          <div class="border-bottom pb-3 mb-3">
            <span class="small text-muted d-block"><?= e($order['order_code']) ?></span>
            <h2 class="h6 fw-bold mb-0">
              <i class="bi bi-shop text-primary me-1"></i><?= e($order['warung_name']) ?>
            </h2>
          </div>

          <?php if ($review === null) : ?>
            <!-- Form beri ulasan baru -->
            <form action="<?= e(BASE_URL . 'backend/proses/review_simpan.php') ?>"
                  method="POST"
                  class="needs-validation"
                  novalidate>
              <input type="hidden" name="order_id" value="<?= e((string) $orderId) ?>">

              <div class="mb-3">
                <label class="form-label fw-semibold d-block">Beri Rating</label>
                <?php
                $ratingInput = true;
                $ratingNilai = 0;
                require __DIR__ . '/../../components/star_rating.php';
                ?>
                <div class="invalid-feedback d-block small text-muted">
                  Pilih 1 sampai 5 bintang.
                </div>
              </div>

              <div class="mb-3">
                <label for="komentarUlasan" class="form-label fw-semibold">Komentar</label>
                <textarea id="komentarUlasan"
                          name="comment"
                          rows="4"
                          class="form-control rounded-4"
                          placeholder="Ceritakan pengalamanmu memesan di warung ini..."
                          required></textarea>
                <div class="invalid-feedback">Komentar ulasan wajib diisi.</div>
              </div>

              <div class="d-grid">
                <button type="submit" class="btn btn-kg rounded-pill py-2">
                  <i class="bi bi-send me-1"></i> Kirim Ulasan
                </button>
              </div>
            </form>
          <?php else : ?>
            <!-- Tampilan ulasan yang sudah dikirim -->
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted">Ulasan Anda</span>
                <span class="small text-muted"><?= e(date('d M Y H:i', strtotime($review['created_at']))) ?></span>
              </div>
              <div class="mb-2">
                <?php
                $ratingInput = false;
                $ratingNilai = $review['rating'];
                require __DIR__ . '/../../components/star_rating.php';
                ?>
              </div>
              <p class="bg-light rounded-4 p-3 mb-0">
                <?= e($review['comment'] ?? '-') ?>
              </p>
            </div>

            <form action="<?= e(BASE_URL . 'backend/proses/review_hapus.php') ?>"
                  method="POST"
                  data-konfirmasi="Yakin ingin menghapus ulasan ini?"
                  class="d-grid">
              <input type="hidden" name="order_id" value="<?= e((string) $orderId) ?>">
              <button type="submit" class="btn btn-outline-danger rounded-pill">
                <i class="bi bi-trash me-1"></i> Hapus Ulasan
              </button>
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
