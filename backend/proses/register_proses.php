<?php
// Proses registrasi akun pembeli atau mitra warung
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/user.php';
require_once dirname(__DIR__) . '/models/kantin.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/auth/register.php');
}

$role = trim((string) ($_POST['role'] ?? ''));
$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$phone = trim((string) ($_POST['phone'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$passwordConfirm = (string) ($_POST['password_confirm'] ?? '');

$warungName = trim((string) ($_POST['warung_name'] ?? ''));
$canteenId = trim((string) ($_POST['canteen_id'] ?? ''));
$openingHours = trim((string) ($_POST['opening_hours'] ?? ''));

// Tolak role selain customer dan warung_owner (termasuk admin)
if (!in_array($role, ['customer', 'warung_owner'], true)) {
    flash('error', 'Peran akun tidak valid.');
    redirect('frontend/pages/auth/register.php');
}

if (!wajibIsi($name) || !validEmail($email)) {
    flash('error', 'Nama lengkap dan email valid wajib diisi.');
    redirect('frontend/pages/auth/register.php');
}

if (!panjangMinimal($password, 6)) {
    flash('error', 'Password minimal 6 karakter.');
    redirect('frontend/pages/auth/register.php');
}

if ($password !== $passwordConfirm) {
    flash('error', 'Konfirmasi password tidak cocok.');
    redirect('frontend/pages/auth/register.php');
}

if (getUserByEmail($email)) {
    flash('error', 'Email sudah terdaftar. Silakan gunakan email lain.');
    redirect('frontend/pages/auth/register.php');
}

// Validasi tambahan khusus registrasi mitra warung
if ($role === 'warung_owner') {
    if (!wajibIsi($warungName) || !validAngkaPositif($canteenId) || !wajibIsi($openingHours)) {
        flash('error', 'Nama warung, lokasi kantin, dan jam buka wajib diisi.');
        redirect('frontend/pages/auth/register.php');
    }

    $kantin = getCanteenById((int) $canteenId);
    if (!$kantin || (int) $kantin['is_active'] !== 1) {
        flash('error', 'Lokasi kantin tidak ditemukan atau sedang nonaktif.');
        redirect('frontend/pages/auth/register.php');
    }
}

global $pdo;
try {
    if ($role === 'warung_owner') {
        $pdo->beginTransaction();
        $userId = createUser($name, $email, $phone, $password, 'warung_owner');
        createWarung($userId, (int) $canteenId, $warungName, $openingHours);
        $pdo->commit();
    } else {
        $userId = createUser($name, $email, $phone, $password, 'customer');
    }
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    flash('error', 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.');
    redirect('frontend/pages/auth/register.php');
}

// Auto-login setelah registrasi berhasil
session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => $userId,
    'name' => $name,
    'email' => $email,
    'phone' => $phone !== '' ? $phone : null,
    'role' => $role,
];

if ($role === 'warung_owner') {
    flash('success', 'Pendaftaran mitra berhasil! Menunggu persetujuan admin. Silahkan cek secara berkala di halaman menunggu.');
    redirect('frontend/pages/mitra/menunggu.php');
}

flash('success', 'Pendaftaran berhasil! Selamat datang di KantinGO.');
redirect('frontend/pages/customer/home.php');
