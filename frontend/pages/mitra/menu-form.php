<?php
// Halaman mitra: form tambah atau edit menu dalam satu file
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/menu.php';
require_once '../../../backend/models/kategori.php';

// Guard: wajib mitra yang warungnya sudah disetujui
wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$daftarKategori = getAllCategories();

// Cek apakah mode edit (?id=...) atau tambah
$menu = null;
$modeEdit = false;

if (isset($_GET['id']) && $_GET['id'] !== '') {
    $menu = getMenuById((int) $_GET['id']);

    // Tolak akses jika menu tidak ditemukan atau bukan milik warung user yang login
    if (!$menu || !$warung || (int) $menu['warung_id'] !== (int) $warung['id']) {
        flash('error', 'Menu tidak ditemukan atau bukan milik warung Anda.');
        redirect('frontend/pages/mitra/menu.php');
    }

    $modeEdit = true;
}

$imagePath = $menu['image_path'] ?? '';
$tersedia = $modeEdit ? !empty($menu['is_available']) : true;

$judul = ($modeEdit ? 'Edit Menu' : 'Tambah Menu') . ' — KantinGO';
$menuAktif = 'menu';

include '../../components/layout_mitra_top.php';
?>

<section class="row justify-content-center" aria-labelledby="judul-form-menu">
  <div class="col-lg-8">
    <header class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <h1 id="judul-form-menu" class="h4 fw-bold mb-1"><?= $modeEdit ? 'Edit Menu' : 'Tambah Menu Baru' ?></h1>
        <p class="text-muted small mb-0">Lengkapi detail menu yang akan ditampilkan kepada pembeli.</p>
      </div>
      <a href="<?= e(BASE_URL . 'frontend/pages/mitra/menu.php') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i>Kembali
      </a>
    </header>

    <article class="card border-0 shadow-sm rounded-4">
      <div class="card-body p-4">
        <form method="post"
              action="<?= e(BASE_URL . 'backend/proses/menu_simpan.php') ?>"
              enctype="multipart/form-data"
              class="needs-validation"
              novalidate>
          <input type="hidden" name="id" value="<?= $modeEdit ? (int) $menu['id'] : '' ?>">

          <div class="mb-3">
            <label for="menuName" class="form-label fw-semibold">Nama Menu</label>
            <input type="text"
                   class="form-control rounded-3"
                   id="menuName"
                   name="name"
                   value="<?= e($menu['name'] ?? '') ?>"
                   placeholder="Contoh: Nasi Goreng Spesial"
                   required>
            <div class="invalid-feedback">Nama menu wajib diisi.</div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-6">
              <label for="menuCategory" class="form-label fw-semibold">Kategori</label>
              <select class="form-select rounded-3" id="menuCategory" name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($daftarKategori as $kat): ?>
                  <option value="<?= (int) $kat['id'] ?>"
                          <?= ((int) ($menu['category_id'] ?? 0) === (int) $kat['id']) ? 'selected' : '' ?>>
                    <?= e($kat['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback">Pilih salah satu kategori.</div>
            </div>

            <div class="col-sm-6">
              <label for="menuPrice" class="form-label fw-semibold">Harga (Rp)</label>
              <input type="number"
                     class="form-control rounded-3"
                     id="menuPrice"
                     name="price"
                     min="0"
                     value="<?= $modeEdit ? (int) $menu['price'] : '' ?>"
                     placeholder="Contoh: 15000"
                     required>
              <div class="invalid-feedback">Harga wajib diisi (minimal 0).</div>
            </div>
          </div>

          <div class="mb-3">
            <label for="menuDescription" class="form-label fw-semibold">Deskripsi</label>
            <textarea class="form-control rounded-3"
                      id="menuDescription"
                      name="description"
                      rows="3"
                      placeholder="Keterangan singkat porsi atau isian menu"><?= e($menu['description'] ?? '') ?></textarea>
          </div>

          <div class="mb-3">
            <label for="menuImage" class="form-label fw-semibold">Foto Menu</label>
            <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
              <?php if ($imagePath !== ''): ?>
                <img id="previewMenu"
                     src="<?= e(BASE_URL . 'backend/uploads/' . $imagePath) ?>"
                     alt="Foto <?= e($menu['name'] ?? 'Menu') ?>"
                     class="rounded-3 border object-fit-cover"
                     style="width: 110px; height: 110px;">
              <?php else: ?>
                <div class="bg-light border rounded-3 d-flex align-items-center justify-content-center text-muted"
                     style="width: 110px; height: 110px;">
                  <i class="bi bi-image fs-2" aria-hidden="true"></i>
                </div>
                <img id="previewMenu"
                     src=""
                     alt="Preview Foto Menu"
                     class="rounded-3 border object-fit-cover d-none"
                     style="width: 110px; height: 110px;">
              <?php endif; ?>

              <div class="flex-grow-1">
                <input type="file"
                       class="form-control rounded-3"
                       id="menuImage"
                       name="image"
                       accept="image/*"
                       data-preview="#previewMenu">
                <div class="form-text">Format JPG, PNG, atau WEBP (maks. 2 MB).</div>
              </div>
            </div>
          </div>

          <div class="form-check form-switch mb-4">
            <input class="form-check-input"
                   type="checkbox"
                   id="menuAvailable"
                   name="is_available"
                   value="1"
                   <?= $tersedia ? 'checked' : '' ?>>
            <label class="form-check-label" for="menuAvailable">Menu tersedia untuk dipesan</label>
          </div>

          <div class="d-flex justify-content-end gap-2">
            <a href="<?= e(BASE_URL . 'frontend/pages/mitra/menu.php') ?>" class="btn btn-light rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-primary rounded-pill px-4">
              <i class="bi bi-save me-1"></i><?= $modeEdit ? 'Simpan Perubahan' : 'Simpan Menu' ?>
            </button>
          </div>
        </form>
      </div>
    </article>
  </div>
</section>

<?php include '../../components/layout_mitra_bottom.php'; ?>
