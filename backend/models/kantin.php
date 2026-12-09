<?php
// Model data kantin (canteens)

// Mengambil daftar semua kantin (opsional hanya yang aktif)
function getAllCanteens($onlyActive = false)
{
    global $pdo;
    $sql = 'SELECT * FROM canteens';
    if ($onlyActive) {
        $sql .= ' WHERE is_active = 1';
    }
    $sql .= ' ORDER BY name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Mengambil satu data kantin berdasarkan ID
function getCanteenById($id)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM canteens WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Menambah data kantin baru
function createCanteen($name, $location, $description = null, $isActive = 1)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO canteens (name, location, description, is_active) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([$name, $location, $description !== '' ? $description : null, (int) $isActive]);
    return (int) $pdo->lastInsertId();
}

// Memperbarui data kantin berdasarkan ID
function updateCanteen($id, $name, $location, $description = null, $isActive = 1)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE canteens SET name = ?, location = ?, description = ?, is_active = ? WHERE id = ?'
    );
    return $stmt->execute([
        $name,
        $location,
        $description !== '' ? $description : null,
        (int) $isActive,
        $id,
    ]);
}

// Menghapus data kantin berdasarkan ID
function deleteCanteen($id)
{
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM canteens WHERE id = ?');
    return $stmt->execute([$id]);
}
