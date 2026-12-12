<?php
// Proses penyimpanan rekening bank pencairan milik mitra
require_once dirname(__DIR__) . '/includes/session.php';

$tujuan = 'frontend/pages/mitra/pencairan.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($tujuan);
}

wajib_role('warung_owner');
wajib_mitra_approved();

$bankName = trim((string) ($_POST['bank_name'] ?? ''));
$noRek = trim((string) ($_POST['bank_account_number'] ?? ''));
$atasNama = trim((string) ($_POST['bank_account_name'] ?? ''));

if (!in_array($bankName, DAFTAR_BANK, true)) {
    flash('error', 'Pilihan bank tidak valid.');
    redirect($tujuan);
}

if (!preg_match('/^\d{8,20}$/', $noRek)) {
    flash('error', 'Nomor rekening harus terdiri dari 8 sampai 20 digit angka.');
    redirect($tujuan);
}

$panjangNama = function_exists('mb_strlen') ? mb_strlen($atasNama, 'UTF-8') : strlen($atasNama);
if (!panjangMinimal($atasNama, 3) || $panjangNama > 100) {
    flash('error', 'Nama pemilik rekening harus 3 sampai 100 karakter.');
    redirect($tujuan);
}

// Rekening selalu disimpan ke warung milik user yang sedang login
$warung = getWarungByOwnerId(currentUser()['id']);
updateRekeningWarung($warung['id'], $bankName, $noRek, $atasNama);

flash('success', 'Data rekening bank berhasil disimpan.');
redirect($tujuan);
