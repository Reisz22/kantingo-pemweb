<?php
// Entry point aplikasi: arahkan sesuai status login pengguna
require_once __DIR__ . '/backend/includes/session.php';

$user = currentUser();
if ($user !== null) {
    redirect(pathBerandaRole($user['role']));
}

redirect('frontend/pages/auth/splash.php');
