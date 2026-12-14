<?php
/**Reis
 * Proses konfirmasi pengambilan pesanan oleh pembeli (dari 'siap' menjadi 'selesai').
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

//konfirmasi_ambil
$user = currentUser();
$order = getOrderDetail($orderId);

if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
    flash('error', 'Anda tidak memiliki akses ke pesanan ini.');
    redirect('frontend/pages/customer/status.php');
}

if ($order['status'] !== 'siap') {
    flash('error', 'Pesanan belum siap untuk dikonfirmasi selesai.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

//menyelesaikan pesanan
if (selesaikanOrder($orderId)) {
    flash('success', 'Pesanan selesai. Terima kasih sudah memesan!');
} else {
    flash('error', 'Gagal menyelesaikan pesanan.');
}

redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
