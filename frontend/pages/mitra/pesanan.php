<?php
// Halaman mitra: daftar pesanan masuk (diproses) dan menunggu diambil (siap)
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/order.php';

// Guard: wajib mitra yang warungnya sudah disetujui
wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$warungId = $warung ? (int) $warung['id'] : 0;

// Ambil pesanan sesuai status: diproses (perlu disiapkan) dan siap (menunggu diambil)
$pesananDiproses = $warungId > 0 ? getOrdersByWarung($warungId, 'diproses') : [];
$pesananSiap     = $warungId > 0 ? getOrdersByWarung($warungId, 'siap') : [];

$urlHalaman = BASE_URL . 'frontend/pages/mitra/pesanan.php';

$judul = 'Pesanan Masuk — KantinGO';
$menuAktif = 'pesanan';

include '../../components/layout_mitra_top.php';
?>

<section aria-labelledby="judul-pesanan-mitra">
  <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h1 id="judul-pesanan-mitra" class="h4 fw-bold mb-1">Pesanan Masuk</h1>
      <p class="text-muted small mb-0">Siapkan pesanan berdasarkan jam pengambilan terdekat.</p>
    </div>

    <a href="<?= e($urlHalaman) ?>" class="btn btn-outline-primary rounded-pill px-4">
      <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>Muat Ulang
    </a>
  </header>

  <!-- Bagian (a): Pesanan Perlu Disiapkan (status: diproses) -->
  <section class="mb-5" aria-labelledby="judul-perlu-disiapkan">
    <div class="d-flex align-items-center gap-2 mb-3">
      <h2 id="judul-perlu-disiapkan" class="h5 fw-bold mb-0">Perlu Disiapkan</h2>
      <span class="badge bg-warning text-dark rounded-pill"><?= count($pesananDiproses) ?></span>
    </div>

    <?php if (empty($pesananDiproses)): ?>
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center text-muted py-5">
          <i class="bi bi-cup-hot fs-1 d-block mb-2" aria-hidden="true"></i>
          <p class="mb-3">Belum ada pesanan baru yang perlu disiapkan saat ini.</p>
          <a href="<?= e($urlHalaman) ?>" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>Muat Ulang
          </a>
        </div>
      </div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($pesananDiproses as $order): ?>
          <?php
          $items = getOrderItems($order['id']);
          $jamAmbil = date('H:i', strtotime($order['pickup_time']));
          $catatanPembeli = trim((string) ($order['notes'] ?? ''));
          ?>
          <div class="col-12 col-lg-6">
            <article class="card border-0 shadow-sm rounded-4 h-100 border-start border-5 border-warning">
              <div class="card-body d-flex flex-column p-4">
                <!-- Header kartu: kode order, nama pembeli, dan jam ambil menonjol -->
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                  <div>
                    <div class="small text-muted">Kode Pesanan</div>
                    <h3 class="h6 fw-bold mb-1"><?= e($order['order_code']) ?></h3>
                    <div class="small text-dark">
                      <i class="bi bi-person me-1" aria-hidden="true"></i><?= e($order['customer_name']) ?>
                    </div>
                  </div>

                  <div class="text-end">
                    <span class="badge bg-primary rounded-pill fs-6 px-3 py-2">
                      <i class="bi bi-clock me-1" aria-hidden="true"></i>Ambil <?= e($jamAmbil) ?>
                    </span>
                  </div>
                </div>

                <!-- Daftar item pesanan -->
                <ul class="list-group list-group-flush border-top border-bottom mb-3">
                  <?php foreach ($items as $item): ?>
                    <?php $catatanItem = trim((string) ($item['notes'] ?? '')); ?>
                    <li class="list-group-item px-0 py-2">
                      <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                          <span class="fw-semibold"><?= (int) $item['quantity'] ?> &times; <?= e($item['menu_name']) ?></span>
                          <?php if ($catatanItem !== ''): ?>
                            <div class="small text-muted">Catatan: <?= e($catatanItem) ?></div>
                          <?php endif; ?>
                        </div>
                        <span class="small fw-semibold text-nowrap"><?= e(formatRupiah($item['subtotal'])) ?></span>
                      </div>
                    </li>
                  <?php endforeach; ?>
                </ul>

                <!-- Catatan pembeli jika ada -->
                <?php if ($catatanPembeli !== ''): ?>
                  <div class="alert alert-light border rounded-3 py-2 px-3 small mb-3">
                    <strong>Catatan Pembeli:</strong> <?= e($catatanPembeli) ?>
                  </div>
                <?php endif; ?>

                <!-- Total dan tombol aksi -->
                <div class="mt-auto d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2">
                  <div>
                    <span class="small text-muted d-block">Total Pesanan</span>
                    <span class="fw-bold fs-5 text-primary"><?= e(formatRupiah($order['total'])) ?></span>
                    <div class="small text-success fw-semibold mt-1">
                      Masuk saldo setelah Siap: <?= e(formatRupiah($order['subtotal'])) ?>
                    </div>
                  </div>

                  <form method="post"
                        action="<?= e(BASE_URL . 'backend/proses/order_status_update.php') ?>"
                        class="m-0"
                        data-konfirmasi="Pesanan sudah disiapkan? <?= e(formatRupiah($order['subtotal'])) ?> akan masuk ke saldo Anda.">
                    <input type="hidden" name="order_id" value="<?= (int) $order['id'] ?>">
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                      <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Tandai Siap Diambil
                    </button>
                  </form>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Bagian (b): Pesanan Menunggu Diambil (status: siap, hanya tampilan) -->
  <section aria-labelledby="judul-menunggu-diambil">
    <div class="d-flex align-items-center gap-2 mb-3">
      <h2 id="judul-menunggu-diambil" class="h5 fw-bold mb-0">Menunggu Diambil</h2>
      <span class="badge bg-success rounded-pill"><?= count($pesananSiap) ?></span>
    </div>

    <?php if (empty($pesananSiap)): ?>
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center text-muted py-4">
          <i class="bi bi-bag-check fs-2 d-block mb-2" aria-hidden="true"></i>
          <p class="mb-3 small">Tidak ada pesanan yang sedang menunggu diambil pembeli.</p>
          <a href="<?= e($urlHalaman) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
            <i class="bi bi-arrow-clockwise me-1" aria-hidden="true"></i>Muat Ulang
          </a>
        </div>
      </div>
    <?php else: ?>
      <div class="row g-3">
        <?php foreach ($pesananSiap as $order): ?>
          <?php
          $items = getOrderItems($order['id']);
          $jamAmbil = date('H:i', strtotime($order['pickup_time']));
          $catatanPembeli = trim((string) ($order['notes'] ?? ''));
          ?>
          <div class="col-12 col-lg-6">
            <article class="card border-0 shadow-sm rounded-4 h-100 border-start border-5 border-success">
              <div class="card-body d-flex flex-column p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                  <div>
                    <div class="small text-muted">Kode Pesanan</div>
                    <h3 class="h6 fw-bold mb-1"><?= e($order['order_code']) ?></h3>
                    <div class="small text-dark">
                      <i class="bi bi-person me-1" aria-hidden="true"></i><?= e($order['customer_name']) ?>
                    </div>
                  </div>

                  <div class="text-end d-flex flex-column align-items-end gap-1">
                    <span class="badge bg-success rounded-pill px-3 py-2">
                      <i class="bi bi-check-circle me-1" aria-hidden="true"></i>Siap Diambil
                    </span>
                    <span class="small fw-semibold text-primary">
                      <i class="bi bi-clock me-1" aria-hidden="true"></i>Ambil <?= e($jamAmbil) ?>
                    </span>
                  </div>
                </div>

                <ul class="list-group list-group-flush border-top border-bottom mb-3">
                  <?php foreach ($items as $item): ?>
                    <?php $catatanItem = trim((string) ($item['notes'] ?? '')); ?>
                    <li class="list-group-item px-0 py-2">
                      <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                          <span class="fw-semibold"><?= (int) $item['quantity'] ?> &times; <?= e($item['menu_name']) ?></span>
                          <?php if ($catatanItem !== ''): ?>
                            <div class="small text-muted">Catatan: <?= e($catatanItem) ?></div>
                          <?php endif; ?>
                        </div>
                        <span class="small fw-semibold text-nowrap"><?= e(formatRupiah($item['subtotal'])) ?></span>
                      </div>
                    </li>
                  <?php endforeach; ?>
                </ul>

                <?php if ($catatanPembeli !== ''): ?>
                  <div class="alert alert-light border rounded-3 py-2 px-3 small mb-3">
                    <strong>Catatan Pembeli:</strong> <?= e($catatanPembeli) ?>
                  </div>
                <?php endif; ?>

                <div class="mt-auto pt-2 d-flex justify-content-between align-items-center">
                  <span class="small text-muted">Total Pesanan</span>
                  <span class="fw-bold fs-5 text-primary"><?= e(formatRupiah($order['total'])) ?></span>
                </div>
              </div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</section>

<?php include '../../components/layout_mitra_bottom.php'; ?>
