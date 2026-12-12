<?php
// Variabel input: $daftarMutasi (array), $tampilkanMitra (bool)
$daftarMutasi   = $daftarMutasi ?? [];
$tampilkanMitra = !empty($tampilkanMitra);
?>
<div class="table-responsive">
  <table class="table table-hover align-middle mb-0 small">
    <thead class="table-light">
      <tr>
        <th>Waktu</th>
        <?php if ($tampilkanMitra) : ?>
          <th>Mitra</th>
        <?php endif; ?>
        <th>Jenis</th>
        <th>Keterangan</th>
        <th class="text-end">Masuk</th>
        <th class="text-end">Keluar</th>
        <th class="text-end">Saldo</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($daftarMutasi)) : ?>
        <tr>
          <td colspan="<?= $tampilkanMitra ? 7 : 6 ?>" class="text-center text-muted py-4">
            Belum ada mutasi
          </td>
        </tr>
      <?php else : ?>
        <?php foreach ($daftarMutasi as $mutasi) : ?>
          <?php
          $tipe   = $mutasi['type'] ?? '';
          $wallet = $mutasi['wallet_type'] ?? ($mutasi['wallet'] ?? '');

          // Petakan label jenis mutasi sesuai kontrak
          $labelJenis = match ($tipe) {
            'payment_received'   => 'Dana Masuk dari Pembeli',
            'merchant_credit'    => $wallet === 'platform' ? 'Diteruskan ke Mitra' : 'Penjualan Masuk Saldo',
            'withdrawal_request' => 'Pengajuan Pencairan',
            'withdrawal_refund'  => 'Pencairan Ditolak (Dikembalikan)',
            default              => $tipe,
          };

          // Tentukan arah Masuk / Keluar dari direction atau jenis mutasi
          $arah = $mutasi['direction'] ?? '';
          if ($arah !== '') {
            $isMasuk = in_array($arah, ['credit', 'in', 'masuk'], true);
          } else {
            $isMasuk = ($tipe === 'payment_received')
              || ($tipe === 'withdrawal_refund')
              || ($tipe === 'merchant_credit' && $wallet !== 'platform');
          }

          $nominal = abs((int) ($mutasi['amount'] ?? 0));

          // Susun keterangan dengan order_code dan rincian payment_received
          $bagianKet = [];
          if (!empty($mutasi['order_code'])) {
            $bagianKet[] = 'Pesanan ' . $mutasi['order_code'];
          }
          if ($tipe === 'payment_received') {
            $bagianKet[] = 'menu ' . formatRupiah((int) ($mutasi['order_subtotal'] ?? 0))
              . ' + biaya admin ' . formatRupiah((int) ($mutasi['order_service_fee'] ?? 0));
          }
          if (!empty($mutasi['description'])) {
            $bagianKet[] = $mutasi['description'];
          }
          $teksKeterangan = !empty($bagianKet) ? implode(' — ', $bagianKet) : '-';
          ?>
          <tr>
            <td class="text-nowrap">
              <?= !empty($mutasi['created_at']) ? e(date('d M Y H:i', strtotime($mutasi['created_at']))) : '-' ?>
            </td>
            <?php if ($tampilkanMitra) : ?>
              <td><?= e($mutasi['warung_name'] ?? '-') ?></td>
            <?php endif; ?>
            <td><?= e($labelJenis) ?></td>
            <td><?= e($teksKeterangan) ?></td>
            <td class="text-end text-success fw-semibold text-nowrap">
              <?= $isMasuk ? e(formatRupiah($nominal)) : '-' ?>
            </td>
            <td class="text-end text-danger fw-semibold text-nowrap">
              <?= !$isMasuk ? e(formatRupiah($nominal)) : '-' ?>
            </td>
            <td class="text-end fw-semibold text-nowrap">
              <?= isset($mutasi['balance_after']) && $mutasi['balance_after'] !== null
                ? e(formatRupiah((int) $mutasi['balance_after']))
                : '-' ?>
            </td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
</div>