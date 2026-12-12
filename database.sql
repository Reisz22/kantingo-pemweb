SET NAMES utf8mb4;

-- 1. Tabel users (induk)/
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'warung_owner', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2. Tabel canteens (induk)
CREATE TABLE canteens (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(150) NOT NULL,
    description TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. Tabel categories (induk)
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    icon VARCHAR(50) NULL,
    sort_order INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 4. Tabel warungs (anak dari users & canteens)
CREATE TABLE warungs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    owner_id INT UNSIGNED NOT NULL,
    canteen_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    opening_hours VARCHAR(50) NULL,
    logo_path VARCHAR(255) NULL,
    estimated_minutes INT UNSIGNED NOT NULL DEFAULT 15,
    rating_avg DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    review_count INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    rejection_reason TEXT NULL,
    is_open TINYINT(1) NOT NULL DEFAULT 1,
    wallet_balance INT UNSIGNED NOT NULL DEFAULT 0,
    bank_name VARCHAR(50) NULL,
    bank_account_number VARCHAR(30) NULL,
    bank_account_name VARCHAR(100) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_warungs_owner FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_warungs_canteen FOREIGN KEY (canteen_id) REFERENCES canteens(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 5. Tabel menus (anak dari warungs & categories)
CREATE TABLE menus (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    warung_id INT UNSIGNED NOT NULL,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    price INT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    sold_count INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_menus_warung FOREIGN KEY (warung_id) REFERENCES warungs(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_menus_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 6. Tabel orders (anak dari users & warungs)
CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(30) NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    warung_id INT UNSIGNED NOT NULL,
    pickup_time VARCHAR(50) NULL,
    subtotal INT UNSIGNED NOT NULL DEFAULT 0,
    service_fee INT UNSIGNED NOT NULL DEFAULT 0,
    total INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('menunggu_pembayaran', 'diproses', 'siap', 'selesai', 'dibatalkan', 'kadaluarsa') NOT NULL DEFAULT 'menunggu_pembayaran',
    notes TEXT NULL,
    completed_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_orders_order_code (order_code),
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_orders_warung FOREIGN KEY (warung_id) REFERENCES warungs(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 7. Tabel order_items (anak dari orders & menus)
CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    menu_id INT UNSIGNED NOT NULL,
    menu_name VARCHAR(100) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    unit_price INT UNSIGNED NOT NULL,
    notes TEXT NULL,
    subtotal INT UNSIGNED NOT NULL,
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_order_items_menu FOREIGN KEY (menu_id) REFERENCES menus(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 8. Tabel payments (anak dari orders)
CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    code VARCHAR(50) NOT NULL,
    method ENUM('qris') NOT NULL DEFAULT 'qris',
    amount INT UNSIGNED NOT NULL,
    status ENUM('pending', 'paid', 'expired') NOT NULL DEFAULT 'pending',
    expires_at DATETIME NOT NULL,
    paid_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_payments_code (code),
    CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 9. Tabel reviews (anak dari users, warungs & orders)
CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    warung_id INT UNSIGNED NOT NULL,
    order_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_reviews_order_id (order_id),
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_warung FOREIGN KEY (warung_id) REFERENCES warungs(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 10. Tabel settings (pengaturan aplikasi)
CREATE TABLE settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL,
    updated_by INT UNSIGNED NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_settings_updated_by FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 11. Tabel withdrawals (pengajuan pencairan dana mitra)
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

-- 12. Tabel wallet_transactions (ledger mutasi wallet, hanya tambah)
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

-- ============================================================
-- SEED DATA DEMO (Password semua akun: password123)
-- ============================================================

-- Users: 1 admin, 2 mitra approved, 1 mitra pending, 2 pembeli
INSERT INTO users (id, name, email, phone, password, role) VALUES
(1, 'Admin KantinGO', 'admin@kantingo.test', '081200000001', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'admin'),
(2, 'Ibu Sari', 'mitra1@kantingo.test', '081200000002', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'warung_owner'),
(3, 'Mas Budi', 'mitra2@kantingo.test', '081200000003', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'warung_owner'),
(4, 'Teh Rina', 'mitra3@kantingo.test', '081200000004', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'warung_owner'),
(5, 'Andi Pratama', 'pembeli1@kantingo.test', '081200000005', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'customer'),
(6, 'Siti Rahma', 'pembeli2@kantingo.test', '081200000006', '$2y$10$B/Vt5LZTXdPmiDw9TYCANOzqx3IMW7zDLOz/HgmlWCZy2mWLrILgq', 'customer');

-- Canteens: 2 kantin
INSERT INTO canteens (id, name, location, description, is_active) VALUES
(1, 'Kantin Teknik', 'Gedung Fakultas Teknik Lt. 1', 'Area kantin utama mahasiswa teknik dengan pilihan makanan cepat saji dan prasmanan.', 1),
(2, 'Kantin Pusat', 'Gedung Student Center Lt. 1', 'Kantin terpadu dekat perpustakaan dan aula mahasiswa.', 1);

-- Categories: 4 kategori
INSERT INTO categories (id, name, icon, sort_order) VALUES
(1, 'Makanan Berat', 'bi-egg-fried', 1),
(2, 'Minuman', 'bi-cup-straw', 2),
(3, 'Camilan', 'bi-cookie', 3),
(4, 'Paket Hemat', 'bi-box2-heart', 4);

-- Warungs: 2 approved + 1 pending
INSERT INTO warungs (id, owner_id, canteen_id, name, description, opening_hours, logo_path, estimated_minutes, rating_avg, review_count, status, rejection_reason, is_open) VALUES
(1, 2, 1, 'Warung Bu Sari', 'Spesialis ayam geprek, nasi goreng, dan lauk rumahan hangat.', '07:00 - 16:00', 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=600&auto=format&fit=crop&q=80', 12, 4.80, 15, 'approved', NULL, 1),
(2, 3, 2, 'Kedai Mie & Kopi Mas Budi', 'Aneka mie ayam, kopi susu kekinian, dan camilan gorengan hangat.', '08:00 - 17:00', 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600&auto=format&fit=crop&q=80', 15, 4.65, 10, 'approved', NULL, 1),
(3, 4, 1, 'Warung Seblak Teh Rina', 'Seblak kuah pedas dan jajanan khas Bandung.', '09:00 - 16:00', 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=600&auto=format&fit=crop&q=80', 15, 0.00, 0, 'pending', NULL, 0);

-- Menus: 8 menu
INSERT INTO menus (id, warung_id, category_id, name, description, price, image_path, is_available, sold_count) VALUES
(1, 1, 1, 'Nasi Ayam Geprek Sambal Bawang', 'Ayam goreng tepung renyah digeprek dengan sambal bawang pedas dan nasi hangat.', 15000, 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?w=600&auto=format&fit=crop&q=80', 1, 42),
(2, 1, 1, 'Nasi Goreng Spesial', 'Nasi goreng kampung dengan telur mata sapi, suwiran ayam, dan kerupuk.', 16000, 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=600&auto=format&fit=crop&q=80', 1, 28),
(3, 1, 2, 'Es Teh Manis Jumbo', 'Teh melati seduh segar dengan es batu dan gula asli.', 4000, 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=600&auto=format&fit=crop&q=80', 1, 65),
(4, 1, 4, 'Paket Geprek + Es Teh', 'Paket hemat nasi ayam geprek lengkap dengan es teh manis.', 18000, 'https://images.unsplash.com/photo-1562967914-608f82629710?w=600&auto=format&fit=crop&q=80', 1, 34),
(5, 2, 1, 'Mie Ayam Bakso Komplit', 'Mie kenyal dengan topping ayam kecap, sawi hijau, dan 3 butir bakso sapi.', 14000, 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?w=600&auto=format&fit=crop&q=80', 1, 31),
(6, 2, 2, 'Es Kopi Susu Gula Aren', 'Espresso house blend dengan susu segar dan gula aren.', 12000, 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600&auto=format&fit=crop&q=80', 1, 50),
(7, 2, 3, 'Pisang Goreng Crispy', 'Pisang kepok goreng tepung renyah dengan taburan keju dan cokelat.', 8000, 'https://unsplash.com/photos/a-basket-filled-with-fried-food-on-top-of-a-wooden-table-QwgKqp_UVbg', 1, 19),
(8, 2, 3, 'Tahu Crispy Sambal Kecap', 'Tahu goreng dadu renyah disajikan dengan cocolan sambal kecap pedas.', 7000, 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=600&auto=format&fit=crop&q=80', 1, 22);

-- Settings default
INSERT INTO settings (setting_key, setting_value) VALUES
('service_fee', '2000');
