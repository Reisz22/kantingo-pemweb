<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
wajib_role('admin');

require_once __DIR__ . '/../../../backend/models/warung.php';
require_once __DIR__ . '/../../../backend/models/review.php';
// Muat model keuangan/wallet sesuai nama file yang tersedia di backend/models
foreach (['keuangan.php', 'wallet.php'] as $fileModel) {
  $pathModel = __DIR__ . '/../../../backend/models/' . $fileModel;
  if (file_exists($pathModel)) {
    require_once $pathModel;
  }
}

$id     = (int) ($_GET['id'] ?? 0);
$warung = $id > 0 ? getWarungById($id) : null;

if (!$warung) {
  setFlash('error', 'Mitra warung tidak ditemukan.');
  header('Location: ' . BASE_URL . 'frontend/pages/admin/keuangan.php');
  exit;
}

// Validasi parameter filter mutasi dari $_GET
$validasiTanggal = static function (?string $tgl): string {
  if (!$tgl) {
    return '';
  }
  $dt = DateTime::createFromFormat('Y-m-d', $tgl);
  return ($dt && $dt->format('Y-m-d') === $tgl) ? $tgl : '';
};

$tipeValid = ['payment_received', 'merchant_credit', 'withdrawal_request', 'withdrawal_refund'];
$dari      = $validasiTanggal($_GET['dari'] ?? '');
$sampai    = $validasiTanggal($_GET['sampai'] ?? '');
$tipe      = in_array($_GET['tipe'] ?? '', $tipeValid, true) ? $_GET['tipe'] : '';
$kode      = trim($_GET['kode'] ?? '');

$limit        = 20;
$halaman      = max(1, (int) ($_GET['halaman'] ?? 1));
$offset       = ($halaman - 1) * $limit;

// Ambil data keuangan, konsistensi saldo, pencairan, ulasan, dan mutasi
$ringkasan   = getRingkasanKeuanganMitra($id);
$konsistensi = cekKonsistensiSaldo($id);
$ulasan      = array_slice(getReviewsByWarung($id), 0, 5);
$pencairan   = getPencairanByWarung($id);

$filterDasar = [
  'warung_id' => $id,
  'dari'      => $dari,
  'sampai'    => $sampai,
  'tipe'      => $tipe,
  'kode'      => $kode,
];
$daftarMutasi = getMutasiWallet(array_merge($filterDasar, ['limit' => $limit, 'offset' => $offset]));
$totalMutasi  = (int) countMutasiWallet($filterDasar);
$totalHalaman = max(1, (int) ceil($totalMutasi / $limit));

// Siapkan angka konsistensi saldo
$saldoSesuai   = !empty($konsistensi['sesuai']) || !empty($konsistensi['is_consistent']);
$saldoTersimpan = (int) ($konsistensi['saldo_tersimpan'] ?? ($konsistensi['balance'] ?? 0));
$saldoLedger   = (int) ($konsistensi['saldo_ledger'] ?? ($konsistensi['ledger_balance'] ?? 0));

$judul     = 'Keuangan Mitra - ' . $warung['name'];
$menuAktif = 'keuangan';
include __DIR__ . '/../../components/layout_admin_top.php';
?>

<!-- Header Mitra -->
<section class="card card-kg p-3 p-md-4 mb-3">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <a href="<?= e(BASE_URL . 'frontend/pages/admin/keuangan.php') ?>" class="small text-decoration-none">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Keuangan
      </a>
      <h1 class="h4 fw-bold mt-1 mb-1"><?= e($warung['name']) ?></h1>
      <div class="small text-muted">
        <i class="bi bi-star-fill text-warning me-1"></i>
        <strong><?= e(number_format((float) ($warung['rating_avg'] ?? 0), 1)) ?></strong>
        (<?= e((string) ((int) ($warung['review_count'] ?? 0))) ?> ulasan)
      </div>
    </div>

    <div class="text-md-end">
      <span class="badge rounded-pill <?= $saldoSesuai ? 'text-bg-success' : 'text-bg-danger' ?> mb-1">
        <?= $saldoSesuai ? 'Saldo sesuai ledger' : 'TIDAK SESUAI' ?>
      </span>
      <div class="small text-muted">
        Tersimpan: <strong><?= e(formatRupiah($saldoTersimpan)) ?></strong> |
        Ledger: <strong><?= e(formatRupiah($saldoLedger)) ?></strong>
      </div>
    </div>
  </div>
</section>

