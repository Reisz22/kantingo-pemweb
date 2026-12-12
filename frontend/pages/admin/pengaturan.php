<?php
// Halaman admin: pengaturan biaya layanan (service fee) dinamis
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/setting.php';
// Guard: hanya admin yang boleh mengakses halaman ini
wajib_role('admin');

$biayaAdminSaatIni = (int) getServiceFee();

$judul = 'Pengaturan Keuangan — KantinGO';
$menuAktif = 'pengaturan';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-pengaturan">
  <header class="mb-4">
    <h1 id="judul-pengaturan" class="h4 fw-bold mb-1">Pengaturan Biaya Layanan</h1>
    <p class="text-muted small mb-0">Atur biaya administrasi per pesanan yang dibebankan kepada pembeli.</p>
  </header>

  <div class="row g-4">
    <div class="col-12 col-lg-6">
      <article class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
          <div class="bg-light rounded-4 p-3 mb-4">
            <div class="small text-muted">Biaya Admin Saat Ini</div>
            <div class="h3 fw-bold text-primary mb-0"><?= e(formatRupiah($biayaAdminSaatIni)) ?></div>
          </div>

          <form method="post"
                action="<?= e(BASE_URL . 'backend/proses/pengaturan_simpan.php') ?>"
                data-konfirmasi="Simpan perubahan biaya layanan?"
                class="needs-validation"
                novalidate>
            <div class="mb-3">
              <label for="serviceFee" class="form-label fw-semibold">Biaya Layanan Baru (Rp)</label>
              <input type="number"
                     class="form-control rounded-3"
                     id="serviceFee"
                     name="service_fee"
                     min="0"
                     max="50000"
                     value="<?= $biayaAdminSaatIni ?>"
                     required>
              <div class="form-text">Rentang nilai yang diizinkan: Rp0 hingga Rp50.000.</div>
              <div class="invalid-feedback">Masukkan nominal antara 0 hingga 50.000.</div>
            </div>

            <div class="alert alert-info rounded-3 small py-2 mb-4" role="note">
              <i class="bi bi-info-circle me-1"></i>
              Berlaku untuk pesanan baru; pesanan lama tidak berubah.
            </div>

            <button type="submit" class="btn btn-primary rounded-pill px-4">
              <i class="bi bi-save me-1"></i>Simpan Pengaturan
            </button>
          </form>
        </div>
      </article>
    </div>
  </div>
</section>

<?php include '../../components/layout_admin_bottom.php'; ?>
