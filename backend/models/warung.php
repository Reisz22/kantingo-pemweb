<?php
// Model data warung

// Mengambil data warung berdasarkan ID pemilik (owner_id)
function getWarungByOwnerId($userId)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM warungs WHERE owner_id = ? LIMIT 1');
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

// Mengambil daftar warung yang sudah disetujui, dengan filter kata kunci dan kantin
function getApprovedWarungs($keyword = '', $canteenId = null)
{
    global $pdo;
    $sql = 'SELECT w.*, c.name AS canteen_name
            FROM warungs w
            JOIN canteens c ON c.id = w.canteen_id
            WHERE w.status = ?';
    $params = ['approved'];

    $kataKunci = trim((string) $keyword);
    if ($kataKunci !== '') {
        $sql .= ' AND w.name LIKE ?';
        $params[] = '%' . $kataKunci . '%';
    }

    if ($canteenId !== null && $canteenId !== '') {
        $sql .= ' AND w.canteen_id = ?';
        $params[] = (int) $canteenId;
    }

    $sql .= ' ORDER BY w.is_open DESC, w.rating_avg DESC, w.name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Mengambil detail satu warung berdasarkan ID beserta nama kantinnya
function getWarungById($id)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT w.*, c.name AS canteen_name
         FROM warungs w
         JOIN canteens c ON c.id = w.canteen_id
         WHERE w.id = ?
         LIMIT 1'
    );
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Mengambil daftar warung berdasarkan status (untuk halaman verifikasi admin)
function getWarungsByStatus($status)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT w.*, u.name AS owner_name, u.email AS owner_email, c.name AS canteen_name
         FROM warungs w
         JOIN users u ON u.id = w.owner_id
         JOIN canteens c ON c.id = w.canteen_id
         WHERE w.status = ?
         ORDER BY w.created_at DESC'
    );
    $stmt->execute([$status]);
    return $stmt->fetchAll();
}

// Menghitung jumlah warung berdasarkan status
function countWarungsByStatus($status)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM warungs WHERE status = ?');
    $stmt->execute([$status]);
    return (int) $stmt->fetchColumn();
}

// Membuat data warung baru saat registrasi mitra (status awal pending)
function createWarung($ownerId, $canteenId, $name, $openingHours)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO warungs (owner_id, canteen_id, name, opening_hours, status, is_open)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$ownerId, $canteenId, $name, $openingHours, 'pending', 0]);
    return (int) $pdo->lastInsertId();
}

// Memperbarui status verifikasi warung oleh admin
function updateStatusWarung($id, $status, $alasan = null)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE warungs SET status = ?, rejection_reason = ? WHERE id = ?'
    );
    return $stmt->execute([$status, $alasan !== '' ? $alasan : null, $id]);
}

// Memperbarui profil warung milik mitra yang sedang login
function updateProfilWarung($id, $ownerId, $name, $description, $openingHours, $estimatedMinutes, $logoPath = null)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE warungs
         SET name = ?, description = ?, opening_hours = ?, estimated_minutes = ?, logo_path = ?
         WHERE id = ? AND owner_id = ?'
    );
    return $stmt->execute([
        $name,
        $description !== '' ? $description : null,
        $openingHours !== '' ? $openingHours : null,
        (int) $estimatedMinutes,
        $logoPath,
        $id,
        $ownerId,
    ]);
}

// Membalik status buka/tutup warung milik mitra yang sedang login
function toggleBukaWarung($id, $ownerId)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE warungs SET is_open = IF(is_open = 1, 0, 1) WHERE id = ? AND owner_id = ?'
    );
    return $stmt->execute([$id, $ownerId]);
}

// Memperbarui rekening bank pencairan milik warung
function updateRekeningWarung($warungId, $bank, $noRek, $atasNama)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE warungs
         SET bank_name = ?, bank_account_number = ?, bank_account_name = ?
         WHERE id = ?'
    );
    return $stmt->execute([$bank, $noRek, $atasNama, (int) $warungId]);
}
