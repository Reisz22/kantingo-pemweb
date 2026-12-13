<?php
/**Reis
 * Model Wallet & Pencairan (Pergerakan Uang).
 * Variabel $pdo sudah tersedia lewat session.php (gunakan: global $pdo;).
 */

/**
 * Mencatat dana masuk pembayaran lunas ke wallet platform (saldo mitra belum bertambah).
 * Wajib dipanggil di dalam transaksi milik pemanggil. Idempoten.
 * Parameter: $orderId (int).
 * Return: void.
 */
function catatDanaMasukPembayaran($orderId)
{
    global $pdo;

    // Cek idempoten: lewati jika entri payment_received untuk order ini sudah ada
    $stmtCek = $pdo->prepare(
        "SELECT id FROM wallet_transactions
         WHERE order_id = ? AND wallet = 'platform' AND entry_type = 'payment_received'
         LIMIT 1"
    );
    $stmtCek->execute([(int) $orderId]);
    if ($stmtCek->fetch()) {
        return;
    }

    $stmtOrder = $pdo->prepare("SELECT id, order_code, warung_id, total FROM orders WHERE id = ? LIMIT 1");
    $stmtOrder->execute([(int) $orderId]);
    $order = $stmtOrder->fetch();

    if (!$order) {
        throw new Exception('Pesanan tidak ditemukan untuk pencatatan dana masuk.');
    }

    $stmtInsert = $pdo->prepare(
        "INSERT INTO wallet_transactions
            (wallet, warung_id, order_id, withdrawal_id, entry_type, direction, amount, balance_after, description)
         VALUES ('platform', ?, ?, NULL, 'payment_received', 'in', ?, NULL, ?)"
    );
    $stmtInsert->execute([
        (int) $order['warung_id'],
        (int) $order['id'],
        (int) $order['total'],
        'Pembayaran pesanan ' . $order['order_code'],
    ]);
}

/**
 * Meneruskan subtotal pesanan dari wallet platform ke saldo warung saat pesanan siap.
 * Wajib dipanggil di dalam transaksi milik pemanggil. Idempoten.
 * Parameter: $orderId (int).
 * Return: void.
 */
function kreditSaldoMitra($orderId)
{
    global $pdo;

    $stmtOrder = $pdo->prepare("SELECT id, order_code, warung_id, subtotal, status FROM orders WHERE id = ? LIMIT 1");
    $stmtOrder->execute([(int) $orderId]);
    $order = $stmtOrder->fetch();

    $stmtPay = $pdo->prepare("SELECT status FROM payments WHERE order_id = ? ORDER BY id DESC LIMIT 1");
    $stmtPay->execute([(int) $orderId]);
    $payment = $stmtPay->fetch();

    if (!$order || $order['status'] !== 'siap' || !$payment || $payment['status'] !== 'paid') {
        throw new Exception('Pesanan belum memenuhi syarat untuk kredit saldo mitra.');
    }

    // Cek idempoten: lewati jika entri merchant_credit untuk order ini sudah ada
    $stmtCek = $pdo->prepare(
        "SELECT id FROM wallet_transactions
         WHERE order_id = ? AND entry_type = 'merchant_credit'
         LIMIT 1"
    );
    $stmtCek->execute([(int) $orderId]);
    if ($stmtCek->fetch()) {
        return;
    }

    $subtotal = (int) $order['subtotal'];
    $warungId = (int) $order['warung_id'];

    // Catat keluar dari platform (service_fee otomatis tetap di platform)
    $stmtPlatformOut = $pdo->prepare(
        "INSERT INTO wallet_transactions
            (wallet, warung_id, order_id, withdrawal_id, entry_type, direction, amount, balance_after, description)
         VALUES ('platform', ?, ?, NULL, 'merchant_credit', 'out', ?, NULL, ?)"
    );
    $stmtPlatformOut->execute([
        $warungId,
        (int) $order['id'],
        $subtotal,
        'Dana pesanan ' . $order['order_code'] . ' diteruskan ke mitra',
    ]);

    // Tambah saldo warung lalu ambil saldo terbaru untuk balance_after
    $stmtSaldo = $pdo->prepare("UPDATE warungs SET wallet_balance = wallet_balance + ? WHERE id = ?");
    $stmtSaldo->execute([$subtotal, $warungId]);

    $stmtGetSaldo = $pdo->prepare("SELECT wallet_balance FROM warungs WHERE id = ? LIMIT 1");
    $stmtGetSaldo->execute([$warungId]);
    $saldoBaru = (int) $stmtGetSaldo->fetchColumn();

    // Catat masuk ke wallet warung
    $stmtWarungIn = $pdo->prepare(
        "INSERT INTO wallet_transactions
            (wallet, warung_id, order_id, withdrawal_id, entry_type, direction, amount, balance_after, description)
         VALUES ('warung', ?, ?, NULL, 'merchant_credit', 'in', ?, ?, ?)"
    );
    $stmtWarungIn->execute([
        $warungId,
        (int) $order['id'],
        $subtotal,
        $saldoBaru,
        'Penjualan pesanan ' . $order['order_code'],
    ]);
}

