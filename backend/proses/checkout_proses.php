<?php
/**
 * Proses checkout pesanan pembeli (mendukung multi-warung: 1 warung = 1 order).
 * Menghitung ulang di server & menyimpan seluruh order dalam satu transaksi DB.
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
if (!$cart || empty($cart['items'])) {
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

// Kelompokkan item keranjang berdasarkan warung_id & validasi ulang harga dari DB
$orderPerWarung = [];
$serviceFee = (int) getServiceFee();

foreach ($cart['items'] as $item) {
    $menuId = (int) ($item['menu_id'] ?? 0);
    $qty = (int) ($item['qty'] ?? 0);
    $menu = getMenuById($menuId);

    if (!$menu || (int) $menu['is_available'] !== 1) {
        flash('error', 'Ada menu yang tidak tersedia. Silakan periksa kembali keranjang Anda.');
        redirect('frontend/pages/customer/cart.php');
    }

    if ($qty < 1 || $qty > 20) {
        flash('error', 'Jumlah pesanan per menu harus antara 1 sampai 20.');
        redirect('frontend/pages/customer/cart.php');
    }

    $warungId = (int) $menu['warung_id'];
    if (!isset($orderPerWarung[$warungId])) {
        $warung = getWarungById($warungId);
        if (!$warung || $warung['status'] !== 'approved' || (int) $warung['is_open'] !== 1) {
            flash('error', 'Ada warung yang sedang tutup atau tidak tersedia.');
            redirect('frontend/pages/customer/cart.php');
        }
        $orderPerWarung[$warungId] = [
            'subtotal' => 0,
            'items' => [],
        ];
    }

    $hargaAsli = (int) $menu['price'];
    $orderPerWarung[$warungId]['subtotal'] += $hargaAsli * $qty;
    $orderPerWarung[$warungId]['items'][] = [
        'menu_id' => $menuId,
        'menu_name' => $menu['name'],
        'qty' => $qty,
        'unit_price' => $hargaAsli,
        'notes' => trim((string) ($item['catatan'] ?? '')),
    ];
}

$user = currentUser();
$orderIds = [];

try {
    $pdo->beginTransaction();

    $urutan = 0;
    foreach ($orderPerWarung as $warungId => $dataOrder) {
        $subtotal = $dataOrder['subtotal'];
        // Biaya layanan hanya dibebankan 1 kali pada order pertama dalam satu checkout
        $biayaOrder = ($urutan === 0) ? $serviceFee : 0;
        $total = $subtotal + $biayaOrder;
        $orderCode = 'KG-' . date('ymd') . '-' . buatKodeAcak(4);

        $orderId = insertOrder($user['id'], $warungId, $orderCode, $pickupTime, $subtotal, $biayaOrder, $total, $notes);

        foreach ($dataOrder['items'] as $item) {
            insertOrderItem($orderId, $item['menu_id'], $item['menu_name'], $item['qty'], $item['unit_price'], $item['notes']);
        }

        $paymentCode = 'PAY-' . strtoupper(uniqid());
        insertPayment($orderId, $paymentCode, $total);

        $orderIds[] = $orderId;
        $urutan++;
    }

    $pdo->commit();
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Terjadi kesalahan saat memproses pesanan. Silakan coba lagi.');
    redirect('frontend/pages/customer/checkout.php');
}

unset($_SESSION['cart']);
flash('success', count($orderIds) > 1
    ? count($orderIds) . ' pesanan berhasil dibuat. Silakan selesaikan pembayaran QRIS.'
    : 'Pesanan berhasil dibuat. Silakan selesaikan pembayaran QRIS.');

if (count($orderIds) === 1) {
    redirect('frontend/pages/customer/bayar-qris.php?order_id=' . $orderIds[0]);
}

redirect('frontend/pages/customer/bayar-qris.php?order_ids=' . implode(',', $orderIds));
