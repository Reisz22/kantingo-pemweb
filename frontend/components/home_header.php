<?php
// Ambil nama user yang login
$userAktif = currentUser();
$namaUser = $userAktif['name'] ?? 'Mahasiswa';
?>
<section class="header-kg rounded-bottom-4 py-4 px-3 px-md-4 mb-3">
    <div class="container">
        <p class="mb-1 small opacity-75">Selamat datang di KantinGO</p>
        <h1 class="h4 fw-bold mb-0">Halo, <?= e($namaUser) ?>!</h1>
    </div>
</section>