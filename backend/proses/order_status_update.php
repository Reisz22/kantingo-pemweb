<?php
/**Reis
 * Proses update status pesanan oleh Mitra (hanya dari 'diproses' menjadi 'siap').
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/order.php';
require_once dirname(__DIR__) . '/models/wallet.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/mitra/pesanan.php');
}

//memakai wajib_mitra_approved, getWarungByOwnerId, formatRupiah Athar
wajib_role('warung_owner');
wajib_mitra_approved();

$orderId = (int) ($_POST['order_id'] ?? 0);
if ($orderId <= 0) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect('frontend/pages/mitra/pesanan.php');
}

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$order = getOrderDetail($orderId);

if (!$order || !$warung || (int) $order['warung_id'] !== (int) $warung['id']) {
    flash('error', 'Anda tidak memiliki akses ke pesanan ini.');
    redirect('frontend/pages/mitra/pesanan.php');
}

if ($order['status'] !== 'diproses') {
    flash('error', 'Hanya pesanan berstatus diproses yang bisa ditandai siap.');
    redirect('frontend/pages/mitra/pesanan.php');
}

//ubah status & kredit saldo mitra
try {
    $pdo->beginTransaction();

    if (!ubahStatusOrder($orderId, 'diproses', 'siap')) {
        $pdo->rollBack();
        flash('error', 'Gagal mengubah status pesanan.');
        redirect('frontend/pages/mitra/pesanan.php');
    }

    kreditSaldoMitra($orderId);
    $pdo->commit();

    flash('success', 'Pesanan siap diambil. ' . formatRupiah($order['subtotal']) . ' masuk ke saldo Anda.');
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Gagal memproses status pesanan dan kredit saldo.');
}

redirect('frontend/pages/mitra/pesanan.php');
