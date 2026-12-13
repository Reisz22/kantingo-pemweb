<?php
/**Reis
 * Proses penolakan pengajuan pencairan saldo warung oleh Admin.
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/wallet.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/pencairan.php');
}

//pencairan_tolak
wajib_role('admin');

$id = (int) ($_POST['id'] ?? 0);
$rejectionReason = trim((string) ($_POST['rejection_reason'] ?? ''));

if ($id <= 0) {
    flash('error', 'Data pencairan tidak ditemukan.');
    redirect('frontend/pages/admin/pencairan.php');
}

if (!wajibIsi($rejectionReason)) {
    flash('error', 'Alasan penolakan wajib diisi.');
    redirect('frontend/pages/admin/pencairan.php');
}

$panjangAlasan = function_exists('mb_strlen') ? mb_strlen($rejectionReason, 'UTF-8') : strlen($rejectionReason);
if ($panjangAlasan > 255) {
    flash('error', 'Alasan penolakan maksimal 255 karakter.');
    redirect('frontend/pages/admin/pencairan.php');
}

$user = currentUser();
$hasil = tolakPencairan($id, $user['id'], $rejectionReason);
flash($hasil['ok'] ? 'success' : 'error', $hasil['pesan']);
redirect('frontend/pages/admin/pencairan.php');
