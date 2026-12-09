<?php
// Proses ubah status buka/tutup warung oleh mitra
require_once dirname(__DIR__) . '/includes/session.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('frontend/pages/mitra/warung.php');
}

wajib_role('warung_owner');
wajib_mitra_approved();

$user = currentUser();
$warung = getWarungByOwnerId($user['id']);

toggleBukaWarung($warung['id'], $user['id']);
flash('success', 'Status buka/tutup warung berhasil diubah.');
redirect('frontend/pages/mitra/warung.php');
