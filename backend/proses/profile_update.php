<?php
// Proses pembaruan profil pembeli (nama dan nomor telepon)
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/user.php';

wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/profile.php');
}

$name = trim((string) ($_POST['name'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));

// Validasi nama (wajib, minimal 3 karakter)
if (!wajibIsi($name) || !panjangMinimal($name, 3)) {
    flash('error', 'Nama lengkap wajib diisi minimal 3 karakter.');
    redirect('frontend/pages/customer/profile-edit.php');
}

// Validasi nomor telepon (wajib, 8-15 angka, boleh diawali +)
if (!preg_match('/^\+?[0-9]{8,15}$/', $phone)) {
    flash('error', 'Nomor telepon harus terdiri dari 8-15 angka (boleh diawali +).');
    redirect('frontend/pages/customer/profile-edit.php');
}

$user = currentUser();
$berhasil = updateUserProfil((int) $user['id'], $name, $phone);

if (!$berhasil) {
    flash('error', 'Gagal memperbarui profil. Silakan coba lagi.');
    redirect('frontend/pages/customer/profile-edit.php');
}

// Perbarui data session agar langsung tampil di halaman profil
$_SESSION['user']['name'] = $name;
$_SESSION['user']['phone'] = $phone;

flash('success', 'Profil berhasil diperbarui.');
redirect('frontend/pages/customer/profile.php');
