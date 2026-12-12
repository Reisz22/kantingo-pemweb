<?php
// Halaman admin: verifikasi dan proses pengajuan pencairan dana mitra
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/wallet.php';
require_once '../../../backend/models/keuangan.php';

// Guard: hanya admin yang boleh mengakses
wajib_role('admin');

// Daftar tab filter status pencairan
$tabs = [
  'pending'  => 'Menunggu',
  'paid'     => 'Sudah Ditransfer',
  'rejected' => 'Ditolak',
  'semua'    => 'Semua',
];

$tabInput = (string) ($_GET['tab'] ?? 'pending');
$tabAktif = array_key_exists($tabInput, $tabs) ? $tabInput : 'pending';
$tabUrlDasar = BASE_URL . 'frontend/pages/admin/pencairan.php';

// Ambil daftar pengajuan pencairan sesuai tab aktif
$statusFilter = $tabAktif === 'semua' ? null : $tabAktif;
$daftarPencairan = getAllPencairan($statusFilter);

$judul = 'Proses Pencairan — KantinGO';
$menuAktif = 'pencairan';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-pencairan-admin">
  <header class="mb-4">
    <h1 id="judul-pencairan-admin" class="h4 fw-bold mb-1">Proses Pencairan Mitra</h1>
    <p class="text-muted small mb-0">
      Verifikasi pengajuan penarikan saldo dan transfer ke rekening tujuan mitra.
    </p>
  </header>

  <!-- Navigasi Tab Status -->
  <div class="mb-4">
    <?php include '../../components/pill_tabs.php'; ?>
  </div>

  <?php if (empty($daftarPencairan)): ?>
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body text-center text-muted py-5">
        <i class="bi bi-inbox fs-1 d-block mb-2" aria-hidden="true"></i>
        <h2 class="h6 fw-bold text-dark mb-1">Belum Ada Pengajuan</h2>
        <p class="small mb-0">
          Tidak ada pengajuan pencairan pada kategori <strong><?= e($tabs[$tabAktif]) ?></strong> saat ini.
        </p>
      </div>
    </div>
  <?php else: ?>
    <div class="row g-3">
      <?php foreach ($daftarPencairan as $item): ?>
        <?php
        $idPencairan = (int) $item['id'];
        $status      = (string) ($item['status'] ?? 'pending');
        $waktuAjuan  = !empty($item['created_at']) ? date('d M Y H:i', strtotime($item['created_at'])) : '-';
        $namaBank    = $item['bank_name'] ?? '-';
        $noRekening  = $item['account_number'] ?? '-';
        $atasNama    = $item['account_holder'] ?? '-';
        $catatanRef  = trim((string) ($item['reference_note'] ?? ''));
        $alasanTolak = trim((string) ($item['rejection_reason'] ?? ''));
        $diprosesOleh = trim((string) ($item['processed_by_name'] ?? ''));
        ?>
        <div class="col-12 col-lg-6">
          <article class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex flex-column p-4">
              <!-- Header kartu: nama mitra, waktu, dan status -->
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                  <div class="small text-muted">Mitra</div>
                  <h2 class="h6 fw-bold mb-1"><?= e($item['warung_name'] ?? 'Mitra') ?></h2>
                  <div class="small text-muted">
                    <i class="bi bi-clock me-1" aria-hidden="true"></i>Diajukan: <?= e($waktuAjuan) ?>
                  </div>
                </div>

                <div>
                  <?php
                  $badgeStatus = $status;
                  include '../../components/status_badge.php';
                  ?>
                </div>
              </div>

              <!-- Nominal pencairan -->
              <div class="mb-3">
                <div class="small text-muted">Nominal Pencairan</div>
                <div class="fs-4 fw-bold text-primary"><?= e(formatRupiah($item['amount'] ?? 0)) ?></div>
              </div>

              <!-- Rekening tujuan ditampilkan menonjol -->
              <div class="alert alert-light border border-primary border-opacity-25 rounded-3 p-3 mb-3">
                <div class="small text-muted fw-semibold text-uppercase mb-1">Rekening Tujuan Transfer</div>
                <div class="fw-bold text-dark"><?= e($namaBank) ?> &mdash; <span class="font-monospace"><?= e($noRekening) ?></span></div>
                <div class="small text-dark">a.n. <strong><?= e($atasNama) ?></strong></div>
              </div>

              <!-- Info referensi / alasan penolakan jika ada -->
              <?php if ($catatanRef !== ''): ?>
                <div class="small text-success mb-2">
                  <i class="bi bi-receipt me-1" aria-hidden="true"></i>
                  <strong>Referensi Transfer:</strong> <?= e($catatanRef) ?>
                </div>
              <?php endif; ?>

              <?php if ($alasanTolak !== ''): ?>
                <div class="small text-danger mb-2">
                  <i class="bi bi-x-circle me-1" aria-hidden="true"></i>
                  <strong>Alasan Ditolak:</strong> <?= e($alasanTolak) ?>
                </div>
              <?php endif; ?>

              <?php if ($diprosesOleh !== ''): ?>
                <div class="small text-muted mb-3">
                  Diproses oleh: <?= e($diprosesOleh) ?>
                </div>
              <?php endif; ?>

              <!-- Aksi khusus status pending -->
              <?php if ($status === 'pending'): ?>
                <div class="mt-auto pt-3 border-top">
                  <form method="POST"
                        action="<?= e(BASE_URL . 'backend/proses/pencairan_selesai.php') ?>"
                        class="mb-2"
                        data-konfirmasi="Pastikan dana sudah ditransfer ke rekening mitra. Tandai pencairan ini selesai?">
                    <input type="hidden" name="id" value="<?= $idPencairan ?>">
                    <div class="mb-2">
                      <label for="ref-<?= $idPencairan ?>" class="form-label small fw-semibold mb-1">
                        Catatan / Nomor Referensi Transfer
                      </label>
                      <input type="text"
                             id="ref-<?= $idPencairan ?>"
                             name="reference_note"
                             class="form-control form-control-sm"
                             placeholder="Contoh: TRF-BCA-123456"
                             required>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                      <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold flex-grow-1">
                        <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Tandai Sudah Ditransfer
                      </button>
                      <button type="button"
                              class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold"
                              data-bs-toggle="modal"
                              data-bs-target="#modalTolakPencairan"
                              data-pencairan-id="<?= $idPencairan ?>"
                              data-pencairan-mitra="<?= e($item['warung_name'] ?? 'Mitra') ?>"
                              data-pencairan-jumlah="<?= e(formatRupiah($item['amount'] ?? 0)) ?>">
                        <i class="bi bi-x-lg me-1" aria-hidden="true"></i>Tolak
                      </button>
                    </div>
                  </form>
                </div>
              <?php endif; ?>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<!-- Modal Tolak Pengajuan Pencairan -->
