<?php
// Model data menu makanan/minuman (menus)

// Mengambil daftar menu milik satu warung
function getMenusByWarung($warungId, $onlyAvailable = false)
{
    global $pdo;
    $sql = 'SELECT m.*, c.name AS category_name, w.name AS warung_name, w.is_open AS warung_is_open
            FROM menus m
            JOIN categories c ON c.id = m.category_id
            JOIN warungs w ON w.id = m.warung_id
            WHERE m.warung_id = ?';
    if ($onlyAvailable) {
        $sql .= ' AND m.is_available = 1';
    }
    $sql .= ' ORDER BY c.sort_order ASC, m.name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$warungId]);
    return $stmt->fetchAll();
}

// Mengambil detail satu menu berdasarkan ID
function getMenuById($id)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT m.*, c.name AS category_name, w.name AS warung_name, w.is_open AS warung_is_open
         FROM menus m
         JOIN categories c ON c.id = m.category_id
         JOIN warungs w ON w.id = m.warung_id
         WHERE m.id = ?
         LIMIT 1'
    );
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Mencari menu yang tersedia dari warung berstatus approved
function searchMenus($keyword = '', $categoryId = null)
{
    global $pdo;
    $sql = 'SELECT m.*, c.name AS category_name, w.name AS warung_name, w.is_open AS warung_is_open
            FROM menus m
            JOIN categories c ON c.id = m.category_id
            JOIN warungs w ON w.id = m.warung_id
            WHERE w.status = ? AND m.is_available = 1';
    $params = ['approved'];

    $kataKunci = trim((string) $keyword);
    if ($kataKunci !== '') {
        $sql .= ' AND (m.name LIKE ? OR w.name LIKE ?)';
        $params[] = '%' . $kataKunci . '%';
        $params[] = '%' . $kataKunci . '%';
    }

    if ($categoryId !== null && $categoryId !== '') {
        $sql .= ' AND m.category_id = ?';
        $params[] = (int) $categoryId;
    }

    $sql .= ' ORDER BY w.is_open DESC, m.sold_count DESC, m.name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Mengambil daftar menu terpopuler dari warung approved yang tersedia
function getPopularMenus($limit = 6)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT m.*, c.name AS category_name, w.name AS warung_name, w.is_open AS warung_is_open
         FROM menus m
         JOIN categories c ON c.id = m.category_id
         JOIN warungs w ON w.id = m.warung_id
         WHERE w.status = ? AND m.is_available = 1
         ORDER BY m.sold_count DESC, m.name ASC
         LIMIT ?'
    );
    $stmt->bindValue(1, 'approved', PDO::PARAM_STR);
    $stmt->bindValue(2, (int) $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Menambah menu baru milik warung
function createMenu($warungId, $categoryId, $name, $description, $price, $imagePath = null, $isAvailable = 1)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO menus (warung_id, category_id, name, description, price, image_path, is_available)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $warungId,
        $categoryId,
        $name,
        $description !== '' ? $description : null,
        (int) $price,
        $imagePath,
        (int) $isAvailable,
    ]);
    return (int) $pdo->lastInsertId();
}

// Memperbarui menu milik warung tertentu
function updateMenu($id, $warungId, $categoryId, $name, $description, $price, $imagePath = null, $isAvailable = 1)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE menus
         SET category_id = ?, name = ?, description = ?, price = ?, image_path = ?, is_available = ?
         WHERE id = ? AND warung_id = ?'
    );
    return $stmt->execute([
        $categoryId,
        $name,
        $description !== '' ? $description : null,
        (int) $price,
        $imagePath,
        (int) $isAvailable,
        $id,
        $warungId,
    ]);
}

// Menghapus menu milik warung tertentu
function deleteMenu($id, $warungId)
{
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM menus WHERE id = ? AND warung_id = ?');
    return $stmt->execute([$id, $warungId]);
}
