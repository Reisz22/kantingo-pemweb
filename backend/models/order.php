<?php
/**
 * Model Order (Stub Fase 1).
 * Variabel $pdo sudah tersedia lewat session.php (nanti gunakan: global $pdo;).
 */

/**
 * Mengambil daftar pesanan milik seorang pembeli, opsional difilter berdasarkan status.
 * Parameter: $userId (int), $status (string|null).
 * Return: array berisi baris tabel orders (id, order_code, user_id, warung_id, pickup_time, subtotal, service_fee, total, status, notes, completed_at, created_at) + warung_name.
 */
function getOrdersByUser($userId, $status = null)
{
    // TODO Fase 3
    return [];
}

/**
 * Mengambil daftar pesanan yang masuk ke suatu warung, opsional difilter berdasarkan status.
 * Parameter: $warungId (int), $status (string|null).
 * Return: array berisi baris tabel orders (id, order_code, user_id, warung_id, pickup_time, subtotal, service_fee, total, status, notes, completed_at, created_at) + customer_name.
 */
function getOrdersByWarung($warungId, $status = null)
{
    // TODO Fase 3
    return [];
}

/**
 * Mengambil detail satu pesanan berdasarkan ID pesanan.
 * Parameter: $orderId (int).
 * Return: associative array baris tabel orders (id, order_code, user_id, warung_id, pickup_time, subtotal, service_fee, total, status, notes, completed_at, created_at) + warung_name, atau null jika tidak ada.
 */
function getOrderDetail($orderId)
{
    // TODO Fase 3
    return null;
}

/**
 * Mengambil daftar item rincian untuk satu pesanan.
 * Parameter: $orderId (int).
 * Return: array berisi baris tabel order_items (id, order_id, menu_id, menu_name, quantity, unit_price, notes, subtotal).
 */
function getOrderItems($orderId)
{
    // TODO Fase 3
    return [];
}

/**
 * Mengambil statistik ringkas untuk dashboard mitra warung.
 * Parameter: $warungId (int).
 * Return: associative array ['pesanan_masuk' => int, 'pesanan_selesai' => int, 'total_menu' => int].
 */
function getDashboardStatsMitra($warungId)
{
    // TODO Fase 3
    return [
        'pesanan_masuk' => 0,
        'pesanan_selesai' => 0,
        'total_menu' => 0,
    ];
}
