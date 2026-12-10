<?php
$daftarKategori = $daftarKategori ?? [];
$kategoriAktif = (int) ($_GET['kategori'] ?? 0);
?>
<section class="container mb-4" aria-label="Kategori Menu">
    <div class="d-flex gap-2 overflow-auto pb-1">
        <a href="<?= e(BASE_URL . 'frontend/pages/customer/search.php') ?>"
            class ="btn btn-sm rounded-pill text-nowrap <?= $kategoriAktif === 0 ? 'btn-kg' : 'btn-outline-primary bg-white' ?>">
            Semua
        </a>
        <?php foreach ($daftarKategori as $kat) : ?>
            <?php $aktif = ($kategoriAktif === (int) $kat['id']); ?>
            <a href="<?= e(BASE_URL . 'frontend/pages/customer/search.php?kategori=' . (int) $kat['id']) ?>"
                class="btn btn-sm rounded-pill text-nowrap <?= $aktif ? 'btn-kg' : 'btn-outline-primary bg-white' ?>">
                <?= e($kat['name']) ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>