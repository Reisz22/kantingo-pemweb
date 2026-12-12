<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

$judul        = 'Ganti Password - KantinGO';
$judulHalaman = 'Ganti Password';
$menuAktif    = 'profile';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/profile.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Form Ganti Password">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6">
        <div class="card card-kg p-4">
          <form action="<?= e(BASE_URL . 'backend/proses/password_update.php') ?>"
                method="POST"
                class="needs-validation"
                novalidate>
            <div class="mb-3">
              <label for="idPasswordLama" class="form-label fw-semibold">Password Lama</label>
              <input type="password"
                     id="idPasswordLama"
                     name="password_lama"
                     class="form-control rounded-pill"
                     required>
              <div class="invalid-feedback">Password lama wajib diisi.</div>
            </div>

            <div class="mb-3">
              <label for="idPasswordBaru" class="form-label fw-semibold">Password Baru</label>
              <input type="password"
                     id="idPasswordBaru"
                     name="password_baru"
                     class="form-control rounded-pill"
                     minlength="6"
                     required>
              <div class="invalid-feedback">Password baru minimal 6 karakter.</div>
            </div>

            <div class="mb-4">
              <label for="idPasswordKonfirmasi" class="form-label fw-semibold">Konfirmasi Password Baru</label>
              <input type="password"
                     id="idPasswordKonfirmasi"
                     name="password_konfirmasi"
                     class="form-control rounded-pill"
                     data-cocok-dengan="#idPasswordBaru"
                     required>
              <div class="invalid-feedback">Konfirmasi password harus sama dengan password baru.</div>
            </div>

            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-kg rounded-pill py-2">
                <i class="bi bi-shield-check me-1"></i> Perbarui Password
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