<div class="modal fade" id="modalTolakPencairan" tabindex="-1" aria-labelledby="judulModalTolak" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="<?= e(BASE_URL . 'backend/proses/pencairan_tolak.php') ?>" class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-bottom">
        <h2 class="modal-title h6 fw-bold" id="judulModalTolak">Tolak Pengajuan Pencairan</h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="tolakPencairanId" value="">
        <p class="small text-muted mb-3">
          Pengajuan dari <strong id="tolakPencairanMitra">Mitra</strong> sebesar
          <strong id="tolakPencairanJumlah">Rp 0</strong> akan ditolak dan saldo dikembalikan ke mitra.
        </p>
        <div class="mb-0">
          <label for="tolakAlasanInput" class="form-label small fw-semibold">Alasan Penolakan</label>
          <textarea id="tolakAlasanInput"
                    name="rejection_reason"
                    class="form-control"
                    rows="3"
                    placeholder="Tuliskan alasan penolakan yang jelas untuk mitra..."
                    required></textarea>
        </div>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">Tolak Pencairan</button>
      </div>
    </form>
  </div>
</div>

<script>
// Isi data pengajuan ke dalam modal saat tombol Tolak diklik
document.addEventListener('DOMContentLoaded', function () {
  var modalTolak = document.getElementById('modalTolakPencairan');
  if (!modalTolak) return;

  modalTolak.addEventListener('show.bs.modal', function (event) {
    var tombol = event.relatedTarget;
    if (!tombol) return;

    document.getElementById('tolakPencairanId').value = tombol.getAttribute('data-pencairan-id') || '';
    document.getElementById('tolakPencairanMitra').textContent = tombol.getAttribute('data-pencairan-mitra') || 'Mitra';
    document.getElementById('tolakPencairanJumlah').textContent = tombol.getAttribute('data-pencairan-jumlah') || '';
    document.getElementById('tolakAlasanInput').value = '';
  });
});
</script>

<?php include '../../components/layout_admin_bottom.php'; ?>
