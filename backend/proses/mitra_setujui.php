<?php
// Proses persetujuan pendaftaran mitra oleh admin
require_once dirname(__DIR__) . '/includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/mitra.php');
}

wajib_role('admin');

$id = trim((string) ($_POST['id'] ?? ''));

if (!validAngkaPositif($id) || !getWarungById((int) $id)) {
    flash('error', 'Data warung tidak ditemukan.');
    redirect('frontend/pages/admin/mitra.php');
}

updateStatusWarung((int) $id, 'approved', null);
flash('success', 'Mitra warung berhasil disetujui.');
redirect('frontend/pages/admin/mitra.php');
