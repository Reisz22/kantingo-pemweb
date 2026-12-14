<?php
/**Reis
 * Proses penyelesaian pencairan saldo warung oleh Admin.
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/wallet.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/pencairan.php');
}

//pencairan_selesai
wajib_role('admin');

$id = (int) ($_POST['id'] ?? 0);
$referenceNote = trim((string) ($_POST['reference_note'] ?? ''));

if ($id <= 0) {
    flash('error', 'Data pencairan tidak ditemukan.');
    redirect('frontend/pages/admin/pencairan.php');
}

$panjangCatatan = function_exists('mb_strlen') ? mb_strlen($referenceNote, 'UTF-8') : strlen($referenceNote);
if ($panjangCatatan > 255) {
    flash('error', 'Catatan referensi maksimal 255 karakter.');
    redirect('frontend/pages/admin/pencairan.php');
}

$user = currentUser();
$hasil = selesaikanPencairan($id, $user['id'], $referenceNote);
flash($hasil['ok'] ? 'success' : 'error', $hasil['pesan']);
redirect('frontend/pages/admin/pencairan.php');
