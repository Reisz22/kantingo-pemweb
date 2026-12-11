<?php
// Halaman mitra: informasi status verifikasi warung (pending atau rejected)
require_once '../../../backend/includes/session.php';

// Guard: hanya role warung_owner (tidak pakai wajib_mitra_approved agar tidak redirect loop)
wajib_role('warung_owner');

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);

// Jika warung sudah disetujui, langsung arahkan ke dashboard mitra
if ($warung && ($warung['status'] ?? '') === 'approved') {
    redirect('frontend/pages/mitra/dashboard.php');
}

$status = $warung['status'] ?? 'pending';
$alasanTolak = $warung['rejection_reason'] ?? '';

$judul = 'Status Verifikasi Mitra — KantinGO';
$menuAktif = '';

include '../../components/layout_mitra_top.php';
?>

<section class="row justify-content-center py-4" aria-labelledby="judul-status-mitra">
  <div class="col-md-8 col-lg-6">
    <article class="card border-0 shadow-sm rounded-4">
      <div class="card-body text-center p-4 p-md-5">
        <?php if ($status === 'rejected'): ?>
          <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
            <i class="bi bi-x-circle-fill fs-1" aria-hidden="true"></i>
          </div>
          <h1 id="judul-status-mitra" class="h4 fw-bold mb-2">Pengajuan Mitra Ditolak</h1>
          <p class="text-muted mb-3">
            Maaf, pengajuan warung <strong><?= e($warung['name'] ?? 'Anda') ?></strong> belum dapat disetujui oleh admin.
          </p>

          <div class="alert alert-danger text-start rounded-3 mb-4" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Alasan Penolakan:</div>
            <div><?= e($alasanTolak !== '' ? $alasanTolak : 'Tidak ada keterangan tambahan dari admin.') ?></div>
          </div>
        <?php else: ?>
          <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex align-items-center justify-content-center mb-3" style="width: 72px; height: 72px;">
            <i class="bi bi-hourglass-split fs-1" aria-hidden="true"></i>
          </div>
          <h1 id="judul-status-mitra" class="h4 fw-bold mb-2">Menunggu Persetujuan Admin</h1>
          <p class="text-muted mb-4">
            Pengajuan warung <strong><?= e($warung['name'] ?? 'Anda') ?></strong> sedang ditinjau oleh admin KantinGO.
            Silakan cek kembali secara berkala.
          </p>
        <?php endif; ?>

        <form method="post" action="<?= e(BASE_URL . 'backend/proses/logout.php') ?>" class="d-grid">
          <button type="submit" class="btn btn-outline-danger rounded-pill py-2 fw-semibold">
            <i class="bi bi-box-arrow-right me-1"></i>Keluar dari Akun
          </button>
        </form>
      </div>
    </article>
  </div>
</section>

<?php include '../../components/layout_mitra_bottom.php'; ?>
