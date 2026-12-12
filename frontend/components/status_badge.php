<?php
// Variabel input: $badgeStatus ('pending'|'paid'|'rejected')
$statusRaw = $badgeStatus ?? '';
[$kelasBadge, $labelBadge] = match ($statusRaw) {
  'pending'  => ['text-bg-warning', 'Menunggu Proses'],
  'paid'     => ['text-bg-success', 'Sudah Ditransfer'],
  'rejected' => ['text-bg-danger', 'Ditolak'],
  default    => ['text-bg-secondary', $statusRaw !== '' ? $statusRaw : '-'],
};
?>
<span class="badge rounded-pill <?= e($kelasBadge) ?>"><?= e($labelBadge) ?></span>