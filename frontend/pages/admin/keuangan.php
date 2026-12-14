<?php
// Halaman admin: ringkasan keuangan platform dan rekap per mitra
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/wallet.php';
require_once '../../../backend/models/keuangan.php';

// Guard: hanya admin yang boleh mengakses
wajib_role('admin');

$ringkasan  = getRingkasanPlatform();
$rekapMitra = getRekapMitra();

$selisih = (float) ($ringkasan['selisih'] ?? 0);
$seimbang = abs($selisih) < 0.01;

$judul = 'Keuangan Platform — KantinGO';
$menuAktif = 'keuangan';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-keuangan-admin">
  <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h1 id="judul-keuangan-admin" class="h4 fw-bold mb-1">Keuangan Platform</h1>
      <p class="text-muted small mb-0">Ringkasan arus dana KantinGO dan rekapitulasi saldo seluruh mitra.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <!-- Badge status keseimbangan pembukuan -->
      <?php if ($seimbang): ?>
        <span class="badge bg-success rounded-pill px-3 py-2 fs-6">
          <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>Pembukuan Keuangan 
        </span>
      <?php else: ?>
        <span class="badge bg-danger rounded-pill px-3 py-2 fs-6">
          <i class="bi bi-exclamation-triangle-fill me-1" aria-hidden="true"></i>Selisih <?= e(formatRupiah($selisih)) ?>, periksa audit
        </span>
      <?php endif; ?>

      <!-- <a href="<?= e(BASE_URL . 'frontend/pages/admin/audit.php') ?>"
         class="btn btn-outline-primary rounded-pill px-3 fw-semibold">
        <i class="bi bi-shield-check me-1" aria-hidden="true"></i>Lihat Audit
      </a> -->
    </div>
  </header>

  <!-- Kartu Ringkasan Platform -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-3">
      <?php
      $statJudul = 'Pendapatan Admin';
      $statNilai = formatRupiah($ringkasan['pendapatan_admin'] ?? 0);
      $statIkon  = 'bi-cash-stack';
      $statWarna = 'success';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
      <?php
      $statJudul = 'Total Dana Masuk';
      $statNilai = formatRupiah($ringkasan['total_dana_masuk'] ?? 0);
      $statIkon  = 'bi-arrow-down-circle';
      $statWarna = 'primary';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
      <?php
      $statJudul = 'Dana Tertahan (Menunggu Siap)';
      $statNilai = formatRupiah($ringkasan['dana_tertahan'] ?? 0);
      $statIkon  = 'bi-hourglass-split';
      $statWarna = 'warning';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-3">
      <?php
      $statJudul = 'Dana Mitra Belum Dicairkan';
      $statNilai = formatRupiah($ringkasan['saldo_mitra_total'] ?? 0);
      $statIkon  = 'bi-wallet2';
      $statWarna = 'info';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
      <?php
      $statJudul = 'Pencairan Pending';
      $statNilai = formatRupiah($ringkasan['pencairan_pending'] ?? 0);
      $statIkon  = 'bi-clock-history';
      $statWarna = 'warning';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
      <?php
      $statJudul = 'Total Dicairkan';
      $statNilai = formatRupiah($ringkasan['total_dicairkan'] ?? 0);
      $statIkon  = 'bi-check2-circle';
      $statWarna = 'success';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-12 col-lg-4">
      <?php
      $statJudul = 'Jumlah Transaksi';
      $statNilai = number_format((int) ($ringkasan['jumlah_transaksi'] ?? 0), 0, ',', '.');
      $statIkon  = 'bi-receipt';
      $statWarna = 'secondary';
      include '../../components/stat_card.php';
      ?>
    </div>
  </div>

  <!-- Tabel Rekap Keuangan per Mitra -->
  <section aria-labelledby="judul-rekap-mitra">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h2 id="judul-rekap-mitra" class="h5 fw-bold mb-0">Rekap Keuangan Mitra</h2>
      <span class="text-muted small">Total: <?= count($rekapMitra) ?> mitra</span>
    </div>

    <?php if (empty($rekapMitra)): ?>
      <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body text-center text-muted py-5">
          <i class="bi bi-shop fs-1 d-block mb-2" aria-hidden="true"></i>
          <p class="mb-0">Belum ada data keuangan mitra yang tercatat.</p>
        </div>
      </div>
    <?php else: ?>
      <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th scope="col">Mitra</th>
                <th scope="col">Kantin</th>
                <th scope="col" class="text-end">Jumlah Order</th>
                <th scope="col" class="text-end">Total Penjualan</th>
                <th scope="col" class="text-end">Tertahan</th>
                <th scope="col" class="text-end">Saldo</th>
                <th scope="col" class="text-end">Dicairkan</th>
                <th scope="col" class="text-end">Pending</th>
                <th scope="col">Rating</th>
                <th scope="col" class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rekapMitra as $mitra): ?>
                <?php
                $ratingAvg   = (float) ($mitra['rating_avg'] ?? 0);
                $reviewCount = (int) ($mitra['review_count'] ?? 0);
                ?>
                <tr>
                  <td class="fw-semibold"><?= e($mitra['name']) ?></td>
                  <td class="text-muted small"><?= e($mitra['canteen_name'] ?? '-') ?></td>
                  <td class="text-end"><?= (int) ($mitra['jumlah_order'] ?? 0) ?></td>
                  <td class="text-end text-nowrap"><?= e(formatRupiah($mitra['total_penjualan'] ?? 0)) ?></td>
                  <td class="text-end text-nowrap text-warning fw-semibold"><?= e(formatRupiah($mitra['dana_tertahan'] ?? 0)) ?></td>
                  <td class="text-end text-nowrap text-success fw-semibold"><?= e(formatRupiah($mitra['saldo'] ?? 0)) ?></td>
                  <td class="text-end text-nowrap"><?= e(formatRupiah($mitra['total_dicairkan'] ?? 0)) ?></td>
                  <td class="text-end text-nowrap text-muted"><?= e(formatRupiah($mitra['pencairan_pending'] ?? 0)) ?></td>
                  <td class="text-nowrap">
                    <i class="bi bi-star-fill text-warning me-1" aria-hidden="true"></i>
                    <span class="fw-semibold"><?= e(number_format($ratingAvg, 1)) ?></span>
                    <span class="text-muted small">(<?= $reviewCount ?>)</span>
                  </td>
                  <td class="text-end">
                    <a href="<?= e(BASE_URL . 'frontend/pages/admin/keuangan-mitra.php?id=' . (int) $mitra['id']) ?>"
                       class="btn btn-sm btn-outline-primary rounded-pill px-3">
                      Detail
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>
  </section>
</section>

<?php include '../../components/layout_admin_bottom.php'; ?>
