<?php
// Kumpulan fungsi pembantu umum

// Sanitasi output teks agar aman dari serangan XSS
function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

// Format angka ke format mata uang Rupiah (contoh: Rp 12.000)
function formatRupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

// Simpan pesan notifikasi sementara ke dalam session
function flash($tipe, $pesan)
{
    $_SESSION['flash'] = [
        'tipe' => $tipe,
        'pesan' => $pesan,
    ];
}

// Ambil pesan notifikasi dari session lalu langsung hapus
function getFlash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// Kembalikan URL gambar yang valid (mendukung URL eksternal maupun file lokal di uploads/)
function urlGambar($path)
{
    if (empty($path)) {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return BASE_URL . 'backend/uploads/' . ltrim($path, '/');
}

// Arahkan halaman ke path relatif dari BASE_URL (dengan dukungan URL bersih)
function redirect($path)
{
    $bersih = ltrim((string) $path, '/');

    // Pisahkan path dan query string agar query string tetap terbawa
    $bagian = explode('?', $bersih, 2);
    $jalur = $bagian[0];
    $query = isset($bagian[1]) ? '?' . $bagian[1] : '';

    // Ubah path halaman auth dan role ke format URL pendek
    if (preg_match('#^frontend/pages/auth/([A-Za-z0-9_-]+)\.php$#', $jalur, $m)) {
        $jalur = $m[1];
    } elseif (preg_match('#^frontend/pages/(customer|mitra|admin)/([A-Za-z0-9_-]+)\.php$#', $jalur, $m)) {
        $jalur = $m[1] . '/' . $m[2];
    }

    $tujuan = BASE_URL . $jalur . $query;
    header('Location: ' . $tujuan);
    exit;
}

// Upload gambar dengan validasi ekstensi, MIME asli, dan ukuran maksimal
function uploadGambar($file, $fileLama = null)
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['file' => $fileLama, 'error' => null];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['file' => null, 'error' => 'Gagal mengupload gambar.'];
    }

    if ($file['size'] > UPLOAD_MAX_SIZE) {
        return ['file' => null, 'error' => 'Ukuran gambar maksimal 2 MB.'];
    }

    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $ekstensiDiizinkan = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ekstensi, $ekstensiDiizinkan, true)) {
        return ['file' => null, 'error' => 'Format gambar harus jpg, jpeg, png, atau webp.'];
    }

    $mime = mime_content_type($file['tmp_name']);
    $mimeDiizinkan = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $mimeDiizinkan, true)) {
        return ['file' => null, 'error' => 'Tipe file gambar tidak valid.'];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $namaBaru = uniqid('img_', true) . '.' . $ekstensi;
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $namaBaru)) {
        return ['file' => null, 'error' => 'Gagal menyimpan file gambar ke server.'];
    }

    // Hapus file lama jika ada di folder uploads dan upload baru berhasil
    if (!empty($fileLama) && !preg_match('#^https?://#i', $fileLama)) {
        $pathLama = UPLOAD_DIR . basename($fileLama);
        if (is_file($pathLama)) {
            unlink($pathLama);
        }
    }

    return ['file' => $namaBaru, 'error' => null];
}
