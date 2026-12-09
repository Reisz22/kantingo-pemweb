<?php
// Ambil pesan flash dari session; tidak tampil jika null
$flash = getFlash();
if (!empty($flash)) :
  $tipeRaw = $flash['type'] ?? ($flash['tipe'] ?? 'info');
  $pesan   = $flash['message'] ?? ($flash['pesan'] ?? '');

  // Petakan tipe flash ke class alert Bootstrap
  $kelasAlert = match ($tipeRaw) {
    'sukses', 'success' => 'alert-success',
    'error', 'danger'   => 'alert-danger',
    default             => 'alert-info',
  };
?>
  <aside class="container mt-3" aria-live="polite">
    <div class="alert <?= e($kelasAlert) ?> alert-dismissible fade show rounded-4 shadow-sm mb-0" role="alert">
      <?= e($pesan) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
  </aside>
<?php endif; ?>