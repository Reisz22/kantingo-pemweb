<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/kantin.php';
require_once __DIR__ . '/../../../backend/models/warung.php';

$kantinId     = !empty($_GET['kantin']) ? (int) $_GET['kantin'] : null;
$daftarKantin = getAllCanteens(true);
$daftarWarung = getApprovedWarungs('', $kantinId);

$judul        = 'Daftar Warung - KantinGO';
$judulHalaman = 'Daftar Warung';
$menuAktif    = 'warung';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <!-- Filter Gedung Kantin -->
  <section class="container mb-3" aria-label="Filter Kantin">
    <div class="d-flex gap-2 overflow-auto pb-1">
      <a href="<?= e(BASE_URL . 'frontend/pages/customer/warung.php') ?>"
         class="btn btn-sm rounded-pill text-nowrap <?= $kantinId === null ? 'btn-kg' : 'btn-outline-primary bg-white' ?>">
        Semua Kantin
      </a>
      <?php foreach ($daftarKantin as $kantin) : ?>
        <?php $aktif = ($kantinId === (int) $kantin['id']); ?>
        <a href="<?= e(BASE_URL . 'frontend/pages/customer/warung.php?kantin=' . (int) $kantin['id']) ?>"
           class="btn btn-sm rounded-pill text-nowrap <?= $aktif ? 'btn-kg' : 'btn-outline-primary bg-white' ?>">
          <?= e($kantin['name']) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Grid Daftar Warung -->
  <section class="container mb-4">
    <?php if (empty($daftarWarung)) : ?>
      <div class="card card-kg p-5 text-center">
        <i class="bi bi-shop fs-1 text-muted mb-2"></i>
        <p class="text-muted mb-0">Belum ada warung aktif di kantin ini.</p>
      </div>
    <?php else : ?>
      <div class="row g-3">
        <?php foreach ($daftarWarung as $warung) : ?>
          <div class="col-12 col-sm-6 col-lg-4">
            <?php require __DIR__ . '/../../components/warung_card.php'; ?>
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