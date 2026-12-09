<?php
$aktif = $menuAktif ?? '';

// Hitung total qty item di keranjang
$totalCart = 0;
foreach ($_SESSION['cart']['items'] ?? [] as $item) {
  $totalCart += (int) ($item['qty'] ?? 0);
}
?>
<nav class="d-md-none fixed-bottom bottom-nav-kg px-2 py-2" aria-label="Navigasi Mobile">
  <div class="d-flex justify-content-around align-items-center">
    <a href="<?= e(BASE_URL . 'frontend/pages/customer/home.php') ?>"
       class="nav-link-kg d-flex flex-column align-items-center <?= $aktif === 'home' ? 'active' : '' ?>">
      <i class="bi bi-house-door-fill fs-5"></i>
      <span>Beranda</span>
    </a>

    <a href="<?= e(BASE_URL . 'frontend/pages/customer/warung.php') ?>"
       class="nav-link-kg d-flex flex-column align-items-center <?= $aktif === 'warung' ? 'active' : '' ?>">
      <i class="bi bi-shop fs-5"></i>
      <span>Warung</span>
    </a>

    <!-- Tombol Cart bulat lime menonjol di tengah -->
    <a href="<?= e(BASE_URL . 'frontend/pages/customer/cart.php') ?>"
       class="btn-cart-fab d-flex align-items-center justify-content-center position-relative text-decoration-none"
       aria-label="Keranjang">
      <i class="bi bi-cart3 fs-4"></i>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger">
        <?= e((string) $totalCart) ?>
      </span>
    </a>

    <a href="<?= e(BASE_URL . 'frontend/pages/customer/status.php') ?>"
       class="nav-link-kg d-flex flex-column align-items-center <?= $aktif === 'status' ? 'active' : '' ?>">
      <i class="bi bi-receipt fs-5"></i>
      <span>Pesanan</span>
    </a>

    <a href="<?= e(BASE_URL . 'frontend/pages/customer/profile.php') ?>"
       class="nav-link-kg d-flex flex-column align-items-center <?= $aktif === 'profile' ? 'active' : '' ?>">
      <i class="bi bi-person-fill fs-5"></i>
      <span>Profil</span>
    </a>
  </div>
</nav>