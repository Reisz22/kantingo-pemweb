# 📋 Pembagian Tugas & Kontrak Kerja Tim — KantinGO

Dokumen ini menjadi panduan pembagian kerja untuk **5 anggota tim** (**2 Backend** + **3 Frontend**) dalam membangun aplikasi **KantinGO** menggunakan **HTML5 Semantik, Bootstrap 5, JavaScript Vanilla, PHP Native, dan MariaDB bawaan XAMPP (PDO)**.

## 1. Struktur Tim & Ringkasan Tanggung Jawab

| Anggota | Peran | Fokus Utama | Target Modul | 
| ----- | ----- | ----- | ----- | 
| **Athar (Backend 1)** | Fondasi, Auth & Master Data | Database, Config, Guard Session, Auth, Profil, & CRUD Master Admin/Mitra | Fondasi, Auth, Admin, Manajemen Warung/Menu Mitra | 
| **Reis (Backend 2)** | Transaksi, QRIS & Ulasan | Keranjang Session, Checkout, Simulasi QRIS 15 Menit, Alur Status Pesanan, & Ulasan | Cart, Checkout, Payment, Order, Review | 
| **Gibran (Frontend 1)** | UI Kit, Auth & Katalog | Design System CSS, Komponen Global, Halaman Auth, & Eksplorasi Kantin/Menu | Theme, Komponen Umum, Auth, Home, Search, Warung, Menu | 
| **Jeremy (Frontend 2)** | Transaksi Pembeli & Profil | Interaktivitas JS, Keranjang, Checkout, Timer QRIS, Status/Struk, Review, & Profil | Cart, Checkout, QRIS, Status, Struk, Review, Profile | 
| **Yusuf (Frontend 3)** | Portal Mitra & Admin | Layout Khusus Mitra & Admin, Dashboard, Kelola Pesanan/Menu, & Panel Approval Admin | Seluruh Halaman Mitra & Seluruh Halaman Admin | 

## 2. Standar Wajib untuk Semua Anggota

Sebelum mulai menulis kode, seluruh anggota wajib mematuhi aturan dasar berikut:

1. **Pemisahan Frontend & Backend:**

   * **Tim Frontend (Gibran, Jeremy, Yusuf)** dilarang menulis query SQL (`SELECT`, `INSERT`, `$pdo->prepare`) di folder `frontend/`. Data hanya boleh diambil lewat fungsi dari `backend/models/*.php`.

   * **Tim Backend (Athar, Reis)** dilarang mencetak HTML (`echo "<div>..."`) di folder `backend/`. Semua hasil aksi dikirim melalui `flash()` dan `redirect()`.

2. **Keamanan Dasar (Wajib Diterapkan):**

   * **Anti SQL Injection:** Wajib menggunakan **PDO Prepared Statements** (`$stmt = $pdo->prepare(...)`) untuk semua query berparameter.

   * **Anti XSS:** Wajib membungkus setiap output teks dari database atau input user di halaman HTML dengan fungsi `e($teks)`.

   * **Keamanan Password:** Wajib menggunakan `password_hash($pass, PASSWORD_DEFAULT)` saat simpan dan `password_verify()` saat login/ganti password.

   * **Proteksi Halaman & Aksi (Guard):** Setiap halaman privat wajib memanggil guard role (`wajib_login()`, `wajib_role(...)`, `wajib_mitra_approved()`). Setiap aksi edit/hapus wajib memverifikasi kepemilikan data (misal: Mitra A tidak boleh mengedit/menghapus menu milik Mitra B).

   * **Validasi Dua Lapis:** Frontend wajib memasang atribut HTML5 (`required`, `type`, `minlength`, `min`) + Bootstrap validation; Backend wajib memvalidasi ulang semua input `$_POST` sebelum masuk ke database.

## 3. Rincian Tugas Tim Backend (2 Orang)

### 👤 Athar (Backend 1) — Fondasi, Autentikasi & Master Data

#### A. Daftar File yang Dikerjakan

