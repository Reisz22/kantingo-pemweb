<?php
// Konfigurasi dasar aplikasi KantinGO
date_default_timezone_set('Asia/Jakarta');

define('BASE_URL', 'http://localhost/kantingo-native/');
define('SERVICE_FEE', 2000);

// Path absolut folder penyimpanan upload gambar menu/logo
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');

// Batas maksimal ukuran file upload (2 MB dalam byte)
define('UPLOAD_MAX_SIZE', 2097152);
