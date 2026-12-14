<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

$cart = $_SESSION['cart'] ?? null;
if (!$cart || empty($cart['items'])) {
    redirect('frontend/pages/customer/cart.php');
}

require_once __DIR__ . '/../../../backend/models/warung.php';
require_once __DIR__ . '/../../../backend/models/menu.php';
require_once __DIR__ . '/../../../backend/models/setting.php';

$items = $cart['items'];
$grupWarung = [];
$subtotal = 0;

foreach ($items as $item) {
    $wId = (int) ($item['warung_id'] ?? ($cart['warung_id'] ?? 0));
    if ($wId <= 0 && !empty($item['menu_id'])) {
        $menuDb = getMenuById((int) $item['menu_id']);
        $wId = (int) ($menuDb['warung_id'] ?? 0);
    }

    if (!isset($grupWarung[$wId])) {
        $namaW = trim((string) ($item['warung_name'] ?? ''));
        $lokasiW = '';
        if ($wId > 0) {
            $warungDb = getWarungById($wId);
            if ($namaW === '') {
                $namaW = $warungDb['name'] ?? 'Warung';
            }
            $lokasiW = trim((string) ($warungDb['canteen_name'] ?? ''));
        }
        $grupWarung[$wId] = [
            'warung_name' => $namaW !== '' ? $namaW : 'Warung',
            'canteen_name' => $lokasiW,
            'items' => [],
        ];
    }

    $grupWarung[$wId]['items'][] = $item;
    $subtotal += ((int) ($item['harga'] ?? 0)) * ((int) ($item['qty'] ?? 0));
}

$jumlahWarung = count($grupWarung);
$biayaLayanan = (int) getServiceFee();
$total = $subtotal + $biayaLayanan;

// Buat slot waktu pengambilan (+15, +30, +45 menit) dibulatkan ke kelipatan 5 menit ke atas
$sekarang = time();
$slotPickup = [];
foreach ([15, 30, 45] as $tambahMenit) {
    $timestampSlot = (int) (ceil(($sekarang + ($tambahMenit * 60)) / 300) * 300);
    $jamFormat = date('H:i', $timestampSlot);
    $slotPickup[$jamFormat] = $jamFormat . ' (+' . $tambahMenit . ' menit)';
}

$judul        = 'Checkout - KantinGO';
$judulHalaman = 'Checkout Pesanan';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/cart.php';
$menuAktif    = 'cart';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Ringkasan dan Form Checkout">
    <div class="row g-4">
      <!-- Ringkasan Pesanan -->
      <div class="col-12 col-lg-7">
        <div class="card card-kg p-3 p-md-4">
          <div class="border-bottom pb-2 mb-3">
            <span class="text-muted small d-block">Ringkasan Pesanan</span>
            <h2 class="h6 fw-bold mb-0">
              <i class="bi bi-shop text-primary me-1"></i><?= e((string) $jumlahWarung) ?> Warung
            </h2>
          </div>

          <?php foreach ($grupWarung as $grup) : ?>
            <div class="mb-3">
              <h3 class="small fw-bold text-primary mb-2">
                <i class="bi bi-shop me-1"></i><?= e($grup['warung_name']) ?>
                <?php if ($grup['canteen_name'] !== '') : ?>
                  <span class="text-muted fw-normal ms-1">
                    · <i class="bi bi-geo-alt me-1"></i><?= e($grup['canteen_name']) ?>
                  </span>
                <?php endif; ?>
              </h3>
              <ul class="list-group list-group-flush">
                <?php foreach ($grup['items'] as $item) : ?>
                  <?php
                  $qty = (int) ($item['qty'] ?? 1);
                  $harga = (int) ($item['harga'] ?? 0);
                  $catatan = trim((string) ($item['catatan'] ?? ''));
                  ?>
                  <li class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                    <div>
                      <div class="fw-semibold"><?= e($item['nama'] ?? '') ?></div>
                      <div class="text-muted small"><?= e((string) $qty) ?> x <?= e(formatRupiah($harga)) ?></div>
                      <?php if ($catatan !== '') : ?>
                        <div class="text-muted small">Catatan: <?= e($catatan) ?></div>
                      <?php endif; ?>
                    </div>
                    <span class="fw-semibold text-nowrap"><?= e(formatRupiah($harga * $qty)) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>

          <div class="d-flex justify-content-between mb-2 small">
            <span class="text-muted">Subtotal</span>
            <span class="fw-semibold"><?= e(formatRupiah($subtotal)) ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2 small">
            <span class="text-muted">Biaya Layanan</span>
            <span class="fw-semibold"><?= e(formatRupiah($biayaLayanan)) ?></span>
          </div>
          <hr>
          <div class="d-flex justify-content-between align-items-center">
            <span class="fw-bold">Total Pembayaran</span>
            <span class="h5 fw-bold text-primary mb-0"><?= e(formatRupiah($total)) ?></span>
          </div>
        </div>
      </div>

      <!-- Form Jam Ambil & Catatan -->
      <div class="col-12 col-lg-5">
        <div class="card card-kg p-3 p-md-4">
          <h2 class="h6 fw-bold mb-3">Detail Pengambilan</h2>

          <form action="<?= e(BASE_URL . 'backend/proses/checkout_proses.php') ?>"
                method="POST"
                class="needs-validation"
                novalidate>
            <div class="mb-3">
              <label for="pickup_time" class="form-label fw-semibold">Jam Pengambilan</label>
              <select name="pickup_time" id="pickup_time" class="form-select" required>
                <option value="" selected disabled>Pilih jam pengambilan...</option>
                <?php foreach ($slotPickup as $nilaiJam => $labelJam) : ?>
                  <option value="<?= e($nilaiJam) ?>"><?= e($labelJam) ?></option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback">Silakan pilih jam pengambilan pesanan.</div>
            </div>

            <div class="mb-4">
              <label for="notes" class="form-label fw-semibold">Catatan Pesanan (Opsional)</label>
              <textarea name="notes"
                        id="notes"
                        class="form-control"
                        rows="3"
                        maxlength="255"
                        placeholder="Contoh: Sambal dipisah, ambil tepat waktu"></textarea>
            </div>

            <button type="submit" class="btn btn-kg rounded-pill w-100 py-2">
              <i class="bi bi-bag-check me-1"></i> Buat Pesanan
            </button>
          </form>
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
