<?php
// Fungsi validasi input sisi server

// Memastikan nilai teks tidak kosong setelah di-trim
function wajibIsi($nilai)
{
    $bersih = trim((string) $nilai);
    return $bersih !== '';
}

// Memastikan format alamat email valid
function validEmail($email)
{
    $bersih = trim((string) $email);
    return filter_var($bersih, FILTER_VALIDATE_EMAIL) !== false;
}

// Memastikan nilai berupa angka lebih dari nol
function validAngkaPositif($nilai)
{
    $bersih = trim((string) $nilai);
    return is_numeric($bersih) && (float) $bersih > 0;
}

// Memastikan panjang teks memenuhi jumlah karakter minimal
function panjangMinimal($teks, $min)
{
    $bersih = trim((string) $teks);
    $panjang = function_exists('mb_strlen') ? mb_strlen($bersih, 'UTF-8') : strlen($bersih);
    return $panjang >= (int) $min;
}
