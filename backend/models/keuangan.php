<?php
// Model laporan keuangan dan mutasi wallet (khusus baca / SELECT)

// Mengambil ringkasan keuangan platform secara keseluruhan
function getRingkasanPlatform()
{
    global $pdo;

    // Total dana QRIS yang masuk ke wallet platform
    $stmtMasuk = $pdo->prepare(
        "SELECT COALESCE(SUM(amount), 0)
         FROM wallet_transactions
         WHERE wallet = 'platform' AND entry_type = 'payment_received'"
    );
    $stmtMasuk->execute();
    $totalDanaMasuk = (int) $stmtMasuk->fetchColumn();

    // Pendapatan admin, dana tertahan, dan jumlah pesanan terbayar
    $stmtOrder = $pdo->prepare(
        "SELECT
            COALESCE(SUM(service_fee), 0) AS pendapatan_admin,
            COALESCE(SUM(CASE WHEN status = 'diproses' THEN subtotal ELSE 0 END), 0) AS dana_tertahan,
            COUNT(*) AS jumlah_transaksi
         FROM orders
         WHERE status IN ('diproses', 'siap', 'selesai')"
    );
    $stmtOrder->execute();
    $orderRow = $stmtOrder->fetch();

    $pendapatanAdmin = (int) ($orderRow['pendapatan_admin'] ?? 0);
    $danaTertahan = (int) ($orderRow['dana_tertahan'] ?? 0);
    $jumlahTransaksi = (int) ($orderRow['jumlah_transaksi'] ?? 0);

    // Total saldo aktif semua mitra
    $stmtSaldo = $pdo->prepare('SELECT COALESCE(SUM(wallet_balance), 0) FROM warungs');
    $stmtSaldo->execute();
    $saldoMitraTotal = (int) $stmtSaldo->fetchColumn();

    // Total pencairan pending dan yang sudah dibayar
    $stmtWd = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END), 0) AS pencairan_pending,
            COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS total_dicairkan
         FROM withdrawals"
    );
    $stmtWd->execute();
    $wdRow = $stmtWd->fetch();

    $pencairanPending = (int) ($wdRow['pencairan_pending'] ?? 0);
    $totalDicairkan = (int) ($wdRow['total_dicairkan'] ?? 0);

    $selisih = $totalDanaMasuk - (
        $pendapatanAdmin + $danaTertahan + $saldoMitraTotal + $pencairanPending + $totalDicairkan
    );

    return [
        'total_dana_masuk' => $totalDanaMasuk,
        'pendapatan_admin' => $pendapatanAdmin,
        'dana_tertahan' => $danaTertahan,
        'saldo_mitra_total' => $saldoMitraTotal,
        'pencairan_pending' => $pencairanPending,
        'total_dicairkan' => $totalDicairkan,
        'jumlah_transaksi' => $jumlahTransaksi,
        'selisih' => $selisih,
    ];
}

// Mengambil rekap keuangan per warung berstatus approved, urut total penjualan tertinggi
function getRekapMitra()
{
    global $pdo;
    $sql = "SELECT
                w.id,
                w.name,
                c.name AS canteen_name,
                COALESCE(o.jumlah_order, 0) AS jumlah_order,
                COALESCE(o.total_penjualan, 0) AS total_penjualan,
                COALESCE(o.dana_tertahan, 0) AS dana_tertahan,
                w.wallet_balance AS saldo,
                COALESCE(wd.total_dicairkan, 0) AS total_dicairkan,
                COALESCE(wd.pencairan_pending, 0) AS pencairan_pending,
                w.rating_avg,
                w.review_count
            FROM warungs w
            JOIN canteens c ON c.id = w.canteen_id
            LEFT JOIN (
                SELECT
                    warung_id,
                    COUNT(*) AS jumlah_order,
                    COALESCE(SUM(subtotal), 0) AS total_penjualan,
                    COALESCE(SUM(CASE WHEN status = 'diproses' THEN subtotal ELSE 0 END), 0) AS dana_tertahan
                FROM orders
                WHERE status IN ('diproses', 'siap', 'selesai')
                GROUP BY warung_id
            ) o ON o.warung_id = w.id
            LEFT JOIN (
                SELECT
                    warung_id,
                    COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS total_dicairkan,
                    COALESCE(SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END), 0) AS pencairan_pending
                FROM withdrawals
                GROUP BY warung_id
            ) wd ON wd.warung_id = w.id
            WHERE w.status = 'approved'
            ORDER BY total_penjualan DESC, w.name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

