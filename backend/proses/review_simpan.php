<?php
/**Reis
 * Proses simpan ulasan pembeli untuk pesanan yang sudah selesai.
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/order.php';
require_once dirname(__DIR__) . '/models/review.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/status.php');
}

wajib_role('customer');

$orderId = (int) ($_POST['order_id'] ?? 0);
$rating = (int) ($_POST['rating'] ?? 0);
$comment = trim((string) ($_POST['comment'] ?? ''));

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

if ($rating < 1 || $rating > 5) {
    flash('error', 'Rating harus bernilai antara 1 sampai 5.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

$panjangKomentar = function_exists('mb_strlen') ? mb_strlen($comment, 'UTF-8') : strlen($comment);
if ($panjangKomentar > 500) {
    flash('error', 'Komentar maksimal 500 karakter.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

if ($order['status'] !== 'selesai') {
    flash('error', 'Ulasan hanya dapat diberikan untuk pesanan yang sudah selesai.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

if (hasUserReviewedOrder($orderId)) {
    flash('error', 'Pesanan ini sudah pernah Anda ulas.');
    redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
}

//simpan ulasan & hitung ulang rating
try {
    $pdo->beginTransaction();

    insertReview($user['id'], $order['warung_id'], $orderId, $rating, $comment);
    hitungUlangRatingWarung($order['warung_id']);

    $pdo->commit();
    flash('success', 'Ulasan Anda berhasil disimpan.');
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Gagal menyimpan ulasan. Silakan coba lagi.');
}

redirect('frontend/pages/customer/status-detail.php?id=' . $orderId);
