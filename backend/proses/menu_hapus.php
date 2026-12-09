<?php
// Proses hapus menu milik mitra warung
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/menu.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/mitra/menu.php');
}

wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);
$id = trim((string) ($_POST['id'] ?? ''));

if (!validAngkaPositif($id)) {
    flash('error', 'ID menu tidak valid.');
    redirect('frontend/pages/mitra/menu.php');
}

// Pastikan menu yang dihapus benar-benar milik warung user login
$menu = getMenuById((int) $id);
if (!$menu || (int) $menu['warung_id'] !== (int) $warung['id']) {
    flash('error', 'Menu tidak ditemukan atau bukan milik warung Anda.');
    redirect('frontend/pages/mitra/menu.php');
}

try {
    deleteMenu((int) $id, $warung['id']);

    // Hapus file gambar lama jika ada di folder uploads
    if (!empty($menu['image_path'])) {
        $pathGambar = UPLOAD_DIR . basename($menu['image_path']);
        if (is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    flash('success', 'Menu berhasil dihapus.');
} catch (PDOException $e) {
    // Tangkap error foreign key jika menu sudah pernah tercatat di pesanan
    flash('error', 'Menu sudah pernah dipesan, nonaktifkan saja.');
}

redirect('frontend/pages/mitra/menu.php');
