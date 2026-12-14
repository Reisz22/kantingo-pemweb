<?php
/**Reis
 * Proses simulasi pembayaran QRIS oleh pembeli.
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/order.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/status.php');
}

wajib_role('customer');

$orderId = (int) ($_POST['order_id'] ?? 0);
if ($orderId <= 0) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect('frontend/pages/customer/status.php');
}

//proses bayar simulasi
$user = currentUser();
$order = getOrderDetail($orderId);

if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
    flash('error', 'Anda tidak memiliki akses ke pesanan ini.');
    redirect('frontend/pages/customer/status.php');
}

if ($order['status'] !== 'menunggu_pembayaran') {
    flash('error', 'Waktu pembayaran habis atau status pesanan sudah berubah.');
    redirect('frontend/pages/customer/status.php');
}

//memproses pembayaran
if (tandaiPembayaranLunas($orderId)) {
    flash('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

flash('error', 'Waktu pembayaran habis.');
redirect('frontend/pages/customer/status.php');
