<?php
/**
 * Model Review (Stub Fase 1).
 * Variabel $pdo sudah tersedia lewat session.php (nanti gunakan: global $pdo;).
 */

/**
 * Mengambil daftar ulasan untuk suatu warung.
 * Parameter: $warungId (int).
 * Return: array berisi baris tabel reviews (id, user_id, warung_id, order_id, rating, comment, created_at) + user_name.
 */
function getReviewsByWarung($warungId)
{
    // TODO Fase 3
    return [];
}

/**
 * Mengecek apakah sebuah pesanan sudah pernah diberi ulasan oleh pembeli.
 * Parameter: $orderId (int).
 * Return: bool (true jika sudah diulas, false jika belum).
 */
function hasUserReviewedOrder($orderId)
{
    // TODO Fase 3
    return false;
}