<!-- Ringkasan Keuangan Mitra -->
<section class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <?php
    $statJudul = 'Saldo Aktif';
    $statNilai = formatRupiah((int) ($ringkasan['saldo_aktif'] ?? ($ringkasan['balance'] ?? 0)));
    $statIkon  = 'bi-wallet2';
    $statWarna = 'primary';
    include __DIR__ . '/../../components/stat_card.php';
    ?>
  </div>
  <div class="col-6 col-lg-3">
    <?php
    $statJudul = 'Total Penjualan';
    $statNilai = formatRupiah((int) ($ringkasan['total_masuk'] ?? ($ringkasan['total_credit'] ?? 0)));
    $statIkon  = 'bi-graph-up-arrow';
    $statWarna = 'success';
    include __DIR__ . '/../../components/stat_card.php';
    ?>
  </div>
  <div class="col-6 col-lg-3">
    <?php
    $statJudul = 'Sudah Dicairkan';
    $statNilai = formatRupiah((int) ($ringkasan['total_dicairkan'] ?? ($ringkasan['total_paid'] ?? 0)));
    $statIkon  = 'bi-cash-coin';
    $statWarna = 'warning';
    include __DIR__ . '/../../components/stat_card.php';
    ?>
  </div>
  <div class="col-6 col-lg-3">
    <?php
    $statJudul = 'Menunggu Proses';
    $statNilai = formatRupiah((int) ($ringkasan['total_pending'] ?? 0));
    $statIkon  = 'bi-hourglass-split';
    $statWarna = 'danger';
    include __DIR__ . '/../../components/stat_card.php';
    ?>
  </div>
</section>

<!-- Mutasi Wallet Mitra -->
<section class="card card-kg p-3 p-md-4 mb-4">
  <h2 class="h5 fw-bold mb-3">Riwayat Mutasi Saldo</h2>
  <?php
  $filterNilai          = $filterDasar;
  $tampilkanFilterMitra = false;
  $daftarMitra          = [];
  include __DIR__ . '/../../components/filter_mutasi.php';

  $tampilkanMitra = false;
  include __DIR__ . '/../../components/tabel_mutasi.php';

  include __DIR__ . '/../../components/pagination.php';
  ?>
</section>

<div class="row g-3">
  <!-- Riwayat Pencairan -->
  <section class="col-lg-7">
    <div class="card card-kg p-3 p-md-4 h-100">
      <h2 class="h5 fw-bold mb-3">Riwayat Pencairan Dana</h2>
      <?php if (empty($pencairan)) : ?>
        <p class="text-muted small mb-0">Belum ada pengajuan pencairan.</p>
      <?php else : ?>
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0 small">
            <thead class="table-light">
              <tr>
                <th>Waktu</th>
                <th>Nominal</th>
                <th>Status</th>
                <th>Catatan / Alasan</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($pencairan as $cair) : ?>
                <tr>
                  <td class="text-nowrap"><?= !empty($cair['created_at']) ? e(date('d M Y H:i', strtotime($cair['created_at']))) : '-' ?></td>
                  <td class="fw-semibold text-nowrap"><?= e(formatRupiah((int) ($cair['amount'] ?? 0))) ?></td>
                  <td>
                    <?php
                    $badgeStatus = $cair['status'] ?? '';
                    include __DIR__ . '/../../components/status_badge.php';
                    ?>
                  </td>
                  <td>
                    <?php if (!empty($cair['reference_note'])) : ?>
                      <div>Ref: <?= e($cair['reference_note']) ?></div>
                    <?php endif; ?>
                    <?php if (!empty($cair['rejection_reason'])) : ?>
                      <div class="text-danger">Alasan: <?= e($cair['rejection_reason']) ?></div>
                    <?php endif; ?>
                    <?php if (empty($cair['reference_note']) && empty($cair['rejection_reason'])) : ?>
                      <span class="text-muted">-</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 5 Ulasan Terbaru -->
  <section class="col-lg-5">
    <div class="card card-kg p-3 p-md-4 h-100">
      <h2 class="h5 fw-bold mb-3">5 Ulasan Terbaru</h2>
      <?php if (empty($ulasan)) : ?>
        <p class="text-muted small mb-0">Belum ada ulasan pembeli.</p>
      <?php else : ?>
        <div class="d-grid gap-2">
          <?php foreach ($ulasan as $rev) : ?>
            <article class="border rounded-3 p-2">
              <div class="d-flex justify-content-between small mb-1">
                <strong><?= e($rev['user_name'] ?? 'Pembeli') ?></strong>
                <span class="text-warning fw-semibold">
                  <i class="bi bi-star-fill"></i> <?= e((string) ($rev['rating'] ?? 0)) ?>
                </span>
              </div>
              <p class="small text-muted mb-0"><?= e($rev['comment'] ?? '-') ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
</div>

<?php include __DIR__ . '/../../components/layout_admin_bottom.php'; ?>