<?php
// Proses tambah dan ubah menu milik mitra warung
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/menu.php';
require_once dirname(__DIR__) . '/models/kategori.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/mitra/menu.php');
}

wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);

$id = trim((string) ($_POST['id'] ?? ''));
$name = trim((string) ($_POST['name'] ?? ''));
$categoryId = trim((string) ($_POST['category_id'] ?? ''));
$price = trim((string) ($_POST['price'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$isAvailable = isset($_POST['is_available']) ? 1 : 0;

if (!wajibIsi($name) || !validAngkaPositif($categoryId) || !validAngkaPositif($price)) {
    flash('error', 'Nama menu, kategori, dan harga lebih dari nol wajib diisi.');
    redirect('frontend/pages/mitra/menu.php');
}

if (!getCategoryById((int) $categoryId)) {
    flash('error', 'Kategori menu tidak valid.');
    redirect('frontend/pages/mitra/menu.php');
}

$fileLama = null;
if ($id !== '') {
    if (!validAngkaPositif($id)) {
        flash('error', 'ID menu tidak valid.');
        redirect('frontend/pages/mitra/menu.php');
    }

    // Pastikan menu yang diubah benar-benar milik warung user login
    $menuLama = getMenuById((int) $id);
    if (!$menuLama || (int) $menuLama['warung_id'] !== (int) $warung['id']) {
        flash('error', 'Menu tidak ditemukan atau bukan milik warung Anda.');
        redirect('frontend/pages/mitra/menu.php');
    }
    $fileLama = $menuLama['image_path'];
}

$upload = uploadGambar($_FILES['image'] ?? [], $fileLama);
if ($upload['error'] !== null) {
    flash('error', $upload['error']);
    redirect('frontend/pages/mitra/menu.php');
}

if ($id === '') {
    createMenu($warung['id'], (int) $categoryId, $name, $description, (int) $price, $upload['file'], $isAvailable);
    flash('success', 'Menu baru berhasil ditambahkan.');
} else {
    updateMenu((int) $id, $warung['id'], (int) $categoryId, $name, $description, (int) $price, $upload['file'], $isAvailable);
    flash('success', 'Menu berhasil diperbarui.');
}

redirect('frontend/pages/mitra/menu.php');