* **Root & Config:**

  * `index.php` (entry point & redirect awal)

  * `database.sql` (skema 9 tabel + data contoh/*seed*, kompatibel dengan MariaDB XAMPP)

  * `backend/config/app.php` (konstanta `BASE_URL`, `SERVICE_FEE`, path upload)

  * `backend/config/database.php` (koneksi PDO ke MariaDB XAMPP dengan mode error `EXCEPTION`; DSN `mysql:host=localhost;port=3306;dbname=kantingo_native;charset=utf8mb4`, user `root`, password kosong)

* **Includes / Helper:**

  * `backend/includes/helpers.php` (`e()`, `formatRupiah()`, `flash()`, `getFlash()`, `redirect()`, `uploadGambar()`)

  * `backend/includes/session.php` (`session_start()`, `currentUser()`, `wajib_login()`, `wajib_role()`, `wajib_mitra_approved()`)

  * `backend/includes/validasi.php` (`wajibIsi()`, `validEmail()`, `validAngkaPositif()`, `panjangMinimal()`)

* **Models (`backend/models/`):**

  * `user.php`, `kantin.php`, `kategori.php`, `warung.php`, `menu.php`

* **Proses Handler (`backend/proses/`):**

  * `login_proses.php`, `register_proses.php`, `logout.php`

  * `profile_update.php`, `password_update.php`

  * `mitra_setujui.php`, `mitra_tolak.php`

  * `kantin_simpan.php`, `kantin_hapus.php`

  * `kategori_simpan.php`, `kategori_hapus.php`

  * `menu_simpan.php`, `menu_hapus.php`

  * `warung_update.php`, `warung_toggle.php`

#### B. Fitur & Logika Wajib

1. **Database & Seed Data (`database.sql`):**

   * Membuat 9 tabel (`users`, `canteens`, `warungs`, `categories`, `menus`, `orders`, `order_items`, `payments`, `reviews`) beserta relasi Foreign Key.

   * Menggunakan engine **InnoDB**, charset **`utf8mb4`** (collation `utf8mb4_general_ci`), serta hanya fitur yang didukung **MariaDB XAMPP**. Wajib diuji dengan import lewat phpMyAdmin XAMPP sebelum dibagikan ke tim.

   * Menyediakan akun demo siap pakai (1 Admin, 2 Mitra approved, 1 Mitra pending, 2 Pembeli) serta contoh kantin, kategori, warung, dan menu.

2. **Autentikasi & Otorisasi:**

   * Registrasi **Pembeli** langsung aktif dan diarahkan ke `home.php`.

   * Registrasi **Mitra** membuat record di `users` (`role = 'warung_owner'`) sekaligus di `warungs` (`status = 'pending'`) menggunakan transaksi PDO, lalu diarahkan ke `menunggu.php`.

   * Guard `wajib_mitra_approved()` otomatis memblokir mitra berstatus `pending` atau `rejected` agar tidak bisa mengakses dashboard/menu/pesanan.

3. **Upload Gambar Aman (`uploadGambar()`):**

   * Validasi ekstensi (`jpg`, `jpeg`, `png`, `webp`) dan tipe MIME asli file (`mime_content_type`).

   * Batasi ukuran maksimal **2 MB**, ubah nama file menjadi acak (`uniqid()`), dan hapus file lama saat menu diedit atau dihapus.

4. **Proteksi Kepemilikan Data:**

   * Pada `menu_simpan.php`, `menu_hapus.php`, `warung_update.php`, dan `warung_toggle.php`, wajib mengecek `WHERE id = ? AND warung_id = ?` sesuai `warung_id` milik user yang sedang login.

### 👤 Reis (Backend 2) — Keranjang, Transaksi QRIS, Pesanan & Ulasan

#### A. Daftar File yang Dikerjakan

* **Models (`backend/models/`):**

  * `order.php`

  * `payment.php`

  * `review.php`

* **Proses Handler (`backend/proses/`):**

  * `keranjang_proses.php`

  * `checkout_proses.php`

  * `bayar_simulasi.php`

  * `order_status_update.php`

  * `konfirmasi_ambil.php`

  * `review_simpan.php`

  * `review_hapus.php`

#### B. Fitur & Logika Wajib

1. **Manajemen Keranjang Berbasis Session (`keranjang_proses.php`):**

   * Menyimpan item di `$_SESSION['cart']` beserta `warung_id` aktif.

   * **Aturan 1 Keranjang = 1 Warung:** Jika pembeli menambahkan menu dari warung yang berbeda dengan isi keranjang saat ini, keranjang lama di-reset otomatis (atau beri notifikasi pemberitahuan) agar satu pesanan hanya tertuju ke satu warung.

   * Mendukung aksi `tambah`, `update_qty`, `hapus`, dan `kosongkan`. Validasi bahwa menu berstatus `is_available = 1` dan warung sedang `is_open = 1`.

2. **Checkout & Database Transaction (`checkout_proses.php`):**

   * Menghitung ulang `subtotal`, `service_fee`, dan `total` **di sisi server** berdasarkan harga asli menu di database (jangan percaya nominal dari form HTML).

   * Menggunakan `$pdo->beginTransaction()` untuk menyimpan data ke tabel `orders` (`status = 'menunggu_pembayaran'`), menyalin snapshot item ke `order_items`, dan membuat record di `payments` (`status = 'pending'`, `expires_at = NOW() + INTERVAL 15 MINUTE`).

   * Mengosongkan `$_SESSION['cart']` setelah order berhasil dibuat.

3. **Simulasi QRIS & Cek Kedaluwarsa (`payment.php` & `bayar_simulasi.php`):**

   * Membuat fungsi pengecekan otomatis: jika `NOW() > expires_at` dan status masih `pending`, ubah `payments.status` menjadi `expired` dan `orders.status` menjadi `kadaluarsa`.

   * Saat `bayar_simulasi.php` dipanggil sebelum waktu habis, ubah `payments.status = 'paid'`, isi `paid_at = NOW()`, dan ubah `orders.status = 'diproses'`.

4. **Alur Status Pesanan & Keamanan State:**

   * `order_status_update.php` (Mitra): Hanya boleh mengubah pesanan milik warungnya sendiri dari `diproses` menjadi `siap`.

   * `konfirmasi_ambil.php` (Pembeli): Hanya boleh mengubah pesanan miliknya sendiri dari `siap` menjadi `selesai`, mencatat `completed_at`, dan menambah kolom `sold_count` pada tabel `menus`.

5. **Ulasan & Kalkulasi Rating Otomatis (`review.php` & `review_simpan.php`):**

   * Validasi bahwa pesanan berstatus `selesai`, milik user bersangkutan, dan belum pernah diulas (`order_id` unik).

   * Setelah ulasan tersimpan, otomatis hitung ulang rata-rata rating (`AVG(rating)`) dan jumlah ulasan (`COUNT(*)`) lalu perbarui kolom `rating_avg` dan `review_count` di tabel `warungs`.

## 4. Rincian Tugas Tim Frontend (3 Orang)

### 🎨 Gibran (Frontend 1) — UI Kit, Komponen Global, Auth & Katalog Pembeli

#### A. Daftar File yang Dikerjakan

* **Assets:**

  * `frontend/assets/css/kantingo.css`

* **Komponen Global & Katalog (`frontend/components/`):**

  * `head.php`, `scripts.php`, `footer.php`

  * `navbar_desktop.php`, `bottom_nav.php`

  * `home_header.php`, `page_header.php`

  * `search_bar.php`, `category_list.php`

  * `warung_card.php`, `menu_card.php`

  * `flash_toast.php`

* **Halaman Auth (`frontend/pages/auth/`):**

  * `splash.php`, `login.php`, `register.php`

* **Halaman Katalog Pembeli (`frontend/pages/customer/`):**

  * `home.php`, `search.php`, `warung.php`, `detail-warung.php`, `menu-detail.php`

#### B. Fitur & Ketentuan Tampilan Wajib

1. **Design System (`kantingo.css`):**

   * Menggunakan palet warna KantinGO: Primary `#1329C0`, Blue Bright `#3050F5`, Lime `#F4FF72`, Navy `#14163A`, Surface `#EEF1FF`, dan font **Poppins**.

   * Mengatur gaya kartu `rounded-4` dengan bayangan halus dan tombol aksi `rounded-pill`.

2. **Navigasi Responsif:**

   * **Mobile (`< 768px`):** Bottom navigation berwarna Primary dengan tombol **Cart** bulat berwarna Lime menonjol di tengah + badge jumlah item keranjang.

   * **Desktop (`≥ 768px`):** Top navbar berwarna Primary dengan logo `KantinGO` (kata `GO` berwarna Lime).

3. **Halaman Register Dinamis (`register.php`):**

   * Menyediakan pilihan peran **Pembeli** atau **Mitra Warung**. Jika pengguna memilih **Mitra Warung**, tampilkan bagian form tambahan (Nama Warung, Pilihan Gedung Kantin, Jam Buka) menggunakan JavaScript sederhana.

4. **Katalog & Penanganan Kosong (*Empty State*):**

   * Menampilkan badge status **Buka** / **Tutup** pada `warung_card.php` dan menonaktifkan tombol tambah keranjang jika menu habis atau warung tutup.

   * Menampilkan ilustrasi/pesan ramah saat hasil pencarian kosong.

### 🛒 Jeremy (Frontend 2) — Transaksi Pembeli, JS Interaktif & Profil

#### A. Daftar File yang Dikerjakan

* **JavaScript:**

  * `frontend/assets/js/app.js`

* **Komponen Transaksi (`frontend/components/`):**

  * `qty_stepper.php`, `star_rating.php`, `pill_tabs.php`, `floating_cart_button.php`

* **Halaman Transaksi & Akun Pembeli (`frontend/pages/customer/`):**

  * `cart.php`, `checkout.php`, `bayar-qris.php`

  * `status.php`, `status-detail.php`, `struk.php`, `review.php`

  * `profile.php`, `profile-edit.php`, `profile-password.php`

#### B. Fitur & Ketentuan Tampilan Wajib

1. **Hitung Mundur QRIS 15 Menit (`bayar-qris.php` & `app.js`):**

   * Membaca timestamp `expires_at` dari server dan menampilkan hitung mundur `MM:SS` secara real-time.

   * Jika waktu mencapai `00:00`, menonaktifkan tombol **"Simulasi Bayar Sekarang"** dan menampilkan status pesanan kedaluwarsa.

2. **Checkout & Jam Pengambilan (`checkout.php`):**

   * Menyediakan pilihan jam pengambilan (*pickup time*) yang praktis (misal: slot jam istirahat atau +15/+30 menit dari sekarang), rincian subtotal + biaya layanan, serta kolom catatan pesanan.

3. **Pelacakan Status & Struk (`status.php`, `status-detail.php`, `struk.php`):**

   * Tab filter status menggunakan `pill_tabs.php` (Menunggu Bayar, Diproses, Siap Diambil, Selesai).

   * Menampilkan tombol **Konfirmasi Ambil Pesanan** (dengan dialog konfirmasi JS) khusus ketika status pesanan adalah `siap`.

   * Halaman `struk.php` dibuat bersih menyerupai struk digital (kode order, waktu ambil, rincian item, status LUNAS) agar mudah ditunjukkan ke penjual saat pengambilan.

4. **Form Ulasan & Profil:**

   * Input rating bintang interaktif (1–5) pada `review.php`.

   * Validasi kesesuaian konfirmasi password baru di `profile-password.php`.

### 🏪 Yusuf (Frontend 3) — Portal Mitra Warung & Portal Admin

#### A. Daftar File yang Dikerjakan

* **Komponen Layout (`frontend/components/`):**

  * `layout_mitra_top.php`, `layout_mitra_bottom.php`

  * `layout_admin_top.php`, `layout_admin_bottom.php`

* **Halaman Mitra (`frontend/pages/mitra/`):**

  * `menunggu.php`, `dashboard.php`, `pesanan.php`, `menu.php`, `menu-form.php`, `warung.php`

* **Halaman Admin (`frontend/pages/admin/`):**

  * `ringkasan.php`, `mitra.php`, `kantin.php`, `kategori.php`

#### B. Fitur & Ketentuan Tampilan Wajib

1. **Layout Konsisten Mitra & Admin:**

   * Membungkus seluruh halaman Mitra dengan `layout_mitra_top.php` & `layout_mitra_bottom.php` (navigasi: Dashboard, Pesanan, Menu, Warung).

   * Membungkus seluruh halaman Admin dengan `layout_admin_top.php` & `layout_admin_bottom.php` (navigasi: Ringkasan, Mitra, Kantin, Kategori).

2. **Operasional Pesanan & Menu Mitra:**

   * `menunggu.php`: Menampilkan informasi status verifikasi akun (`pending` atau `rejected` beserta alasan penolakan dari admin) dan tombol logout.

   * `pesanan.php`: Menampilkan daftar pesanan masuk lengkap dengan jam pengambilan (`pickup_time`), rincian item + catatan pembeli, serta tombol aksi cepat **"Tandai Siap Diambil"**.

   * `menu-form.php`: Mendukung mode **Tambah** dan **Edit** menu dalam satu file, dilengkapi fitur **preview foto langsung** sebelum diupload dan konfirmasi saat menghapus menu.

   * `warung.php`: Menampilkan tombol/switch status **Warung Buka / Tutup** yang mencolok di bagian atas beserta form profil warung.

3. **Panel Admin & Modal CRUD:**

   * `mitra.php`: Menampilkan daftar pengajuan mitra baru dengan tombol **Setujui** dan modal/input alasan saat menekan **Tolak**.

   * `kantin.php` & `kategori.php`: Menggunakan **Bootstrap Modal** untuk form Tambah dan Edit data sehingga admin tidak perlu berpindah-pindah halaman, serta dialog konfirmasi sebelum menghapus data.

## 5. Kontrak Fungsi Backend ↔ Frontend

Agar tim Frontend dapat langsung merakit halaman tanpa menunggu seluruh backend selesai, berikut daftar fungsi model yang disepakati sebagai penghubung:

| File Model | Daftar Fungsi Utama | Digunakan Oleh | 
| ----- | ----- | ----- | 
| `models/user.php` | `getUserById($id)`, `getUserByEmail($email)`, `countUsersByRole($role)` | Gibran, Jeremy, Yusuf | 
| `models/kantin.php` | `getAllCanteens($onlyActive = false)`, `getCanteenById($id)` | Gibran, Yusuf | 
| `models/kategori.php` | `getAllCategories()` | Gibran, Yusuf | 
| `models/warung.php` | `getApprovedWarungs($keyword, $canteenId)`, `getWarungById($id)`, `getWarungByOwnerId($userId)`, `getWarungsByStatus($status)` | Gibran, Yusuf | 
| `models/menu.php` | `getMenusByWarung($warungId, $onlyAvailable = false)`, `getMenuById($id)`, `searchMenus($keyword, $categoryId)`, `getPopularMenus($limit)` | Gibran, Yusuf | 
| `models/order.php` | `getOrdersByUser($userId, $status)`, `getOrdersByWarung($warungId, $status)`, `getOrderDetail($orderId)`, `getOrderItems($orderId)`, `getDashboardStatsMitra($warungId)` | Jeremy, Yusuf | 
| `models/payment.php` | `getPaymentByOrderId($orderId)`, `cekDanUpdateKadaluarsa($orderId)` | Jeremy | 
| `models/review.php` | `getReviewsByWarung($warungId)`, `hasUserReviewedOrder($orderId)` | Gibran, Jeremy | 

## 6. Timeline & Urutan Pengerjaan (4 Fase)

### Fase 1 — Fondasi & Kerangka Bersama

* **Athar (BE 1):** Menyelesaikan `database.sql`, `config/*`, dan `includes/*` (`helpers.php`, `session.php`, `validasi.php`).

* **Reis (BE 2):** Membuat kerangka kosong (*stub*) fungsi di `models/order.php`, `payment.php`, `review.php` agar bisa dipanggil tanpa error.

* **Gibran (FE 1):** Menyelesaikan `kantingo.css`, `head.php`, `scripts.php`, `flash_toast.php`, `navbar_desktop.php`, dan `bottom_nav.php`.

* **Yusuf (FE 3):** Menyelesaikan `layout_mitra_*.php` dan `layout_admin_*.php`.

### Fase 2 — Modul Inti & Master Data

* **Athar (BE 1):** Menyelesaikan fitur Auth (`login`, `register`, `logout`) dan seluruh CRUD Admin & Mitra.

* **Reis (BE 2):** Menyelesaikan logika Keranjang Session (`keranjang_proses.php`) dan Checkout (`checkout_proses.php`).

* **Gibran (FE 1):** Menyelesaikan halaman Auth (`splash`, `login`, `register`) dan Katalog (`home`, `search`, `warung`, `detail-warung`, `menu-detail`).

* **Jeremy (FE 2):** Menyelesaikan `cart.php`, `checkout.php`, dan komponen `qty_stepper.php`.

* **Yusuf (FE 3):** Menyelesaikan seluruh halaman Admin (`ringkasan`, `mitra`, `kantin`, `kategori`) dan halaman Master Mitra (`menunggu`, `warung`, `menu`, `menu-form`).

### Fase 3 — Transaksi QRIS, Status & Operasional

* **Reis (BE 2):** Menyelesaikan simulasi bayar QRIS 15 menit, update status pesanan Mitra & Pembeli, serta fitur Ulasan.

* **Athar (BE 1):** Menyelesaikan update profil & ganti password pembeli.

* **Jeremy (FE 2):** Menyelesaikan `bayar-qris.php` (dengan timer JS), `status.php`, `status-detail.php`, `struk.php`, `review.php`, dan `profile*.php`.

* **Yusuf (FE 3):** Menyelesaikan `dashboard.php` dan `pesanan.php` milik Mitra.

### Fase 4 — Integrasi Penuh & Pengujian Akhir

* Seluruh tim menggabungkan kode, menghapus data *dummy*, dan menguji skenario *end-to-end* serta keamanan dasar:

  1. Uji coba pendaftaran Mitra baru → Approval oleh Admin → Login Mitra → Tambah Menu + Upload Foto.

  2. Uji coba Pembeli cari menu → Tambah ke keranjang → Checkout → Simulasi Bayar QRIS (uji skenario lunas & skenario lewat 15 menit).

  3. Uji coba Mitra ubah pesanan ke `siap` → Pembeli konfirmasi ambil → Pembeli kirim ulasan & rating warung bertambah.

  4. Uji keamanan: coba akses URL halaman admin/mitra memakai akun pembeli, coba ubah ID menu milik warung lain, dan uji input karakter khusus (`<script>`) pada form.