// Mengambil ringkasan keuangan untuk satu warung mitra
function getRingkasanKeuanganMitra($warungId)
{
    global $pdo;
    $id = (int) $warungId;

    $stmtSaldo = $pdo->prepare('SELECT COALESCE(wallet_balance, 0) FROM warungs WHERE id = ? LIMIT 1');
    $stmtSaldo->execute([$id]);
    $saldo = (int) $stmtSaldo->fetchColumn();

    $stmtOrder = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN status = 'diproses' THEN subtotal ELSE 0 END), 0) AS dana_tertahan,
            COUNT(*) AS jumlah_order
         FROM orders
         WHERE warung_id = ? AND status IN ('diproses', 'siap', 'selesai')"
    );
    $stmtOrder->execute([$id]);
    $orderRow = $stmtOrder->fetch();

    // Total pendapatan mitra dihitung dari ledger merchant_credit pada wallet warung
    $stmtPendapatan = $pdo->prepare(
        "SELECT COALESCE(SUM(amount), 0)
         FROM wallet_transactions
         WHERE wallet = 'warung' AND warung_id = ? AND entry_type = 'merchant_credit'"
    );
    $stmtPendapatan->execute([$id]);
    $totalPendapatan = (int) $stmtPendapatan->fetchColumn();

    $stmtWd = $pdo->prepare(
        "SELECT
            COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END), 0) AS total_dicairkan,
            COALESCE(SUM(CASE WHEN status = 'pending' THEN amount ELSE 0 END), 0) AS pencairan_pending
         FROM withdrawals
         WHERE warung_id = ?"
    );
    $stmtWd->execute([$id]);
    $wdRow = $stmtWd->fetch();

    return [
        'saldo' => $saldo,
        'dana_tertahan' => (int) ($orderRow['dana_tertahan'] ?? 0),
        'total_pendapatan' => $totalPendapatan,
        'total_dicairkan' => (int) ($wdRow['total_dicairkan'] ?? 0),
        'pencairan_pending' => (int) ($wdRow['pencairan_pending'] ?? 0),
        'jumlah_order' => (int) ($orderRow['jumlah_order'] ?? 0),
    ];
}

// Helper internal untuk menyusun klausa WHERE dan parameter filter mutasi wallet
function buildFilterMutasiWallet($filter)
{
    $kondisi = [];
    $params = [];

    if (!empty($filter['warung_id'])) {
        $kondisi[] = 'wt.warung_id = ?';
        $params[] = (int) $filter['warung_id'];
    }
    if (!empty($filter['wallet'])) {
        $kondisi[] = 'wt.wallet = ?';
        $params[] = $filter['wallet'];
    }
    if (!empty($filter['tipe'])) {
        $kondisi[] = 'wt.entry_type = ?';
        $params[] = $filter['tipe'];
    }
    if (!empty($filter['dari'])) {
        $kondisi[] = 'DATE(wt.created_at) >= ?';
        $params[] = $filter['dari'];
    }
    if (!empty($filter['sampai'])) {
        $kondisi[] = 'DATE(wt.created_at) <= ?';
        $params[] = $filter['sampai'];
    }
    if (!empty($filter['kode'])) {
        $kondisi[] = 'o.order_code LIKE ?';
        $params[] = '%' . trim((string) $filter['kode']) . '%';
    }

    $whereSql = $kondisi ? (' WHERE ' . implode(' AND ', $kondisi)) : '';
    return [$whereSql, $params];
}

