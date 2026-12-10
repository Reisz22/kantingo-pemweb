<?php
$isBuka = (int) ($warung['is_open'] ?? 0) === 1;
$rating = number_format((float) ($warung['rating-avg'] ?? ($warung['rating'] ?? 0)), 1);
$estimasi = (int) ($warung['estimated_minutes'] ?? 15);
?>
<article class="card card-kg h-100 overflow-hidden">
    <a href="<?= e(BASE_URL . 'frontend/pages/customer/detail-warung.php?id=' . (int) $warung['id']) ?>"
        class="text-decoration-none text-dark d-flex flex-column h-100">
        <?php if (!empty($warung['logo_path'])) : ?>
            <img src="<?= e(BASE_URL . 'backend/uploads/' . $warung['logo_path']) ?>"
                alt="<?= e($warung['name']) ?>" class="w-100 object-fit-cover" style="height: 140px;">
        <?php else : ?>
            <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 140px;">
                <i class="bi bi-image fs-1"></i>
            </div>
        <?php endif; ?>
        
        <div class="card-body d-flex flex-column">
            <div class="d-flex jsutify-content-between align-items-start gap-2 mb-1">
                <h2 class="h6 fw-bold mb-0"><?= e($warung['name']) ?></h2>
                <span class="badge rounded-pill <?= $isBuka ? 'text-bg-success' : 'text-bg-secondary' ?>">
                    <?= $isBuka ? 'Buka' : 'Tutup' ?>
                </span>
            </div>
            <p class="small text-muted mb-2"><?= e($warung['canteen_name'] ?? '') ?></p>
            <div class="mt-auto d-flex justify-content-between small text-muted">
                <span><i class="bi bi-clock me-1"></i><?= e ((string) $estimasi) ?> mnt</span>
                <span><i class="bi bi-star-fill text-warning me-1"></i><?= e($rating) ?></span>
            </div>
        </div>
    </a>
</article>