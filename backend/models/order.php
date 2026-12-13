<?php
/**Reis
 * Model Order.
 * Variabel $pdo sudah tersedia lewat session.php (gunakan: global $pdo;).
 */

require_once __DIR__ . '/payment.php';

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
 * Mengambil daftar pesanan milik seorang pembeli, opsional difilter berdasarkan status (string/array/null).
 * Sebelum mengambil data, payment pending yang melewati expires_at otomatis dikadaluarsakan.
 * Parameter: $userId (int), $status (string|array|null).
 * Return: array berisi baris tabel orders + warung_name, urut terbaru.
 */
function getOrdersByUser($userId, $status = null)
{
    global $pdo;
    //auto-kadaluarsa sebelum SELECT
    // Kadaluarsakan payment pending milik user yang sudah melewati batas waktu
    $stmtExpPay = $pdo->prepare(
        "UPDATE payments p
         INNER JOIN orders o ON p.order_id = o.id
         SET p.status = 'expired'
         WHERE o.user_id = ? AND p.status = 'pending' AND p.expires_at < NOW()"
    );
    $stmtExpPay->execute([(int) $userId]);

    $stmtExpOrd = $pdo->prepare(
        "UPDATE orders o
         INNER JOIN payments p ON p.order_id = o.id
         SET o.status = 'kadaluarsa'
         WHERE o.user_id = ? AND o.status = 'menunggu_pembayaran' AND p.status = 'expired'"
    );
    $stmtExpOrd->execute([(int) $userId]);

    $sql = "SELECT o.*, w.name AS warung_name
            FROM orders o
            INNER JOIN warungs w ON o.warung_id = w.id
            WHERE o.user_id = ?";
    $params = [(int) $userId];

    if (is_array($status) && count($status) > 0) {
        $placeholders = implode(',', array_fill(0, count($status), '?'));
        $sql .= " AND o.status IN ($placeholders)";
        foreach ($status as $st) {
            $params[] = (string) $st;
        }
    } elseif (is_string($status) && $status !== '') {
        $sql .= " AND o.status = ?";
        $params[] = $status;
    }

    $sql .= " ORDER BY o.created_at DESC, o.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Mengambil daftar pesanan yang masuk ke suatu warung, opsional difilter berdasarkan status (string/array/null).
 * Parameter: $warungId (int), $status (string|array|null).
 * Return: array berisi baris tabel orders + customer_name, urut pickup_time ASC.
 */
function getOrdersByWarung($warungId, $status = null)
{
    global $pdo;

    $sql = "SELECT o.*, u.name AS customer_name
            FROM orders o
            INNER JOIN users u ON o.user_id = u.id
            WHERE o.warung_id = ?";
    $params = [(int) $warungId];

    if (is_array($status) && count($status) > 0) {
        $placeholders = implode(',', array_fill(0, count($status), '?'));
        $sql .= " AND o.status IN ($placeholders)";
        foreach ($status as $st) {
            $params[] = (string) $st;
        }
    } elseif (is_string($status) && $status !== '') {
        $sql .= " AND o.status = ?";
        $params[] = $status;
    }

    $sql .= " ORDER BY o.pickup_time ASC, o.id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Mengambil detail satu pesanan berdasarkan ID pesanan (otomatis cek kedaluwarsa lebih dulu).
 * Parameter: $orderId (int).
 * Return: associative array baris tabel orders + warung_name + customer_name, atau null jika tidak ada.
 */
function getOrderDetail($orderId)
{
    global $pdo;
    cekDanUpdateKadaluarsa($orderId);

    $sql = "SELECT o.*, w.name AS warung_name, u.name AS customer_name
            FROM orders o
            INNER JOIN warungs w ON o.warung_id = w.id
            INNER JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
            LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int) $orderId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Mengambil daftar item rincian untuk satu pesanan.
 * Parameter: $orderId (int).
 * Return: array berisi baris tabel order_items.
 */
function getOrderItems($orderId)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC");
    $stmt->execute([(int) $orderId]);
    return $stmt->fetchAll();
}

/**
 * Mengambil statistik ringkas untuk dashboard mitra warung.
 * Parameter: $warungId (int).
 * Return: associative array ['pesanan_masuk' => int, 'pesanan_selesai' => int, 'total_menu' => int].
 */
function getDashboardStatsMitra($warungId)
{
    global $pdo;

    $stmtMasuk = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE warung_id = ? AND status = 'diproses'");
    $stmtMasuk->execute([(int) $warungId]);

    $stmtSelesai = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE warung_id = ? AND status = 'selesai'");
    $stmtSelesai->execute([(int) $warungId]);

    $stmtMenu = $pdo->prepare("SELECT COUNT(*) FROM menus WHERE warung_id = ?");
    $stmtMenu->execute([(int) $warungId]);

    return [
        'pesanan_masuk' => (int) $stmtMasuk->fetchColumn(),
        'pesanan_selesai' => (int) $stmtSelesai->fetchColumn(),
        'total_menu' => (int) $stmtMenu->fetchColumn(),
    ];
}

/**
 * Mengubah status pesanan secara atomik hanya jika status saat ini sesuai $statusLama.
 * Parameter: $orderId (int), $statusLama (string), $statusBaru (string).
 * Return: bool true jika ada baris yang berubah, false jika gagal.
 */
function ubahStatusOrder($orderId, $statusLama, $statusBaru)
{
    global $pdo;
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ? AND status = ?");
    $stmt->execute([$statusBaru, (int) $orderId, $statusLama]);
    return $stmt->rowCount() > 0;
}

/**
 * Menyelesaikan pesanan dari status 'siap' ke 'selesai', mencatat completed_at,
 * dan menambah sold_count pada tiap menu yang dipesan dalam satu transaksi.
 * Parameter: $orderId (int).
 * Return: bool true jika berhasil, false jika gagal.
 */
function selesaikanOrder($orderId)
{
    global $pdo;
    try {
        $pdo->beginTransaction();

        $stmtOrder = $pdo->prepare(
            "UPDATE orders
             SET status = 'selesai', completed_at = NOW()
             WHERE id = ? AND status = 'siap'"
        );
        $stmtOrder->execute([(int) $orderId]);

        if ($stmtOrder->rowCount() === 0) {
            $pdo->rollBack();
            return false;
        }

        $stmtMenu = $pdo->prepare(
            "UPDATE menus m
             INNER JOIN order_items oi ON oi.menu_id = m.id
             SET m.sold_count = m.sold_count + oi.quantity
             WHERE oi.order_id = ?"
        );
        $stmtMenu->execute([(int) $orderId]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return false;
    }
}
