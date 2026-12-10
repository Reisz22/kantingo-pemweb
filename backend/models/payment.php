<?php
/**
 * Model Payment.
 * Variabel $pdo sudah tersedia lewat session.php (gunakan: global $pdo;).
 */

/**
 * Menyimpan data pembayaran QRIS baru dengan status 'pending' dan batas waktu 15 menit.
 * Parameter: $orderId (int), $code (string), $amount (int).
 * Return: int ID payment yang baru dibuat.
 */
function insertPayment($orderId, $code, $amount)
{
    global $pdo;
    $sql = "INSERT INTO payments (order_id, code, method, amount, status, expires_at)
            VALUES (?, ?, 'qris', ?, 'pending', NOW() + INTERVAL 15 MINUTE)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        (int) $orderId,
        $code,
        (int) $amount,
    ]);
    return (int) $pdo->lastInsertId();
}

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
