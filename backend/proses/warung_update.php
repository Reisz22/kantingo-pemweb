<?php
// Proses pembaruan profil warung oleh mitra
require_once dirname(__DIR__) . '/includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/mitra/warung.php');
}

wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);

$name = trim((string) ($_POST['name'] ?? ''));
$description = trim((string) ($_POST['description'] ?? ''));
$openingHours = trim((string) ($_POST['opening_hours'] ?? ''));
$estimatedMinutes = trim((string) ($_POST['estimated_minutes'] ?? ''));

if (!wajibIsi($name) || !validAngkaPositif($estimatedMinutes)) {
    flash('error', 'Nama warung dan estimasi waktu penyajian (> 0 menit) wajib diisi.');
    redirect('frontend/pages/mitra/warung.php');
}

$upload = uploadGambar($_FILES['logo'] ?? [], $warung['logo_path']);
if ($upload['error'] !== null) {
    flash('error', $upload['error']);
    redirect('frontend/pages/mitra/warung.php');
}

updateProfilWarung(
    $warung['id'],
    $user['id'],
    $name,
    $description,
    $openingHours,
    (int) $estimatedMinutes,
    $upload['file']
);

flash('success', 'Profil warung berhasil diperbarui.');
redirect('frontend/pages/mitra/warung.php');