/**
 * Mengajukan pencairan saldo warung dan langsung memotong saldo secara atomik.
 * Parameter: $warungId (int), $jumlah (int).
 * Return: array ['ok' => bool, 'pesan' => string].
 */
function ajukanPencairan($warungId, $jumlah)
{
    global $pdo;
    $jumlah = (int) $jumlah;
    $warungId = (int) $warungId;

    $stmtWarung = $pdo->prepare(
        "SELECT id, wallet_balance, bank_name, bank_account_number, bank_account_name
         FROM warungs WHERE id = ? LIMIT 1"
    );
    $stmtWarung->execute([$warungId]);
    $warung = $stmtWarung->fetch();

    if (!$warung) {
        return ['ok' => false, 'pesan' => 'Data warung tidak ditemukan.'];
    }

    if (
        trim((string) ($warung['bank_name'] ?? '')) === '' ||
        trim((string) ($warung['bank_account_number'] ?? '')) === '' ||
        trim((string) ($warung['bank_account_name'] ?? '')) === ''
    ) {
        return ['ok' => false, 'pesan' => 'Lengkapi data rekening bank warung terlebih dahulu.'];
    }

    //memakai MIN_PENCAIRAN & formatRupiah Athar
    if ($jumlah < MIN_PENCAIRAN) {
        return ['ok' => false, 'pesan' => 'Minimal pencairan adalah ' . formatRupiah(MIN_PENCAIRAN) . '.'];
    }
    
    if ($jumlah > (int) $warung['wallet_balance']) {
        return ['ok' => false, 'pesan' => 'Saldo warung tidak mencukupi.'];
    }

    try {
        $pdo->beginTransaction();

        // Potong saldo secara atomik untuk mencegah saldo minus atau klik ganda
        $stmtPotong = $pdo->prepare(
            "UPDATE warungs SET wallet_balance = wallet_balance - ? WHERE id = ? AND wallet_balance >= ?"
        );
        $stmtPotong->execute([$jumlah, $warungId, $jumlah]);

        if ($stmtPotong->rowCount() === 0) {
            $pdo->rollBack();
            return ['ok' => false, 'pesan' => 'Saldo tidak mencukupi untuk pencairan ini.'];
        }

        $stmtGetSaldo = $pdo->prepare("SELECT wallet_balance FROM warungs WHERE id = ? LIMIT 1");
        $stmtGetSaldo->execute([$warungId]);
        $saldoBaru = (int) $stmtGetSaldo->fetchColumn();

        // Simpan pengajuan pencairan dengan snapshot rekening saat ini
        $stmtWithdraw = $pdo->prepare(
            "INSERT INTO withdrawals (warung_id, amount, status, bank_name, bank_account_number, bank_account_name)
             VALUES (?, ?, 'pending', ?, ?, ?)"
        );
        $stmtWithdraw->execute([
            $warungId,
            $jumlah,
            $warung['bank_name'],
            $warung['bank_account_number'],
            $warung['bank_account_name'],
        ]);
        $withdrawalId = (int) $pdo->lastInsertId();

        // Catat mutasi keluar di wallet warung
        $stmtLedger = $pdo->prepare(
            "INSERT INTO wallet_transactions
                (wallet, warung_id, order_id, withdrawal_id, entry_type, direction, amount, balance_after, description)
             VALUES ('warung', ?, NULL, ?, 'withdrawal_request', 'out', ?, ?, ?)"
        );
        $stmtLedger->execute([
            $warungId,
            $withdrawalId,
            $jumlah,
            $saldoBaru,
            'Pengajuan pencairan saldo #' . $withdrawalId,
        ]);

        $pdo->commit();
        return ['ok' => true, 'pesan' => 'Pengajuan pencairan berhasil dikirim.'];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['ok' => false, 'pesan' => 'Gagal memproses pengajuan pencairan.'];
    }
}

