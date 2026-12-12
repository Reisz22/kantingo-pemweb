<?php
// Proses penyimpanan pengaturan biaya admin oleh admin
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/setting.php';

$tujuan = 'frontend/pages/admin/pengaturan.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect($tujuan);
}

wajib_role('admin');

$rawFee = trim((string) ($_POST['service_fee'] ?? ''));

if (!preg_match('/^\d+$/', $rawFee)) {
    flash('error', 'Biaya admin harus berupa bilangan bulat.');
    redirect($tujuan);
}

$serviceFee = (int) $rawFee;
if ($serviceFee < 0 || $serviceFee > 50000) {
    flash('error', 'Biaya admin harus antara Rp 0 hingga Rp 50.000.');
    redirect($tujuan);
}

setSetting('service_fee', $serviceFee, currentUser()['id']);
flash('success', 'Pengaturan biaya admin berhasil disimpan.');
redirect($tujuan);
