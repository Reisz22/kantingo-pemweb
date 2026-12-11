<?php
/**
 * Komponen Tombol Keranjang Melayang.
 * Hanya tampil jika keranjang belanja tidak kosong.
 */
$itemKeranjang = $_SESSION['cart']['items'] ?? [];
$jumlahItem    = 0;
foreach ($itemKeranjang as $item) {
    $jumlahItem += (int) ($item['qty'] ?? 0);
}
?>
<?php if ($jumlahItem > 0) : ?>
  <div class="position-fixed bottom-0 end-0 p-3 mb-5 mb-md-3" style="z-index: 1025;">
    <a href="<?= e(BASE_URL . 'frontend/pages/customer/cart.php') ?>"
       class="btn bg-kg-lime rounded-pill shadow-lg fw-bold px-3 py-2 d-inline-flex align-items-center gap-2">
      <i class="bi bi-cart3 fs-5"></i>
      <span>Keranjang</span>
      <span class="badge rounded-pill text-bg-dark"><?= e((string) $jumlahItem) ?></span>
    </a>
  </div>
<?php endif; ?>
