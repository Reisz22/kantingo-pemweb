<?php
/**
 * Proses simulasi pembayaran QRIS oleh pembeli (mendukung 1 atau beberapa pesanan sekaligus).
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/order.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/status.php');
}

wajib_role('customer');

$rawIds = trim((string) ($_POST['order_ids'] ?? ($_POST['order_id'] ?? '')));
$orderIds = array_values(array_unique(array_filter(array_map('intval', explode(',', $rawIds)), function ($id) {
    return $id > 0;
})));

if (empty($orderIds)) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect('frontend/pages/customer/status.php');
}

$user = currentUser();
$berhasil = [];

foreach ($orderIds as $orderId) {
    $order = getOrderDetail($orderId);

    if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
        flash('error', 'Anda tidak memiliki akses ke pesanan ini.');
        redirect('frontend/pages/customer/status.php');
    }

    if ($order['status'] !== 'menunggu_pembayaran') {
        continue;
    }

    if (tandaiPembayaranLunas($orderId)) {
        $berhasil[] = $orderId;
    }
}

if (count($berhasil) === 0) {
    flash('error', 'Waktu pembayaran habis atau status pesanan sudah berubah.');
    redirect('frontend/pages/customer/status.php');
}

if (count($orderIds) === 1 && count($berhasil) === 1) {
    flash('success', 'Pembayaran berhasil! Pesanan Anda sedang diproses.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $berhasil[0]);
}

flash('success', 'Pembayaran berhasil untuk ' . count($berhasil) . ' pesanan! Pesanan Anda sedang diproses.');
redirect('frontend/pages/customer/status.php?tab=aktif');
