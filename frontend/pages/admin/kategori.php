<?php
// Halaman admin: kelola kategori menu (tambah/edit lewat modal, hapus dengan konfirmasi)
require_once '../../../backend/includes/session.php';
require_once '../../../backend/models/kategori.php';

// Guard: hanya admin yang boleh mengakses
wajib_role('admin');

// Ambil seluruh kategori menu
$daftarKategori = getAllCategories();

$judul = 'Kelola Kategori — KantinGO';
$menuAktif = 'kategori';

include '../../components/layout_admin_top.php';
?>

<section aria-labelledby="judul-kategori">
  <header class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
      <h1 id="judul-kategori" class="h4 fw-bold mb-1">Kelola Kategori Menu</h1>
      <p class="text-muted small mb-0">Atur kategori makanan/minuman beserta ikon Bootstrap Icons.</p>
    </div>
    <button type="button"
            class="btn btn-primary rounded-pill px-4"
            data-bs-toggle="modal"
            data-bs-target="#modalKategori"
            data-mode="tambah">
      <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </button>
  </header>

  <?php if (empty($daftarKategori)): ?>
    <div class="card border-0 shadow-sm rounded-4">
      <div class="card-body text-center text-muted py-5">
        <i class="bi bi-tags fs-1 d-block mb-2" aria-hidden="true"></i>
        Belum ada kategori menu.
      </div>
    </div>
  <?php else: ?>
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Ikon</th>
              <th>Nama Kategori</th>
              <th>Class Ikon</th>
              <th>Urutan</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($daftarKategori as $kat): ?>
              <tr>
                <td>
                  <span class="badge bg-primary bg-opacity-10 text-primary rounded-3 p-2 fs-6">
                    <i class="bi <?= e($kat['icon'] ?? 'bi-tag') ?>" aria-hidden="true"></i>
                  </span>
                </td>
                <td class="fw-semibold"><?= e($kat['name']) ?></td>
                <td class="small text-muted"><code><?= e($kat['icon'] ?? '') ?></code></td>
                <td><?= (int) ($kat['sort_order'] ?? 0) ?></td>
                <td class="text-end">
                  <div class="d-inline-flex gap-2">
                    <button type="button"
                            class="btn btn-sm btn-outline-primary rounded-pill px-3"
                            data-bs-toggle="modal"
                            data-bs-target="#modalKategori"
                            data-mode="edit"
                            data-id="<?= (int) $kat['id'] ?>"
                            data-name="<?= e($kat['name']) ?>"
                            data-icon="<?= e($kat['icon'] ?? '') ?>"
                            data-sort="<?= (int) ($kat['sort_order'] ?? 0) ?>">
                      <i class="bi bi-pencil me-1"></i>Edit
                    </button>

                    <form method="post"
                          action="<?= e(BASE_URL . 'backend/proses/kategori_hapus.php') ?>"
                          class="m-0"
                          data-konfirmasi="Yakin hapus kategori ini?">
                      <input type="hidden" name="id" value="<?= (int) $kat['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-trash me-1"></i>Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php endif; ?>
</section>

<!-- Satu Modal Bootstrap untuk Tambah & Edit Kategori -->
<div class="modal fade" id="modalKategori" tabindex="-1" aria-labelledby="judulModalKategori" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <form method="post" action="<?= e(BASE_URL . 'backend/proses/kategori_simpan.php') ?>" class="needs-validation" novalidate>
        <div class="modal-header border-0 pb-0">
          <h2 class="modal-title h5 fw-bold" id="judulModalKategori">Tambah Kategori</h2>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id" id="kategoriId" value="">

          <div class="mb-3">
            <label for="kategoriName" class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" class="form-control rounded-3" id="kategoriName" name="name" placeholder="Contoh: Minuman" required>
            <div class="invalid-feedback">Nama kategori wajib diisi.</div>
          </div>

          <div class="mb-3">
            <label for="kategoriIcon" class="form-label fw-semibold">Class Ikon (Bootstrap Icons)</label>
            <input type="text" class="form-control rounded-3" id="kategoriIcon" name="icon" placeholder="Contoh: bi-cup-hot" required>
            <div class="form-text">Gunakan nama class Bootstrap Icons, misal <code>bi-cup-hot</code>.</div>
            <div class="invalid-feedback">Class ikon wajib diisi.</div>
          </div>

          <div class="mb-2">
            <label for="kategoriSort" class="form-label fw-semibold">Urutan Tampil</label>
            <input type="number" class="form-control rounded-3" id="kategoriSort" name="sort_order" min="0" value="0" required>
            <div class="invalid-feedback">Urutan harus berupa angka 0 atau lebih.</div>
          </div>
        </div>
        <div class="modal-footer border-0 pt-0">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  // Isi form modal kategori berdasarkan tombol Tambah atau Edit yang diklik
  document.addEventListener('DOMContentLoaded', function () {
    const modalKategori = document.getElementById('modalKategori');
    if (!modalKategori) return;

    modalKategori.addEventListener('show.bs.modal', function (event) {
      const tombol = event.relatedTarget;
      if (!tombol) return;

      const modeEdit = tombol.dataset.mode === 'edit';
      document.getElementById('judulModalKategori').textContent = modeEdit ? 'Edit Kategori' : 'Tambah Kategori';
      document.getElementById('kategoriId').value = modeEdit ? (tombol.dataset.id || '') : '';
      document.getElementById('kategoriName').value = modeEdit ? (tombol.dataset.name || '') : '';
      document.getElementById('kategoriIcon').value = modeEdit ? (tombol.dataset.icon || '') : '';
      document.getElementById('kategoriSort').value = modeEdit ? (tombol.dataset.sort || '0') : '0';
    });
  });
</script>

<?php include '../../components/layout_admin_bottom.php'; ?>
