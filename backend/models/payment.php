<?php
/**
 * Model Payment (Stub Fase 1).
 * Variabel $pdo sudah tersedia lewat session.php (nanti gunakan: global $pdo;).
 */

/**
 * Mengambil data pembayaran berdasarkan ID pesanan.
 * Parameter: $orderId (int).
 * Return: associative array baris tabel payments (id, order_id, code, method, amount, status, expires_at, paid_at, created_at), atau null jika tidak ada.
 */
function getPaymentByOrderId($orderId)
{
    // TODO Fase 3
    return null;
}

/**
 * Mengecek kedaluwarsa pembayaran: jika NOW() > expires_at dan status masih pending, ubah payments menjadi 'expired' dan orders menjadi 'kadaluarsa'.
 * Parameter: $orderId (int).
 * Return: void (tidak mengembalikan nilai).
 */
function cekDanUpdateKadaluarsa($orderId)
{
    // TODO Fase 3
    return;
}
