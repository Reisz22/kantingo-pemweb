<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/warung.php';
require_once __DIR__ . '/../../../backend/models/menu.php';
require_once __DIR__ . '/../../../backend/models/setting.php';

$cart = $_SESSION['cart'] ?? ['items' => []];
$items = $cart['items'] ?? [];

// Kelompokkan item keranjang berdasarkan warung_id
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

$judul        = 'Keranjang - KantinGO';
$judulHalaman = 'Keranjang Belanja';
$menuAktif    = 'cart';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/warung.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Isi Keranjang">
    <?php if (empty($items)) : ?>
      <!-- Tampilan saat keranjang masih kosong -->
      <div class="card card-kg p-5 text-center">
        <i class="bi bi-cart-x fs-1 text-muted mb-2"></i>
        <h2 class="h5 fw-bold mb-1">Keranjang Masih Kosong</h2>
        <p class="text-muted mb-3">Yuk pilih makanan atau minuman favoritmu dari warung yang tersedia.</p>
        <div>
          <a href="<?= e(BASE_URL . 'frontend/pages/customer/warung.php') ?>" class="btn btn-kg rounded-pill px-4">
            <i class="bi bi-shop me-1"></i> Lihat Warung
          </a>
        </div>
      </div>
    <?php else : ?>
      <div class="row g-4">
        <!-- Daftar Item Keranjang -->
        <div class="col-12 col-lg-8">
          <div class="card card-kg p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
              <div>
                <span class="text-muted small d-block">Total Warung</span>
                <h2 class="h6 fw-bold mb-0">
                  <i class="bi bi-shop text-primary me-1"></i><?= e((string) $jumlahWarung) ?> Warung Dipilih
                </h2>
              </div>

              <!-- Form kosongkan seluruh keranjang -->
              <form action="<?= e(BASE_URL . 'backend/proses/keranjang_proses.php') ?>"
                    method="POST"
                    data-konfirmasi="Kosongkan semua item di keranjang?">
                <input type="hidden" name="aksi" value="kosongkan">
                <input type="hidden" name="kembali" value="frontend/pages/customer/cart.php">
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                  <i class="bi bi-trash me-1"></i>Kosongkan
                </button>
              </form>
            </div>

            <!-- Menampilkan setiap menu per warung -->
            <div class="d-flex flex-column gap-4">
              <?php foreach ($grupWarung as $wId => $grup) : ?>
                <div>
                  <h3 class="h6 fw-bold text-primary mb-2">
                    <i class="bi bi-shop me-1"></i><?= e($grup['warung_name']) ?>
                    <?php if ($grup['canteen_name'] !== '') : ?>
                      <span class="text-muted fw-normal small ms-1">
                        · <i class="bi bi-geo-alt me-1"></i><?= e($grup['canteen_name']) ?>
                      </span>
                    <?php endif; ?>
                  </h3>
                  <div class="d-flex flex-column gap-3">
                    <?php foreach ($grup['items'] as $item) : ?>
                      <?php
                      $menuId = (int) ($item['menu_id'] ?? 0);
                      $harga = (int) ($item['harga'] ?? 0);
                      $qty = (int) ($item['qty'] ?? 1);
                      $catatan = trim((string) ($item['catatan'] ?? ''));
                      ?>
                      <article class="border rounded-4 p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                          <div>
                            <h4 class="h6 fw-bold mb-1"><?= e($item['nama'] ?? '') ?></h4>
                            <p class="text-primary fw-semibold small mb-0"><?= e(formatRupiah($harga)) ?></p>
                            <?php if ($catatan !== '') : ?>
                              <p class="text-muted small mb-0 mt-1">
                                <i class="bi bi-pencil-square me-1"></i><?= e($catatan) ?>
                              </p>
                            <?php endif; ?>
                          </div>
                          <span class="fw-bold text-nowrap"><?= e(formatRupiah($harga * $qty)) ?></span>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top">
                          <!-- Form ubah jumlah item (otomatis tersimpan saat diubah) -->
                          <form action="<?= e(BASE_URL . 'backend/proses/keranjang_proses.php') ?>"
                                method="POST"
                                data-auto-submit="true"
                                class="d-flex align-items-center gap-2">
                            <input type="hidden" name="aksi" value="update_qty">
                            <input type="hidden" name="menu_id" value="<?= e((string) $menuId) ?>">
                            <input type="hidden" name="kembali" value="frontend/pages/customer/cart.php">
                            <?php
                            $stepperName  = 'qty';
                            $stepperValue = $qty;
                            $stepperMin   = 1;
                            $stepperMax   = 20;
                            require __DIR__ . '/../../components/qty_stepper.php';
                            ?>
                          </form>

                          <!-- Form hapus satu item -->
                          <form action="<?= e(BASE_URL . 'backend/proses/keranjang_proses.php') ?>"
                                method="POST"
                                data-konfirmasi="Hapus item ini dari keranjang?">
                            <input type="hidden" name="aksi" value="hapus">
                            <input type="hidden" name="menu_id" value="<?= e((string) $menuId) ?>">
                            <input type="hidden" name="kembali" value="frontend/pages/customer/cart.php">
                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                              <i class="bi bi-trash me-1"></i>Hapus
                            </button>
                          </form>
                        </div>
                      </article>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Ringkasan Pembayaran -->
        <div class="col-12 col-lg-4">
          <aside class="card card-kg p-3 p-md-4">
            <h2 class="h6 fw-bold mb-3">Ringkasan Belanja</h2>
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Subtotal</span>
              <span class="fw-semibold"><?= e(formatRupiah($subtotal)) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2 small">
              <span class="text-muted">Biaya Layanan</span>
              <span class="fw-semibold"><?= e(formatRupiah($biayaLayanan)) ?></span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="fw-bold">Total</span>
              <span class="h5 fw-bold text-primary mb-0"><?= e(formatRupiah($total)) ?></span>
            </div>
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/checkout.php') ?>"
               class="btn btn-kg rounded-pill w-100 py-2">
              Lanjut ke Checkout <i class="bi bi-arrow-right ms-1"></i>
            </a>
          </aside>
        </div>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php
require_once __DIR__ . '/../../components/footer.php';
require_once __DIR__ . '/../../components/bottom_nav.php';
require_once __DIR__ . '/../../components/scripts.php';
?>
