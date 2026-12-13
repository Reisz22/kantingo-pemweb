<?php
// Halaman mitra: dashboard ringkasan statistik dan status warung
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/order.php';
require_once '../../../backend/models/wallet.php';
require_once '../../../backend/models/keuangan.php';
require_once '../../../backend/models/review.php';

// Guard: wajib mitra yang warungnya sudah disetujui
wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$warungId = $warung ? (int) $warung['id'] : 0;

// Ambil statistik ringkas mitra dari model order dan ringkasan keuangan mitra
$statistik = $warungId > 0
  ? getDashboardStatsMitra($warungId)
  : ['pesanan_masuk' => 0, 'pesanan_selesai' => 0, 'total_menu' => 0];
$keuanganMitra = $warungId > 0
  ? getRingkasanKeuanganMitra($warungId)
  : ['saldo' => 0];
$daftarUlasan = $warungId > 0 ? getReviewsByWarung($warungId) : [];

$ratingAvg = number_format((float) ($warung['rating_avg'] ?? 0), 1);
$reviewCount = (int) ($warung['review_count'] ?? count($daftarUlasan));
$sedangBuka = !empty($warung['is_open']);
$namaWarung = $warung['name'] ?? 'Warung Anda';

$judul = 'Dashboard Mitra — KantinGO';
$menuAktif = 'dashboard';

include '../../components/layout_mitra_top.php';
?>

