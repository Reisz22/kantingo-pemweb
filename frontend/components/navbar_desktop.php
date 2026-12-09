<?php
$aktif = $menuAktif ?? '';

// Hitung total qty item di keranjang
$totalCart = 0;
foreach ($_SESSION['cart']['items'] ?? [] as $item) {
  $totalCart += (int) ($item['qty'] ?? 0);
}
?>
<header class="d-none d-md-block sticky-top">
  <nav class="navbar navbar-expand-md navbar-dark bg-kg-primary shadow-sm py-2" aria-label="Navigasi Utama">
    <div class="container">
      <a class="navbar-brand fw-bold fs-4" href="<?= e(BASE_URL . 'frontend/pages/customer/home.php') ?>">
        Kantin<span class="text-kg-lime">GO</span>
      </a>

      <ul class="navbar-nav mx-auto gap-3">
        <li class="nav-item">
          <a class="nav-link <?= $aktif === 'home' ? 'active text-kg-lime fw-semibold' : '' ?>"
             href="<?= e(BASE_URL . 'frontend/pages/customer/home.php') ?>">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $aktif === 'warung' ? 'active text-kg-lime fw-semibold' : '' ?>"
             href="<?= e(BASE_URL . 'frontend/pages/customer/warung.php') ?>">Warung</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $aktif === 'status' ? 'active text-kg-lime fw-semibold' : '' ?>"
             href="<?= e(BASE_URL . 'frontend/pages/customer/status.php') ?>">Pesanan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $aktif === 'profile' ? 'active text-kg-lime fw-semibold' : '' ?>"
             href="<?= e(BASE_URL . 'frontend/pages/customer/profile.php') ?>">Profil</a>
        </li>
      </ul>

      <a href="<?= e(BASE_URL . 'frontend/pages/customer/cart.php') ?>"
         class="btn bg-kg-lime rounded-pill fw-semibold px-3 d-inline-flex align-items-center gap-2">
        <i class="bi bi-cart3"></i>
        <span>Keranjang</span>
        <span class="badge rounded-pill text-bg-dark"><?= e((string) $totalCart) ?></span>
      </a>
    </div>
  </nav>
</header>