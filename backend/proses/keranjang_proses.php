<?php
/**Reis
 * Proses manajemen keranjang belanja berbasis session (Pembeli).
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/menu.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/cart.php');
}

wajib_role('customer');

/**
 * Memastikan path redirect kembali hanya mengarah ke halaman customer yang aman.
 */
function tujuanRedirectCart($kembali)
{
    $kembali = ltrim(trim((string) $kembali), '/');
    if (strpos($kembali, "\n") !== false || strpos($kembali, "\r") !== false) {
        return 'frontend/pages/customer/cart.php';
    }
    if (strpos($kembali, 'frontend/pages/customer/') === 0) {
        return $kembali;
    }
    return 'frontend/pages/customer/cart.php';
}

/**
 * Menambahkan menu ke keranjang session dengan validasi ketersediaan & aturan 1 warung.
 */
//memvalidasi & simpan ke session
function prosesTambahCart($menuId, $qty, $catatan)
{
    if ($qty < 1 || $qty > 20) {
        flash('error', 'Jumlah menu harus antara 1 sampai 20.');
        return;
    }

    $menu = getMenuById($menuId);
    if (!$menu || (int) $menu['is_available'] !== 1) {
        flash('error', 'Menu tidak ditemukan atau sedang tidak tersedia.');
        return;
    }

    $warung = getWarungById($menu['warung_id']);
    if (!$warung || $warung['status'] !== 'approved' || (int) $warung['is_open'] !== 1) {
        flash('error', 'Warung sedang tutup atau belum tersedia.');
        return;
    }

    $warungIdBaru = (int) $menu['warung_id'];
    $direset = false;

    // Aturan 1 keranjang = 1 warung: reset jika beda warung
    if (!empty($_SESSION['cart']['items']) && (int) ($_SESSION['cart']['warung_id'] ?? 0) !== $warungIdBaru) {
        $_SESSION['cart'] = ['warung_id' => $warungIdBaru, 'items' => []];
        $direset = true;
    }

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = ['warung_id' => $warungIdBaru, 'items' => []];
    }

    $qtyLama = (int) ($_SESSION['cart']['items'][$menuId]['qty'] ?? 0);
    $qtyBaru = $qtyLama + $qty;
    if ($qtyBaru > 20) {
        flash('error', 'Jumlah maksimal per menu adalah 20.');
        return;
    }

    // Nama dan harga selalu diambil dari database, bukan dari form
    $_SESSION['cart']['warung_id'] = $warungIdBaru;
    $_SESSION['cart']['items'][$menuId] = [
        'menu_id' => $menuId,
        'nama' => $menu['name'],
        'harga' => (int) $menu['price'],
        'qty' => $qtyBaru,
        'catatan' => $catatan,
    ];

    if ($direset) {
        flash('info', 'Keranjang direset karena beda warung.');
    } else {
        flash('success', 'Menu berhasil ditambahkan ke keranjang.');
    }
}

$aksi = trim((string) ($_POST['aksi'] ?? ''));
$menuId = (int) ($_POST['menu_id'] ?? 0);
$qty = (int) ($_POST['qty'] ?? 1);
$catatan = trim((string) ($_POST['catatan'] ?? ''));
$tujuan = tujuanRedirectCart($_POST['kembali'] ?? '');

//menangani update_qty, hapus, kosongkan
if ($aksi === 'tambah') {
    prosesTambahCart($menuId, $qty, $catatan);
} elseif ($aksi === 'update_qty') {
    if (isset($_SESSION['cart']['items'][$menuId])) {
        if ($qty <= 0) {
            unset($_SESSION['cart']['items'][$menuId]);
            if (empty($_SESSION['cart']['items'])) {
                unset($_SESSION['cart']);
            }
        } else {
            $_SESSION['cart']['items'][$menuId]['qty'] = min($qty, 20);
        }
        flash('success', 'Keranjang berhasil diperbarui.');
    }
} elseif ($aksi === 'hapus') {
    unset($_SESSION['cart']['items'][$menuId]);
    if (empty($_SESSION['cart']['items'])) {
        unset($_SESSION['cart']);
    }
    flash('success', 'Item dihapus dari keranjang.');
} elseif ($aksi === 'kosongkan') {
    unset($_SESSION['cart']);
    flash('success', 'Keranjang berhasil dikosongkan.');
} else {
    flash('error', 'Aksi keranjang tidak valid.');
}

redirect($tujuan);
