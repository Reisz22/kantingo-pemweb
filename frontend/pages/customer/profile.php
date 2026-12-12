<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('customer');

require_once __DIR__ . '/../../../backend/models/user.php';

$user = getUserById((int) currentUser()['id']);
if (!$user) {
    flash('error', 'Data pengguna tidak ditemukan.');
    redirect('frontend/pages/customer/home.php');
}

$judul        = 'Profil Saya - KantinGO';
$judulHalaman = 'Profil Pembeli';
$menuAktif    = 'profile';
$kembaliKe    = BASE_URL . 'frontend/pages/customer/home.php';

require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/navbar_desktop.php';
?>
<main>
  <?php require __DIR__ . '/../../components/page_header.php'; ?>
  <?php require_once __DIR__ . '/../../components/flash_toast.php'; ?>

  <section class="container mb-5" aria-label="Profil Akun">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-6 d-flex flex-column gap-3">
        <!-- Kartu informasi akun -->
        <div class="card card-kg p-4 text-center">
          <div class="rounded-circle bg-primary-subtle text-primary mx-auto d-flex align-items-center justify-content-center mb-3"
               style="width: 4.5rem; height: 4.5rem;">
            <i class="bi bi-person-fill fs-1" aria-hidden="true"></i>
          </div>
          <h2 class="h5 fw-bold mb-1"><?= e($user['name']) ?></h2>
          <p class="text-muted small mb-2"><?= e($user['email']) ?></p>
          <div>
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
              Pembeli KantinGO
            </span>
          </div>

          <div class="border-top mt-3 pt-3 text-start small">
            <div class="d-flex justify-content-between mb-1">
              <span class="text-muted">Nomor HP</span>
              <span class="fw-semibold"><?= e($user['phone'] ?: '-') ?></span>
            </div>
            <div class="d-flex justify-content-between">
              <span class="text-muted">Bergabung Sejak</span>
              <span class="fw-semibold"><?= e(date('d M Y H:i', strtotime($user['created_at']))) ?></span>
            </div>
          </div>
        </div>

        <!-- Menu pengaturan akun -->
        <div class="card card-kg p-2">
          <div class="list-group list-group-flush">
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/profile-edit.php') ?>"
               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
              <span><i class="bi bi-pencil-square text-primary me-2"></i>Edit Profil</span>
              <i class="bi bi-chevron-right text-muted"></i>
            </a>
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/profile-password.php') ?>"
               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
              <span><i class="bi bi-shield-lock text-primary me-2"></i>Ganti Password</span>
              <i class="bi bi-chevron-right text-muted"></i>
            </a>
          </div>
        </div>

        <!-- Tombol keluar berupa form POST -->
        <form action="<?= e(BASE_URL . 'backend/proses/logout.php') ?>"
              method="POST"
              data-konfirmasi="Yakin ingin keluar dari akun?"
              class="d-grid">
          <button type="submit" class="btn btn-outline-danger rounded-pill py-2 fw-semibold">
            <i class="bi bi-box-arrow-right me-1"></i> Keluar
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
