# 🍱 KantinGO 

**Aplikasi web pre-order dan pick-up makanan kantin — pilih menu, tentukan jam ambil, bayar lewat QRIS (simulasi), lalu ambil di warung tanpa antre.**
Anggota Kelompok : 
2510512083		Muhammad Fawwaz Gibran 
2510512094		Muhammad Athar Rizwan Alfaiz
2510512110		Muhammad Reis Rajaana Atallah
2510512106		Jeremy Hasintongan
2510512108		Yusuf Fajri Al Makasari

---

## Daftar Isi

1. [Latar Belakang & Tujuan](#1-latar-belakang--tujuan)
2. [Peran Pengguna](#2-peran-pengguna)
3. [Fitur yang Dikerjakan & Tidak Dikerjakan](#3-fitur-yang-dikerjakan--tidak-dikerjakan)
4. [Teknologi yang Dipakai](#4-teknologi-yang-dipakai)
5. [Struktur Folder](#5-struktur-folder)
6. [Aturan Pemisahan Frontend & Backend](#6-aturan-pemisahan-frontend--backend)
7. [Alur Kerja Utama & Status Pesanan](#7-alur-kerja-utama--status-pesanan)
8. [Rancangan Database](#8-rancangan-database)
9. [Daftar Halaman per Peran](#9-daftar-halaman-per-peran)
10. [Panduan Tampilan (UI/UX)](#10-panduan-tampilan-uiux)
11. [Aturan Penulisan Kode & Keamanan](#11-aturan-penulisan-kode--keamanan)
12. [Cara Menjalankan di Lokal (Rencana)](#12-cara-menjalankan-di-lokal-rencana)
13. [Pembagian Tugas & Urutan Kerja](#13-pembagian-tugas--urutan-kerja)
14. [Checklist Progres](#14-checklist-progres)

---

## 1. Latar Belakang & Tujuan

### Masalah yang Diselesaikan
- **Antrean menumpuk saat jam istirahat:** Pembeli sering harus mengantre dua kali — mengantre untuk memesan makanan, lalu mengantre lagi saat membayar.
- **Pencatatan manual rawan keliru:** Pemilik warung kesulitan mencatat pesanan yang datang bersamaan sekaligus menghitung uang kembalian tunai.

### Tujuan Proyek
Membangun aplikasi web **pre-order & pick-up makanan kantin** yang memungkinkan mahasiswa/pembeli memesan makanan dari warung kantin sebelum jam istirahat, memilih jam pengambilan, membayar lewat simulasi QRIS, dan langsung mengambil makanan saat status pesanan sudah siap.

---

## 2. Peran Pengguna

Aplikasi ini memiliki **3 peran pengguna** (`role` pada tabel `users`):

| Peran | Nilai `role` | Hak Akses & Kemampuan |
|---|---|---|
| 👤 **Pembeli** | `customer` | Daftar & login, jelajah kantin/warung, cari menu, tambah ke keranjang (auto-save), checkout dengan pilih jam ambil, bayar QRIS simulasi (batas 15 menit), pantau status pesanan & lihat struk, konfirmasi ambil pesanan, beri rating/ulasan, serta edit profil & ganti password. |
| 🏪 **Mitra / Pemilik Warung** | `warung_owner` | Daftar sebagai mitra (status awal `pending` menunggu persetujuan admin), melihat dashboard ringkasan (pesanan, saldo, rating & ulasan), kelola pesanan masuk (`diproses` → `siap`), CRUD menu (termasuk upload gambar), atur profil warung & status buka/tutup, serta kelola rekening bank, mutasi keuangan, dan pengajuan pencairan dana. |
| 🛡️ **Admin** | `admin` | Melihat ringkasan statistik platform, menyetujui (`approved`) atau menolak (`rejected`) pendaftaran mitra baru, CRUD gedung kantin dan kategori menu, memantau keuangan platform & mitra, verifikasi pencairan dana mitra, audit pembukuan saldo, serta mengatur biaya layanan. |

---

## 3. Fitur yang Dikerjakan & Tidak Dikerjakan

### Fitur yang Dikerjakan
- **Autentikasi:** Halaman splash, login, register (pembeli atau mitra). Mitra baru berstatus `pending` dan diarahkan ke halaman tunggu sampai disetujui admin.
- **Katalog & Pencarian (Pembeli):** Beranda (pencarian, daftar kategori, daftar warung), daftar warung, detail warung + daftar menu, serta detail menu.
- **Keranjang & Transaksi (Pembeli):** Keranjang berbasis PHP Session (otomatis tersimpan saat jumlah diubah), checkout (pilih jam ambil & catatan), halaman pembayaran QRIS simulasi dengan hitung mundur 15 menit, halaman status pesanan, detail pesanan / struk, konfirmasi ambil pesanan, dan form ulasan.
- **Profil Pembeli:** Lihat profil, edit profil, dan ganti password.
- **Manajemen Mitra:** Dashboard statistik (pesanan masuk/selesai, total menu, saldo tersedia, rating & ulasan pembeli), daftar pesanan masuk & tombol ubah status (`diproses` → `siap`), CRUD menu (tambah, edit, hapus, upload gambar), serta pengaturan profil warung & toggle buka/tutup.
- **Wallet & Keuangan:** Pencatatan mutasi dana platform saat pembayaran lunas, penerusan subtotal ke saldo warung saat pesanan `siap` (biaya layanan tetap di platform), pengaturan rekening bank mitra, pengajuan pencairan dana mitra, serta verifikasi/penolakan pencairan, laporan keuangan, audit pembukuan, dan pengaturan biaya layanan oleh Admin.
- **Manajemen Admin:** Ringkasan jumlah pengguna/warung/pesanan, persetujuan mitra (`setujui`/`tolak`), CRUD kantin, dan CRUD kategori (menggunakan modal Bootstrap).

### Fitur yang Sengaja Tidak Dikerjakan
| Fitur | Alasan Tidak Dikerjakan |
|---|---|
| **Poin & Voucher** | Menyederhanakan alur checkout agar fokus ke transaksi inti pre-order & pembayaran. |
| **Notifikasi Real-time / In-app** | Status pesanan sudah cukup dipantau langsung melalui halaman Status dan Pesanan Masuk. |
| **Verifikasi OTP Email** | Membutuhkan konfigurasi server SMTP eksternal; registrasi langsung aktif untuk pembeli dan langsung masuk antrean approval untuk mitra. |
| **Payment Gateway Asli (Midtrans/Xendit)** | Memerlukan akun merchant dan webhook publik; diganti dengan halaman **simulasi bayar QRIS** lokal. |

---

## 4. Teknologi yang Dipakai

| Aspek | Teknologi | Alasan Pemilihan |
|---|---|---|
| **Markup** | **HTML5 Semantik** (`header`, `nav`, `main`, `section`, `article`, `aside`, `figure`, `footer`) | Struktur dokumen jelas, aksesibel, mudah dibaca, dan tanpa tag usang (`<center>`, `<font>`, dll.). |
| **Tampilan** | **Bootstrap 5** + **Bootstrap Icons** + Font **Poppins** + `kantingo.css` | Mempercepat pembuatan layout responsif (mobile & desktop), komponen kartu, modal, dan form tanpa menulis CSS panjang dari nol. `kantingo.css` hanya dipakai untuk token warna, font, dan penyesuaian tema KantinGO. |
| **Interaktivitas Frontend** | **JavaScript Vanilla** (`app.js`) | Cukup ringan tanpa build tools (Node/Vite) untuk kebutuhan hitung mundur QRIS 15 menit, stepper jumlah item, preview gambar upload, dan konfirmasi aksi. |
| **Backend** | **PHP pemweb** (PHP ≥ 8.0, tanpa framework/Composer) | Langsung berjalan di XAMPP tanpa instalasi dependensi tambahan; alur request-response mudah dipahami mahasiswa semester 3. |
| **Database** | **MariaDB (bawaan XAMPP)** via **PDO + Prepared Statements** | Sudah termasuk di XAMPP sehingga tidak perlu instalasi tambahan; diakses lewat phpMyAdmin XAMPP; PDO dengan *prepared statements* melindungi aplikasi dari serangan *SQL Injection*. |
| **Validasi** | **Validasi Dua Lapis** (HTML5 + Bootstrap + PHP Server-side) | Validasi HTML5 (`required`, `type`, `minlength`, `pattern`) + class validasi Bootstrap memberi umpan balik instan di browser, sementara validasi PHP di server memastikan data tetap aman meski validasi browser dilewati. |
| **Lingkungan** | **Lokal (XAMPP)** | Fokus pada pembelajaran dan pengembangan lokal tanpa kerumitan deploy cloud. |

---

## 5. Struktur Folder

Berikut struktur folder dan file sesuai kerangka proyek yang digunakan:

```text
kantingo-pemweb/
├── .htaccess                          # Konfigurasi URL bersih, proteksi backend/, & ErrorDocument 404
├── 404.php                            # Halaman error 404/403
├── index.php                          # Entry point: redirect ke halaman splash / beranda sesuai role
├── db_kantingo.sql                    # Skema 12 tabel MariaDB dan data contoh (seed)
├── PEMBAGIAN_TUGAS.md                 # Catatan pembagian tugas & kontrak antar tim
├── README.md                          # Dokumentasi utama proyek ini
│
├── backend/                           # Seluruh logika server, koneksi DB, model, & proses form
│   ├── config/
│   │   ├── app.php                    # Konstanta aplikasi (BASE_URL, SERVICE_FEE, MIN_PENCAIRAN, UPLOAD_DIR)
│   │   └── database.php               # Koneksi PDO ke MariaDB (XAMPP)
│   ├── includes/
│   │   ├── helpers.php                # Fungsi bantu: formatRupiah(), e(), flash(), redirect(), uploadGambar()
│   │   ├── session.php                # Manajemen session, cek login, & guard peran (customer/mitra/admin)
│   │   └── validasi.php               # Fungsi validasi input sisi server (wajib isi, angka, email, dll.)
│   ├── models/                        # Kumpulan fungsi query SQL (PDO) per entitas
│   │   ├── user.php                   # Query data user (login, register, update profil/password)
│   │   ├── kantin.php                 # Query CRUD gedung kantin
│   │   ├── warung.php                 # Query warung (daftar, detail, approval mitra, rekening, toggle buka/tutup)
│   │   ├── kategori.php               # Query CRUD kategori menu
│   │   ├── menu.php                   # Query CRUD menu warung & pencarian
│   │   ├── order.php                  # Query buat pesanan, item pesanan, daftar & ubah status pesanan
│   │   ├── payment.php                # Query buat, cek kedaluwarsa, & pelunasan pembayaran QRIS simulasi
│   │   ├── review.php                 # Query simpan, hapus, & hitung ulang rating ulasan warung
│   │   ├── wallet.php                 # Query pergerakan dana (pembayaran masuk, kredit mitra, pencairan)
│   │   ├── keuangan.php               # Query laporan keuangan platform, mitra, mutasi, & audit saldo
│   │   └── setting.php                # Query pengaturan sistem (biaya layanan / service_fee)
│   ├── proses/                        # Handler form POST -> validasi -> query -> redirect + flash message
│   │   ├── login_proses.php           # Proses login user & arahkan sesuai role
│   │   ├── register_proses.php        # Proses daftar pembeli atau mitra baru
│   │   ├── logout.php                 # Hapus session & redirect ke login
│   │   ├── keranjang_proses.php       # Tambah, ubah jumlah, atau hapus item di session keranjang
│   │   ├── checkout_proses.php        # Simpan order & payment pending dari keranjang
│   │   ├── bayar_simulasi.php         # Simulasi pelunasan QRIS (status -> diproses & catat dana masuk)
│   │   ├── konfirmasi_ambil.php       # Pembeli konfirmasi pesanan sudah diambil (siap -> selesai)
│   │   ├── review_simpan.php          # Simpan rating & ulasan pembeli + hitung ulang rating warung
│   │   ├── review_hapus.php           # Hapus ulasan pembeli + hitung ulang rating warung
│   │   ├── profile_update.php         # Update nama, nomor HP, atau data profil
│   │   ├── password_update.php        # Ganti password akun
│   │   ├── menu_simpan.php            # Tambah/edit menu mitra beserta upload gambar
│   │   ├── menu_hapus.php             # Hapus menu milik mitra
│   │   ├── order_status_update.php    # Mitra ubah status pesanan (diproses -> siap & kredit saldo mitra)
│   │   ├── warung_update.php          # Mitra update profil & jam buka warung
│   │   ├── warung_toggle.php          # Mitra ubah status warung buka/tutup
│   │   ├── rekening_simpan.php        # Mitra simpan/ubah rekening bank pencairan
│   │   ├── pencairan_ajukan.php       # Mitra ajukan pencairan saldo
│   │   ├── mitra_setujui.php          # Admin setujui pendaftaran mitra (pending -> approved)
│   │   ├── mitra_tolak.php            # Admin tolak pendaftaran mitra (pending -> rejected)
│   │   ├── kantin_simpan.php          # Admin tambah/edit gedung kantin
│   │   ├── kantin_hapus.php           # Admin hapus gedung kantin
│   │   ├── kategori_simpan.php        # Admin tambah/edit kategori menu
│   │   ├── kategori_hapus.php         # Admin hapus kategori menu
│   │   ├── pencairan_selesai.php      # Admin tandai pencairan mitra selesai dibayar
│   │   ├── pencairan_tolak.php        # Admin tolak pencairan mitra & kembalikan saldo
│   │   └── pengaturan_simpan.php      # Admin ubah pengaturan biaya layanan
│   ├── sql/                           # Cadangan file SQL tambahan jika diperlukan
│   └── uploads/                       # Tempat menyimpan file gambar menu/warung yang diupload
│
└── frontend/                          # Seluruh tampilan antarmuka pengguna (HTML5 + Bootstrap)
    ├── assets/
    │   ├── css/
    │   │   └── kantingo.css           # Token warna tema, font Poppins, rounded card, bottom nav
    │   ├── js/
    │   │   └── app.js                 # Script utama: timer QRIS, stepper qty auto-submit, preview foto, konfirmasi
    │   ├── img/                       # Aset gambar statis (logo-kantingo.png untuk splash & favicon)
    │   └── vendor/                    # Aset lokal Bootstrap/Icons jika tidak memakai CDN
    ├── components/                    # Komponen UI reusable (di-include di halaman)
    │   ├── head.php                   # Tag <!DOCTYPE html>, <head>, favicon, Bootstrap CSS, kantingo.css
    │   ├── scripts.php                # Tag <script> Bootstrap JS & app.js sebelum </body>
    │   ├── navbar_desktop.php         # Navigasi atas (TopNav) khusus layar desktop (md ke atas)
    │   ├── bottom_nav.php             # Navigasi bawah mobile warna primary + tombol Cart lime menonjol
    │   ├── home_header.php            # Header gradien biru halaman Home + sapaan user
    │   ├── page_header.php            # Header halaman sekunder dengan tombol kembali & judul
    │   ├── search_bar.php             # Kolom pencarian berbentuk pil
    │   ├── category_list.php          # Daftar chip kategori makanan/minuman
    │   ├── warung_card.php            # Kartu informasi warung (foto, status buka/tutup, estimasi, rating)
    │   ├── menu_card.php              # Kartu menu (foto, nama, deskripsi, harga, tombol tambah)
    │   ├── qty_stepper.php            # Kontrol tombol kurang/jumlah/tambah
    │   ├── star_rating.php            # Tampilan bintang rating
    │   ├── stat_card.php              # Kartu ringkasan statistik (dashboard/keuangan)
    │   ├── status_badge.php           # Badge status pesanan/pencairan
    │   ├── pill_tabs.php              # Tab navigasi berbentuk pil (mis. status pesanan)
    │   ├── filter_mutasi.php          # Filter tanggal & jenis mutasi keuangan
    │   ├── tabel_mutasi.php           # Tabel riwayat mutasi wallet
    │   ├── pagination.php             # Komponen paginasi tabel
    │   ├── flash_toast.php            # Komponen alert/toast untuk menampilkan pesan sukses/error dari session
    │   ├── footer.php                 # Footer sticky halaman desktop
    │   ├── layout_mitra_top.php       # Pembuka layout khusus halaman Mitra (header + nav mitra)
    │   ├── layout_mitra_bottom.php    # Penutup layout khusus halaman Mitra (footer, bottom nav, scripts)
    │   ├── layout_admin_top.php       # Pembuka layout khusus halaman Admin (header + dropdown Lainnya)
    │   └── layout_admin_bottom.php    # Penutup layout khusus halaman Admin (footer, bottom nav, scripts)
    └── pages/                         # Halaman-halaman aplikasi berdasarkan peran
        ├── auth/                      # Halaman publik/autentikasi
        ├── customer/                  # Halaman khusus pembeli
        ├── mitra/                     # Halaman khusus mitra warung
        └── admin/                     # Halaman khusus admin
```

---

## 6. Aturan Pemisahan Frontend & Backend

Untuk menjaga kode tetap bersih dan mudah dibagi antara tim frontend dan backend:

1. **Aturan Folder `frontend/`:**
   - Hanya berisi struktur tampilan (HTML5 semantik + Bootstrap 5) dan pemanggilan fungsi data.
   - **Dilarang menulis query SQL** (`SELECT`, `INSERT`, `UPDATE`, `DELETE`, `$pdo->prepare`) di dalam folder `frontend/`.
   - Data diambil dengan memanggil fungsi dari `backend/models/*.php`.
2. **Aturan Folder `backend/`:**
   - Hanya berisi konfigurasi, helper, guard session, fungsi query SQL (`models/`), dan pemrosesan form (`proses/`).
   - **Dilarang mencetak HTML** (`echo "<div>..."`) di dalam folder `backend/`.
   - Setiap file di `backend/proses/*.php` menerima request `POST`, memvalidasi input, memanggil fungsi model, menyimpan pesan notifikasi sementara (*flash message*) ke session, lalu melakukan `redirect()` kembali ke halaman `frontend/pages/...`.
3. **Aturan Komponen Reusable:**
   - Elemen UI yang muncul berulang kali (`head.php`, `navbar_desktop.php`, `bottom_nav.php`, `warung_card.php`, `menu_card.php`, `flash_toast.php`, layout mitra/admin) **wajib dibuat satu kali** di `frontend/components/` dan dipanggil lewat `require` / `include`.

---

## 7. Alur Kerja Utama & Status Pesanan

### Alur Pembeli (`customer`)
1. Buka aplikasi (`splash.php`), lalu login atau daftar akun pembeli (`register.php`).
2. Di halaman **Home** (`home.php`), cari menu/warung atau pilih kategori dan buka salah satu warung (`detail-warung.php`).
3. Pilih menu (`menu-detail.php` atau tombol `+` di kartu menu) untuk memasukkan item ke **Keranjang** (`cart.php`, tersimpan di PHP Session).
4. Masuk ke **Checkout** (`checkout.php`), pilih jam pengambilan (*pickup time*) dan isi catatan jika perlu, lalu kirim pesanan. Sistem membuat order berstatus `menunggu_pembayaran` dan record pembayaran QRIS `pending` dengan batas waktu **15 menit**.
5. Di halaman **Bayar QRIS** (`bayar-qris.php`), tampilkan kode pembayaran & hitung mundur 15 menit. Pembeli menekan tombol **"Simulasi Bayar Sekarang"** (mengirim POST ke `bayar_simulasi.php`).
6. Jika dibayar sebelum 15 menit, status pembayaran menjadi `paid` dan status pesanan berubah menjadi `diproses`.
7. Pembeli memantau status di **Status Pesanan** (`status.php` & `status-detail.php`). Saat mitra menandai pesanan `siap`, pembeli mengambil makanan di warung lalu menekan **"Konfirmasi Ambil"** sehingga status menjadi `selesai`.
8. Setelah selesai, pembeli dapat melihat struk (`struk.php`) dan memberikan rating/ulasan (`review.php`).

### Alur Mitra (`warung_owner`)
1. Daftar melalui `register.php` dengan memilih peran **Mitra** dan mengisi data awal warung. Akun langsung berstatus `pending`.
2. Saat login sebelum disetujui, mitra diarahkan ke halaman tunggu (`menunggu.php`). Setelah disetujui admin (`approved`), mitra bisa masuk ke **Dashboard Mitra** (`dashboard.php`).
3. Mitra melengkapi profil warung dan mengatur status buka/tutup di halaman **Warung** (`warung.php`), serta mengelola daftar makanan di halaman **Menu** (`menu.php` & `menu-form.php`).
4. Pesanan yang sudah lunas (`diproses`) muncul di halaman **Pesanan Masuk** (`pesanan.php`).
5. Setelah makanan selesai disiapkan, mitra menekan tombol **"Tandai Siap Diambil"** sehingga status berubah menjadi `siap`.

### Alur Keuangan & Pencairan (Wallet)
1. Saat pembeli melunasi QRIS (`bayar_simulasi.php`), total pembayaran (`total = subtotal + service_fee`) dicatat masuk ke **wallet platform** (`payment_received`) dan masih tertahan.
2. Saat mitra menandai pesanan `siap` (`order_status_update.php`), nominal `subtotal` diteruskan ke `wallet_balance` warung (`merchant_credit`), sementara `service_fee` tetap menjadi pendapatan platform.
3. Saat pembeli menekan **"Konfirmasi Ambil"** (`selesai`), saldo wallet tidak berubah lagi.
4. Mitra melengkapi data rekening bank dan mengajukan pencairan saldo (`pencairan.php` → `pencairan_ajukan.php`); saldo warung langsung terpotong secara atomik (`withdrawal_request`).
5. Admin memverifikasi pengajuan di halaman **Pencairan** (`admin/pencairan.php`): jika disetujui (`paid`), status diperbarui dengan catatan referensi; jika ditolak (`rejected`), saldo otomatis dikembalikan ke warung (`withdrawal_refund`).

### Diagram Alur Status Pesanan

```mermaid
stateDiagram-v2
    [*] --> menunggu_pembayaran : Checkout dibuat
    menunggu_pembayaran --> diproses : Bayar QRIS simulasi berhasil
    menunggu_pembayaran --> kadaluarsa : Melewati batas waktu 15 menit
    menunggu_pembayaran --> dibatalkan : Dibatalkan pembeli
    diproses --> siap : Mitra selesai menyiapkan
    siap --> selesai : Pembeli konfirmasi ambil
    selesai --> [*]
    kadaluarsa --> [*]
    dibatalkan --> [*]
```

---

## 8. Rancangan Database

Database menggunakan **MariaDB bawaan XAMPP** dengan **12 tabel** (lihat `db_kantingo.sql`). Berikut rancangan relasi dan kolom pentingnya:

> **Ketentuan MariaDB:** gunakan engine **InnoDB** (agar `FOREIGN KEY` dan transaksi berfungsi), charset **`utf8mb4`** dengan collation **`utf8mb4_general_ci`**, dan hindari fitur yang hanya ada di MySQL 8. Semua query harus bisa dijalankan di phpMyAdmin XAMPP.

```mermaid
erDiagram
    users ||--o| warungs : "memiliki (owner_id)"
    users ||--o{ orders : "memesan (user_id)"
    users ||--o{ reviews : "menulis (user_id)"
    canteens ||--o{ warungs : "berisi (canteen_id)"
    warungs ||--o{ menus : "menjual (warung_id)"
    warungs ||--o{ orders : "menerima (warung_id)"
    warungs ||--o{ reviews : "dinilai (warung_id)"
    warungs ||--o{ wallet_transactions : "mutasi (warung_id)"
    warungs ||--o{ withdrawals : "pencairan (warung_id)"
    categories ||--o{ menus : "mengelompokkan (category_id)"
    orders ||--|{ order_items : "berisi (order_id)"
    menus ||--o{ order_items : "referensi (menu_id)"
    orders ||--o{ payments : "dibayar (order_id)"
    orders ||--o| reviews : "diulas (order_id)"
    orders ||--o{ wallet_transactions : "tercatat (order_id)"
    withdrawals ||--o{ wallet_transactions : "tercatat (withdrawal_id)"
```

### Daftar Tabel & Kolom Penting

| Tabel | Kolom Penting | Keterangan |
|---|---|---|
| **`users`** | `id` (PK), `name`, `email` (UNIQUE), `phone`, `password`, `role` (`customer`, `warung_owner`, `admin`), `created_at` | Menyimpan akun seluruh peran pengguna. |
| **`canteens`** | `id` (PK), `name`, `location`, `description`, `is_active`, `created_at` | Data gedung atau area kantin (dikelola Admin). |
| **`warungs`** | `id` (PK), `owner_id` (FK → `users.id`), `canteen_id` (FK → `canteens.id`), `name`, `description`, `opening_hours`, `logo_path`, `estimated_minutes`, `rating_avg`, `review_count`, `wallet_balance`, `bank_name`, `bank_account_number`, `bank_account_name`, `status` (`pending`, `approved`, `rejected`), `rejection_reason`, `is_open`, `created_at` | Data stan warung milik mitra, termasuk saldo wallet dan rekening bank pencairan. |
| **`categories`** | `id` (PK), `name`, `icon`, `sort_order`, `created_at` | Kategori menu seperti Makanan Berat, Minuman, Camilan (dikelola Admin). |
| **`menus`** | `id` (PK), `warung_id` (FK → `warungs.id`), `category_id` (FK → `categories.id`), `name`, `description`, `price`, `image_path`, `is_available`, `sold_count`, `created_at` | Daftar menu makanan/minuman yang dijual warung. |
| **`orders`** | `id` (PK), `order_code` (UNIQUE), `user_id` (FK → `users.id`), `warung_id` (FK → `warungs.id`), `pickup_time`, `subtotal`, `service_fee`, `total`, `status` (`menunggu_pembayaran`, `diproses`, `siap`, `selesai`, `dibatalkan`, `kadaluarsa`), `notes`, `completed_at`, `created_at` | Header transaksi pesanan pembeli. |
| **`order_items`** | `id` (PK), `order_id` (FK → `orders.id`), `menu_id` (FK → `menus.id`), `menu_name`, `quantity`, `unit_price`, `notes`, `subtotal` | Rincian item per pesanan (menyimpan snapshot nama & harga menu saat transaksi). |
| **`payments`** | `id` (PK), `order_id` (FK → `orders.id`), `code` (UNIQUE), `method` (`qris`), `amount`, `status` (`pending`, `paid`, `expired`), `expires_at`, `paid_at`, `created_at` | Data pembayaran QRIS simulasi beserta waktu kedaluwarsa 15 menit. |
| **`reviews`** | `id` (PK), `user_id` (FK → `users.id`), `warung_id` (FK → `warungs.id`), `order_id` (FK → `orders.id`, UNIQUE), `rating` (1–5), `comment`, `created_at` | Ulasan pembeli untuk pesanan yang sudah `selesai` (1 ulasan per pesanan). |
| **`wallet_transactions`** | `id` (PK), `wallet` (`platform`, `warung`), `warung_id`, `order_id`, `withdrawal_id`, `entry_type` (`payment_received`, `merchant_credit`, `withdrawal_request`, `withdrawal_refund`), `direction` (`in`, `out`), `amount`, `balance_after`, `description`, `created_at` | Buku besar mutasi dana platform dan saldo warung (*append-only*). |
| **`withdrawals`** | `id` (PK), `warung_id` (FK → `warungs.id`), `amount`, `status` (`pending`, `paid`, `rejected`), `bank_name`, `bank_account_number`, `bank_account_name`, `requested_at`, `processed_at`, `processed_by`, `reference_note`, `rejection_reason` | Pengajuan pencairan saldo mitra beserta snapshot rekening bank. |
| **`settings`** | `setting_key` (PK), `setting_value`, `updated_by`, `updated_at` | Pengaturan sistem seperti `service_fee`. |

---

## 9. Daftar Halaman per Peran

Seluruh file halaman berada di `frontend/pages/`:

### A. Autentikasi (`auth/`)
| File | Fungsi |
|---|---|
| `splash.php` | Halaman pembuka dengan branding KantinGO dan tombol mulai / masuk. |
| `login.php` | Form login email & password untuk semua peran. |
| `register.php` | Form pendaftaran akun Pembeli atau Mitra (jika Mitra, disertai input nama warung & kantin). |

### B. Pembeli (`customer/`)
| File | Fungsi |
|---|---|
| `home.php` | Beranda pembeli: header sapaan, kolom pencarian, chip kategori, menu populer, dan daftar warung. |
| `search.php` | Hasil pencarian menu dan warung berdasarkan kata kunci atau filter kategori. |
| `warung.php` | Daftar seluruh kantin & warung yang buka/aktif. |
| `detail-warung.php` | Informasi warung (rating, jam buka, estimasi) beserta daftar menu dan ulasan warung. |
| `menu-detail.php` | Detail satu menu, jumlah pesanan, catatan, dan tombol tambah ke keranjang. |
| `cart.php` | Daftar item di keranjang (session), ubah jumlah (`qty`), hapus item, dan tombol lanjut checkout. |
| `checkout.php` | Ringkasan pesanan, pilih jam ambil, catatan, dan tombol buat pesanan. |
| `bayar-qris.php` | Tampilan kode QRIS simulasi, nominal bayar, hitung mundur 15 menit, dan tombol simulasi bayar. |
| `status.php` | Daftar pesanan aktif dan riwayat pesanan pembeli dengan tab filter status. |
| `status-detail.php` | Detail progres pesanan + tombol **Konfirmasi Ambil** saat status `siap`. |
| `struk.php` | Struk digital pesanan (kode order, rincian item, total, status bayar). |
| `review.php` | Form memberi rating bintang (1–5) dan komentar untuk pesanan yang `selesai`. |
| `profile.php` | Ringkasan profil pembeli, menu edit profil, ganti password, dan tombol keluar. |
| `profile-edit.php` | Form ubah nama dan nomor HP pembeli. |
| `profile-password.php` | Form ganti password dengan verifikasi password lama. |

### C. Mitra (`mitra/`)
| File | Fungsi |
|---|---|
| `menunggu.php` | Halaman informasi bagi mitra yang statusnya masih `pending` (menunggu persetujuan admin) atau `rejected`. |
| `dashboard.php` | Ringkasan statistik mitra (pesanan masuk, selesai, total menu, saldo tersedia, rating warung, & ulasan pembeli). |
| `pesanan.php` | Daftar pesanan masuk yang perlu disiapkan (`diproses`) dan tombol ubah ke `siap`. |
| `menu.php` | Daftar menu milik warung dengan tombol tambah, edit, hapus, dan status tersedia. |
| `menu-form.php` | Form tambah atau edit menu (nama, kategori, harga, deskripsi, upload foto, ketersediaan). |
| `warung.php` | Form pengaturan profil warung (nama, deskripsi, jam buka, estimasi menit) dan toggle buka/tutup. |
| `keuangan.php` | Ringkasan keuangan mitra (saldo tersedia, dana tertahan, total dicairkan) dan riwayat mutasi saldo. |
| `pencairan.php` | Pengaturan rekening bank, form pengajuan tarik saldo, dan riwayat pencairan dana warung. |

### D. Admin (`admin/`)
| File | Fungsi |
|---|---|
| `ringkasan.php` | Dashboard ringkasan statistik keseluruhan (jumlah pembeli, warung aktif, mitra pending, total pesanan). |
| `mitra.php` | Daftar pengajuan mitra (`pending`, `approved`, `rejected`) dengan tombol Setujui / Tolak. |
| `keuangan.php` | Laporan keuangan platform, status keseimbangan pembukuan, dan rekapitulasi saldo seluruh mitra. |
| `keuangan-mitra.php` | Rincian laporan keuangan dan mutasi saldo per mitra warung. |
| `pencairan.php` | Verifikasi pengajuan pencairan dana mitra (tandai selesai / tolak pencairan). |
| `audit.php` | Audit pembukuan saldo platform dan warung. |
| `kantin.php` | Daftar gedung kantin dengan modal Bootstrap untuk tambah/edit dan tombol hapus. |
| `kategori.php` | Daftar kategori menu dengan modal Bootstrap untuk tambah/edit dan tombol hapus. |
| `pengaturan.php` | Pengaturan nilai biaya layanan (`service_fee`). |

---

## 10. Panduan Tampilan (UI/UX)

Tampilan mengikuti desain **KantinGO** asli dengan **Bootstrap 5** dan token di `frontend/assets/css/kantingo.css`:

- **Palet Warna:**
  - `Primary`: `#1329C0` (header, navigasi utama, tombol utama, harga)
  - `Blue Bright`: `#3050F5` (gradien header, efek hover)
  - `Lime`: `#F4FF72` (aksen highlight, tombol Cart menonjol di mobile, badge/teks aktif di atas primary)
  - `Navy`: `#14163A` (warna teks utama dan ikon di atas lime)
  - `Surface`: `#EEF1FF` (warna latar belakang halaman)
  - `White`: `#FFFFFF` (latar kartu dan input)
- **Tipografi:** Font **Poppins** (bobot 400, 500, 600, 700, 800) melalui Google Fonts.
- **Gaya Komponen:**
  - Kartu putih (`bg-white`) dengan sudut sangat membulat (`border-radius: 1rem` – `1.5rem` / class `rounded-4`) dan bayangan lembut (`box-shadow`).
  - Header Home menggunakan gradien `primary` ke `blue-bright` dengan sudut bawah membulat di mobile dan kolom pencarian menumpuk di tepi bawah header.
  - Tombol aksi utama berbentuk pil (`rounded-pill`).
- **Navigasi Responsif:**
  - **Mobile (`< 768px` / di bawah `md`):** Pembeli memakai **Bottom Navigation** berwarna `primary` (`#1329C0`) dengan sudut atas membulat dan tombol **Cart** bulat berwarna `lime` (`#F4FF72`) yang menonjol ke atas di posisi tengah. Mitra memakai bottom nav khusus mitra.
  - **Desktop (`≥ 768px` / `md` ke atas):** Menggunakan **Top Navbar** berwarna `primary` dengan logo `KantinGO` (kata `GO` berwarna `lime`), tautan menu, dan tombol Cart berwarna `lime`.

---

## 11. Aturan Penulisan Kode & Keamanan

1. **HTML5 Semantik:** Gunakan `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<figure>`, `<footer>` secara tepat; hindari `<div>` berlebihan jika ada tag semantik yang sesuai.
2. **Gaya Kode Sederhana:** Gunakan fungsi prosedural yang pendek dan jelas, nama variabel/fungsi deskriptif dalam bahasa Indonesia atau istilah umum yang konsisten, serta komentar singkat berbahasa Indonesia untuk menjelaskan bagian logika penting. Hindari arsitektur OOP yang rumit.
3. **Validasi Dua Lapis:**
   - **Sisi Klien:** Atribut HTML5 (`required`, `type="email"`, `minlength`, `min`, `max`) + class Bootstrap (`needs-validation`, `invalid-feedback`).
   - **Sisi Server:** Selalu validasi ulang semua input `$_POST` menggunakan fungsi di `backend/includes/validasi.php` sebelum menyentuh database.
4. **Keamanan Dasar:**
   - **SQL Injection:** Wajib menggunakan **PDO Prepared Statements** (`$stmt = $pdo->prepare(...)`) untuk seluruh query yang melibatkan input pengguna.
   - **XSS (Cross-Site Scripting):** Wajib membungkus semua output data dari database/user dengan helper `e($string)` (`htmlspecialchars($string, ENT_QUOTES, 'UTF-8')`).
   - **Password:** Wajib di-hash dengan `password_hash($password, PASSWORD_DEFAULT)` dan diverifikasi dengan `password_verify()`.
   - **Guard Peran & Otorisasi:** Setiap halaman di `frontend/pages/` dan endpoint di `backend/proses/` wajib memanggil guard di `session.php` (misalnya `wajib_login()`, `wajib_role('warung_owner')`, `wajib_mitra_approved()`) serta memastikan kepemilikan data (mitra hanya boleh mengubah menu/pesanan miliknya sendiri).
   - **Upload Gambar:** Validasi tipe file (hanya `jpg`, `jpeg`, `png`, `webp` menggunakan pemeriksaan ekstensi & `mime_content_type`), batasi ukuran maksimal (mis. 2 MB), beri nama file unik (`uniqid()`), dan simpan di `backend/uploads/`.

---

## 12. Cara Menjalankan di Lokal

### Kebutuhan Sistem
- **XAMPP** (dengan **PHP ≥ 8.0** dan ekstensi `pdo_mysql`, `fileinfo` aktif)
- **MariaDB** bawaan XAMPP (di Control Panel XAMPP modulnya bernama "MySQL", tetapi yang berjalan adalah MariaDB)
- Browser modern (Chrome, Edge, atau Firefox)

### Langkah Instalasi Lokal
1. Salin atau clone folder proyek ini ke direktori web server lokal:
   - XAMPP: `C:\xampp\htdocs\kantingo-pemweb`
2. Nyalakan modul **Apache** dan **MySQL** di XAMPP Control Panel (modul "MySQL" di XAMPP menjalankan MariaDB).
3. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`), buat database baru bernama `db_kantingo` dengan collation `utf8mb4_general_ci`.
4. Import file `db_kantingo.sql` dari root proyek ke dalam database `db_kantingo`.
5. Sesuaikan konfigurasi koneksi database di `backend/config/database.php` (bawaan XAMPP: host `localhost`, port `3306`, username `root`, password kosong, nama database `db_kantingo`) serta `BASE_URL` di `backend/config/app.php`.
6. Buka aplikasi melalui browser di alamat:
   - `http://localhost/kantingo-pemweb/`

---

## 13. Pembagian Tugas & Urutan Kerja

### Pembagian Tugas Ringkas
- **Tim Backend:**
  - Merancang & mengisi `database.sql` (skema 9 tabel + data contoh).
  - Membangun `backend/config/*` dan `backend/includes/*` (PDO, helpers, session, guard, validasi).
  - Menulis fungsi query di `backend/models/*.php` sesuai kontrak parameter dan nilai kembali.
  - Menulis seluruh handler form di `backend/proses/*.php`.
- **Tim Frontend:**
  - Mengatur `frontend/assets/css/kantingo.css` dan `frontend/assets/js/app.js`.
  - Membangun komponen reusable di `frontend/components/*.php`.
  - Membangun seluruh halaman di `frontend/pages/{auth,customer,mitra,admin}/*.php` menggunakan Bootstrap 5 dan data dari fungsi model backend.

### Urutan Kerja yang Disarankan
1. **Fondasi Database & Konfigurasi:** Buat `database.sql`, `config/app.php`, `config/database.php`, `includes/*`.
2. **Komponen & Tema Tampilan:** Siapkan `kantingo.css`, `head.php`, `scripts.php`, `navbar_desktop.php`, `bottom_nav.php`, `flash_toast.php`.
3. **Modul Autentikasi:** `login`, `register`, `logout`, `splash`, dan guard peran (`session.php`).
4. **Modul Admin:** `ringkasan`, `mitra` (approval), `kantin`, dan `kategori` (agar data master & mitra siap dipakai).
5. **Modul Mitra:** `menunggu`, `dashboard`, `warung`, `menu` + `menu-form`, dan `pesanan`.
6. **Modul Pembeli:** `home`, `search`, `warung`, `detail-warung`, `menu-detail`, `cart`, `checkout`, `bayar-qris`, `status`, `status-detail`, `struk`, `review`, dan `profile*`.

---

## 14. Checklist Progres

### Fondasi & Database
- [x] Skema database & data contoh (`db_kantingo.sql`)
- [x] Konfigurasi aplikasi & koneksi PDO (`backend/config/`)
- [x] Helper, session/guard peran, & validasi (`backend/includes/`)
- [x] Tema CSS & JS dasar (`kantingo.css`, `app.js`)
- [x] Komponen UI reusable (`frontend/components/`)

### Autentikasi
- [x] Halaman Splash (`auth/splash.php`)
- [x] Halaman Login & proses login (`auth/login.php`, `login_proses.php`)
- [x] Halaman Register & proses register (`auth/register.php`, `register_proses.php`)
- [x] Proses Logout (`logout.php`)

### Pembeli (`customer`)
- [x] Beranda & Pencarian (`home.php`, `search.php`)
- [x] Daftar & Detail Warung + Detail Menu (`warung.php`, `detail-warung.php`, `menu-detail.php`)
- [x] Keranjang Belanja Session auto-save (`cart.php`, `keranjang_proses.php`)
- [x] Checkout & Simulasi Bayar QRIS 15 Menit (`checkout.php`, `bayar-qris.php`, `checkout_proses.php`, `bayar_simulasi.php`)
- [x] Status Pesanan, Struk, & Konfirmasi Ambil (`status.php`, `status-detail.php`, `struk.php`, `konfirmasi_ambil.php`)
- [x] Ulasan & Rating (`review.php`, `review_simpan.php`, `review_hapus.php`)
- [x] Profil & Ganti Password (`profile.php`, `profile-edit.php`, `profile-password.php`)

### Mitra (`warung_owner`)
- [x] Halaman Tunggu Approval (`menunggu.php`)
- [x] Dashboard Mitra + Rating & Ulasan (`dashboard.php`)
- [x] Pesanan Masuk & Update Status (`pesanan.php`, `order_status_update.php`)
- [x] CRUD Menu & Upload Gambar (`menu.php`, `menu-form.php`, `menu_simpan.php`, `menu_hapus.php`)
- [x] Profil Warung & Toggle Buka/Tutup (`warung.php`, `warung_update.php`, `warung_toggle.php`)
- [x] Keuangan & Pencairan Dana Mitra (`keuangan.php`, `pencairan.php`, `rekening_simpan.php`, `pencairan_ajukan.php`)

### Admin (`admin`)
- [x] Ringkasan Statistik (`ringkasan.php`)
- [x] Persetujuan Mitra (`mitra.php`, `mitra_setujui.php`, `mitra_tolak.php`)
- [x] CRUD Kantin dengan Modal Bootstrap (`kantin.php`, `kantin_simpan.php`, `kantin_hapus.php`)
- [x] CRUD Kategori dengan Modal Bootstrap (`kategori.php`, `kategori_simpan.php`, `kategori_hapus.php`)
- [x] Keuangan Platform, Verifikasi Pencairan, Audit, & Pengaturan (`keuangan.php`, `keuangan-mitra.php`, `pencairan.php`, `audit.php`, `pengaturan.php`)
