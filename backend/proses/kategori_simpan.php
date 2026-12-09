<?php
// Proses tambah dan ubah data kategori menu oleh admin
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/kategori.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/kategori.php');
}

wajib_role('admin');

$id = trim((string) ($_POST['id'] ?? ''));
$name = trim((string) ($_POST['name'] ?? ''));
$icon = trim((string) ($_POST['icon'] ?? ''));
$sortOrder = trim((string) ($_POST['sort_order'] ?? '0'));

if (!wajibIsi($name)) {
    flash('error', 'Nama kategori wajib diisi.');
    redirect('frontend/pages/admin/kategori.php');
}

if ($sortOrder === '') {
    $sortOrder = '0';
} elseif (!is_numeric($sortOrder)) {
    flash('error', 'Urutan tampil harus berupa angka.');
    redirect('frontend/pages/admin/kategori.php');
}

if ($id === '') {
    createCategory($name, $icon, (int) $sortOrder);
    flash('success', 'Kategori berhasil ditambahkan.');
} else {
    if (!validAngkaPositif($id) || !getCategoryById((int) $id)) {
        flash('error', 'Data kategori tidak ditemukan.');
        redirect('frontend/pages/admin/kategori.php');
    }
    updateCategory((int) $id, $name, $icon, (int) $sortOrder);
    flash('success', 'Kategori berhasil diperbarui.');
}

redirect('frontend/pages/admin/kategori.php');