/**
 * Menandai pengajuan pencairan selesai dibayar oleh admin (tidak mengubah saldo).
 * Parameter: $id (int), $adminId (int), $catatan (string).
 * Return: array ['ok' => bool, 'pesan' => string].
 */
function selesaikanPencairan($id, $adminId, $catatan)
{
    global $pdo;
    $stmt = $pdo->prepare(
        "UPDATE withdrawals
         SET status = 'paid', processed_at = NOW(), processed_by = ?, reference_note = ?
         WHERE id = ? AND status = 'pending'"
    );
    $stmt->execute([(int) $adminId, $catatan, (int) $id]);

    if ($stmt->rowCount() === 0) {
        return ['ok' => false, 'pesan' => 'Pencairan tidak ditemukan atau sudah diproses.'];
    }

    return ['ok' => true, 'pesan' => 'Pencairan berhasil ditandai selesai.'];
}

/**
 * Menolak pengajuan pencairan dan mengembalikan saldo ke warung dalam satu transaksi.
 * Parameter: $id (int), $adminId (int), $alasan (string).
 * Return: array ['ok' => bool, 'pesan' => string].
 */
function tolakPencairan($id, $adminId, $alasan)
{
    global $pdo;
    $id = (int) $id;

    try {
        $pdo->beginTransaction();

        $stmtGet = $pdo->prepare("SELECT id, warung_id, amount, status FROM withdrawals WHERE id = ? LIMIT 1");
        $stmtGet->execute([$id]);
        $pencairan = $stmtGet->fetch();

        if (!$pencairan || $pencairan['status'] !== 'pending') {
            $pdo->rollBack();
            return ['ok' => false, 'pesan' => 'Pencairan tidak ditemukan atau sudah diproses.'];
        }

        $stmtTolak = $pdo->prepare(
            "UPDATE withdrawals
             SET status = 'rejected', rejection_reason = ?, processed_at = NOW(), processed_by = ?
             WHERE id = ? AND status = 'pending'"
        );
        $stmtTolak->execute([$alasan, (int) $adminId, $id]);

        if ($stmtTolak->rowCount() === 0) {
            $pdo->rollBack();
            return ['ok' => false, 'pesan' => 'Pencairan tidak ditemukan atau sudah diproses.'];
        }

        $amount = (int) $pencairan['amount'];
        $warungId = (int) $pencairan['warung_id'];

        $stmtRefund = $pdo->prepare("UPDATE warungs SET wallet_balance = wallet_balance + ? WHERE id = ?");
        $stmtRefund->execute([$amount, $warungId]);

        $stmtGetSaldo = $pdo->prepare("SELECT wallet_balance FROM warungs WHERE id = ? LIMIT 1");
        $stmtGetSaldo->execute([$warungId]);
        $saldoBaru = (int) $stmtGetSaldo->fetchColumn();

        $stmtLedger = $pdo->prepare(
            "INSERT INTO wallet_transactions
                (wallet, warung_id, order_id, withdrawal_id, entry_type, direction, amount, balance_after, description)
             VALUES ('warung', ?, NULL, ?, 'withdrawal_refund', 'in', ?, ?, ?)"
        );
        $stmtLedger->execute([
            $warungId,
            $id,
            $amount,
            $saldoBaru,
            'Pengembalian dana pencairan ditolak #' . $id,
        ]);

        $pdo->commit();
        return ['ok' => true, 'pesan' => 'Pencairan ditolak dan saldo warung dikembalikan.'];
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        return ['ok' => false, 'pesan' => 'Gagal memproses penolakan pencairan.'];
    }
}

/**
 * Mengambil satu data pengajuan pencairan berdasarkan ID.
 * Parameter: $id (int).
 * Return: associative array baris tabel withdrawals, atau null jika tidak ada.
 */
function getPencairanById($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM withdrawals WHERE id = ? LIMIT 1");
    $stmt->execute([(int) $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}
