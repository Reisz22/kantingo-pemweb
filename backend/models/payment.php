<?php
/**Reis
 * Model Payment.
 * Variabel $pdo sudah tersedia lewat session.php (gunakan: global $pdo;).
 */

require_once __DIR__ . '/wallet.php';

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
 * Return: associative array baris tabel payments, atau null jika tidak ada.
 */
function getPaymentByOrderId($orderId)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM payments WHERE order_id = ? ORDER BY id DESC LIMIT 1");
    $stmt->execute([(int) $orderId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Mengecek kedaluwarsa pembayaran: jika status masih 'pending' dan expires_at < NOW(),
 * ubah payments menjadi 'expired' dan orders (yang masih 'menunggu_pembayaran') menjadi 'kadaluarsa'.
 * Parameter: $orderId (int).
 * Return: void.
 */
function cekDanUpdateKadaluarsa($orderId)
{
    global $pdo;
    try {
        $pdo->beginTransaction();

        $stmtPay = $pdo->prepare(
            "UPDATE payments
             SET status = 'expired'
             WHERE order_id = ? AND status = 'pending' AND expires_at < NOW()"
        );
        $stmtPay->execute([(int) $orderId]);

        if ($stmtPay->rowCount() > 0) {
            $stmtOrder = $pdo->prepare(
                "UPDATE orders
                 SET status = 'kadaluarsa'
                 WHERE id = ? AND status = 'menunggu_pembayaran'"
            );
            $stmtOrder->execute([(int) $orderId]);
        }

        $pdo->commit();
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
}

/**
 * Menandai pembayaran lunas jika masih 'pending' dan belum melewati expires_at.
 * Mengubah status payments menjadi 'paid' (isi paid_at) dan orders menjadi 'diproses'.
 * Parameter: $orderId (int).
 * Return: bool true jika berhasil, false jika gagal atau waktu habis.
 */
function tandaiPembayaranLunas($orderId)
{
    global $pdo;
    try {
        $pdo->beginTransaction();

        $stmtPay = $pdo->prepare(
            "UPDATE payments
             SET status = 'paid', paid_at = NOW()
             WHERE order_id = ? AND status = 'pending' AND expires_at >= NOW()"
        );
        $stmtPay->execute([(int) $orderId]);

        if ($stmtPay->rowCount() === 0) {
            $pdo->rollBack();
            return false;
        }

        $stmtOrder = $pdo->prepare(
            "UPDATE orders
             SET status = 'diproses'
             WHERE id = ? AND status = 'menunggu_pembayaran'"
        );
        $stmtOrder->execute([(int) $orderId]);

        if ($stmtOrder->rowCount() === 0) {
            $pdo->rollBack();
            return false;
        }

        catatDanaMasukPembayaran($orderId);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}
