<?php
// Konfigurasi dasar aplikasi KantinGO
date_default_timezone_set('Asia/Jakarta');

define('BASE_URL', 'http://localhost/kantingo-pemweb/');
define('SERVICE_FEE', 2000);
define('MIN_PENCAIRAN', 10000);
define('DAFTAR_BANK', ['BCA', 'BRI', 'BNI', 'Mandiri', 'BSI', 'CIMB Niaga', 'Permata', 'Jago', 'SeaBank']);

// Path absolut folder penyimpanan upload gambar menu/logo
define('UPLOAD_DIR', dirname(__DIR__) . '/uploads/');

// Batas maksimal ukuran file upload (2 MB dalam byte)
define('UPLOAD_MAX_SIZE', 2097152);
