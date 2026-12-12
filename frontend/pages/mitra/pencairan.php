<?php
// Halaman mitra: pengaturan rekening bank, pengajuan tarik saldo, dan riwayat pencairan
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/keuangan.php';
// Guard: wajib mitra yang warungnya sudah disetujui
wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$warungId = (int) ($warung['id'] ?? 0);

// Ambil ringkasan keuangan dan riwayat pencairan warung
$ringkasan = getRingkasanKeuanganMitra($warungId);
$saldo = (int) ($ringkasan['saldo'] ?? 0);
$daftarPencairan = getPencairanByWarung($warungId);

// Data rekening bank tersimpan pada data warung
$bankName = trim((string) ($warung['bank_name'] ?? ''));
$bankAccountNumber = trim((string) ($warung['bank_account_number'] ?? ''));
$bankAccountName = trim((string) ($warung['bank_account_name'] ?? ''));
$rekeningLengkap = ($bankName !== '' && $bankAccountNumber !== '' && $bankAccountName !== '');
$bisaTarik = $rekeningLengkap && ($saldo >= MIN_PENCAIRAN);

$judul = 'Pencairan Dana — KantinGO';
$menuAktif = 'keuangan';

include '../../components/layout_mitra_top.php';
?>

<section aria-labelledby="judul-pencairan">
  <header class="mb-4">
    <h1 id="judul-pencairan" class="h4 fw-bold mb-1">Pencairan Dana</h1>
    <p class="text-muted small mb-0">Kelola rekening tujuan, ajukan penarikan saldo, dan pantau status pencairan Anda.</p>
  </header>

  <div class="row g-4 mb-4">
    <!-- (a) Form Rekening Bank Tujuan -->
    <div class="col-12 col-lg-6">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4">
          <h2 class="h6 fw-bold mb-3">
            <i class="bi bi-bank text-primary me-2" aria-hidden="true"></i>Rekening Bank Tujuan
          </h2>

          <form method="post"
                action="<?= e(BASE_URL . 'backend/proses/rekening_simpan.php') ?>"
                class="needs-validation"
                novalidate>
            <div class="mb-3">
              <label for="bankName" class="form-label fw-semibold">Nama Bank</label>
              <select class="form-select rounded-3" id="bankName" name="bank_name" required>
                <option value="" disabled <?= $bankName === '' ? 'selected' : '' ?>>Pilih bank...</option>
                <?php foreach (DAFTAR_BANK as $bank) : ?>
                  <option value="<?= e($bank) ?>" <?= $bankName === $bank ? 'selected' : '' ?>>
                    <?= e($bank) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback">Silakan pilih nama bank.</div>
            </div>

            <div class="mb-3">
              <label for="bankAccountNumber" class="form-label fw-semibold">Nomor Rekening</label>
              <input type="text"
                     class="form-control rounded-3"
                     id="bankAccountNumber"
                     name="bank_account_number"
                     value="<?= e($bankAccountNumber) ?>"
                     pattern="[0-9]{8,20}"
                     inputmode="numeric"
                     placeholder="Contoh: 1234567890"
                     required>
              <div class="form-text">Masukkan 8–20 digit angka tanpa spasi atau tanda hubung.</div>
              <div class="invalid-feedback">Nomor rekening harus 8–20 digit angka.</div>
            </div>

            <div class="mb-3">
              <label for="bankAccountName" class="form-label fw-semibold">Nama Pemilik Rekening</label>
              <input type="text"
                     class="form-control rounded-3"
                     id="bankAccountName"
                     name="bank_account_name"
                     value="<?= e($bankAccountName) ?>"
                     placeholder="Sesuai buku tabungan"
                     required>
              <div class="invalid-feedback">Nama pemilik rekening wajib diisi.</div>
            </div>

            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary rounded-pill px-4">
                <i class="bi bi-save me-1"></i>Simpan Rekening
              </button>
            </div>
          </form>
        </div>
      </article>
    </div>

    <!-- (b) Form Tarik Saldo -->
    <div class="col-12 col-lg-6">
      <article class="card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body p-4 d-flex flex-column">
          <h2 class="h6 fw-bold mb-3">
            <i class="bi bi-cash-stack text-success me-2" aria-hidden="true"></i>Tarik Saldo
          </h2>

          <div class="bg-light rounded-4 p-3 mb-3">
            <div class="small text-muted">Saldo Tersedia</div>
            <div class="h4 fw-bold text-primary mb-1"><?= e(formatRupiah($saldo)) ?></div>
            <div class="small text-muted">
              Minimum pencairan: <span class="fw-semibold text-dark"><?= e(formatRupiah(MIN_PENCAIRAN)) ?></span>
            </div>
          </div>

          <?php if (!$rekeningLengkap) : ?>
            <div class="alert alert-warning rounded-3 small py-2" role="alert">
              <i class="bi bi-exclamation-triangle me-1"></i>
              Lengkapi dan simpan rekening bank terlebih dahulu sebelum mengajukan pencairan.
            </div>
          <?php elseif ($saldo < MIN_PENCAIRAN) : ?>
            <div class="alert alert-info rounded-3 small py-2" role="alert">
              <i class="bi bi-info-circle me-1"></i>
              Saldo Anda belum mencapai batas minimum pencairan (<?= e(formatRupiah(MIN_PENCAIRAN)) ?>).
            </div>
          <?php endif; ?>

          <form method="post"
                action="<?= e(BASE_URL . 'backend/proses/pencairan_ajukan.php') ?>"
                data-konfirmasi="Ajukan pencairan saldo ke rekening terdaftar?"
                class="needs-validation mt-auto"
                novalidate>
            <div class="mb-3">
              <label for="jumlahPencairan" class="form-label fw-semibold">Jumlah Pencairan (Rp)</label>
              <input type="text"
                     class="form-control rounded-3"
                     id="jumlahPencairan"
                     name="jumlah"
                     inputmode="numeric"
                     data-min="<?= (int) MIN_PENCAIRAN ?>"
                     data-max="<?= $saldo ?>"
                     placeholder="Contoh: 10.000 atau 10000"
                     required
                     <?= $bisaTarik ? '' : 'disabled' ?>>
              <div class="invalid-feedback">
                Masukkan nominal antara <?= e(formatRupiah(MIN_PENCAIRAN)) ?> hingga <?= e(formatRupiah($saldo)) ?> (contoh: 10.000).
              </div>
            </div>

            <button type="submit"
                    class="btn btn-success rounded-pill w-100 py-2 fw-semibold"
                    <?= $bisaTarik ? '' : 'disabled' ?>>
              <i class="bi bi-send me-1"></i>Ajukan Pencairan
            </button>
          </form>
        </div>
      </article>
    </div>
  </div>

  <!-- (c) Riwayat Pencairan -->
  <section aria-labelledby="judul-riwayat">
    <h2 id="judul-riwayat" class="h5 fw-bold mb-3">Riwayat Pencairan</h2>

    <?php if (empty($daftarPencairan)) : ?>
      <div class="card border-0 shadow-sm rounded-4 p-4 text-center text-muted">
        <i class="bi bi-clock-history fs-2 mb-2" aria-hidden="true"></i>
        <p class="mb-0 small">Belum ada riwayat pengajuan pencairan dana.</p>
      </div>
    <?php else : ?>
      <div class="d-flex flex-column gap-3">
        <?php foreach ($daftarPencairan as $item) : ?>
          <?php
          $badgeStatus = $item['status'] ?? '';
          $jumlahItem = (int) ($item['amount'] ?? 0);
          $bankTujuan = trim((string) ($item['bank_name'] ?? ''));
          $noRekTujuan = trim((string) ($item['bank_account_number'] ?? ''));
          $atasNamaTujuan = trim((string) ($item['bank_account_name'] ?? ''));
          $referensi = trim((string) ($item['reference_note'] ?? ''));
          $alasanTolak = trim((string) ($item['rejection_reason'] ?? ''));
          ?>
          <article class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3 p-md-4">
              <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                <div>
                  <div class="h5 fw-bold text-dark mb-1"><?= e(formatRupiah($jumlahItem)) ?></div>
                  <div class="small text-muted">
                    <i class="bi bi-bank me-1"></i>
                    <?= e($bankTujuan !== '' ? $bankTujuan : '-') ?>
                    &bull; <?= e($noRekTujuan !== '' ? $noRekTujuan : '-') ?>
                    (a.n. <?= e($atasNamaTujuan !== '' ? $atasNamaTujuan : '-') ?>)
                  </div>
                </div>
                <div>
                  <?php require __DIR__ . '/../../components/status_badge.php'; ?>
                </div>
              </div>

              <div class="d-flex flex-wrap gap-3 small text-muted border-top pt-2 mt-2">
                <?php if (!empty($item['requested_at'])) : ?>
                  <span>
                    <i class="bi bi-calendar-plus me-1"></i>Diajukan: <?= e(date('d M Y H:i', strtotime($item['requested_at']))) ?>
                  </span>
                <?php endif; ?>
                <?php if (!empty($item['processed_at'])) : ?>
                  <span>
                    <i class="bi bi-calendar-check me-1"></i>Diproses: <?= e(date('d M Y H:i', strtotime($item['processed_at']))) ?>
                  </span>
                <?php endif; ?>
              </div>

              <?php if ($referensi !== '') : ?>
                <div class="alert alert-success rounded-3 small py-2 px-3 mt-2 mb-0">
                  <strong>Nomor Referensi:</strong> <?= e($referensi) ?>
                </div>
              <?php endif; ?>

              <?php if ($alasanTolak !== '') : ?>
                <div class="alert alert-danger rounded-3 small py-2 px-3 mt-2 mb-0">
                  <strong>Alasan Penolakan:</strong> <?= e($alasanTolak) ?>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const inputJumlah = document.getElementById('jumlahPencairan');
  if (!inputJumlah) return;

  const min = Number(inputJumlah.dataset.min || 0);
  const max = Number(inputJumlah.dataset.max || 0);
  const polaNominal = /^(?:\d+|\d{1,3}(?:\.\d{3})+)$/;

  const validasiNominal = () => {
    const nilaiBersih = inputJumlah.value.replace(/[^0-9.]/g, '');
    if (nilaiBersih !== inputJumlah.value) {
      inputJumlah.value = nilaiBersih;
    }

    const nilai = nilaiBersih.trim();
    if (nilai === '') {
      inputJumlah.setCustomValidity('');
      return;
    }

    if (!polaNominal.test(nilai)) {
      inputJumlah.setCustomValidity('Format nominal tidak valid.');
      return;
    }

    const angka = Number(nilai.replace(/\./g, ''));
    if (!Number.isFinite(angka) || angka < min || angka > max) {
      inputJumlah.setCustomValidity('Nominal di luar batas yang diizinkan.');
      return;
    }

    inputJumlah.setCustomValidity('');
  };

  inputJumlah.addEventListener('input', validasiNominal);
  validasiNominal();
});
</script>

<?php include '../../components/layout_mitra_bottom.php'; ?>
