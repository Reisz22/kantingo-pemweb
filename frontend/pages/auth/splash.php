<?php
require_once __DIR__ . '/../../../backend/includes/session.php';

if (currentUser()) {
    header('Location: ' . BASE_URL . pathBerandaRole(currentUser()['role']));
    exit;
}

$judul = 'Selamat Datang di KantinGO';
require_once __DIR__ . '/../../components/head.php';
?>
<main class="min-vh-100 header-kg d-flex align-items-center justify-content-center p-4">
    <section class="text-center" style="max-width: 420px;">
        <div class="bg-white bg-opacity-10 rounded-circle d-inline-flex p-4 mb-3">
            <i class="bi bi-bag-check-fill text-kg-lime display-4"></i>
        </div>
        <h1 class="display-5 fw-extrabold mb-2">Kantin<span class="text-kg-lime">GO</span></h1>
        <p class="opacity-75 mb-4">Pesan makanan kantin kampus lebih cepat, tanpa antre panjang.</p>

        <div class="d-grid gap-2">
            <a href="<?=e (BASE_URL . 'frontend/pages/auth/login.php') ?>"
               class="btn bg-kg-lime rounded-pill fw-bold py-2">Masuk</a>
            <a href="<?=e (BASE_URL . 'frontend/pages/auth/register.php') ?>"
                class="btn btn-outline-light rounded-pill fw-semibold py-2">Daftar Akun Baru</a>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../../components/scripts.php'; ?>