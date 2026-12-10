<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/warung.php';
require_once __DIR__ . '/../../../backend/models/menu.php';
require_once __DIR__ . '/../../../backend/models/review.php';

$id     = (int) ($_GET['id'] ?? 0);
$warung = $id > 0 ? getWarungById($id) : null;

if (!$warung) {
  setFlash('error', 'Warung tidak ditemukan.');
  header('Location: ' . BASE_URL . 'frontend/pages/customer/warung.php');
  exit;
}

$daftarMenu   = getMenusByWarung($id);
$daftarUlasan = getReviewsByWarung($id);
$isBuka       = (int) ($warung['is_open'] ?? 0) === 1;

$judul        = $warung['name'] . ' - KantinGO';
$judulHalaman = $warung['name'];
$menuAktif    = 'warung';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/warung.php';
$kembali      = 'frontend/pages/customer/detail-warung.php?id=' . $id;

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
require_once __DIR__ . '/../../components/flash_toast.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>

  <!-- Info Warung -->
  <section class="container mb-4">
    <div class="card card-kg p-3 p-md-4">
      <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center">
        <?php if (!empty($warung['logo_path'])) : ?>
          <img src="<?= e(BASE_URL . 'backend/uploads/' . $warung['logo_path']) ?>"
               alt="<?= e($warung['name']) ?>" class="rounded-4 object-fit-cover" style="width: 96px; height: 96px;">
        <?php else : ?>
          <div class="bg-light rounded-4 d-flex align-items-center justify-content-center text-muted" style="width: 96px; height: 96px;">
            <i class="bi bi-image fs-2"></i>
          </div>
        <?php endif; ?>

        <div class="flex-grow-1">
          <div class="d-flex align-items-center gap-2 mb-1">
            <h2 class="h5 fw-bold mb-0"><?= e($warung['name']) ?></h2>
            <span class="badge rounded-pill <?= $isBuka ? 'text-bg-success' : 'text-bg-secondary' ?>">
              <?= $isBuka ? 'Buka' : 'Tutup' ?>
            </span>
          </div>
          <p class="small text-muted mb-2"><?= e($warung['description'] ?? 'Menyediakan aneka makanan & minuman kampus.') ?></p>
          <div class="d-flex flex-wrap gap-3 small text-muted">
            <span><i class="bi bi-geo-alt me-1"></i><?= e($warung['canteen_name'] ?? '-') ?></span>
            <span><i class="bi bi-clock me-1"></i><?= e($warung['opening_hours'] ?? '-') ?></span>
            <span><i class="bi bi-hourglass-split me-1"></i>±<?= e((string) ($warung['estimated_minutes'] ?? 15)) ?> mnt</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Daftar Menu Warung -->
  <section class="container mb-4">
    <h2 class="h5 fw-bold mb-3">Daftar Menu</h2>
    <?php if (empty($daftarMenu)) : ?>
      <div class="card card-kg p-4 text-center text-muted">Belum ada menu tersedia di warung ini.</div>
    <?php else : ?>
      <div class="row g-3">
        <?php foreach ($daftarMenu as $menu) : ?>
          <div class="col-6 col-md-4 col-lg-3">
            <?php require __DIR__ . '/../../components/menu_card.php'; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>

  <!-- Ulasan Pembeli -->
  <section class="container mb-4">
    <h2 class="h5 fw-bold mb-3">Ulasan Pembeli</h2>
    <?php if (empty($daftarUlasan)) : ?>
      <div class="card card-kg p-4 text-center text-muted small">Belum ada ulasan untuk warung ini.</div>
    <?php else : ?>
      <div class="d-grid gap-2">
        <?php foreach ($daftarUlasan as $ulasan) : ?>
          <article class="card card-kg p-3">
            <div class="d-flex justify-content-between mb-1">
              <strong class="small"><?= e($ulasan['user_name'] ?? 'Pembeli') ?></strong>
              <span class="small text-warning fw-semibold">
                <i class="bi bi-star-fill"></i> <?= e((string) ($ulasan['rating'] ?? 5)) ?>
              </span>
            </div>
            <p class="small text-muted mb-0"><?= e($ulasan['comment'] ?? '') ?></p>
          </article>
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