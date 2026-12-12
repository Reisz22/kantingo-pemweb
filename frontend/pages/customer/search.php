<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/kategori.php';
require_once __DIR__ . '/../../../backend/models/menu.php';
require_once __DIR__ . '/../../../backend/models/warung.php';

$keyword    = trim($_GET['q'] ?? '');
$kategoriId = !empty($_GET['kategori']) ? (int) $_GET['kategori'] : null;

$daftarKategori = getAllCategories();
$hasilMenu      = searchMenus($keyword, $kategoriId);
$hasilWarung    = $keyword !== '' ? getApprovedWarungs($keyword) : [];

$judul        = 'Pencarian - KantinGO';
$judulHalaman = 'Cari Menu & Warung';
$menuAktif    = 'home';
$kembali      = 'frontend/pages/customer/search.php?' . http_build_query($_GET);

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>
  <?php require __DIR__ . '/../../components/search_bar.php'; ?>
  <?php require __DIR__ . '/../../components/category_list.php'; ?>

  <section class="container mb-4">
    <?php if (empty($hasilMenu) && empty($hasilWarung)) : ?>
      <div class="card card-kg p-5 text-center">
        <i class="bi bi-search fs-1 text-muted mb-2"></i>
        <h2 class="h6 fw-bold">Yah, hasil tidak ditemukan</h2>
        <p class="small text-muted mb-3">Coba kata kunci lain atau pilih kategori menu yang tersedia.</p>
        <div>
          <a href="<?= e(BASE_URL . 'frontend/pages/customer/home.php') ?>" class="btn btn-kg btn-sm px-4">Kembali ke Beranda</a>
        </div>
      </div>
    <?php else : ?>
      <?php if (!empty($hasilMenu)) : ?>
        <h2 class="h5 fw-bold mb-3">Hasil Menu (<?= count($hasilMenu) ?>)</h2>
        <div class="row g-3 mb-4">
          <?php foreach ($hasilMenu as $menu) : ?>
            <div class="col-6 col-md-4 col-lg-3">
              <?php require __DIR__ . '/../../components/menu_card.php'; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($hasilWarung)) : ?>
        <h2 class="h5 fw-bold mb-3">Warung Cocok (<?= count($hasilWarung) ?>)</h2>
        <div class="row g-3">
          <?php foreach ($hasilWarung as $warung) : ?>
            <div class="col-12 col-sm-6 col-lg-4">
              <?php require __DIR__ . '/../../components/warung_card.php'; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </section>
</main>
<?php
require_once __DIR__ . '/../../components/footer.php';
require_once __DIR__ . '/../../components/bottom_nav.php';
require_once __DIR__ . '/../../components/scripts.php';
?>