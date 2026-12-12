<?php
// Variabel input: $filterNilai (array), $tampilkanFilterMitra (bool), $daftarMitra (array id, name)
$filterNilai          = $filterNilai ?? [];
$tampilkanFilterMitra = !empty($tampilkanFilterMitra);
$daftarMitra          = $daftarMitra ?? [];

$opsiTipe = [
  'payment_received'   => 'Dana Masuk dari Pembeli',
  'merchant_credit'    => 'Penerusan / Penjualan Mitra',
  'withdrawal_request' => 'Pengajuan Pencairan',
  'withdrawal_refund'  => 'Pencairan Ditolak (Dikembalikan)',
];

// Pertahankan param id jika sedang membuka halaman detail mitra
$urlReset = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
if (!empty($_GET['id'])) {
  $urlReset .= '?id=' . (int) $_GET['id'];
}
?>
<form method="GET" class="row g-2 align-items-end mb-3">
  <?php if (!empty($_GET['id'])) : ?>
    <input type="hidden" name="id" value="<?= (int) $_GET['id'] ?>">
  <?php endif; ?>

  <div class="col-6 col-md-2">
    <label for="filterDari" class="form-label small text-muted mb-1">Dari Tanggal</label>
    <input type="date" id="filterDari" name="dari" class="form-control form-control-sm"
           value="<?= e($filterNilai['dari'] ?? '') ?>">
  </div>

  <div class="col-6 col-md-2">
    <label for="filterSampai" class="form-label small text-muted mb-1">Sampai Tanggal</label>
    <input type="date" id="filterSampai" name="sampai" class="form-control form-control-sm"
           value="<?= e($filterNilai['sampai'] ?? '') ?>">
  </div>

  <div class="col-12 col-md-3">
    <label for="filterTipe" class="form-label small text-muted mb-1">Jenis Mutasi</label>
    <select id="filterTipe" name="tipe" class="form-select form-select-sm">
      <option value="">Semua Jenis</option>
      <?php foreach ($opsiTipe as $val => $label) : ?>
        <option value="<?= e($val) ?>" <?= ($filterNilai['tipe'] ?? '') === $val ? 'selected' : '' ?>>
          <?= e($label) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="col-12 col-md-2">
    <label for="filterKode" class="form-label small text-muted mb-1">Kode Pesanan</label>
    <input type="text" id="filterKode" name="kode" class="form-control form-control-sm"
           placeholder="Contoh: KGO-..." value="<?= e($filterNilai['kode'] ?? '') ?>">
  </div>

  <?php if ($tampilkanFilterMitra) : ?>
    <div class="col-6 col-md-2">
      <label for="filterWarung" class="form-label small text-muted mb-1">Mitra Warung</label>
      <select id="filterWarung" name="warung_id" class="form-select form-select-sm">
        <option value="">Semua Mitra</option>
        <?php foreach ($daftarMitra as $mitra) : ?>
          <option value="<?= (int) $mitra['id'] ?>"
            <?= (string) ($filterNilai['warung_id'] ?? '') === (string) $mitra['id'] ? 'selected' : '' ?>>
            <?= e($mitra['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-6 col-md-2">
      <label for="filterWallet" class="form-label small text-muted mb-1">Wallet</label>
      <select id="filterWallet" name="wallet" class="form-select form-select-sm">
        <option value="">Semua Wallet</option>
        <option value="platform" <?= ($filterNilai['wallet'] ?? '') === 'platform' ? 'selected' : '' ?>>Platform</option>
        <option value="warung" <?= ($filterNilai['wallet'] ?? '') === 'warung' ? 'selected' : '' ?>>Warung</option>
      </select>
    </div>
  <?php endif; ?>

  <div class="col-12 col-md-auto d-flex gap-2">
    <button type="submit" class="btn btn-sm btn-kg px-3">Terapkan</button>
    <a href="<?= e($urlReset) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Reset</a>
  </div>
</form>