<section aria-labelledby="judul-dashboard">
  <header class="mb-4">
    <h1 id="judul-dashboard" class="h4 fw-bold mb-1">Dashboard Mitra</h1>
    <p class="text-muted small mb-0">
      Ringkasan operasional untuk <strong><?= e($namaWarung) ?></strong>.
    </p>
  </header>

  <!-- Kartu Status Warung Buka/Tutup -->
  <article class="card border-0 shadow-sm rounded-4 mb-4 <?= $sedangBuka ? 'border-start border-5 border-success' : 'border-start border-5 border-secondary' ?>">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3 p-4">
      <div>
        <div class="small text-muted mb-1">Status Operasional Warung</div>
        <div class="d-flex align-items-center gap-2">
          <span class="badge rounded-pill fs-6 px-3 py-2 <?= $sedangBuka ? 'bg-success' : 'bg-secondary' ?>">
            <i class="bi <?= $sedangBuka ? 'bi-shop' : 'bi-shop-window' ?> me-1" aria-hidden="true"></i>
            <?= $sedangBuka ? 'Warung Sedang BUKA' : 'Warung Sedang TUTUP' ?>
          </span>
        </div>
      </div>

      <a href="<?= e(BASE_URL . 'frontend/pages/mitra/warung.php') ?>"
         class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
        <i class="bi bi-sliders me-1" aria-hidden="true"></i>Atur Status Warung
      </a>
    </div>
  </article>

  <!-- Kartu Statistik Ringkas -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex align-items-center gap-3 p-4">
          <div class="rounded-4 bg-warning bg-opacity-10 text-warning p-3">
            <i class="bi bi-receipt fs-4" aria-hidden="true"></i>
          </div>
          <div>
            <div class="text-muted small">Pesanan Masuk</div>
            <div class="fs-4 fw-bold"><?= (int) $statistik['pesanan_masuk'] ?></div>
          </div>
        </div>
      </article>
    </div>

    <div class="col-12 col-md-4">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex align-items-center gap-3 p-4">
          <div class="rounded-4 bg-success bg-opacity-10 text-success p-3">
            <i class="bi bi-check-circle-fill fs-4" aria-hidden="true"></i>
          </div>
          <div>
            <div class="text-muted small">Pesanan Selesai</div>
            <div class="fs-4 fw-bold"><?= (int) $statistik['pesanan_selesai'] ?></div>
          </div>
        </div>
      </article>
    </div>

    <div class="col-12 col-md-4">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex align-items-center gap-3 p-4">
          <div class="rounded-4 bg-primary bg-opacity-10 text-primary p-3">
            <i class="bi bi-grid-fill fs-4" aria-hidden="true"></i>
          </div>
          <div>
            <div class="text-muted small">Total Menu</div>
            <div class="fs-4 fw-bold"><?= (int) $statistik['total_menu'] ?></div>
          </div>
        </div>
      </article>
    </div>

    <div class="col-12 col-md-4">
      <a href="<?= e(BASE_URL . 'frontend/pages/mitra/keuangan.php') ?>"
         class="text-decoration-none d-block h-100">
        <?php
        $statJudul = 'Saldo Tersedia';
        $statNilai = formatRupiah($keuanganMitra['saldo'] ?? 0);
        $statIkon  = 'bi-wallet2';
        $statWarna = 'success';
        include '../../components/stat_card.php';
        ?>
      </a>
    </div>

    <div class="col-12 col-md-4">
      <article class="card border-0 shadow-sm rounded-4 h-100 p-4 d-flex flex-row align-items-center gap-3">
        <span class="rounded-4 bg-warning bg-opacity-10 text-warning p-3">
          <i class="bi bi-star-fill fs-4" aria-hidden="true"></i>
        </span>
        <section>
          <p class="text-muted small mb-0">Rating Warung</p>
          <p class="fs-4 fw-bold mb-0">
            <?= e($ratingAvg) ?> <span class="fs-6 fw-normal text-muted">(<?= $reviewCount ?> ulasan)</span>
          </p>
        </section>
      </article>
    </div>
  </div>

  <!-- Pintasan Cepat Halaman Mitra -->
  <section aria-labelledby="judul-pintasan">
    <h2 id="judul-pintasan" class="h6 fw-bold text-muted text-uppercase mb-3">Pintasan Cepat</h2>
    <div class="row g-3">
      <div class="col-12 col-md-6">
        <a href="<?= e(BASE_URL . 'frontend/pages/mitra/pesanan.php') ?>"
           class="card border-0 shadow-sm rounded-4 text-decoration-none text-dark h-100">
          <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-4 bg-primary bg-opacity-10 text-primary p-3">
                <i class="bi bi-bag-check fs-4" aria-hidden="true"></i>
              </div>
              <div>
                <h3 class="h6 fw-bold mb-1">Kelola Pesanan Masuk</h3>
                <p class="text-muted small mb-0">Lihat antrean pesanan dan tandai siap diambil.</p>
              </div>
            </div>
            <i class="bi bi-chevron-right text-muted fs-5" aria-hidden="true"></i>
          </div>
        </a>
      </div>

      <div class="col-12 col-md-6">
        <a href="<?= e(BASE_URL . 'frontend/pages/mitra/menu.php') ?>"
           class="card border-0 shadow-sm rounded-4 text-decoration-none text-dark h-100">
          <div class="card-body d-flex justify-content-between align-items-center p-4">
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-4 bg-success bg-opacity-10 text-success p-3">
                <i class="bi bi-card-list fs-4" aria-hidden="true"></i>
              </div>
              <div>
                <h3 class="h6 fw-bold mb-1">Kelola Daftar Menu</h3>
                <p class="text-muted small mb-0">Tambah, ubah harga, atau atur ketersediaan menu.</p>
              </div>
            </div>
            <i class="bi bi-chevron-right text-muted fs-5" aria-hidden="true"></i>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- Ulasan Pembeli -->
  <section class="mt-4" aria-labelledby="judul-ulasan-mitra">
    <header class="d-flex justify-content-between align-items-center mb-3">
      <h2 id="judul-ulasan-mitra" class="h6 fw-bold text-muted text-uppercase mb-0">Ulasan Pembeli</h2>
      <span class="badge rounded-pill text-bg-light border text-dark">
        <i class="bi bi-star-fill text-warning me-1" aria-hidden="true"></i><?= e($ratingAvg) ?> · <?= $reviewCount ?> ulasan
      </span>
    </header>

    <?php if (empty($daftarUlasan)) : ?>
      <article class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted small">
        Belum ada ulasan dari pembeli untuk warung ini.
      </article>
    <?php else : ?>
      <div class="row g-3">
        <?php foreach (array_slice($daftarUlasan, 0, 6) as $ulasan) : ?>
          <div class="col-12 col-md-6">
            <article class="card border-0 shadow-sm rounded-4 h-100 p-3">
              <header class="d-flex justify-content-between align-items-center mb-1">
                <strong class="small"><?= e($ulasan['user_name'] ?? 'Pembeli') ?></strong>
                <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning fw-semibold">
                  <i class="bi bi-star-fill me-1" aria-hidden="true"></i><?= (int) ($ulasan['rating'] ?? 5) ?>
                </span>
              </header>
              <p class="small text-muted mb-2"><?= e($ulasan['comment'] ?: 'Tidak ada komentar.') ?></p>
              <time class="text-muted mt-auto" style="font-size: 0.75rem;">
                <?= e(date('d M Y, H:i', strtotime($ulasan['created_at']))) ?>
              </time>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</section>

<?php include '../../components/layout_mitra_bottom.php'; ?>
