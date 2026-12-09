<?php
// Proses penolakan pendaftaran mitra oleh admin
require_once dirname(__DIR__) . '/includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/mitra.php');
}

wajib_role('admin');

$id = trim((string) ($_POST['id'] ?? ''));
$rejectionReason = trim((string) ($_POST['rejection_reason'] ?? ''));

if (!validAngkaPositif($id) || !getWarungById((int) $id)) {
    flash('error', 'Data warung tidak ditemukan.');
    redirect('frontend/pages/admin/mitra.php');
}

if (!wajibIsi($rejectionReason)) {
    flash('error', 'Alasan penolakan wajib diisi.');
    redirect('frontend/pages/admin/mitra.php');
}

updateStatusWarung((int) $id, 'rejected', $rejectionReason);
flash('success', 'Pendaftaran mitra telah ditolak.');
redirect('frontend/pages/admin/mitra.php');
