<?php
// Halaman mitra: ringkasan keuangan, saldo, dan riwayat mutasi wallet warung
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/order.php';
require_once '../../../backend/models/warung.php';
require_once '../../../backend/models/wallet.php';
require_once '../../../backend/models/keuangan.php';
require_once '../../../backend/models/setting.php';

// Guard: wajib mitra yang warungnya sudah disetujui
wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$warungId = $warung ? (int) $warung['id'] : 0;

// Helper validasi tanggal format Y-m-d
$validasiTanggal = static function (string $tanggal): string {
  $tanggal = trim($tanggal);
  if ($tanggal === '') {
    return '';
  }
  $dt = DateTime::createFromFormat('Y-m-d', $tanggal);
  return ($dt && $dt->format('Y-m-d') === $tanggal) ? $tanggal : '';
};

// Ambil ringkasan keuangan mitra dan biaya admin platform
$ringkasan = $warungId > 0
  ? getRingkasanKeuanganMitra($warungId)
  : [
      'saldo'             => 0,
      'dana_tertahan'     => 0,
      'total_pendapatan'  => 0,
      'total_dicairkan'   => 0,
      'pencairan_pending' => 0,
      'jumlah_order'      => 0,
    ];
$biayaAdmin = getServiceFee();

// Ambil & validasi filter mutasi dari $_GET
$dari   = $validasiTanggal((string) ($_GET['dari'] ?? ''));
$sampai = $validasiTanggal((string) ($_GET['sampai'] ?? ''));
$kode   = trim((string) ($_GET['kode'] ?? ''));
$tipeRaw = trim((string) ($_GET['tipe'] ?? ''));
// Validasi tipe mutasi agar hanya karakter aman sesuai opsi filter
$tipe   = ($tipeRaw !== '' && preg_match('/^[a-zA-Z0-9_-]{1,32}$/', $tipeRaw)) ? $tipeRaw : '';

// Paginasi mutasi wallet (20 baris per halaman)
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));
$limit   = 20;
$offset  = ($halaman - 1) * $limit;

// Paksa warung_id milik mitra login dan wallet = 'warung'
$filter = [
  'warung_id' => $warungId,
  'wallet'    => 'warung',
  'tipe'      => $tipe,
  'dari'      => $dari,
  'sampai'    => $sampai,
  'kode'      => $kode,
  'limit'     => $limit,
  'offset'    => $offset,
];

$totalMutasi  = $warungId > 0 ? (int) countMutasiWallet($filter) : 0;
$totalHalaman = max(1, (int) ceil($totalMutasi / $limit));
$daftarMutasi = $warungId > 0 ? getMutasiWallet($filter) : [];

$judul = 'Keuangan Mitra — KantinGO';
$menuAktif = 'keuangan';

include '../../components/layout_mitra_top.php';
?>

<section aria-labelledby="judul-keuangan-mitra">
  <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h1 id="judul-keuangan-mitra" class="h4 fw-bold mb-1">Keuangan Mitra</h1>
      <p class="text-muted small mb-0">
        Pantau saldo, dana tertahan, dan riwayat mutasi untuk <strong><?= e($warung['name'] ?? 'Warung Anda') ?></strong>.
      </p>
    </div>

    <a href="<?= e(BASE_URL . 'frontend/pages/mitra/pencairan.php') ?>"
       class="btn btn-primary rounded-pill px-4 fw-semibold">
      <i class="bi bi-cash-coin me-1" aria-hidden="true"></i>Tarik Saldo
    </a>
  </header>

  <!-- 5 Kartu Ringkasan Keuangan Mitra -->
  <div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-lg-4">
      <?php
      $statJudul = 'Saldo Tersedia';
      $statNilai = formatRupiah($ringkasan['saldo'] ?? 0);
      $statIkon  = 'bi-wallet2';
      $statWarna = 'success';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
      <?php
      $statJudul = 'Menunggu Pesanan Siap';
      $statNilai = formatRupiah($ringkasan['dana_tertahan'] ?? 0);
      $statIkon  = 'bi-hourglass-split';
      $statWarna = 'warning';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-4">
      <?php
      $statJudul = 'Total Pendapatan';
      $statNilai = formatRupiah($ringkasan['total_pendapatan'] ?? 0);
      $statIkon  = 'bi-graph-up-arrow';
      $statWarna = 'primary';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-6">
      <?php
      $statJudul = 'Sudah Dicairkan';
      $statNilai = formatRupiah($ringkasan['total_dicairkan'] ?? 0);
      $statIkon  = 'bi-check2-circle';
      $statWarna = 'info';
      include '../../components/stat_card.php';
      ?>
    </div>

    <div class="col-12 col-sm-6 col-lg-6">
      <?php
      $statJudul = 'Sedang Diproses';
      $statNilai = formatRupiah($ringkasan['pencairan_pending'] ?? 0);
      $statIkon  = 'bi-clock-history';
      $statWarna = 'secondary';
      include '../../components/stat_card.php';
      ?>
    </div>
  </div>

  <!-- Catatan Informasi Alur Dana -->
  <aside class="alert alert-info border-0 shadow-sm rounded-4 d-flex align-items-start gap-2 mb-4" role="note">
    <i class="bi bi-info-circle-fill fs-5 mt-1" aria-hidden="true"></i>
    <div class="small mb-0">
      Saldo bertambah saat Anda menandai pesanan <strong>Siap Diambil</strong>. Sebelum itu dana ditahan KantinGO.
      Anda menerima sesuai harga menu; biaya admin (<strong><?= e(formatRupiah($biayaAdmin)) ?></strong>) dibayar pembeli.
    </div>
  </aside>

  <!-- Filter dan Tabel Mutasi Wallet Warung -->
  <section aria-labelledby="judul-mutasi-mitra">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <h2 id="judul-mutasi-mitra" class="h5 fw-bold mb-0">Riwayat Mutasi Saldo</h2>
      <span class="text-muted small">Total: <?= $totalMutasi ?> mutasi</span>
    </div>

    <div class="mb-3">
      <?php
      $filterNilai          = $filter;
      $tampilkanFilterMitra = false;
      $daftarMitra          = [];
      include '../../components/filter_mutasi.php';
      ?>
    </div>

    <div class="mb-3">
      <?php
      $tampilkanMitra = false;
      include '../../components/tabel_mutasi.php';
      ?>
    </div>

    <?php include '../../components/pagination.php'; ?>
  </section>
</section>

<?php include '../../components/layout_mitra_bottom.php'; ?>
