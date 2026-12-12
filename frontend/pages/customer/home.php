<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/kategori.php';
require_once __DIR__ . '/../../../backend/models/menu.php';
require_once __DIR__ . '/../../../backend/models/warung.php';

$daftarKategori = getAllCategories();
$menuPopuler    = getPopularMenus(6);
$daftarWarung   = getApprovedWarungs();

$judul     = 'Beranda - KantinGO';
$menuAktif = 'home';
$kembali   = 'frontend/pages/customer/home.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/home_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>
  <?php require __DIR__ . '/../../components/search_bar.php'; ?>
  <?php require __DIR__ . '/../../components/category_list.php'; ?>

  <!-- Section Menu Populer -->
  <section class="container mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 fw-bold mb-0">Menu Populer</h2>
      <a href="<?= e(BASE_URL . 'frontend/pages/customer/search.php') ?>" class="small text-decoration-none">Lihat semua</a>
    </div>
    <div class="row g-3">
      <?php foreach ($menuPopuler as $menu) : ?>
        <div class="col-6 col-md-4 col-lg-3">
          <?php require __DIR__ . '/../../components/menu_card.php'; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Section Daftar Warung -->
  <section class="container mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 fw-bold mb-0">Warung Pilihan</h2>
      <a href="<?= e(BASE_URL . 'frontend/pages/customer/warung.php') ?>" class="small text-decoration-none">Semua warung</a>
    </div>
    <div class="row g-3">
      <?php foreach ($daftarWarung as $warung) : ?>
        <div class="col-12 col-sm-6 col-lg-4">
          <?php require __DIR__ . '/../../components/warung_card.php'; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</main>
<?php
require_once __DIR__ . '/../../components/footer.php';
require_once __DIR__ . '/../../components/bottom_nav.php';
require_once __DIR__ . '/../../components/scripts.php';
?>