<?php
require_once __DIR__ . '/../../../backend/includes/session.php';
require_once __DIR__ . '/../../../backend/models/kantin.php';

if (currentUser()) {
    header('Location: ' . BASE_URL . pathBerandaRole(currentUser()['role']));
    exit;
}

$daftarKantin = getAllCanteens(true);
$judul = 'Daftar Akun - KantinGO';
require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/flash_toast.php';
?>
<main class="py-4 px-3">
    <section class="card card-kg p-4 mx-auto" style="max-width: 500px;">
        <header class="text-center mb-4">
            <h1 class="h4 fw-bold text-primary mb-1">Buat Akun KantinGO</h1>
            <p class="small text-muted mb-0">Pilih peran sebagai Pembeli atau Mitra Warung</p>
        </header>

        <form action="<?= e(BASE_URL . 'backend/proses/register_proses.php') ?>" method="POST"
              class="needs-validation" novalidate>
        <div class="mb-3">
            <span class="form-label d-block fw-medium">Daftar Sebagai</span>
            <div class="btn-group w-100" role="group">
                <input type="radio" class="btn-check" name="role" id="roleCustomer" value="customer" checked>
                <label class="btn btn-outline-primary" for="roleCustomer">Pembeli</label>

                <input type="radio" class="btn-check" name="role" id="roleMitra" value="warung_owner">
                <label class="btn btn-outline-primary" for="roleMitra">Mitra Warung</label>
            </div>
        </div>

        <div class="mb-3">
            <label for="name" class="form-label fw-medium">Nama Lenkgap</label>
            <input type="text" id="name" name="name" class="form-control rounded-3" required>
            <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-medium">Email</label>
            <input type="email" id="email" name="email" class="form-control rounded-3" required>
            <div class="invalid-feedback">Masukkan email yang valid.</div>
        </div>

<div class="mb-3">
        <label for="phone" class="form-label fw-medium">Nomor HP / WhatsApp</label>
        <input type="tel" id="phone" name="phone" class="form-control rounded-3" minlength="10" required>
        <div class="invalid-feedback">Nomor HP minimal 10 digit.</div>
      </div>

      <div class="row g-2 mb-3">
        <div class="col-md-6">
          <label for="password" class="form-label fw-medium">Password</label>
          <input type="password" id="password" name="password" class="form-control rounded-3" minlength="6" required>
          <div class="invalid-feedback">Minimal 6 karakter.</div>
        </div>
        <div class="col-md-6">
          <label for="password_confirm" class="form-label fw-medium">Konfirmasi Password</label>
          <input type="password" id="password_confirm" name="password_confirm" class="form-control rounded-3" minlength="6" required>
          <div class="invalid-feedback">Ulangi password dengan benar.</div>
        </div>
      </div>

      <!-- Bagian khusus Mitra Warung (tampil hanya saat role = warung_owner) -->
      <fieldset id="bagianMitra" class="border rounded-4 p-3 mb-3 d-none bg-light">
        <legend class="float-none w-auto px-2 fs-6 fw-bold text-primary">Data Warung</legend>

        <div class="mb-3">
          <label for="warung_name" class="form-label fw-medium">Nama Warung</label>
          <input type="text" id="warung_name" name="warung_name" class="form-control rounded-3 mitra-input" disabled>
          <div class="invalid-feedback">Nama warung wajib diisi.</div>
        </div>

        <div class="mb-3">
          <label for="canteen_id" class="form-label fw-medium">Gedung Kantin</label>
          <select id="canteen_id" name="canteen_id" class="form-select rounded-3 mitra-input" disabled>
            <option value="">-- Pilih Kantin --</option>
            <?php foreach ($daftarKantin as $kantin) : ?>
              <option value="<?= (int) $kantin['id'] ?>"><?= e($kantin['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Pilih lokasi kantin.</div>
        </div>

        <div class="mb-1">
          <label for="opening_hours" class="form-label fw-medium">Jam Buka</label>
          <input type="text" id="opening_hours" name="opening_hours" class="form-control rounded-3 mitra-input"
                 placeholder="Contoh: 08:00 - 16:00" disabled>
          <div class="invalid-feedback">Jam buka wajib diisi.</div>
        </div>
      </fieldset>

      <button type="submit" class="btn btn-kg w-100 py-2 mb-3">Daftar Sekarang</button>
    </form>

    <p class="text-center small text-muted mb-0">
      Sudah punya akun?
      <a href="<?= e(BASE_URL . 'frontend/pages/auth/login.php') ?>" class="fw-semibold text-decoration-none">Masuk</a>
    </p>
  </section>
</main>

<script>
// Tampilkan/sembunyikan form mitra dan atur atribut required secara dinamis
const radioRole = document.querySelectorAll('input[name="role"]');
const bagianMitra = document.getElementById('bagianMitra');
const inputMitra = document.querySelectorAll('.mitra-input');

function perbaruiBagianMitra() {
  const isMitra = document.getElementById('roleMitra').checked;
  bagianMitra.classList.toggle('d-none', !isMitra);
  inputMitra.forEach(function (el) {
    el.disabled = !isMitra;
    el.required = isMitra;
  });
}
radioRole.forEach(r => r.addEventListener('change', perbaruiBagianMitra));

document.querySelectorAll('.needs-validation').forEach(function (form) {
  form.addEventListener('submit', function (e) {
    if (!form.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
    }
    form.classList.add('was-validated');
  });
});
</script>
<?php require_once __DIR__ . '/../../components/scripts.php'; ?>