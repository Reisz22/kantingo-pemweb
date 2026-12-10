<?php
/**
 * Model Order.
 * Variabel $pdo sudah tersedia lewat session.php (gunakan: global $pdo;).
 */

/**
 * Menyimpan data pesanan baru ke tabel orders dengan status awal 'menunggu_pembayaran'.
 * Parameter: $userId (int), $warungId (int), $orderCode (string), $pickupTime (string), $subtotal (int), $serviceFee (int), $total (int), $notes (string).
 * Return: int ID pesanan yang baru dibuat.
 */
function insertOrder($userId, $warungId, $orderCode, $pickupTime, $subtotal, $serviceFee, $total, $notes)
{
    global $pdo;
    $sql = "INSERT INTO orders (order_code, user_id, warung_id, pickup_time, subtotal, service_fee, total, status, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'menunggu_pembayaran', ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $orderCode,
        (int) $userId,
        (int) $warungId,
        $pickupTime,
        (int) $subtotal,
        (int) $serviceFee,
        (int) $total,
        $notes,
    ]);
    return (int) $pdo->lastInsertId();
}

/**
 * Menyimpan satu item rincian pesanan ke tabel order_items (subtotal dihitung di fungsi).
 * Parameter: $orderId (int), $menuId (int), $menuName (string), $qty (int), $unitPrice (int), $notes (string).
 * Return: bool true jika berhasil disimpan.
 */
function insertOrderItem($orderId, $menuId, $menuName, $qty, $unitPrice, $notes)
{
    global $pdo;
    $subtotal = (int) $qty * (int) $unitPrice;
    $sql = "INSERT INTO order_items (order_id, menu_id, menu_name, quantity, unit_price, notes, subtotal)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        (int) $orderId,
        (int) $menuId,
        $menuName,
        (int) $qty,
        (int) $unitPrice,
        $notes,
        $subtotal,
    ]);
}

/**
 * Menghitung total seluruh pesanan untuk kebutuhan dashboard admin.
 * Parameter: tidak ada.
 * Return: int jumlah seluruh pesanan.
 */
function countAllOrders()
{
    global $pdo;
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
    return (int) $stmt->fetchColumn();
}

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
