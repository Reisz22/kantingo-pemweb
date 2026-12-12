<?php
// Model pengaturan aplikasi (tabel settings)

// Mengambil nilai pengaturan berdasarkan kunci, atau nilai default jika belum ada
function getSetting($key, $default = null)
{
    global $pdo;
    $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = ? LIMIT 1');
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['setting_value'] : $default;
}

// Menyimpan atau memperbarui nilai pengaturan beserta ID admin yang mengubah
function setSetting($key, $value, $userId)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'INSERT INTO settings (setting_key, setting_value, updated_by)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_by = VALUES(updated_by)'
    );
    return $stmt->execute([$key, (string) $value, (int) $userId]);
}

// Mengambil biaya admin (service_fee) sebagai integer dengan nilai cadangan SERVICE_FEE
function getServiceFee()
{
    $nilai = getSetting('service_fee', SERVICE_FEE);
    return ($nilai !== null && $nilai !== '') ? (int) $nilai : (int) SERVICE_FEE;
}
