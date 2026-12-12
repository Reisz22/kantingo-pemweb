<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/user.php';

$user = getUserById((int) currentUser()['id']);
if (!$user) {
    flash('error', 'Data pengguna tidak ditemukan.');
    redirect('frontend/pages/customer/profile.php');
}

$judul        = 'Edit Profil - KantinGO';
$judulHalaman = 'Edit Profil';
$menuAktif    = 'profile';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/profile.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Form Edit Profil">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card card-kg p-4">
          <form action="<?= e(BASE_URL . 'backend/proses/profile_update.php') ?>"
                method="POST"
                class="needs-validation"
                novalidate>
            <div class="mb-3">
              <label for="inputEmail" class="form-label fw-semibold">Email</label>
              <input type="email"
                     id="inputEmail"
                     class="form-control rounded-pill bg-light"
                     value="<?= e($user['email']) ?>"
                     readonly>
              <div class="form-text">Email akun tidak dapat diubah.</div>
            </div>

            <div class="mb-3">
              <label for="inputNama" class="form-label fw-semibold">Nama Lengkap</label>
              <input type="text"
                     id="inputNama"
                     name="name"
                     class="form-control rounded-pill"
                     value="<?= e($user['name']) ?>"
                     required>
              <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
            </div>

            <div class="mb-4">
              <label for="inputTelepon" class="form-label fw-semibold">Nomor HP</label>
              <input type="tel"
                     id="inputTelepon"
                     name="phone"
                     class="form-control rounded-pill"
                     value="<?= e($user['phone'] ?? '') ?>"
                     placeholder="08xxxxxxxxxx"
                     pattern="[0-9+\-\s]{8,20}">
              <div class="invalid-feedback">Masukkan nomor HP yang valid (8-20 digit).</div>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-kg rounded-pill py-2">
                <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
              </button>
              <a href="<?= e(BASE_URL . 'frontend/pages/customer/profile.php') ?>"
                 class="btn btn-outline-secondary rounded-pill py-2">
                Batal
              </a>
            </div>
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
