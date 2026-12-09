<?php
// Proses hapus data kantin oleh admin
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/kantin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/kantin.php');
}

wajib_role('admin');

$id = trim((string) ($_POST['id'] ?? ''));

if (!validAngkaPositif($id) || !getCanteenById((int) $id)) {
    flash('error', 'Data kantin tidak ditemukan.');
    redirect('frontend/pages/admin/kantin.php');
}

try {
    deleteCanteen((int) $id);
    flash('success', 'Kantin berhasil dihapus.');
} catch (PDOException $e) {
    // Tangkap error foreign key jika kantin masih memiliki warung terdaftar
    flash('error', 'Kantin tidak dapat dihapus karena masih memiliki warung terdaftar.');
}

redirect('frontend/pages/admin/kantin.php');
