-- Migrasi skema Wallet & Keuangan untuk database KantinGO yang sudah ada

-- 1. Tambah kolom saldo dan rekening bank pada tabel warungs
ALTER TABLE warungs
    ADD COLUMN wallet_balance INT UNSIGNED NOT NULL DEFAULT 0 AFTER is_open,
    ADD COLUMN bank_name VARCHAR(50) NULL AFTER wallet_balance,
    ADD COLUMN bank_account_number VARCHAR(30) NULL AFTER bank_name,
    ADD COLUMN bank_account_name VARCHAR(100) NULL AFTER bank_account_number;

-- 2. Tabel settings (pengaturan aplikasi)
CREATE TABLE settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL,
    updated_by INT UNSIGNED NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_settings_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed pengaturan biaya admin default
INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
('service_fee', '2000');

-- 3. Tabel withdrawals (pengajuan pencairan dana mitra)
CREATE TABLE withdrawals (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    warung_id INT UNSIGNED NOT NULL,
    amount INT UNSIGNED NOT NULL,
    status ENUM('pending', 'paid', 'rejected') NOT NULL DEFAULT 'pending',
    bank_name VARCHAR(50) NOT NULL,
    bank_account_number VARCHAR(30) NOT NULL,
    bank_account_name VARCHAR(100) NOT NULL,
    requested_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    processed_at DATETIME NULL,
    processed_by INT UNSIGNED NULL,
    reference_note VARCHAR(255) NULL,
    rejection_reason VARCHAR(255) NULL,
    CONSTRAINT fk_withdrawals_warung FOREIGN KEY (warung_id) REFERENCES warungs(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_withdrawals_processed_by FOREIGN KEY (processed_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Tabel wallet_transactions (ledger mutasi wallet, hanya tambah)
CREATE TABLE wallet_transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    wallet ENUM('platform', 'warung') NOT NULL,
    warung_id INT UNSIGNED NULL,
    order_id INT UNSIGNED NULL,
    withdrawal_id INT UNSIGNED NULL,
    entry_type ENUM('payment_received', 'merchant_credit', 'withdrawal_request', 'withdrawal_refund') NOT NULL,
    direction ENUM('in', 'out') NOT NULL,
    amount INT UNSIGNED NOT NULL,
    balance_after INT UNSIGNED NULL,
    description VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_wallet_tx_order_entry (order_id, wallet, entry_type),
    INDEX idx_wallet_tx_warung_created (warung_id, created_at),
    CONSTRAINT fk_wallet_tx_warung FOREIGN KEY (warung_id) REFERENCES warungs(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_wallet_tx_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_wallet_tx_withdrawal FOREIGN KEY (withdrawal_id) REFERENCES withdrawals(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
