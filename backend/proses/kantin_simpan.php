<?php
// Proses tambah dan ubah data kantin oleh admin
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/kantin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/admin/kantin.php');
}

wajib_role('admin');

$id = trim((string) ($_POST['id'] ?? ''));
$name = trim((string) ($_POST['name'] ?? ''));
$location = trim((string) ($_POST['location'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$isActive = isset($_POST['is_active']) ? 1 : 0;

if (!wajibIsi($name) || !wajibIsi($location)) {
    flash('error', 'Nama kantin dan lokasi wajib diisi.');
    redirect('frontend/pages/admin/kantin.php');
}

if ($id === '') {
    createCanteen($name, $location, $description, $isActive);
    flash('success', 'Kantin berhasil ditambahkan.');
} else {
    if (!validAngkaPositif($id) || !getCanteenById((int) $id)) {
        flash('error', 'Data kantin tidak ditemukan.');
        redirect('frontend/pages/admin/kantin.php');
    }
    updateCanteen((int) $id, $name, $location, $description, $isActive);
    flash('success', 'Data kantin berhasil diperbarui.');
}

redirect('frontend/pages/admin/kantin.php');
