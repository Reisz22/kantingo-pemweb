<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/menu.php';

$id   = (int) ($_GET['id'] ?? 0);
$menu = $id > 0 ? getMenuById($id) : null;

if (!$menu) {
  setFlash('error', 'Menu tidak ditemukan.');
  header('Location: ' . BASE_URL . 'frontend/pages/customer/home.php');
  exit;
}

$tersedia   = (int) ($menu['is_available'] ?? 0) === 1;
$warungBuka = (int) ($menu['warung_is_open'] ?? 1) === 1;
$bisaPesan  = $tersedia && $warungBuka;

$judul        = $menu['name'] . ' - KantinGO';
$judulHalaman = 'Detail Menu';
$menuAktif    = 'warung';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/detail-warung.php?id=' . (int) $menu['warung_id'];

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
require_once __DIR__ . '/../../components/flash_toast.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>

  <section class="container mb-4">
    <div class="card card-kg overflow-hidden mx-auto" style="max-width: 720px;">
      <?php if (!empty($menu['image_path'])) : ?>
        <img src="<?= e(BASE_URL . 'backend/uploads/' . $menu['image_path']) ?>"
             alt="<?= e($menu['name']) ?>" class="w-100 object-fit-cover" style="max-height: 280px;">
      <?php else : ?>
        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 220px;">
          <i class="bi bi-image display-4"></i>
        </div>
      <?php endif; ?>

      <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="badge rounded-pill text-bg-light border text-primary">
            <?= e($menu['category_name'] ?? 'Menu') ?>
          </span>
          <span class="small text-muted"><?= e($menu['warung_name'] ?? '') ?></span>
        </div>

        <h2 class="h4 fw-bold mb-1"><?= e($menu['name']) ?></h2>
        <p class="h5 fw-bold text-primary mb-3"><?= e(formatRupiah((int) $menu['price'])) ?></p>
        <p class="small text-muted mb-4"><?= e($menu['description'] ?? 'Tidak ada deskripsi tambahan.') ?></p>

        <form action="<?= e(BASE_URL . 'backend/proses/keranjang_proses.php') ?>" method="POST">
          <input type="hidden" name="aksi" value="tambah">
          <input type="hidden" name="menu_id" value="<?= (int) $menu['id'] ?>">
          <input type="hidden" name="kembali" value="<?= e('frontend/pages/customer/detail-warung.php?id=' . (int) $menu['warung_id']) ?>">

          <div class="mb-3 d-flex justify-content-between align-items-center">
            <span class="fw-medium">Jumlah Pesanan</span>
            <?php
            // Set variabel kontrak stepper milik Jeremy
            $stepperName  = 'qty';
            $stepperValue = 1;
            $stepperMin   = 1;
            $stepperMax   = 20;
            require __DIR__ . '/../../components/qty_stepper.php';
            ?>
          </div>

          <div class="mb-4">
            <label for="catatan" class="form-label fw-medium">Catatan (opsional)</label>
            <input type="text" id="catatan" name="catatan" class="form-control rounded-3"
                   placeholder="Contoh: tidak pedas, es dipisah" maxlength="120">
          </div>

          <button type="submit" class="btn btn-kg w-100 py-2" <?= $bisaPesan ? '' : 'disabled' ?>>
            <?= $bisaPesan ? 'Tambah ke Keranjang' : 'Menu Sedang Tidak Tersedia / Warung Tutup' ?>
          </button>
        </form>
      </div>
    </div>
  </section>
</main>
<?php
require_once __DIR__ . '/../../components/footer.php';
require_once __DIR__ . '/../../components/bottom_nav.php';
require_once __DIR__ . '/../../components/scripts.php';
?>