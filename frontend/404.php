<?php
require_once __DIR__ . '/backend/includes/session.php';

// Setel status HTTP 404 sebelum ada output HTML
http_response_code(404);
$judul = 'Halaman Tidak Ditemukan';

// Tentukan tujuan tombol berdasarkan status login pengguna
$user = currentUser();
if ($user) {
  $pathAsli   = pathBerandaRole($user['role'] ?? '');
  // Hapus awalan 'frontend/pages/auth/' lebih dulu sebelum 'frontend/pages/' dan '.php'
  $pathPendek = str_replace(['frontend/pages/auth/', 'frontend/pages/', '.php'], '', $pathAsli);
  $urlTombol  = BASE_URL . $pathPendek;
  $teksTombol = 'Kembali ke Beranda';
} else {
  $urlTombol  = BASE_URL . 'login';
  $teksTombol = 'Ke Halaman Login';
}

require_once __DIR__ . '/frontend/components/head.php';
?>
<main class="min-vh-100 d-flex align-items-center justify-content-center p-4">
  <section class="card card-kg p-4 p-md-5 text-center w-100" style="max-width: 440px;">
    <i class="bi bi-emoji-frown display-3 text-muted mb-2" aria-hidden="true"></i>
    <p class="display-1 fw-bold mb-2" style="color: var(--kg-primary);">404</p>
    <h1 class="h4 fw-bold mb-2">Halaman tidak ditemukan</h1>
    <p class="text-muted mb-4">Alamat yang kamu buka tidak ada atau sudah dipindahkan.</p>
    <div>
      <a href="<?= e($urlTombol) ?>" class="btn btn-kg px-4 py-2"><?= e($teksTombol) ?></a>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/frontend/components/scripts.php'; ?>