// Mengambil daftar mutasi wallet dengan filter opsional dan paginasi
function getMutasiWallet($filter = [])
{
    global $pdo;
    [$whereSql, $params] = buildFilterMutasiWallet($filter);

    $sql = 'SELECT
                wt.*,
                o.order_code,
                o.subtotal AS order_subtotal,
                o.service_fee AS order_service_fee,
                o.total AS order_total,
                w.name AS warung_name,
                wd.status AS withdrawal_status
            FROM wallet_transactions wt
            LEFT JOIN orders o ON o.id = wt.order_id
            LEFT JOIN warungs w ON w.id = wt.warung_id
            LEFT JOIN withdrawals wd ON wd.id = wt.withdrawal_id'
        . $whereSql
        . ' ORDER BY wt.created_at DESC, wt.id DESC';

    $limit = isset($filter['limit']) ? (int) $filter['limit'] : 0;
    $offset = isset($filter['offset']) ? max(0, (int) $filter['offset']) : 0;
    if ($limit > 0) {
        $sql .= ' LIMIT ? OFFSET ?';
    }

    $stmt = $pdo->prepare($sql);
    $idx = 1;
    foreach ($params as $val) {
        $stmt->bindValue($idx++, $val);
    }
    if ($limit > 0) {
        $stmt->bindValue($idx++, $limit, PDO::PARAM_INT);
        $stmt->bindValue($idx++, $offset, PDO::PARAM_INT);
    }

    $stmt->execute();
    return $stmt->fetchAll();
}

// Menghitung total baris mutasi wallet sesuai filter (mengabaikan limit dan offset)
function countMutasiWallet($filter = [])
{
    global $pdo;
    [$whereSql, $params] = buildFilterMutasiWallet($filter);

    $sql = 'SELECT COUNT(*)
            FROM wallet_transactions wt
            LEFT JOIN orders o ON o.id = wt.order_id'
        . $whereSql;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

// Mengambil riwayat pengajuan pencairan milik satu warung (terbaru dulu)
function getPencairanByWarung($warungId)
{
    global $pdo;
    $stmt = $pdo->prepare(
        'SELECT * FROM withdrawals WHERE warung_id = ? ORDER BY requested_at DESC, id DESC'
    );
    $stmt->execute([(int) $warungId]);
    return $stmt->fetchAll();
}

// Mengambil seluruh pengajuan pencairan (opsional filter status) beserta nama warung & admin
function getAllPencairan($status = null)
{
    global $pdo;
    $sql = 'SELECT wd.*, w.name AS warung_name, u.name AS processed_by_name
            FROM withdrawals wd
            JOIN warungs w ON w.id = wd.warung_id
            LEFT JOIN users u ON u.id = wd.processed_by';
    $params = [];

    if ($status !== null && $status !== '') {
        $sql .= ' WHERE wd.status = ?';
        $params[] = $status;
    }

    $sql .= ' ORDER BY wd.requested_at DESC, wd.id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

// Mengecek kesesuaian saldo warung dengan akumulasi ledger wallet_transactions
function cekKonsistensiSaldo($warungId)
{
    global $pdo;
    $id = (int) $warungId;

    $stmtSaldo = $pdo->prepare('SELECT COALESCE(wallet_balance, 0) FROM warungs WHERE id = ? LIMIT 1');
    $stmtSaldo->execute([$id]);
    $saldoTercatat = (int) $stmtSaldo->fetchColumn();

    $stmtLedger = $pdo->prepare(
        "SELECT COALESCE(SUM(CASE WHEN direction = 'in' THEN amount ELSE -amount END), 0)
         FROM wallet_transactions
         WHERE wallet = 'warung' AND warung_id = ?"
    );
    $stmtLedger->execute([$id]);
    $saldoLedger = (int) $stmtLedger->fetchColumn();

    return [
        'saldo_tercatat' => $saldoTercatat,
        'saldo_ledger' => $saldoLedger,
        'sesuai' => $saldoTercatat === $saldoLedger,
    ];
}
