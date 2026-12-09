<?php
// Proses hapus data kategori menu oleh admin
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/kategori.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/kategori.php');
}

wajib_role('admin');

$id = trim((string) ($_POST['id'] ?? ''));

if (!validAngkaPositif($id) || !getCategoryById((int) $id)) {
    flash('error', 'Data kategori tidak ditemukan.');
    redirect('frontend/pages/admin/kategori.php');
}

try {
    deleteCategory((int) $id);
    flash('success', 'Kategori berhasil dihapus.');
} catch (PDOException $e) {
    // Tangkap error foreign key jika kategori masih dipakai oleh menu
    flash('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh menu.');
}

redirect('frontend/pages/admin/kategori.php');
