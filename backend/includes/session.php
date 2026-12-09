<?php
// Manajemen session, autentikasi, dan guard otorisasi

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$backendDir = dirname(__DIR__);
require_once $backendDir . '/config/app.php';
require_once $backendDir . '/config/database.php';
require_once $backendDir . '/includes/helpers.php';
require_once $backendDir . '/includes/validasi.php';
require_once $backendDir . '/models/warung.php';

// Mengambil data user yang sedang login dari session
function currentUser()
{
    return $_SESSION['user'] ?? null;
}

// Guard: wajib sudah login
function wajib_login()
{
    if (currentUser() === null) {
        flash('error', 'Silakan login terlebih dahulu.');
        redirect('frontend/pages/auth/login.php');
    }
}

// Guard: wajib memiliki role tertentu
function wajib_role($role)
{
    wajib_login();
    $user = currentUser();

    if ($user['role'] !== $role) {
        flash('error', 'Anda tidak memiliki akses ke halaman ini.');
        redirect('frontend/pages/auth/login.php');
    }
}

// Guard: khusus mitra yang warungnya sudah berstatus approved
function wajib_mitra_approved()
{
    wajib_role('warung_owner');
    $user = currentUser();
    $warung = getWarungByOwnerId($user['id']);

    if (!$warung || $warung['status'] !== 'approved') {
        redirect('frontend/pages/mitra/menunggu.php');
    }
}

// Mengembalikan path halaman beranda sesuai role pengguna
function pathBerandaRole($role)
{
    $peta = [
        'customer' => 'frontend/pages/customer/home.php',
        'warung_owner' => 'frontend/pages/mitra/dashboard.php',
        'admin' => 'frontend/pages/admin/ringkasan.php',
    ];

    return $peta[$role] ?? 'frontend/pages/auth/login.php';
}
