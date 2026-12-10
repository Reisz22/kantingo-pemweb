<?php
$tersedia = (int) ($menu['is_available'] ?? 0) === 1;
$warungBuka = (int) ($menu['warung_is_open'] ?? 1) === 1;
$bisaPesan = $tersedia && $warungBuka;
$urlKembali = $kembali ?? 'frontend/pages/customer/home.php';
?>
<article class="card card-kg h-100 overflow-hidden">
    <a href="<? e(BASE_URL . 'frontend/pages/customer/menu-detail.php?id=' . (int) $menu['id'])
?>"
    class="text-decoration-none text-dark">
    <?php if (!empty($menu['image_path'])) : ?>
        <img src="<?= e(BASE_URL . 'backend/uploads/' . $menu['image_path']) ?>"
            alt="<?= e($menu['name']) ?>" class="w-100 object-fit-cover" style="height: 130px;">
            <?php else : ?>
                <div class='bg-light d-flex align-items-center jsutify-content-center text-muted" style="height: 130px;">
                    <i class="bi bi-image fs-1"></i>
                </div>
            <?php endif; ?>
    </a>

    <div class="card-body d-flex flex-column">
        <a href="<?= e(BASE_URL . 'frontend/pages/customer/menu-detail.php?id=' . (int) $menu['id']) ?>"
           class="text-decoration-none text-dark">
          <h2 class="h6 fw-semibold mb-1"><?= e($menu['name']) ?></h2>
        </a>
        <p class="small text-muted mb-2"><?= e($menu['warung_name'] ?? '') ?></p>

        <div class="mt-auto d-flex justify-content-between align-items-center">
            <span class="fw-bold text-primary"><?= e(formatRupiah((int) $menu['price'])) ?></span>
            <form action="<?= e(BASE_URL . 'backend/proses/keranjang_proses.php') ?>" method="POST">
                <input type="hidden" name="aksi" value="tambah">
                <input type="hidden" name="menu_id" value="<? (int) $menu['id'] ?>">
                <input type="hidden" name="qty" value="1">
                <input type="hidden" name="catatan" value="">
                <input type="hidden" name="kembali" value="<?= e($urlKembali) ?>">
                <button type="submit" class="btn btn-sm btn-kg rounded-circle" aria-label="Tambah ke keranjang" <?= $bisaPesan ? '' : 'disabled' ?>>
                    <i class="bi bi-plus-lg"></i>
                </button>
            </form>
        </div>
    </div>
</article>

