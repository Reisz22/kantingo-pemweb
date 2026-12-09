<?php
// Proses logout pengguna
require_once dirname(__DIR__) . '/includes/session.php';

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}
session_destroy();

session_start();
flash('success', 'Anda telah keluar dari akun.');
redirect('frontend/pages/auth/login.php');
