<?php
// Halaman mitra: daftar menu milik warung
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/menu.php';

// Guard: wajib mitra yang warungnya sudah disetujui
wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$daftarMenu = $warung ? getMenusByWarung($warung['id']) : [];

$judul = 'Kelola Menu — KantinGO';
$menuAktif = 'menu';

include '../../components/layout_mitra_top.php';
?>

<section aria-labelledby="judul-menu-mitra">
  <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h1 id="judul-menu-mitra" class="h4 fw-bold mb-1">Daftar Menu Warung</h1>
      <p class="text-muted small mb-0">Kelola makanan dan minuman yang dijual di warung Anda.</p>
    </div>
    <a href="<?= e(BASE_URL . 'frontend/pages/mitra/menu-form.php') ?>" class="btn btn-primary rounded-pill px-4">
      <i class="bi bi-plus-lg me-1"></i>Tambah Menu
    </a>
  </header>

  <?php if (empty($daftarMenu)): ?>
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body text-center text-muted py-5">
        <i class="bi bi-grid fs-1 d-block mb-2" aria-hidden="true"></i>
        Belum ada menu. Klik <strong>Tambah Menu</strong> untuk mulai menambahkan produk.
      </div>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($daftarMenu as $menu): ?>
        <?php
        $tersedia = !empty($menu['is_available']);
        $imagePath = $menu['image_path'] ?? '';
        ?>
        <div class="col-md-6 col-lg-4">
          <article class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
            <div class="d-flex p-3 gap-3">
              <!-- Foto Menu atau Placeholder -->
              <?php if ($imagePath !== ''): ?>
                <img src="<?= e(urlGambar($imagePath)) ?>"
                     alt="<?= e($menu['name']) ?>"
                     class="rounded-3 object-fit-cover flex-shrink-0"
                     style="width: 88px; height: 88px;">
              <?php else: ?>
                <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center text-muted flex-shrink-0"
                     style="width: 88px; height: 88px;">
                  <i class="bi bi-image fs-3" aria-hidden="true"></i>
                </div>
              <?php endif; ?>

              <div class="flex-grow-1 min-w-0">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                  <h2 class="h6 fw-bold mb-0 min-w-0 text-break"><?= e($menu['name']) ?></h2>
                  <span class="badge rounded-pill flex-shrink-0 <?= $tersedia ? 'bg-success' : 'bg-secondary' ?>">
                    <?= $tersedia ? 'Tersedia' : 'Habis' ?>
                  </span>
                </div>

                <div class="small text-muted mb-1 text-break"><?= e($menu['category_name'] ?? '-') ?></div>
                <div class="fw-bold text-primary"><?= e(formatRupiah($menu['price'])) ?></div>
              </div>
            </div>

            <?php if (!empty($menu['description'])): ?>
              <div class="px-3 pb-2 small text-muted text-break"><?= e($menu['description']) ?></div>
            <?php endif; ?>

            <div class="card-footer bg-white border-top-0 pt-0 pb-3 px-3 mt-auto d-flex justify-content-end gap-2">
              <a href="<?= e(BASE_URL . 'frontend/pages/mitra/menu-form.php?id=' . (int) $menu['id']) ?>"
                 class="btn btn-sm btn-outline-primary rounded-pill px-3">
                <i class="bi bi-pencil me-1"></i>Edit
              </a>

              <form method="post"
                    action="<?= e(BASE_URL . 'backend/proses/menu_hapus.php') ?>"
                    class="m-0"
                    data-konfirmasi="Yakin hapus menu ini?">
                <input type="hidden" name="id" value="<?= (int) $menu['id'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                  <i class="bi bi-trash me-1"></i>Hapus
                </button>
              </form>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php include '../../components/layout_mitra_bottom.php'; ?>
