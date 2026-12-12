<?php
/**Reis
 * Model Review.
 * Variabel $pdo sudah tersedia lewat session.php (gunakan: global $pdo;).
 */

/**
 * Mengambil daftar ulasan untuk suatu warung, diurutkan dari yang terbaru.
 * Parameter: $warungId (int).
 * Return: array berisi baris tabel reviews + user_name.
 */
function getReviewsByWarung($warungId)
{
    global $pdo;
    $sql = "SELECT r.*, u.name AS user_name
            FROM reviews r
            INNER JOIN users u ON r.user_id = u.id
            WHERE r.warung_id = ?
            ORDER BY r.created_at DESC, r.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([(int) $warungId]);
    return $stmt->fetchAll();
}

/**
 * Mengecek apakah sebuah pesanan sudah pernah diberi ulasan oleh pembeli.
 * Parameter: $orderId (int).
 * Return: bool (true jika sudah diulas, false jika belum).
 */
function hasUserReviewedOrder($orderId)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reviews WHERE order_id = ?");
    $stmt->execute([(int) $orderId]);
    return (int) $stmt->fetchColumn() > 0;
}

/**
 * Mengambil satu data ulasan berdasarkan ID pesanan.
 * Parameter: $orderId (int).
 * Return: associative array baris tabel reviews, atau null jika belum ada.
 */
function getReviewByOrderId($orderId)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM reviews WHERE order_id = ? LIMIT 1");
    $stmt->execute([(int) $orderId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/**
 * Menyimpan ulasan baru pembeli untuk sebuah pesanan.
 * Parameter: $userId (int), $warungId (int), $orderId (int), $rating (int), $comment (string).
 * Return: int ID ulasan yang baru dibuat.
 */
function insertReview($userId, $warungId, $orderId, $rating, $comment)
{
    global $pdo;
    $sql = "INSERT INTO reviews (user_id, warung_id, order_id, rating, comment)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        (int) $userId,
        (int) $warungId,
        (int) $orderId,
        (int) $rating,
        $comment,
    ]);
    return (int) $pdo->lastInsertId();
}

/**
 * Menghapus ulasan milik user tertentu berdasarkan ID pesanan.
 * Parameter: $orderId (int), $userId (int).
 * Return: bool true jika ulasan ditemukan dan terhapus.
 */
function deleteReviewByOrder($orderId, $userId)
{
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE order_id = ? AND user_id = ?");
    $stmt->execute([(int) $orderId, (int) $userId]);
    return $stmt->rowCount() > 0;
}

/**
 * Menghitung ulang rating_avg dan review_count pada tabel warungs dari seluruh ulasan.
 * Jika belum ada ulasan, rating_avg dan review_count diset menjadi 0.
 * Parameter: $warungId (int).
 * Return: bool true jika update berhasil.
 */
function hitungUlangRatingWarung($warungId)
{
    global $pdo;
    $stmtStats = $pdo->prepare(
        "SELECT COALESCE(ROUND(AVG(rating), 1), 0) AS avg_rating, COUNT(*) AS total_review
         FROM reviews
         WHERE warung_id = ?"
    );
    $stmtStats->execute([(int) $warungId]);
    $stats = $stmtStats->fetch();

    $ratingAvg = $stats ? (float) $stats['avg_rating'] : 0;
    $reviewCount = $stats ? (int) $stats['total_review'] : 0;

    $stmtUpdate = $pdo->prepare("UPDATE warungs SET rating_avg = ?, review_count = ? WHERE id = ?");
    return $stmtUpdate->execute([$ratingAvg, $reviewCount, (int) $warungId]);
}
