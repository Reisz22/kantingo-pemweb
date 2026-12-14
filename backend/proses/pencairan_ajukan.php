<?php
/**Reis
 * Proses pengajuan pencairan saldo oleh Mitra warung.
 */

require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/wallet.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/mitra/pencairan.php');
}

//pencairan_ajukan
wajib_role('warung_owner');
wajib_mitra_approved();

$jumlahRaw = trim((string) ($_POST['jumlah'] ?? ''));
if (!preg_match('/^(?:\d+|\d{1,3}(?:\.\d{3})+)$/', $jumlahRaw)) {
    flash('error', 'Format nominal pencairan tidak valid. Gunakan angka atau pemisah ribuan titik (contoh: 10.000).');
    redirect('frontend/pages/mitra/pencairan.php');
}

$jumlah = (int) str_replace('.', '', $jumlahRaw);
if ($jumlah <= 0) {
    flash('error', 'Nominal pencairan harus berupa bilangan bulat lebih dari 0.');
    redirect('frontend/pages/mitra/pencairan.php');
}

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
if (!$warung) {
    flash('error', 'Data warung Anda tidak ditemukan.');
    redirect('frontend/pages/mitra/pencairan.php');
}

$hasil = ajukanPencairan($warung['id'], $jumlah);
flash($hasil['ok'] ? 'success' : 'error', $hasil['pesan']);
redirect('frontend/pages/mitra/pencairan.php');
