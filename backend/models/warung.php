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
