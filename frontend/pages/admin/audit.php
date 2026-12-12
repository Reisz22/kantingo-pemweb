<?php
// Halaman admin: audit trace seluruh mutasi wallet (platform dan mitra)
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/keuangan.php';
// Guard: hanya admin yang boleh mengakses halaman ini
wajib_role('admin');

// Fungsi bantu validasi tanggal berformat Y-m-d
$validasiTanggal = static function (string $nilai): string {
    if ($nilai === '') {
        return '';
    }
    $dt = DateTime::createFromFormat('Y-m-d', $nilai);
    return ($dt && $dt->format('Y-m-d') === $nilai) ? $nilai : '';
};

// Ambil dan validasi parameter filter dari $_GET
$dariInput = trim((string) ($_GET['dari'] ?? ''));
$sampaiInput = trim((string) ($_GET['sampai'] ?? ''));
$tipeInput = trim((string) ($_GET['tipe'] ?? ''));
$walletInput = trim((string) ($_GET['wallet'] ?? ''));
$warungIdInput = trim((string) ($_GET['warung_id'] ?? ''));
$kodeInput = trim((string) ($_GET['kode'] ?? ''));

$tipeDiizinkan = [
    'order_income',
    'service_fee',
    'withdrawal',
    'refund',
    'penjualan',
    'biaya_layanan',
    'pencairan',
    'pengembalian',
];

$dari = $validasiTanggal($dariInput);
$sampai = $validasiTanggal($sampaiInput);
$tipe = in_array($tipeInput, $tipeDiizinkan, true) ? $tipeInput : '';
$wallet = in_array($walletInput, ['platform', 'warung'], true) ? $walletInput : '';
$warungId = ($warungIdInput !== '' && ctype_digit($warungIdInput) && (int) $warungIdInput > 0)
    ? (int) $warungIdInput
    : '';
$kode = $kodeInput;

// Pengaturan pagination (20 baris per halaman)
$limit = 20;
$halaman = max(1, (int) ($_GET['halaman'] ?? 1));
$offset = ($halaman - 1) * $limit;

$filterDasar = [
    'warung_id' => $warungId,
    'wallet'    => $wallet,
    'tipe'      => $tipe,
    'dari'      => $dari,
    'sampai'    => $sampai,
    'kode'      => $kode,
];

$filterQuery = $filterDasar;
$filterQuery['limit'] = $limit;
$filterQuery['offset'] = $offset;

// Ambil data mutasi, total baris, dan daftar mitra untuk dropdown filter
$daftarMutasi = getMutasiWallet($filterQuery);
$totalMutasi = (int) countMutasiWallet($filterDasar);
$totalHalaman = max(1, (int) ceil($totalMutasi / $limit));
$daftarMitra = getApprovedWarungs();

// Variabel untuk komponen filter_mutasi dan tabel_mutasi
$filterNilai = $filterDasar;
$tampilkanFilterMitra = true;
$tampilkanMitra = true;

$judul = 'Audit Mutasi Wallet — KantinGO';
$menuAktif = 'audit';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-audit">
  <header class="mb-4">
    <h1 id="judul-audit" class="h4 fw-bold mb-1">Audit Mutasi Wallet</h1>
    <p class="text-muted small mb-0">
      Catatan ini bersifat tetap dan tidak dapat diubah.
    </p>
  </header>

  <!-- Komponen Filter Mutasi -->
  <div class="mb-4">
    <?php require __DIR__ . '/../../components/filter_mutasi.php'; ?>
  </div>

  <!-- Komponen Tabel Mutasi -->
  <div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-3 p-md-4">
      <?php require __DIR__ . '/../../components/tabel_mutasi.php'; ?>
    </div>
  </div>

  <!-- Komponen Pagination -->
  <?php require __DIR__ . '/../../components/pagination.php'; ?>
</section>

<?php include '../../components/layout_admin_bottom.php'; ?>
