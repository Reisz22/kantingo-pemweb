<?php
require_once __DIR__ . '/../../../backend/includes/session.php';

if (currentUser()) {
    header('Location: ' . BASE_URL . pathBerandaRole(currentUser()['role']));
    exit;
}

$judul = 'Masuk - KantinGO';
require_once __DIR__ . '/../../components/head.php';
require_once __DIR__ . '/../../components/flash_toast.php';
?>
<main class="min-hv-100 d-flex align-items-center justify-content-center p-3">
    <section class="card card-kg p-4 w-100" style="max-width: 420px;">
        <header class="text-center mb-4">
            <h1 class="h4 fw-bold text-primary mb-1">Masuk ke KantinGO</h1>
            <p class="small text-muted mb-0">Gunakan email dan password akunmu</p>
        </header>

        <form action="<?= e(BASE_URL . 'backend/proses/login_proses.php') ?>" method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="email" class="form-label fw-medium">Email</label>
                <input type="email" id="email" name="email" class="form-control rounded-3" required>
                <div class="invalid-feedback">Masukkan alamat email yang valid.</div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-medium">Password</label>
                <input type="password" id="password" name="password" class="form-control rounded-3" minlength="6" required>
                <div class="invalid-feedback">Password minimal 6 karakter.</div>
            </div>

            <button type="submit" class="btn btn-kg w-100 py-2 mb-3">Masuk</button>
        </form>

        <p class="text-center small text-muted mb-0">
            Belum punya akun?
            <a href="<?= e(BASE_URL . 'frontend/pages/auth/register.php') ?>" class="fw-semibold text-decoration-none">Daftar di sini</a>
        </p>
    </section>
</main>

<script>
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