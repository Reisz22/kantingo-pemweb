<?php
/**
 * Proses update status pesanan oleh Mitra (hanya dari 'diproses' menjadi 'siap').
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/order.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/mitra/pesanan.php');
}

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

if (ubahStatusOrder($orderId, 'diproses', 'siap')) {
    flash('success', 'Pesanan berhasil ditandai siap diambil.');
} else {
    flash('error', 'Gagal mengubah status pesanan.');
}

redirect('frontend/pages/mitra/pesanan.php');
