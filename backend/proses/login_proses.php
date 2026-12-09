<?php
// Proses autentikasi login pengguna
require_once dirname(__DIR__) . '/includes/session.php';
require_once dirname(__DIR__) . '/models/user.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/auth/login.php');
}

$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if (!validEmail($email) || !wajibIsi($password)) {
    flash('error', 'Email dan password wajib diisi dengan benar.');
    redirect('frontend/pages/auth/login.php');
}

$user = getUserByEmail($email);
if (!$user || !password_verify($password, $user['password'])) {
    flash('error', 'Email atau password salah.');
    redirect('frontend/pages/auth/login.php');
}

// Perbarui ID session untuk mencegah session fixation
session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
    'phone' => $user['phone'],
    'role' => $user['role'],
];

flash('success', 'Selamat datang kembali, ' . $user['name'] . '!');

if ($user['role'] === 'warung_owner') {
    $warung = getWarungByOwnerId($user['id']);
    if (!$warung || $warung['status'] !== 'approved') {
        redirect('frontend/pages/mitra/menunggu.php');
    }
}

redirect(pathBerandaRole($user['role']));
