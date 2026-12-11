<?php
// Halaman mitra: toggle buka/tutup warung dan edit profil warung
require_once '../../../backend/includes/session.php';

// Guard: wajib mitra yang warungnya sudah disetujui
wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$sedangBuka = !empty($warung['is_open']);
$logoPath = $warung['logo_path'] ?? '';

$judul = 'Profil Warung — KantinGO';
$menuAktif = 'warung';

include '../../components/layout_mitra_top.php';
?>

<section aria-labelledby="judul-warung">
  <header class="mb-4">
    <h1 id="judul-warung" class="h4 fw-bold mb-1">Pengaturan Warung</h1>
    <p class="text-muted small mb-0">Atur status operasional buka/tutup dan informasi profil warung Anda.</p>
  </header>

  <!-- Kartu Toggle Buka/Tutup Warung yang Mencolok -->
  <article class="card border-0 shadow-sm rounded-4 mb-4 <?= $sedangBuka ? 'border-start border-5 border-success' : 'border-start border-5 border-secondary' ?>">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3 p-4">
      <div>
        <div class="small text-muted mb-1">Status Operasional Saat Ini</div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge rounded-pill fs-6 px-3 py-2 <?= $sedangBuka ? 'bg-success' : 'bg-secondary' ?>">
            <i class="bi <?= $sedangBuka ? 'bi-shop' : 'bi-shop-window' ?> me-1"></i>
            <?= $sedangBuka ? 'Warung Sedang BUKA' : 'Warung Sedang TUTUP' ?>
          </span>
        </div>
      </div>

      <!-- Form kecil tanpa field untuk mengubah status buka/tutup warung -->
      <form method="post" action="<?= e(BASE_URL . 'backend/proses/warung_toggle.php') ?>" class="m-0">
        <button type="submit" class="btn rounded-pill px-4 py-2 fw-semibold <?= $sedangBuka ? 'btn-outline-danger' : 'btn-success' ?>">
          <i class="bi <?= $sedangBuka ? 'bi-power' : 'bi-check-circle' ?> me-1"></i>
          <?= $sedangBuka ? 'Tutup Warung' : 'Buka Warung' ?>
        </button>
      </form>
    </div>
  </article>

  <!-- Form Profil Warung -->
  <article class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
      <h2 class="h6 fw-bold mb-3">Profil & Jam Operasional</h2>

      <form method="post"
            action="<?= e(BASE_URL . 'backend/proses/warung_update.php') ?>"
            enctype="multipart/form-data"
            class="needs-validation"
            novalidate>
        <div class="row g-3">
          <div class="col-md-4 text-center">
            <label class="form-label fw-semibold d-block">Logo Warung</label>
            <div class="d-flex justify-content-center mb-2">
              <?php if ($logoPath !== ''): ?>
                <img id="previewLogo"
                     src="<?= e(BASE_URL . 'backend/uploads/' . $logoPath) ?>"
                     alt="Logo <?= e($warung['name'] ?? 'Warung') ?>"
                     class="rounded-4 border object-fit-cover"
                     style="width: 140px; height: 140px;">
              <?php else: ?>
                <div class="bg-light border rounded-4 d-flex align-items-center justify-content-center text-muted"
                     style="width: 140px; height: 140px;">
                  <i class="bi bi-image fs-1" aria-hidden="true"></i>
                </div>
                <img id="previewLogo"
                     src=""
                     alt="Preview Logo Warung"
                     class="rounded-4 border object-fit-cover d-none"
                     style="width: 140px; height: 140px;">
              <?php endif; ?>
            </div>
            <input type="file"
                   class="form-control form-control-sm rounded-3"
                   id="inputLogo"
                   name="logo"
                   accept="image/*"
                   data-preview="#previewLogo">
            <div class="form-text">Format JPG, PNG, atau WEBP (maks. 2 MB).</div>
          </div>

          <div class="col-md-8">
            <div class="mb-3">
              <label for="warungName" class="form-label fw-semibold">Nama Warung</label>
              <input type="text"
                     class="form-control rounded-3"
                     id="warungName"
                     name="name"
                     value="<?= e($warung['name'] ?? '') ?>"
                     required>
              <div class="invalid-feedback">Nama warung wajib diisi.</div>
            </div>

            <div class="mb-3">
              <label for="warungDescription" class="form-label fw-semibold">Deskripsi</label>
              <textarea class="form-control rounded-3"
                        id="warungDescription"
                        name="description"
                        rows="3"
                        placeholder="Ceritakan menu andalan warung Anda"><?= e($warung['description'] ?? '') ?></textarea>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <label for="warungHours" class="form-label fw-semibold">Jam Buka</label>
                <input type="text"
                       class="form-control rounded-3"
                       id="warungHours"
                       name="opening_hours"
                       value="<?= e($warung['opening_hours'] ?? '') ?>"
                       placeholder="Contoh: 07:00 - 16:00">
              </div>

              <div class="col-sm-6">
                <label for="warungEstimated" class="form-label fw-semibold">Estimasi Siap (Menit)</label>
                <input type="number"
                       class="form-control rounded-3"
                       id="warungEstimated"
                       name="estimated_minutes"
                       min="1"
                       value="<?= (int) ($warung['estimated_minutes'] ?? 10) ?>"
                       required>
                <div class="invalid-feedback">Estimasi minimal 1 menit.</div>
              </div>
            </div>

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-save me-1"></i>Simpan Perubahan
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </article>
</section>

<?php include '../../components/layout_mitra_bottom.php'; ?>
