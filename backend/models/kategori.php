<?php
// Model data kategori menu (categories)

// Mengambil semua kategori diurutkan berdasarkan sort_order
function getAllCategories()
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM categories ORDER BY sort_order ASC, name ASC');
    $stmt->execute();
    return $stmt->fetchAll();
}

// Mengambil satu data kategori berdasarkan ID
function getCategoryById($id)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Menambah kategori menu baru
function createCategory($name, $icon = null, $sortOrder = 0)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO categories (name, icon, sort_order) VALUES (?, ?, ?)'
    );
    $stmt->execute([$name, $icon !== '' ? $icon : null, (int) $sortOrder]);
    return (int) $pdo->lastInsertId();
}

// Memperbarui data kategori berdasarkan ID
function updateCategory($id, $name, $icon = null, $sortOrder = 0)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'UPDATE categories SET name = ?, icon = ?, sort_order = ? WHERE id = ?'
    );
    return $stmt->execute([$name, $icon !== '' ? $icon : null, (int) $sortOrder, $id]);
}

// Menghapus kategori berdasarkan ID
function deleteCategory($id)
{
    global $pdo;
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    return $stmt->execute([$id]);
}
