<?php
$teksJudul = $judulHalaman ?? ($judul ??'KantinGO');
$linkKembali = $kembaliKe ?? (BASE_URL . 'frontend/pages/customer/home.php');
?>
<section class="header-kg py-3 px-2 mb-3">
    <div class="container d-flex align-items-center gap-3">
        <a href="<?= e($linkKembali) ?>" class="btn btn-sm btn-light rounded-circle" aria-label="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="h5 fw-bold mb-0"><?= e($teksJudul) ?></h1>
    </div>
</section>