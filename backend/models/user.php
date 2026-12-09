<?php
// Model data pengguna (users)

// Mengambil data user berdasarkan ID
function getUserById($id)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

// Mengambil data user berdasarkan alamat email
function getUserByEmail($email)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    return $stmt->fetch();
}

// Menghitung jumlah user berdasarkan role
function countUsersByRole($role)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM users WHERE role = ?');
    $stmt->execute([$role]);
    return (int) $stmt->fetchColumn();
}

// Membuat akun user baru (password di-hash otomatis)
function createUser($name, $email, $phone, $password, $role = 'customer')
{
    global $pdo;
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare(
        'INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$name, $email, $phone !== '' ? $phone : null, $hash, $role]);
    return (int) $pdo->lastInsertId();
}

// Memperbarui nama dan nomor telepon profil user
function updateUserProfil($id, $name, $phone)
{
    global $pdo;
    $stmt = $pdo->prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?');
    return $stmt->execute([$name, $phone !== '' ? $phone : null, $id]);
}

// Memperbarui password user dengan hash baru
function updateUserPassword($id, $passwordBaru)
{
    global $pdo;
    $hash = password_hash($passwordBaru, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    return $stmt->execute([$hash, $id]);
}
