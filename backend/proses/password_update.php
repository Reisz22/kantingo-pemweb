<?php
// Proses penggantian password pembeli
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/user.php';

wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/customer/profile-password.php');
}

$passwordLama = (string) ($_POST['password_lama'] ?? '');
$passwordBaru = (string) ($_POST['password_baru'] ?? '');
$passwordKonfirmasi = (string) ($_POST['password_konfirmasi'] ?? '');

if (!wajibIsi($passwordLama) || !wajibIsi($passwordBaru) || !wajibIsi($passwordKonfirmasi)) {
    flash('error', 'Semua field password wajib diisi.');
    redirect('frontend/pages/customer/profile-password.php');
}

if (strlen($passwordBaru) < 6) {
    flash('error', 'Password baru minimal 6 karakter.');
    redirect('frontend/pages/customer/profile-password.php');
}

if ($passwordBaru !== $passwordKonfirmasi) {
    flash('error', 'Konfirmasi password tidak cocok.');
    redirect('frontend/pages/customer/profile-password.php');
}

$sessionUser = currentUser();
$user = getUserById((int) $sessionUser['id']);

// Verifikasi password lama sebelum menyimpan password baru
if (!$user || !password_verify($passwordLama, $user['password'])) {
    flash('error', 'Password lama salah.');
    redirect('frontend/pages/customer/profile-password.php');
}

$passwordHash = password_hash($passwordBaru, PASSWORD_DEFAULT);
$berhasil = updateUserPassword((int) $user['id'], $passwordHash);

if (!$berhasil) {
    flash('error', 'Gagal memperbarui password. Silakan coba lagi.');
    redirect('frontend/pages/customer/profile-password.php');
}

flash('success', 'Password berhasil diperbarui.');
redirect('frontend/pages/customer/profile.php');
