<?php
/**Reis
 * Proses hapus ulasan milik pembeli sendiri dan hitung ulang rating warung.
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/order.php';
require_once dirname(__DIR__) . '/models/review.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/status.php');
}

wajib_role('customer');

$orderId = (int) ($_POST['order_id'] ?? 0);
if ($orderId <= 0) {
    flash('error', 'Pesanan tidak ditemukan.');
    redirect('frontend/pages/customer/status.php');
}

$user = currentUser();
$order = getOrderDetail($orderId);

if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
    flash('error', 'Anda tidak memiliki akses ke pesanan ini.');
    redirect('frontend/pages/customer/status.php');
}

//hapus ulasan & hitung ulang rating
try {
    $pdo->beginTransaction();

    $terhapus = deleteReviewByOrder($orderId, $user['id']);
    if (!$terhapus) {
        $pdo->rollBack();
        flash('error', 'Ulasan tidak ditemukan.');
        redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
    }

    hitungUlangRatingWarung($order['warung_id']);

    $pdo->commit();
    flash('success', 'Ulasan berhasil dihapus.');
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Gagal menghapus ulasan. Silakan coba lagi.');
}

redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
