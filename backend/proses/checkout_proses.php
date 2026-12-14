<?php
/**Reis
 * Proses checkout pesanan pembeli: hitung ulang di server & simpan dalam transaksi DB.
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/menu.php';
require_once dirname(__DIR__) . '/models/order.php';
require_once dirname(__DIR__) . '/models/payment.php';
require_once dirname(__DIR__) . '/models/setting.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/checkout.php');
}


wajib_role('customer');

/**
 * Membuat kode acak huruf besar dan angka dengan panjang tertentu.
 */
function buatKodeAcak($panjang = 4)
{
    $karakter = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $hasil = '';
    $maks = strlen($karakter) - 1;
    for ($i = 0; $i < $panjang; $i++) {
        $hasil .= $karakter[random_int(0, $maks)];
    }
    return $hasil;
}

$cart = $_SESSION['cart'] ?? null;
if (!$cart || empty($cart['items']) || empty($cart['warung_id'])) {
    flash('error', 'Keranjang belanja Anda masih kosong.');
    redirect('frontend/pages/customer/cart.php');
}

$pickupTime = trim((string) ($_POST['pickup_time'] ?? ''));
$notes = trim((string) ($_POST['notes'] ?? ''));

// Validasi format jam pengambilan HH:MM dan tidak boleh sebelum waktu sekarang
if (!preg_match('/^([01]\d|2[0-3]):([0-5]\d)$/', $pickupTime) || $pickupTime < date('H:i')) {
    flash('error', 'Waktu pengambilan tidak valid atau sudah lewat.');
    redirect('frontend/pages/customer/checkout.php');
}

//memakai guard, getMenuById, getWarungById, getServiceFee Athar
$warungId = (int) $cart['warung_id'];
$warung = getWarungById($warungId);
if (!$warung || $warung['status'] !== 'approved' || (int) $warung['is_open'] !== 1) {
    flash('error', 'Warung sedang tutup atau tidak tersedia.');
    redirect('frontend/pages/customer/cart.php');
}

// Hitung ulang subtotal di server berdasarkan harga asli dari database
$itemsValid = [];
$subtotal = 0;

foreach ($cart['items'] as $item) {
    $menuId = (int) ($item['menu_id'] ?? 0);
    $qty = (int) ($item['qty'] ?? 0);
    $menu = getMenuById($menuId);

    if (!$menu || (int) $menu['is_available'] !== 1 || (int) $menu['warung_id'] !== $warungId) {
        flash('error', 'Ada menu yang tidak tersedia. Silakan periksa kembali keranjang Anda.');
        redirect('frontend/pages/customer/cart.php');
    }

    if ($qty < 1 || $qty > 20) {
        flash('error', 'Jumlah pesanan per menu harus antara 1 sampai 20.');
        redirect('frontend/pages/customer/cart.php');
    }

    $hargaAsli = (int) $menu['price'];
    $subtotal += $hargaAsli * $qty;
    $itemsValid[] = [
        'menu_id' => $menuId,
        'menu_name' => $menu['name'],
        'qty' => $qty,
        'unit_price' => $hargaAsli,
        'notes' => trim((string) ($item['catatan'] ?? '')),
    ];
}

//hitung ulang & simpan 3 tabel dalam 1 transaksi
$serviceFee = (int) getServiceFee();
$total = $subtotal + $serviceFee;
$user = currentUser();

//menerima & menyimpan dalam transaksi
try {
    $pdo->beginTransaction();

    $orderCode = 'KG-' . date('ymd') . '-' . buatKodeAcak(4);
    $orderId = insertOrder($user['id'], $warungId, $orderCode, $pickupTime, $subtotal, $serviceFee, $total, $notes);

    foreach ($itemsValid as $item) {
        insertOrderItem($orderId, $item['menu_id'], $item['menu_name'], $item['qty'], $item['unit_price'], $item['notes']);
    }

    $paymentCode = 'PAY-' . strtoupper(uniqid());
    insertPayment($orderId, $paymentCode, $total);

    $pdo->commit();
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
    redirect('frontend/pages/customer/checkout.php');
}

unset($_SESSION['cart']);
flash('success', 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran QRIS.');
redirect('frontend/pages/customer/bayar-qris.php?order_id=' . $orderId);
