<?php
$kataKunci = trim($_GET['q'] ?? '');
?>
<section class="container mb-3" aria-label="Pencarian Menu dan Warung">
    <form action="<?= e(BASE_URL . 'frontend/pages/customer/search.php') ?>" method="GET">
        <div class="input-group bg-white rounded-pill shadow-sm p-1">
            <span class="input-group-text bg-transparent border-0 text-muted ps-3">
                <i class="bi bi-search"></i>
            </span>
            <input type="search" name="q" class="form-control border-0 bg-transparent shadow-none"
            placeholder="Cari nasi goreng, es teh, atau warung..."
            value="<?= e($kataKunci) ?>">
            <button type="submit" class="btn btn-kg px-3">Cari</button>
        </div>
    </form>
</section>